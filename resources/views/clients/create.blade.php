
@extends('layouts.app')

@section('title', 'Add New Client')

@section('content')

<div class="container-fluid px-0 client-form-page">

    {{-- Page Heading --}}
    <div class="client-page-heading">
        <div>
            <h1>Add New Client</h1>
            <p>Register a new customer in your BuildPro system.</p>
        </div>

        <a href="{{ route('client.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Back to Clients
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Client Form --}}
    <div class="panel client-form-panel">

        <div class="panel-head">
            <div>
                <h3><i class="bi bi-person-plus me-2"></i>Client Information</h3>
                <p>Enter the customer's contact and business details.</p>
            </div>
        </div>

        <form action="{{ route('client.store') }}" method="POST">
            @csrf

            <div class="row g-4">

                {{-- Client Name --}}
                <div class="col-md-6">
                    <label for="name" class="form-label">Client Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter client name"
                        required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Company Name --}}
                <div class="col-md-6">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input
                        type="text"
                        name="company_name"
                        id="company_name"
                        class="form-control"
                        value="{{ old('company_name') }}"
                        placeholder="Enter company name (optional)">
                    @error('company_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="example@company.com"
                        required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number <span class="required">*</span></label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                        required>
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <textarea
                        name="address"
                        id="address"
                        class="form-control"
                        rows="4"
                        placeholder="Enter complete address">{{ old('address') }}</textarea>
                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="required">*</span></label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('client.index') }}" class="btn btn-ghost">
                    Cancel
                </a>

                <button type="submit" class="btn btn-teal">
                    <i class="bi bi-check-lg"></i> Save Client
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    .client-form-page {
        max-width: 1100px;
    }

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

    .client-form-panel {
        max-width: 950px;
    }

    .client-form-panel .form-label {
        color: var(--text-secondary);
        font-size: 0.83rem;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .client-form-panel .form-control,
    .client-form-panel .form-select {
        background-color: var(--bg-elevated);
        border: 1px solid var(--border-strong);
        color: var(--text-primary);
        border-radius: 8px;
        padding: 11px 13px;
    }

    .client-form-panel .form-control::placeholder {
        color: var(--text-muted);
    }

    .client-form-panel .form-control:focus,
    .client-form-panel .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-soft);
    }

    .required {
        color: var(--rose);
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid var(--border-subtle);
    }

    .btn-teal {
        background: var(--accent);
        border: 1px solid var(--accent);
        color: #071411;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 16px;
    }

    .btn-teal:hover {
        background: var(--accent-light);
        border-color: var(--accent-light);
        color: #071411;
    }

    @media (max-width: 768px) {
        .client-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
