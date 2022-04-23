<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Bulan;
use App\Barang;
use App\HargaJualProduk;
use App\HistoryBank;
use App\HistoryDistributor;
use App\HistoryFactory;
use App\HistoryThrift;
use App\HistorySpvRnd;
use App\HistorySaldo;
use App\Inventoris;
use App\MinusRnd;
use App\Resep;
use App\Setting;
use App\User;

class AdminController extends Controller
{
	public function index()
	{
		$this->authorize('admin');
		if (Auth::user()->role == 'acara') {
			$bulan = Bulan::orderBy('jam_mulai', 'asc')->get();
			$barang = Barang::orderBy('jenis', 'asc')->get();
			$produk = Barang::where('jenis', 'produk')->get();
			$bahan = Barang::where('jenis', 'bahan')->orWhere('jenis', 'alat')->get();
			$minus_rnd = MinusRnd::orderBy('jml')->get();
			$setting = Setting::all();
			return view('admin.dashboard', compact('bulan', 'barang', 'minus_rnd', 'setting', 'produk', 'bahan'));
		} elseif (Auth::user()->role == 'rnd' || Auth::user()->role == 'factory') {
			$tim = User::where('role', 'peserta')->get();
			$produk = Barang::where('jenis', 'produk')->get();
			return view('admin.dashboard', compact('tim', 'produk'));
		} elseif (Auth::user()->role == 'gathertown') {
			$tim = User::where('role', 'peserta')->get();
			$alat = Barang::where('jenis', 'alat')->get();
			$bahan = Barang::where('jenis', 'bahan')->get();
			return view('admin.dashboard', compact('tim', 'alat', 'bahan'));
		} elseif (Auth::user()->role == 'supervisor') {
			$tim = User::where('role', 'peserta')->get();
			$now = date('H:i:s');
			$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
			$special = Setting::where('nama', 'special_spv')->first();
			return view('admin.dashboard', compact('tim', 'bulan_now', 'special'));
		}
		return view('admin.dashboard');
	}

	public function peserta()
	{
		$this->authorize('admin');
		if (Auth::user()->role == 'acara') {
			$peserta = User::where('role', 'peserta')->orderBy('id')->get();
			return view('admin.peserta.index', compact('peserta'));
		} else {
			return redirect(route('admin.dashboard'));
		}
	}

	public function add_bulan(Request $request)
	{
		$this->authorize('admin');
		$bulan = new Bulan;
		$bulan->nama = $request->namaBulan;
		$bulan->harga_spv = $request->hargaSpv;
		$bulan->jam_mulai = $request->jamMulai;
		$bulan->jam_selesai = $request->jamSelesai;
		$bulan->save();
		return redirect()->back()->with('success', 'Data bulan berhasil ditambahkan !');
	}

	public function add_barang(Request $request)
	{
		$this->authorize('admin');
		$barang = new Barang;
		$barang->nama = $request->namaBarang;
		$barang->harga_beli = $request->hargaBeli;
		$barang->harga_jual = $request->hargaJual;
		$barang->keterangan = $request->keterangan;
		$barang->jenis = $request->jenis;
		$barang->pembagi_waktu = $request->pembagi;
		$barang->pengali_waktu = $request->pengali;
		$barang->save();
		return redirect()->back()->with('success', 'Data barang berhasil ditambahkan !');
	}

	public function add_harga_produk(Request $request)
	{
		$this->authorize('admin');
		$hargaProduk = new HargaJualProduk;
		$hargaProduk->harga = $request->harga;
		$hargaProduk->bulan_id = $request->bulan;
		$hargaProduk->produk_id = $request->produk;
		$hargaProduk->tipe = $request->tipe;
		$hargaProduk->save();
		return redirect()->back()->with('success', 'Data harga produk bulan ' . $hargaProduk->bulan->nama . ' berhasil ditambahkan !');
	}

	public function add_minus_rnd(Request $request)
	{
		$this->authorize('admin');
		$minusRnd = new MinusRnd;
		$minusRnd->jml = $request->jumlahSalah;
		$minusRnd->harga = $request->hargaMinus;
		$minusRnd->save();
		return redirect()->back()->with('success', 'Data Minus RND berhasil ditambahkan !');
	}

