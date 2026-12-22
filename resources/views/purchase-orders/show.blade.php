@extends('layouts.app')
@section('title', 'Purchase Order ' . $purchaseOrder->po_number)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Purchase Order: {{ $purchaseOrder->po_number }}</h4>
        <div>
            <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3"><small class="text-muted">Client</small><div>{{ $purchaseOrder->client->name ?? '-' }}</div></div>
            <div class="col-md-3"><small class="text-muted">PO Date</small><div>{{ \Carbon\Carbon::parse($purchaseOrder->po_date)->format('d M Y') }}</div></div>
            <div class="col-md-3"><small class="text-muted">Expected Date</small><div>{{ $purchaseOrder->expected_date ? \Carbon\Carbon::parse($purchaseOrder->expected_date)->format('d M Y') : '-' }}</div></div>
            <div class="col-md-3"><small class="text-muted">Status</small><div>{{ $purchaseOrder->status }}</div></div>
            <div class="col-md-3"><small class="text-muted">Reference</small><div>{{ $purchaseOrder->reference_no ?: '-' }}</div></div>
            <div class="col-md-9"><small class="text-muted">Notes</small><div>{{ $purchaseOrder->notes ?: '-' }}</div></div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header">Items</div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Item</th><th>Description</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrder->items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->description }}</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">₹ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">₹ {{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><td colspan="5" class="text-end">Subtotal</td><td class="text-end">₹ {{ number_format($purchaseOrder->subtotal, 2) }}</td></tr>
                    <tr><td colspan="5" class="text-end">Discount</td><td class="text-end">₹ {{ number_format($purchaseOrder->discount, 2) }}</td></tr>
                    <tr><td colspan="5" class="text-end">Tax</td><td class="text-end">₹ {{ number_format($purchaseOrder->tax_amount, 2) }}</td></tr>
                    <tr><td colspan="5" class="text-end fw-bold">Grand Total</td><td class="text-end fw-bold">₹ {{ number_format($purchaseOrder->grand_total, 2) }}</td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection