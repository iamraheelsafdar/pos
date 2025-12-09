@extends('layouts.app')

@section('title', 'Users - POS System')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Users</h1>
            <p class="text-muted mb-0">Manage users and their roles</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal" id="addUserBtn">
            <i class="bi bi-plus-circle me-2"></i>New User
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Shop</th>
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

<!-- Add/Edit User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalTitle">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <input type="hidden" id="userId" name="id">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" id="userName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" id="userEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span id="passwordRequired" class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="userPassword" name="password">
                        <small class="text-muted" id="passwordHint">Leave blank to keep existing password</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select class="form-select" id="userRole" name="role_id" required>
                            <option value="">Select Role</option>
                        </select>
                    </div>
                    <div class="mb-3" id="shopSelectContainer">
                        <label class="form-label">Shop</label>
                        <select class="form-select" id="userShop" name="shop_id">
                            <option value="">No Shop</option>
                        </select>
                        <small class="text-muted">Assign a shop to manager or cashier</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="userSubmitBtn">Create User</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;
let allRoles = [];
let allShops = [];
let currentUser = null;

waitForDependencies(function() {
    // Check if user is admin
    apiCall({
        url: '/api/auth/me',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                currentUser = response.data;
                const isAdmin = currentUser.role && currentUser.role.name === 'admin';
                
                if (!isAdmin) {
                    // Hide add button and redirect if not admin
                    $('#addUserBtn').hide();
                    Toast.error('Only admin can access user management');
                    setTimeout(() => {
                        window.location.href = '/dashboard';
                    }, 2000);
                    return;
                }
                
                loadRoles();
                loadShops();
                loadUsers();
            }
        }
    });
    
    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        const editId = $('#userId').val();
        if (editId) {
            updateUser(editId);
        } else {
            createUser();
        }
    });
    
    // Reset form when modal is closed
    $('#addUserModal').on('hidden.bs.modal', function() {
        $('#userForm')[0].reset();
        $('#userId').val('');
        $('#userModalTitle').text('Add User');
        $('#userSubmitBtn').text('Create User');
        $('#passwordRequired').show();
        $('#passwordHint').hide();
        $('#userPassword').attr('required', true);
    });
    
    // Show/hide password hint based on edit mode
    $('#addUserModal').on('show.bs.modal', function() {
        if ($('#userId').val()) {
            $('#passwordRequired').hide();
            $('#passwordHint').show();
            $('#userPassword').removeAttr('required');
        } else {
            $('#passwordRequired').show();
            $('#passwordHint').hide();
            $('#userPassword').attr('required', true);
        }
    });
});

function loadRoles() {
    apiCall({
        url: '/api/roles',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                allRoles = response.data;
                renderRoleOptions('#userRole', allRoles);
            }
        }
    });
}

function loadShops() {
    apiCall({
        url: '/api/shops',
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                allShops = Array.isArray(response.data) ? response.data : (response.data.data || []);
                renderShopOptions('#userShop', allShops);
            }
        }
    });
}

function renderRoleOptions(selector, roles) {
    let html = '<option value="">Select Role</option>';
    roles.forEach(function(role) {
        // Only show manager and cashier roles (not admin)
        if (role.name !== 'admin') {
            html += `<option value="${role.id}">${role.name.charAt(0).toUpperCase() + role.name.slice(1)}</option>`;
        }
    });
    $(selector).html(html);
}

function renderShopOptions(selector, shops) {
    let html = '<option value="">No Shop</option>';
    shops.forEach(function(shop) {
        html += `<option value="${shop.id}">${shop.name}</option>`;
    });
    $(selector).html(html);
}

function loadUsers(page = 1) {
    currentPage = page;
    
    apiCall({
        url: `/api/users?page=${page}&per_page=15`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                renderUsers(response.data.data || []);
                renderPagination(response.data);
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to load users');
        }
    });
}

