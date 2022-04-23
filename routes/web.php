<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Bulan;
use App\Setting;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->group(function () {
	Route::get('/', function () {
		if (Auth::user()->role != "peserta") {
			return redirect(route('admin.dashboard'));
		} else {
			return redirect(route('peserta.home'));
		}
	});

	Route::name('admin.')->group(function () {
		Route::get('/dashboard', 'AdminController@index')->name('dashboard');
		Route::get('/peserta', 'AdminController@peserta')->name('peserta');

		Route::post('/update/rnd', 'AdminController@update_rnd')->name('update.rnd');
		Route::post('/update/spv', 'AdminController@update_spv')->name('update.spv');
		Route::post('/update/factory', 'AdminController@update_factory')->name('update.factory');
		Route::post('/update/gathertown/alat', 'AdminController@update_gathertown_alat')->name('update.gathertown.alat');
		Route::post('/update/gathertown/bahan', 'AdminController@update_gathertown_bahan')->name('update.gathertown.bahan');
		Route::post('/update/gathertown/pemenang', 'AdminController@update_gathertown_menang_kalah')->name('update.gathertown.menang-kalah');
		Route::post('/update/gathertown/flipcard', 'AdminController@update_gathertown_flipcard')->name('update.gathertown.flipcard');
		Route::post('/update/gathertown/flipcard_special', 'AdminController@update_gathertown_flipcard_special')->name('update.gathertown.flipcard-special');
		Route::post('/get/factory/primer', 'AdminController@get_factory_primer')->name('get.factory.primer');
		Route::post('/get/factory/calc', 'AdminController@get_factory_calc')->name('get.factory.calc');

		Route::name('peserta.')->group(function () {
			Route::post('/update/saldo', 'AdminController@update_saldo')->name('update.saldo');
			Route::post('/update/gdrive', 'AdminController@update_gdrive')->name('update.gdrive');

			Route::name('view.')->group(function () {
				Route::post('/history_thrift/v', 'AdminController@view_history_thrift')->name('history_thrift');
				Route::post('/history_bank/v', 'AdminController@view_history_bank')->name('history_bank');
				Route::post('/history_rnd/v', 'AdminController@view_history_rnd')->name('history_rnd');
				Route::post('/history_spv/v', 'AdminController@view_history_spv')->name('history_spv');
				Route::post('/history_dist/v', 'AdminController@view_history_dist')->name('history_dist');
				Route::post('/history_factory/v', 'AdminController@view_history_factory')->name('history_factory');
				Route::post('/inventory/v', 'AdminController@view_inventory')->name('inventory');
				Route::post('/rank/v', 'AdminController@view_rank')->name('rank');
			});
		});

		Route::name('add.')->group(function () {
			Route::post('/bulan', 'AdminController@add_bulan')->name('bulan');
			Route::post('/barang', 'AdminController@add_barang')->name('barang');
			Route::post('/harga_produk', 'AdminController@add_harga_produk')->name('harga_produk');
			Route::post('/minus_rnd', 'AdminController@add_minus_rnd')->name('minus_rnd');
			Route::post('/resep', 'AdminController@add_resep')->name('resep');
		});

		Route::name('view.')->group(function () {
			Route::post('/harga_produk/v', 'AdminController@view_harga_produk')->name('harga_produk');
			Route::post('/resep/v', 'AdminController@view_resep')->name('resep');
			Route::post('/bulan/v', 'AdminController@view_bulan')->name('bulan');
			Route::post('/barang/v', 'AdminController@view_barang')->name('barang');
			Route::post('/minus_rnd/v', 'AdminController@view_minus_rnd')->name('minus_rnd');
			Route::post('/setting/v', 'AdminController@view_setting')->name('setting');
		});

		Route::name('update.')->group(function () {
			Route::post('/harga_produk/u', 'AdminController@update_harga_produk')->name('harga_produk');
			Route::post('/resep/u', 'AdminController@update_resep')->name('resep');
			Route::post('/bulan/u', 'AdminController@update_bulan')->name('bulan');
			Route::post('/barang/u', 'AdminController@update_barang')->name('barang');
			Route::post('/minus_rnd/u', 'AdminController@update_minus_rnd')->name('minus_rnd');
			Route::post('/setting/u', 'AdminController@update_setting')->name('setting');
		});
	});

	Route::name('peserta.')->group(function () {
		Route::get('/home', 'PesertaController@index')->name('home');

		$game = Setting::where('nama', 'game')->first();
		$now = date('H:i:s');
		$bulan_now = Bulan::where('jam_mulai', '<=', $now)->where('jam_selesai', '>=', $now)->first();
		if ($game->value == 'available' && $bulan_now != null) {
			if ($bulan_now->nama != "baca_modul" && $bulan_now->nama != "prep_presentasi") {
				Route::get('/inventory', 'PesertaController@inventory')->name('inventory');

				Route::get('/thrift/{status?}', 'PesertaController@thrift')->name('thrift');
				Route::post('/thrift/jualbeli/submit', 'PesertaController@thrift_post')->name('thrift.post');
				Route::post('/thrift/getPrice', 'PesertaController@thrift_getPrice')->name('thrift.getPrice');

				Route::get('/bazaar/{status?}', 'PesertaController@bazaar')->name('bazaar');
				Route::post('/bazaar/jualbeli/submit', 'PesertaController@bazaar_post')->name('bazaar.post');
				Route::post('/bazaar/getPrice', 'PesertaController@bazaar_getPrice')->name('bazaar.getPrice');

				Route::post('/bonus/redeem/{id_barang}', 'PesertaController@redeemBonus')->name('bonus.redeem');

				Route::group(['middleware' => 'prevent-back-history'], function () {
					Auth::routes();
					// Route::get('/flip-card', 'PesertaController@flip')->name('flip-card');
					Route::post('/flip-card/submit/{var?}', 'PesertaController@flip_post')->name('flip-card.post');
					// Route::get('/flip-card-special', 'PesertaController@flip_special')->name('flip-card-special');
					Route::post('/flip-card-special/submit/{var?}', 'PesertaController@flip_post_special')->name('flip-card-special.post');
					Route::get('/gathertown', 'PesertaController@gathertown')->name('gathertown');
					Route::get('/gathertown/get', 'PesertaController@gathertown_get')->name('gathertown.get');
					Route::post('/gathertown/submit/{var?}', 'PesertaController@gathertown_post')->name('gathertown.post');
				});

				Route::get('/bank', 'PesertaController@bank')->name('bank');
				Route::post('/bank/post', 'PesertaController@bank_post')->name('bank.post');

				Route::get('/rnd', 'PesertaController@rnd')->name('rnd');

				Route::get('/distributor', 'PesertaController@distributor')->name('distributor');
				Route::post('/distributor/post', 'PesertaController@distributor_post')->name('distributor.post');

				Route::get('/supervisor', 'PesertaController@supervisor')->name('supervisor');

				Route::get('/factory', 'PesertaController@factory')->name('factory');
				Route::post('/factory/make-product', 'PesertaController@make_product')->name('factory.make-product');
			} else {
				Route::get('/inventory', function () {
					return redirect(route('peserta.home'));
				})->name('inventory');

				Route::get('/thrift/{status?}', function () {
					return redirect(route('peserta.home'));
				})->name('thrift');

				Route::get('/bazaar/{status?}', function () {
					return redirect(route('peserta.home'));
				})->name('bazaar');

				Route::get('/bank', function () {
					return redirect(route('peserta.home'));
				})->name('bank');

				Route::get('/rnd', function () {
					return redirect(route('peserta.home'));
				})->name('rnd');

				Route::get('/distributor', function () {
					return redirect(route('peserta.home'));
				})->name('distributor');

				Route::get('/supervisor', function () {
					return redirect(route('peserta.home'));
				})->name('supervisor');

				Route::get('/factory', function () {
					return redirect(route('peserta.home'));
				})->name('factory');
			}
		} else {
			Route::get('/inventory', function () {
				return redirect(route('peserta.home'));
			})->name('inventory');

			Route::get('/thrift/{status?}', function () {
				return redirect(route('peserta.home'));
			})->name('thrift');

			Route::get('/bazaar/{status?}', function () {
				return redirect(route('peserta.home'));
			})->name('bazaar');

			Route::get('/bank', function () {
				return redirect(route('peserta.home'));
			})->name('bank');

			Route::get('/rnd', function () {
				return redirect(route('peserta.home'));
			})->name('rnd');

			Route::get('/distributor', function () {
				return redirect(route('peserta.home'));
			})->name('distributor');

			Route::get('/supervisor', function () {
				return redirect(route('peserta.home'));
			})->name('supervisor');

			Route::get('/factory', function () {
				return redirect(route('peserta.home'));
			})->name('factory');
		}
	});
});

Route::get('/maintenance', function () {
	return view('maintenance');
});

Auth::routes(['register' => false]);
