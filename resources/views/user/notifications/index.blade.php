@extends('layouts.user')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0"><i class="fas fa-bell me-2 text-primary"></i>Notifications</h1>
                <p class="text-muted mb-0">Stay updated with your content status</p>
            </div>
            <form method="POST" action="{{ route('user.notifications.readAll') }}">
                @csrf
                <button class="btn btn-outline-secondary"><i class="fas fa-check-circle me-2"></i>Mark all as read</button>
            </form>
        </div>

        @forelse($notifications as $notif)
            <div class="card mb-3 {{ $notif->read_at ? '' : 'border-warning' }}">
                <div class="card-body d-flex">
                    <div class="me-3">
                        @if($notif->type === 'approval')
                            <i class="fas fa-check-circle text-success fa-2x"></i>
                        @elseif($notif->type === 'rejection')
                            <i class="fas fa-times-circle text-danger fa-2x"></i>
                        @else
                            <i class="fas fa-bell text-primary fa-2x"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $notif->title }}</h5>
                        @if($notif->message)
                            <p class="mb-1 text-muted">{!! nl2br(e($notif->message)) !!}</p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $notif->created_at->format('d M Y H:i') }} • {{ $notif->read_at ? 'Read' : 'Unread' }}</small>
                            <div class="btn-group">
                                <a href="{{ route('user.notifications.show', $notif->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('user.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No notifications yet</h5>
                <p class="text-muted">You’ll see updates here when admins review your submissions.</p>
            </div>
        @endforelse

        <div class="d-flex justify-content-center">{{ $notifications->links() }}</div>
    </div>
</div>
@endsection