function renderUsers(users) {
    if (users.length === 0) {
        $('#usersTable tbody').html('<tr><td colspan="5" class="text-center text-muted py-4">No users found</td></tr>');
        return;
    }
    
    let html = '';
    users.forEach(function(user) {
        const roleName = user.role ? user.role.name.charAt(0).toUpperCase() + user.role.name.slice(1) : 'N/A';
        const shopName = user.shop ? user.shop.name : 'N/A';
        const roleBadge = user.role && user.role.name === 'admin' ? 'bg-danger' : 
                         user.role && user.role.name === 'manager' ? 'bg-warning' : 'bg-info';
        
        html += `
            <tr>
                <td>${user.name || 'N/A'}</td>
                <td>${user.email || 'N/A'}</td>
                <td><span class="badge ${roleBadge}">${roleName}</span></td>
                <td>${shopName}</td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-outline-primary" onclick="editUser('${user.id}')" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteUser('${user.id}', '${user.name}')" title="Delete" ${user.id === currentUser?.id ? 'disabled' : ''}>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    $('#usersTable tbody').html(html);
}

function renderPagination(paginationData) {
    if (!paginationData || paginationData.total <= paginationData.per_page) {
        $('#paginationContainer').html('');
        return;
    }
    
    const currentPage = paginationData.current_page;
    const lastPage = paginationData.last_page;
    let html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadUsers(${currentPage - 1}); return false;">Previous</a>
    </li>`;
    
    // Page numbers
    for (let i = 1; i <= lastPage; i++) {
        if (i === 1 || i === lastPage || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadUsers(${i}); return false;">${i}</a>
            </li>`;
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    // Next button
    html += `<li class="page-item ${currentPage === lastPage ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadUsers(${currentPage + 1}); return false;">Next</a>
    </li>`;
    
    html += '</ul></nav>';
    $('#paginationContainer').html(html);
}

function createUser() {
    const userData = {
        name: $('#userName').val(),
        email: $('#userEmail').val(),
        password: $('#userPassword').val(),
        role_id: $('#userRole').val(),
        shop_id: $('#userShop').val() || null
    };
    
    if (!userData.password) {
        Toast.error('Password is required');
        return;
    }
    
    apiCall({
        url: '/api/users',
        method: 'POST',
        data: userData,
        onSuccess: function(response) {
            if (response.success) {
                Toast.success('User created successfully');
                $('#addUserModal').modal('hide');
                loadUsers(currentPage);
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to create user');
        }
    });
}

function editUser(id) {
    apiCall({
        url: `/api/users/${id}`,
        method: 'GET',
        onSuccess: function(response) {
            if (response.success && response.data) {
                const user = response.data;
                $('#userId').val(user.id);
                $('#userName').val(user.name);
                $('#userEmail').val(user.email);
                $('#userPassword').val('');
                $('#userRole').val(user.role ? user.role.id : '');
                $('#userShop').val(user.shop ? user.shop.id : '');
                
                $('#userModalTitle').text('Edit User');
                $('#userSubmitBtn').text('Update User');
                $('#passwordRequired').hide();
                $('#passwordHint').show();
                $('#userPassword').removeAttr('required');
                
                $('#addUserModal').modal('show');
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to load user');
        }
    });
}

function updateUser(id) {
    const userData = {
        name: $('#userName').val(),
        email: $('#userEmail').val(),
        role_id: $('#userRole').val(),
        shop_id: $('#userShop').val() || null
    };
    
    // Only include password if provided
    const password = $('#userPassword').val();
    if (password) {
        userData.password = password;
    }
    
    apiCall({
        url: `/api/users/${id}`,
        method: 'PUT',
        data: userData,
        onSuccess: function(response) {
            if (response.success) {
                Toast.success('User updated successfully');
                $('#addUserModal').modal('hide');
                loadUsers(currentPage);
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to update user');
        }
    });
}

function deleteUser(id, name) {
    if (!confirm(`Are you sure you want to delete user "${name}"?`)) {
        return;
    }
    
    apiCall({
        url: `/api/users/${id}`,
        method: 'DELETE',
        onSuccess: function(response) {
            if (response.success) {
                Toast.success('User deleted successfully');
                loadUsers(currentPage);
            }
        },
        onError: function(error) {
            Toast.error(error.message || 'Failed to delete user');
        }
    });
}
</script>
@endpush
@endsection

