@extends('layouts.app')
@section('title', 'Edit Invoice · BuildPro ERP')
@section('page-title', 'Edit Invoice')
@section('page-subtitle', 'Update invoice information and items')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer-billing.css') }}">
@endpush

@section('content')
<div class="billing-page">
    <div style="margin-bottom:16px;">
        <a href="{{ route('customer-billing.show', $invoice) }}" class="billing-cancel-btn">
            <i class="bi bi-arrow-left"></i> Back to Invoice Details
        </a>
    </div>

    <section class="billing-panel">
        <div class="billing-panel-header">
            <div>
                <h3>Edit Invoice</h3>
                <p>{{ $invoice->invoice_number }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('customer-billing.update', $invoice) }}">
            @csrf @method('PUT')
            @if ($errors->any())
                <div class="billing-validation-alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Please correct the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                </div>
            @endif

@include('customer-billing._form', ['invoice' => $invoice, 'clients' => $clients, 'projects' => $projects, 'isEdit' => true])        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
// Same JS functions as index — copy invAddRow, invRemoveRow, invRecalc from index here
</script>
@endpush