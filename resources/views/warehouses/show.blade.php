@extends('layouts.app')

@section('title', 'Warehouse Details · BuildPro ERP')
@section('page-title', 'Warehouse Management')
@section('page-subtitle', 'View warehouse information')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warehouses.css') }}">
@endsection

@section('content')
<div class="warehouses-page">

    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>Warehouse Details</h5>
                <p>Complete information about this warehouse</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                   class="items-add-btn">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>

                <a href="{{ route('warehouses.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Warehouse Code</label>
                    <h6>{{ $warehouse->warehouse_code }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Warehouse Name</label>
                    <h6>{{ $warehouse->name }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Warehouse Type</label>
                    <h6>{{ $warehouse->type }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contact Person</label>
                    <h6>{{ $warehouse->contact_person ?? 'N/A' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <h6>{{ $warehouse->phone ?? 'N/A' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    @if($warehouse->status)
                        <span class="item-status status-active">Active</span>
                    @else
                        <span class="item-status status-inactive">Inactive</span>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label">Warehouse Address</label>
                    <h6>{{ $warehouse->address ?? 'N/A' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Created Date</label>
                    <h6>{{ $warehouse->created_at->format('d M Y') }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Updated</label>
                    <h6>{{ $warehouse->updated_at->format('d M Y') }}</h6>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
