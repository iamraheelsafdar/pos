@extends('layouts.app')

@section('title', 'Supplier Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Supplier Details</h1>
            <p class="text-muted mb-0">View supplier information</p>
        </div>
        <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="supplierDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading supplier details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadSupplierDetails('{{ $id }}');
});

function loadSupplierDetails(id) {
    apiCall({
        url: `/api/suppliers/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderSupplierDetails(response.data);
            }
        }
    });
}

function renderSupplierDetails(supplier) {
    const statusClass = supplier.is_active ? 'success' : 'secondary';
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${supplier.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${statusClass}">${supplier.is_active ? 'Active' : 'Inactive'}</span></p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Contact Person</label>
                <p class="mb-0">${supplier.contact_person || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Email</label>
                <p class="mb-0">${supplier.email || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Phone</label>
                <p class="mb-0">${supplier.phone || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Address</label>
                <p class="mb-0">${supplier.address || 'N/A'}</p>
            </div>
            <div class="col-md-12 mb-3">
                <label class="text-muted small">Notes</label>
                <p class="mb-0">${supplier.notes || 'N/A'}</p>
            </div>
        </div>
    `;
    $('#supplierDetails .card-body').html(html);
}
</script>
@endpush
@endsection

