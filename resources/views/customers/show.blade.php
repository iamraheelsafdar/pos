@extends('layouts.app')

@section('title', 'Customer Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Customer Details</h1>
            <p class="text-muted mb-0">View customer information</p>
        </div>
        <a href="{{ route('dashboard.customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="customerDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading customer details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadCustomerDetails('{{ $id }}');
});

function loadCustomerDetails(id) {
    apiCall({
        url: `/api/customers/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderCustomerDetails(response.data);
            }
        }
    });
}

function renderCustomerDetails(customer) {
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${customer.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Email</label>
                <p class="mb-0">${customer.email || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Phone</label>
                <p class="mb-0">${customer.phone || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Total Orders</label>
                <p class="mb-0 fw-bold">${customer.total_orders || 0}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Total Spent</label>
                <p class="mb-0 fw-bold text-success">$${parseFloat(customer.total_spent || 0).toFixed(2)}</p>
            </div>
        </div>
    `;
    $('#customerDetails .card-body').html(html);
}
</script>
@endpush
@endsection

