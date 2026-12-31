<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InvoiceOverdueNotification extends Notification
{
    use Queueable;

    public function __construct(public Invoice $invoice) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $balance = (float) $this->invoice->amount - (float) ($this->invoice->paid_amount ?? 0);

        return [
            'type'       => 'invoice_overdue',
            'invoice_id' => $this->invoice->id,
            'title'      => 'Invoice overdue: ' . $this->invoice->invoice_number,
            'message'    => 'Payment of ₹ ' . number_format($balance, 2) . ' is overdue for ' . ($this->invoice->client->name ?? '—') . '.',
            'url'        => route('customer-billing.show', $this->invoice),
            'icon'       => 'bi-exclamation-triangle',
            'color'      => 'danger',
        ];
    }
}