<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceList;

use App\Http\Resources\JsonApiResource;
use CycleBite\Billing\Invoice;
use Illuminate\Http\Request;

/**
 * API resource for invoice list items.
 *
 * @mixin Invoice
 */
class InvoiceListResource extends JsonApiResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'invoices',
            'id' => $this->id,
            'attributes' => [
                'invoice_number' => $this->invoice_number,
                'status' => $this->status->value,
                'status_label' => $this->status->label(),
                'subtotal_cents' => $this->subtotal_cents,
                'total_cents' => $this->total_cents,
                'paid_amount_cents' => $this->paid_amount_cents,
                'remaining_balance_cents' => $this->remaining_balance_cents,
                'currency' => $this->currency,
                'due_date' => $this->due_date->format('Y-m-d'),
                'is_outstanding' => $this->isOutstanding(),
                'is_overdue' => $this->isOverdue(),
                'sent_at' => $this->sent_at?->toIso8601String(),
                'paid_at' => $this->paid_at?->toIso8601String(),
                'created_at' => $this->created_at->toIso8601String(),
            ],
            'relationships' => [
                'customer' => [
                    'data' => [
                        'type' => 'customers',
                        'id' => $this->customer_id,
                    ],
                ],
                'order' => [
                    'data' => [
                        'type' => 'orders',
                        'id' => $this->order_id,
                    ],
                ],
            ],
            'included' => $this->whenLoaded('customer', fn () => [
                'type' => 'customers',
                'id' => $this->customer->id,
                'attributes' => [
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                ],
            ]),
        ];
    }
}
