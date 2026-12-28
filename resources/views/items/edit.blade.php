@extends('layouts.app')

@section('title', 'Edit Item · BuildPro ERP')
@section('page-title', 'Inventory Management')
@section('page-subtitle', 'Update construction material details')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endsection

@section('content')
<div class="items-page">

    <div class="items-panel">
        <div class="items-panel-header">
            <div>
                <h5>Edit Item</h5>
                <p>Update the item details below.</p>
            </div>

            <a href="{{ route('items.index') }}" class="items-add-btn">
                <i class="bi bi-arrow-left"></i> Back to Items
            </a>
        </div>

        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 p-3">

                <div class="col-md-6">
                    <label class="form-label">Item Code</label>
                    <input type="text" name="item_code" class="form-control"
                        value="{{ old('item_code', $item->item_code) }}" required>
                    @error('item_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $item->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Item Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $item->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Unit</label>
                    <select name="unit" class="form-select" required>
                        @foreach(['Nos', 'Kg', 'Bag', 'Ton', 'Cft', 'Sqft', 'Meter', 'Litre'] as $unit)
                            <option value="{{ $unit }}"
                                @selected(old('unit', $item->unit) == $unit)>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Default Rate (₹)</label>
                    <input type="number" step="0.01" min="0"
                        name="default_rate" class="form-control"
                        value="{{ old('default_rate', $item->default_rate) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Minimum Stock</label>
                    <input type="number" step="0.01" min="0"
                        name="minimum_stock" class="form-control"
                        value="{{ old('minimum_stock', $item->minimum_stock) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">HSN Code</label>
                    <input type="text" name="hsn_code" class="form-control"
                        value="{{ old('hsn_code', $item->hsn_code) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1" @selected(old('status', $item->status) == 1)>Active</option>
                        <option value="0" @selected(old('status', $item->status) == 0)>Inactive</option>
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('items.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="items-add-btn">
                        <i class="bi bi-check-lg"></i> Update Item
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
