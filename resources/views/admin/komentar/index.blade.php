@extends('layouts.admin')

@section('title', 'Kelola Komentar')

@section('page-title', 'Kelola Komentar')

@section('styles')
<style>
    .comment-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    .comment-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .comment-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        border: none;
    }
    .comment-type-badge {
        font-size: 0.8rem;
        padding: 4px 8px;
    }
    .comment-content {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin: 10px 0;
        border-left: 4px solid #007bff;
    }
    .comment-meta {
        font-size: 0.9rem;
        color: #666;
    }
    .comment-actions {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .comment-card:hover .comment-actions {
        opacity: 1;
    }
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
    }
    .add-comment-form {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .pagination .page-link {
        color: #667eea;
    }
    .pagination .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
    }
    .btn-filter-content {
        width: 100%;
        text-align: center;
    }
    .content-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    .content-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-color: #667eea;
    }
    .content-card.selected {
        border-color: #667eea;
        background-color: #f8f9ff;
    }
    .content-card.selected .card-title {
        color: #667eea;
        font-weight: bold;
    }
    
    /* Hierarchical Comments Styling */
    .comment-reply-indicator {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-left: 3px solid #2196f3;
        padding: 8px 12px;
        border-radius: 5px;
        margin-bottom: 8px;
    }
    
    .comment-replies-count {
        background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
        border-left: 3px solid #9c27b0;
        padding: 6px 10px;
        border-radius: 5px;
        margin-top: 8px;
    }
    
    .btn-hierarchical {
        transition: all 0.3s ease;
    }
    
    .btn-hierarchical:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    
    .hierarchical-badge {
        font-size: 0.7rem;
        padding: 2px 6px;
    }
</style>
@endsection

