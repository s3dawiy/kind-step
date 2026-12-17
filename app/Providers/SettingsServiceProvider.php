<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            if (app()->runningInConsole() || !Schema::hasTable('settings')) {
                return;
            }

            $settings = Setting::all()->pluck('value', 'key');

            if ($settings->has('site_name')) {
                Config::set('app.name', $settings->get('site_name'));
            }

            if ($settings->has('google_client_id')) {
                Config::set('services.google.client_id', $settings->get('google_client_id'));
            }

            if ($settings->has('google_client_secret')) {
                Config::set('services.google.client_secret', $settings->get('google_client_secret'));
            }

            if ($settings->has('google_redirect_url')) {
                Config::set('services.google.redirect', $settings->get('google_redirect_url'));
            }
        } catch (\Exception $e) {
            // Silently fail during migrations or if DB is not ready
        }
    }
}
