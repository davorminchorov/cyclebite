<?php

declare(strict_types=1);

use CycleBite\Tenant\ArchiveTenant\ArchiveTenantController;
use CycleBite\Tenant\ConfigureMealPeriods\ConfigureMealPeriodsController;
use CycleBite\Tenant\ConfigureSettings\ConfigureSettingsController;
use CycleBite\Tenant\GetBillingOverview\GetBillingOverviewController;
use CycleBite\Tenant\GetTenantDashboard\GetTenantDashboardController;
use CycleBite\Tenant\GetTenantSettings\GetTenantSettingsController;
use CycleBite\Tenant\ReactivateTenant\ReactivateTenantController;
use CycleBite\Tenant\RegisterTenant\RegisterTenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Slice Routes
|--------------------------------------------------------------------------
|
| Routes for tenant management including registration, configuration,
| and lifecycle operations.
|
*/

// Public registration route (for new tenant onboarding)
Route::prefix('api/v1')->group(function () {
    Route::post('/tenants', RegisterTenantController::class)
        ->name('tenants.register');
});

// Authenticated routes requiring tenant context
Route::middleware(['auth:sanctum', 'tenant'])->prefix('api/v1')->group(function () {
    // Tenant settings and configuration
    Route::get('/tenant/settings', GetTenantSettingsController::class)
        ->name('tenants.settings');

    Route::patch('/tenant/settings', ConfigureSettingsController::class)
        ->name('tenants.settings.update');

    Route::put('/tenant/meal-periods', ConfigureMealPeriodsController::class)
        ->name('tenants.meal-periods.update');

    // Tenant dashboard and overview
    Route::get('/tenant/dashboard', GetTenantDashboardController::class)
        ->name('tenants.dashboard');

    Route::get('/tenant/billing', GetBillingOverviewController::class)
        ->name('tenants.billing');
});

// Admin routes for tenant lifecycle management
Route::middleware(['auth:sanctum'])->prefix('api/v1')->group(function () {
    Route::delete('/tenants/{tenantId}', ArchiveTenantController::class)
        ->name('tenants.archive');

    Route::post('/tenants/{tenantId}/reactivate', ReactivateTenantController::class)
        ->name('tenants.reactivate');
});
