<?php

declare(strict_types=1);

namespace App\Providers;

use App\Scopes\TenantContext;
use App\Services\AuditService;
use App\Services\TranslationService;
use App\Support\Bus\CommandBus;
use App\Support\Bus\HandlerMap;
use App\Support\Bus\QueryBus;
use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for vertical slices architecture.
 *
 * Auto-loads routes and migrations from slice directories,
 * registers the CQRS infrastructure, and core services.
 */
class SliceServiceProvider extends ServiceProvider
{
    /**
     * The slices to load.
     *
     * @var array<string>
     */
    protected array $slices = [
        'Tenant',
        'Identity',
        'Catalog',
        'MenuPlanning',
        'CustomerManagement',
        'Ordering',
        'Billing',
        'Notifications',
        'Auditing',
        'Reporting',
        'Portal',
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerCoreServices();
        $this->registerHandlerMap();
        $this->registerBuses();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadSliceRoutes();
        $this->loadSliceMigrations();
    }

    /**
     * Register core services as singletons.
     */
    private function registerCoreServices(): void
    {
        // Tenant context - singleton for request lifecycle
        $this->app->singleton(TenantContext::class);

        // Snowflake ID generator - singleton
        $this->app->singleton(SnowflakeGenerator::class);

        // Translation service - can be transient
        $this->app->bind(TranslationService::class);

        // Audit service - uses request context
        $this->app->bind(AuditService::class);
    }

    /**
     * Register the handler map for commands and queries.
     */
    private function registerHandlerMap(): void
    {
        $this->app->singleton(HandlerMap::class, function () {
            $map = new HandlerMap;

            // Handler mappings are registered here as slices are built.
            // Each slice's commands and queries are mapped to their handlers.
            //
            // Example (to be added per slice):
            // $map->registerCommandHandler(
            //     CreateRecipeCommand::class,
            //     CreateRecipeHandler::class
            // );

            return $map;
        });
    }

    /**
     * Register the command and query buses.
     */
    private function registerBuses(): void
    {
        $this->app->singleton(CommandBus::class, function ($app) {
            return new CommandBus(
                container: $app,
                handlerMap: $app->make(HandlerMap::class),
            );
        });

        $this->app->singleton(QueryBus::class, function ($app) {
            return new QueryBus(
                container: $app,
                handlerMap: $app->make(HandlerMap::class),
            );
        });
    }

    /**
     * Load routes from each slice.
     */
    private function loadSliceRoutes(): void
    {
        foreach ($this->slices as $slice) {
            $routeFile = app_path("Slices/{$slice}/routes.php");

            if (file_exists($routeFile)) {
                $this->loadRoutesFrom($routeFile);
            }
        }
    }

    /**
     * Load migrations from each slice.
     */
    private function loadSliceMigrations(): void
    {
        foreach ($this->slices as $slice) {
            $migrationsPath = app_path("Slices/{$slice}/Migrations");

            if (is_dir($migrationsPath)) {
                $this->loadMigrationsFrom($migrationsPath);
            }
        }
    }
}
