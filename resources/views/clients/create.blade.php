@extends('layouts.app')

@section('title', 'Add Client · BuildPro ERP')
@section('page-title', 'Add Client')
@section('page-subtitle', 'Register a new customer in your client directory')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/clients.css') }}">
@endpush

@section('content')

<div class="client-form-page">

    {{-- Page header --}}
    <div class="client-form-header">
        <div>
            <a href="{{ route('client.index') }}" class="client-back-link">
                <i class="bi bi-arrow-left"></i>
                Back to Clients
            </a>
            <h1>Add New Client</h1>
            <p>Fill in the details below to register a new client.</p>
        </div>
    </div>

    {{-- Validation errors --}}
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

    {{-- Form card --}}
    <div class="client-form-card">

        <form method="POST" action="{{ route('client.store') }}">

            @csrf

            @include('clients._form', ['client' => null])

        </form>

    </div>

</div>

@endsection