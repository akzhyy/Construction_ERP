
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Customer Billing</h1>
            <p class="page-subtitle">
                Manage customer invoices, project bills and payments.
            </p>
        </div>

        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Create Invoice
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">

        <div class="summary-card">
            <div class="summary-icon blue">
                <i class="bi bi-receipt"></i>
            </div>
            <h6>Total Billed</h6>
            <h3>₹0.00</h3>
        </div>

        <div class="summary-card">
            <div class="summary-icon green">
                <i class="bi bi-cash-stack"></i>
            </div>
            <h6>Total Received</h6>
            <h3>₹0.00</h3>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <h6>Outstanding</h6>
            <h3>₹0.00</h3>
        </div>

        <div class="summary-card">
            <div class="summary-icon purple">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <h6>Total Invoices</h6>
            <h3>0</h3>
        </div>

    </div>

    <!-- Invoice List -->
    <div class="customer-list-section">

        <div class="customer-list-top">
            <h5>Customer Invoices</h5>
        </div>

        <!-- Search and Filters -->
        <form method="GET" class="customer-list-toolbar">

            <div class="search-box">
                <input
                    type="text"
                    name="search"
                    class="form-control customer-search"
                    placeholder="Search invoice or customer...">

                <button type="submit" class="search-button">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <div class="filter-box">
                <select name="status" class="form-select customer-filter">
                    <option value="">All Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                    <option value="Overdue">Overdue</option>
                </select>
            </div>

        </form>

        <!-- Invoice Table -->
        <div class="table-responsive">

            <table class="table table-bordered table-striped">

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
                        <td colspan="10" class="text-center">
                            No invoices found. Create your first invoice.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
