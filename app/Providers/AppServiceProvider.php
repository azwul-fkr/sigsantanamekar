<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use App\Models\Village;
use App\Enums\ContentStatus;

use Illuminate\Support\Facades\URL;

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
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        Gate::before(function ($user, $ability) {
            return $user->hasRole('admin') ? true : null;
        });

        // Share village and system settings data globally to all views (used in footer, navbar, etc.)
        View::composer('*', function ($view) {
            try {
                $village = Village::where('status', ContentStatus::PUBLISHED)->first();
                $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                $village = null;
                $settings = [];
            }
            $view->with('_village', $village);
            $view->with('_settings', $settings);
        });
    }
}


