@extends('layouts.app')

@section('title', $itemCategory->name . ' - BuildPro ERP')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/item-categories.css') }}">
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
@endpush

@section('content')

<div class="category-show-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>{{ $itemCategory->name }}</h2>
            <p>Manage materials under this category</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('items.create', ['category_id' => $itemCategory->id]) }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Item
            </a>

            <a href="{{ route('item-categories.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>
    </div>

    {{-- Category Details --}}
    <div class="category-card">

        <div class="card-header">
            <div class="category-icon">
                <i class="bi bi-folder2-open"></i>
            </div>

            <div>
                <h3>{{ $itemCategory->name }}</h3>
                <span class="category-subtitle">Item Category</span>
            </div>

            <span class="status-badge {{ $itemCategory->status ? 'active' : 'inactive' }}">
                {{ $itemCategory->status ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="card-body">

            <div class="detail-item">
                <label>Category ID</label>
                <p>#{{ $itemCategory->id }}</p>
            </div>

            <div class="detail-item">
                <label>Description</label>
                <p>{{ $itemCategory->description ?: 'No description available' }}</p>
            </div>

            <div class="detail-item">
                <label>Total Items</label>
                <p>{{ $itemCategory->items->count() }}</p>
            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('item-categories.edit', $itemCategory->id) }}"
               class="btn-edit">
                <i class="bi bi-pencil-square"></i> Edit Category
            </a>
        </div>

    </div>

    {{-- Items List --}}
    <div class="items-panel mt-4">

        <div class="items-panel-header">
            <div>
                <h5>Category Items</h5>
                <p>All materials belonging to {{ $itemCategory->name }}</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Unit</th>
                        <th>Rate</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($itemCategory->items as $item)
                        <tr>
                            <td>{{ $item->item_code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->unit }}</td>
                            <td>₹{{ number_format($item->default_rate, 2) }}</td>
                            <td>{{ $item->minimum_stock }}</td>
                            <td>
                                {{ $item->status ? 'Active' : 'Inactive' }}
                            </td>
                            <td>
                                <a href="{{ route('items.edit', $item->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No items added to this category yet.
                                <br>
                                <small>Click Add New Item to get started.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
