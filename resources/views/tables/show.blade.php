@extends('layouts.app')

@section('title', 'Table Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Table Details</h1>
            <p class="text-muted mb-0">View table information</p>
        </div>
        <a href="{{ route('dashboard.tables.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="tableDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading table details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadTableDetails('{{ $id }}');
});

function loadTableDetails(id) {
    apiCall({
        url: `/api/tables/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderTableDetails(response.data);
            }
        }
    });
}

function renderTableDetails(table) {
    const statusClass = table.status === 'available' ? 'success' : 
                      table.status === 'occupied' ? 'danger' : 
                      table.status === 'reserved' ? 'warning' : 'secondary';
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Name</label>
                <p class="mb-0 fw-bold">${table.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Capacity</label>
                <p class="mb-0">${table.capacity || 0} people</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${statusClass}">${(table.status || 'available').charAt(0).toUpperCase() + (table.status || 'available').slice(1)}</span></p>
            </div>
            <div class="col-md-12 mb-3">
                <label class="text-muted small">Notes</label>
                <p class="mb-0">${table.notes || 'N/A'}</p>
            </div>
        </div>
    `;
    $('#tableDetails .card-body').html(html);
}
</script>
@endpush
@endsection

