@php
    $inv = $invoice ?? null;
    $isEdit = !empty($isEdit);
@endphp

{{-- 01 INVOICE DETAILS --}}
<div class="billing-form-section">
    <div class="billing-section-heading">
        <span class="billing-section-number">01</span>
        <div>
            <h6>Invoice Details</h6>
            <p>Basic invoice and client information</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="billing-label">Invoice Number <span>*</span></label>
            <input type="text" name="invoice_number" class="billing-input"
                   value="{{ old('invoice_number', $inv?->invoice_number ?? 'INV-' . str_pad((\App\Models\Invoice::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT)) }}"
                   required>
        </div>

        <div class="col-md-6">
            <label class="billing-label">Client <span>*</span></label>
            <select name="client_id" class="billing-input" required>
                <option value="">Select client</option>
                @foreach ($clients as $c)
                    <option value="{{ $c->id }}" @selected(old('client_id', $inv?->client_id) == $c->id)>
                        {{ $c->name }}{{ $c->company_name ? ' · '.$c->company_name : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="billing-label">Project (optional)</label>
            <select name="project_id" class="billing-input">
                <option value="">Not linked to a project</option>
                @foreach (($projects ?? []) as $p)
                    <option value="{{ $p->id }}" @selected(old('project_id', $inv?->project_id) == $p->id)>
                        {{ $p->name }}{{ $p->project_code ? ' · '.$p->project_code : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="billing-label">Invoice Date <span>*</span></label>
            <input type="date" name="invoice_date" class="billing-input"
                   value="{{ old('invoice_date', $inv?->invoice_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
        </div>

        <div class="col-md-6">
            <label class="billing-label">Due Date</label>
            <input type="date" name="due_date" class="billing-input"
                   value="{{ old('due_date', $inv?->due_date?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-6">
            <label class="billing-label">Status</label>
            <select name="status" class="billing-input">
                @foreach (['Pending','Paid','Overdue','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $inv?->status ?? 'Pending') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- 02 ITEMS --}}
<div class="billing-form-section">
    <div class="billing-section-heading">
        <span class="billing-section-number">02</span>
        <div>
            <h6>Invoice Items</h6>
            <p>Add line items included in this invoice</p>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="billing-add-btn" onclick="invAddRow(this)">
            <i class="bi bi-plus-lg"></i> Add Item
        </button>
    </div>

    <div class="inv-items-wrap">
        <table class="inv-items-table" data-items-table>
            <thead>
                <tr>
                    <th style="width:26%">Item</th>
                    <th style="width:26%">Description</th>
                    <th style="width:12%">Qty</th>
                    <th style="width:15%">Unit Price</th>
                    <th style="width:15%">Total</th>
                    <th style="width:6%"></th>
                </tr>
            </thead>
            <tbody>
                @if($inv && $inv->items->count())
                    @foreach($inv->items as $i => $item)
                        <tr>
                            <td><input type="text" name="items[{{ $i }}][item_name]" class="billing-input" value="{{ $item->item_name }}" required></td>
                            <td><input type="text" name="items[{{ $i }}][description]" class="billing-input" value="{{ $item->description }}"></td>
                            <td><input type="number" step="0.01" min="0.01" name="items[{{ $i }}][quantity]" class="billing-input inv-qty" value="{{ $item->quantity }}" oninput="invRecalc(this)" required></td>
                            <td><input type="number" step="0.01" min="0" name="items[{{ $i }}][unit_price]" class="billing-input inv-price" value="{{ $item->unit_price }}" oninput="invRecalc(this)" required></td>
                            <td class="inv-row-total">₹ {{ number_format($item->total, 2) }}</td>
                            <td><button type="button" class="billing-action-btn billing-delete-btn" onclick="invRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="inv-totals">
        <div class="inv-totals-row">
            <span>Subtotal</span>
            <strong data-subtotal>₹ 0.00</strong>
        </div>
        <div class="inv-totals-row">
            <span>Discount</span>
            <input type="number" step="0.01" min="0" name="discount" class="billing-input inv-small-input"
                   value="{{ old('discount', $inv?->discount ?? 0) }}" oninput="invRecalc(this)">
        </div>
        <div class="inv-totals-row">
            <span>Tax (%)</span>
            <input type="number" step="0.01" min="0" max="100" name="tax_rate" class="billing-input inv-small-input"
                   value="{{ old('tax_rate', $inv?->tax_rate ?? 0) }}" oninput="invRecalc(this)">
        </div>
        <div class="inv-totals-row">
            <span>Tax Amount</span>
            <strong data-tax>₹ 0.00</strong>
        </div>
        <div class="inv-totals-row inv-grand">
            <span>Grand Total</span>
            <strong data-grand>₹ 0.00</strong>
        </div>
    </div>
</div>

{{-- 03 NOTES --}}
<div class="billing-form-section">
    <div class="billing-section-heading">
        <span class="billing-section-number">03</span>
        <div>
            <h6>Additional Information</h6>
            <p>Payment terms and notes</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <label class="billing-label">Notes</label>
            <textarea name="notes" class="billing-input" rows="3"
                      placeholder="Enter payment terms, instructions...">{{ old('notes', $inv?->notes) }}</textarea>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div class="billing-form-footer">
    @if ($isEdit)
        <a href="{{ route('customer-billing.show', $invoice) }}" class="billing-cancel-btn">Cancel</a>
        <button type="submit" class="billing-save-btn">
            <i class="bi bi-check2-circle"></i> Update Invoice
        </button>
    @else
        <button type="button" class="billing-cancel-btn" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="billing-save-btn">
            <i class="bi bi-check2-circle"></i> Save Invoice
        </button>
    @endif
</div>