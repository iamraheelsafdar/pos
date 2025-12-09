@extends('layouts.app')

@section('title', 'Shift Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shift Details</h1>
            <p class="text-muted mb-0">View shift information</p>
        </div>
        <a href="{{ route('dashboard.shifts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" id="shiftDetails">
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading shift details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadShiftDetails('{{ $id }}');
});

function loadShiftDetails(id) {
    apiCall({
        url: `/api/shifts/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderShiftDetails(response.data);
            }
        }
    });
}

function renderShiftDetails(shift) {
    const statusClass = shift.status === 'open' ? 'success' : 'secondary';
    const html = `
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Date</label>
                <p class="mb-0 fw-bold">${new Date(shift.date).toLocaleDateString()}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Status</label>
                <p class="mb-0"><span class="badge bg-${statusClass}">${(shift.status || 'closed').charAt(0).toUpperCase() + (shift.status || 'closed').slice(1)}</span></p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Cashier</label>
                <p class="mb-0">${shift.cashier?.name || 'N/A'}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Opening Balance</label>
                <p class="mb-0 fw-bold">$${parseFloat(shift.opening_balance || 0).toFixed(2)}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small">Closing Balance</label>
                <p class="mb-0">${shift.closing_balance ? '$' + parseFloat(shift.closing_balance).toFixed(2) : 'N/A'}</p>
            </div>
            <div class="col-md-12 mb-3">
                <label class="text-muted small">Notes</label>
                <p class="mb-0">${shift.notes || 'N/A'}</p>
            </div>
        </div>
    `;
    $('#shiftDetails .card-body').html(html);
}
</script>
@endpush
@endsection

