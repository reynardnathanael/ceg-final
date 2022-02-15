<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Bulan;
use App\Setting;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
		date_default_timezone_set('Asia/Jakarta');

		View::composer(['layouts.mainweb', 'layouts.admin'], function($view)
        {
			$jam_sekarang = date('H:i:s');
			$view->with('game', Setting::where('nama', 'game')->first())
				->with('currMonth', Bulan::where('jam_mulai', '<', $jam_sekarang)->where('jam_selesai', '>', $jam_sekarang)->first())
				->with('sekarang', Carbon::now());
        });
    }
}
