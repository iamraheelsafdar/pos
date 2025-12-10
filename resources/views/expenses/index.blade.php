@extends('layouts.app')

@section('title', 'Expenses - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Expenses</h1>
            <p class="text-muted mb-0">Manage expenses</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="bi bi-plus-circle me-2"></i>New Expense
        </button>
    </div>

    @include('partials.advanced-filters', [
        'showShopFilter' => true,
        'showDateRange' => true,
        'showSearch' => true,
        'customFilters' => [
            ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'placeholder' => 'Enter category']
        ]
    ])

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="expensesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div id="paginationContainer"></div>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addExpenseModalLabel">New Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="expenseForm">
                <input type="hidden" id="expenseEditId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <input type="text" class="form-control" id="expenseCategory" placeholder="e.g., Rent, Utilities, Supplies" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount *</label>
                        <input type="number" step="0.01" class="form-control" id="expenseAmount" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" class="form-control" id="expenseDate" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <textarea class="form-control" id="expenseNote" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="expenseSubmitBtn">Create Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
waitForDependencies(function() {
    loadExpenses();
    
    $('#expenseForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $('#expenseEditId').val();
        if (editId) {
            updateExpense();
        } else {
            createExpense();
        }
    });
    
    $('#addExpenseModal').on('hidden.bs.modal', function() {
        $('#expenseForm')[0].reset();
        $('#expenseEditId').val('');
        $('#addExpenseModalLabel').text('New Expense');
        $('#expenseSubmitBtn').text('Create Expense');
        $('#expenseDate').val(new Date().toISOString().split('T')[0]);
    });
    
    // Set default date to today
    $('#expenseDate').val(new Date().toISOString().split('T')[0]);
});

let currentPage = 1;

function loadExpenses(page = 1, filters = {}) {
    currentPage = page;
    
    let queryParams = `page=${page}&per_page=15`;
    const shopFilter = getShopFilter();
    if (shopFilter) {
        queryParams += shopFilter;
    }
    
    if (filters && Object.keys(filters).length > 0) {
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                queryParams += `&${key}=${encodeURIComponent(filters[key])}`;
            }
        });
    }
    
    apiCall({
        url: `/api/expenses?${queryParams}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderExpenses(response.data.data || []);
                if (response.data.meta || response.data.pagination) {
                    renderPagination(response.data.meta || response.data.pagination, function(p) {
                        loadExpenses(p, filters);
                    });
                }
            }
        }
    });
}

function applyFilters(event) {
    if (event) event.preventDefault();
    const formData = new FormData(document.getElementById('filterForm'));
    currentFilters = {};
    for (let [key, value] of formData.entries()) {
        if (value && value.trim() !== '') {
            currentFilters[key] = value.trim();
        }
    }
    loadExpenses(1, currentFilters);
    updateFilterBadge();
}

function clearFilters() {
    document.getElementById('filterForm').reset();
    currentFilters = {};
    loadExpenses(1, {});
    updateFilterBadge();
}

function renderExpenses(expenses) {
    if (expenses.length === 0) {
        $('#expensesTable tbody').html('<tr><td colspan="5" class="text-center text-muted py-4">No expenses found</td></tr>');
        return;
    }
    
    let html = '';
    expenses.forEach(function(expense) {
        html += `
            <tr>
                <td><strong>${expense.category}</strong></td>
                <td><strong class="text-danger">${formatCurrency(expense.amount || 0)}</strong></td>
                <td>${new Date(expense.date).toLocaleDateString()}</td>
                <td>${expense.note || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewExpense('${expense.id}')" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editExpense('${expense.id}')" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteExpense('${expense.id}')" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    $('#expensesTable tbody').html(html);
}

function viewExpense(id) {
    window.location.href = '/dashboard/expenses/' + id;
}

function editExpense(id) {
    apiCall({
        url: `/api/expenses/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const expense = response.data;
                $('#expenseEditId').val(expense.id);
                $('#expenseCategory').val(expense.category);
                $('#expenseAmount').val(expense.amount);
                $('#expenseDate').val(expense.date);
                $('#expenseNote').val(expense.note || '');
                $('#addExpenseModalLabel').text('Edit Expense');
                $('#expenseSubmitBtn').text('Update Expense');
                $('#addExpenseModal').modal('show');
            }
        }
    });
}

function deleteExpense(id) {
    if (!confirm('Are you sure you want to delete this expense?')) {
        return;
    }
    
    apiCall({
        url: `/api/expenses/${id}`,
        method: 'DELETE',
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                loadExpenses(currentPage);
            }
        }
    });
}

function createExpense() {
    const user = @json(auth()->user());
    const shopId = user.shop_id;
    
    if (!shopId) {
        Toast.error('Shop ID is missing. Please contact administrator.');
        return;
    }
    
    const expenseData = {
        shop_id: shopId,
        category: $('#expenseCategory').val(),
        amount: parseFloat($('#expenseAmount').val()),
        date: $('#expenseDate').val(),
        note: $('#expenseNote').val() || null
    };
    
    apiCall({
        url: '/api/expenses',
        method: 'POST',
        data: expenseData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addExpenseModal').modal('hide');
                loadExpenses(currentPage);
            }
        }
    });
}

function updateExpense() {
    const expenseId = $('#expenseEditId').val();
    const user = @json(auth()->user());
    const shopId = user.shop_id;
    
    if (!shopId) {
        Toast.error('Shop ID is missing. Please contact administrator.');
        return;
    }
    
    const expenseData = {
        shop_id: shopId,
        category: $('#expenseCategory').val(),
        amount: parseFloat($('#expenseAmount').val()),
        date: $('#expenseDate').val(),
        note: $('#expenseNote').val() || null
    };
    
    apiCall({
        url: `/api/expenses/${expenseId}`,
        method: 'PUT',
        data: expenseData,
        showSuccessToast: true,
        onSuccess: function(response) {
            if (response.success) {
                $('#addExpenseModal').modal('hide');
                loadExpenses(currentPage);
            }
        }
    });
}
</script>
@include('partials.pagination')
@endpush
@endsection

