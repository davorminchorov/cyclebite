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
use CycleBite\Identity\GetCurrentUser\GetCurrentUserHandler;
use CycleBite\Identity\GetCurrentUser\GetCurrentUserQuery;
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
use CycleBite\Identity\Register\RegisterCommand;
use CycleBite\Identity\Register\RegisterHandler;
use CycleBite\MenuPlanning\AddMenuDay\AddMenuDayCommand;
use CycleBite\MenuPlanning\AddMenuDay\AddMenuDayHandler;
use CycleBite\MenuPlanning\ApproveMenu\ApproveMenuCommand;
use CycleBite\MenuPlanning\ApproveMenu\ApproveMenuHandler;
use CycleBite\MenuPlanning\ArchiveMenu\ArchiveMenuCommand;
use CycleBite\MenuPlanning\ArchiveMenu\ArchiveMenuHandler;
use CycleBite\MenuPlanning\AssignRecipeToSlot\AssignRecipeToSlotCommand;
use CycleBite\MenuPlanning\AssignRecipeToSlot\AssignRecipeToSlotHandler;
use CycleBite\MenuPlanning\CreateCycleMenu\CreateCycleMenuCommand;
use CycleBite\MenuPlanning\CreateCycleMenu\CreateCycleMenuHandler;
use CycleBite\MenuPlanning\GetApprovalQueue\GetApprovalQueueHandler;
use CycleBite\MenuPlanning\GetApprovalQueue\GetApprovalQueueQuery;
use CycleBite\MenuPlanning\GetCycleMenuDetail\GetCycleMenuDetailHandler;
use CycleBite\MenuPlanning\GetCycleMenuDetail\GetCycleMenuDetailQuery;
use CycleBite\MenuPlanning\GetCycleMenuList\GetCycleMenuListHandler;
use CycleBite\MenuPlanning\GetCycleMenuList\GetCycleMenuListQuery;
use CycleBite\MenuPlanning\GetPublishedMenuCalendar\GetPublishedMenuCalendarHandler;
use CycleBite\MenuPlanning\GetPublishedMenuCalendar\GetPublishedMenuCalendarQuery;
use CycleBite\MenuPlanning\PauseMenu\PauseMenuCommand;
use CycleBite\MenuPlanning\PauseMenu\PauseMenuHandler;
use CycleBite\MenuPlanning\PublishMenu\PublishMenuCommand;
use CycleBite\MenuPlanning\PublishMenu\PublishMenuHandler;
use CycleBite\MenuPlanning\RejectMenu\RejectMenuCommand;
use CycleBite\MenuPlanning\RejectMenu\RejectMenuHandler;
use CycleBite\MenuPlanning\RemoveRecipeFromSlot\RemoveRecipeFromSlotCommand;
use CycleBite\MenuPlanning\RemoveRecipeFromSlot\RemoveRecipeFromSlotHandler;
use CycleBite\MenuPlanning\ResumeMenu\ResumeMenuCommand;
use CycleBite\MenuPlanning\ResumeMenu\ResumeMenuHandler;
use CycleBite\MenuPlanning\SubmitForReview\SubmitForReviewCommand;
use CycleBite\MenuPlanning\SubmitForReview\SubmitForReviewHandler;
use CycleBite\MenuPlanning\UpdateCycleMenu\UpdateCycleMenuCommand;
use CycleBite\MenuPlanning\UpdateCycleMenu\UpdateCycleMenuHandler;
use CycleBite\Onboarding\CompleteOnboarding\CompleteOnboardingCommand;
use CycleBite\Onboarding\CompleteOnboarding\CompleteOnboardingHandler;
use CycleBite\Onboarding\GetOnboardingProgress\GetOnboardingProgressHandler;
use CycleBite\Onboarding\GetOnboardingProgress\GetOnboardingProgressQuery;
use CycleBite\CustomerManagement\AddAllergen\AddAllergenCommand;
use CycleBite\CustomerManagement\AddAllergen\AddAllergenHandler;
use CycleBite\Ordering\ApproveModification\ApproveModificationCommand;
use CycleBite\Ordering\ApproveModification\ApproveModificationHandler;
use CycleBite\Ordering\CancelOrder\CancelOrderCommand;
use CycleBite\Ordering\CancelOrder\CancelOrderHandler;
use CycleBite\Ordering\CompleteOrder\CompleteOrderCommand;
use CycleBite\Ordering\CompleteOrder\CompleteOrderHandler;
use CycleBite\Ordering\ConfirmOrder\ConfirmOrderCommand;
use CycleBite\Ordering\ConfirmOrder\ConfirmOrderHandler;
use CycleBite\Ordering\GetActiveOrders\GetActiveOrdersHandler;
use CycleBite\Ordering\GetActiveOrders\GetActiveOrdersQuery;
use CycleBite\Ordering\GetCustomerOrderHistory\GetCustomerOrderHistoryHandler;
use CycleBite\Ordering\GetCustomerOrderHistory\GetCustomerOrderHistoryQuery;
use CycleBite\Ordering\GetKitchenDisplay\GetKitchenDisplayHandler;
use CycleBite\Ordering\GetKitchenDisplay\GetKitchenDisplayQuery;
use CycleBite\Ordering\GetOrderDetail\GetOrderDetailHandler;
use CycleBite\Ordering\GetOrderDetail\GetOrderDetailQuery;
use CycleBite\Ordering\MarkDelivered\MarkDeliveredCommand;
use CycleBite\Ordering\MarkDelivered\MarkDeliveredHandler;
use CycleBite\Ordering\MarkReady\MarkReadyCommand;
use CycleBite\Ordering\MarkReady\MarkReadyHandler;
use CycleBite\Ordering\PlaceOrder\PlaceOrderCommand;
use CycleBite\Ordering\PlaceOrder\PlaceOrderHandler;
use CycleBite\Ordering\RejectModification\RejectModificationCommand;
use CycleBite\Ordering\RejectModification\RejectModificationHandler;
use CycleBite\Ordering\RequestOrderModification\RequestOrderModificationCommand;
use CycleBite\Ordering\RequestOrderModification\RequestOrderModificationHandler;
use CycleBite\Ordering\StartPreparation\StartPreparationCommand;
use CycleBite\Ordering\StartPreparation\StartPreparationHandler;
use CycleBite\Billing\AmendInvoice\AmendInvoiceCommand;
use CycleBite\Billing\AmendInvoice\AmendInvoiceHandler;
use CycleBite\Billing\CancelInvoice\CancelInvoiceCommand;
use CycleBite\Billing\CancelInvoice\CancelInvoiceHandler;
use CycleBite\Billing\GenerateInvoice\GenerateInvoiceCommand;
use CycleBite\Billing\GenerateInvoice\GenerateInvoiceHandler;
use CycleBite\Billing\GetInvoiceDetail\GetInvoiceDetailHandler;
use CycleBite\Billing\GetInvoiceDetail\GetInvoiceDetailQuery;
use CycleBite\Billing\GetInvoiceList\GetInvoiceListHandler;
use CycleBite\Billing\GetInvoiceList\GetInvoiceListQuery;
use CycleBite\Billing\GetOutstandingInvoices\GetOutstandingInvoicesHandler;
use CycleBite\Billing\GetOutstandingInvoices\GetOutstandingInvoicesQuery;
use CycleBite\Billing\GetPaymentHistory\GetPaymentHistoryHandler;
use CycleBite\Billing\GetPaymentHistory\GetPaymentHistoryQuery;
use CycleBite\Billing\MarkOverdue\MarkOverdueCommand;
use CycleBite\Billing\MarkOverdue\MarkOverdueHandler;
use CycleBite\Billing\RecordPayment\RecordPaymentCommand;
use CycleBite\Billing\RecordPayment\RecordPaymentHandler;
use CycleBite\Billing\SendInvoice\SendInvoiceCommand;
use CycleBite\Billing\SendInvoice\SendInvoiceHandler;
use CycleBite\CustomerManagement\AddDietaryPattern\AddDietaryPatternCommand;
use CycleBite\CustomerManagement\AddDietaryPattern\AddDietaryPatternHandler;
use CycleBite\CustomerManagement\CreateCustomer\CreateCustomerCommand;
use CycleBite\CustomerManagement\CreateCustomer\CreateCustomerHandler;
use CycleBite\CustomerManagement\DeleteCustomer\DeleteCustomerCommand;
use CycleBite\CustomerManagement\DeleteCustomer\DeleteCustomerHandler;
use CycleBite\CustomerManagement\GetCustomerDietaryProfile\GetCustomerDietaryProfileHandler;
use CycleBite\CustomerManagement\GetCustomerDietaryProfile\GetCustomerDietaryProfileQuery;
use CycleBite\CustomerManagement\GetCustomerDirectory\GetCustomerDirectoryHandler;
use CycleBite\CustomerManagement\GetCustomerDirectory\GetCustomerDirectoryQuery;
use CycleBite\CustomerManagement\GetCustomerMenuView\GetCustomerMenuViewHandler;
use CycleBite\CustomerManagement\GetCustomerMenuView\GetCustomerMenuViewQuery;
use CycleBite\CustomerManagement\GetCustomerProfile\GetCustomerProfileHandler;
use CycleBite\CustomerManagement\GetCustomerProfile\GetCustomerProfileQuery;
use CycleBite\CustomerManagement\RemoveAllergen\RemoveAllergenCommand;
use CycleBite\CustomerManagement\RemoveAllergen\RemoveAllergenHandler;
use CycleBite\CustomerManagement\RemoveDietaryPattern\RemoveDietaryPatternCommand;
use CycleBite\CustomerManagement\RemoveDietaryPattern\RemoveDietaryPatternHandler;
use CycleBite\CustomerManagement\SelectCycleMenu\SelectCycleMenuCommand;
use CycleBite\CustomerManagement\SelectCycleMenu\SelectCycleMenuHandler;
use CycleBite\CustomerManagement\SetDietaryProfile\SetDietaryProfileCommand;
use CycleBite\CustomerManagement\SetDietaryProfile\SetDietaryProfileHandler;
use CycleBite\CustomerManagement\TagCustomer\TagCustomerCommand;
use CycleBite\CustomerManagement\TagCustomer\TagCustomerHandler;
use CycleBite\CustomerManagement\UntagCustomer\UntagCustomerCommand;
use CycleBite\CustomerManagement\UntagCustomer\UntagCustomerHandler;
use CycleBite\CustomerManagement\UpdateCustomer\UpdateCustomerCommand;
use CycleBite\CustomerManagement\UpdateCustomer\UpdateCustomerHandler;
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
use CycleBite\Portal\GetPortalMenus\GetPortalMenusHandler;
use CycleBite\Portal\GetPortalMenus\GetPortalMenusQuery;
use CycleBite\Portal\GetPortalOrders\GetPortalOrdersHandler;
use CycleBite\Portal\GetPortalOrders\GetPortalOrdersQuery;
use CycleBite\Portal\GetPortalProfile\GetPortalProfileHandler;
use CycleBite\Portal\GetPortalProfile\GetPortalProfileQuery;
use CycleBite\Portal\Login\LoginCommand as PortalLoginCommand;
use CycleBite\Portal\Login\LoginHandler as PortalLoginHandler;
use CycleBite\Portal\Logout\LogoutCommand as PortalLogoutCommand;
use CycleBite\Portal\Logout\LogoutHandler as PortalLogoutHandler;
use CycleBite\Portal\PlacePortalOrder\PlacePortalOrderCommand;
use CycleBite\Portal\PlacePortalOrder\PlacePortalOrderHandler;
use CycleBite\Portal\Register\RegisterCommand as PortalRegisterCommand;
use CycleBite\Portal\Register\RegisterHandler as PortalRegisterHandler;
use CycleBite\Portal\UpdateDietaryProfile\UpdateDietaryProfileCommand;
use CycleBite\Portal\UpdateDietaryProfile\UpdateDietaryProfileHandler;
use CycleBite\Portal\UpdateProfile\UpdateProfileCommand;
use CycleBite\Portal\UpdateProfile\UpdateProfileHandler;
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
        'Onboarding',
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
            $map->registerCommandHandler(RegisterCommand::class, RegisterHandler::class);
            $map->registerCommandHandler(InviteStaffMemberCommand::class, InviteStaffMemberHandler::class);
            $map->registerCommandHandler(AcceptInvitationCommand::class, AcceptInvitationHandler::class);
            $map->registerCommandHandler(LoginCommand::class, LoginHandler::class);
            $map->registerCommandHandler(LogoutCommand::class, LogoutHandler::class);
            $map->registerCommandHandler(RefreshTokenCommand::class, RefreshTokenHandler::class);
            $map->registerCommandHandler(AssignRoleCommand::class, AssignRoleHandler::class);
            $map->registerCommandHandler(DeactivateUserCommand::class, DeactivateUserHandler::class);

            $map->registerQueryHandler(GetCurrentUserQuery::class, GetCurrentUserHandler::class);
            $map->registerQueryHandler(GetStaffDirectoryQuery::class, GetStaffDirectoryHandler::class);
            $map->registerQueryHandler(GetUserPermissionsQuery::class, GetUserPermissionsHandler::class);

            // MenuPlanning slice handlers
            $map->registerCommandHandler(CreateCycleMenuCommand::class, CreateCycleMenuHandler::class);
            $map->registerCommandHandler(UpdateCycleMenuCommand::class, UpdateCycleMenuHandler::class);
            $map->registerCommandHandler(AddMenuDayCommand::class, AddMenuDayHandler::class);
            $map->registerCommandHandler(AssignRecipeToSlotCommand::class, AssignRecipeToSlotHandler::class);
            $map->registerCommandHandler(RemoveRecipeFromSlotCommand::class, RemoveRecipeFromSlotHandler::class);
            $map->registerCommandHandler(SubmitForReviewCommand::class, SubmitForReviewHandler::class);
            $map->registerCommandHandler(ApproveMenuCommand::class, ApproveMenuHandler::class);
            $map->registerCommandHandler(RejectMenuCommand::class, RejectMenuHandler::class);
            $map->registerCommandHandler(PublishMenuCommand::class, PublishMenuHandler::class);
            $map->registerCommandHandler(PauseMenuCommand::class, PauseMenuHandler::class);
            $map->registerCommandHandler(ResumeMenuCommand::class, ResumeMenuHandler::class);
            $map->registerCommandHandler(ArchiveMenuCommand::class, ArchiveMenuHandler::class);

            $map->registerQueryHandler(GetCycleMenuListQuery::class, GetCycleMenuListHandler::class);
            $map->registerQueryHandler(GetCycleMenuDetailQuery::class, GetCycleMenuDetailHandler::class);
            $map->registerQueryHandler(GetApprovalQueueQuery::class, GetApprovalQueueHandler::class);
            $map->registerQueryHandler(GetPublishedMenuCalendarQuery::class, GetPublishedMenuCalendarHandler::class);

            // Onboarding slice handlers
            $map->registerCommandHandler(CompleteOnboardingCommand::class, CompleteOnboardingHandler::class);

            $map->registerQueryHandler(GetOnboardingProgressQuery::class, GetOnboardingProgressHandler::class);

            // CustomerManagement slice handlers
            $map->registerCommandHandler(CreateCustomerCommand::class, CreateCustomerHandler::class);
            $map->registerCommandHandler(UpdateCustomerCommand::class, UpdateCustomerHandler::class);
            $map->registerCommandHandler(TagCustomerCommand::class, TagCustomerHandler::class);
            $map->registerCommandHandler(UntagCustomerCommand::class, UntagCustomerHandler::class);
            $map->registerCommandHandler(DeleteCustomerCommand::class, DeleteCustomerHandler::class);
            $map->registerCommandHandler(SetDietaryProfileCommand::class, SetDietaryProfileHandler::class);
            $map->registerCommandHandler(AddAllergenCommand::class, AddAllergenHandler::class);
            $map->registerCommandHandler(RemoveAllergenCommand::class, RemoveAllergenHandler::class);
            $map->registerCommandHandler(AddDietaryPatternCommand::class, AddDietaryPatternHandler::class);
            $map->registerCommandHandler(RemoveDietaryPatternCommand::class, RemoveDietaryPatternHandler::class);
            $map->registerCommandHandler(SelectCycleMenuCommand::class, SelectCycleMenuHandler::class);

            $map->registerQueryHandler(GetCustomerDirectoryQuery::class, GetCustomerDirectoryHandler::class);
            $map->registerQueryHandler(GetCustomerProfileQuery::class, GetCustomerProfileHandler::class);
            $map->registerQueryHandler(GetCustomerDietaryProfileQuery::class, GetCustomerDietaryProfileHandler::class);
            $map->registerQueryHandler(GetCustomerMenuViewQuery::class, GetCustomerMenuViewHandler::class);

            // Ordering slice handlers
            $map->registerCommandHandler(PlaceOrderCommand::class, PlaceOrderHandler::class);
            $map->registerCommandHandler(ConfirmOrderCommand::class, ConfirmOrderHandler::class);
            $map->registerCommandHandler(StartPreparationCommand::class, StartPreparationHandler::class);
            $map->registerCommandHandler(MarkReadyCommand::class, MarkReadyHandler::class);
            $map->registerCommandHandler(MarkDeliveredCommand::class, MarkDeliveredHandler::class);
            $map->registerCommandHandler(CompleteOrderCommand::class, CompleteOrderHandler::class);
            $map->registerCommandHandler(CancelOrderCommand::class, CancelOrderHandler::class);
            $map->registerCommandHandler(RequestOrderModificationCommand::class, RequestOrderModificationHandler::class);
            $map->registerCommandHandler(ApproveModificationCommand::class, ApproveModificationHandler::class);
            $map->registerCommandHandler(RejectModificationCommand::class, RejectModificationHandler::class);

            $map->registerQueryHandler(GetOrderDetailQuery::class, GetOrderDetailHandler::class);
            $map->registerQueryHandler(GetActiveOrdersQuery::class, GetActiveOrdersHandler::class);
            $map->registerQueryHandler(GetCustomerOrderHistoryQuery::class, GetCustomerOrderHistoryHandler::class);
            $map->registerQueryHandler(GetKitchenDisplayQuery::class, GetKitchenDisplayHandler::class);

            // Billing slice handlers
            $map->registerCommandHandler(GenerateInvoiceCommand::class, GenerateInvoiceHandler::class);
            $map->registerCommandHandler(SendInvoiceCommand::class, SendInvoiceHandler::class);
            $map->registerCommandHandler(RecordPaymentCommand::class, RecordPaymentHandler::class);
            $map->registerCommandHandler(MarkOverdueCommand::class, MarkOverdueHandler::class);
            $map->registerCommandHandler(CancelInvoiceCommand::class, CancelInvoiceHandler::class);
            $map->registerCommandHandler(AmendInvoiceCommand::class, AmendInvoiceHandler::class);

            $map->registerQueryHandler(GetInvoiceListQuery::class, GetInvoiceListHandler::class);
            $map->registerQueryHandler(GetInvoiceDetailQuery::class, GetInvoiceDetailHandler::class);
            $map->registerQueryHandler(GetOutstandingInvoicesQuery::class, GetOutstandingInvoicesHandler::class);
            $map->registerQueryHandler(GetPaymentHistoryQuery::class, GetPaymentHistoryHandler::class);

            // Portal slice handlers
            $map->registerCommandHandler(PortalLoginCommand::class, PortalLoginHandler::class);
            $map->registerCommandHandler(PortalRegisterCommand::class, PortalRegisterHandler::class);
            $map->registerCommandHandler(PortalLogoutCommand::class, PortalLogoutHandler::class);
            $map->registerCommandHandler(PlacePortalOrderCommand::class, PlacePortalOrderHandler::class);
            $map->registerCommandHandler(UpdateProfileCommand::class, UpdateProfileHandler::class);
            $map->registerCommandHandler(UpdateDietaryProfileCommand::class, UpdateDietaryProfileHandler::class);

            $map->registerQueryHandler(GetPortalProfileQuery::class, GetPortalProfileHandler::class);
            $map->registerQueryHandler(GetPortalMenusQuery::class, GetPortalMenusHandler::class);
            $map->registerQueryHandler(GetPortalOrdersQuery::class, GetPortalOrdersHandler::class);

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
