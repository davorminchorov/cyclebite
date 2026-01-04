<?php

declare(strict_types=1);

use CycleBite\Onboarding\CompleteOnboarding\CompleteOnboardingController;
use CycleBite\Onboarding\GetOnboardingProgress\GetOnboardingProgressController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Onboarding Routes
|--------------------------------------------------------------------------
|
| The onboarding flow is a single-session setup wizard that guides new
| tenants through initial configuration. Each step uses existing slice
| commands (CreateCategory, CreateRecipe, etc.) via their routes.
|
| This slice provides progress tracking and completion endpoints.
|
*/

Route::prefix('api/v1/onboarding')
    ->middleware(['api', 'auth:sanctum'])
    ->group(function (): void {
        // Get current onboarding progress (computed from existing data)
        Route::get('/progress', GetOnboardingProgressController::class)
            ->name('onboarding.progress');

        // Complete onboarding (marks tenant as fully set up)
        Route::post('/complete', CompleteOnboardingController::class)
            ->name('onboarding.complete');
    });
