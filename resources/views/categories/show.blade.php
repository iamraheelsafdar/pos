@extends('layouts.app')

@section('title', 'Category Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Category Details</h1>
            <p class="text-muted mb-0">View category information</p>
        </div>
        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="categoryDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading category details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadCategoryDetails('{{ $id }}');
});

function loadCategoryDetails(id) {
    apiCall({
        url: `/api/categories/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderCategoryDetails(response.data);
            }
        }
    });
}

function renderCategoryDetails(category) {
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${category.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Items Count</label>
                <p class="mb-0 fw-bold">${category.items_count || 0} items</p>
            </div>
        </div>
    `;
    $('#categoryDetails .card-body').html(html);
}
</script>
@endpush
@endsection

