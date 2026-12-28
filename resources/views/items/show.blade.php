@extends('layouts.app')

@section('title', 'View Item · BuildPro ERP')
@section('page-title', 'Inventory Management')
@section('page-subtitle', 'View item details')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endsection

@section('content')
<div class="items-page">

    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>Item Details</h5>
                <p>Complete information about this material.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('items.edit', $item->id) }}" class="items-add-btn">
                    <i class="bi bi-pencil"></i> Edit
                </a>

                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="row g-3 p-4">

            <div class="col-md-6">
                <label class="form-label">Item Code</label>
                <h6>{{ $item->item_code }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Item Name</label>
                <h6>{{ $item->name }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category</label>
                <h6>{{ $item->category->name ?? 'N/A' }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Unit</label>
                <h6>{{ $item->unit }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Default Rate</label>
                <h6>₹{{ number_format($item->default_rate, 2) }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Minimum Stock</label>
                <h6>{{ $item->minimum_stock }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">HSN Code</label>
                <h6>{{ $item->hsn_code ?: 'N/A' }}</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                @if($item->status)
                    <span class="item-status status-active">Active</span>
                @else
                    <span class="item-status status-inactive">Inactive</span>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
