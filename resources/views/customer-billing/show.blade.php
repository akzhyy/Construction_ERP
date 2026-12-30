@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-title', 'Invoice Details')
@section('page-subtitle', 'Invoice record for ' . ($invoice->client->name ?? '—'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/supplier-show.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/customer-billing.css') }}">
@endpush

@section('content')
<div class="supplier-report-page">

    <div class="supplier-report-toolbar">
        <a href="{{ route('customer-billing.index') }}" class="report-back-link">
            <i class="bi bi-arrow-left"></i> Back to Invoices
        </a>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            @if ($invoice->status !== 'Paid')
                <button type="button"
                        class="report-edit-button"
                        style="background:#10b981;"
                        data-bs-toggle="modal"
                        data-bs-target="#markPaidModal">
                    <i class="bi bi-cash-coin"></i> Mark as Paid
                </button>
            @endif

            <a href="{{ route('customer-billing.pdf', $invoice) }}" class="report-edit-button" style="background:#0ea5e9;">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>
            <a href="{{ route('customer-billing.edit', $invoice) }}" class="report-edit-button">
                <i class="bi bi-pencil-square"></i> Edit Invoice
            </a>
        </div>
    </div>

    <div class="supplier-report">
        <div class="report-top">
            <div class="report-brand">
                <div class="report-brand-icon"><i class="bi bi-receipt"></i></div>
                <div>
                    <strong>BUILTPRO</strong>
                    <span>CONSTRUCTION ERP</span>
                </div>
            </div>
            <div class="report-heading">
                <span>CLIENT BILLING / INVOICES</span>
                <h1>Tax Invoice</h1>
                <p>Invoice details and payment breakdown</p>
            </div>
            <div class="report-reference">
                <span>INVOICE REFERENCE</span>
                <strong>{{ $invoice->invoice_number }}</strong>
                <small>{{ $invoice->invoice_date?->format('d M Y') }}</small>
            </div>
        </div>

        <div class="report-identity">
            <div class="report-avatar">{{ strtoupper(substr($invoice->client->name ?? 'C', 0, 1)) }}</div>
            <div class="report-identity-info">
                <h2>{{ $invoice->client->name ?? '—' }}</h2>
                <p>{{ $invoice->client->company_name ?? 'Client' }}</p>
                <div class="report-tags">
                    <span class="report-type"><i class="bi bi-person"></i> {{ $invoice->client->customer_type ?? 'Client' }}</span>
                    <span class="report-status {{ $invoice->status === 'Paid' ? 'is-active' : 'is-inactive' }}">
                        <span class="status-dot"></span> {{ $invoice->status }}
                    </span>
                </div>
            </div>
            <div class="report-identity-date">
                <span>DUE DATE</span>
                <strong>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</strong>
            </div>
        </div>

        <div class="report-content">
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">01</div>
                    <div>
                        <h3>Invoice Items</h3>
                        <p>Line items included in this invoice</p>
                    </div>
                </div>

                <div class="inv-items-wrap" style="margin-left:48px;">
                    <table class="inv-items-table">
                        <thead>
                            <tr>
                                <th>#</th><th>Item</th><th>Description</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoice->items as $i => $item)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td><strong>{{ $item->item_name }}</strong></td>
                                    <td>{{ $item->description ?: '—' }}</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">₹ {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">₹ {{ number_format($item->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center">No items</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">02</div>
                    <div>
                        <h3>Totals</h3>
                        <p>Subtotal, discount, tax and grand total</p>
                    </div>
                </div>
                <div class="report-fields">
                    <div class="report-field"><span>Subtotal</span><strong>₹ {{ number_format($invoice->subtotal, 2) }}</strong></div>
                    <div class="report-field"><span>Discount</span><strong>₹ {{ number_format($invoice->discount, 2) }}</strong></div>
                    <div class="report-field"><span>Tax ({{ $invoice->tax_rate }}%)</span><strong>₹ {{ number_format($invoice->tax_amount, 2) }}</strong></div>
                    <div class="report-field"><span>Grand Total</span><strong style="color:#0d9488">₹ {{ number_format($invoice->amount, 2) }}</strong></div>
                    <div class="report-field"><span>Paid Amount</span><strong style="color:#34d399">₹ {{ number_format($invoice->paid_amount ?? 0, 2) }}</strong></div>
                    <div class="report-field"><span>Balance Due</span><strong style="color:#fbbf24">₹ {{ number_format(($invoice->amount ?? 0) - ($invoice->paid_amount ?? 0), 2) }}</strong></div>
                </div>
            </section>

            <section class="report-section report-notes-section">
                <div class="report-section-heading">
                    <div class="report-section-number">03</div>
                    <div>
                        <h3>Notes</h3>
                        <p>Payment terms and additional info</p>
                    </div>
                </div>
                <div class="report-notes">
                    {{ $invoice->notes ?: 'No additional notes recorded.' }}
                </div>
            </section>
        </div>

        <div class="report-footer">
            <div><strong>BUILTPRO ERP</strong><span>Construction Management System</span></div>
            <div class="report-footer-right"><span>RECORD ID</span><strong>#{{ $invoice->id }}</strong></div>
        </div>
    </div>
</div>

{{-- Mark as Paid Modal --}}
@if ($invoice->status !== 'Paid')
<div class="modal fade project-modal" id="markPaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('customer-billing.mark-paid', $invoice) }}">
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Record Payment</h5>
                        <p>Mark this invoice as paid</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="padding:20px 22px;">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="project-label">Amount Received <span>*</span></label>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   max="{{ $invoice->amount - ($invoice->paid_amount ?? 0) }}"
                                   name="amount"
                                   class="project-input"
                                   value="{{ $invoice->amount - ($invoice->paid_amount ?? 0) }}"
                                   required>
                            <small style="color:var(--text-muted); display:block; margin-top:6px;">
                                Balance due: ₹ {{ number_format($invoice->amount - ($invoice->paid_amount ?? 0), 2) }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="project-form-footer">
                    <button type="button" class="project-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="project-save-btn" style="background:#10b981;">
                        <i class="bi bi-check2-circle"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection