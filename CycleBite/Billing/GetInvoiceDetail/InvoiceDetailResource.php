<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceDetail;

use App\Http\Resources\JsonApiResource;
use CycleBite\Billing\Invoice;
use Illuminate\Http\Request;

/**
 * API resource for invoice details.
 *
 * @mixin Invoice
 */
class InvoiceDetailResource extends JsonApiResource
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
                'line_items' => $this->line_items,
                'subtotal_cents' => $this->subtotal_cents,
                'total_cents' => $this->total_cents,
                'paid_amount_cents' => $this->paid_amount_cents,
                'remaining_balance_cents' => $this->remaining_balance_cents,
                'currency' => $this->currency,
                'due_date' => $this->due_date->format('Y-m-d'),
                'is_outstanding' => $this->isOutstanding(),
                'is_overdue' => $this->isOverdue(),
                'is_paid' => $this->isPaid(),
                'sent_at' => $this->sent_at?->toIso8601String(),
                'paid_at' => $this->paid_at?->toIso8601String(),
                'cancelled_at' => $this->cancelled_at?->toIso8601String(),
                'cancellation_reason' => $this->cancellation_reason,
                'created_at' => $this->created_at->toIso8601String(),
                'updated_at' => $this->updated_at->toIso8601String(),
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
                'payments' => [
                    'data' => $this->whenLoaded('payments', fn () => $this->payments->map(fn ($payment) => [
                        'type' => 'payments',
                        'id' => $payment->id,
                    ])->all()),
                ],
            ],
            'included' => $this->getIncluded(),
        ];
    }

    /**
     * Get included resources.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getIncluded(): array
    {
        $included = [];

        if ($this->relationLoaded('customer') && $this->customer) {
            $included[] = [
                'type' => 'customers',
                'id' => $this->customer->id,
                'attributes' => [
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                    'phone' => $this->customer->phone,
                ],
            ];
        }

        if ($this->relationLoaded('payments')) {
            foreach ($this->payments as $payment) {
                $included[] = [
                    'type' => 'payments',
                    'id' => $payment->id,
                    'attributes' => [
                        'amount_cents' => $payment->amount_cents,
                        'currency' => $payment->currency,
                        'payment_method' => $payment->payment_method,
                        'reference_number' => $payment->reference_number,
                        'notes' => $payment->notes,
                        'created_at' => $payment->created_at->toIso8601String(),
                    ],
                ];
            }
        }

        return $included;
    }
}
