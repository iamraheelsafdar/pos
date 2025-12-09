@extends('layouts.app')

@section('title', 'Discount Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Discount Details</h1>
            <p class="text-muted mb-0">View discount information</p>
        </div>
        <a href="{{ route('dashboard.discounts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="discountDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading discount details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadDiscountDetails('{{ $id }}');
});

function loadDiscountDetails(id) {
    apiCall({
        url: `/api/discounts/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderDiscountDetails(response.data);
            }
        }
    });
}

function renderDiscountDetails(discount) {
    const valueText = discount.type === 'percentage' ? discount.value + '%' : '$' + discount.value;
    const statusClass = discount.is_active ? 'success' : 'secondary';
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Code</label>
                <p class="mb-0 fw-bold">${discount.code || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0">${discount.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Type</label>
                <p class="mb-0"><span class="badge bg-info">${discount.type || 'N/A'}</span></p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Value</label>
                <p class="mb-0 fw-bold">${valueText}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${statusClass}">${discount.is_active ? 'Active' : 'Inactive'}</span></p>
            </div>
        </div>
    `;
    $('#discountDetails .card-body').html(html);
}
</script>
@endpush
@endsection

