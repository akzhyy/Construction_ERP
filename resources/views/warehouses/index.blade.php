@extends('layouts.app')

@section('title', 'Warehouses · BuildPro ERP')
@section('page-title', 'Warehouse Management')
@section('page-subtitle', 'Manage your material storage locations')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warehouses.css') }}">
@endsection

@section('content')
<div class="warehouses-page">

    {{-- Summary Cards --}}
    <div class="items-stats">

        <div class="item-stat-card">
            <div class="item-stat-icon icon-teal">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <span>Total Warehouses</span>
                <h3>{{ $totalWarehouses }}</h3>
            </div>
        </div>

        <div class="item-stat-card">
            <div class="item-stat-icon icon-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span>Active Warehouses</span>
                <h3>{{ $activeWarehouses }}</h3>
            </div>
        </div>

        <div class="item-stat-card">
            <div class="item-stat-icon icon-red">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <span>Inactive Warehouses</span>
                <h3>{{ $inactiveWarehouses }}</h3>
            </div>
        </div>

    </div>

    {{-- Warehouse Table --}}
    <div class="items-panel">

        <div class="items-panel-header">
            <div>
                <h5>All Warehouses</h5>
                <p>View and manage your storage locations</p>
            </div>

            <a href="{{ route('warehouses.create') }}" class="items-add-btn">
                <i class="bi bi-plus-lg"></i>
                Add New Warehouse
            </a>
        </div>

        <div class="items-table-wrap">
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Warehouse Code</th>
                        <th>Warehouse Name</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($warehouses as $warehouse)
                        <tr>
                            <td>{{ $warehouse->warehouse_code }}</td>
                            <td>{{ $warehouse->name }}</td>
                            <td>{{ $warehouse->type }}</td>
                            <td>{{ $warehouse->address ?? 'N/A' }}</td>
                            <td>{{ $warehouse->contact_person ?? 'N/A' }}</td>
                            <td>{{ $warehouse->phone ?? 'N/A' }}</td>
                            <td>
                                @if($warehouse->status)
                                    <span class="item-status status-active">Active</span>
                                @else
                                    <span class="item-status status-inactive">Inactive</span>
                                @endif
                            </td>
                            <td class="item-actions">
                                
                                <a href="{{ route('warehouses.show', $warehouse->id) }}"
                                   title="View Warehouse">
                                <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                                    title="Edit Warehouse">
                                <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('warehouses.destroy', $warehouse->id) }}"
                                   method="POST"
                                     onsubmit="return confirm('Are you sure you want to delete this warehouse?')">
                                    @csrf
                                    @method('DELETE')

                                <button type="submit" title="Delete Warehouse">
                                   <i class="bi bi-trash"></i>
                                </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No warehouses found. Add your first warehouse.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="items-pagination">
            {{ $warehouses->links() }}
        </div>

    </div>
</div>
@endsection
