@extends('layouts.app')

@section('title', 'Staff Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Staff Details</h1>
            <p class="text-muted mb-0">Staff ID: {{ $id }}</p>
        </div>
        <a href="{{ route('dashboard.staff.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="staffDetails" class="text-center text-muted py-4">
                <div class="spinner-border" role="status"></div>
                <p class="mt-2">Loading staff details...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadStaffDetails('{{ $id }}');
});

function loadStaffDetails(staffId) {
    apiCall({
        url: `/api/staff/${staffId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderStaffDetails(response.data);
            }
        },
        onError: function() {
            $('#staffDetails').html('<p class="text-danger">Error loading staff details</p>');
        }
    });
}

function renderStaffDetails(member) {
    const html = `
        <div class="text-start">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Staff Information</h5>
                    <p><strong>Name:</strong> ${member.name}</p>
                    <p><strong>Phone:</strong> ${member.phone}</p>
                    <p><strong>Role:</strong> <span class="badge bg-info">${member.role}</span></p>
                    <p><strong>Salary Type:</strong> ${member.salary_type}</p>
                    <p><strong>Salary Amount:</strong> <strong>$${parseFloat(member.salary_amount || 0).toFixed(2)}</strong></p>
                </div>
                <div class="col-md-6">
                    <h5>Other Details</h5>
                    <p><strong>Shop:</strong> ${member.shop?.name || 'N/A'}</p>
                    <p><strong>Created At:</strong> ${new Date(member.created_at).toLocaleString()}</p>
                    <p><strong>Updated At:</strong> ${new Date(member.updated_at).toLocaleString()}</p>
                </div>
            </div>
        </div>
    `;
    $('#staffDetails').html(html);
}
</script>
@endpush
@endsection

