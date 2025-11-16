@extends('layouts.user')

@section('title', 'View Foto')
@section('page-title', 'View Foto')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.photos') }}">View Contents</a></li>
                <li class="breadcrumb-item active">Foto</li>
            </ol>
        </nav>

        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">
                <i class="fas fa-image me-3"></i>Koleksi Foto
            </h1>
            @if(isset($kategori))
                <p class="lead text-muted">Foto dalam kategori: <strong>{{ $kategori->judul }}</strong></p>
            @else
                <p class="lead text-muted">Jelajahi koleksi foto terbaik dari SMKN 4</p>
            @endif
        </div>

        <!-- Category Filter -->
        <div class="category-filter mb-4">
            <h4 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Kategori</h4>
            <div class="btn-group flex-wrap" role="group">
                <a href="{{ route('view.fotos') }}" 
                   class="btn {{ !isset($kategori) ? 'btn-light' : 'btn-outline-light' }}">
                    <i class="fas fa-th me-1"></i>Semua
                </a>
                @foreach($kategoris as $kat)
                <a href="{{ route('view.fotos.category', $kat->id) }}" 
                   class="btn {{ (isset($kategori) && $kategori->id == $kat->id) ? 'btn-light' : 'btn-outline-light' }}">
                    <i class="fas fa-tag me-1"></i>{{ $kat->judul }}
                </a>
                @endforeach
            </div>
        </div>

        <!-- Stats Card -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-image fa-2x mb-2"></i>
                    <h3>{{ $fotos->total() }}</h3>
                    <p class="mb-0">Total Foto</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-tags fa-2x mb-2"></i>
                    <h3>{{ $kategoris->count() }}</h3>
                    <p class="mb-0">Kategori</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-heart fa-2x mb-2"></i>
                    <h3>{{ $fotos->sum('likes_count') }}</h3>
                    <p class="mb-0">Total Likes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-bookmark fa-2x mb-2"></i>
                    <h3>{{ $fotos->sum('bookmarks_count') }}</h3>
                    <p class="mb-0">Total Bookmarks</p>
                </div>
            </div>
        </div>

        <!-- Photos Grid -->
        <div class="row" id="fotosGrid">
            @forelse($fotos as $foto)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                <!-- Dropdown Menu - Outside Card -->
                <div class="dropdown-menu-container d-flex justify-content-end mb-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" onclick="togglePrivacy('likes', {{ $foto->id }}, this); return false;">
                                <i class="fas fa-heart me-2"></i><span class="privacy-text" data-type="likes" data-id="{{ $foto->id }}">Hide like counts</span>
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="togglePrivacy('shares', {{ $foto->id }}, this); return false;">
                                <i class="fas fa-share me-2"></i><span class="privacy-text" data-type="shares" data-id="{{ $foto->id }}">Hide share counts</span>
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('fotos.show', $foto->id) }}">
                                <i class="fas fa-info-circle me-2"></i>Details
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('fotos.edit', $foto->id) }}">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="card shadow-sm foto-card" style="height: 350px;">
                    <div class="position-relative">
                        <img src="{{ $foto->image_url }}" 
                             class="card-img-top" 
                             alt="{{ $foto->judul }}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-primary">{{ $foto->kategori->judul }}</span>
                        </div>
                        <div class="position-absolute bottom-0 start-0 m-2">
                            <span class="badge bg-dark">
                                <i class="fas fa-image me-1"></i>1 foto
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1" style="font-size: 0.9rem;">{{ Str::limit($foto->judul, 25) }}</h6>
                        <p class="card-text text-muted small mb-2" style="font-size: 0.75rem;">
                            {{ Str::limit($foto->deskripsi, 50) }}
                        </p>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="fas fa-user me-1"></i>{{ Str::limit($foto->user->name, 15) }}
                            <br>
                            <i class="fas fa-calendar me-1"></i>{{ $foto->created_at->format('d M') }}
                        </small>
                    </div>
                    <!-- Interaction Buttons -->
                    <div class="card-footer p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-danger btn-sm interaction-btn like-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}" 
                                        data-liked="{{ $foto->isLikedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">
                                    <i class="far fa-heart"></i>
                                    <span class="count" data-post-id="{{ $foto->id }}" data-type="likes">{{ $foto->likes_count }}</span>
                                </button>
                                
                                <button type="button" class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}"
                                        data-bookmarked="{{ $foto->isBookmarkedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">
                                    <i class="far fa-bookmark"></i>
                                </button>
                                
                                <button type="button" class="btn btn-outline-success btn-sm interaction-btn share-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">
                                    <i class="fas fa-share"></i>
                                    <span class="count" data-post-id="{{ $foto->id }}" data-type="shares">{{ $foto->shares_count }}</span>
                                </button>
                            </div>
                            
                            <button type="button" class="btn btn-primary btn-sm" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;" onclick="toggleComments({{ $foto->id }}, 'foto')">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-image fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada foto</h5>
                    <p class="text-muted">Foto akan muncul di sini setelah ditambahkan.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($fotos->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $fotos->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Comments Modal -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-labelledby="commentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commentsModalLabel">
                    <i class="fas fa-comments me-2"></i>Komentar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Add Comment Form -->
                <div class="mb-4">
                    <form id="addCommentForm">
                        @csrf
                        <div class="input-group">
                            <textarea name="komentar" id="commentText" class="form-control" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Comments List -->
                <div id="commentsList" class="comments-container">
                    <!-- Comments will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.foto-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.foto-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.interaction-btn {
    border-radius: 20px;
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
    margin: 0 0.1rem;
    transition: all 0.3s ease;
}

.interaction-btn:hover {
    transform: scale(1.1);
}

.interaction-btn.liked {
    background-color: #dc3545;
    color: white;
    border-color: #dc3545;
}

.interaction-btn.bookmarked {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.interaction-btn.shared {
    background-color: #198754;
    color: white;
    border-color: #198754;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Grid arrangement from left to right */
#fotosGrid {
    display: flex;
    flex-wrap: wrap;
    overflow: visible;
}

#fotosGrid > div {
    flex: 0 0 auto;
    overflow: visible;
    width: 100%;
}

@media (min-width: 992px) {
    #fotosGrid > div {
        width: 33.333333%;
        flex: 0 0 33.333333%;
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    #fotosGrid > div {
        width: 50%;
        flex: 0 0 50%;
    }
}

