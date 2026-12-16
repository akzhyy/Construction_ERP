
@extends('layouts.app')

@section('title', 'Client Management')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Heading --}}
    <div class="client-page-heading">
        <div>
            <h1>Client Management</h1>
            <p>Manage your customers and their business information.</p>
        </div>

        <a href="{{ route('client.create') }}" class="btn btn-teal">
            <i class="bi bi-plus-lg"></i> Add New Client
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon bg-indigo">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Customers</span>
                <h3 class="stat-value">{{ $totalCustomers }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-emerald">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Active Customers</span>
                <h3 class="stat-value">{{ $activeCustomers }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber">
                <i class="bi bi-person-dash-fill"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Inactive Customers</span>
                <h3 class="stat-value">{{ $inactiveCustomers }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-rose">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">New Customers</span>
                <h3 class="stat-value">{{ $newCustomers }}</h3>
            </div>
        </div>

    </div>

    {{-- Customer List --}}
    <div class="panel">

        <div class="panel-head">
            <div>
                <h3>Customer Directory</h3>
                <p>View, search and manage registered customers.</p>
            </div>

            <span class="pill pill-success">
                {{ $totalCustomers }} Customers
            </span>
        </div>

        {{-- Search and Filters --}}
        <form method="GET" action="{{ route('client.index') }}"
              class="client-filter-form">

            <div class="row g-3">

                <div class="col-lg-5">
                    <label class="form-label">Search Customers</label>
                    <div class="input-group">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search name, company, email or phone..."
                            value="{{ request('search') }}">

                        <button type="submit" class="btn btn-teal">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Customer Type</label>
                    <select name="customer_type" class="form-select">
                        <option value="">All Customer Types</option>
                        <option value="Company" {{ request('customer_type') == 'Company' ? 'selected' : '' }}>Company</option>
                        <option value="Individual" {{ request('customer_type') == 'Individual' ? 'selected' : '' }}>Individual</option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-teal flex-grow-1">
                        Apply
                    </button>

                    <a href="{{ route('client.index') }}" class="btn btn-ghost">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Customer Table --}}
        <div class="table-responsive mt-4">

            <table class="table table-dark table-hover align-middle client-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($clients as $client)

                    <tr>
                        <td>{{ $client->id }}</td>
                        <td class="fw-semibold">{{ $client->name }}</td>
                        <td>{{ $client->company_name ?: '—' }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>

                        <td>
                            @if($client->status == 'Active')
                                <span class="pill pill-success">Active</span>
                            @else
                                <span class="pill pill-danger">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('client.edit', $client->id) }}"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteClient{{ $client->id }}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>

                            </div>

                            {{-- Delete Confirmation Modal --}}
                            <div class="modal fade"
                                 id="deleteClient{{ $client->id }}"
                                 tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirm Deletion</h5>
                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            Are you sure you want to delete
                                            <strong>{{ $client->name }}</strong>?
                                            This action cannot be undone.
                                        </div>

                                        <div class="modal-footer">

                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Cancel
                                            </button>

                                            <form action="{{ route('client.destroy', $client->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
                                                    Yes, Delete
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            No customers found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <div class="text-secondary small">
                Showing {{ $clients->firstItem() ?? 0 }}
                to {{ $clients->lastItem() ?? 0 }}
                of {{ $clients->total() }} customers
            </div>

            <div>
                {{ $clients->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .client-page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .client-page-heading h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .client-page-heading p {
        color: var(--text-muted);
        margin: 0;
    }

    .btn-teal {
        background: var(--accent);
        border: 1px solid var(--accent);
        color: #071411;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 15px;
    }

    .btn-teal:hover {
        background: var(--accent-light);
        border-color: var(--accent-light);
        color: #071411;
    }

    .client-filter-form .form-label {
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .client-filter-form .form-control,
    .client-filter-form .form-select {
        background-color: var(--bg-elevated);
        border-color: var(--border-strong);
        color: var(--text-primary);
    }

    .client-filter-form .form-control::placeholder {
        color: var(--text-muted);
    }

    .client-filter-form .form-control:focus,
    .client-filter-form .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-soft);
    }

    .client-table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--text-secondary);
        --bs-table-border-color: var(--border-subtle);
        --bs-table-hover-bg: var(--bg-hover);
        --bs-table-hover-color: var(--text-primary);
        margin-bottom: 0;
    }

    .client-table thead th {
        background: var(--bg-elevated);
        color: var(--text-primary);
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
        padding: 13px 12px;
        border-bottom: 1px solid var(--border-strong);
    }

    .client-table tbody td {
        padding: 13px 12px;
        font-size: 0.82rem;
    }

    .modal-content {
        background: var(--bg-surface);
        color: var(--text-primary);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius);
    }

    .modal-header,
    .modal-footer {
        border-color: var(--border-subtle);
    }

    .modal-header .btn-close {
        filter: invert(1);
    }

    @media (max-width: 768px) {
        .client-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
