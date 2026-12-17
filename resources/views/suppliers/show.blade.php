
@extends('layouts.app')

@section('title', 'Supplier Profile · BuildPro ERP')
@section('page-title', 'Supplier Profile')
@section('page-subtitle', 'Complete supplier record and business information')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/supplier-show.css') }}?v=2">
@endpush

@section('content')

<div class="supplier-report-page">

    {{-- Page Actions --}}
    <div class="supplier-report-toolbar">
        <a href="{{ route('supplier.index') }}" class="report-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Suppliers
        </a>

        <a href="{{ route('supplier.edit', $supplier) }}" class="report-edit-button">
            <i class="bi bi-pencil-square"></i>
            Edit Supplier
        </a>
    </div>

    {{-- Main Report --}}
    <div class="supplier-report">

        {{-- Report Header --}}
        <div class="report-top">
            <div class="report-brand">
                <div class="report-brand-icon">
                    <i class="bi bi-buildings"></i>
                </div>

                <div>
                    <strong>BUILTPRO</strong>
                    <span>CONSTRUCTION ERP</span>
                </div>
            </div>

            <div class="report-heading">
                <span>MASTER MANAGEMENT / SUPPLIERS</span>
                <h1>Supplier Profile</h1>
                <p>Supplier registration and business information</p>
            </div>

            <div class="report-reference">
                <span>SUPPLIER REFERENCE</span>
                <strong>SUP-{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</strong>
                <small>Created {{ $supplier->created_at?->format('d M Y') }}</small>
            </div>
        </div>

        {{-- Supplier Identity --}}
        <div class="report-identity">
            <div class="report-avatar">
                {{ strtoupper(substr($supplier->name, 0, 1)) }}
            </div>

            <div class="report-identity-info">
                <h2>{{ $supplier->name }}</h2>
                <p>{{ $supplier->company_name ?: 'Independent Supplier' }}</p>

                <div class="report-tags">
                    <span class="report-type">
                        <i class="bi bi-box-seam"></i>
                        {{ $supplier->supplier_type }}
                    </span>

                    <span class="report-status {{ $supplier->is_active ? 'is-active' : 'is-inactive' }}">
                        <span class="status-dot"></span>
                        {{ $supplier->is_active ? 'Active Supplier' : 'Inactive Supplier' }}
                    </span>
                </div>
            </div>

            <div class="report-identity-date">
                <span>LAST UPDATED</span>
                <strong>{{ $supplier->updated_at?->format('d M Y') }}</strong>
            </div>
        </div>

        {{-- Information Sections --}}
        <div class="report-content">

            {{-- Section 1 --}}
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">01</div>
                    <div>
                        <h3>General Information</h3>
                        <p>Basic supplier and business identification</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Supplier Name</span>
                        <strong>{{ $supplier->name ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Company Name</span>
                        <strong>{{ $supplier->company_name ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Supplier Category</span>
                        <strong>{{ $supplier->supplier_type ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Registration Date</span>
                        <strong>{{ $supplier->created_at?->format('d F Y') ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Section 2 --}}
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">02</div>
                    <div>
                        <h3>Contact Information</h3>
                        <p>Primary communication and contact details</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Contact Person</span>
                        <strong>{{ $supplier->contact_person ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Email Address</span>
                        <strong>{{ $supplier->email ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Primary Phone</span>
                        <strong>{{ $supplier->phone ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Alternate Phone</span>
                        <strong>{{ $supplier->alternate_phone ?: '—' }}</strong>
                    </div>

                    <div class="report-field report-field-full">
                        <span>Website</span>
                        <strong>{{ $supplier->website ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Section 3 --}}
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">03</div>
                    <div>
                        <h3>Business Address</h3>
                        <p>Registered business and location details</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field report-field-full">
                        <span>Street Address</span>
                        <strong>{{ $supplier->address ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>City</span>
                        <strong>{{ $supplier->city ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>State</span>
                        <strong>{{ $supplier->state ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>PIN Code</span>
                        <strong>{{ $supplier->pincode ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Country</span>
                        <strong>{{ $supplier->country ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Section 4 --}}
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">04</div>
                    <div>
                        <h3>Tax & Registration</h3>
                        <p>Business tax identification information</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>GST Registration Number</span>
                        <strong>{{ $supplier->gst_number ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>PAN Number</span>
                        <strong>{{ $supplier->pan_number ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Section 5 --}}
            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">05</div>
                    <div>
                        <h3>Bank Account Details</h3>
                        <p>Supplier payment and banking information</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Bank Name</span>
                        <strong>{{ $supplier->bank_name ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Account Number</span>
                        <strong>{{ $supplier->account_number ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>IFSC Code</span>
                        <strong>{{ $supplier->ifsc_code ?: '—' }}</strong>
                    </div>

                    <div class="report-field">
                        <span>Branch Name</span>
                        <strong>{{ $supplier->branch_name ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            {{-- Section 6 --}}
            <section class="report-section report-notes-section">
                <div class="report-section-heading">
                    <div class="report-section-number">06</div>
                    <div>
                        <h3>Additional Notes</h3>
                        <p>Other relevant supplier information</p>
                    </div>
                </div>

                <div class="report-notes">
                    {{ $supplier->notes ?: 'No additional notes have been recorded for this supplier.' }}
                </div>
            </section>

        </div>

        {{-- Footer --}}
        <div class="report-footer">
            <div>
                <strong>BUILTPRO ERP</strong>
                <span>Construction Management System</span>
            </div>

            <div class="report-footer-right">
                <span>RECORD ID</span>
                <strong>#{{ $supplier->id }}</strong>
            </div>
        </div>

    </div>
</div>

@endsection
