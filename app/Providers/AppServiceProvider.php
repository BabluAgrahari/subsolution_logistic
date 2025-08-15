<?php

namespace App\Providers;

use App\Models\Shipment;
use App\Observers\ShipmentObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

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
        $this->app->bind('request', function () {
            return \Illuminate\Http\Request::capture();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        // Paginator::useBootstrap();
        //URL::forceScheme('https');

        Paginator::defaultView('pagination');

        // Register Shipment Observer
        Shipment::observe(ShipmentObserver::class);
    }
}