/* Ensure proper spacing */
.foto-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
    width: 100% !important;
    max-width: 100% !important;
}

.foto-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

/* Privacy dropdown styling */
.dropdown-toggle {
    border: none;
    background: transparent;
    color: #6c757d;
    font-size: 1.2rem;
    padding: 0.5rem;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.dropdown-toggle:hover {
    background-color: #f8f9fa;
    color: #495057;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.5rem;
    padding: 0.5rem 0;
}

.dropdown-item {
    padding: 0.5rem 1rem;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #495057;
}

.dropdown-item i {
    width: 20px;
    text-align: center;
}

/* Dropdown menu container styling - Outside Card */
.dropdown-menu-container {
    position: relative;
    z-index: 10;
}

.dropdown-menu-container .dropdown-toggle {
    border: 1px solid #dee2e6;
    background: white;
    color: #6c757d;
    font-size: 0.9rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.dropdown-menu-container .dropdown-toggle:hover {
    background-color: #f8f9fa;
    color: #495057;
    border-color: #adb5bd;
}

.dropdown-menu-container .dropdown {
    position: static;
}

.dropdown-menu-container .dropdown-menu {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.5rem;
    padding: 0.5rem 0;
    min-width: 180px;
    position: absolute;
    top: 100%;
    right: 0;
    z-index: 1050;
    transform: translateY(0);
}

/* Ensure dropdown appears above other cards */
.foto-card {
    position: relative;
    z-index: 1;
}

.foto-card:hover {
    z-index: 2;
}

/* Ensure container doesn't clip dropdown */
.row {
    overflow: visible;
}

.col-lg-4, .col-md-6, .col-sm-12 {
    overflow: visible;
    width: 100%;
}

/* Force Bootstrap columns to use proper width */
#fotosGrid .col-lg-4 {
    width: 33.333333% !important;
    flex: 0 0 33.333333% !important;
}

#fotosGrid .col-md-6 {
    width: 50% !important;
    flex: 0 0 50% !important;
}

