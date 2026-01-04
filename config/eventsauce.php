<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Connection
    |--------------------------------------------------------------------------
    |
    | The default database connection to use for storing events.
    |
    */
    'connection' => env('EVENTSAUCE_CONNECTION', env('DB_CONNECTION', 'mysql')),

    /*
    |--------------------------------------------------------------------------
    | Aggregate Roots
    |--------------------------------------------------------------------------
    |
    | Register your aggregate roots here. Each aggregate should have its own
    | event table for better performance and isolation.
    |
    | Format: 'AggregateClassName' => 'table_name_for_events'
    |
    */
    'aggregates' => [
        // Phase 1: Menu Management
        // App\Slices\Tenant\Aggregates\TenantAggregate::class => 'tenant_events',
        // App\Slices\Identity\Aggregates\UserAggregate::class => 'user_events',
        // App\Slices\Catalog\Aggregates\RecipeAggregate::class => 'recipe_events',
        // App\Slices\Catalog\Aggregates\CategoryAggregate::class => 'category_events',
        // App\Slices\MenuPlanning\Aggregates\CycleMenuAggregate::class => 'menu_events',

        // Phase 2: Customer & Ordering
        // App\Slices\CustomerManagement\Aggregates\CustomerAggregate::class => 'customer_events',
        // App\Slices\Ordering\Aggregates\OrderAggregate::class => 'order_events',
        // App\Slices\Billing\Aggregates\InvoiceAggregate::class => 'invoice_events',
    ],

    /*
    |--------------------------------------------------------------------------
    | Projector Queue
    |--------------------------------------------------------------------------
    |
    | The queue to use for projector processing.
    |
    */
    'projector_queue' => env('EVENTSAUCE_PROJECTOR_QUEUE', 'projections'),

    /*
    |--------------------------------------------------------------------------
    | Event Dispatch Mode
    |--------------------------------------------------------------------------
    |
    | How events should be dispatched to consumers:
    | - 'sync': Immediately (for testing or simple cases)
    | - 'queued': Via queue (default, for production)
    |
    */
    'dispatch_mode' => env('EVENTSAUCE_DISPATCH_MODE', 'queued'),
];
