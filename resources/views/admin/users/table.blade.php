<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th width="5%">#</th>
                <th width="15%">Name</th>
                <th width="12%">Username</th>
                <th width="20%">Email</th>
                <th width="10%">Role</th>
                <th width="12%">Status</th>
                <th width="12%">Joined</th>
                <th width="14%">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr id="user-row-{{ $user->id }}">
                    <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm mr-2">
                                <div class="avatar-initial rounded-circle bg-{{ $user->role === 'superadmin' ? 'danger' : ($user->role === 'admin' ? 'warning' : 'primary') }}">
                                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $user->nama }}</h6>
                                @if($user->id === auth()->id())
                                    <small class="text-muted">(You)</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="font-weight-medium">{{ $user->username }}</span>
                    </td>
                    <td>
                        <span class="text-muted">{{ $user->email }}</span>
                    </td>
                    <td>
                        @php
                            $roleConfig = [
                                'user' => ['class' => 'primary', 'icon' => 'user'],
                                'admin' => ['class' => 'warning', 'icon' => 'user-shield'],
                                'superadmin' => ['class' => 'danger', 'icon' => 'crown']
                            ];
                            $config = $roleConfig[$user->role] ?? $roleConfig['user'];
                        @endphp
                        <span class="badge badge-{{ $config['class'] }}">
                            <i class="fas fa-{{ $config['icon'] }} mr-1"></i>{{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $status = $user->status === 'blocked' ? 'blocked' : ($user->is_verified ? 'verified' : 'unverified');
                            $statusConfig = [
                                'verified' => ['class' => 'success', 'icon' => 'check-circle', 'text' => 'Verified'],
                                'unverified' => ['class' => 'warning', 'icon' => 'clock', 'text' => 'Unverified'],
                                'blocked' => ['class' => 'danger', 'icon' => 'ban', 'text' => 'Blocked']
                            ];
                            $config = $statusConfig[$status] ?? $statusConfig['unverified'];
                        @endphp
                        <span class="badge badge-{{ $config['class'] }}">
                            <i class="fas fa-{{ $config['icon'] }} mr-1"></i>{{ $config['text'] }}
                        </span>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $user->created_at->format('M d, Y') }}<br>
                            <span class="text-xs">{{ $user->created_at->diffForHumans() }}</span>
                        </small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            @if($user->role !== 'superadmin' || auth()->user()->role === 'superadmin')
                                <!-- Edit Button -->
                                <button type="button" class="btn btn-sm btn-outline-primary edit-user-btn" 
                                        data-id="{{ $user->id }}"
                                        data-nama="{{ $user->nama }}"
                                        data-username="{{ $user->username }}"
                                        data-email="{{ $user->email }}"
                                        data-role="{{ $user->role }}"
                                        title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <!-- Block/Unblock Button -->
                                @if($user->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-outline-{{ $user->status === 'blocked' ? 'success' : 'warning' }} toggle-block-btn"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->nama }}"
                                            data-blocked="{{ $user->status === 'blocked' ? '1' : '0' }}"
                                            title="{{ $user->status === 'blocked' ? 'Unblock' : 'Block' }} User">
                                        <i class="fas fa-{{ $user->status === 'blocked' ? 'unlock' : 'ban' }}"></i>
                                    </button>
                                @endif

                                <!-- Delete Button -->
                                @if($user->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-user-btn"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->nama }}"
                                            title="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            @else
                                <span class="text-muted small">Protected</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <p>No users found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($users->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
        <div>
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>
@endif

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
}

.avatar-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
    color: white;
    width: 100%;
    height: 100%;
}

.table td {
    vertical-align: middle;
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}
</style>
