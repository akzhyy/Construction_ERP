@extends('layouts.app')

@section('title', 'Stock Transfer · BuildPro ERP')
@section('page-title', 'Stock Transfer')
@section('page-subtitle', 'Move materials from one warehouse to another')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/stock-transfer.css') }}">
@endsection

@section('content')
<div class="stock-in-page">

    <div class="stock-in-card">

        <div class="stock-in-card-header">
            <div>
                <h4>New Stock Transfer</h4>
                <p>Transfer materials between warehouses</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('stock-transfers.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- Item --}}
                <div class="col-md-6 mb-3">
                    <label for="item_id">Select Item *</label>
                    <select name="item_id" id="item_id" class="form-control" required>
                        <option value="">Choose Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->item_code }} - {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Transfer Date --}}
                <div class="col-md-6 mb-3">
                    <label for="transfer_date">Transfer Date *</label>
                    <input type="date"
                           name="transfer_date"
                           id="transfer_date"
                           class="form-control"
                           value="{{ old('transfer_date', date('Y-m-d')) }}"
                           required>
                    @error('transfer_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- From Warehouse --}}
                <div class="col-md-6 mb-3">
                    <label for="from_warehouse_id">From Warehouse *</label>
                    <select name="from_warehouse_id"
                            id="from_warehouse_id"
                            class="form-control"
                            required>
                        <option value="">Select Source Warehouse</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('from_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->warehouse_code }} - {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('from_warehouse_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- To Warehouse --}}
                <div class="col-md-6 mb-3">
                    <label for="to_warehouse_id">To Warehouse *</label>
                    <select name="to_warehouse_id"
                            id="to_warehouse_id"
                            class="form-control"
                            required>
                        <option value="">Select Destination Warehouse</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->warehouse_code }} - {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('to_warehouse_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Quantity --}}
                <div class="col-md-6 mb-3">
                    <label for="quantity">Transfer Quantity *</label>
                    <input type="number"
                           name="quantity"
                           id="quantity"
                           class="form-control"
                           step="0.01"
                           min="0.01"
                           value="{{ old('quantity') }}"
                           placeholder="Enter quantity"
                           required>
                    @error('quantity')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Notes --}}
                <div class="col-md-12 mb-3">
                    <label for="notes">Notes</label>
                    <textarea name="notes"
                              id="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Enter transfer details">{{ old('notes') }}</textarea>
                    @error('notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-arrow-left-right"></i>
                    Transfer Stock
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

