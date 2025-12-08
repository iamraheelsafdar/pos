@extends('layouts.app')

@section('title', 'Categories - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Categories</h1>
            <p class="text-muted mb-0">Manage product categories</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-circle me-2"></i>New Category
        </button>
    </div>

    <div class="row g-3" id="categoriesList">
        <div class="col-12 text-center text-muted py-4">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Loading...
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadCategories();
    
    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();
        createCategory();
    });
});

function loadCategories() {
    $.ajax({
        url: '/api/categories',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderCategories(response.data.data || []);
            }
        }
    });
}

function renderCategories(categories) {
    if (categories.length === 0) {
        $('#categoriesList').html('<div class="col-12 text-center text-muted py-4">No categories found</div>');
        return;
    }
    
    let html = '';
    categories.forEach(function(category) {
        html += `
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">${category.name}</h5>
                        <p class="text-muted small mb-0">${category.items_count || 0} items</p>
                    </div>
                </div>
            </div>
        `;
    });
    $('#categoriesList').html(html);
}

function createCategory() {
    const formData = {
        name: $('input[name="name"]').val(),
        shop_id: '{{ auth()->user()->shop_id }}'
    };
    
    $.ajax({
        url: '/api/categories',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        data: formData,
        success: function(response) {
            if (response.success) {
                $('#addCategoryModal').modal('hide');
                $('#categoryForm')[0].reset();
                loadCategories();
            }
        }
    });
}
</script>
@endpush
@endsection

