@php
    $po = $purchaseOrder ?? null;
    $isEdit = !empty($isEdit);
@endphp

{{-- 01 ORDER DETAILS --}}
<div class="supplier-form-section">
    <div class="supplier-section-heading">
        <span class="supplier-section-number">01</span>
        <div>
            <h6>Order Details</h6>
            <p>Purchase order identification and supplier information</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="supplier-label">PO Number <span>*</span></label>
            <input type="text" name="po_number"
                   class="form-control supplier-input @error('po_number') is-invalid @enderror"
                   value="{{ old('po_number', $po?->po_number ?? $nextNo ?? '') }}"
                   placeholder="PO-00001" required>
            @error('po_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Supplier <span>*</span></label>
            <select name="supplier_id"
                    class="form-select supplier-input @error('supplier_id') is-invalid @enderror" required>
                <option value="">Select supplier</option>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" @selected(old('supplier_id', $po?->supplier_id) == $s->id)>
                        {{ $s->name }}{{ $s->company_name ? ' · '.$s->company_name : '' }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="supplier-label">PO Date <span>*</span></label>
            <input type="date" name="po_date" class="form-control supplier-input"
                   value="{{ old('po_date', $po?->po_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
        </div>

        <div class="col-md-4">
            <label class="supplier-label">Expected Date</label>
            <input type="date" name="expected_date" class="form-control supplier-input"
                   value="{{ old('expected_date', $po?->expected_date?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
            <label class="supplier-label">Status</label>
            <select name="status" class="form-select supplier-input">
                @foreach(['Draft','Pending','Approved','Received','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $po?->status ?? 'Draft') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="supplier-label">Reference No</label>
            <input type="text" name="reference_no" class="form-control supplier-input"
                   value="{{ old('reference_no', $po?->reference_no) }}" placeholder="Optional reference">
        </div>
    </div>
</div>

{{-- 02 ITEMS --}}
<div class="supplier-form-section">
    <div class="supplier-section-heading">
        <span class="supplier-section-number">02</span>
        <div>
            <h6>Order Items</h6>
            <p>Add materials, labour or services included in this order</p>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="supplier-add-btn" onclick="poAddRow(this)">
            <i class="bi bi-plus-lg"></i> Add Item
        </button>
    </div>

    <div class="po-items-wrap">
        <table class="po-items-table" data-items-table>
            <thead>
                <tr>
                    <th style="width:24%">Item</th>
                    <th style="width:24%">Description</th>
                    <th style="width:12%">Qty</th>
                    <th style="width:15%">Unit Price</th>
                    <th style="width:15%">Total</th>
                    <th style="width:6%"></th>
                </tr>
            </thead>
            <tbody>
                @if($po && $po->items->count())
                    @foreach($po->items as $i => $item)
                        <tr>
                            <td><input type="text" name="items[{{ $i }}][item_name]" class="form-control supplier-input" value="{{ $item->item_name }}" required></td>
                            <td><input type="text" name="items[{{ $i }}][description]" class="form-control supplier-input" value="{{ $item->description }}"></td>
                            <td><input type="number" step="0.01" min="0.01" name="items[{{ $i }}][quantity]" class="form-control supplier-input po-qty" value="{{ $item->quantity }}" oninput="poRecalc(this)" required></td>
                            <td><input type="number" step="0.01" min="0" name="items[{{ $i }}][unit_price]" class="form-control supplier-input po-price" value="{{ $item->unit_price }}" oninput="poRecalc(this)" required></td>
                            <td class="po-row-total">₹ {{ number_format($item->total, 2) }}</td>
                            <td><button type="button" class="supplier-action-btn supplier-delete-btn" onclick="poRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="po-totals">
        <div class="po-totals-row">
            <span>Subtotal</span>
            <strong data-subtotal>₹ 0.00</strong>
        </div>
        <div class="po-totals-row">
            <span>Discount</span>
            <input type="number" step="0.01" min="0" name="discount" class="form-control supplier-input po-small-input"
                   value="{{ old('discount', $po?->discount ?? 0) }}" oninput="poRecalc(this)">
        </div>
        <div class="po-totals-row">
            <span>Tax</span>
            <input type="number" step="0.01" min="0" name="tax_amount" class="form-control supplier-input po-small-input"
                   value="{{ old('tax_amount', $po?->tax_amount ?? 0) }}" oninput="poRecalc(this)">
        </div>
        <div class="po-totals-row po-grand">
            <span>Grand Total</span>
            <strong data-grand>₹ 0.00</strong>
        </div>
    </div>
</div>

{{-- 03 NOTES --}}
<div class="supplier-form-section">
    <div class="supplier-section-heading">
        <span class="supplier-section-number">03</span>
        <div>
            <h6>Additional Information</h6>
            <p>Internal notes regarding this purchase order</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <label class="supplier-label">Notes</label>
            <textarea name="notes" class="form-control supplier-input" rows="3"
                      placeholder="Add any additional instructions or notes...">{{ old('notes', $po?->notes) }}</textarea>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="supplier-form-footer">
    @if ($isEdit)
        <a href="{{ route('purchase-orders.show', $purchaseOrder) }}" class="supplier-cancel-btn supplier-cancel-link">Cancel</a>
        <button type="submit" class="supplier-save-btn">
            <i class="bi bi-check2-circle"></i> Update Purchase Order
        </button>
    @else
        <button type="button" class="supplier-cancel-btn" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="supplier-save-btn">
            <i class="bi bi-check2-circle"></i> Save Purchase Order
        </button>
    @endif
</div>