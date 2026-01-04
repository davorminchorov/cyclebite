<?php

declare(strict_types=1);

use CycleBite\Identity\AcceptInvitation\AcceptInvitationController;
use CycleBite\Identity\AssignRole\AssignRoleController;
use CycleBite\Identity\DeactivateUser\DeactivateUserController;
use CycleBite\Identity\GetCurrentUser\GetCurrentUserController;
use CycleBite\Identity\GetStaffDirectory\GetStaffDirectoryController;
use CycleBite\Identity\GetUserPermissions\GetUserPermissionsController;
use CycleBite\Identity\InviteStaffMember\InviteStaffMemberController;
use CycleBite\Identity\Login\LoginController;
use CycleBite\Identity\Logout\LogoutController;
use CycleBite\Identity\RefreshToken\RefreshTokenController;
use CycleBite\Identity\Register\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Identity Slice Routes
|--------------------------------------------------------------------------
|
| Routes for user authentication and staff management.
|
*/

Route::prefix('api/v1')->group(function () {
    // Public authentication routes
    Route::post('/auth/register', RegisterController::class)
        ->middleware('throttle:5,1')
        ->name('auth.register');

    Route::post('/auth/login', LoginController::class)
        ->middleware('throttle:5,1')
        ->name('auth.login');

    Route::post('/auth/accept-invitation', AcceptInvitationController::class)
        ->name('auth.accept-invitation');

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        // Current user info
        Route::get('/auth/me', GetCurrentUserController::class)
            ->name('auth.me');

        // Token management
        Route::post('/auth/logout', LogoutController::class)
            ->name('auth.logout');

        Route::post('/auth/refresh', RefreshTokenController::class)
            ->name('auth.refresh');

        // Current user permissions
        Route::get('/auth/permissions', GetUserPermissionsController::class)
            ->name('auth.permissions');

        // Staff management
        Route::get('/staff', GetStaffDirectoryController::class)
            ->name('staff.index');

        Route::post('/staff/invite', InviteStaffMemberController::class)
            ->name('staff.invite');

        Route::patch('/staff/{userId}/role', AssignRoleController::class)
            ->name('staff.assign-role');

        Route::delete('/staff/{userId}', DeactivateUserController::class)
            ->name('staff.deactivate');
    });
});
