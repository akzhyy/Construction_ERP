@extends('layouts.app')

@section('title', 'Clients · BuildPro ERP')
@section('page-title', 'Clients')
@section('page-subtitle', 'Manage your customers and their business information')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/clients.css') }}">
@endpush

@section('content')

<div class="clients-page">

    {{-- Success message --}}
    @if (session('success'))
        <div class="client-alert client-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary cards --}}
    <section class="client-stats">

        <div class="client-stat-card">
            <div class="client-stat-icon client-icon-teal">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <span>Total Clients</span>
                <h2>{{ $totalCustomers }}</h2>
            </div>
        </div>

        <div class="client-stat-card">
            <div class="client-stat-icon client-icon-green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <span>Active Clients</span>
                <h2>{{ $activeCustomers }}</h2>
            </div>
        </div>

        <div class="client-stat-card">
            <div class="client-stat-icon client-icon-red">
                <i class="bi bi-person-dash-fill"></i>
            </div>
            <div>
                <span>Inactive Clients</span>
                <h2>{{ $inactiveCustomers }}</h2>
            </div>
        </div>

        <div class="client-stat-card">
            <div class="client-stat-icon client-icon-amber">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div>
                <span>New Clients</span>
                <h2>{{ $newCustomers }}</h2>
            </div>
        </div>

    </section>

    {{-- Client table panel --}}
    <section class="client-panel">

        <div class="client-panel-header">
            <div>
                <h3>All Clients</h3>
                <p>{{ $clients->total() }} clients registered</p>
            </div>

            <button type="button"
                    class="client-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#clientModal">
                <i class="bi bi-plus-lg"></i>
                Add Client
            </button>
        </div>

        {{-- Search and filters --}}
        <form method="GET"
              action="{{ route('client.index') }}"
              class="client-toolbar">

            <div class="client-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, company, email, phone...">
            </div>

            <select name="customer_type" class="client-filter">
                <option value="">All Types</option>
                <option value="Company" @selected(request('customer_type') === 'Company')>
                    Company
                </option>
                <option value="Individual" @selected(request('customer_type') === 'Individual')>
                    Individual
                </option>
            </select>

            <select name="status" class="client-filter">
                <option value="">All Status</option>
                <option value="Active" @selected(request('status') === 'Active')>
                    Active
                </option>
                <option value="Inactive" @selected(request('status') === 'Inactive')>
                    Inactive
                </option>
            </select>

            <button type="submit" class="client-filter-btn">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if (request()->hasAny(['search', 'customer_type', 'status']))
                <a href="{{ route('client.index') }}" class="client-reset-btn">
                    Reset
                </a>
            @endif

        </form>

        {{-- Table --}}
        <div class="client-table-wrap">
            <table class="client-table">

                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Contact Details</th>
                        <th>Client Type</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($clients as $client)
                        <tr>

                            <td>
                                <div class="client-name-cell">
                                    <div class="client-avatar">
                                        {{ strtoupper(substr($client->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $client->name }}</strong>

                                        @if ($client->company_name)
                                            <small>{{ $client->company_name }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="client-contact-cell">
                                    @if ($client->contact_person)
                                        <span>
                                            <i class="bi bi-person"></i>
                                            {{ $client->contact_person }}
                                        </span>
                                    @endif

                                    @if ($client->email)
                                        <span>
                                            <i class="bi bi-envelope"></i>
                                            {{ $client->email }}
                                        </span>
                                    @endif

                                    @if ($client->phone)
                                        <span>
                                            <i class="bi bi-telephone"></i>
                                            {{ $client->phone }}
                                        </span>
                                    @endif

                                    @if (!$client->contact_person && !$client->email && !$client->phone)
                                        <span class="client-muted">No contact details</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="client-type-badge">
                                    {{ $client->customer_type ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="client-company-cell">
                                    {{ $client->company_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                @if ($client->status === 'Active')
                                    <span class="client-status status-active">
                                        <span></span> Active
                                    </span>
                                @else
                                    <span class="client-status status-inactive">
                                        <span></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="client-actions">

                                    <a href="{{ route('client.edit', $client->id) }}"
                                       class="client-action-btn"
                                       title="Edit client">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button type="button"
                                            class="client-action-btn client-delete-btn"
                                            title="Delete client"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteClient{{ $client->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>

                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade client-delete-modal"
                                     id="deleteClient{{ $client->id }}"
                                     tabindex="-1"
                                     aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">

                                            <div class="modal-header client-modal-header">
                                                <div>
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-exclamation-triangle"></i>
                                                        Confirm Deletion
                                                    </h5>
                                                    <p>This action cannot be undone.</p>
                                                </div>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>

                                            <div class="modal-body client-modal-body">
                                                Are you sure you want to delete
                                                <strong>{{ $client->name }}</strong>?
                                            </div>

                                            <div class="modal-footer client-modal-footer">
                                                <button type="button"
                                                        class="client-cancel-btn"
                                                        data-bs-dismiss="modal">
                                                    Cancel
                                                </button>

                                                <form action="{{ route('client.destroy', $client->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="client-confirm-delete-btn">
                                                        <i class="bi bi-trash"></i>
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
                            <td colspan="6">
                                <div class="client-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No clients found</h4>
                                    <p>Add a client or change your search filters.</p>

                                    <button type="button"
                                            class="client-add-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#clientModal">
                                        <i class="bi bi-plus-lg"></i>
                                        Add Client
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($clients->hasPages())
            <div class="client-pagination">
                {{ $clients->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>


{{-- Add Client Modal --}}
<div class="modal fade client-modal"
     id="clientModal"
     tabindex="-1"
     aria-labelledby="clientModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header client-modal-header">
                <div>
                    <h5 class="modal-title" id="clientModalTitle">
                        <i class="bi bi-person-plus"></i>
                        Add New Client
                    </h5>
                    <p>Enter the client's business and contact information.</p>
                </div>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form method="POST"
                  action="{{ route('client.store') }}"
                  id="clientCreateForm">

                @csrf

                <div class="modal-body client-modal-body">

                    @if ($errors->any())
                        <div class="client-validation-alert">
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

                    @include('clients._form', ['client' => null])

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
        const clientModalElement = document.getElementById('clientModal');

        if (clientModalElement && window.bootstrap) {
            const clientModal = bootstrap.Modal.getOrCreateInstance(clientModalElement);
            clientModal.show();
        }
    @endif

});
</script>
@endpush