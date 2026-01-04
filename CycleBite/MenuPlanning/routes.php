<?php

declare(strict_types=1);

use CycleBite\MenuPlanning\AddMenuDay\AddMenuDayController;
use CycleBite\MenuPlanning\ApproveMenu\ApproveMenuController;
use CycleBite\MenuPlanning\ArchiveMenu\ArchiveMenuController;
use CycleBite\MenuPlanning\AssignRecipeToSlot\AssignRecipeToSlotController;
use CycleBite\MenuPlanning\CreateCycleMenu\CreateCycleMenuController;
use CycleBite\MenuPlanning\GetApprovalQueue\GetApprovalQueueController;
use CycleBite\MenuPlanning\GetCycleMenuDetail\GetCycleMenuDetailController;
use CycleBite\MenuPlanning\GetCycleMenuList\GetCycleMenuListController;
use CycleBite\MenuPlanning\GetPublishedMenuCalendar\GetPublishedMenuCalendarController;
use CycleBite\MenuPlanning\PauseMenu\PauseMenuController;
use CycleBite\MenuPlanning\PublishMenu\PublishMenuController;
use CycleBite\MenuPlanning\RejectMenu\RejectMenuController;
use CycleBite\MenuPlanning\RemoveRecipeFromSlot\RemoveRecipeFromSlotController;
use CycleBite\MenuPlanning\ResumeMenu\ResumeMenuController;
use CycleBite\MenuPlanning\SubmitForReview\SubmitForReviewController;
use CycleBite\MenuPlanning\UpdateCycleMenu\UpdateCycleMenuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MenuPlanning Slice Routes
|--------------------------------------------------------------------------
|
| Routes for menu planning including cycle menus, menu days, and menu items.
|
*/

// All menu planning routes require authentication and tenant context
Route::middleware(['auth:sanctum', 'tenant'])->prefix('api/v1')->group(function () {
    // Cycle Menu CRUD routes
    Route::get('/cycle-menus', GetCycleMenuListController::class)
        ->name('cycle-menus.index');

    Route::get('/cycle-menus/calendar', GetPublishedMenuCalendarController::class)
        ->name('cycle-menus.calendar');

    Route::get('/cycle-menus/approval-queue', GetApprovalQueueController::class)
        ->name('cycle-menus.approval-queue');

    Route::get('/cycle-menus/{cycleMenu}', GetCycleMenuDetailController::class)
        ->name('cycle-menus.show');

    Route::post('/cycle-menus', CreateCycleMenuController::class)
        ->name('cycle-menus.store');

    Route::patch('/cycle-menus/{cycleMenu}', UpdateCycleMenuController::class)
        ->name('cycle-menus.update');

    // Menu Day routes
    Route::post('/cycle-menus/{cycleMenu}/days', AddMenuDayController::class)
        ->name('cycle-menus.days.store');

    // Menu Item routes
    Route::post('/cycle-menus/{cycleMenu}/days/{menuDay}/items', AssignRecipeToSlotController::class)
        ->name('cycle-menus.days.items.store');

    Route::delete('/cycle-menus/{cycleMenu}/items/{menuItem}', RemoveRecipeFromSlotController::class)
        ->name('cycle-menus.items.destroy');

    // Workflow action routes
    Route::post('/cycle-menus/{cycleMenu}/submit-for-review', SubmitForReviewController::class)
        ->name('cycle-menus.submit-for-review');

    Route::post('/cycle-menus/{cycleMenu}/approve', ApproveMenuController::class)
        ->name('cycle-menus.approve');

    Route::post('/cycle-menus/{cycleMenu}/reject', RejectMenuController::class)
        ->name('cycle-menus.reject');

    Route::post('/cycle-menus/{cycleMenu}/publish', PublishMenuController::class)
        ->name('cycle-menus.publish');

    Route::post('/cycle-menus/{cycleMenu}/pause', PauseMenuController::class)
        ->name('cycle-menus.pause');

    Route::post('/cycle-menus/{cycleMenu}/resume', ResumeMenuController::class)
        ->name('cycle-menus.resume');

    Route::post('/cycle-menus/{cycleMenu}/archive', ArchiveMenuController::class)
        ->name('cycle-menus.archive');
});
