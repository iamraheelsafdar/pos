@extends('layouts.app')

@section('title', 'Salary Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Salary Details</h1>
            <p class="text-muted mb-0">Salary ID: {{ $id }}</p>
        </div>
        <a href="{{ route('dashboard.salaries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="salaryDetails" class="text-center text-muted py-4">
                <div class="spinner-border" role="status"></div>
                <p class="mt-2">Loading salary details...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadSalaryDetails('{{ $id }}');
});

function loadSalaryDetails(salaryId) {
    apiCall({
        url: `/api/salaries/${salaryId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderSalaryDetails(response.data);
            }
        },
        onError: function() {
            $('#salaryDetails').html('<p class="text-danger">Error loading salary details</p>');
        }
    });
}

function renderSalaryDetails(salary) {
    const statusClass = salary.status === 'paid' ? 'success' : 'warning';
    const html = `
        <div class="text-start">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Salary Information</h5>
                    <p><strong>Staff:</strong> ${salary.staff?.name || 'N/A'}</p>
                    <p><strong>Month:</strong> ${salary.month}</p>
                    <p><strong>Base Salary:</strong> $${parseFloat(salary.base_salary || 0).toFixed(2)}</p>
                    <p><strong>Bonus:</strong> $${parseFloat(salary.bonus || 0).toFixed(2)}</p>
                    <p><strong>Deduction:</strong> $${parseFloat(salary.deduction || 0).toFixed(2)}</p>
                    <p><strong>Paid Amount:</strong> <strong>$${parseFloat(salary.paid_amount || 0).toFixed(2)}</strong></p>
                    <p><strong>Status:</strong> <span class="badge bg-${statusClass}">${salary.status}</span></p>
                </div>
                <div class="col-md-6">
                    <h5>Other Details</h5>
                    <p><strong>Shop:</strong> ${salary.shop?.name || 'N/A'}</p>
                    <p><strong>Created At:</strong> ${new Date(salary.created_at).toLocaleString()}</p>
                    <p><strong>Updated At:</strong> ${new Date(salary.updated_at).toLocaleString()}</p>
                </div>
            </div>
        </div>
    `;
    $('#salaryDetails').html(html);
}
</script>
@endpush
@endsection

