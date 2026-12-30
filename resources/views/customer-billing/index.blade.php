@extends('layouts.app')

@section('title', 'Client Billing · BuildPro ERP')
@section('page-title', 'Client Billing')
@section('page-subtitle', 'Manage invoices and payments for your clients')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer-billing.css') }}">
@endpush

@section('content')

<div class="billing-page">

    @if (session('success'))
        <div class="billing-alert billing-alert-success">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    <section class="billing-stats">
        <div class="billing-stat-card">
            <div class="billing-stat-icon billing-icon-teal"><i class="bi bi-receipt"></i></div>
            <div><span>Total Invoices</span><h2>{{ $stats['total'] }}</h2></div>
        </div>
        <div class="billing-stat-card">
            <div class="billing-stat-icon billing-icon-green"><i class="bi bi-check-circle"></i></div>
            <div><span>Paid</span><h2>{{ $stats['paid'] }}</h2></div>
        </div>
        <div class="billing-stat-card">
            <div class="billing-stat-icon billing-icon-red"><i class="bi bi-clock-history"></i></div>
            <div><span>Pending / Overdue</span><h2>{{ $stats['pending'] }}</h2></div>
        </div>
        <div class="billing-stat-card">
            <div class="billing-stat-icon billing-icon-amber"><i class="bi bi-calendar-check"></i></div>
            <div><span>New (30d)</span><h2>{{ $stats['new'] }}</h2></div>
        </div>
    </section>

    <section class="billing-panel">
        <div class="billing-panel-header">
            <div>
                <h3>Client Billing Records</h3>
                <p>{{ $invoices->total() }} invoices</p>
            </div>
            <button type="button" class="billing-add-btn"
                    data-bs-toggle="modal" data-bs-target="#billingModal">
                <i class="bi bi-plus-lg"></i> Add Invoice
            </button>
        </div>

        <form method="GET" action="{{ route('customer-billing.index') }}" class="billing-toolbar">
            <div class="billing-search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search invoice, client...">
            </div>

            <select name="status" class="billing-filter">
                <option value="">All Status</option>
                @foreach (['Paid','Pending','Overdue','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <button type="submit" class="billing-filter-btn">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('customer-billing.index') }}" class="billing-reset-btn">Reset</a>
            @endif
        </form>

        <div class="billing-table-wrap">
            <table class="billing-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Client</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td>
                                <div class="billing-name-cell">
                                    <div class="billing-avatar">{{ strtoupper(substr($invoice->invoice_number, 0, 2)) }}</div>
                                    <div><strong>{{ $invoice->invoice_number }}</strong></div>
                                </div>
                            </td>
                            <td>
                                <div class="billing-contact-cell">
                                    <span><i class="bi bi-person"></i> {{ $invoice->client->name ?? '—' }}</span>
                                    @if ($invoice->client && $invoice->client->company_name)
                                        <span><i class="bi bi-building"></i> {{ $invoice->client->company_name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $invoice->invoice_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</td>
                            <td><strong>₹ {{ number_format($invoice->amount, 2) }}</strong></td>
                            <td>
                                @php
                                    $cls = match($invoice->status) {
                                        'Paid'      => 'status-active',
                                        'Pending'   => 'status-pending',
                                        'Overdue'   => 'status-inactive',
                                        'Cancelled' => 'status-inactive',
                                        default     => 'status-pending',
                                    };
                                @endphp
                                <span class="billing-status {{ $cls }}"><span></span> {{ $invoice->status }}</span>
                            </td>
                            <td>
                                <div class="billing-actions">
                                    <a href="{{ route('customer-billing.show', $invoice) }}" class="billing-action-btn" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('customer-billing.pdf', $invoice) }}" class="billing-action-btn" title="Download PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                    <a href="{{ route('customer-billing.edit', $invoice) }}" class="billing-action-btn" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('customer-billing.destroy', $invoice) }}"
                                          onsubmit="return confirm('Delete this invoice?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="billing-action-btn billing-delete-btn" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="billing-empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <h4>No invoices found</h4>
                                    <p>Add an invoice or change your search filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invoices->hasPages())
            <div class="billing-pagination">{{ $invoices->withQueryString()->links() }}</div>
        @endif
    </section>
