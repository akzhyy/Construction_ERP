@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/item-categories.css') }}">

<div class="category-edit-page">

    <div class="edit-page-header">
        <div>
            <h2>Edit Item Category</h2>
            <p>Update your item category information</p>
        </div>

        <a href="{{ route('item-categories.index') }}" class="edit-back-btn">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="edit-card">

        <div class="edit-card-header">
            <div class="edit-icon">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h3>Edit Category Details</h3>
                <p>Modify the information below</p>
            </div>
        </div>

        <form action="{{ route('item-categories.update', $itemCategory->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="edit-card-body">

                <div class="edit-form-group">
                    <label>Category Name <span>*</span></label>
                    <input type="text" name="name"
                        value="{{ old('name', $itemCategory->name) }}"
                        placeholder="Enter category name" required>
                    @error('name')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="edit-form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"
                        placeholder="Enter category description">{{ old('description', $itemCategory->description) }}</textarea>
                    @error('description')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="edit-form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="1" {{ old('status', $itemCategory->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $itemCategory->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            <div class="edit-card-footer">
                <a href="{{ route('item-categories.index') }}" class="edit-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="edit-update-btn">
                    <i class="bi bi-check-circle"></i> Update Category
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
