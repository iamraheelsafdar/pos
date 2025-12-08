@extends('layouts.app')

@section('title', 'Shifts - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Shifts</h1>
            <p class="text-muted mb-0">Manage cashier shifts</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addShiftModal">
            <i class="bi bi-plus-circle me-2"></i>New Shift
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="shiftsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Cashier</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    loadShifts();
});

function loadShifts() {
    $.ajax({
        url: '/api/shifts',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success && response.data) {
                renderShifts(response.data.data || []);
            }
        }
    });
}

function renderShifts(shifts) {
    if (shifts.length === 0) {
        $('#shiftsTable tbody').html('<tr><td colspan="6" class="text-center text-muted py-4">No shifts found</td></tr>');
        return;
    }
    
    let html = '';
    shifts.forEach(function(shift) {
        const statusClass = shift.status === 'open' ? 'success' : 'secondary';
        html += `
            <tr>
                <td>${new Date(shift.date).toLocaleDateString()}</td>
                <td>${shift.cashier?.name || 'N/A'}</td>
                <td>${shift.start_time || 'N/A'}</td>
                <td>${shift.end_time || 'N/A'}</td>
                <td><span class="badge bg-${statusClass}">${(shift.status || 'closed').charAt(0).toUpperCase() + (shift.status || 'closed').slice(1)}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#shiftsTable tbody').html(html);
}
</script>
@endpush
@endsection

