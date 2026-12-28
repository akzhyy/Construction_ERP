@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2>Add Item Category</h2>
    <p class="text-muted">Create a new material category</p>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('item-categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Enter category name">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Enter description">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Category</button>

                <a href="{{ route('item-categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
