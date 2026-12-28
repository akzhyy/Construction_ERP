@extends('layouts.app')

@section('title', 'Stock In · BuildPro ERP')
@section('page-title', 'Stock In')
@section('page-subtitle', 'Receive materials into your warehouse')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stock-in.css') }}">
@endsection

@section('content')

<div class="stock-in-page">

    <div class="stock-in-card">

        <div class="stock-in-header">
            <div>
                <h4>Goods Receiving</h4>
                <p>Enter the details of materials received.</p>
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

        <form action="{{ route('stock-in.store') }}" method="POST">
            @csrf

            <div class="stock-form-grid">

                {{-- Item --}}
                <div class="stock-form-group">
                    <label for="item_id">Material / Item <span>*</span></label>

                    <select name="item_id" id="item_id" required>
                        <option value="">Select Item</option>

                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->item_code }} - {{ $item->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('item_id')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Warehouse --}}
                <div class="stock-form-group">
                    <label for="warehouse_id">Warehouse <span>*</span></label>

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
                    <label for="quantity">Received Quantity <span>*</span></label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           step="0.01"
                           min="0.01"
                           value="{{ old('quantity') }}"
                           placeholder="Enter quantity"
                           required>

                    @error('quantity')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Reference Number --}}
                <div class="stock-form-group">
                    <label for="reference_number">Reference Number</label>

                    <input type="text"
                           name="reference_number"
                           id="reference_number"
                           value="{{ old('reference_number') }}"
                           placeholder="e.g. GRN-001 or invoice number">

                    @error('reference_number')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Movement Date --}}
                <div class="stock-form-group">
                    <label for="movement_date">Received Date <span>*</span></label>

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
                    <label for="notes">Notes</label>

                    <textarea name="notes"
                              id="notes"
                              rows="4"
                              placeholder="Enter additional details...">{{ old('notes') }}</textarea>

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
                    <i class="bi bi-box-arrow-in-down"></i>
                    Receive Stock
                </button>
            </div>

        </form>

    </div>

</div>

@endsection