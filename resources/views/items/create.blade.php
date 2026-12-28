@extends('layouts.app')

@section('title', 'Add New Item - BuildPro ERP')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endpush

@section('content')

<div class="items-page">

    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>Add New Item</h5>
                <p>Enter the construction material details below.</p>
            </div>

            <a href="{{ $selectedCategoryId
                ? route('item-categories.show', $selectedCategoryId)
                : route('items.index') }}"
               class="items-add-btn">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <div class="row g-3 p-3">

                {{-- Item Code --}}
                <div class="col-md-6">
                    <label class="form-label">Item Code</label>
                    <input type="text" name="item_code"
                        class="form-control"
                        value="{{ old('item_code') }}"
                        placeholder="Example: CEM001" required>

                    @error('item_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Item Name --}}
                <div class="col-md-6">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Example: OPC Cement 50kg" required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="col-md-6">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $selectedCategoryId) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Unit --}}
                <div class="col-md-6">
                    <label class="form-label">Unit</label>

                    <select name="unit" class="form-select" required>
                        <option value="">Select Unit</option>

                        @foreach(['Nos', 'Kg', 'Bag', 'Ton', 'Cft', 'Sqft', 'Meter', 'Litre', 'Box', 'Roll'] as $unit)
                            <option value="{{ $unit }}"
                                {{ old('unit') == $unit ? 'selected' : '' }}>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>

                    @error('unit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Rate --}}
                <div class="col-md-6">
                    <label class="form-label">Default Rate (₹)</label>

                    <input type="number" step="0.01" min="0"
                        name="default_rate"
                        class="form-control"
                        value="{{ old('default_rate', 0) }}"
                        onfocus="if(this.value == '0') this.select();"
                        onblur="if(this.value == '') this.value = '0';"
                        required>

                    @error('default_rate')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Minimum Stock --}}
                <div class="col-md-6">
                    <label class="form-label">Minimum Stock</label>

                    <input type="number" step="0.01" min="0"
                        name="minimum_stock"
                        class="form-control"
                        value="{{ old('minimum_stock', 0) }}"
                        onfocus="if(this.value == '0') this.select();"
                        onblur="if(this.value == '') this.value = '0';"
                        required>

                    @error('minimum_stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- HSN Code --}}
                <div class="col-md-6">
                    <label class="form-label">HSN Code</label>

                    <input type="text" name="hsn_code"
                        class="form-control"
                        value="{{ old('hsn_code') }}"
                        placeholder="Optional">
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>
                        <option value="1"
                            {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ old('status') == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-12 d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ $selectedCategoryId
                        ? route('item-categories.show', $selectedCategoryId)
                        : route('items.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="items-add-btn">
                        <i class="bi bi-check-lg"></i> Save Item
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection
