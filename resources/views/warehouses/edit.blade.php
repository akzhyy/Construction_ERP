@extends('layouts.app')

@section('title', 'Edit Warehouse · BuildPro ERP')
@section('page-title', 'Warehouse Management')
@section('page-subtitle', 'Update warehouse information')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warehouses.css') }}">
@endsection

@section('content')

<div class="warehouses-page">

    <div class="items-panel">

        {{-- Header --}}
        <div class="items-panel-header">
            <div>
                <h5>Edit Warehouse</h5>
                <p>Update the warehouse details below.</p>
            </div>

            <a href="{{ route('warehouses.index') }}" class="items-add-btn">
                <i class="bi bi-arrow-left"></i>
                Back to Warehouses
            </a>
        </div>

        {{-- Edit Form --}}
        <form action="{{ route('warehouses.update', $warehouse->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="row g-3 p-3">

                {{-- Warehouse Code --}}
                <div class="col-md-6">
                    <label class="form-label">Warehouse Code</label>

                    <input type="text"
                           name="warehouse_code"
                           class="form-control"
                           value="{{ old('warehouse_code', $warehouse->warehouse_code) }}"
                           placeholder="Example: WH-001"
                           required>

                    @error('warehouse_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Warehouse Name --}}
                <div class="col-md-6">
                    <label class="form-label">Warehouse Name</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $warehouse->name) }}"
                           placeholder="Enter warehouse name"
                           required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Warehouse Type --}}
                <div class="col-md-6">
                    <label class="form-label">Warehouse Type</label>

                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>

                        @foreach(['Central', 'Regional', 'Site Store'] as $type)
                            <option value="{{ $type }}"
                                {{ old('type', $warehouse->type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>

                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Contact Person --}}
                <div class="col-md-6">
                    <label class="form-label">Contact Person</label>

                    <input type="text"
                           name="contact_person"
                           class="form-control"
                           value="{{ old('contact_person', $warehouse->contact_person) }}"
                           placeholder="Enter contact person">

                    @error('contact_person')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $warehouse->phone) }}"
                           placeholder="Enter phone number">

                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>
                        <option value="1"
                            {{ old('status', $warehouse->status) == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ old('status', $warehouse->status) == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="col-12">
                    <label class="form-label">Warehouse Address</label>

                    <textarea name="address"
                              class="form-control"
                              rows="3"
                              placeholder="Enter complete warehouse address">{{ old('address', $warehouse->address) }}</textarea>

                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="col-12 d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('warehouses.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="items-add-btn">
                        <i class="bi bi-check-lg"></i>
                        Update Warehouse
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection
