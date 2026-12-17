
@extends('layouts.app')

@section('title', 'Edit Supplier · BuildPro ERP')
@section('page-title', 'Edit Supplier')
@section('page-subtitle', 'Update supplier information and business details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/suppliers.css') }}">
@endpush

@section('content')

<div class="suppliers-page">

    <div class="supplier-edit-toolbar">
        <a href="{{ route('supplier.show', $supplier) }}" class="supplier-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Supplier Details
        </a>
    </div>

    <section class="supplier-edit-panel">

        <div class="supplier-edit-heading">

            <div class="supplier-edit-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h3>Edit Supplier</h3>
                <p>Update the information for {{ $supplier->name }}.</p>
            </div>

        </div>

        <form method="POST" action="{{ route('supplier.update', $supplier) }}">

            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="supplier-validation-alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <div>
                        <strong>Please correct the following errors:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @include('suppliers._form', [
                'supplier' => $supplier,
                'isEdit' => true
            ])

        </form>

    </section>

</div>

@endsection
