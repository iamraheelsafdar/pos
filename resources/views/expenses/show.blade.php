@extends('layouts.app')

@section('title', 'Expense Details - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Expense Details</h1>
            <p class="text-muted mb-0">Expense ID: {{ $id }}</p>
        </div>
        <a href="{{ route('dashboard.expenses.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="expenseDetails" class="text-center text-muted py-4">
                <div class="spinner-border" role="status"></div>
                <p class="mt-2">Loading expense details...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadExpenseDetails('{{ $id }}');
});

function loadExpenseDetails(expenseId) {
    apiCall({
        url: `/api/expenses/${expenseId}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderExpenseDetails(response.data);
            }
        },
        onError: function() {
            $('#expenseDetails').html('<p class="text-danger">Error loading expense details</p>');
        }
    });
}

function renderExpenseDetails(expense) {
    const html = `
        <div class="text-start">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5>Expense Information</h5>
                    <p><strong>Category:</strong> ${expense.category}</p>
                    <p><strong>Amount:</strong> <strong class="text-danger">$${parseFloat(expense.amount || 0).toFixed(2)}</strong></p>
                    <p><strong>Date:</strong> ${new Date(expense.date).toLocaleDateString()}</p>
                    <p><strong>Note:</strong> ${expense.note || 'N/A'}</p>
                </div>
                <div class="col-md-6">
                    <h5>Other Details</h5>
                    <p><strong>Shop:</strong> ${expense.shop?.name || 'N/A'}</p>
                    <p><strong>Created At:</strong> ${new Date(expense.created_at).toLocaleString()}</p>
                    <p><strong>Updated At:</strong> ${new Date(expense.updated_at).toLocaleString()}</p>
                </div>
            </div>
        </div>
    `;
    $('#expenseDetails').html(html);
}
</script>
@endpush
@endsection

