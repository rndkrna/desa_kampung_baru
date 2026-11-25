<?php

namespace App\Providers;

use App\Models\Aspiration;
use App\Models\News;
use App\Models\ServiceRequest;
use App\Models\VillageProfile;
use App\Observers\AspirationObserver;
use App\Observers\NewsObserver;
use App\Observers\ServiceRequestObserver;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        // Fix untuk MySQL < 5.7.7 / MariaDB < 10.2.2 (key too long error)
        Builder::defaultStringLength(191);

        // Force HTTPS di production
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        // Share $villageProfile ke semua View & Component Blade
        View::composer('*', function ($view) {
            $view->with('villageProfile', VillageProfile::current());
        });

        // Register Eloquent Observers for Audit Logging
        News::observe(NewsObserver::class);
        Aspiration::observe(AspirationObserver::class);
        ServiceRequest::observe(ServiceRequestObserver::class);
    }
}
