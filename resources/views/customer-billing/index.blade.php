
@extends('layouts.app')

@section('title', 'Customer Billing')

@section('content')

<div class="container-fluid px-0 billing-page">

    {{-- Page Heading --}}
    <div class="billing-heading">
        <div>
            <h1>Customer Billing</h1>
            <p>Manage customer invoices, project bills and payments.</p>
        </div>

        <a href="#" class="btn btn-teal">
            <i class="bi bi-plus-lg"></i> Create Invoice
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon bg-indigo">
                <i class="bi bi-receipt"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Billed</span>
                <h3 class="stat-value">₹0.00</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-emerald">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Received</span>
                <h3 class="stat-value">₹0.00</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Outstanding</span>
                <h3 class="stat-value">₹0.00</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-rose">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Invoices</span>
                <h3 class="stat-value">0</h3>
            </div>
        </div>

    </div>

    {{-- Invoice List --}}
    <div class="panel">

        <div class="panel-head">
            <div>
                <h3>Customer Invoices</h3>
                <p>Track invoices, payments and outstanding balances.</p>
            </div>
        </div>

        {{-- Search and Filter --}}
        <form method="GET" class="billing-filter-form">

            <div class="row g-3">

                <div class="col-lg-9">
                    <label class="form-label">Search Invoices</label>
                    <div class="input-group">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search invoice or customer..."
                            value="{{ request('search') }}">

                        <button type="submit" class="btn btn-teal">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Invoice Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                </div>

            </div>

        </form>

        {{-- Invoice Table --}}
        <div class="table-responsive mt-4">

            <table class="table table-dark table-hover align-middle billing-table">

                <thead>
                    <tr>
                        <th>Invoice No.</th>
                        <th>Customer</th>
                        <th>Project</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Received</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            No invoices found. Create your first invoice.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .billing-page {
        width: 100%;
    }

    .billing-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .billing-heading h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .billing-heading p {
        color: var(--text-muted);
        margin: 0;
    }

    .billing-page .stat-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        margin-bottom: 24px;
    }

    .billing-page .stat-card {
        min-width: 0;
    }

    .billing-filter-form .form-label {
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .billing-filter-form .form-control,
    .billing-filter-form .form-select {
        background: var(--bg-elevated);
        border: 1px solid var(--border-strong);
        color: var(--text-primary);
    }

    .billing-filter-form .form-control::placeholder {
        color: var(--text-muted);
    }

    .billing-filter-form .form-control:focus,
    .billing-filter-form .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-soft);
    }

    .billing-table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--text-secondary);
        --bs-table-border-color: var(--border-subtle);
        --bs-table-hover-bg: var(--bg-hover);
        --bs-table-hover-color: var(--text-primary);
        min-width: 1000px;
        margin-bottom: 0;
    }

    .billing-table thead th {
        background: var(--bg-elevated);
        color: var(--text-primary);
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
        padding: 13px 12px;
    }

    .billing-table tbody td {
        padding: 14px 12px;
        font-size: 0.82rem;
    }

    .billing-page .btn-teal {
        background: var(--accent);
        border: 1px solid var(--accent);
        color: #071411;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 15px;
        white-space: nowrap;
    }

    .billing-page .btn-teal:hover {
        background: var(--accent-light);
        border-color: var(--accent-light);
        color: #071411;
    }

    @media (max-width: 1200px) {
        .billing-page .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .billing-page .stat-grid {
            grid-template-columns: 1fr;
        }

        .billing-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
