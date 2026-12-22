@extends('layouts.app')

@section('title', 'Edit Purchase Order · BuildPro ERP')
@section('page-title', 'Edit Purchase Order')
@section('page-subtitle', 'Update purchase order information and items')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
    <link rel="stylesheet" href="{{ asset('css/purchase-orders.css') }}">
@endpush

@section('content')

<div class="suppliers-page">

    <div class="supplier-edit-toolbar">
        <a href="{{ route('purchase-orders.show', $purchaseOrder) }}" class="supplier-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Purchase Order Details
        </a>
    </div>

    <section class="supplier-edit-panel">

        <div class="supplier-edit-heading">
            <div class="supplier-edit-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h3>Edit Purchase Order</h3>
                <p>Update the information for {{ $purchaseOrder->po_number }}.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('purchase-orders.update', $purchaseOrder) }}">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="supplier-validation-alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Please correct the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @include('purchase-orders._form', [
                'purchaseOrder' => $purchaseOrder,
                'suppliers'     => $suppliers,
                'isEdit'        => true
            ])
        </form>

    </section>

</div>

@endsection

@push('scripts')
<script>
function poAddRow(triggerEl) {
    const form = triggerEl ? triggerEl.closest('form') : document.querySelector('.supplier-edit-panel form');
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

document.addEventListener('DOMContentLoaded', () => poRecalc(document.querySelector('.po-qty')));
</script>
@endpush