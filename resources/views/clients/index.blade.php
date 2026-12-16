@extends('layouts.app')
@section('content')

<div class="container-fluid">

    <div class="page-header">
        <div>

            <h1 class="page-title">Client Management</h1>
            <p class="page-subtitle">Welcome to the Client Management page.</p>
        </div>

    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">

        <div class="summary-card">
            <div class="summary-icon blue">
                <i class="bi bi-people-fill"></i>
            </div>

            <h6>Total Customers</h6>
            <h3>{{ $totalCustomers }}</h3>

        </div>

        <div class="summary-card">
            <div class="summary-icon green">
                <i class="bi bi-person-check-fill"></i>
            </div>

            <h6>Active Customers</h6>
            <h3>{{ $activeCustomers }}</h3>

        </div>

        <div class="summary-card">
            <div class="summary-icon purple">
                <i class="bi bi-person-dash-fill"></i>
            </div>

            <h6>Inactive Customers</h6>
            <h3>{{ $inactiveCustomers }}</h3>

        </div>

        <div class="summary-card">
            <div class="summary-icon orange">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <h6>New Customers</h6>
            <h3>{{ $newCustomers }}</h3>

        </div>

    </div>

    <div class="customer-list-section">

        <div class="customer-list-top">

            <a href="{{ route('client.create') }}" class="add-client-link">
                <span class="add-client-icon">
                    <i class="bi bi-plus-lg"></i>
                </span>
                <span>Add New Client</span>
            </a>
        </div>

        <form method="GET" action="{{ route('client.index') }}" class="customer-list-toolbar">

            <!-- Search field -->
            <div class="search-box">
                <input
                    type="text"
                    name="search"
                    class="form-control customer-search"
                    placeholder="Search customers...."
                    value="{{ request('search') }}">

                <button type="submit" class="search-button">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <!-- Customer Type filter -->
            <div class="filter-box">
                <i class="bi bi-funnel"></i>

                <select name="customer_type" class="form-select customer-filter">
                    <option value="">All Customer Types</option>
                    <option value="Company" {{ request('customer_type') == 'Company' ? 'selected' : '' }}>Company</option>
                    <option value="Individual" {{ request('customer_type') == 'Individual' ? 'selected' : '' }}>Individual</option>
                </select>
            </div>

            <!-- Status filter -->
            <div class="filter-box">
                <i class="bi bi-funnel"></i>

                <select name="status" class="form-select customer-filter">
                    <option value="">All Status</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : ''}}>Active</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : ''}}>Inactive</option>
                </select>
            </div>

            <!-- Filter actions -->
            <div class="filter-actions">
                <button type="submit" class="btn-apply-filter">
                    Apply Filters
                </button>

                <a href="{{ route('client.index') }}" class="btn-reset-filter">
                    Reset
                </a>
            </div>
        </form>

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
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
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->company_name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->status }}</td>

                    <td>
                        <a href="{{ route('client.edit', $client->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <button type="button" class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteClient{{ $client->id }}">
                            <i class="bi bi-trash"></i> Delete
                        </button>

                        <!-- Delete Confirmation Modal -->
                        <div class="modal fade" id="deleteClient{{ $client->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirm Deletion</h5>
                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        Are you sure you want to delete
                                        <strong>{{ $client->name }}</strong>?
                                        This action cannot be undone.
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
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
                    <td colspan="7" class="text-center">
                        No Clients Found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">

            <div class="text-muted small">
                Showing {{ $clients->firstItem() ?? 0 }}
                to {{ $clients->lastItem() ?? 0 }}
                of {{ $clients->total() }} customers
            </div>

            <div>
                {{ $clients->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>




    @endsection