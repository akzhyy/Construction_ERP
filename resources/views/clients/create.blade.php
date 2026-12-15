@extends('layouts.app')
@section('content')

<div class="container-fluid">

    <div class="form-heading">
        <div>
            <h2>Add New Client</h2>
            <p>Enter the client details below.</p>
        </div>

        <a href="{{ route('client.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Clients
        </a>
    </div>

    <form action="{{ route('client.store') }}" method="POST">

        @csrf

        <!-- Client Name -->
        <div class="mb-3">
            <label class="form-label">Client Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <!-- Company Name -->
        <div class="mb-3">
            <label class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- Phone -->
        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control"></textarea>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status" class="form-select">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn-primary-custom">
            Save Client
        </button>


    </form>




</div>


@endsection