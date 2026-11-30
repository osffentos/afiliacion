<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Observers\AltaBajaAfiliadoSistemaObserver;
use App\Models\AltaBajaAfiliadoSistema;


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
        Schema::defaultStringLength(191);
        AltaBajaAfiliadoSistema::observe(AltaBajaAfiliadoSistemaObserver::class);

    }
}
