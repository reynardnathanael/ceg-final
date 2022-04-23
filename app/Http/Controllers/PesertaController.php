<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Barang;
use App\Bulan;
use App\HargaJualProduk;
use App\HistoryBank;
use App\HistoryDistributor;
use App\HistoryFactory;
use App\HistoryThrift;
use App\HistoryBazaar;
use App\HistorySpvRnd;
use App\TransaksiThrift;
use App\Inventoris;
use App\MinusRnd;
use App\Setting;
use App\User;
use Carbon\Carbon;

class PesertaController extends Controller
{
	public function index()
	{
		$this->authorize('peserta');
		$now = date('H:i:s');
		// $bulan = Bulan::where('jam_selesai', '>', $now)->orderBy('jam_selesai', 'asc')->get();
		$bulan = Bulan::where('id', '<=', 8)->orderBy('id')->get();
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		if ($bulan_now != null) {
			$harga_jual = HargaJualProduk::where('bulan_id', $bulan_now->id)->where('tipe', 'jual')->orderBy('produk_id')->get();
		} else {
			$harga_jual = array();
		}
		$location = 'home';
		$stencil = Setting::where('nama', 'url_stencil')->first();
		$modul = Setting::where('nama', 'modul')->first();
		return view('peserta.home', compact('bulan', 'location', 'bulan_now', 'harga_jual', 'stencil', 'modul'));
	}

	public function inventory()
	{
		$this->authorize('peserta');
		$now = date('H:i:s');
		$location = 'inventory';
		$barang = Inventoris::where('users_id', Auth::user()->id)->get();
		$arr_produk = array();
		$counter = 0;
		// foreach ($barang as $item) {
		// 	if ($item->barang->jenis == 'produk') {
		// 		$arr_produk[$counter]['nama'] = $item->barang->nama;
		// 		$arr_produk[$counter]['satuan'] = $item->barang->keterangan;
		// 		$arr_produk[$counter]['terjual'] = $item->terpakai;
		// 		$pending = HistoryFactory::where('users_id', Auth::user()->id)->where('barang_id', $item->barang->id)->where('jam_selesai', '>', $now)->get();
		// 		if (count($pending) > 0) {
		// 			$jumlah = 0;
		// 			foreach ($pending as $value) {
		// 				$jumlah += $value->jml;
		// 			}
		// 			$arr_produk[$counter]['stok'] = $item->tdk_terpakai - $jumlah;
		// 			$arr_produk[$counter]['pending'] = $jumlah;
		// 		} else {
		// 			$arr_produk[$counter]['stok'] = $item->tdk_terpakai;
		// 			$arr_produk[$counter]['pending'] = 0;
		// 		}
		// 		$counter++;
		// 	}
		// }
		return view('peserta.inventory', compact('location', 'barang', 'arr_produk'));
	}

	public function bazaar($status = null)
	{
		$this->authorize('peserta');
		if ($status != null && ($status != 'beli' && $status != 'jual')) {
			return redirect()->back();
		}
		$location = 'bazaar';
		if ($status == 'beli') {
			$barang = Barang::where('jenis', '<>', 'produk')->get();
			return view('peserta.bazaar', compact('location', 'barang', 'status'));
		} elseif ($status == 'jual') {
			$inventory = Inventoris::join('barang', 'barang.id', '=', 'inventoris.barang_id')->where('users_id', Auth::user()->id)->where('tdk_terpakai', '>', 0)->where('barang.jenis', '=', 'produk')->get();
			return view('peserta.bazaar', compact('location', 'inventory', 'status'));
		} elseif ($status == null) {
			$history = HistoryBazaar::where('users_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
			return view('peserta.bazaar', compact('location', 'status', 'history'));
		}
	}

	public function bazaar_post(Request $request)
	{

		$this->authorize('peserta');
		if ($request->status == 'beli') {
			$total = 0;
			foreach ($request->arr_id as $key => $value) {
				if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0) {
					$barang = Barang::find($value);
					if ($request->diskon == "50") {
						$total += ($barang->harga_beli * $request->arr_qty[$key]) * 0.5;
					} else {
						$total += $barang->harga_beli * $request->arr_qty[$key];
					}
				}
			}
			if ($total <= Auth::user()->saldo) {
				$now = date('H:i:s');
				$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
				foreach ($request->arr_id as $key => $value) {
					if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0) {
						$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
						if ($old != null) {
							$old->tdk_terpakai += $request->arr_qty[$key];
							$old->save();
						} else {
							$new = new Inventoris;
							$new->users_id = Auth::user()->id;
							$new->barang_id = $value;
							$new->tdk_terpakai = $request->arr_qty[$key];
							$new->save();
						}
						$barang = Barang::find($value);
						$history = new HistoryBazaar;
						$history->barang_id = $value;
						$history->users_id = Auth::user()->id;
						$history->status = 'beli';
						$history->jml = $request->arr_qty[$key];
						$history->harga = $barang->harga_beli * $request->arr_qty[$key];
						$history->bulan_id = $bulan_now->id;
						$history->save();
					}
				}
				$user = User::find(Auth::user()->id);
				$user->saldo -= $total;
				$user->save();
			} else {
				return redirect()->back()->with('error', 'Saldo sekarang tidak mencukupi ! Total pembelian : ' . number_format($total));
			}
			return redirect(route('peserta.inventory'))->with('success', 'Barang berhasil dibeli ! Cek Inventori sekarang');
		} else {
			$total = 0;
			$now = date('H:i:s');
			$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
			foreach ($request->arr_id as $key => $value) {
				$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
				if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0 && $request->arr_qty[$key] <= $old->tdk_terpakai) {
					if ($old != null) {
						$old->tdk_terpakai -= $request->arr_qty[$key];
						$old->terpakai += $request->arr_qty[$key];
						$old->save();
					}
					$barang = Barang::find($value);
					$total += $barang->harga_jual * $request->arr_qty[$key];
					$history = new HistoryBazaar;
					$history->barang_id = $value;
					$history->users_id = Auth::user()->id;
					$history->status = 'jual';
					$history->jml = $request->arr_qty[$key];
					$history->harga = $request->arr_qty[$key] * $barang->harga_jual;
					$history->bulan_id = $bulan_now->id;
					$history->save();
				} else {
					return redirect()->back()->with('error', 'Gagal jual produk');
				}
			}
			$user = User::find(Auth::user()->id);
			$user->saldo += $total;
			$user->save();

