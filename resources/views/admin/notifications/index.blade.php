@extends('layouts.admin')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0"><i class="fas fa-bell me-2 text-primary"></i>Admin Notifications</h1>
                <p class="text-muted mb-0">Update upload pengguna yang menunggu persetujuan</p>
            </div>
            <form method="POST" action="{{ route('admin.notifications.readAll') }}">
                @csrf
                <button class="btn btn-outline-secondary"><i class="fas fa-check-circle me-2"></i>Mark all as read</button>
            </form>
        </div>

        @forelse($notifications as $notif)
            <div class="card mb-3 {{ $notif->read_at ? '' : 'border-warning' }}">
                <div class="card-body d-flex">
                    <div class="me-3">
                        <i class="fas fa-upload text-info fa-2x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $notif->title }}</h5>
                        @if($notif->message)
                            <p class="mb-1 text-muted">{!! nl2br(e($notif->message)) !!}</p>
                        @endif
                        <small class="text-muted">{{ $notif->created_at->format('d M Y H:i') }} • {{ $notif->read_at ? 'Read' : 'Unread' }}</small>
                    </div>
                    <div class="ms-3 d-flex align-items-center gap-2">
                        <a href="{{ route('admin.notifications.show', $notif->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.submissions.index') }}" class="btn btn-sm btn-outline-success" title="Lanjutkan ke Submissions">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <form action="{{ route('admin.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada notifikasi</h5>
                <p class="text-muted">Notifikasi akan muncul jika ada upload baru dari user.</p>
            </div>
        @endforelse

        <div class="d-flex justify-content-center">{{ $notifications->links() }}</div>
    </div>
</div>
@endsection


