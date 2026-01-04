<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetPaymentHistory;

use App\Http\Resources\JsonApiResource;
use CycleBite\Billing\Payment;
use Illuminate\Http\Request;

/**
 * API resource for payment history.
 *
 * @mixin Payment
 */
class PaymentHistoryResource extends JsonApiResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'payments',
            'id' => $this->id,
            'attributes' => [
                'amount_cents' => $this->amount_cents,
                'currency' => $this->currency,
                'payment_method' => $this->payment_method,
                'reference_number' => $this->reference_number,
                'notes' => $this->notes,
                'recorded_by' => $this->recorded_by,
                'created_at' => $this->created_at->toIso8601String(),
            ],
            'relationships' => [
                'invoice' => [
                    'data' => [
                        'type' => 'invoices',
                        'id' => $this->invoice_id,
                    ],
                ],
            ],
            'included' => $this->whenLoaded('invoice', fn () => [
                'type' => 'invoices',
                'id' => $this->invoice->id,
                'attributes' => [
                    'invoice_number' => $this->invoice->invoice_number,
                    'total_cents' => $this->invoice->total_cents,
                    'customer_name' => $this->invoice->customer?->name,
                ],
            ]),
        ];
    }
}
