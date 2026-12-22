@extends('layouts.app')

@section('title', 'Purchase Orders · BuildPro ERP')
@section('page-title', 'Purchase Orders')
@section('page-subtitle', 'Create and track purchase orders raised to your suppliers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
    <link rel="stylesheet" href="{{ asset('css/purchase-orders.css') }}">
@endpush

@section('content')

<div class="suppliers-page">

    @if (session('success'))
        <div class="supplier-alert supplier-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="supplier-stats">
        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-teal"><i class="bi bi-file-earmark-text"></i></div>
            <div><span>Total Orders</span><h2>{{ $stats['total'] }}</h2></div>
        </div>
        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-green"><i class="bi bi-hourglass-split"></i></div>
            <div><span>Pending</span><h2>{{ $stats['pending'] }}</h2></div>
        </div>
        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-teal"><i class="bi bi-check-circle"></i></div>
            <div><span>Approved</span><h2>{{ $stats['approved'] }}</h2></div>
        </div>
        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-red"><i class="bi bi-x-circle"></i></div>
            <div><span>Cancelled</span><h2>{{ $stats['cancelled'] }}</h2></div>
        </div>
    </section>

    <section class="supplier-panel">
        <div class="supplier-panel-header">
            <div>
                <h3>All Purchase Orders</h3>
                <p>{{ $orders->total() }} orders raised</p>
            </div>

            <button type="button"
                    class="supplier-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#purchaseOrderModal">
                <i class="bi bi-plus-lg"></i>
                New Purchase Order
            </button>
        </div>

        <form method="GET" action="{{ route('purchase-orders.index') }}" class="supplier-toolbar">
            <div class="supplier-search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search PO number, supplier, reference...">
            </div>

            <select name="status" class="supplier-filter">
                <option value="">All Status</option>
                @foreach (['Draft','Pending','Approved','Received','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <button type="submit" class="supplier-filter-btn">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('purchase-orders.index') }}" class="supplier-reset-btn">Reset</a>
            @endif
        </form>

        <div class="supplier-table-wrap">
            <table class="supplier-table">
                <thead>
                    <tr>
                        <th>PO Number</th>
                        <th>Supplier</th>
                        <th>PO Date</th>
                        <th>Expected Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <div class="supplier-name-cell">
                                    <div class="supplier-avatar">{{ strtoupper(substr($order->po_number, 0, 2)) }}</div>
                                    <div>
                                        <strong>{{ $order->po_number }}</strong>
                                        @if ($order->reference_no)
                                            <small>Ref: {{ $order->reference_no }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="supplier-contact-cell">
                                    <span><i class="bi bi-truck"></i> {{ $order->supplier->name ?? '—' }}</span>
                                    @if ($order->supplier && $order->supplier->phone)
                                        <span><i class="bi bi-telephone"></i> {{ $order->supplier->phone }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $order->po_date?->format('d M Y') }}</td>
                            <td>{{ $order->expected_date ? $order->expected_date->format('d M Y') : '—' }}</td>
                            <td><strong>₹ {{ number_format($order->grand_total, 2) }}</strong></td>
                            <td>
                                @if (in_array($order->status, ['Approved', 'Received']))
                                    <span class="supplier-status status-active"><span></span> {{ $order->status }}</span>
                                @elseif ($order->status === 'Cancelled')
                                    <span class="supplier-status status-inactive"><span></span> {{ $order->status }}</span>
                                @else
                                    <span class="supplier-status"><span></span> {{ $order->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="supplier-actions">
                                    <a href="{{ route('purchase-orders.show', $order) }}" class="supplier-action-btn" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('purchase-orders.edit', $order) }}" class="supplier-action-btn" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('purchase-orders.destroy', $order) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this purchase order?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="supplier-action-btn supplier-delete-btn" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="supplier-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No purchase orders found</h4>
                                    <p>Create a purchase order or change your search filters.</p>
                                    <button type="button" class="supplier-add-btn"
                                            data-bs-toggle="modal" data-bs-target="#purchaseOrderModal">
                                        <i class="bi bi-plus-lg"></i> New Purchase Order
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="supplier-pagination">{{ $orders->links() }}</div>
        @endif
    </section>
</div>

{{-- Add Purchase Order Modal --}}
<div class="modal fade supplier-modal" id="purchaseOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header supplier-modal-header">
                <div>
                    <h5 class="modal-title"><i class="bi bi-file-earmark-text"></i> New Purchase Order</h5>
                    <p>Enter order details and add items.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('purchase-orders.store') }}" id="poCreateForm">
                @csrf
                <div class="modal-body supplier-modal-body">
                    @if ($errors->any())
                        <div class="supplier-validation-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>Please check the following:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @include('purchase-orders._form', ['purchaseOrder' => null, 'nextNo' => $nextNo, 'suppliers' => $suppliers])
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        const modalEl = document.getElementById('purchaseOrderModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    @endif

    const modalEl = document.getElementById('purchaseOrderModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            const tbody = modalEl.querySelector('[data-items-table] tbody');
            if (tbody && tbody.children.length === 0) {
                poAddRow(null);
            }
        });
    }
});

