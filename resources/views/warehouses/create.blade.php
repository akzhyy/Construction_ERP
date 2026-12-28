@extends('layouts.app')

@section('title', 'Add Warehouse · BuildPro ERP')
@section('page-title', 'Warehouse Management')
@section('page-subtitle', 'Register a new storage location')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warehouses.css') }}">
@endsection

@section('content')
<div class="warehouses-page">

    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>Add New Warehouse</h5>
                <p>Enter warehouse information below.</p>
            </div>

            <a href="{{ route('warehouses.index') }}" class="items-add-btn">
                <i class="bi bi-arrow-left"></i> Back to Warehouses
            </a>
        </div>

        <form action="{{ route('warehouses.store') }}" method="POST">
            @csrf

            <div class="row g-3 p-3">

                <div class="col-md-6">
                    <label class="form-label">Warehouse Code</label>
                    <input type="text"
                        class="form-control"
                        value="Auto-generated"
                        readonly>
                    
                        <small class="text-muted">
                            Warehouse code will be generated automatically after saving.
                        </small>
                
                </div>

                <div class="col-md-6">
                    <label class="form-label">Warehouse Name</label>
                    <input type="text" name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Example: Main Warehouse" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Warehouse Type</label>
                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="Central">Central Warehouse</option>
                        <option value="Regional">Regional Warehouse</option>
                        <option value="Site Store">Site Store</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person"
                        class="form-control"
                        value="{{ old('contact_person') }}"
                        placeholder="Enter contact person">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Warehouse Address</label>
                    <textarea name="address" class="form-control"
                        rows="3"
                        placeholder="Enter complete warehouse address">{{ old('address') }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('warehouses.index') }}"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Warehouse
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>
@endsection
