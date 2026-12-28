@extends('layouts.app')

@section('title', 'Stock Out · BuildPro ERP')
@section('page-title', 'Stock Out')
@section('page-subtitle', 'Issue materials from warehouse to construction sites')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stock-in.css') }}">
@endsection

@section('content')

<div class="stock-in-page">

    <div class="stock-in-card">

        <div class="stock-in-header">
            <div>
                <h4>Material Issue</h4>
                <p>Enter the details of materials issued from the warehouse.</p>
            </div>

            <a href="{{ route('inventory.index') }}" class="stock-back-btn">
                <i class="bi bi-arrow-left"></i> Back to Inventory
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                Please correct the errors below.
            </div>
        @endif

        <form action="{{ route('stock-out.store') }}" method="POST">
            @csrf

            <div class="stock-form-grid">

                {{-- Item --}}
                <div class="stock-form-group">
                    <label for="item_id">Material / Item <span>*</span></label>

                    <select name="item_id" id="item_id" required disabled>
                        <option value="">Select Warehouse First</option></select>
                    <small id="available-stock" class="text-info"></small>
                    @error('item_id')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Warehouse --}}
                <div class="stock-form-group">
                    <label for="warehouse_id">Issue From Warehouse <span>*</span></label>

                    <select name="warehouse_id" id="warehouse_id" required>
                        <option value="">Select Warehouse</option>

                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->warehouse_code }} - {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('warehouse_id')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div class="stock-form-group">
                    <label for="quantity">Issued Quantity <span>*</span></label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           step="0.01"
                           min="0.01"
                           value="{{ old('quantity') }}"
                           placeholder="Enter issue quantity"
                           required>

                    @error('quantity')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Reference Number --}}
                <div class="stock-form-group">
                    <label for="reference_number">Issue Reference Number</label>

                    <input type="text"
                           name="reference_number"
                           id="reference_number"
                           value="{{ old('reference_number') }}"
                           placeholder="e.g. ISSUE-001">
                    
                    @error('reference_number')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Movement Date --}}
                <div class="stock-form-group">
                    <label for="movement_date">Issue Date <span>*</span></label>

                    <input type="date"
                           name="movement_date"
                           id="movement_date"
                           value="{{ old('movement_date', date('Y-m-d')) }}"
                           required>

                    @error('movement_date')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Notes --}}
                <div class="stock-form-group full-width">
                    <label for="notes">Purpose / Notes</label>

                    <textarea name="notes"
                              id="notes"
                              rows="4"
                              placeholder="Enter project, site or material issue details...">{{ old('notes') }}</textarea>

                    @error('notes')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="stock-form-actions">
                <a href="{{ route('inventory.index') }}" class="stock-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="stock-submit-btn">
                    <i class="bi bi-box-arrow-up"></i>
                    Issue Stock
                </button>
            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const warehouseSelect = document.getElementById('warehouse_id');
    const itemSelect = document.getElementById('item_id');
    const quantityInput = document.getElementById('quantity');
    const availableStock = document.getElementById('available-stock');

    let items = [];

    warehouseSelect.addEventListener('change', function () {

        const warehouseId = this.value;

        itemSelect.innerHTML = '<option value="">Loading items...</option>';
        itemSelect.disabled = true;
        availableStock.textContent = '';
        quantityInput.value = '';

        if (!warehouseId) {
            itemSelect.innerHTML = '<option value="">Select Warehouse First</option>';
            return;
        }

        fetch(`/stock-out/available-items/${warehouseId}`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to load items');
                return response.json();
            })
            .then(data => {

                items = data;
                itemSelect.innerHTML = '<option value="">Select Item</option>';

                if (items.length === 0) {
                    itemSelect.innerHTML =
                        '<option value="">No available stock</option>';
                    return;
                }

                items.forEach(item => {

                    const option = document.createElement('option');

                    option.value = item.id;
                    option.textContent =
                        `${item.item_code} - ${item.name} (${item.quantity} ${item.unit})`;

                    itemSelect.appendChild(option);
                });

                itemSelect.disabled = false;
            })
            .catch(error => {
                console.error(error);
                itemSelect.innerHTML =
                    '<option value="">Unable to load items</option>';
            });
    });

    itemSelect.addEventListener('change', function () {

        const selectedItem = items.find(
            item => item.id == this.value
        );

        if (selectedItem) {
            availableStock.textContent =
                `Available Stock: ${selectedItem.quantity} ${selectedItem.unit}`;

            quantityInput.max = selectedItem.quantity;
        } else {
            availableStock.textContent = '';
            quantityInput.removeAttribute('max');
        }
    });

    quantityInput.addEventListener('input', function () {

        const selectedItem = items.find(
            item => item.id == itemSelect.value
        );

        if (selectedItem && Number(this.value) > Number(selectedItem.quantity)) {
            this.setCustomValidity(
                `Only ${selectedItem.quantity} ${selectedItem.unit} available.`
            );
        } else {
            this.setCustomValidity('');
        }
    });

    // Load items automatically if warehouse was previously selected
    if (warehouseSelect.value) {
        warehouseSelect.dispatchEvent(new Event('change'));
    }

});
</script>

@endsection
