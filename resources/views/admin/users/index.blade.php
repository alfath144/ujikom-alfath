@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-users mr-2"></i>Manage Users
            </h1>
            <p class="text-muted mt-1">Manage user accounts, roles, and statuses</p>
        </div>
        <button class="btn btn-primary" data-toggle="modal" data-target="#createUserModal">
            <i class="fas fa-plus mr-2"></i>Add New User
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusCounts['all'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Verified Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusCounts['verified'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Unverified Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusCounts['unverified'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Blocked Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statusCounts['blocked'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ban fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Users List</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search users..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="roleFilter" class="form-control">
                        <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>All Roles</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User ({{ $roleCounts['user'] }})</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin ({{ $roleCounts['admin'] }})</option>
                        <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>Super Admin ({{ $roleCounts['superadmin'] }})</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="statusFilter" class="form-control">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified ({{ $statusCounts['verified'] }})</option>
                        <option value="unverified" {{ request('status') == 'unverified' ? 'selected' : '' }}>Unverified ({{ $statusCounts['unverified'] }})</option>
                        <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked ({{ $statusCounts['blocked'] }})</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-secondary btn-block" id="clearFilters">
                        <i class="fas fa-times mr-1"></i>Clear
                    </button>
                </div>
            </div>

            <!-- Users Table Container -->
            <div id="usersTableContainer">
                @include('admin.users.table', ['users' => $users])
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus mr-2"></i>Create New User
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createUserForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                        <small class="form-text text-muted">Minimum 8 characters</small>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role <span class="text-danger">*</span></label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            @if(auth()->user()->role === 'superadmin')
                                <option value="superadmin">Super Admin</option>
                            @endif
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit mr-2"></i>Edit User
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editUserForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="editUserId" name="user_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editNama">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editNama" name="nama" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editUsername">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editUsername" name="username" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editEmail">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="editEmail" name="email" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editRole">Role <span class="text-danger">*</span></label>
                        <select class="form-control" id="editRole" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            @if(auth()->user()->role === 'superadmin')
                                <option value="superadmin">Super Admin</option>
                            @endif
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete user <strong id="deleteUserName"></strong>?</p>
                <p class="text-danger"><i class="fas fa-warning mr-1"></i>This action cannot be undone!</p>
                <input type="hidden" id="deleteUserId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash mr-1"></i>Delete User
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // CSRF token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Search and filter functionality
    let searchTimeout;
    
    function refreshTable() {
        const search = $('#searchInput').val();
        const role = $('#roleFilter').val();
        const status = $('#statusFilter').val();
        
        $.get('{{ route("admin.users.data") }}', {
            search: search,
            role: role,
            status: status
        }, function(response) {
            if (response.success) {
                $('#usersTableContainer').html(response.html);
            }
        }).fail(function() {
            showNotification('Failed to refresh table', 'error');
        });
    }
    
    // Search input with debouncing
    $('#searchInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(refreshTable, 500);
    });
    
    // Filter changes
    $('#roleFilter, #statusFilter').on('change', refreshTable);
    
    // Search button
    $('#searchBtn').on('click', refreshTable);
    
    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#searchInput').val('');
        $('#roleFilter').val('all');
        $('#statusFilter').val('all');
        refreshTable();
    });

    // Create user form
    $('#createUserForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Creating...');
        
        $.post('{{ route("admin.users.store") }}', Object.fromEntries(formData), function(response) {
            if (response.success) {
                $('#createUserModal').modal('hide');
                $('#createUserForm')[0].reset();
                $('.form-control').removeClass('is-invalid');
                showNotification(response.message, 'success');
                refreshTable();
            }
        }).fail(function(xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                $('.form-control').removeClass('is-invalid');
                
                Object.keys(errors).forEach(field => {
                    $(`#${field}`).addClass('is-invalid');
                    $(`#${field}`).siblings('.invalid-feedback').text(errors[field][0]);
                });
            } else {
                showNotification(xhr.responseJSON?.message || 'Failed to create user', 'error');
            }
        }).always(function() {
            submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Create User');
        });
    });

    // Edit user functionality
    $(document).on('click', '.edit-user-btn', function() {
        const userId = $(this).data('id');
        const nama = $(this).data('nama');
        const username = $(this).data('username');
        const email = $(this).data('email');
        const role = $(this).data('role');
        
        $('#editUserId').val(userId);
        $('#editNama').val(nama);
        $('#editUsername').val(username);
        $('#editEmail').val(email);
        $('#editRole').val(role);
        
        $('#editUserModal').modal('show');
    });

    // Edit user form
    $('#editUserForm').on('submit', function(e) {
        e.preventDefault();
        
        const userId = $('#editUserId').val();
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Updating...');
        
        $.ajax({
            url: `/admin/users/${userId}`,
            method: 'PUT',
            data: Object.fromEntries(formData),
            success: function(response) {
                if (response.success) {
                    $('#editUserModal').modal('hide');
                    $('.form-control').removeClass('is-invalid');
                    showNotification(response.message, 'success');
                    refreshTable();
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('.form-control').removeClass('is-invalid');
                    
                    Object.keys(errors).forEach(field => {
                        $(`#edit${field.charAt(0).toUpperCase() + field.slice(1)}`).addClass('is-invalid');
                        $(`#edit${field.charAt(0).toUpperCase() + field.slice(1)}`).siblings('.invalid-feedback').text(errors[field][0]);
                    });
                } else {
                    showNotification(xhr.responseJSON?.message || 'Failed to update user', 'error');
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Update User');
            }
        });
    });

    // Block/Unblock user
    $(document).on('click', '.toggle-block-btn', function() {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        const isBlocked = $(this).data('blocked');
        const action = isBlocked ? 'unblock' : 'block';
        
        if (confirm(`Are you sure you want to ${action} user "${userName}"?`)) {
            $.ajax({
                url: `/admin/users/${userId}/block`,
                method: 'PUT',
                success: function(response) {
                    if (response.success) {
                        showNotification(response.message, 'success');
                        refreshTable();
                    }
                },
                error: function(xhr) {
                    showNotification(xhr.responseJSON?.message || `Failed to ${action} user`, 'error');
                }
            });
        }
    });

    // Delete user functionality
    $(document).on('click', '.delete-user-btn', function() {
        const userId = $(this).data('id');
        const userName = $(this).data('name');
        
        $('#deleteUserId').val(userId);
        $('#deleteUserName').text(userName);
        $('#deleteUserModal').modal('show');
    });

    // Confirm delete
    $('#confirmDeleteBtn').on('click', function() {
        const userId = $('#deleteUserId').val();
        const submitBtn = $(this);
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Deleting...');
        
        $.ajax({
            url: `/admin/users/${userId}`,
            method: 'DELETE',
            success: function(response) {
                if (response.success) {
                    $('#deleteUserModal').modal('hide');
                    showNotification(response.message, 'success');
                    refreshTable();
                }
            },
            error: function(xhr) {
                showNotification(xhr.responseJSON?.message || 'Failed to delete user', 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-trash mr-1"></i>Delete User');
            }
        });
    });

    // Notification function
    function showNotification(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 'alert-info';
        
        const notification = $(`
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.alert('close');
        }, 5000);
    }
});
</script>
@endsection
