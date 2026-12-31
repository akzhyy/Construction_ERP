<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public Invoice $invoice, public float $amount) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'       => 'payment_received',
            'invoice_id' => $this->invoice->id,
            'title'      => 'Payment received: ' . $this->invoice->invoice_number,
            'message'    => '₹ ' . number_format($this->amount, 2) . ' received from ' . ($this->invoice->client->name ?? '—') . '.',
            'url'        => route('customer-billing.show', $this->invoice),
            'icon'       => 'bi-cash-coin',
            'color'      => 'success',
        ];
    }
}