<?php

namespace App\Providers;

use App\Models\Objetossustraidos;
use App\Observers\ObjSustraObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Objetossustraidos::observe(ObjSustraObserver::class);
    }
}
