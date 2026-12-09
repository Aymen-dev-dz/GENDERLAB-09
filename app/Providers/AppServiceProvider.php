<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        $rootUrl = config('app.url');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            if ((!$rootUrl || str_contains($rootUrl, '127.0.0.1') || str_contains($rootUrl, 'localhost')) && env('RENDER_EXTERNAL_URL')) {
                $rootUrl = env('RENDER_EXTERNAL_URL');
            }
        }

        if ($rootUrl) {
            URL::forceRootUrl($rootUrl);
        }
    }
}
