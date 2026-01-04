<?php

declare(strict_types=1);

use CycleBite\Portal\GetPortalMenus\GetPortalMenusController;
use CycleBite\Portal\GetPortalOrders\GetPortalOrdersController;
use CycleBite\Portal\GetPortalProfile\GetPortalProfileController;
use CycleBite\Portal\Login\LoginController;
use CycleBite\Portal\Logout\LogoutController;
use CycleBite\Portal\PlacePortalOrder\PlacePortalOrderController;
use CycleBite\Portal\Register\RegisterController;
use CycleBite\Portal\UpdateDietaryProfile\UpdateDietaryProfileController;
use CycleBite\Portal\UpdateProfile\UpdateProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal API Routes
|--------------------------------------------------------------------------
|
| These routes are for the customer-facing portal. They use a separate
| authentication context from staff users.
|
*/

Route::prefix('api/v1/portal/{tenantId}')->group(function () {
    // Authentication routes (public, with rate limiting)
    Route::middleware(['throttle:portal-auth'])->group(function () {
        Route::post('/login', LoginController::class)
            ->name('portal.login');

        Route::post('/register', RegisterController::class)
            ->name('portal.register');
    });

    // Protected portal routes (requires customer authentication)
    Route::middleware(['auth:sanctum', 'throttle:portal-api'])->group(function () {
        // Logout
        Route::post('/logout', LogoutController::class)
            ->name('portal.logout');

        // Profile
        Route::get('/profile', GetPortalProfileController::class)
            ->name('portal.profile.show');

        Route::patch('/profile', UpdateProfileController::class)
            ->name('portal.profile.update');

        // Dietary Profile
        Route::put('/profile/dietary', UpdateDietaryProfileController::class)
            ->name('portal.profile.dietary.update');

        // Menus
        Route::get('/menus', GetPortalMenusController::class)
            ->name('portal.menus.index');

        // Orders
        Route::get('/orders', GetPortalOrdersController::class)
            ->name('portal.orders.index');

        Route::post('/orders', PlacePortalOrderController::class)
            ->name('portal.orders.store');
    });
});
