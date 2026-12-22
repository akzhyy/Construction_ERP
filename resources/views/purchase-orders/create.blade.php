@extends('layouts.app')
@section('title', 'New Purchase Order')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">New Purchase Order</h4>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchase-orders.store') }}" method="POST">
        @csrf
        <div class="card shadow-sm mb-3">
            <div class="card-header">Order Details</div>
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <label class="form-label">PO Number</label>
                    <input type="text" name="po_number" class="form-control" value="{{ old('po_number', $nextNo) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-select" required>
                        <option value="">-- Select --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">PO Date</label>
                    <input type="date" name="po_date" class="form-control" value="{{ old('po_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Expected Date</label>
                    <input type="date" name="expected_date" class="form-control" value="{{ old('expected_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Reference No</label>
                    <input type="text" name="reference_no" class="form-control" value="{{ old('reference_no') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['Draft','Pending','Approved','Received','Cancelled'] as $s)
                            <option value="{{ $s }}" @selected(old('status','Draft') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Items</span>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow()">
                    <i class="bi bi-plus-lg"></i> Add Item
                </button>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width:26%">Item</th>
                            <th style="width:26%">Description</th>
                            <th style="width:10%">Qty</th>
                            <th style="width:14%">Unit Price</th>
                            <th style="width:14%">Total</th>
                            <th style="width:6%"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3 justify-content-end">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between"><span>Subtotal:</span><strong id="subtotal">₹ 0.00</strong></div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span>Discount:</span>
                            <input type="number" step="0.01" name="discount" id="discount" class="form-control form-control-sm w-50" value="{{ old('discount', 0) }}" oninput="recalc()">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span>Tax:</span>
                            <input type="number" step="0.01" name="tax_amount" id="tax" class="form-control form-control-sm w-50" value="{{ old('tax_amount', 0) }}" oninput="recalc()">
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between"><span class="fw-bold">Grand Total:</span><strong id="grand" class="text-success">₹ 0.00</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Order</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function addRow(data = {}) {
    const tbody = document.querySelector('#itemsTable tbody');
    const row   = document.createElement('tr');
    row.innerHTML = `
        <td><input type="text" name="items[][item_name]" class="form-control form-control-sm" value="${data.item_name||''}" required></td>
        <td><input type="text" name="items[][description]" class="form-control form-control-sm" value="${data.description||''}"></td>
        <td><input type="number" step="0.01" min="0.01" name="items[][quantity]" class="form-control form-control-sm qty" value="${data.quantity||1}" oninput="recalc()" required></td>
        <td><input type="number" step="0.01" min="0" name="items[][unit_price]" class="form-control form-control-sm price" value="${data.unit_price||0}" oninput="recalc()" required></td>
        <td class="row-total">₹ 0.00</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove(); recalc();"><i class="bi bi-x-lg"></i></button></td>
    `;
    tbody.appendChild(row);
    recalc();
}

function recalc() {
    let subtotal = 0;
    document.querySelectorAll('#itemsTable tbody tr').forEach(tr => {
        const qty   = parseFloat(tr.querySelector('.qty')?.value)   || 0;
        const price = parseFloat(tr.querySelector('.price')?.value) || 0;
        const total = qty * price;
        tr.querySelector('.row-total').textContent = '₹ ' + total.toFixed(2);
        subtotal += total;
    });
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax      = parseFloat(document.getElementById('tax').value)      || 0;
    const grand    = subtotal - discount + tax;

    document.getElementById('subtotal').textContent = '₹ ' + subtotal.toFixed(2);
    document.getElementById('grand').textContent    = '₹ ' + grand.toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => {
    addRow();
    // Preload old items if validation failed
    @if(old('items'))
        document.querySelector('#itemsTable tbody').innerHTML = '';
        @foreach(old('items') as $it)
            addRow(@json($it));
        @endforeach
    @endif
});
</script>
@endpush