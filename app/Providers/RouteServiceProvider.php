<?php

namespace App\Providers;

use App\Http\Requests\Auth\VerifyOtpRequest;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register any additional services if necessary
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        // Booting phase: Executed before the provider is fully booted
        $this->app->booting(function () {
            // Can perform actions before booting
            logger('Booting the service provider');
        });

        // Booted phase: Executed after the provider has been fully booted
        $this->app->booted(function () {
            // Rate limiter or other post-bootstrap actions
            RateLimiter::for('verifyOtp', function (VerifyOtpRequest $request) {
                return Limit::perMinute(2)->by($request->ip());
            });
        });
    }
}