#fotosGrid .col-sm-12 {
    width: 100% !important;
    flex: 0 0 100% !important;
}

/* Comments Modal Styling */
.comments-container {
    max-height: 400px;
    overflow-y: auto;
}

.comment-item {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    background: #f8f9fa;
}

.comment-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 10px;
}

.comment-user {
    font-weight: 600;
    color: #495057;
}

.comment-time {
    font-size: 0.8rem;
    color: #6c757d;
}

.comment-content {
    margin-bottom: 10px;
    line-height: 1.5;
}

.comment-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

.comment-like-btn {
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    font-size: 0.9rem;
    transition: color 0.3s;
}

.comment-like-btn:hover {
    color: #dc3545;
}

.comment-like-btn.liked {
    color: #dc3545;
}

.comment-reply-btn {
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    font-size: 0.9rem;
    transition: color 0.3s;
}

.comment-reply-btn:hover {
    color: #0d6efd;
}

.reply-form {
    margin-top: 10px;
    padding: 10px;
    background: white;
    border-radius: 5px;
    border: 1px solid #dee2e6;
}

.reply-item {
    margin-left: 30px;
    margin-top: 10px;
    padding: 10px;
    background: white;
    border-radius: 5px;
    border: 1px solid #dee2e6;
}

.comment-dropdown {
    position: relative;
}

.comment-dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 1000;
    min-width: 150px;
}

.comment-dropdown-item {
    display: block;
    padding: 8px 15px;
    color: #495057;
    text-decoration: none;
    transition: background-color 0.3s;
}

.comment-dropdown-item:hover {
    background-color: #f8f9fa;
    color: #495057;
    text-decoration: none;
}
</style>

