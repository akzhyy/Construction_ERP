@extends('layouts.app')

@section('title', 'Purchase Order · BuildPro ERP')
@section('page-title', 'Purchase Order')
@section('page-subtitle', 'Purchase order details and items')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/supplier-show.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/purchase-orders.css') }}">
@endpush

@section('content')

<div class="supplier-report-page">

    <div class="supplier-report-toolbar">
        <a href="{{ route('purchase-orders.index') }}" class="report-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Purchase Orders
        </a>

        <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="report-edit-button">
            <i class="bi bi-pencil-square"></i>
            Edit Purchase Order
        </a>
    </div>

    <div class="supplier-report">

        <div class="report-top">
            <div class="report-brand">
                <div class="report-brand-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <strong>BUILTPRO</strong>
                    <span>CONSTRUCTION ERP</span>
                </div>
            </div>

            <div class="report-heading">
                <span>PURCHASE MANAGEMENT / PURCHASE ORDERS</span>
                <h1>Purchase Order</h1>
                <p>Supplier order and item details</p>
            </div>

            <div class="report-reference">
                <span>PO REFERENCE</span>
                <strong>{{ $purchaseOrder->po_number }}</strong>
                <small>Created {{ $purchaseOrder->created_at?->format('d M Y') }}</small>
            </div>
        </div>

        <div class="report-identity">
            <div class="report-avatar">
                {{ strtoupper(substr($purchaseOrder->supplier->name ?? 'PO', 0, 1)) }}
            </div>

            <div class="report-identity-info">
                <h2>{{ $purchaseOrder->supplier->name ?? '—' }}</h2>
                <p>{{ $purchaseOrder->supplier->company_name ?? 'Supplier' }}</p>

                <div class="report-tags">
                    <span class="report-type">
                        <i class="bi bi-truck"></i>
                        {{ $purchaseOrder->supplier->supplier_type ?? 'Supplier' }}
                    </span>

                    <span class="report-status {{ in_array($purchaseOrder->status, ['Approved','Received']) ? 'is-active' : 'is-inactive' }}">
                        <span class="status-dot"></span>
                        {{ $purchaseOrder->status }}
                    </span>
                </div>
            </div>

            <div class="report-identity-date">
                <span>PO DATE</span>
                <strong>{{ $purchaseOrder->po_date?->format('d M Y') }}</strong>
            </div>
        </div>

        <div class="report-content">

            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">01</div>
                    <div>
                        <h3>Order Information</h3>
                        <p>Basic purchase order details</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>PO Number</span>
                        <strong>{{ $purchaseOrder->po_number ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Status</span>
                        <strong>{{ $purchaseOrder->status ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>PO Date</span>
                        <strong>{{ $purchaseOrder->po_date?->format('d F Y') ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Expected Date</span>
                        <strong>{{ $purchaseOrder->expected_date?->format('d F Y') ?: '—' }}</strong>
                    </div>
                    <div class="report-field report-field-full">
                        <span>Reference No</span>
                        <strong>{{ $purchaseOrder->reference_no ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">02</div>
                    <div>
                        <h3>Order Items</h3>
                        <p>Items included in this purchase order</p>
                    </div>
                </div>

                <div class="po-table-wrap" style="margin-left:48px">
                    <table class="po-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Description</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseOrder->items as $i => $item)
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
                    <div class="report-section-number">03</div>
                    <div>
                        <h3>Order Totals</h3>
                        <p>Subtotal, discount, tax and grand total</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Subtotal</span>
                        <strong>₹ {{ number_format($purchaseOrder->subtotal, 2) }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Discount</span>
                        <strong>₹ {{ number_format($purchaseOrder->discount, 2) }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Tax</span>
                        <strong>₹ {{ number_format($purchaseOrder->tax_amount, 2) }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Grand Total</span>
                        <strong style="color:#0d9488">₹ {{ number_format($purchaseOrder->grand_total, 2) }}</strong>
                    </div>
                </div>
            </section>

            <section class="report-section report-notes-section">
                <div class="report-section-heading">
                    <div class="report-section-number">04</div>
                    <div>
                        <h3>Additional Notes</h3>
                        <p>Other relevant purchase order information</p>
                    </div>
                </div>

                <div class="report-notes">
                    {{ $purchaseOrder->notes ?: 'No additional notes have been recorded for this purchase order.' }}
                </div>
            </section>
        </div>

        <div class="report-footer">
            <div>
                <strong>BUILTPRO ERP</strong>
                <span>Construction Management System</span>
            </div>
            <div class="report-footer-right">
                <span>RECORD ID</span>
                <strong>#{{ $purchaseOrder->id }}</strong>
            </div>
        </div>

    </div>
</div>

@endsection