<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Paginator::useTailwind();

        View::composer(['layouts.app', 'layouts.admin', 'auth.login'], function ($view) {
            $settings = [];
            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::map();
                }
            } catch (\Throwable) {
                $settings = [];
            }

            $view->with('siteSettings', $settings);
        });
    }
}