<script>
    // Privacy settings per post
    let privacySettings = {};

    // Load privacy settings from localStorage
    function loadPrivacySettings() {
        const saved = localStorage.getItem('privacySettings');
        if (saved) {
            privacySettings = JSON.parse(saved);
        }
        updatePrivacyUI();
    }

    // Save privacy settings to localStorage
    function savePrivacySettings() {
        localStorage.setItem('privacySettings', JSON.stringify(privacySettings));
    }

    // Get privacy setting for specific post and type
    function getPrivacySetting(postId, type) {
        const key = `post_${postId}_${type}`;
        return privacySettings[key] || false; // false = show, true = hide
    }

    // Set privacy setting for specific post and type
    function setPrivacySetting(postId, type, value) {
        const key = `post_${postId}_${type}`;
        privacySettings[key] = value;
        savePrivacySettings();
    }

    // Update privacy UI for specific post
    function updatePrivacyUIForPost(postId) {
        // Update dropdown text for this specific post
        document.querySelectorAll(`[data-id="${postId}"]`).forEach(text => {
            const type = text.getAttribute('data-type');
            if (type === 'likes') {
                text.textContent = getPrivacySetting(postId, 'likes') ? 'Unhide like counts' : 'Hide like counts';
            } else if (type === 'shares') {
                text.textContent = getPrivacySetting(postId, 'shares') ? 'Unhide share counts' : 'Hide share counts';
            }
        });

        // Update counts visibility for this specific post
        document.querySelectorAll(`[data-post-id="${postId}"][data-type="likes"]`).forEach(count => {
            count.style.display = getPrivacySetting(postId, 'likes') ? 'none' : 'inline';
        });
        document.querySelectorAll(`[data-post-id="${postId}"][data-type="shares"]`).forEach(count => {
            count.style.display = getPrivacySetting(postId, 'shares') ? 'none' : 'inline';
        });
    }

    // Update privacy UI for all posts
    function updatePrivacyUI() {
        // Get all unique post IDs
        const postIds = new Set();
        document.querySelectorAll('[data-post-id]').forEach(element => {
            postIds.add(element.getAttribute('data-post-id'));
        });

        // Update UI for each post
        postIds.forEach(postId => {
            updatePrivacyUIForPost(postId);
        });
    }

    // Toggle privacy setting for specific post
    function togglePrivacy(type, postId, element) {
        // Prevent default link behavior
        event.preventDefault();
        
        // Store current scroll position
        const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
        
        const currentValue = getPrivacySetting(postId, type);
        setPrivacySetting(postId, type, !currentValue);
        updatePrivacyUIForPost(postId);
        
        // Close dropdown after selection
        const dropdown = element.closest('.dropdown');
        const dropdownInstance = bootstrap.Dropdown.getInstance(dropdown.querySelector('[data-bs-toggle="dropdown"]'));
        if (dropdownInstance) {
            dropdownInstance.hide();
        }
        
        // Restore scroll position after a brief delay to ensure DOM updates are complete
        setTimeout(() => {
            window.scrollTo(0, scrollPosition);
        }, 10);
    }

    // Comments system
    let currentPostId = null;
    let currentPostType = null;

    // Toggle comments modal
    function toggleComments(postId, postType) {
        currentPostId = postId;
        currentPostType = postType;
        
        // Load comments
        loadComments(postId, postType);
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('commentsModal'));
        modal.show();
    }

    // Load comments
    function loadComments(postId, postType) {
        console.log('Loading comments for:', postType, postId);
        $.get(`/api/comments/${postType}/${postId}`)
            .done(function(response) {
                console.log('Comments response:', response);
                displayComments(response.comments);
            })
            .fail(function(xhr, status, error) {
                console.error('Failed to load comments:', xhr.responseText, status, error);
                let msg = 'Gagal memuat komentar: ' + (error || 'Error');
                try {
                    const j = JSON.parse(xhr.responseText);
                    if (j && (j.message || j.error)) {
                        msg = 'Gagal memuat komentar: ' + (j.message || j.error);
                    }
                } catch(e) {}
                document.getElementById('commentsList').innerHTML = '<p class="text-muted text-center">' + msg + '</p>';
            });
    }

    // Display comments
    function displayComments(comments) {
        const container = document.getElementById('commentsList');
        
        if (comments.length === 0) {
            container.innerHTML = '<p class="text-muted text-center">Belum ada komentar</p>';
            return;
        }

        let html = '';
        comments.forEach(comment => {
            html += `
                <div class="comment-item" data-comment-id="${comment.id}">
                    <div class="comment-header">
                        <div>
                            <span class="comment-user">${comment.user.name}</span>
                            <span class="comment-time">${comment.created_at}</span>
                        </div>
                        <div class="comment-dropdown">
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleCommentDropdown(${comment.id})">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="comment-dropdown-menu" id="dropdown-${comment.id}" style="display: none;">
                                <a href="#" class="comment-dropdown-item" onclick="viewUserProfile(${comment.user.id})">
                                    <i class="fas fa-user me-2"></i>Lihat Profil
                                </a>
                                <a href="#" class="comment-dropdown-item" onclick="reportComment(${comment.id})">
                                    <i class="fas fa-flag me-2"></i>Report
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="comment-content">${comment.komentar}</div>
                    <div class="comment-actions">
                        <button class="comment-like-btn ${comment.is_liked ? 'liked' : ''}" onclick="toggleCommentLike(${comment.id})">
                            <i class="far fa-heart"></i> ${comment.likes_count}
                        </button>
                        <button class="comment-reply-btn" onclick="toggleReplyForm(${comment.id})">
                            <i class="fas fa-reply"></i> Balas
                        </button>
                    </div>
                    <div class="reply-form" id="reply-form-${comment.id}" style="display: none;">
                        <form onsubmit="submitReply(event, ${comment.id})">
                            <div class="input-group">
                                <textarea name="reply" class="form-control" rows="2" placeholder="Tulis balasan..." required></textarea>
                                <button class="btn btn-primary btn-sm" type="submit">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    ${comment.replies ? displayReplies(comment.replies) : ''}
                </div>
            `;
        });
        
        container.innerHTML = html;
    }

    // Display replies
    function displayReplies(replies) {
        if (!replies || replies.length === 0) return '';
        
        let html = '<div class="replies-container">';
        replies.forEach(reply => {
            html += `
                <div class="reply-item">
                    <div class="comment-header">
                        <div>
                            <span class="comment-user">${reply.user.name}</span>
                            <span class="comment-time">${reply.created_at}</span>
                        </div>
                        <div class="comment-dropdown">
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleCommentDropdown(${reply.id})">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="comment-dropdown-menu" id="dropdown-${reply.id}" style="display: none;">
                                <a href="#" class="comment-dropdown-item" onclick="viewUserProfile(${reply.user.id})">
                                    <i class="fas fa-user me-2"></i>Lihat Profil
                                </a>
                                <a href="#" class="comment-dropdown-item" onclick="reportComment(${reply.id})">
                                    <i class="fas fa-flag me-2"></i>Report
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="comment-content">${reply.komentar}</div>
                    <div class="comment-actions">
                        <button class="comment-like-btn ${reply.is_liked ? 'liked' : ''}" onclick="toggleCommentLike(${reply.id})">
                            <i class="far fa-heart"></i> ${reply.likes_count}
                        </button>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        return html;
    }

    // Toggle comment dropdown
    function toggleCommentDropdown(commentId) {
        const dropdown = document.getElementById(`dropdown-${commentId}`);
        const isVisible = dropdown.style.display !== 'none';
        
        // Hide all dropdowns
        document.querySelectorAll('.comment-dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
        
        // Show/hide current dropdown
        dropdown.style.display = isVisible ? 'none' : 'block';
    }

    // Toggle reply form
    function toggleReplyForm(commentId) {
        const form = document.getElementById(`reply-form-${commentId}`);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Submit comment
    document.getElementById('addCommentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('post_id', currentPostId);
        formData.append('post_type', currentPostType);
        
        console.log('Submitting comment:', Object.fromEntries(formData));
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.post('/api/comments/store', Object.fromEntries(formData))
            .done(function(response) {
                console.log('Comment submitted successfully:', response);
                document.getElementById('commentText').value = '';
                loadComments(currentPostId, currentPostType);
            })
            .fail(function(xhr, status, error) {
                console.error('Failed to submit comment:', xhr.responseText, status, error);
                alert('Gagal menambahkan komentar: ' + error);
            });
    });

    // Submit reply
    function submitReply(event, parentId) {
        event.preventDefault();
        
        const formData = new FormData(event.target);
        formData.append('post_id', currentPostId);
        formData.append('post_type', currentPostType);
        formData.append('parent_id', parentId);
        
        $.post('/api/comments/store', Object.fromEntries(formData))
            .done(function(response) {
                event.target.reset();
                document.getElementById(`reply-form-${parentId}`).style.display = 'none';
                loadComments(currentPostId, currentPostType);
            })
            .fail(function() {
                alert('Gagal menambahkan balasan');
            });
    }

    // Toggle comment like
    function toggleCommentLike(commentId) {
        $.post('/api/comments/like', {
            comment_id: commentId
        })
        .done(function(response) {
            loadComments(currentPostId, currentPostType);
        })
        .fail(function() {
            alert('Gagal melakukan like');
        });
    }

    // View user profile
    function viewUserProfile(userId) {
        // Close dropdown
        document.querySelectorAll('.comment-dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
        
        // Redirect to user profile or show modal
        window.open(`/user/profile/${userId}`, '_blank');
    }

    // Report comment
    function reportComment(commentId) {
        // Close dropdown
        document.querySelectorAll('.comment-dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
        
        const reason = prompt('Alasan report:');
        if (reason) {
            $.post('/api/comments/report', {
                comment_id: commentId,
                reason: reason
            })
            .done(function(response) {
                alert('Report berhasil dikirim');
            })
            .fail(function() {
                alert('Gagal mengirim report');
            });
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadPrivacySettings();
    });
</script>
@endsection
