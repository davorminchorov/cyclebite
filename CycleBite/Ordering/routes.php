<?php

declare(strict_types=1);

use CycleBite\Ordering\ApproveModification\ApproveModificationController;
use CycleBite\Ordering\CancelOrder\CancelOrderController;
use CycleBite\Ordering\CompleteOrder\CompleteOrderController;
use CycleBite\Ordering\ConfirmOrder\ConfirmOrderController;
use CycleBite\Ordering\GetActiveOrders\GetActiveOrdersController;
use CycleBite\Ordering\GetCustomerOrderHistory\GetCustomerOrderHistoryController;
use CycleBite\Ordering\GetKitchenDisplay\GetKitchenDisplayController;
use CycleBite\Ordering\GetOrderDetail\GetOrderDetailController;
use CycleBite\Ordering\MarkDelivered\MarkDeliveredController;
use CycleBite\Ordering\MarkReady\MarkReadyController;
use CycleBite\Ordering\PlaceOrder\PlaceOrderController;
use CycleBite\Ordering\RejectModification\RejectModificationController;
use CycleBite\Ordering\RequestOrderModification\RequestOrderModificationController;
use CycleBite\Ordering\StartPreparation\StartPreparationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ordering API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->middleware(['auth:sanctum', 'tenant'])->group(function () {
    // Order Placement
    Route::post('/orders', PlaceOrderController::class)
        ->name('orders.store');

    // Order Queries
    Route::get('/orders', GetActiveOrdersController::class)
        ->name('orders.index');

    Route::get('/orders/kitchen-display', GetKitchenDisplayController::class)
        ->name('orders.kitchen-display');

    Route::get('/orders/{orderId}', GetOrderDetailController::class)
        ->name('orders.show');

    // Order Fulfillment Actions
    Route::post('/orders/{orderId}/confirm', ConfirmOrderController::class)
        ->name('orders.confirm');

    Route::post('/orders/{orderId}/start-preparation', StartPreparationController::class)
        ->name('orders.start-preparation');

    Route::post('/orders/{orderId}/mark-ready', MarkReadyController::class)
        ->name('orders.mark-ready');

    Route::post('/orders/{orderId}/mark-delivered', MarkDeliveredController::class)
        ->name('orders.mark-delivered');

    Route::post('/orders/{orderId}/complete', CompleteOrderController::class)
        ->name('orders.complete');

    Route::post('/orders/{orderId}/cancel', CancelOrderController::class)
        ->name('orders.cancel');

    // Order Modification Requests
    Route::post('/orders/{orderId}/modification-request', RequestOrderModificationController::class)
        ->name('orders.modification-request');

    Route::post('/orders/{orderId}/approve-modification', ApproveModificationController::class)
        ->name('orders.approve-modification');

    Route::post('/orders/{orderId}/reject-modification', RejectModificationController::class)
        ->name('orders.reject-modification');

    // Customer Order History
    Route::get('/customers/{customerId}/orders', GetCustomerOrderHistoryController::class)
        ->name('customers.orders');
});
