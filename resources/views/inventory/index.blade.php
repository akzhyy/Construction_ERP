@extends('layouts.app')

@section('title', 'Inventory Management · BuildPro ERP')
@section('page-title', 'Inventory Dashboard')
@section('page-subtitle', 'Monitor material stock across all warehouses')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}?v={{ time() }}">
@endsection

@section('content')

<div class="inventory-page">

    {{-- Dashboard Statistics --}}
    <div class="inventory-stats">

        {{-- Total Active Items --}}
        <div class="inventory-stat-card">
            <div class="inventory-stat-icon inventory-icon-teal">
                 <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <span>Total Active Items</span>
                <h2>{{ $totalItems }}</h2>
            </div>
        </div>

        {{-- Active Warehouses --}}
        <div class="inventory-stat-card">
            <div class="inventory-stat-icon inventory-icon-green">
                <i class="bi bi-buildings"></i>
            </div>
            <div>
                <span>Active Warehouses</span>
                <h2>{{ $totalWarehouses }}</h2>
            </div>
        </div>

        {{-- Low Stock --}}
        <div class="inventory-stat-card">
            <div class="inventory-stat-icon inventory-icon-amber">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <span>Low Stock Records</span>
                <h2>{{ $lowStockItems->count() }}</h2>
            </div>
        </div>

        {{-- Out of Stock --}}
        <div class="inventory-stat-card">
            <div class="inventory-stat-icon inventory-icon-red">
                <i class="bi bi-box"></i>
            </div>
            <div>
                <span>Out of Stock Records</span>
                <h2>{{ $outOfStockItems->count() }}</h2>
            </div>
        </div>
    </div>

    {{-- Inventory Table --}}
    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>Current Stock Overview</h5>
                <p>Material quantities available in each warehouse</p>
            </div>
            <a href="{{ route('items.index') }}" class="btn-add-item">
               <i class="bi bi-box-arrow-up-right"></i>
               View Items
            </a>
        </div>

        
            {{-- Search and filters --}}
            <form method="GET"
                action="{{ route('inventory.index') }}"
                        class="inventory-toolbar">

                {{-- Search --}}
                <div class="inventory-search-box">
                     <i class="bi bi-search"></i>
                     <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search item code, name, category, warehouse...">
                </div>

                {{-- Category Filter --}}
                <select name="category_id" class="inventory-filter">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>

                {{-- Warehouse Filter --}}
                <select name="warehouse_id" class="inventory-filter">
                    <option value="">All Warehouses</option>
                        @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}"
                             @selected(request('warehouse_id') == $warehouse->id)>
                            {{ $warehouse->name }}
                        </option>
                        @endforeach
                </select>

                {{-- Stock Status --}}
                <select name="status" class="inventory-filter">
                      <option value="">All Status</option>
                      <option value="available" @selected(request('status') === 'available')>
                       Available
                      </option>
                      <option value="low_stock" @selected(request('status') === 'low_stock')>
                       Low Stock
                      </option>
                      <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>
                       Out of Stock
                      </option>
                </select>

                    <button type="submit" class="inventory-filter-btn">
                         <i class="bi bi-funnel"></i>
                          Filter
                    </button>

                {{-- Reset --}}
                @if(request()->hasAny(['search', 'category_id', 'warehouse_id', 'status']))
                <a href="{{ route('inventory.index') }}" class="inventory-reset-btn">
                 Reset
                </a>
                @endif

            </form>

        <div class="table-responsive">
            <table class="table items-table">
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Warehouse</th>
                        <th>Available Quantity</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($inventories as $inventory)
                        <tr>
                            <td>{{ $inventory->item->item_code }}</td>

                            <td>{{ $inventory->item->name }}</td>

                            <td>
                                {{ $inventory->item->category->name ?? 'N/A' }}
                            </td>

                            <td>{{ $inventory->warehouse->name }}</td>

                            <td>
                                {{ number_format($inventory->quantity, 2) }}
                                {{ $inventory->item->unit }}
                            </td>

                            <td>
                                {{ number_format($inventory->item->minimum_stock, 2) }}
                                {{ $inventory->item->unit }}
                            </td>

                            <td>
                                @if($inventory->quantity <= 0)
                                    <span class="inventory-status out">Out of Stock</span>
                                @elseif($inventory->quantity <= $inventory->item->minimum_stock)
                                    <span class="inventory-status low">Low Stock</span>
                                @else
                                    <span class="inventory-status available">Available</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No inventory records found.
                                Stock will appear here after you record Stock In.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="inventory-pagination">
            {{ $inventories->links() }}
        </div>

    </div>

</div>

@endsection