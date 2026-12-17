
@extends('layouts.app')

@section('title', 'Suppliers · BuildPro ERP')
@section('page-title', 'Suppliers')
@section('page-subtitle', 'Manage your material, labour, equipment and service vendors')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endpush

@section('content')

<div class="suppliers-page">

    {{-- Success message --}}
    @if (session('success'))
        <div class="supplier-alert supplier-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary cards --}}
    <section class="supplier-stats">

        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-teal">
                <i class="bi bi-truck"></i>
            </div>
            <div>
                <span>Total Suppliers</span>
                <h2>{{ $stats['total'] }}</h2>
            </div>
        </div>

        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-green">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span>Active Suppliers</span>
                <h2>{{ $stats['active'] }}</h2>
            </div>
        </div>

        <div class="supplier-stat-card">
            <div class="supplier-stat-icon supplier-icon-red">
                <i class="bi bi-slash-circle"></i>
            </div>
            <div>
                <span>Inactive Suppliers</span>
                <h2>{{ $stats['inactive'] }}</h2>
            </div>
        </div>

    </section>

    {{-- Supplier table panel --}}
    <section class="supplier-panel">

        <div class="supplier-panel-header">
            <div>
                <h3>All Suppliers</h3>
                <p>{{ $suppliers->total() }} suppliers registered</p>
            </div>

            <button type="button"
                    class="supplier-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#supplierModal">
                <i class="bi bi-plus-lg"></i>
                Add Supplier
            </button>
        </div>

        {{-- Search and filters --}}
        <form method="GET"
              action="{{ route('supplier.index') }}"
              class="supplier-toolbar">

            <div class="supplier-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search supplier, phone, GST, email...">
            </div>

            <select name="type" class="supplier-filter">
                <option value="">All Types</option>
                @foreach (['Material', 'Labour', 'Equipment', 'Service'] as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>
                        {{ $type }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="supplier-filter">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <button type="submit" class="supplier-filter-btn">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if (request()->hasAny(['search', 'type', 'status']))
                <a href="{{ route('supplier.index') }}" class="supplier-reset-btn">
                    Reset
                </a>
            @endif

        </form>

        {{-- Table --}}
        <div class="supplier-table-wrap">
            <table class="supplier-table">

                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Contact Details</th>
                        <th>Supplier Type</th>
                        <th>GST / PAN</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>

                            <td>
                                <div class="supplier-name-cell">
                                    <div class="supplier-avatar">
                                        {{ strtoupper(substr($supplier->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $supplier->name }}</strong>

                                        @if ($supplier->company_name)
                                            <small>{{ $supplier->company_name }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="supplier-contact-cell">
                                    @if ($supplier->contact_person)
                                        <span>
                                            <i class="bi bi-person"></i>
                                            {{ $supplier->contact_person }}
                                        </span>
                                    @endif

                                    @if ($supplier->phone)
                                        <span>
                                            <i class="bi bi-telephone"></i>
                                            {{ $supplier->phone }}
                                        </span>
                                    @endif

                                    @if ($supplier->email)
                                        <span>
                                            <i class="bi bi-envelope"></i>
                                            {{ $supplier->email }}
                                        </span>
                                    @endif

                                    @if (!$supplier->contact_person && !$supplier->phone && !$supplier->email)
                                        <span class="supplier-muted">No contact details</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="supplier-type-badge">
                                    {{ $supplier->supplier_type }}
                                </span>
                            </td>

                            <td>
                                <div class="supplier-tax-cell">
                                    <span>GST: {{ $supplier->gst_number ?: '—' }}</span>
                                    <span>PAN: {{ $supplier->pan_number ?: '—' }}</span>
                                </div>
                            </td>

                            <td>
                                @if ($supplier->is_active)
                                    <span class="supplier-status status-active">
                                        <span></span> Active
                                    </span>
                                @else
                                    <span class="supplier-status status-inactive">
                                        <span></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="supplier-actions">

                                    <a href="{{ route('supplier.show', $supplier) }}"
                                       class="supplier-action-btn"
                                       title="View supplier">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('supplier.edit', $supplier) }}"
                                       class="supplier-action-btn"
                                       title="Edit supplier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('supplier.destroy', $supplier) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="supplier-action-btn supplier-delete-btn"
                                                title="Delete supplier">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="supplier-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No suppliers found</h4>
                                    <p>Add a supplier or change your search filters.</p>

                                    <button type="button"
                                            class="supplier-add-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#supplierModal">
                                        <i class="bi bi-plus-lg"></i>
                                        Add Supplier
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($suppliers->hasPages())
            <div class="supplier-pagination">
                {{ $suppliers->links() }}
            </div>
        @endif

    </section>

</div>


{{-- Add Supplier Modal --}}
<div class="modal fade supplier-modal"
     id="supplierModal"
     tabindex="-1"
     aria-labelledby="supplierModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header supplier-modal-header">
                <div>
                    <h5 class="modal-title" id="supplierModalTitle">
                        <i class="bi bi-truck"></i>
                        Add New Supplier
                    </h5>
                    <p>Enter the supplier's business and contact information.</p>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route('supplier.store') }}"
                  id="supplierCreateForm">

                @csrf

                <div class="modal-body supplier-modal-body">

                    @if ($errors->any())
                        <div class="supplier-validation-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>Please check the following:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @include('suppliers._form', ['supplier' => null])

                </div>

            </form>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Reopen modal if Laravel validation returns errors.
    @if ($errors->any())
        const supplierModalElement = document.getElementById('supplierModal');

        if (supplierModalElement && window.bootstrap) {
            const supplierModal = bootstrap.Modal.getOrCreateInstance(supplierModalElement);
            supplierModal.show();
        }
    @endif

});
</script>
@endpush
