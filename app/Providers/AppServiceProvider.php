<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('license-api', function (Request $request) {
            $key = $request->input('license_key');
            $hash = is_string($key) && $key !== '' ? hash('sha256', $key) : 'anon';

            return [
                Limit::perMinute(30)->by((string) $request->ip()),
                Limit::perMinute(10)->by($hash),
            ];
        });
    }
}
