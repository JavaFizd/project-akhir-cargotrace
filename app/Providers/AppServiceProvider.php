<?php

namespace App\Providers;

use App\Models\Shipment;
use App\Models\Watchlist;
use App\Policies\ShipmentPolicy;
use App\Policies\WatchlistPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->isProduction() || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::policy(Shipment::class, ShipmentPolicy::class);
        Gate::policy(Watchlist::class, WatchlistPolicy::class);
    }
}
