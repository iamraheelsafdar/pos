@extends('layouts.app')

@section('title', 'Shop Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shop Details</h1>
            <p class="text-muted mb-0">View shop information</p>
        </div>
        <a href="{{ route('dashboard.shops.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="shopDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading shop details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadShopDetails('{{ $id }}');
});

function loadShopDetails(id) {
    apiCall({
        url: `/api/shops/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderShopDetails(response.data);
            }
        }
    });
}

function renderShopDetails(shop) {
    const statusClass = shop.status === 'active' ? 'success' : 'secondary';
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${shop.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${statusClass}">${(shop.status || 'inactive').charAt(0).toUpperCase() + (shop.status || 'inactive').slice(1)}</span></p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Address</label>
                <p class="mb-0">${shop.address || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Phone</label>
                <p class="mb-0">${shop.phone || 'N/A'}</p>
            </div>
        </div>
    `;
    $('#shopDetails .card-body').html(html);
}
</script>
@endpush
@endsection

