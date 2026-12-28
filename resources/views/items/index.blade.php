@extends('layouts.app')

@section('title', 'Items Management · BuildPro ERP')
@section('page-title', 'Items Management')
@section('page-subtitle', 'Manage construction materials and inventory items')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}?v={{ time() }}">
@endsection

@section('content')

<div class="items-page">

    {{-- Summary Cards --}}
    <div class="items-stats">

        <div class="item-stat-card">
            <div class="item-stat-icon icon-teal">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <span>Total Items</span>
                <h3>{{ $totalItems }}</h3>
            </div>
        </div>

        <div class="item-stat-card">
            <div class="item-stat-icon icon-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span>Active Items</span>
                <h3>{{ $activeItems }}</h3>
            </div>
        </div>

        <div class="item-stat-card">
            <div class="item-stat-icon icon-red">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <span>Inactive Items</span>
                <h3>{{ $inactiveItems }}</h3>
            </div>
        </div>

    </div>

    {{-- Items Table --}}
    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>All Items</h5>
                <p>View and manage your construction materials</p>
            </div>

            <a href="{{ route('items.create') }}" class="items-add-btn">
                <i class="bi bi-plus-lg"></i>
                Add New Item
            </a>
        </div>

        {{-- Search and Filters --}}
        <form action="{{ route('items.index') }}" method="GET">

            <div class="items-filter-bar">

            {{-- Search --}}
            <input type="text"
                   name="search"
                   placeholder="Search item code or name..."
                   value="{{ request('search') }}"
            >

            {{-- Category Filter --}}
            <select name="category">
                 <option value="">All Categories</option>

                 @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                           {{ request('category') == $category->id ? 'selected' : '' }}>
                           {{ $category->name }}
                    </option>
                @endforeach
            </select>

            {{-- Status Filter --}}
            <select name="status">
                <option value="">All Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                     Active
                </option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                     Inactive
                </option>
            </select>

            <button type="submit">
               <i class="bi bi-search"></i> Search
            </button>

            <a href="{{ route('items.index') }}">
               Reset
            </a>

            </div>

        </form>

        <div class="items-table-wrap">

            <table class="items-table">

                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Default Rate</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($items as $item)

                        <tr>
                            <td>{{ $item->item_code }}</td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->category->name ?? 'N/A' }}</td>

                            <td>{{ $item->unit }}</td>

                            <td>₹{{ number_format($item->default_rate, 2) }}</td>

                            <td>{{ $item->minimum_stock }}</td>

                            <td>
                                @if($item->status)
                                    <span class="item-status status-active">Active</span>
                                @else
                                    <span class="item-status status-inactive">Inactive</span>
                                @endif
                            </td>

                            <td class="item-actions">
                                <a href="{{ route('items.show', $item->id) }}">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('items.edit', $item->id) }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('items.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this item?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                No items found. Add your first item.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="items-pagination">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection