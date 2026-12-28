@extends('layouts.app')

@section('title', 'Stock Ledger · BuildPro ERP')
@section('page-title', 'Stock Ledger')
@section('page-subtitle', 'Track all material stock transactions')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stock-ledger.css') }}">
@endsection

@section('content')

<div class="stock-ledger-page">

    {{-- Page Header --}}
    <div class="ledger-header">
        <div>
            <h4>Material Transaction History</h4>
            <p>View Stock In, Stock Out and other stock movements.</p>
        </div>

        <a href="{{ route('inventory.index') }}" class="ledger-back-btn">
            <i class="bi bi-arrow-left"></i> Back to Inventory
        </a>
    </div>

    {{-- Filters --}}
    <div class="items-panel ledger-filter-panel">

        <div class="ledger-panel-heading">
            <h5><i class="bi bi-funnel"></i> Filter Transactions</h5>
        </div>

        <form action="{{ route('stock-ledger.index') }}" method="GET">

            <div class="ledger-filter-grid">

                <div class="ledger-filter-group">
                    <label>Material / Item</label>
                    <select name="item_id">
                        <option value="">All Items</option>

                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->item_code }} - {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ledger-filter-group">
                    <label>Warehouse</label>
                    <select name="warehouse_id">
                        <option value="">All Warehouses</option>

                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ledger-filter-group">
                    <label>Transaction Type</label>
                    <select name="type">
                        <option value="">All Transactions</option>
                        <option value="Stock In" {{ request('type') == 'Stock In' ? 'selected' : '' }}>Stock In</option>
                        <option value="Stock Out" {{ request('type') == 'Stock Out' ? 'selected' : '' }}>Stock Out</option>
                        <option value="Transfer In" {{ request('type') == 'Transfer In' ? 'selected' : '' }}>Transfer In</option>
                        <option value="Transfer Out" {{ request('type') == 'Transfer Out' ? 'selected' : '' }}>Transfer Out</option>
                        <option value="Adjustment" {{ request('type') == 'Adjustment' ? 'selected' : '' }}>Adjustment</option>
                    </select>
                </div>

                <div class="ledger-filter-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}">
                </div>

                <div class="ledger-filter-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}">
                </div>

            </div>

            <div class="ledger-filter-actions">
                <a href="{{ route('stock-ledger.index') }}" class="ledger-reset-btn">
                    Reset
                </a>

                <button type="submit" class="ledger-filter-btn">
                    <i class="bi bi-search"></i> Apply Filters
                </button>
            </div>

        </form>
    </div>

    {{-- Transaction Table --}}
    <div class="items-panel ledger-table-panel">

        <div class="ledger-table-heading">
            <div>
                <h5>Stock Transactions</h5>
                <p>{{ $movements->total() }} transaction records found</p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table items-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference No.</th>
                        <th>Item Code</th>
                        <th>Material</th>
                        <th>Warehouse</th>
                        <th>Transaction</th>
                        <th>Quantity</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $movement)

                        <tr>
                            <td>
                                {{ $movement->movement_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $movement->reference_number ?? '—' }}
                            </td>

                            <td>
                                {{ $movement->item->item_code }}
                            </td>

                            <td>
                                {{ $movement->item->name }}
                            </td>

                            <td>
                                {{ $movement->warehouse->name }}
                            </td>

                            <td>
                                @if($movement->type == 'Stock In' || $movement->type == 'Transfer In')
                                    <span class="ledger-type in">
                                        {{ $movement->type }}
                                    </span>
                                @elseif($movement->type == 'Stock Out' || $movement->type == 'Transfer Out')
                                    <span class="ledger-type out">
                                        {{ $movement->type }}
                                    </span>
                                @else
                                    <span class="ledger-type adjustment">
                                        {{ $movement->type }}
                                    </span>
                                @endif
                            </td>

                            <td class="ledger-quantity">
                                @if($movement->type == 'Stock In' || $movement->type == 'Transfer In')
                                    <span class="quantity-in">
                                        +{{ number_format($movement->quantity, 2) }}
                                    </span>
                                @elseif($movement->type == 'Stock Out' || $movement->type == 'Transfer Out')
                                    <span class="quantity-out">
                                        -{{ number_format($movement->quantity, 2) }}
                                    </span>
                                @else
                                    {{ number_format($movement->quantity, 2) }}
                                @endif

                                {{ $movement->item->unit }}
                            </td>

                            <td>
                                {{ $movement->notes ?? '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No stock transactions found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="ledger-pagination">
            {{ $movements->links() }}
        </div>

    </div>

</div>

@endsection
