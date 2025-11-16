@extends('layouts.admin')

@section('title', 'Notification Detail')
@section('page-title', 'Notification Detail')

@section('content')
<div class="row">
    <div class="col-12 col-lg-10 col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-bell me-2 text-primary"></i>{{ $notification->title }}</h5>
                <div class="d-flex gap-2">
                    <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                    <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                @if($notification->message)
                    <p class="mb-3">{!! nl2br(e($notification->message)) !!}</p>
                @endif

                <div class="mb-3">
                    <span class="badge bg-info text-uppercase">{{ $notification->type ?? 'info' }}</span>
                </div>

                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item d-flex justify-content-between"><span>Created at</span><span>{{ $notification->created_at->format('d M Y H:i') }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Status</span><span>{{ $notification->read_at ? 'Read at '.$notification->read_at->format('d M Y H:i') : 'Unread' }}</span></li>
                    @if($contentType)
                        <li class="list-group-item d-flex justify-content-between"><span>Content type</span><span class="text-capitalize">{{ $contentType }}</span></li>
                    @endif
                    @if($contentId)
                        <li class="list-group-item d-flex justify-content-between"><span>Content ID</span><span>#{{ $contentId }}</span></li>
                    @endif
                </ul>

                <h6 class="mb-2"><i class="fas fa-user me-2"></i>User</h6>
                <div class="p-3 border rounded mb-3">
                    @if($userName || $userEmail)
                        <div class="d-flex align-items-center">
                            <div class="me-3"><i class="fas fa-user-circle fa-2x text-secondary"></i></div>
                            <div>
                                <div class="fw-semibold">{{ $userName ?? 'Unknown User' }}</div>
                                @if($userEmail)
                                    <div class="text-muted">{{ $userEmail }}</div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-muted">User info not available.</div>
                    @endif
                </div>

                <a href="{{ route('admin.submissions.index') }}" class="btn btn-success"><i class="fas fa-external-link-alt me-2"></i>Lanjutkan ke Submissions</a>
            </div>
        </div>
    </div>
</div>
@endsection


