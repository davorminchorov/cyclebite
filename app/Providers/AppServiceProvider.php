<?php

namespace App\Providers;

use CycleBite\Billing\Listeners\GenerateInvoiceOnOrderPlaced;
use CycleBite\Ordering\OrderPlaced;
use Illuminate\Support\Facades\Event;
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
    }

    /**
     * Register event listeners.
     */
    private function registerEventListeners(): void
    {
        // Generate invoice when an order is placed
        Event::listen(OrderPlaced::class, GenerateInvoiceOnOrderPlaced::class);
    }
}
