@extends('layouts.admin')

@section('title', 'Management Admin')

@section('content')
<style>
    /* Force white background and black text for all admin management modals */
    #adminDetailsModal .modal-content,
    #addAdminModal .modal-content,
    #editAdminModal .modal-content {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    #adminDetailsModal .modal-header,
    #adminDetailsModal .modal-body,
    #adminDetailsModal .modal-footer,
    #addAdminModal .modal-header,
    #addAdminModal .modal-body,
    #addAdminModal .modal-footer,
    #editAdminModal .modal-header,
    #editAdminModal .modal-body,
    #editAdminModal .modal-footer {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    /* Remove dark overlay behind modals so the page does not look dimmed */
    .modal-backdrop.show {
        opacity: 0 !important;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Management Admin</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">Manage Admin Accounts</h5>
                            <p class="mb-0 text-muted" style="font-size: 0.9rem;">Super Admin can add, edit, change roles, and delete admin accounts. Regular admins can only view details.</p>
                        </div>
                        @if($isSuperAdmin)
                            <button type="button" class="btn btn-add-deepsky" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                                <i class="fas fa-user-plus me-1"></i> Add Admin
                            </button>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($admins as $admin)
                                    <tr>
                                        <td>{{ $admin->name }}</td>
                                        <td>{{ $admin->username }}</td>
                                        <td>{{ $admin->email }}</td>
                                        <td>
                                            @php
                                                $roleValue = $admin->role;
                                                if ($roleValue === 'super_admin' || $roleValue === 'superadmin') {
                                                    $roleLabel = 'Super Admin';
                                                    $roleBadge = 'danger';
                                                } elseif ($roleValue === 'admin') {
                                                    $roleLabel = 'Admin';
                                                    $roleBadge = 'primary';
                                                } else {
                                                    $roleLabel = 'Staff';
                                                    $roleBadge = 'secondary';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $roleBadge }}">
                                                {{ $roleLabel }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusValue = $admin->status;
                                                $statusLabel = $statusValue === 'aktif' ? 'Active' : ucfirst($statusValue ?? 'unknown');
                                            @endphp
                                            <span class="badge bg-{{ $statusValue === 'aktif' ? 'success' : 'secondary' }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td>{{ optional($admin->created_at)->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <button type="button" class="btn btn-view-cyan btn-sm" onclick="viewAdminDetails({{ $admin->id }})">
                                                View Details
                                            </button>
                                            @if($isSuperAdmin)
                                                <button type="button" class="btn btn-edit-aqua btn-sm" onclick="editAdmin({{ $admin->id }})">
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('admin.management.admins.destroy', $admin->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete this admin account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-delete-red btn-sm">Delete</button>
                                                </form>
                                            @else
                                                <span class="text-muted ms-1" style="font-size: 0.8rem;">Read-only (Super Admin required for changes)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No admin accounts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="adminDetailsModal" tabindex="-1" aria-labelledby="adminDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adminDetailsModalLabel">Admin Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Basic Information</h6>
                        <p class="mb-1"><strong>Name:</strong> <span id="detail_name">-</span></p>
                        <p class="mb-1"><strong>Username:</strong> <span id="detail_username">-</span></p>
                        <p class="mb-1"><strong>Email:</strong> <span id="detail_email">-</span></p>
                        <p class="mb-1"><strong>Role:</strong> <span id="detail_role">-</span></p>
                        <p class="mb-1"><strong>Status:</strong> <span id="detail_status">-</span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Account Timeline</h6>
                        <p class="mb-1"><strong>Account Created:</strong> <span id="detail_created_at">-</span></p>
                        <p class="mb-1"><strong>Last Updated:</strong> <span id="detail_updated_at">-</span></p>
                        <p class="mb-1"><strong>Last Role Change:</strong> <span id="detail_role_changed_at">Not available</span></p>
                        <p class="mb-1"><strong>Last Login:</strong> <span id="detail_last_login_at">Not available</span></p>
                    </div>
                </div>
                <hr>
                <h6>Activity Summary</h6>
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold" id="detail_agendas_created">0</div>
                            <div class="text-muted" style="font-size: 0.85rem;">Agendas Created</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold" id="detail_information_created">0</div>
                            <div class="text-muted" style="font-size: 0.85rem;">Information Sections</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold" id="detail_galleries_created">0</div>
                            <div class="text-muted" style="font-size: 0.85rem;">Galleries Created</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold" id="detail_photos_uploaded">0</div>
                            <div class="text-muted" style="font-size: 0.85rem;">Photos Uploaded</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@if($isSuperAdmin)
<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAdminModalLabel">Add Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.management.admins.store') }}" onsubmit="return confirm('Are you sure you want to add this user as an admin?');">
                @csrf
                <div class="modal-body">
                    @if($availableUsers->isEmpty())
                        <p class="mb-0">No eligible users available to promote to admin.</p>
                    @else
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Select User</label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">-- Choose a user --</option>
                                @foreach($availableUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->nama ?? $user->username }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        <p class="text-muted" style="font-size: 0.85rem;">
                            The admin account will keep the same password as the original user account. You can still change their role or status later from the edit menu.
                        </p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    @if(!$availableUsers->isEmpty())
                        <button type="submit" class="btn btn-primary">Add Admin</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Edit Admin Modal -->
<div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAdminModalLabel">Edit Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editAdminForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="edit_username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_role" class="form-label">Role</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.8rem;">
                            Choosing <strong>User</strong> will move this account back to the regular users table and remove it from admin management.
                        </small>
                    </div>
                    <input type="hidden" id="edit_status" name="status">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function mapRoleLabel(role) {
    if (role === 'super_admin') return 'Super Admin';
    if (role === 'admin') return 'Admin';
    return 'Staff';
}

function mapStatusLabel(status) {
    if (!status) return 'Unknown';
    if (status.toLowerCase() === 'aktif') return 'Active';
    return status.charAt(0).toUpperCase() + status.slice(1);
}

function viewAdminDetails(adminId) {
    fetch(`/admin/management/admins/${adminId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('detail_name').textContent = data.name || '-';
            document.getElementById('detail_username').textContent = data.username || '-';
            document.getElementById('detail_email').textContent = data.email || '-';
            document.getElementById('detail_role').textContent = mapRoleLabel(data.role);
            document.getElementById('detail_status').textContent = mapStatusLabel(data.status);

            document.getElementById('detail_created_at').textContent = data.created_at_human || data.created_at || '-';
            document.getElementById('detail_updated_at').textContent = data.updated_at_human || data.updated_at || '-';
            document.getElementById('detail_role_changed_at').textContent = data.role_changed_at ? data.role_changed_at : 'Not available';
            document.getElementById('detail_last_login_at').textContent = data.last_login_at ? data.last_login_at : 'Not available';

            if (data.activity) {
                document.getElementById('detail_agendas_created').textContent = data.activity.agendas_created ?? 0;
                document.getElementById('detail_information_created').textContent = data.activity.information_created ?? 0;
                document.getElementById('detail_galleries_created').textContent = data.activity.galleries_created ?? 0;
                document.getElementById('detail_photos_uploaded').textContent = data.activity.photos_uploaded ?? 0;
            }

            new bootstrap.Modal(document.getElementById('adminDetailsModal')).show();
        })
        .catch(error => console.error('Error fetching admin details:', error));
}

function editAdmin(adminId) {
    fetch(`/admin/management/admins/${adminId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_name').value = data.name || '';
            document.getElementById('edit_username').value = data.username || '';
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_role').value = data.role || 'admin';
            document.getElementById('edit_status').value = data.status || 'aktif';

            document.getElementById('editAdminForm').action = `/admin/management/admins/${adminId}`;

            new bootstrap.Modal(document.getElementById('editAdminModal')).show();
        })
        .catch(error => console.error('Error fetching admin for edit:', error));
}
</script>
@endsection
