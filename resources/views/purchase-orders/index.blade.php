@extends('layouts.app')

@section('title', 'Purchase Orders · BuildPro ERP')
@section('page-title', 'Purchase Orders')
@section('page-subtitle', 'Create and track purchase orders raised to your suppliers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/purchase-orders.css') }}">
@endpush

@section('content')

<div class="po-page">

    {{-- Success message --}}
    @if (session('success'))
        <div class="po-alert po-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary cards --}}
    <section class="po-stats">

        <div class="po-stat-card">
            <div class="po-stat-icon po-icon-teal">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <span>Total Orders</span>
                <h2>{{ $stats['total'] }}</h2>
            </div>
        </div>

        <div class="po-stat-card">
            <div class="po-stat-icon po-icon-amber">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <span>Pending</span>
                <h2>{{ $stats['pending'] }}</h2>
            </div>
        </div>

        <div class="po-stat-card">
            <div class="po-stat-icon po-icon-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span>Approved</span>
                <h2>{{ $stats['approved'] }}</h2>
            </div>
        </div>

        <div class="po-stat-card">
            <div class="po-stat-icon po-icon-red">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <span>Cancelled</span>
                <h2>{{ $stats['cancelled'] }}</h2>
            </div>
        </div>

    </section>

    {{-- Purchase order table panel --}}
    <section class="po-panel">

        <div class="po-panel-header">
            <div>
                <h3>All Purchase Orders</h3>
                <p>{{ $orders->total() }} orders raised</p>
            </div>

            <a href="{{ route('purchase-orders.create') }}" class="po-add-btn">
                <i class="bi bi-plus-lg"></i>
                New Purchase Order
            </a>
        </div>

        {{-- Search and filters --}}
        <form method="GET"
              action="{{ route('purchase-orders.index') }}"
              class="po-toolbar">

            <div class="po-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search PO number, supplier, reference...">
            </div>

            <select name="status" class="po-filter">
                <option value="">All Status</option>
                @foreach (['Draft', 'Pending', 'Approved', 'Received', 'Cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="po-filter-btn">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('purchase-orders.index') }}" class="po-reset-btn">
                    Reset
                </a>
            @endif

        </form>

        {{-- Table --}}
        <div class="po-table-wrap">
            <table class="po-table">

                <thead>
                    <tr>
                        <th>PO Number</th>
                        <th>Supplier</th>
                        <th>PO Date</th>
                        <th>Expected Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>

                            <td>
                                <div class="po-number-cell">
                                    <div class="po-avatar">
                                        {{ strtoupper(substr($order->po_number, 0, 2)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $order->po_number }}</strong>
                                        @if ($order->reference_no)
                                            <small>Ref: {{ $order->reference_no }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="po-supplier-cell">
                                    <span>
                                        <i class="bi bi-truck"></i>
                                        {{ $order->supplier->name ?? '—' }}
                                    </span>
                                    @if ($order->supplier && $order->supplier->phone)
                                        <span>
                                            <i class="bi bi-telephone"></i>
                                            {{ $order->supplier->phone }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="po-date">
                                    {{ \Carbon\Carbon::parse($order->po_date)->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <span class="po-date">
                                    {{ $order->expected_date
                                        ? \Carbon\Carbon::parse($order->expected_date)->format('d M Y')
                                        : '—' }}
                                </span>
                            </td>

                            <td>
                                <strong class="po-total">
                                    ₹ {{ number_format($order->grand_total, 2) }}
                                </strong>
                            </td>

                            <td>
                                @php
                                    $statusClass = match($order->status) {
                                        'Approved'  => 'status-approved',
                                        'Pending'   => 'status-pending',
                                        'Received'  => 'status-received',
                                        'Cancelled' => 'status-inactive',
                                        default     => 'status-draft',
                                    };
                                @endphp
                                <span class="po-status {{ $statusClass }}">
                                    <span></span> {{ $order->status }}
                                </span>
                            </td>

                            <td>
                                <div class="po-actions">

                                    <a href="{{ route('purchase-orders.show', $order) }}"
                                       class="po-action-btn"
                                       title="View order">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('purchase-orders.edit', $order) }}"
                                       class="po-action-btn"
                                       title="Edit order">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('purchase-orders.destroy', $order) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this purchase order?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="po-action-btn po-delete-btn"
                                                title="Delete order">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="po-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No purchase orders found</h4>
                                    <p>Create a new purchase order or change your search filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($orders->hasPages())
            <div class="po-pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </section>

</div>

@endsection