</div>

{{-- Add Invoice Modal --}}
<div class="modal fade billing-modal" id="billingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title"><i class="bi bi-receipt"></i> Add New Invoice</h5>
                    <p>Enter invoice details, items and totals.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('customer-billing.store') }}">
                @csrf
                <div class="modal-body">
                    @if ($errors->any())
                        <div class="billing-validation-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>Please check the following:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

@include('customer-billing._form', ['invoice' => null, 'clients' => $clients, 'projects' => $projects])                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        const modalEl = document.getElementById('billingModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    @endif

    const modalEl = document.getElementById('billingModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            const tbody = modalEl.querySelector('[data-items-table] tbody');
            if (tbody && tbody.children.length === 0) {
                invAddRow(null);
            }
        });
    }
});

function invAddRow(triggerEl) {
    const form = triggerEl ? triggerEl.closest('form') : document.querySelector('#billingModal form');
    const tbody = form.querySelector('[data-items-table] tbody');
    const i = tbody.children.length;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="items[${i}][item_name]" class="billing-input" required></td>
        <td><input type="text" name="items[${i}][description]" class="billing-input"></td>
        <td><input type="number" step="0.01" min="0.01" name="items[${i}][quantity]" class="billing-input inv-qty" value="1" oninput="invRecalc(this)" required></td>
        <td><input type="number" step="0.01" min="0" name="items[${i}][unit_price]" class="billing-input inv-price" value="0" oninput="invRecalc(this)" required></td>
        <td class="inv-row-total">₹ 0.00</td>
        <td><button type="button" class="billing-action-btn billing-delete-btn" onclick="invRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
    `;
    tbody.appendChild(tr);
    invRecalc(tr.querySelector('.inv-qty'));
}

function invRemoveRow(btn) {
    const tr = btn.closest('tr');
    const tbody = tr.parentElement;
    if (tbody.children.length > 1) {
        tr.remove();
        Array.from(tbody.children).forEach((row, idx) => {
            row.querySelectorAll('input').forEach(inp => {
                inp.name = inp.name.replace(/items\[\d+\]/, `items[${idx}]`);
            });
        });
        invRecalc(btn);
    } else {
        tr.querySelectorAll('input').forEach(i => i.value = '');
        invRecalc(btn);
    }
}

function invRecalc(el) {
    if (!el) return;
    const form = el.closest('form');
    if (!form) return;

    let subtotal = 0;
    form.querySelectorAll('[data-items-table] tbody tr').forEach(tr => {
        const qty = parseFloat(tr.querySelector('.inv-qty')?.value) || 0;
        const price = parseFloat(tr.querySelector('.inv-price')?.value) || 0;
        const total = qty * price;
        const cell = tr.querySelector('.inv-row-total');
        if (cell) cell.textContent = '₹ ' + total.toFixed(2);
        subtotal += total;
    });

    const discount = parseFloat(form.querySelector('input[name="discount"]')?.value) || 0;
    const taxRate  = parseFloat(form.querySelector('input[name="tax_rate"]')?.value) || 0;
    const taxable  = Math.max(subtotal - discount, 0);
    const taxAmt   = taxable * taxRate / 100;
    const grand    = taxable + taxAmt;

    const subEl = form.querySelector('[data-subtotal]');
    const taxEl = form.querySelector('[data-tax]');
    const grandEl = form.querySelector('[data-grand]');
    if (subEl) subEl.textContent = '₹ ' + subtotal.toFixed(2);
    if (taxEl) taxEl.textContent = '₹ ' + taxAmt.toFixed(2);
    if (grandEl) grandEl.textContent = '₹ ' + grand.toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => invRecalc(document.querySelector('#billingModal .inv-qty')));
</script>
@endpush