function poAddRow(triggerEl) {
    const form = triggerEl ? triggerEl.closest('form') : document.querySelector('#purchaseOrderModal form');
    const tbody = form.querySelector('[data-items-table] tbody');
    const i = tbody.children.length;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="items[${i}][item_name]" class="form-control supplier-input" required></td>
        <td><input type="text" name="items[${i}][description]" class="form-control supplier-input"></td>
        <td><input type="number" step="0.01" min="0.01" name="items[${i}][quantity]" class="form-control supplier-input po-qty" value="1" oninput="poRecalc(this)" required></td>
        <td><input type="number" step="0.01" min="0" name="items[${i}][unit_price]" class="form-control supplier-input po-price" value="0" oninput="poRecalc(this)" required></td>
        <td class="po-row-total">₹ 0.00</td>
        <td><button type="button" class="supplier-action-btn supplier-delete-btn" onclick="poRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
    `;
    tbody.appendChild(tr);
    poRecalc(tr.querySelector('.po-qty'));
}

function poRemoveRow(btn) {
    const tr = btn.closest('tr');
    const tbody = tr.parentElement;
    if (tbody.children.length > 1) {
        tr.remove();
        // Re-index remaining rows so names stay sequential
        Array.from(tbody.children).forEach((row, idx) => {
            row.querySelectorAll('input').forEach(inp => {
                inp.name = inp.name.replace(/items\[\d+\]/, `items[${idx}]`);
            });
        });
        poRecalc(btn);
    } else {
        tr.querySelectorAll('input').forEach(i => i.value = '');
        poRecalc(btn);
    }
}

function poRecalc(el) {
    if (!el) return;
    const form = el.closest('form');
    if (!form) return;

    let subtotal = 0;
    form.querySelectorAll('[data-items-table] tbody tr').forEach(tr => {
        const qty = parseFloat(tr.querySelector('.po-qty')?.value) || 0;
        const price = parseFloat(tr.querySelector('.po-price')?.value) || 0;
        const total = qty * price;
        const cell = tr.querySelector('.po-row-total');
        if (cell) cell.textContent = '₹ ' + total.toFixed(2);
        subtotal += total;
    });

    const discount = parseFloat(form.querySelector('input[name="discount"]')?.value) || 0;
    const tax = parseFloat(form.querySelector('input[name="tax_amount"]')?.value) || 0;
    const grand = subtotal - discount + tax;

    const subEl = form.querySelector('[data-subtotal]');
    const grandEl = form.querySelector('[data-grand]');
    if (subEl) subEl.textContent = '₹ ' + subtotal.toFixed(2);
    if (grandEl) grandEl.textContent = '₹ ' + grand.toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => poRecalc(document.querySelector('#purchaseOrderModal .po-qty')));
</script>
@endpush