<?php

declare(strict_types=1);

use CycleBite\Billing\AmendInvoice\AmendInvoiceController;
use CycleBite\Billing\CancelInvoice\CancelInvoiceController;
use CycleBite\Billing\GenerateInvoice\GenerateInvoiceController;
use CycleBite\Billing\GetInvoiceDetail\GetInvoiceDetailController;
use CycleBite\Billing\GetInvoiceList\GetInvoiceListController;
use CycleBite\Billing\GetOutstandingInvoices\GetOutstandingInvoicesController;
use CycleBite\Billing\GetPaymentHistory\GetPaymentHistoryController;
use CycleBite\Billing\MarkOverdue\MarkOverdueController;
use CycleBite\Billing\RecordPayment\RecordPaymentController;
use CycleBite\Billing\SendInvoice\SendInvoiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Billing Slice Routes
|--------------------------------------------------------------------------
|
| Routes for the Billing slice - invoice management, payments, etc.
|
*/

Route::middleware(['api', 'auth:sanctum'])
    ->prefix('api/v1')
    ->group(function () {
        // Invoice management
        Route::prefix('invoices')->group(function () {
            // List all invoices
            Route::get('/', GetInvoiceListController::class)
                ->name('invoices.index');

            // Get outstanding invoices
            Route::get('/outstanding', GetOutstandingInvoicesController::class)
                ->name('invoices.outstanding');

            // Get invoice details
            Route::get('/{invoiceId}', GetInvoiceDetailController::class)
                ->name('invoices.show');

            // Generate invoice manually
            Route::post('/', GenerateInvoiceController::class)
                ->name('invoices.store');

            // Send invoice
            Route::post('/{invoiceId}/send', SendInvoiceController::class)
                ->name('invoices.send');

            // Record payment
            Route::post('/{invoiceId}/payments', RecordPaymentController::class)
                ->name('invoices.payments.store');

            // Mark as overdue
            Route::post('/{invoiceId}/mark-overdue', MarkOverdueController::class)
                ->name('invoices.mark-overdue');

            // Cancel invoice
            Route::post('/{invoiceId}/cancel', CancelInvoiceController::class)
                ->name('invoices.cancel');

            // Amend invoice
            Route::patch('/{invoiceId}/amend', AmendInvoiceController::class)
                ->name('invoices.amend');
        });

        // Payment history
        Route::get('/payments', GetPaymentHistoryController::class)
            ->name('payments.index');
    });