	public function add_resep(Request $request)
	{
		$this->authorize('admin');
		$resep = new Resep;
		$resep->produk_id = $request->produk;
		$resep->bahan_id = $request->bahan;
		$resep->jml = $request->jumlah;
		$resep->status = $request->status;
		$resep->tipe = $request->tipe;
		$resep->save();
		return redirect()->back()->with('success', 'Data resep berhasil ditambahkan !');
	}

	public function view_harga_produk(Request $request)
	{
		$this->authorize('admin');
		$data = HargaJualProduk::where('bulan_id', $request->id_bulan)->get();
		$bulan = Bulan::find($request->id_bulan);
		$header = 'Harga Produk Bulan ' . $bulan->nama;
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.harga_produk', compact('data', 'header'))->render()
		), 200);
	}

	public function view_resep(Request $request)
	{
		$this->authorize('admin');
		$data = Resep::where('produk_id', $request->id_produk)->orderBy('tipe', 'asc')->get();
		$produk = Barang::find($request->id_produk);
		$header = 'Resep Produk ' . $produk->nama;
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.resep', compact('data', 'header'))->render()
		), 200);
	}

	public function view_bulan(Request $request)
	{
		$this->authorize('admin');
		$data = Bulan::find($request->id_bulan);
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.bulan', compact('data'))->render()
		), 200);
	}

	public function view_barang(Request $request)
	{
		$this->authorize('admin');
		$data = Barang::find($request->id_barang);
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.barang', compact('data'))->render()
		), 200);
	}

	public function view_minus_rnd(Request $request)
	{
		$this->authorize('admin');
		$data = MinusRnd::find($request->id_minus_rnd);
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.minus_rnd', compact('data'))->render()
		), 200);
	}

	public function view_setting(Request $request)
	{
		$this->authorize('admin');
		$data = Setting::find($request->id_setting);
		return response()->json(array(
			'msg' => view('admin.dashboard.ajax.setting', compact('data'))->render()
		), 200);
	}

	public function view_history_grocery(Request $request)
	{
		$this->authorize('admin');
		$data = HistoryThrift::where('users_id', $request->id_tim)->orderBy('created_at', 'desc')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_grocery', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_history_bank(Request $request)
	{
		$this->authorize('admin');
		$data = HistoryBank::where('users_id', $request->id_tim)->orderBy('transaksi_ke', 'asc')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_bank', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_history_rnd(Request $request)
	{
		$this->authorize('admin');
		$data = HistorySpvRnd::where('users_id', $request->id_tim)->where('status', 'rnd')->orderBy('produk_id')->orderBy('bulan_id')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_rnd', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_history_dist(Request $request)
	{
		$this->authorize('admin');
		$data = HistoryDistributor::where('users_id', $request->id_tim)->orderBy('bulan_id')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_dist', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_history_factory(Request $request)
	{
		$this->authorize('admin');
		$data = HistoryFactory::where('users_id', $request->id_tim)->orderBy('kunjungan')->orderBy('status', 'asc')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_factory', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_history_spv(Request $request)
	{
		$this->authorize('admin');
		$data = HistorySpvRnd::where('users_id', $request->id_tim)->where('status', 'spv')->orderBy('bulan_id')->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.history_spv', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_inventory(Request $request)
	{
		$this->authorize('admin');
		$data = Inventoris::where('users_id', $request->id_tim)->get();
		$tim = User::find($request->id_tim);
		return response()->json(array(
			'msg' => view('admin.peserta.modal.inventory', compact('data', 'tim'))->render()
		), 200);
	}

	public function view_rank(Request $request)
	{
		$this->authorize('admin');
		$arr_peserta = array();
		for ($i = 1; $i <= 10; $i++) {
			$peserta = User::find($i);
			$temp = 0;
			$temp_prod = 0;
			$inventory = Inventoris::where('users_id', $i)->get();
			foreach ($inventory as $item) {
				if ($item->barang->jenis == "alat") {
					$temp += $item->barang->harga_beli * $item->tdk_terpakai;
				}
				if ($item->barang->jenis == "produk") {
					$harga_jual = HargaJualProduk::where('bulan_id', 8)->where('produk_id', $item->barang->id)->where('tipe', 'jual')->first();
					$temp_prod += ($harga_jual->harga * 0.25) * $item->tdk_terpakai;
				}
			}
			$temp_utang = 0;
			$hist_pinjam = HistoryBank::where('users_id', $i)->where('status', 'pinjam')->sum('harga');
			$hist_bayar = HistoryBank::where('users_id', $i)->where('status', 'bayar')->sum('harga');
			$temp_utang = $hist_pinjam - $hist_bayar;
			$temp_utang = $temp_utang + ($temp_utang * 0.1);

			$arr_peserta[] = array("nama" => $peserta->name, "saldo" => $peserta->saldo, "inventory" => $temp, "produk" => $temp_prod, "utang" => $temp_utang, "total" => $temp + $peserta->saldo + $temp_prod - $temp_utang);
		}
		usort($arr_peserta, function ($item1, $item2) {
			return $item2['total'] <=> $item1['total'];
		});
		return response()->json(array(
			'msg' => view('admin.peserta.modal.rank_peserta', compact('arr_peserta'))->render()
		), 200);
	}

	public function update_bulan(Request $request)
	{
		$this->authorize('admin');
		$bulan = Bulan::find($request->id);
		$bulan->nama = $request->namaBulan;
		$bulan->harga_spv = $request->hargaSpv;
		$bulan->jam_mulai = $request->jamMulai;
		$bulan->jam_selesai = $request->jamSelesai;
		$bulan->save();
		return redirect()->back()->with('success', 'Data bulan berhasil di-update !');
	}

	public function update_barang(Request $request)
	{
		$this->authorize('admin');
		$barang = Barang::find($request->id);
		$barang->nama = $request->namaBarang;
		$barang->harga_beli = $request->hargaBeli;
		$barang->harga_jual = $request->hargaJual;
		$barang->keterangan = $request->keterangan;
		$barang->jenis = $request->jenis;
		$barang->pembagi_waktu = $request->pembagi;
		$barang->pengali_waktu = $request->pengali;
		$barang->save();
		return redirect()->back()->with('success', 'Data barang berhasil di-update !');
	}

	public function update_minus_rnd(Request $request)
	{
		$this->authorize('admin');
		$minusRnd = MinusRnd::find($request->id);
		$minusRnd->jml = $request->jumlahSalah;
		$minusRnd->harga = $request->hargaMinus;
		$minusRnd->save();
		return redirect()->back()->with('success', 'Data Minus RND berhasil di-update !');
	}

	public function update_harga_produk(Request $request)
	{
		$this->authorize('admin');
		foreach ($request->arr_id as $key => $value) {
			$hargaProduk = HargaJualProduk::find($value);
			$hargaProduk->harga = $request->arr_value[$key];
			$hargaProduk->save();
		}
		return redirect()->back()->with('success', 'Data harga produk berhasil di-update !');
	}

	public function update_resep(Request $request)
	{
		$this->authorize('admin');
		foreach ($request->arr_id as $key => $value) {
			$resep = Resep::find($value);
			$resep->jml = $request->arr_jumlah[$key];
			$resep->status = $request->arr_status[$key];
			$resep->save();
		}
		return redirect()->back()->with('success', 'Data resep berhasil di-update !');
	}

	public function update_setting(Request $request)
	{
		$this->authorize('admin');
		$setting = Setting::find($request->id);
		$setting->value = $request->value;
		$setting->save();
		return redirect()->back()->with('success', 'Setting ' . $setting->nama . ' berhasil di-update !');
	}

	public function update_saldo(Request $request)
	{
		$this->authorize('admin');
		$tim = User::find($request->id);
		$saldo_lama = $tim->saldo;
		if ($request->type == 'add') {
			$tim->saldo += $request->saldo;
		} else {
			$tim->saldo -= $request->saldo;
		}
		$saldo_baru = $tim->saldo;
		$tim->save();

		$history = new HistorySaldo;
		$history->users_id = $request->id;
		$history->type = $request->type;
		$history->saldo = $request->saldo;
		$history->saldo_lama = $saldo_lama;
		$history->saldo_baru = $saldo_baru;
		$history->save();

		return redirect()->back()->with('success', 'Saldo tim : ' . $tim->name . ' berhasil di-update ! Saldo lama : ' . number_format($saldo_lama) . ' & Saldo baru : ' . number_format($saldo_baru));
	}

	public function update_gdrive(Request $request)
	{
		$this->authorize('admin');
		$tim = User::find($request->id);
		$tim->gdrive = $request->gdrive;
		$tim->save();

		return redirect()->back()->with('success', 'Link G-drive tim : ' . $tim->name . ' berhasil di-update !');
	}

	public function update_rnd(Request $request)
	{
		$this->authorize('admin');
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		$tim = User::find($request->tim);
		$new = new HistorySpvRnd;
		$new->users_id = $request->tim;
		$new->bulan_id = $bulan_now->id;
		$new->produk_id = $request->produk;
		$new->status = 'rnd';
		$new->value = $request->status;
		$new->save();

		return redirect()->back()->with('success', 'Berhasil menambahkan pencatatan history ke data tim ' . $tim->name);
	}

	public function update_spv(Request $request)
	{
		$this->authorize('admin');
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		$tim = User::find($request->tim);
		if ($tim->saldo >= (int)$request->hargaSPV) {
			$tim->saldo -= (int)$request->hargaSPV;
			$tim->save();

			$new = new HistorySpvRnd;
			$new->users_id = $request->tim;
			$new->bulan_id = $bulan_now->id;
			$new->status = 'spv';
			$new->harga = (int)$request->hargaSPV;
			$new->save();
			return redirect()->back()->with('success', 'Berhasil menambahkan pencatatan history ke data ' . $tim->name);
		} else {
			return redirect()->back()->with('error', 'Saldo peserta tidak mencukupi !');
		}
	}

	public function update_factory(Request $request)
	{
		$this->authorize('admin');
		// cek stok bahan
		for ($i = 0; $i < count($request->arr_bahan); $i++) {
			$barang = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->arr_bahan[$i])->first();
			if ($barang != null) {
				$stok = $barang->tdk_terpakai;
			} else {
				$stok = 0;
			}
			if ($stok < $request->arr_jml[$i]) {
				return redirect()->back()->with('error', 'Tidak bisa produksi karena ada BAHAN yang kurang !');
			}
		}

		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		$last_kunjungan = HistoryFactory::where('users_id', $request->tim)->max('kunjungan');
		$last_kunjungan++;

		// cek sudah pernah produksi barang tsb ato belum, klo belum bakal cek stok & minus alat, klo udah pernah ya ga diapa2in
		$visit_before = HistoryFactory::where('users_id', $request->tim)->where('barang_id', $request->produk)->first();
		if ($visit_before == null) {
			$resep_alat = Resep::where('produk_id', $request->produk)->where('tipe', 'alat')->get();
			foreach ($resep_alat as $item) {
				$barang = Inventoris::where('users_id', $request->tim)->where('barang_id', $item->bahan_id)->first();
				if ($barang != null) {
					$stok = $barang->tdk_terpakai;
				} else {
					$stok = 0;
				}
				if ($stok < $item->jml) {
					return redirect()->back()->with('error', 'Tidak bisa produksi karena ada ALAT yang kurang !');
				}
			}
			foreach ($resep_alat as $item) {
				$barang = Inventoris::where('users_id', $request->tim)->where('barang_id', $item->bahan_id)->first();
				$barang->tdk_terpakai -= $item->jml;
				$barang->terpakai += $item->jml;
				$barang->save();
			}
		}

		#tambah hasil ke inventoris
		$produk = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->produk)->first();
		if ($produk != null) {
			$produk->tdk_terpakai += $request->jml_hasil;
			$produk->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $request->tim;
			$new->barang_id = $request->produk;
			$new->tdk_terpakai = $request->jml_hasil;
			$new->terpakai = 0;
			$new->save();
		}
		if ($request->produk == 25) {
			$karagenan = Inventoris::where('users_id', $request->tim)->where('barang_id', 30)->first();
			if ($karagenan != null) {
				$karagenan->tdk_terpakai += $request->jml_hasil;
				$karagenan->save();
			} else {
				$new = new Inventoris;
				$new->users_id = $request->tim;
				$new->barang_id = 30;
				$new->tdk_terpakai = $request->jml_hasil;
				$new->terpakai = 0;
				$new->save();
			}
		}

		//add barang pakai to history factory table
		for ($i = 0; $i < count($request->arr_bahan); $i++) {
			$barang = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->arr_bahan[$i])->first();
			$new = new HistoryFactory;
			$new->users_id = $request->tim;
			$new->barang_id = $request->arr_bahan[$i];
			$new->bulan_id = $bulan_now->id;
			$new->status = 'pakai';
			$new->jml = $request->arr_jml[$i];
			$new->kunjungan = $last_kunjungan;
			$new->save();
			$barang->tdk_terpakai -= $request->arr_jml[$i];
			$barang->terpakai += $request->arr_jml[$i];
			$barang->save();
			if ($request->arr_bahan[$i] == 30) {
				$karagenan = Inventoris::where('users_id', $request->tim)->where('barang_id', 25)->first();
				$karagenan->tdk_terpakai -= $request->arr_jml[$i];
				$karagenan->terpakai += $request->arr_jml[$i];
				$karagenan->save();
			}
		}

		//add barang hasil to history factory table
		$new = new HistoryFactory;
		$new->users_id = $request->tim;
		$new->barang_id = $request->produk;
		$new->bulan_id = $bulan_now->id;
		$new->status = 'hasil';
		$new->jml = $request->jml_hasil;
		$new->kunjungan = $last_kunjungan;
		$new->jam_selesai = date('H:i:s', strtotime('+' . round($request->waktu) . ' seconds', strtotime($now)));
		$new->save();

		$produk = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->produk)->first();
		return redirect()->back()->with('success', 'Produk ' . $produk->nama . ' berhasil diproduksi ! Waktu selesai produksi : ' . $new->jam_selesai);
	}

	public function update_gathertown_alat(Request $request)
	{
		//dd($request);
		$this->authorize('admin');

		$alat = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->alat)->first();
		if ($alat != null) {
			$alat->tdk_terpakai += 1;
			$alat->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $request->tim;
			$new->barang_id = $request->alat;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}

		$alat = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->alat)->first();
		return redirect()->back()->with('success', 'Alat berhasil ditambahkan !');
	}

	public function update_gathertown_bahan(Request $request)
	{
		$this->authorize('admin');

		$bahan = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->bahan)->first();
		if ($bahan != null) {
			$bahan->tdk_terpakai += 1;
			$bahan->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $request->tim;
			$new->barang_id = $request->bahan;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}

		$bahan = Inventoris::where('users_id', $request->tim)->where('barang_id', $request->alat)->first();
		return redirect()->back()->with('success',  'Barang berhasil ditambahkan !');
	}

	public function update_gathertown_menang_kalah(Request $request)
	{
		$this->authorize('admin');
		// dd($request);

		$menang = $request->timMenang;
		$kalah = $request->timKalah;

		$kekalahan = Inventoris::where('users_id', $kalah)->where('barang_id', 58)->first();
		if ($kekalahan != null) {
			$kekalahan->tdk_terpakai += 1;
			$kekalahan->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $kalah;
			$new->barang_id = 58;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}

		$kemenangan = Inventoris::where('users_id', $menang)->where('barang_id', 65)->first();
		if ($kemenangan != null) {
			$kemenangan->tdk_terpakai += 1;
			$kemenangan->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $menang;
			$new->barang_id = 65;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}
		Inventoris::where('users_id', $menang)->where('barang_id', 65)->first();

		return redirect()->back()->with('success', User::where('id', $menang)->first()->name . '(Menang) ' . User::where('id', $kalah)->first()->name . '(Kalah)');
	}

	public function update_gathertown_flipcard(Request $request)
	{
		$this->authorize('admin');

		$kesempatan = Inventoris::where('users_id', $request->tim)->where('barang_id', 58)->first();
		if ($kesempatan != null) {
			$kesempatan->tdk_terpakai += 1;
			$kesempatan->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $request->tim;
			$new->barang_id = 58;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}
		return redirect()->back()->with('success', 'Kesempatan flipcard berhasil ditambahkan !');
	}

	public function update_gathertown_flipcard_special(Request $request)
	{
		$this->authorize('admin');

		$kesempatan = Inventoris::where('users_id', $request->tim)->where('barang_id', 59)->first();
		if ($kesempatan != null) {
			$kesempatan->tdk_terpakai += 1;
			$kesempatan->save();
		} else {
			$new = new Inventoris;
			$new->users_id = $request->tim;
			$new->barang_id = 59;
			$new->tdk_terpakai = 1;
			$new->terpakai = 0;
			$new->save();
		}
		return redirect()->back()->with('success', 'Kesempatan flipcard special berhasil ditambahkan !');
	}

	public function get_factory_primer(Request $request)
	{
		$this->authorize('admin');
		$data = Resep::where('produk_id', $request->id_produk)->where('status', 'primer')->first();
		return response()->json(array(
			'msg' => $data->bahan->nama
		), 200);
	}

	public function get_factory_calc(Request $request)
	{
		$this->authorize('admin');
		$now = date('H:i:s');
		$status_rnd = HistorySpvRnd::where('users_id', $request->id_tim)->where('produk_id', $request->id_produk)->where('status', 'rnd')->where('value', 'benar')->first();
		if ($status_rnd != null) {
			$resep = Resep::where('produk_id', $request->id_produk)->where('tipe', '!=', 'alat')->orderBy('status', 'asc')->get();
			$data = array();
			for ($i = 0; $i < count($resep); $i++) {
				$data[$i]['id'] = $resep[$i]->bahan->id;
				$data[$i]['nama'] = $resep[$i]->bahan->nama;
				$data[$i]['satuan'] = $resep[$i]->bahan->keterangan;
				$data[$i]['jml'] = $resep[$i]->jml * $request->jml_primer;

				$barang = Inventoris::where('users_id', $request->id_tim)->where('barang_id', $resep[$i]->bahan->id)->first();
				if ($barang != null) {
					$pending = HistoryFactory::where('users_id', $request->id_tim)->where('barang_id', $resep[$i]->bahan->id)->where('jam_selesai', '>', $now)->get();
					if (count($pending) > 0) {
						$jumlah = 0;
						foreach ($pending as $value) {
							$jumlah += $value->jml;
						}
						$data[$i]['stok'] = $barang->tdk_terpakai - $jumlah;
					} else {
						$data[$i]['stok'] = $barang->tdk_terpakai;
					}
				} else {
					$data[$i]['stok'] = 0;
				}
			}

			// rumus tetap hitung waktu proses produk
			$produk = Barang::find($request->id_produk);
			if ($request->id_produk == 25) { //karagenan
				$jml_produk = 0.1 * ((0.6 * ($data[0]['jml'] + $data[3]['jml'])) + $data[2]['jml']);
			} else {
				$column_jml = array_column($data, 'jml');
				$sum = array_sum($column_jml);
				if ($request->id_produk == 27) { //selai stroberi
					$jml_produk = $sum / 0.35;
				} elseif ($request->id_produk == 28) { //susu kedelai
					$jml_produk = $sum / 0.485;
				} elseif ($request->id_produk == 29) { //gummy candy
					$jml_produk = $sum / 0.24;
				}
			}
			$waktu = $jml_produk * $produk->pengali_waktu / $produk->pembagi_waktu;
			if ($waktu > 60) {
				$menit = floor($waktu / 60);
				$detik = $waktu % 60;
				if ($menit < 10) {
					$menit = '0' . $menit;
				}
			} else {
				$menit = '00';
				$detik = round($waktu, 0);
			}
			if ($detik < 10) {
				$detik = '0' . $detik;
			}

			if ($request->id_produk != 25) {
				$jml_produk = floor($jml_produk);
			}
			return response()->json(array(
				'status' => 'aman',
				'msg' => view('admin.dashboard.ajax.factory', compact('data', 'jml_produk', 'menit', 'detik', 'waktu'))->render()
			), 200);
		} else {
			return response()->json(array(
				'status' => 'tidak aman',
			), 200);
		}
	}
}
