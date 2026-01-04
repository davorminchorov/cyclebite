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
use CycleBite\Identity\AcceptInvitation\AcceptInvitationCommand;
use CycleBite\Identity\AcceptInvitation\AcceptInvitationHandler;
use CycleBite\Identity\AssignRole\AssignRoleCommand;
use CycleBite\Identity\AssignRole\AssignRoleHandler;
use CycleBite\Identity\DeactivateUser\DeactivateUserCommand;
use CycleBite\Identity\DeactivateUser\DeactivateUserHandler;
use CycleBite\Identity\GetStaffDirectory\GetStaffDirectoryHandler;
use CycleBite\Identity\GetStaffDirectory\GetStaffDirectoryQuery;
use CycleBite\Identity\GetUserPermissions\GetUserPermissionsHandler;
use CycleBite\Identity\GetUserPermissions\GetUserPermissionsQuery;
use CycleBite\Identity\InviteStaffMember\InviteStaffMemberCommand;
use CycleBite\Identity\InviteStaffMember\InviteStaffMemberHandler;
use CycleBite\Identity\Login\LoginCommand;
use CycleBite\Identity\Login\LoginHandler;
use CycleBite\Identity\Logout\LogoutCommand;
use CycleBite\Identity\Logout\LogoutHandler;
use CycleBite\Identity\RefreshToken\RefreshTokenCommand;
use CycleBite\Identity\RefreshToken\RefreshTokenHandler;
use CycleBite\Tenant\ArchiveTenant\ArchiveTenantCommand;
use CycleBite\Tenant\ArchiveTenant\ArchiveTenantHandler;
use CycleBite\Tenant\ConfigureMealPeriods\ConfigureMealPeriodsCommand;
use CycleBite\Tenant\ConfigureMealPeriods\ConfigureMealPeriodsHandler;
use CycleBite\Tenant\ConfigureSettings\ConfigureSettingsCommand;
use CycleBite\Tenant\ConfigureSettings\ConfigureSettingsHandler;
use CycleBite\Tenant\GetBillingOverview\GetBillingOverviewHandler;
use CycleBite\Tenant\GetBillingOverview\GetBillingOverviewQuery;
use CycleBite\Tenant\GetTenantDashboard\GetTenantDashboardHandler;
use CycleBite\Tenant\GetTenantDashboard\GetTenantDashboardQuery;
use CycleBite\Tenant\GetTenantSettings\GetTenantSettingsHandler;
use CycleBite\Tenant\GetTenantSettings\GetTenantSettingsQuery;
use CycleBite\Tenant\ReactivateTenant\ReactivateTenantCommand;
use CycleBite\Tenant\ReactivateTenant\ReactivateTenantHandler;
use CycleBite\Tenant\RegisterTenant\RegisterTenantCommand;
use CycleBite\Tenant\RegisterTenant\RegisterTenantHandler;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for vertical slices architecture.
 *
 * Auto-loads routes from slice directories under CycleBite/,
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

            // Tenant slice handlers
            $map->registerCommandHandler(RegisterTenantCommand::class, RegisterTenantHandler::class);
            $map->registerCommandHandler(ConfigureSettingsCommand::class, ConfigureSettingsHandler::class);
            $map->registerCommandHandler(ConfigureMealPeriodsCommand::class, ConfigureMealPeriodsHandler::class);
            $map->registerCommandHandler(ArchiveTenantCommand::class, ArchiveTenantHandler::class);
            $map->registerCommandHandler(ReactivateTenantCommand::class, ReactivateTenantHandler::class);

            $map->registerQueryHandler(GetTenantSettingsQuery::class, GetTenantSettingsHandler::class);
            $map->registerQueryHandler(GetTenantDashboardQuery::class, GetTenantDashboardHandler::class);
            $map->registerQueryHandler(GetBillingOverviewQuery::class, GetBillingOverviewHandler::class);

            // Identity slice handlers
            $map->registerCommandHandler(InviteStaffMemberCommand::class, InviteStaffMemberHandler::class);
            $map->registerCommandHandler(AcceptInvitationCommand::class, AcceptInvitationHandler::class);
            $map->registerCommandHandler(LoginCommand::class, LoginHandler::class);
            $map->registerCommandHandler(LogoutCommand::class, LogoutHandler::class);
            $map->registerCommandHandler(RefreshTokenCommand::class, RefreshTokenHandler::class);
            $map->registerCommandHandler(AssignRoleCommand::class, AssignRoleHandler::class);
            $map->registerCommandHandler(DeactivateUserCommand::class, DeactivateUserHandler::class);

            $map->registerQueryHandler(GetStaffDirectoryQuery::class, GetStaffDirectoryHandler::class);
            $map->registerQueryHandler(GetUserPermissionsQuery::class, GetUserPermissionsHandler::class);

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
            $routeFile = base_path("CycleBite/{$slice}/routes.php");

            if (file_exists($routeFile)) {
                $this->loadRoutesFrom($routeFile);
            }
        }
    }
}
