<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $appUrl = (string) config('app.url');
        $appHost = parse_url($appUrl, PHP_URL_HOST);
        $requestHost = $this->app->runningInConsole() ? $appHost : request()->getHost();

        if (is_string($appHost) && $requestHost === $appHost && str_starts_with($appUrl, 'https://')) {
            URL::forceScheme('https');
        }
    }
}
