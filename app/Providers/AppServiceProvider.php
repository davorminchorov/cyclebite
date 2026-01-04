<?php

namespace App\Providers;

use CycleBite\Billing\Listeners\GenerateInvoiceOnOrderPlaced;
use CycleBite\Ordering\OrderPlaced;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->registerEventListeners();
        $this->configureRateLimiting();
    }

    /**
     * Register event listeners.
     */
    private function registerEventListeners(): void
    {
        // Generate invoice when an order is placed
        Event::listen(OrderPlaced::class, GenerateInvoiceOnOrderPlaced::class);
    }

    /**
     * Configure rate limiting for the application.
     */
    private function configureRateLimiting(): void
    {
        // Portal authentication rate limiting - 5 attempts per minute per IP
        RateLimiter::for('portal-auth', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Portal API rate limiting - 60 requests per minute per customer
        RateLimiter::for('portal-api', function (Request $request) {
            $user = $request->user('sanctum');

            return Limit::perMinute(60)->by($user?->id ?: $request->ip());
        });
    }
}