@section('content')

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-comments fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->total() }}</h3>
                    <p class="mb-0">Total Komentar</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-image fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->where('foto_id', '!=', null)->count() }}</h3>
                    <p class="mb-0">Komentar Foto</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-folder fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->where('gallery_id', '!=', null)->count() }}</h3>
                    <p class="mb-0">Komentar Gallery</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3 class="mb-1">{{ $komentars->unique('user_id')->count() }}</h3>
                    <p class="mb-0">User Aktif</p>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card comment-card mb-4">
            <div class="card-header comment-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>
                    Filter Komentar
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.komentar.index') }}" id="filterForm">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="user_filter" class="form-label">User</label>
                                <input type="text" class="form-control" id="user_filter" name="user_filter" 
                                       placeholder="Cari berdasarkan nama user" value="{{ request('user_filter') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="type_filter" class="form-label">Tipe</label>
                                <select class="form-select" id="type_filter" name="type_filter" {{ request('content_type') ? 'disabled' : '' }}>
                                    <option value="">Semua Tipe</option>
                                    <option value="foto" {{ request('type_filter') == 'foto' ? 'selected' : '' }}>Foto</option>
                                    <option value="gallery" {{ request('type_filter') == 'gallery' ? 'selected' : '' }}>Gallery</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="status_filter" class="form-label">Status</label>
                                <select class="form-select" id="status_filter" name="status_filter">
                                    <option value="">Semua Status</option>
                                    <option value="active" {{ request('status_filter') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="reported" {{ request('status_filter') == 'reported' ? 'selected' : '' }}>Reported</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="date_filter" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="date_filter" name="date_filter" 
                                       value="{{ request('date_filter') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Filter
                                    </button>
                                    <a href="{{ route('admin.komentar.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="row">
                        <div class="col-12">
                        <div class="mb-3">
                                <button type="button" id="contentFilterBtn" class="btn btn-info btn-filter-content" data-bs-toggle="modal" data-bs-target="#contentFilterModal">
                                    <i id="contentFilterIcon" class="fas fa-th-large me-2"></i>
                                    <span id="contentFilterText">Filter Konten</span>
                                </button>
                            </div>
            </div>
        </div>

                    <!-- Selected Content Preview -->
                    <div id="selected-content-preview" class="row" style="display: none;">
                        <div class="col-12">
                            <div class="text-center mb-3">
                                <h6 class="text-muted">
                                    <i class="fas fa-eye me-2"></i>Konten yang Difilter:
                                </h6>
                        </div>
                            <div class="d-flex justify-content-center">
                                <div id="preview-card" class="card position-relative" style="max-width: 400px;">
                                    <!-- Preview content will be loaded here -->
                                    <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" 
                                            onclick="clearContentFilter()" title="Hapus Filter Konten">
                                        <i class="fas fa-times"></i>
                                    </button>
                        </div>
                    </div>
                </div>
                </div>
            </form>
        </div>
        </div>


        <!-- Comments Table -->
        <div class="card comment-card">
            <div class="card-header comment-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    Daftar Komentar
                </h5>
            </div>
            <div class="card-body">
                @if($komentars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Komentar</th>
                                    <th>Tipe</th>
                                    <th>Target</th>
                                    <th>Status</th>
                                    <th>Likes</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($komentars as $komentar)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">#{{ $komentar->id }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 32px; height: 32px;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong>
                                                        @if($komentar->user)
                                                            {{ $komentar->user->name ?? $komentar->user->nama ?? 'User #' . $komentar->user_id }}
                                                        @else
                                                            User #{{ $komentar->user_id }}
                                                        @endif
                                                    </strong>
                                                    <br>
                                                    <small class="text-muted">ID: {{ $komentar->user_id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="comment-content">
                                                @if($komentar->parent_id)
                                                    <div class="comment-reply-indicator">
                                                        <small class="text-primary">
                                                            <i class="fas fa-reply me-1"></i>
                                                            Balasan untuk komentar #{{ $komentar->parent_id }}
                                                        </small>
                                                    </div>
                                                @endif
                                                <p class="mb-0">{{ Str::limit($komentar->isi, 100) }}</p>
                                                @if($komentar->replies->count() > 0)
                                                    <div class="comment-replies-count">
                                                        <small class="text-purple">
                                                            <i class="fas fa-comments me-1"></i>
                                                            {{ $komentar->replies->count() }} balasan
                                                        </small>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($komentar->foto_id)
                                                <span class="badge bg-info comment-type-badge">
                                                    <i class="fas fa-image me-1"></i>Foto
                                                </span>
                                            @else
                                                <span class="badge bg-warning comment-type-badge">
                                                    <i class="fas fa-folder me-1"></i>Gallery
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($komentar->foto_id)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-image text-info me-2"></i>
                                                    <div>
                                                        <strong>
                                                            @if($komentar->foto)
                                                                {{ $komentar->foto->judul ?? 'Foto #' . $komentar->foto_id }}
                                                            @else
                                                                Foto #{{ $komentar->foto_id }}
                                                            @endif
                                                        </strong>
                                                        <br>
                                                        <small class="text-muted">ID: {{ $komentar->foto_id }}</small>
                                                    </div>
                                                </div>
                                            @elseif($komentar->gallery_id)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-folder text-warning me-2"></i>
                                                    <div>
                                                        <strong>
                                                            @if($komentar->gallery)
                                                                {{ $komentar->gallery->nama ?? 'Gallery #' . $komentar->gallery_id }}
                                                            @else
                                                                Gallery #{{ $komentar->gallery_id }}
                                                            @endif
                                                        </strong>
                                                        <br>
                                                        <small class="text-muted">ID: {{ $komentar->gallery_id }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">No target</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $isReported = \App\Models\Report::where('comment_id', $komentar->id)->where('status','pending')->exists();
                                            @endphp
                                            @if($isReported)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-flag me-1"></i>Reported
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Active
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-heart me-1 text-danger"></i>
                                                <span class="comment-like-count" data-comment-id="{{ $komentar->id }}">{{ \App\Models\Like::where('likeable_id', $komentar->id)->where('likeable_type', \App\Models\Komentar::class)->count() }}</span>
                                            </span>
                                        </td>
                                        <td>
                                                                                         <small class="text-muted">
                                                {{ $komentar->created_at ? $komentar->created_at->format('d/m/Y H:i') : 'N/A' }}
                                             </small>
                                        </td>
                                        <td>
                                            <div class="comment-actions">
                                                @if($komentar->parent_id)
                                                    <button type="button" class="btn btn-sm btn-outline-info me-1 btn-hierarchical" onclick="viewParent({{ $komentar->id }})" title="Lihat Komentar Parent">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </button>
                                                @endif
                                                @if($komentar->replies->count() > 0)
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-hierarchical" onclick="viewReplies({{ $komentar->id }})" title="Lihat Balasan">
                                                        <i class="fas fa-reply"></i>
                                                        <span class="badge bg-primary ms-1 hierarchical-badge">{{ $komentar->replies->count() }}</span>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1 btn-hierarchical" onclick="viewReplies({{ $komentar->id }})" title="Lihat Balasan">
                                                        <i class="fas fa-reply"></i>
                                                    </button>
                                                @endif
                                                @php
                                                    $isReported = \App\Models\Report::where('comment_id', $komentar->id)->where('status','pending')->exists();
                                                @endphp
                                                @if($isReported)
                                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                                            onclick="reviewReport({{ $komentar->id }})"
                                                            title="Review Report">
                                                        <i class="fas fa-flag"></i> Review Report
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteComment({{ $komentar->id }}, '{{ addslashes(Str::limit($komentar->isi, 50)) }}')"
                                                            title="Hapus Komentar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $komentars->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada komentar</h5>
                        <p class="text-muted">Belum ada komentar yang tersedia untuk dikelola.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus komentar ini?</p>
                    <div class="alert alert-warning">
                        <strong>Komentar:</strong> <span id="commentText"></span>
                    </div>
                    <p class="text-danger mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Tindakan ini tidak dapat dibatalkan!
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Filter Modal -->
    <div class="modal fade" id="contentFilterModal" tabindex="-1" aria-labelledby="contentFilterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contentFilterModalLabel">
                        <i class="fas fa-th-large me-2"></i>
                        Filter Komentar Berdasarkan Konten
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Content Type Selection -->
                    <div class="text-center mb-4">
                        <div class="btn-group" role="group" aria-label="Content type selection">
                            <input type="radio" class="btn-check" name="contentType" id="fotoType" value="foto" autocomplete="off">
                            <label class="btn btn-outline-primary" for="fotoType">
                                <i class="fas fa-image me-2"></i>Foto
                            </label>
                            
                            <input type="radio" class="btn-check" name="contentType" id="galleryType" value="gallery" autocomplete="off">
                            <label class="btn btn-outline-warning" for="galleryType">
                                <i class="fas fa-folder me-2"></i>Gallery
                            </label>
                        </div>
                    </div>
                    
                    <!-- Content Cards Container -->
                    <div id="content-cards-container">
                        <!-- Content will be loaded dynamically based on selection -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="button" class="btn btn-primary" onclick="applyContentFilter()">
                        <i class="fas fa-filter me-2"></i>Terapkan Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Data untuk foto dan gallery
    const fotos = @json($fotos);
    const galleries = @json($galleries);
    
    // Function to delete comment
    function deleteComment(commentId, commentText) {
        document.getElementById('commentText').textContent = commentText;
        document.getElementById('deleteForm').action = `/admin/komentar/${commentId}`;
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Function to review report - redirect to reports page with comment highlight
    function reviewReport(commentId) {
        console.log('Reviewing report for comment ID:', commentId);
        // Redirect to reports page with comment tab active and highlight parameter
        const url = `/admin/reports?tab=comment&highlight=${commentId}`;
        console.log('Redirecting to:', url);
        window.location.href = url;
    }

    // View replies for a comment (admin)
    function viewReplies(commentId) {
        const btn = event.currentTarget;
        btn.disabled = true;
        fetch(`/admin/komentar/${commentId}/replies`)
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                if (!data.success) return;
                // Build simple list
                let html = '';
                if (data.replies.length === 0) {
                    html = '<p class="text-muted mb-0">Tidak ada balasan</p>';
                } else {
                    html = '<ul class="list-group">';
                    data.replies.forEach(rep => {
                        html += `
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>${rep.user}</strong>
                                        <small class="text-muted ms-2">${rep.created_at}</small>
                                    </div>
                                    <span class="badge bg-light text-dark"><i class="fas fa-heart me-1 text-danger"></i>${rep.likes_count}</span>
                                </div>
                                <div class="mt-1">${rep.komentar}</div>
                            </li>`;
                    });
                    html += '</ul>';
                }

                // Show in a lightweight modal
                const modalHtml = `
                    <div class="modal fade" id="repliesModal" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="fas fa-reply me-2"></i>Balasan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">${html}</div>
                            </div>
                        </div>
                    </div>`;

                const existing = document.getElementById('repliesModal');
                if (existing) existing.remove();
                document.body.insertAdjacentHTML('beforeend', modalHtml);
                const modal = new bootstrap.Modal(document.getElementById('repliesModal'));
                modal.show();
            })
            .catch(() => { btn.disabled = false; });
    }

    // View parent comment (admin)
    function viewParent(commentId) {
        const btn = event.currentTarget;
        btn.disabled = true;
        fetch(`/admin/komentar/${commentId}/parent`)
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                if (!data.success) {
                    alert('Tidak ada komentar parent ditemukan');
                    return;
                }
                
                const parent = data.parent;
                const html = `
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-arrow-up me-2"></i>Komentar Parent</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong>${parent.user}</strong>
                                    <small class="text-muted ms-2">${parent.created_at}</small>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-heart me-1 text-danger"></i>${parent.likes_count}
                                </span>
                            </div>
                            <div class="comment-content">
                                <p class="mb-0">${parent.komentar}</p>
                            </div>
                        </div>
                    </div>`;

                // Show in a lightweight modal
                const modalHtml = `
                    <div class="modal fade" id="parentModal" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="fas fa-arrow-up me-2"></i>Komentar Parent</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">${html}</div>
                            </div>
                        </div>
                    </div>`;

                const existing = document.getElementById('parentModal');
                if (existing) existing.remove();
                document.body.insertAdjacentHTML('beforeend', modalHtml);
                const modal = new bootstrap.Modal(document.getElementById('parentModal'));
                modal.show();
            })
            .catch(() => { btn.disabled = false; });
    }

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            }, 5000);
        });
        
        // Setup content type selection
        setupContentTypeSelection();
    });

    // Content filter functionality
    let selectedContent = null;

    function setupContentTypeSelection() {
        const fotoType = document.getElementById('fotoType');
        const galleryType = document.getElementById('galleryType');
        
        fotoType.addEventListener('change', function() {
            if (this.checked) {
                loadContentCards('foto');
            }
        });
        
        galleryType.addEventListener('change', function() {
            if (this.checked) {
                loadContentCards('gallery');
            }
        });
    }

    function loadContentCards(type) {
        const container = document.getElementById('content-cards-container');
        let content = '';
        
        if (type === 'foto') {
            content = '<div class="row">';
            fotos.forEach(foto => {
                content += `
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 content-card" data-type="foto" data-id="${foto.id}" style="cursor: pointer;">
                            <div class="position-relative">
                                <img src="${foto.file ? '/storage/' + foto.file : '/images/default-photo.jpg'}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="${foto.judul}" onerror="this.src='/images/default-photo.jpg'">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-primary">
                                        <i class="fas fa-image me-1"></i>Foto
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">${foto.judul}</h6>
                                <p class="card-text text-muted small">${foto.deskripsi ? foto.deskripsi.substring(0, 60) + '...' : 'Tidak ada deskripsi'}</p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>${foto.user ? foto.user.name || foto.user.nama : 'Admin'}
                                    <br>
                                    <i class="fas fa-tag me-1"></i>${foto.kategori ? foto.kategori.nama : 'No Category'}
                                    <br>
                                    <i class="fas fa-calendar me-1"></i>${new Date(foto.created_at).toLocaleDateString('id-ID')}
                                </small>
                            </div>
                        </div>
                    </div>
                `;
            });
            content += '</div>';
        } else if (type === 'gallery') {
            content = '<div class="row">';
            galleries.forEach(gallery => {
                content += `
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 content-card" data-type="gallery" data-id="${gallery.id}" style="cursor: pointer;">
                            <div class="position-relative">
                                <img src="${gallery.cover_image_url || '/images/default-gallery.jpg'}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="${gallery.nama}" onerror="this.src='/images/default-gallery.jpg'">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-warning">
                                        <i class="fas fa-folder me-1"></i>Gallery
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">${gallery.nama}</h6>
                                <p class="card-text text-muted small">${gallery.deskripsi ? gallery.deskripsi.substring(0, 60) + '...' : 'Tidak ada deskripsi'}</p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>${gallery.user ? gallery.user.name || gallery.user.nama : 'Admin'}
                                    <br>
                                    <i class="fas fa-tag me-1"></i>${gallery.kategori ? gallery.kategori.nama : 'No Category'}
                                    <br>
                                    <i class="fas fa-calendar me-1"></i>${new Date(gallery.created_at).toLocaleDateString('id-ID')}
                                </small>
                            </div>
                        </div>
                    </div>
                `;
            });
            content += '</div>';
        }
        
        container.innerHTML = content;
        
        // Add click event listeners to new cards
        const contentCards = container.querySelectorAll('.content-card');
        contentCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove previous selection
                contentCards.forEach(c => c.classList.remove('border-primary', 'border-warning'));
                
                // Add selection to clicked card
                if (type === 'foto') {
                    this.classList.add('border-primary');
                } else {
                    this.classList.add('border-warning');
                }
                
                // Store selected content
                selectedContent = {
                    type: this.dataset.type,
                    id: this.dataset.id
                };
            });
        });
    }

    // Apply content filter
    function applyContentFilter() {
        if (selectedContent) {
            // Show preview card first
            showPreviewCard();
            
            // Update button to "Ganti Konten"
            updateContentFilterButton(true);

            // Get current form data
            const formData = new FormData(document.getElementById('filterForm'));
            
            // Add content filter
            formData.append('content_type', selectedContent.type);
            formData.append('content_id', selectedContent.id);
            
            // Submit form with all filters
            const params = new URLSearchParams(formData);
            window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
        } else {
            alert('Pilih konten terlebih dahulu!');
        }
    }

    // Show preview card
    function showPreviewCard() {
        if (!selectedContent) return;
        
        const previewContainer = document.getElementById('selected-content-preview');
        const previewCard = document.getElementById('preview-card');
        
        let contentData = null;
        if (selectedContent.type === 'foto') {
            contentData = fotos.find(foto => foto.id == selectedContent.id);
        } else if (selectedContent.type === 'gallery') {
            contentData = galleries.find(gallery => gallery.id == selectedContent.id);
        }
        
        if (contentData) {
            let cardContent = '';
            if (selectedContent.type === 'foto') {
                cardContent = `
                    <div class="position-relative">
                        <img src="${contentData.file ? '/storage/' + contentData.file : '/images/default-photo.jpg'}" 
                             class="card-img-top" style="height: 200px; object-fit: cover;" 
                             alt="${contentData.judul}" onerror="this.src='/images/default-photo.jpg'">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-primary">
                                <i class="fas fa-image me-1"></i>Foto
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">${contentData.judul}</h6>
                        <p class="card-text text-muted small">${contentData.deskripsi ? contentData.deskripsi.substring(0, 80) + '...' : 'Tidak ada deskripsi'}</p>
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>${contentData.user ? contentData.user.name || contentData.user.nama : 'Admin'}
                            <br>
                            <i class="fas fa-tag me-1"></i>${contentData.kategori ? contentData.kategori.nama : 'No Category'}
                            <br>
                            <i class="fas fa-calendar me-1"></i>${new Date(contentData.created_at).toLocaleDateString('id-ID')}
                        </small>
                    </div>
                `;
            } else {
                cardContent = `
                    <div class="position-relative">
                        <img src="${contentData.cover_image ? '/storage/' + contentData.cover_image : '/images/default-gallery.jpg'}" 
                             class="card-img-top" style="height: 200px; object-fit: cover;" 
                             alt="${contentData.nama}" onerror="this.src='/images/default-gallery.jpg'">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-warning">
                                <i class="fas fa-folder me-1"></i>Gallery
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">${contentData.nama}</h6>
                        <p class="card-text text-muted small">${contentData.deskripsi ? contentData.deskripsi.substring(0, 80) + '...' : 'Tidak ada deskripsi'}</p>
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>${contentData.user ? contentData.user.name || contentData.user.nama : 'Admin'}
                            <br>
                            <i class="fas fa-tag me-1"></i>${contentData.kategori ? contentData.kategori.nama : 'No Category'}
                            <br>
                            <i class="fas fa-calendar me-1"></i>${new Date(contentData.created_at).toLocaleDateString('id-ID')}
                        </small>
                    </div>
                `;
            }
            
            previewCard.innerHTML = cardContent;
            previewContainer.style.display = 'block';
            
            // Disable type filter when content is selected
            toggleTypeFilter(false);

            // Update button to "Ganti Konten"
            updateContentFilterButton(true);
        }
    }

    // Toggle type filter enable/disable
    function toggleTypeFilter(enable) {
        const typeFilter = document.getElementById('type_filter');
        if (enable) {
            typeFilter.disabled = false;
            typeFilter.classList.remove('text-muted');
        } else {
            typeFilter.disabled = true;
            typeFilter.classList.add('text-muted');
        }
    }

    // Clear content filter
    function clearContentFilter() {
        // Enable type filter when clearing content filter
        toggleTypeFilter(true);
        // Update button back to "Filter Konten"
        updateContentFilterButton(false);
        
        // Get current form data without content filter
        const formData = new FormData(document.getElementById('filterForm'));
        
        // Remove content filter from form data
        formData.delete('content_type');
        formData.delete('content_id');
        
        // Submit form without content filter
        const params = new URLSearchParams(formData);
        window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
    }

    // Check if there's already a content filter applied and show preview
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const contentType = urlParams.get('content_type');
        const contentId = urlParams.get('content_id');
        
        if (contentType && contentId) {
            selectedContent = {
                type: contentType,
                id: contentId
            };
            showPreviewCard();
            // Disable type filter when content is already selected
            toggleTypeFilter(false);
            // Update button to "Ganti Konten"
            updateContentFilterButton(true);
        } else {
            // Enable type filter when no content is selected
            toggleTypeFilter(true);
            updateContentFilterButton(false);
        }
        
        // Handle form submission to preserve content filter
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get current content filter from URL
            const urlParams = new URLSearchParams(window.location.search);
            const contentType = urlParams.get('content_type');
            const contentId = urlParams.get('content_id');
            
            // Create form data
            const formData = new FormData(this);
            
            // Add content filter if exists
            if (contentType && contentId) {
                formData.append('content_type', contentType);
                formData.append('content_id', contentId);
            }
            
            // Submit form with all filters
            const params = new URLSearchParams(formData);
            window.location.href = '{{ route("admin.komentar.index") }}?' + params.toString();
        });
    });

    // Update content filter button label and icon
    function updateContentFilterButton(hasSelection) {
        const btn = document.getElementById('contentFilterBtn');
        const icon = document.getElementById('contentFilterIcon');
        const text = document.getElementById('contentFilterText');
        if (!btn || !icon || !text) return;
        if (hasSelection) {
            btn.classList.remove('btn-info');
            btn.classList.add('btn-success');
            icon.className = 'fas fa-sync-alt me-2';
            text.textContent = 'Ganti Konten';
        } else {
            btn.classList.remove('btn-success');
            btn.classList.add('btn-info');
            icon.className = 'fas fa-th-large me-2';
            text.textContent = 'Filter Konten';
        }
    }
</script>

<style>
.content-card {
    transition: all 0.3s ease;
}

.content-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.content-card.border-primary {
    border: 2px solid #0d6efd !important;
}

.content-card.border-warning {
    border: 2px solid #ffc107 !important;
}

#selected-content-preview {
    margin-top: 20px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

#preview-card {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

#preview-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

#type_filter:disabled {
    background-color: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

#type_filter:disabled option {
    color: #6c757d;
}
</style>
@endsection
