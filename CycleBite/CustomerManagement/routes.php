<?php

declare(strict_types=1);

use CycleBite\CustomerManagement\AddAllergen\AddAllergenController;
use CycleBite\CustomerManagement\AddDietaryPattern\AddDietaryPatternController;
use CycleBite\CustomerManagement\CreateCustomer\CreateCustomerController;
use CycleBite\CustomerManagement\DeleteCustomer\DeleteCustomerController;
use CycleBite\CustomerManagement\GetCustomerDietaryProfile\GetCustomerDietaryProfileController;
use CycleBite\CustomerManagement\GetCustomerDirectory\GetCustomerDirectoryController;
use CycleBite\CustomerManagement\GetCustomerMenuView\GetCustomerMenuViewController;
use CycleBite\CustomerManagement\GetCustomerProfile\GetCustomerProfileController;
use CycleBite\CustomerManagement\RemoveAllergen\RemoveAllergenController;
use CycleBite\CustomerManagement\RemoveDietaryPattern\RemoveDietaryPatternController;
use CycleBite\CustomerManagement\SelectCycleMenu\SelectCycleMenuController;
use CycleBite\CustomerManagement\SetDietaryProfile\SetDietaryProfileController;
use CycleBite\CustomerManagement\TagCustomer\TagCustomerController;
use CycleBite\CustomerManagement\UntagCustomer\UntagCustomerController;
use CycleBite\CustomerManagement\UpdateCustomer\UpdateCustomerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CustomerManagement API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->middleware(['auth:sanctum', 'tenant'])->group(function () {
    // Customer CRUD
    Route::get('/customers', GetCustomerDirectoryController::class)
        ->name('customers.index');

    Route::post('/customers', CreateCustomerController::class)
        ->name('customers.store');

    Route::get('/customers/{customerId}', GetCustomerProfileController::class)
        ->name('customers.show');

    Route::patch('/customers/{customerId}', UpdateCustomerController::class)
        ->name('customers.update');

    Route::delete('/customers/{customerId}', DeleteCustomerController::class)
        ->name('customers.destroy');

    // Customer Tags
    Route::post('/customers/{customerId}/tags', TagCustomerController::class)
        ->name('customers.tags.store');

    Route::delete('/customers/{customerId}/tags/{tag}', UntagCustomerController::class)
        ->name('customers.tags.destroy');

    // Dietary Profile
    Route::get('/customers/{customerId}/dietary-profile', GetCustomerDietaryProfileController::class)
        ->name('customers.dietary-profile.show');

    Route::put('/customers/{customerId}/dietary-profile', SetDietaryProfileController::class)
        ->name('customers.dietary-profile.update');

    // Allergens
    Route::post('/customers/{customerId}/allergens', AddAllergenController::class)
        ->name('customers.allergens.store');

    Route::delete('/customers/{customerId}/allergens/{allergen}', RemoveAllergenController::class)
        ->name('customers.allergens.destroy');

    // Dietary Patterns
    Route::post('/customers/{customerId}/dietary-patterns', AddDietaryPatternController::class)
        ->name('customers.dietary-patterns.store');

    Route::delete('/customers/{customerId}/dietary-patterns/{pattern}', RemoveDietaryPatternController::class)
        ->name('customers.dietary-patterns.destroy');

    // Menu Selection
    Route::put('/customers/{customerId}/menu-subscription', SelectCycleMenuController::class)
        ->name('customers.menu-subscription.update');

    Route::get('/customers/{customerId}/menu-view', GetCustomerMenuViewController::class)
        ->name('customers.menu-view.show');
});
