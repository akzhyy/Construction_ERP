@extends('layouts.app')

@section('title', 'Item Categories')

@section('page-title', 'Item Categories')
@section('page-subtitle', 'Organize your inventory items by category')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/item-categories.css') }}?v={{ time() }}">
@endpush

@section('content')

<div class="category-dashboard">

    {{-- Dashboard Statistics --}}
    <div class="category-stats">

        <div class="category-stat-card">
            <div>
                <p>Total Categories</p>
                <h2>{{ $stats['total'] ?? 0 }}</h2>
            </div>
            <div class="stat-icon folder-icon">
                <i class="bi bi-folder"></i>
            </div>
        </div>

        <div class="category-stat-card">
            <div>
                <p>Total Items</p>
                <h2>{{ $stats['items'] ?? 0 }}</h2>
            </div>
            <div class="stat-icon items-icon">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>

        <div class="category-stat-card">
            <div>
                <p>Active Categories</p>
                <h2>{{ $stats['active'] ?? 0 }}</h2>
            </div>
            <div class="stat-icon active-icon">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

        <div class="category-stat-card">
            <div>
                <p>Inactive Categories</p>
                <h2>{{ $stats['inactive'] ?? 0 }}</h2>
            </div>
            <div class="stat-icon inactive-icon">
                <i class="bi bi-pause-circle"></i>
            </div>
        </div>

    </div>


    {{-- Category Section --}}
    <div class="category-section">

        <div class="category-section-header">
            <div>
                <h3>All Categories</h3>
                <p>Browse your inventory categories</p>
            </div>

            <button type="button"
                    class="category-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-lg"></i>
                Add Category
            </button>
        </div>


        {{-- Search --}}
        <form action="{{ route('item-categories.index') }}"
              method="GET"
              class="category-search-form">

            <div class="category-search-box">
                <i class="bi bi-search"></i>

                <input type="text"
                       name="search"
                       placeholder="Search categories..."
                       value="{{ request('search') }}">
            </div>

            <button type="submit" class="category-search-btn">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('item-categories.index') }}"
                   class="category-reset-btn">
                    Reset
                </a>
            @endif
        </form>


        {{-- Folder Cards --}}
        <div class="category-folder-grid">

            @forelse($categories as $category)

                <div class="category-folder-card">

                    <div class="folder-card-top">

                        <div class="folder-icon-box">
                            <i class="bi bi-folder-fill"></i>
                        </div>

                        <div class="folder-actions dropdown">
                            <button type="button"
                                    class="folder-menu-btn"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-three-dots"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('item-categories.show', $category) }}">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('item-categories.edit', $category) }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </li>

                                <li>
              <form action="{{ route('item-categories.destroy', $category->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this category?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="delete-btn">
        Delete
    </button>
</form>
                                </li>

                            </ul>
                        </div>

                    </div>


                    <a href="{{ route('item-categories.show', $category) }}"
                       class="folder-card-link">

                        <h4>{{ $category->name }}</h4>

                        <p>
                            {{ $category->items_count ?? 0 }}
                            {{ ($category->items_count ?? 0) == 1 ? 'Item' : 'Items' }}
                        </p>

                    </a>


                    <div class="folder-card-bottom">

                        <span class="category-status {{ $category->status ? 'status-active' : 'status-inactive' }}">
                            <span></span>
                            {{ $category->status ? 'Active' : 'Inactive' }}
                        </span>

                        <span class="folder-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>

                    </div>

                </div>

            @empty

                <div class="category-empty-state">
                    <i class="bi bi-folder-x"></i>
                    <h4>No Categories Found</h4>
                    <p>Create your first item category to get started.</p>
                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if(method_exists($categories, 'links'))
            <div class="category-pagination">

                
            
                {{ $categories->withQueryString()->links('pagination::bootstrap-5') }}

            </div>
        @endif

    </div>

</div>


{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1"
     aria-labelledby="addCategoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content category-modal-content">

            <form action="{{ route('item-categories.store') }}" method="POST">

                @csrf

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="addCategoryModalLabel">
                            Add New Category
                        </h5>
                        <p>Create a new inventory category</p>
                    </div>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>
                </div>


                <div class="modal-body">

                    <div class="mb-3">
                        <label for="categoryName">Category Name</label>

                        <input type="text"
                               name="name"
                               id="categoryName"
                               class="form-control"
                               placeholder="Example: Building Materials"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="categoryDescription">Description</label>

                        <textarea name="description"
                                  id="categoryDescription"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter category description">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="categoryStatus">Status</label>

                        <select name="status"
                                id="categoryStatus"
                                class="form-select">

                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>

                        </select>
                    </div>

                </div>


                <div class="modal-footer">
                    <button type="button"
                            class="category-cancel-btn"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="category-save-btn">
                        <i class="bi bi-plus-lg"></i>
                        Save Category
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection


@push('scripts')
    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('addCategoryModal');

                if (modalElement && window.bootstrap) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                }
            });
        </script>
    @endif
@endpush
