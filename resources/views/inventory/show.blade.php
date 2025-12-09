@extends('layouts.app')

@section('title', 'Inventory Item Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Inventory Item Details</h1>
            <p class="text-muted mb-0">View inventory item information</p>
        </div>
        <a href="{{ route('dashboard.inventory.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="inventoryDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading inventory details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadInventoryDetails('{{ $id }}');
});

function loadInventoryDetails(id) {
    apiCall({
        url: `/api/inventory/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderInventoryDetails(response.data);
            }
        }
    });
}

function renderInventoryDetails(item) {
    const isLowStock = item.stock <= item.low_stock_alert;
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${item.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Unit</label>
                <p class="mb-0">${item.unit || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Current Stock</label>
                <p class="mb-0 fw-bold ${isLowStock ? 'text-danger' : 'text-success'}">${item.stock || 0}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Low Stock Alert</label>
                <p class="mb-0">${item.low_stock_alert || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${isLowStock ? 'warning' : 'success'}">${isLowStock ? 'Low Stock' : 'In Stock'}</span></p>
            </div>
        </div>
    `;
    $('#inventoryDetails .card-body').html(html);
}
</script>
@endpush
@endsection