			return redirect(route('peserta.inventory'))->with('success', 'Barang berhasil dijual ! Cek Inventori sekarang');
		}
	}

	public function bazaar_getPrice(Request $request)
	{
		$barang = Barang::find($request->id);
		$temp_price = $barang->harga_beli * (int)$request->qty;
		$price = number_format($temp_price);
		return response()->json(array(
			'msg' => $price,
		), 200);
	}

	public function thrift($status = null)
	{
		$this->authorize('peserta');
		if ($status != null && ($status != 'beli' && $status != 'jual')) {
			return redirect()->back();
		}
		$location = 'thrift';
		if ($status == 'beli') {
			$barang = TransaksiThrift::orderBy('created_at', 'desc')->get();
			return view('peserta.thrift', compact('location', 'barang', 'status'));
		} elseif ($status == 'jual') {
			$inventory = Inventoris::where('users_id', Auth::user()->id)->where('tdk_terpakai', '>', 0)->get();
			return view('peserta.thrift', compact('location', 'inventory', 'status'));
		} elseif ($status == null) {
			$history = HistoryThrift::where('users_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
			return view('peserta.thrift', compact('location', 'status', 'history'));
		}
	}

	public function thrift_post(Request $request)
	{
		$this->authorize('peserta');
		$total = 0;

		if ($request->status == 'beli') {
			$total = 0;
			foreach ($request->arr_id as $key => $value) {
				$data = TransaksiThrift::where('barang_id', $value)->first();
				if ($request->arr_qty[$key] <= $data->jml) {
					$barang = Barang::find($value);
					$total += ($barang->harga_beli * 0.75) * $request->arr_qty[$key];
				} else {
					return redirect()->back()->with('error', 'Transaksi gagal');
				}
			}
			if ($total <= Auth::user()->saldo) {
				$now = date('H:i:s');
				$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
				foreach ($request->arr_id as $key => $value) {
					$data = TransaksiThrift::where('barang_id', $value)->first();
					if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0 && $request->arr_qty[$key] <= $data->jml) {
						if (TransaksiThrift::where('barang_id', $value)->exists()) {
							$transaksi = TransaksiThrift::where('barang_id', $value)->first();
							$transaksi->jml -= $request->arr_qty[$key];
							$transaksi->save();
						} else {
							continue;
						}

						$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
						if ($old != null) {
							$old->tdk_terpakai += $request->arr_qty[$key];
							$old->save();
						} else {
							$new = new Inventoris;
							$new->users_id = Auth::user()->id;
							$new->barang_id = $value;
							$new->tdk_terpakai = $request->arr_qty[$key];
							$new->save();
						}
						$barang = Barang::find($value);
						$history = new HistoryThrift;
						$history->barang_id = $value;
						$history->users_id = Auth::user()->id;
						$history->status = 'beli';
						$history->jml = $request->arr_qty[$key];
						$history->harga = ($barang->harga_beli * 0.75) * $request->arr_qty[$key];
						$history->bulan_id = $bulan_now->id;
						$history->save();
					} else {
						continue;
					}
				}
				$user = User::find(Auth::user()->id);
				$user->saldo -= $total;
				$user->save();
			} else {
				return redirect()->back()->with('error', 'Saldo sekarang tidak mencukupi ! Total pembelian : ' . number_format($total));
			}
			return redirect(route('peserta.inventory'))->with('success', 'Barang berhasil dibeli ! Cek Inventori sekarang');
		} else {
			$total = 0;
			$now = date('H:i:s');
			$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
			foreach ($request->arr_id as $key => $value) {
				$data = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
				if ($request->arr_qty[$key] <= $data->tdk_terpakai && $request->arr_qty[$key] % 1 == 0) {
					$barang = Barang::find($value);
					$total += ($barang->harga_beli * 0.75) * $request->arr_qty[$key];
				} else {
					return redirect()->back()->with('error', 'Transaksi gagal');
				}
			}
			foreach ($request->arr_id as $key => $value) {
				if ($request->arr_qty[$key] != null && $request->arr_qty[$key] > 0) {
					$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
					if ($old != null && $request->arr_qty[$key] <= $old->tdk_terpakai) {
						$old->tdk_terpakai -= $request->arr_qty[$key];
						$old->terpakai += $request->arr_qty[$key];
						$old->save();
					} else {
						continue;
					}
					$barang = Barang::find($value);
					$total += ($barang->harga_beli * 0.5) * $request->arr_qty[$key];
					$history = new HistoryThrift;
					$history->barang_id = $value;
					$history->users_id = Auth::user()->id;
					$history->status = 'jual';
					$history->jml = $request->arr_qty[$key];
					$history->harga = $request->arr_qty[$key] * ($barang->harga_beli * 0.5);
					$history->bulan_id = $bulan_now->id;
					$history->save();

					if (TransaksiThrift::where('barang_id', $value)->exists()) {
						$transaksi = TransaksiThrift::where('barang_id', $value)->first();
						$transaksi->jml += $request->arr_qty[$key];
						$transaksi->save();
					} else {
						$transaksi = new TransaksiThrift;
						$transaksi->barang_id = $value;
						$transaksi->jml = $request->arr_qty[$key];
						$transaksi->harga = ($barang->harga_beli * 0.75);
						$transaksi->save();
					}
				}
			}

			$user = User::find(Auth::user()->id);
			$user->saldo += $total;
			$user->save();

			return redirect(route('peserta.inventory'))->with('success', 'Barang berhasil dijual ! Cek Inventori sekarang');
		}
	}
	public function thrift_getPrice(Request $request)
	{
		$barang = Barang::find($request->id);
		$temp_price = ($barang->harga_beli * 0.75) * (int)$request->qty;
		$price = $temp_price;
		return response()->json(array(
			'msg' => $price,
		), 200);
	}

	public function bank()
	{
		$this->authorize('peserta');
		$location = 'bank';
		$history = HistoryBank::where('users_id', Auth::user()->id)->orderBy('transaksi_ke', 'asc')->get();
		$pinjaman = HistoryBank::where('users_id', Auth::user()->id)->orderBy('transaksi_ke', 'asc')->groupBy('transaksi_ke')->select('transaksi_ke')->get();
		$bukti_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', 1)->where('status', 'bayar')->sum('harga');
		$pinjaman_terakhir = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', 1)->where('status', 'pinjam')->first();
		if ($pinjaman_terakhir != null) {
			$pinjaman_terakhir = $pinjaman_terakhir->harga;
			$hutang = $pinjaman_terakhir - $bukti_bayar;
			$arr_hutang = array();
			for ($i = 1; $i <= 3; $i++) {
				$hist_pinjam = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $i)->where('status', 'pinjam')->sum('harga');
				$hist_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $i)->where('status', 'bayar')->sum('harga');
				$arr_hutang[$i] = $hist_pinjam - $hist_bayar;
			}
			$setting = Setting::where('nama', 'like', 'bank_max%')->orderBy('nama')->get();

			return view('peserta.bank', compact('location', 'history', 'pinjaman', 'setting', 'arr_hutang', 'hutang'));
		} else {
			$hutang = 0;
			$arr_hutang = array();
			for ($i = 1; $i <= 3; $i++) {
				$hist_pinjam = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $i)->where('status', 'pinjam')->sum('harga');
				$hist_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $i)->where('status', 'bayar')->sum('harga');
				$arr_hutang[$i] = $hist_pinjam - $hist_bayar;
			}
			$setting = Setting::where('nama', 'like', 'bank_max%')->orderBy('nama')->get();

			return view('peserta.bank', compact('location', 'history', 'pinjaman', 'setting', 'arr_hutang', 'hutang'));
		}
	}

	public function bank_post(Request $request)
	{
		$this->authorize('peserta');
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		if ($request->type == 'pinjam') {
			$pinjaman = HistoryBank::where('users_id', Auth::user()->id)->orderBy('transaksi_ke', 'asc')->groupBy('transaksi_ke')->get();
			if (count($pinjaman) < 1) {
				$new = new HistoryBank;
				$new->users_id = Auth::user()->id;
				$new->bulan_id = $bulan_now->id;
				$new->transaksi_ke = 1;
				$new->status = 'pinjam';
				$new->harga = $request->saldo;
				$new->save();

				$user = User::find(Auth::user()->id);
				$user->saldo += $request->saldo;
				$user->save();

				return redirect()->back()->with('success', 'Anda berhasil meminjam ' . number_format($request->saldo) . ' dari Bank !');
			} elseif (count($pinjaman) < 2) {
				$bukti_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', 1)->where('status', 'bayar')->sum('harga');
				$pinjaman_terakhir = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', 1)->where('status', 'pinjam')->first();
				$pinjaman_terakhir = $pinjaman_terakhir->harga / 2;
				$hutang = $pinjaman_terakhir - $bukti_bayar;
				if ($hutang <= 0) {
					$new = new HistoryBank;
					$new->users_id = Auth::user()->id;
					$new->bulan_id = $bulan_now->id;
					$new->transaksi_ke = 2;
					$new->status = 'pinjam';
					$new->harga = $request->saldo;
					$new->save();

					$user = User::find(Auth::user()->id);
					$user->saldo += $request->saldo;
					$user->save();

					return redirect()->back()->with('success', 'Anda berhasil meminjam ' . number_format($request->saldo) . ' dari Bank !');
				} else {
					return redirect()->back()->with('error', 'Anda harus mengembalikan ' . number_format($hutang) . ' ke Bank terlebih dahulu !');
				}
			} elseif (count($pinjaman) < 3) {
				$bukti_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('status', 'bayar')->sum('harga');
				$pinjaman_terakhir = HistoryBank::where('users_id', Auth::user()->id)->where('status', 'pinjam')->sum('harga');
				$hutang = $pinjaman_terakhir - $bukti_bayar;
				if ($hutang <= 0) {
					$new = new HistoryBank;
					$new->users_id = Auth::user()->id;
					$new->bulan_id = $bulan_now->id;
					$new->transaksi_ke = 3;
					$new->status = 'pinjam';
					$new->harga = $request->saldo;
					$new->save();

					$user = User::find(Auth::user()->id);
					$user->saldo += $request->saldo;
					$user->save();

					return redirect()->back()->with('success', 'Anda berhasil meminjam ' . number_format($request->saldo) . ' dari Bank !');
				} else {
					return redirect()->back()->with('error', 'Anda harus mengembalikan seluruh hutang ke Bank terlebih dahulu ! Hutang terbilang : ' . number_format($hutang));
				}
			}
		} else {
			$user = User::find(Auth::user()->id);
			if ($user->saldo >= $request->saldo) {
				$hist_pinjam = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $request->transaksi_ke)->where('status', 'pinjam')->sum('harga');
				$hist_bayar = HistoryBank::where('users_id', Auth::user()->id)->where('transaksi_ke', $request->transaksi_ke)->where('status', 'bayar')->sum('harga');
				$hutang = $hist_pinjam - $hist_bayar;
				if ($hutang >= $request->saldo) {
					$new = new HistoryBank;
					$new->users_id = Auth::user()->id;
					$new->bulan_id = $bulan_now->id;
					$new->transaksi_ke = $request->transaksi_ke;
					$new->status = 'bayar';
					$new->harga = $request->saldo;
					$new->save();

					$user->saldo -= $request->saldo;
					$user->save();

					return redirect()->back()->with('success', 'Anda berhasil membayar pinjaman ke-' . $request->transaksi_ke . ' sebesar ' . number_format($request->saldo) . ' ke Bank !');
				} else {
					return redirect()->back()->with('error', 'Anda kelebihan bayar untuk transaksi ke-' . $request->transaksi_ke . ' ! Mohon cek kembali');
				}
			} else {
				return redirect()->back()->with('error', 'Saldo Anda tidak mencukupi untuk melakukan pembayaran');
			}
		}
	}

	public function rnd()
	{
		$this->authorize('peserta');
		$location = 'rnd';
		$produk = HistorySpvRnd::where('users_id', Auth::user()->id)->where('status', 'rnd')->groupBy('produk_id')->get();
		$arr_history = array();
		for ($i = 0; $i < count($produk); $i++) {
			$arr_history[$i]['produk'] = $produk[$i]->produk->nama;
			$history = HistorySpvRnd::where('users_id', Auth::user()->id)->where('status', 'rnd')->where('produk_id', $produk[$i]->produk->id)->get();
			$history_salah = HistorySpvRnd::where('users_id', Auth::user()->id)->where('status', 'rnd')->where('value', 'salah')->where('produk_id', $produk[$i]->produk->id)->count();
			$arr_history[$i]['history'] = $history;
			$arr_history[$i]['history_salah'] = $history_salah;
			$harga = MinusRnd::where('jml', $history_salah)->get();
			if (count($harga) > 0) {
				$arr_history[$i]['harga'] = $harga[0]->harga;
			} else {
				if ($history_salah > 12) {
					$arr_history[$i]['harga'] = 1100;
				} else {
					$arr_history[$i]['harga'] = 0;
				}
			}
		}
		return view('peserta.rnd', compact('location', 'arr_history'));
	}

	public function distributor()
	{
		$this->authorize('peserta');
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		if (strtolower($bulan_now->nama) == 'mei') {
			return redirect(route('peserta.home'));
		}
		$location = 'distributor';
		$inventori = Inventoris::where('users_id', Auth::user()->id)->where('tdk_terpakai', '>', 0)->get();
		$produk = array();
		for ($i = 0; $i < count($inventori); $i++) {
			if ($inventori[$i]->barang->jenis == 'produk') {
				$produk[$i]['id'] = $inventori[$i]->barang->id;
				$produk[$i]['nama'] = $inventori[$i]->barang->nama;
				$produk[$i]['satuan'] = $inventori[$i]->barang->keterangan;
				$pending = HistoryFactory::where('users_id', Auth::user()->id)->where('barang_id', $inventori[$i]->barang->id)->where('jam_selesai', '>', $now)->get();
				if (count($pending) > 0) {
					$jumlah = 0;
					foreach ($pending as $value) {
						$jumlah += $value->jml;
					}
					$produk[$i]['stok'] = $inventori[$i]->tdk_terpakai - $jumlah;
					$produk[$i]['pending'] = $jumlah;
				} else {
					$produk[$i]['stok'] = $inventori[$i]->tdk_terpakai;
					$produk[$i]['pending'] = 0;
				}
				$harga_jual = HargaJualProduk::where('produk_id', $inventori[$i]->barang->id)->where('bulan_id', $bulan_now->id)->first();
				$total_salah = HistorySpvRnd::where('users_id', Auth::user()->id)->where('produk_id', $inventori[$i]->barang->id)->where('status', 'rnd')->where('value', 'salah')->count();
				if ($total_salah < 3) {
					$minus_rnd = 0;
				} elseif ($total_salah > 12) {
					$minus_rnd = 55;
				} else {
					$data = MinusRnd::where('jml', $total_salah)->first();
					$minus_rnd = $data->harga;
				}
				if ($inventori[$i]->barang->id == 25) {
					$karagenan = HistoryDistributor::where('users_id', Auth::user()->id)->where('barang_id', 25)->sum('jml');
					if ($karagenan >= 75) {
						$disc_karagenan = Setting::where('nama', 'disc_karagenan')->first();
						$harga_jual = (($harga_jual->harga - (($minus_rnd / 100) * $harga_jual->harga)) * $disc_karagenan->value) / 100;
					} else {
						$harga_jual = $harga_jual->harga - (($minus_rnd / 100) * $harga_jual->harga);
					}
				} else {
					$harga_jual = $harga_jual->harga - (($minus_rnd / 100) * $harga_jual->harga);
				}
				$produk[$i]['harga_jual'] = $harga_jual;
			}
		}

		$history = HistoryDistributor::where('users_id', Auth::user()->id)->get();
		$dist_now = HistoryDistributor::where('users_id', Auth::user()->id)->where('bulan_id', $bulan_now->id)->count();
		$harga_dist = Setting::where('nama', 'harga_dist')->first();
		$harga_jual = HargaJualProduk::where('bulan_id', $bulan_now->id)->where('tipe', 'jual')->orderBy('produk_id')->get();

		return view('peserta.distributor', compact('location', 'produk', 'history', 'dist_now', 'harga_jual', 'harga_dist'));
	}

	public function distributor_post(Request $request)
	{
		$this->authorize('peserta');
		$pendapatan = 0;
		$distributor = Setting::where('nama', 'harga_dist')->first();
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		foreach ($request->arr_id as $key => $value) {
			if ($request->arr_qty[$key] != null) {
				$new = new HistoryDistributor;
				$new->users_id = Auth::user()->id;
				$new->barang_id = $value;
				$new->bulan_id = $bulan_now->id;
				$new->jml = $request->arr_qty[$key];
				$new->subtotal = $request->arr_qty[$key] * $request->arr_harga[$key];
				$new->keterangan = "Hasil Penjualan";
				$pendapatan += $new->subtotal;
				$new->save();

				$inventori = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $value)->first();
				$inventori->tdk_terpakai -= $request->arr_qty[$key];
				$inventori->terpakai += $request->arr_qty[$key];
				$inventori->save();

				if ($value == 25) {
					$karagenan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 30)->first();
					$karagenan->tdk_terpakai -= $request->arr_qty[$key];
					$karagenan->terpakai += $request->arr_qty[$key];
					$karagenan->save();
				}
			}
		}
		$user = User::find(Auth::user()->id);
		$user->saldo += $pendapatan - $distributor->value;
		$user->save();

		$new = new HistoryDistributor;
		$new->users_id = Auth::user()->id;
		$new->bulan_id = $bulan_now->id;
		$new->jml = 1;
		$new->subtotal = $distributor->value;
		$new->keterangan = "Harga Distributor";
		$new->save();

		return redirect()->back()->with('success', 'Anda berhasil menjualkan produk bulan ini ke Distributor !');
	}

	public function supervisor()
	{
		$this->authorize('peserta');
		$now = date('H:i:s');
		$setting_link = Setting::where('nama', 'link_supervisor')->first();
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		if (strtolower($bulan_now->nama) == 'mei') {
			return redirect(route('peserta.home'));
		}
		$location = 'supervisor';
		$history = HistorySpvRnd::where('users_id', Auth::user()->id)->where('status', 'spv')->get();
		return view('peserta.supervisor', compact('location', 'history', 'setting_link'));
	}

	public function factory()
	{
		$this->authorize('peserta');
		$location = 'factory';
		$arr_history = array();
		$kunjungan = HistoryFactory::where('users_id', Auth::user()->id)->groupBy('kunjungan')->orderBy('kunjungan')->get();
		for ($i = 0; $i < count($kunjungan); $i++) {
			$arr_history[$i]['kunjungan'] = $kunjungan[$i]->kunjungan;
			$history = HistoryFactory::where('users_id', Auth::user()->id)->where('kunjungan', $kunjungan[$i]->kunjungan)->where('status', 'pakai')->get();
			$hasil = HistoryFactory::where('users_id', Auth::user()->id)->where('kunjungan', $kunjungan[$i]->kunjungan)->where('status', 'hasil')->first();
			$arr_history[$i]['history'] = $history;
			$arr_history[$i]['hasil'] = $hasil;
		}
		return view('peserta.factory', compact('location', 'arr_history'));
	}

	public function make_product(Request $request)
	{
		$this->authorize('peserta');
		$now = date('H:i:s');

		$jmlAsamLaktat = $request->jmlAsamLaktat;
		if ($jmlAsamLaktat <= 0) {
			return redirect()->back()->with('error', "Jumlah Asam Laktat tidak boleh 0 atau kurang");
		} else if (!is_numeric($jmlAsamLaktat)) {
			return redirect()->back()->with('error', "Jumlah Asam Laktat harus bernilai angka");
		}
		$jmlmetanol = $jmlAsamLaktat;
		$jmltoluene = $jmlAsamLaktat;
		$jmltin = round($jmlAsamLaktat * 0.1, 1);
		$jmlzinc = round($jmlAsamLaktat * 0.1, 1);
		$total = round(($jmlAsamLaktat + $jmlmetanol + $jmltoluene + $jmltin + $jmlzinc) * 0.7, 2);
		$inventory = Inventoris::where('users_id', Auth::user()->id)->get();
		$item = new Inventoris();
		$apakahSesuai = true;

		$requirement_alat = [
			'Evaporator' => 1,
			'Heat Exchanger' => 5,
			'Reaktor prepolymer' => 1,
			'Reaktor Lactide' => 1,
			'Reaktor Polimer' => 1,
			'Kolom Distilasi' => 2,
			'Alat Penyimpanan' => 5,
			'Alat pemompa' => 8,
			'Alat penyaring' => 1,
			'Larutan Asam Laktat' => $jmlAsamLaktat,
			'Metanol' => $jmlmetanol,
			'Toluene' => $jmltoluene,
			'Tin Octonoate' => $jmltin,
			'Zinc Diiminate' => $jmlzinc,
		];
		$arr_inven = [];
		$arr_larutan = [];
		foreach ($inventory as $item) {
			$arr_inven[$item->barang->nama] = $item->tdk_terpakai;
			if ($item->barang->nama == 'Larutan Asam Laktat') {
				$arr_larutan[] = $item;
			} elseif ($item->barang->nama == 'Metanol') {
				$arr_larutan[] = $item;
			} elseif ($item->barang->nama == 'Toluene') {
				$arr_larutan[] = $item;
			} elseif ($item->barang->nama == 'Tin Octonoate') {
				$arr_larutan[] = $item;
			} elseif ($item->barang->nama == 'Zinc Diiminate') {
				$arr_larutan[] = $item;
			}
		}

		$arr_kekurangan = [];

		foreach ($requirement_alat as $key => $value) {
			if (array_key_exists($key, $arr_inven)) {
				if ($arr_inven[$key] >= $value) {
				} else {
					$kurang_brp = $value - $arr_inven[$key];
					$arr_kekurangan[$key] = $kurang_brp;
					$apakahSesuai = false;
				}
			} else {
				$arr_kekurangan[$key] = $value;
				$apakahSesuai = false;
			}
		}
		if ($apakahSesuai == true) {
			// dump($arr_inven);
			// dd($total);
			foreach ($arr_larutan as $larutan) {
				$tdkterpakai = $larutan->tdk_terpakai;
				$terpakai = ($larutan->terpakai == null) ? 0 : $larutan->terpakai;

				if ($larutan->barang->nama == 'Larutan Asam Laktat') {
					$tdkterpakai -= $jmlAsamLaktat;
					$terpakai += $jmlAsamLaktat;
				} elseif ($larutan->barang->nama == 'Metanol') {
					$tdkterpakai -= $jmlmetanol;
					$terpakai += $jmlmetanol;
				} elseif ($larutan->barang->nama == 'Toluene') {
					$tdkterpakai -= $jmltoluene;
					$terpakai += $jmltoluene;
				} elseif ($larutan->barang->nama == 'Tin Octonoate') {
					$tdkterpakai -= $jmltin;
					$terpakai += $jmltin;
				} elseif ($larutan->barang->nama == 'Zinc Diiminate') {
					$tdkterpakai -= $jmlzinc;
					$terpakai += $jmlzinc;
				}

				$larutan->tdk_terpakai = $tdkterpakai;
				$larutan->terpakai = $terpakai;
				$larutan->save();
			}

			$pla = Barang::where('nama', 'PLA')->where('jenis', 'produk')->first();
			$idproduk = $pla->id;

			$checkPla = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $idproduk)->first();
			if ($checkPla == null) {
				$newInven = new Inventoris();
				$newInven->users_id = Auth::user()->id;
				$newInven->barang_id = $idproduk;
				$newInven->tdk_terpakai = $total;
				$newInven->save();
			} else {
				$plaTdkTerpakai = $checkPla->tdk_terpakai;
				$plaTdkTerpakai += $total;
				$checkPla->tdk_terpakai = $plaTdkTerpakai;
				$checkPla->save();
			}

			return redirect()->back()->with('success', "$total Kg PLA sudah terbuat");
		} else {
			// dump($arr_inven);
			// dd($arr_kekurangan);
			// return redirect()->back()->with('failed', $arr_kekurangan);
			return redirect()->back()->with('failed', 'Bahan tidak cukup');
		}
	}

	public function flip()
	{
		$this->authorize('peserta');
		$location = 'flip-card';
		$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 58)->first();
		$barang = Barang::where('jenis', '<>', 'produk')->where('jenis', '<>', 'bonus')->get();
		return view('peserta.flip-card', compact('location', 'barang', 'kesempatan'));
	}

	public function flip_post($var)
	{
		$this->authorize('peserta');
		$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $var)->first();
		$barang = Barang::where('id', $var)->first();
		$nama_barang = $barang->nama;
		if ($old != null) {
			$old->tdk_terpakai += 1;
			$old->save();
		} else {
			$new = new Inventoris;
			$new->users_id = Auth::user()->id;
			$new->barang_id = $var;
			$new->tdk_terpakai = 1;
			$new->save();
		}
		$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 58)->first();
		$kesempatan->tdk_terpakai -= 1;
		$kesempatan->save();
		return redirect(route('peserta.inventory'))->with('success', $nama_barang . ' berhasil didapatkan ! Cek Inventori sekarang');
	}

	public function flip_special()
	{
		$this->authorize('peserta');
		$location = 'flip-card-special';
		$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 59)->first();
		$barang = Barang::where('jenis', '=', 'bonus')->get();
		return view('peserta.flip-card-special', compact('location', 'barang', 'kesempatan'));
	}

	public function flip_post_special($var)
	{
		$this->authorize('peserta');
		$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $var)->first();
		$barang = Barang::where('id', $var)->first();
		$nama_barang = $barang->nama;
		if ($old != null) {
			$old->tdk_terpakai += 1;
			$old->save();
		} else {
			$new = new Inventoris;
			$new->users_id = Auth::user()->id;
			$new->barang_id = $var;
			$new->tdk_terpakai = 1;
			$new->save();
		}
		$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 59)->first();
		$kesempatan->tdk_terpakai -= 1;
		$kesempatan->save();
		return redirect(route('peserta.inventory'))->with('success', $nama_barang . ' berhasil didapatkan ! Cek Inventori sekarang');
	}

	public function redeemBonus($id_barang)
	{
		if ($id_barang == 60) {
			$gold = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 60)->first();
			if ($gold->tdk_terpakai > 0) {
				$gold->tdk_terpakai -= 1;
				$gold->save();
				$user = User::find(Auth::user()->id);
				$user->saldo += 15;
				$user->save();
				return redirect(route('peserta.inventory'))->with('success', 'Gold berhasil didapatkan !');
			}
		} else if ($id_barang == 61) {
			$gold = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 61)->first();
			if ($gold->tdk_terpakai > 0) {
				$gold->tdk_terpakai -= 1;
				$gold->save();
				$user = User::find(Auth::user()->id);
				$user->saldo += 15;
				$user->save();
				return redirect(route('peserta.inventory'))->with('success', 'Gold berhasil didapatkan !');
			}
		} else if ($id_barang == 62) {
			$diskon = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 62)->first();
			if ($diskon->tdk_terpakai > 0) {
				$diskon->tdk_terpakai -= 1;
				$diskon->save();
				$location = 'bazaar';
				$status = 'beli';
				$barang = Barang::where('jenis', '<>', 'produk')->get();
				return redirect(route('peserta.bazaar', compact('location', 'barang', 'status')))->with('diskon', 'Berhasil mendapatkan diskon 50% !');
			}
		} else if ($id_barang == 63) {
			$free_spv = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 63)->first();
			if ($free_spv->tdk_terpakai > 0) {
				$free_spv->tdk_terpakai -= 1;
				$free_spv->save();
				$time = Carbon::now();
				return redirect(route('peserta.inventory'))->with('success', 'Free konsultasi supervisor didapatkan ! Tunjukkan notifikasi ini ke supervisor ! Waktu redeem : ' . $time);
			}
		}

		return redirect(route('peserta.inventory'))->with('error', 'Tidak bisa redeem bonus!');
	}

	public function gathertown()
	{
		$this->authorize('peserta');
		$location = "gathertown";
		$tipe = "netral";
		$kesempatan = 0;

		// flipcard
		$kesempatanKalah = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 58)->first();
		$kesempatanMenang = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 65)->first();
		$special = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 59)->first();
		$barang = Barang::where('jenis', '<>', 'produk')->where('jenis', '<>', 'bonus')->orderBy('jenis')->orderBy('nama')->get();

		if ($kesempatanKalah != null && $kesempatanKalah->tdk_terpakai >= 1) {
			$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 58)->first();
			$tipe = "kalah";
			// $location = "Gathertown - Flipcard";
		} else if ($kesempatanMenang != null && $kesempatanMenang->tdk_terpakai >= 1) {
			$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 65)->first();
			$tipe = "menang";
			// $location = "Gathertown - Pilih Item";
		} else if ($special != null && $special->tdk_terpakai >= 1) {
			$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 59)->first();
			$tipe = "special";
			// $location = "Gathertown - Flipcard Special";
			$barang = Barang::where('jenis', '=', 'bonus')->get();
		}
		return view('peserta.gathertown', compact('location', 'tipe', 'barang', 'kesempatan'));
	}

	public function gathertown_get(Request $request)
	{
		$this->authorize('peserta');
		dd($request);
		$nama = Barang::where('id', $request->id)->first()->nama;
		return response()->json(
			view('peserta.gathertown', compact('nama'))->render(),
			200
		);
	}

	public function gathertown_post(Request $request)
	{
		$this->authorize('peserta');
		$nama_barang = Barang::where('id', $request->barang_id)->first()->nama;
		$old = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', $request->barang_id)->first();
		if ($old != null) {
			$old->tdk_terpakai += 1;
			$old->save();
		} else {
			$new = new Inventoris;
			$new->users_id = Auth::user()->id;
			$new->barang_id = $request->barang_id;
			$new->tdk_terpakai = 1;
			$new->save();
		}
		$kesempatan = Inventoris::where('users_id', Auth::user()->id)->where('barang_id', 65)->first();
		$kesempatan->tdk_terpakai -= 1;
		$kesempatan->save();
		return redirect(route('peserta.inventory'))->with('success', $nama_barang . ' berhasil didapatkan ! Cek Inventori sekarang');
	}
}
