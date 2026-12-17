
@extends('layouts.app')

@section('title', 'Supplier Details · BuildPro ERP')
@section('page-title', 'Supplier Details')
@section('page-subtitle', 'View supplier information and business details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endpush

@section('content')

<div class="suppliers-page">

    {{-- Back and Actions --}}
    <div class="supplier-detail-toolbar">

        <a href="{{ route('supplier.index') }}" class="supplier-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Suppliers
        </a>

        <a href="{{ route('supplier.edit', $supplier) }}" class="supplier-add-btn">
            <i class="bi bi-pencil"></i>
            Edit Supplier
        </a>

    </div>

    {{-- Supplier Profile --}}
    <section class="supplier-detail-profile">

        <div class="supplier-detail-avatar">
            {{ strtoupper(substr($supplier->name, 0, 1)) }}
        </div>

        <div class="supplier-detail-identity">
            <h2>{{ $supplier->name }}</h2>

            @if ($supplier->company_name)
                <p>{{ $supplier->company_name }}</p>
            @endif

            <div class="supplier-detail-tags">

                <span class="supplier-type-badge">
                    {{ $supplier->supplier_type }}
                </span>

                @if ($supplier->is_active)
                    <span class="supplier-status status-active">
                        <span></span> Active
                    </span>
                @else
                    <span class="supplier-status status-inactive">
                        <span></span> Inactive
                    </span>
                @endif

            </div>
        </div>

    </section>

    {{-- Basic Information --}}
    <div class="supplier-detail-grid">

        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-person-vcard"></i>
                <h3>Basic Information</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>Supplier Name</span>
                    <strong>{{ $supplier->name ?: '—' }}</strong>
                </div>

                <div>
                    <span>Company Name</span>
                    <strong>{{ $supplier->company_name ?: '—' }}</strong>
                </div>

                <div>
                    <span>Supplier Type</span>
                    <strong>{{ $supplier->supplier_type ?: '—' }}</strong>
                </div>

                <div>
                    <span>Contact Person</span>
                    <strong>{{ $supplier->contact_person ?: '—' }}</strong>
                </div>

            </div>

        </section>

        {{-- Contact Information --}}
        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-telephone"></i>
                <h3>Contact Information</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>Phone Number</span>
                    <strong>{{ $supplier->phone ?: '—' }}</strong>
                </div>

                <div>
                    <span>Alternate Phone</span>
                    <strong>{{ $supplier->alternate_phone ?: '—' }}</strong>
                </div>

                <div>
                    <span>Email Address</span>
                    <strong>{{ $supplier->email ?: '—' }}</strong>
                </div>

                <div>
                    <span>Website</span>
                    @if ($supplier->website)
                        <strong>
                            <a href="{{ $supplier->website }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                {{ $supplier->website }}
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </strong>
                    @else
                        <strong>—</strong>
                    @endif
                </div>

            </div>

        </section>

        {{-- Address --}}
        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-geo-alt"></i>
                <h3>Address Details</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>Address</span>
                    <strong>{{ $supplier->address ?: '—' }}</strong>
                </div>

                <div>
                    <span>City</span>
                    <strong>{{ $supplier->city ?: '—' }}</strong>
                </div>

                <div>
                    <span>State</span>
                    <strong>{{ $supplier->state ?: '—' }}</strong>
                </div>

                <div>
                    <span>PIN Code</span>
                    <strong>{{ $supplier->pincode ?: '—' }}</strong>
                </div>

                <div>
                    <span>Country</span>
                    <strong>{{ $supplier->country ?: '—' }}</strong>
                </div>

            </div>

        </section>

        {{-- Tax Details --}}
        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-receipt"></i>
                <h3>Tax & Registration</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>GSTIN</span>
                    <strong>{{ $supplier->gst_number ?: '—' }}</strong>
                </div>

                <div>
                    <span>PAN Number</span>
                    <strong>{{ $supplier->pan_number ?: '—' }}</strong>
                </div>

            </div>

        </section>

        {{-- Bank Details --}}
        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-bank"></i>
                <h3>Bank Details</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>Bank Name</span>
                    <strong>{{ $supplier->bank_name ?: '—' }}</strong>
                </div>

                <div>
                    <span>Account Number</span>
                    <strong>{{ $supplier->account_number ?: '—' }}</strong>
                </div>

                <div>
                    <span>IFSC Code</span>
                    <strong>{{ $supplier->ifsc_code ?: '—' }}</strong>
                </div>

                <div>
                    <span>Branch Name</span>
                    <strong>{{ $supplier->branch_name ?: '—' }}</strong>
                </div>

            </div>

        </section>

        {{-- Additional Information --}}
        <section class="supplier-detail-card">

            <div class="supplier-detail-card-heading">
                <i class="bi bi-card-text"></i>
                <h3>Additional Information</h3>
            </div>

            <div class="supplier-detail-list">

                <div>
                    <span>Notes</span>
                    <strong class="supplier-detail-notes">
                        {{ $supplier->notes ?: 'No additional notes available.' }}
                    </strong>
                </div>

                <div>
                    <span>Registered On</span>
                    <strong>{{ $supplier->created_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                </div>

                <div>
                    <span>Last Updated</span>
                    <strong>{{ $supplier->updated_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection
