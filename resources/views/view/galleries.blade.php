@extends($layout ?? 'layouts.user')

@section('title', 'View Galleries')
@section('page-title', 'View Galleries')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.galleries') }}">View Contents</a></li>
                <li class="breadcrumb-item active">Galleries</li>
            </ol>
        </nav>

        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">
                <i class="fas fa-images me-3"></i>Galleries SMKN 4
            </h1>
            <p class="lead text-muted">Jelajahi koleksi gallery terbaik dari SMKN 4</p>
        </div>

        <!-- Category Filter -->
        <div class="category-filter mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-filter me-2"></i>
                            <h6 class="mb-0">Filter Kategori</h6>
                        </div>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" id="categoryFilter" style="min-width: 200px;" onchange="filterByCategory(this.value)">
                                <option value="all">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ request('category') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sort Filter -->
        <div class="sort-filter mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-sort me-2"></i>
                            <h6 class="mb-0">Urutan Gallery</h6>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-white-50">Filter urutan gallery:</span>
                            <select class="form-select form-select-sm gallery-sort-select" id="sortFilter" style="min-width: 200px;" onchange="filterBySort(this.value)">
                                <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>
                                    Terbaru
                                </option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                    Terlama
                                </option>
                                <option value="top_galleries" {{ request('sort') == 'top_galleries' ? 'selected' : '' }}>
                                    Top Galleries
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-image fa-2x mb-2"></i>
                    <h3>{{ \App\Models\Foto::count() }}</h3>
                    <p class="mb-0">Total Foto</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <i class="fas fa-images fa-2x mb-2"></i>
                    <h3>{{ $galleries->total() }}</h3>
                    <p class="mb-0">Total Gallery</p>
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
                    <h3>{{ $galleries->sum('likes_count') }}</h3>
                    <p class="mb-0">Total Likes</p>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-pills mb-4" id="contentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="{{ route('view.photos') }}">
                    <i class="fas fa-image me-2"></i>Photos ({{ \App\Models\Foto::count() }})
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link active" href="{{ route('view.galleries') }}">
                    <i class="fas fa-images me-2"></i>Galleries ({{ $galleries->total() }})
                </a>
            </li>
        </ul>

        <!-- Galleries Grid -->
        @php
            $currentUserId = null;
            if (Auth::guard('web')->check()) {
                $currentUserId = Auth::guard('web')->id();
            } elseif (Auth::guard('petugas')->check()) {
                $petugasEmail = Auth::guard('petugas')->user()->email ?? null;
                if ($petugasEmail) {
                    $currentUserId = optional(\App\Models\User::where('email', $petugasEmail)->first())->id;
                }
            }
        @endphp
        <div class="row" id="galleriesGrid">
            @forelse($galleries as $gallery)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                <!-- Dropdown Menu - Outside Card -->
                <div class="dropdown-menu-container d-flex justify-content-end mb-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" onclick="togglePrivacy('likes', {{ $gallery->id }}, this); return false;">
                                <i class="fas fa-heart me-2"></i><span class="privacy-text" data-type="likes" data-id="{{ $gallery->id }}">Hide like counts</span>
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="togglePrivacy('shares', {{ $gallery->id }}, this); return false;">
                                <i class="fas fa-share me-2"></i><span class="privacy-text" data-type="shares" data-id="{{ $gallery->id }}">Hide share counts</span>
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            @php
                                $uploaderEmail = optional($gallery->user)->email;
                                $currentEmail = Auth::guard('web')->check() ? Auth::guard('web')->user()->email : (Auth::guard('petugas')->check() ? Auth::guard('petugas')->user()->email : null);
                            @endphp
                            @if($uploaderEmail && $currentEmail && strcasecmp($uploaderEmail, $currentEmail) !== 0)
                            <li><a class="dropdown-item" href="#" onclick="openContentReportModal('gallery', {{ $gallery->id }}); return false;">
                                <i class="fas fa-flag me-2"></i>Report content
                            </a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('view.gallery.detail', $gallery->id) }}">
                                <i class="fas fa-info-circle me-2"></i>Details
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('galleries.edit', $gallery->id) }}">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="card shadow-sm gallery-card" style="height: 350px;">
                    <div class="position-relative">
                        <img src="{{ $gallery->cover_image_url }}" 
                             class="card-img-top" 
                             alt="{{ $gallery->nama }}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-primary">{{ $gallery->kategori->judul }}</span>
                        </div>
                        
                        @if(request('sort') == 'top_galleries')
                            @php
                                $totalInteractions = $gallery->likes_count + $gallery->bookmarks_count + $gallery->shares_count + $gallery->komentar_count;
                            @endphp
                            @if($totalInteractions > 0)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-danger">
                                        <i class="fas fa-fire me-1"></i>{{ $totalInteractions }} interaksi
                                    </span>
                                </div>
                            @endif
                        @endif
                        
                        <div class="position-absolute bottom-0 start-0 m-2">
                            <span class="badge bg-dark">
                                <i class="fas fa-images me-1"></i>{{ $gallery->fotos->count() }} foto
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1" style="font-size: 0.9rem;">{{ Str::limit($gallery->nama, 25) }}</h6>
                        <p class="card-text text-muted small mb-2" style="font-size: 0.75rem;">
                            {{ Str::limit($gallery->deskripsi, 50) }}
                        </p>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="fas fa-user me-1"></i>{{ Str::limit($gallery->uploader_name, 15) }}
                            @if($gallery->uploader_role === 'super_admin')
                                <span class="badge bg-dark ms-1">Super Admin</span>
                            @elseif($gallery->uploader_role === 'admin')
                                <span class="badge bg-secondary ms-1">Admin</span>
                            @endif
                            <br>
                            <i class="fas fa-calendar me-1"></i>{{ $gallery->created_at->format('d M') }}
                        </small>
                    </div>
                    <!-- Interaction Buttons -->
                    <div class="card-footer p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-danger btn-sm interaction-btn like-btn @guest disabled @endguest" 
                                        data-type="gallery" data-id="{{ $gallery->id }}" 
                                        data-liked="{{ $gallery->isLikedBy($currentUserId ?? 0) ? 1 : 0 }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;"
                                        @guest onclick="showLoginAlert(); return false;" @else onclick="handleInteraction(this, 'like')" @endguest>
                                    <i class="far fa-heart"></i>
                                    <span class="count" data-post-id="{{ $gallery->id }}" data-type="likes">{{ $gallery->likes_count }}</span>
                                </button>
                                
                                <button type="button" class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn @guest disabled @endguest" 
                                        data-type="gallery" data-id="{{ $gallery->id }}"
                                        data-bookmarked="{{ $gallery->isBookmarkedBy($currentUserId ?? 0) ? 1 : 0 }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;"
                                        @guest onclick="showLoginAlert(); return false;" @else onclick="handleInteraction(this, 'bookmark')" @endguest>
                                    <i class="far fa-bookmark"></i>
                                </button>
                                
                                <button type="button" class="btn btn-outline-success btn-sm interaction-btn share-btn @guest disabled @endguest" 
                                        data-type="gallery" data-id="{{ $gallery->id }}"
                                        style="font-size: 0.7rem; padding: 0.2rem 0.4rem;"
                                        @guest onclick="showLoginAlert(); return false;" @else onclick="handleInteraction(this, 'share')" @endguest>
                                    <i class="fas fa-share"></i>
                                    <span class="count" data-post-id="{{ $gallery->id }}" data-type="shares">{{ $gallery->shares_count }}</span>
                                </button>
                            </div>
                            
                            <button type="button" class="btn btn-primary btn-sm comment-btn" data-gallery-id="{{ $gallery->id }}" data-gallery-name="{{ $gallery->nama }}" data-gallery-image="{{ $gallery->cover_image_url }}" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;" onclick="toggleComments({{ $gallery->id }}, 'gallery', this)">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada gallery</h5>
                    <p class="text-muted">Gallery akan muncul di sini setelah ditambahkan.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($galleries->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $galleries->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Blur Overlay -->
<div id="commentBlurOverlay" class="comment-blur-overlay"></div>

<!-- Focused Gallery Container (Desktop) -->
<div id="focusedGalleryContainer" class="focused-gallery-container">
    <div class="focused-gallery-card">
        <!-- Gallery content will be moved here dynamically -->
    </div>
</div>

<!-- Comments Panel (Desktop - Right Slide) -->
<div id="commentsPanel" class="comments-panel">
    <div class="comments-header">
        <div class="gallery-preview">
            <img id="commentGalleryImage" src="" alt="Gallery" class="comment-gallery-img">
            <div class="gallery-info">
                <h6 id="commentGalleryTitle">Gallery Title</h6>
                <small class="text-muted">Sedang melihat komentar</small>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-secondary" onclick="closeComments()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="comments-content">
        <div id="commentsList" class="comments-list">
            <!-- Comments will be loaded here -->
        </div>
    </div>
    
    <div class="comments-footer">
        <form id="addCommentForm">
            @csrf
            <div class="comment-input-group">
                <textarea name="komentar" id="commentText" class="form-control comment-textarea" rows="2" placeholder="Tulis komentar Anda..." required></textarea>
                <button class="btn btn-primary comment-submit-btn" type="submit">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Comments Panel Mobile (Bottom Slide) -->
<div id="commentsPanelMobile" class="comments-panel-mobile">
    <div class="mobile-handle"></div>
    
    <div class="mobile-comments-header">
        <div class="mobile-gallery-preview">
            <img id="commentGalleryImageMobile" src="" alt="Gallery" class="mobile-comment-gallery-img">
            <div class="mobile-gallery-info">
                <h6 id="commentGalleryTitleMobile">Gallery Title</h6>
                <small class="text-muted">Komentar</small>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-secondary" onclick="closeComments()">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
    
    <div class="mobile-comments-content">
        <div id="commentsListMobile" class="comments-list">
            <!-- Comments will be loaded here -->
        </div>
    </div>
    
    <div class="mobile-comments-footer">
        <form id="addCommentFormMobile">
            @csrf
            <div class="comment-input-group">
                <textarea name="komentar" id="commentTextMobile" class="form-control comment-textarea" rows="2" placeholder="Tulis komentar Anda..." required></textarea>
                <button class="btn btn-primary comment-submit-btn" type="submit">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</div>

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

.gallery-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}


.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
}

/* Gallery sort select styling */
.gallery-sort-select {
    background-color: rgba(255, 255, 255, 0.9) !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
    color: #495057 !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.gallery-sort-select:focus {
    background-color: rgba(255, 255, 255, 1) !important;
    border-color: rgba(255, 255, 255, 0.6) !important;
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25) !important;
    color: #495057 !important;
}

.gallery-sort-select option {
    background-color: white;
    color: #495057;
    padding: 8px;
}

/* Grid arrangement from left to right */
#galleriesGrid {
    display: flex;
    flex-wrap: wrap;
    overflow: visible;
}

#galleriesGrid > div {
    flex: 0 0 auto;
    overflow: visible;
}

/* Ensure proper spacing */
.gallery-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.gallery-card:hover {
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
.gallery-card {
    position: relative;
    z-index: 1;
}

.gallery-card:hover {
    z-index: 2;
}

/* Ensure container doesn't clip dropdown */
.row {
    overflow: visible;
}

.col-xl-2, .col-lg-3, .col-md-4, .col-sm-6 {
    overflow: visible;
}

/* Blur Overlay */
.comment-blur-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(4px);
    z-index: 990;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.comment-blur-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Focused Gallery Container (Desktop) */
.focused-gallery-container {
    position: fixed;
    top: 50%;
    left: 20%;
    transform: translate(-50%, -50%);
    z-index: 995;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    max-width: 400px;
    width: 100%;
}

.focused-gallery-container.active {
    opacity: 1;
    visibility: visible;
}

.focused-gallery-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    overflow: hidden;
    transform: scale(0.9);
    transition: transform 0.3s ease;
}

.focused-gallery-container.active .focused-gallery-card {
    transform: scale(1);
}

/* Comments Panel (Desktop) */
.comments-panel {
    position: fixed;
    top: 0;
    right: -400px;
    width: 400px;
    height: 100%;
    background: white;
    box-shadow: -5px 0 20px rgba(0,0,0,0.2);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: right 0.3s ease;
}

.comments-panel.active {
    right: 0;
}

.comments-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8f9fa;
}

.gallery-preview {
    display: flex;
    align-items: center;
    gap: 10px;
}

.comment-gallery-img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.gallery-info h6 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
}

.comments-content {
    flex: 1;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.comments-list {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}

.comments-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

.comment-input-group {
    display: flex;
    gap: 10px;
    align-items: end;
}

.comment-textarea {
    flex: 1;
    border-radius: 20px;
    border: 1px solid #dee2e6;
    padding: 10px 15px;
    resize: none;
    font-size: 0.9rem;
}

.comment-submit-btn {
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

/* Comments Panel Mobile */
.comments-panel-mobile {
    position: fixed;
    bottom: -100%;
    left: 0;
    width: 100%;
    height: 85%;
    background: white;
    border-radius: 20px 20px 0 0;
    box-shadow: 0 -5px 20px rgba(0,0,0,0.2);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: bottom 0.3s ease;
}

.comments-panel-mobile.active {
    bottom: 0;
}

.mobile-handle {
    width: 40px;
    height: 4px;
    background: #dee2e6;
    border-radius: 2px;
    margin: 10px auto;
}

.mobile-comments-header {
    padding: 15px 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8f9fa;
}

.mobile-gallery-preview {
    display: flex;
    align-items: center;
    gap: 10px;
}

.mobile-comment-gallery-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 6px;
}

.mobile-gallery-info h6 {
    margin: 0;
    font-size: 0.85rem;
    font-weight: 600;
    color: #333;
}

.mobile-comments-content {
    flex: 1;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.mobile-comments-footer {
    padding: 15px 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

/* Comment Items */
.comment-item {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    background: #f8f9fa;
    transition: all 0.2s ease;
}

.comment-item:hover {
    background: #f1f3f4;
    border-color: #dee2e6;
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.comment-user {
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
}

.comment-time {
    font-size: 0.75rem;
    color: #6c757d;
    margin-left: 8px;
}

.comment-content {
    margin-bottom: 10px;
    line-height: 1.5;
    color: #333;
    font-size: 0.9rem;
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
    font-size: 0.85rem;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 15px;
}

.comment-like-btn:hover {
    color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
}

.comment-like-btn.liked {
    color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
}

.comment-reply-btn {
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 15px;
}

.comment-reply-btn:hover {
    color: #0d6efd;
    background: rgba(13, 110, 253, 0.1);
}

.reply-form {
    margin-top: 15px;
    padding: 15px;
    background: white;
    border-radius: 10px;
    border: 1px solid #dee2e6;
}

.reply-item {
    margin-left: 30px;
    margin-top: 10px;
    padding: 12px;
    background: white;
    border-radius: 10px;
    border: 1px solid #dee2e6;
    border-left: 3px solid #0d6efd;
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
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 1000;
    min-width: 150px;
}

.comment-dropdown-item {
    display: block;
    padding: 10px 15px;
    color: #495057;
    text-decoration: none;
    transition: background-color 0.2s;
    font-size: 0.85rem;
}

.comment-dropdown-item:hover {
    background-color: #f8f9fa;
    color: #495057;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .comments-panel {
        display: none;
    }
    
    .focused-gallery-container {
        display: none;
    }
}

@media (min-width: 769px) {
    .comments-panel-mobile {
        display: none;
    }
}

/* Enhanced Interaction Buttons */
.interaction-btn {
    border-radius: 20px;
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
    margin: 0 0.1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.interaction-btn:hover {
    transform: scale(1.05);
}

.interaction-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.interaction-btn:active::before {
    width: 120%;
    height: 120%;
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

/* Guest Mode Styling */
.interaction-btn.disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

.comment-btn.disabled {
    opacity: 0.6;
    cursor: not-allowed;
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

    // Filter by category function
    function filterByCategory(categoryId) {
        if (categoryId === 'all') {
            window.location.href = '{{ route("view.galleries") }}';
        } else {
            // Filter on the same page with category parameter
            window.location.href = '{{ route("view.galleries") }}?category=' + categoryId;
        }
    }

    // Filter by sort function
    function filterBySort(sort) {
        const currentUrl = new URL(window.location);
        const category = currentUrl.searchParams.get('category');
        
        if (sort === 'newest') {
            currentUrl.searchParams.delete('sort');
        } else {
            currentUrl.searchParams.set('sort', sort);
        }
        
        // Preserve other filters
        if (category) {
            currentUrl.searchParams.set('category', category);
        }
        
        window.location.href = currentUrl.toString();
    }

    // Comments system
    let currentPostId = null;
    let currentPostType = null;
    let currentGalleryCard = null;
    let isCommentsOpen = false;

    // Check if user is authenticated
    function isUserAuthenticated() {
        @auth
            return true;
        @else
            return false;
        @endauth
    }

    // Check if this is the user galleries page
    function isUserGalleriesPage() {
        return window.location.pathname.includes('/user/galleries');
    }

    // Show login alert for guests
    function showLoginAlert() {
        alert('Please login to interact with galleries. Visit /user/galleries after logging in.');
    }

    // Handle interaction buttons (like, bookmark, share, comment)
    function handleInteraction(button, type) {
        if (!isUserAuthenticated()) {
            showLoginAlert();
            return;
        }

        // Handle comment action differently
        if (type === 'comment') {
            const galleryId = button.getAttribute('data-gallery-id') || button.getAttribute('data-id');
            toggleComments(galleryId, 'gallery', button);
            return;
        }

        const galleryId = button.getAttribute('data-id');
        const isActive = button.classList.contains(type + 'd') || button.getAttribute('data-' + type + 'd') === '1';
        
        // Add loading state
        const originalIcon = button.querySelector('i').className;
        button.querySelector('i').className = 'fas fa-spinner fa-spin';
        button.disabled = true;
        
        // Make API call based on type
        let endpoint = '';
        switch(type) {
            case 'like':
                endpoint = '/api/galleries/like';
                break;
            case 'bookmark':
                endpoint = '/api/galleries/bookmark';
                break;
            case 'share':
                endpoint = '/api/galleries/share';
                break;
            default:
                console.warn('Unknown action:', type);
                button.querySelector('i').className = originalIcon;
                button.disabled = false;
                return;
        }
        
        $.post(endpoint, {
            gallery_id: galleryId,
            _token: '{{ csrf_token() }}'
        })
        .done(function(response) {
            // Update button state
            updateButtonState(button, type, !isActive, response);
        })
        .fail(function() {
            alert('Gagal melakukan ' + type);
        })
        .always(function() {
            // Restore original icon and enable button
            button.querySelector('i').className = originalIcon;
            button.disabled = false;
        });
    }

    // Update button state after interaction
    function updateButtonState(button, type, isActive, response) {
        if (type === 'like') {
            if (isActive) {
                button.classList.add('liked');
                button.setAttribute('data-liked', '1');
                button.querySelector('i').className = 'fas fa-heart';
            } else {
                button.classList.remove('liked');
                button.setAttribute('data-liked', '0');
                button.querySelector('i').className = 'far fa-heart';
            }
            // Update count
            const countSpan = button.querySelector('.count');
            if (countSpan && response.count !== undefined) {
                countSpan.textContent = response.count;
            }
        } else if (type === 'bookmark') {
            if (isActive) {
                button.classList.add('bookmarked');
                button.setAttribute('data-bookmarked', '1');
                button.querySelector('i').className = 'fas fa-bookmark';
            } else {
                button.classList.remove('bookmarked');
                button.setAttribute('data-bookmarked', '0');
                button.querySelector('i').className = 'far fa-bookmark';
            }
        } else if (type === 'share') {
            button.classList.add('shared');
            // Update count
            const countSpan = button.querySelector('.count');
            if (countSpan && response.count !== undefined) {
                countSpan.textContent = response.count;
            }
            // Remove shared state after animation
            setTimeout(() => {
                button.classList.remove('shared');
            }, 1000);
        }
    }

    // Toggle comments panel
    function toggleComments(postId, postType, buttonElement) {
        // Check authentication for interaction
        if (!isUserAuthenticated()) {
            showLoginAlert();
            return;
        }

        if (isCommentsOpen && currentPostId === postId) {
            closeComments();
            return;
        }

        currentPostId = postId;
        currentPostType = postType;
        currentGalleryCard = buttonElement.closest('.col-lg-4, .col-md-6, .col-sm-12');
        
        // Get gallery info from button data attributes
        const galleryName = buttonElement.getAttribute('data-gallery-name');
        const galleryImage = buttonElement.getAttribute('data-gallery-image');
        
        // Update gallery preview in both desktop and mobile panels
        document.getElementById('commentGalleryTitle').textContent = galleryName;
        document.getElementById('commentGalleryImage').src = galleryImage;
        document.getElementById('commentGalleryTitleMobile').textContent = galleryName;
        document.getElementById('commentGalleryImageMobile').src = galleryImage;
        
        // Determine if mobile or desktop
        const isMobile = window.innerWidth <= 768;
        
        if (isMobile) {
            openMobileComments();
        } else {
            openDesktopComments();
        }
        
        // Load comments
        loadComments(postId, postType);
        
        isCommentsOpen = true;
    }

    // Open desktop comments with focused gallery
    function openDesktopComments() {
        // Show blur overlay
        document.getElementById('commentBlurOverlay').classList.add('active');
        
        // Move gallery card to focused container
        if (currentGalleryCard) {
            const cardClone = currentGalleryCard.cloneNode(true);
            const focusedContainer = document.querySelector('.focused-gallery-card');
            focusedContainer.innerHTML = '';
            focusedContainer.appendChild(cardClone);
            
            // Remove interaction from cloned card
            const clonedButtons = cardClone.querySelectorAll('button');
            clonedButtons.forEach(btn => {
                btn.style.pointerEvents = 'none';
                btn.style.opacity = '0.7';
            });
        }
        
        // Show focused gallery and comments panel
        setTimeout(() => {
            document.getElementById('focusedGalleryContainer').classList.add('active');
            document.getElementById('commentsPanel').classList.add('active');
        }, 100);
    }

    // Open mobile comments
    function openMobileComments() {
        // Show blur overlay
        document.getElementById('commentBlurOverlay').classList.add('active');
        
        // Show mobile comments panel
        setTimeout(() => {
            document.getElementById('commentsPanelMobile').classList.add('active');
        }, 100);
    }

    // Close comments
    function closeComments() {
        // Hide blur overlay
        document.getElementById('commentBlurOverlay').classList.remove('active');
        
        // Hide desktop panels
        document.getElementById('focusedGalleryContainer').classList.remove('active');
        document.getElementById('commentsPanel').classList.remove('active');
        
        // Hide mobile panel
        document.getElementById('commentsPanelMobile').classList.remove('active');
        
        // Clear focused gallery
        setTimeout(() => {
            document.querySelector('.focused-gallery-card').innerHTML = '';
        }, 300);
        
        currentPostId = null;
        currentPostType = null;
        currentGalleryCard = null;
        isCommentsOpen = false;
    }

    // Close on overlay click
    document.getElementById('commentBlurOverlay').addEventListener('click', closeComments);

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isCommentsOpen) {
            closeComments();
        }
    });

    // Load comments
    function loadComments(postId, postType) {
        console.log('Loading comments for:', postType, postId);
        
        const isMobile = window.innerWidth <= 768;
        const targetContainer = isMobile ? 'commentsListMobile' : 'commentsList';
        
        // Show loading state
        document.getElementById(targetContainer).innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Loading comments...</div>';
        
        $.get(`/api/comments/${postType}/${postId}`)
            .done(function(response) {
                console.log('Comments response:', response);
                displayComments(response.comments, targetContainer);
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
                document.getElementById(targetContainer).innerHTML = '<p class="text-muted text-center py-4">' + msg + '</p>';
            });
    }

    // Display comments
    function displayComments(comments, targetContainer = 'commentsList') {
        const container = document.getElementById(targetContainer);
        
        if (comments.length === 0) {
            container.innerHTML = '<div class="text-center py-4"><i class="fas fa-comments fa-2x text-muted mb-2"></i><p class="text-muted mb-0">Belum ada komentar</p><small class="text-muted">Jadilah yang pertama berkomentar!</small></div>';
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
                                <a href="#" class="comment-dropdown-item" onclick="openReportModal(${comment.id})">
                                    <i class="fas fa-flag me-2"></i>Report
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="comment-content">${comment.komentar}</div>
                    <div class="comment-actions">
                        <button class="comment-like-btn ${comment.is_liked ? 'liked' : ''}" onclick="toggleCommentLike(${comment.id})">
                            <i class="${comment.is_liked ? 'fas' : 'far'} fa-heart"></i> ${comment.likes_count}
                        </button>
                        <button class="comment-reply-btn" onclick="toggleReplyForm(${comment.id})">
                            <i class="fas fa-reply"></i> Balas
                        </button>
                    </div>
                    <div class="reply-form" id="reply-form-${comment.id}" style="display: none;">
                        <form onsubmit="submitReply(event, ${comment.id})">
                            <div class="comment-input-group">
                                <textarea name="reply" class="form-control comment-textarea" rows="2" placeholder="Tulis balasan..." required></textarea>
                                <button class="btn btn-primary comment-submit-btn" type="submit">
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
                                <a href="#" class="comment-dropdown-item" onclick="openReportModal(${reply.id})">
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

    // Submit comment - Desktop
    document.getElementById('addCommentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!isUserAuthenticated()) {
            showLoginAlert();
            return;
        }
        
        const formData = new FormData(this);
        formData.append('post_id', currentPostId);
        formData.append('post_type', currentPostType);
        
        const submitBtn = this.querySelector('.comment-submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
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
            })
            .always(function() {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            });
    });

    // Submit comment - Mobile
    document.getElementById('addCommentFormMobile').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!isUserAuthenticated()) {
            showLoginAlert();
            return;
        }
        
        const formData = new FormData(this);
        formData.append('post_id', currentPostId);
        formData.append('post_type', currentPostType);
        
        const submitBtn = this.querySelector('.comment-submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        console.log('Submitting mobile comment:', Object.fromEntries(formData));
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.post('/api/comments/store', Object.fromEntries(formData))
            .done(function(response) {
                console.log('Mobile comment submitted successfully:', response);
                document.getElementById('commentTextMobile').value = '';
                loadComments(currentPostId, currentPostType);
            })
            .fail(function(xhr, status, error) {
                console.error('Failed to submit mobile comment:', xhr.responseText, status, error);
                alert('Gagal menambahkan komentar: ' + error);
            })
            .always(function() {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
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
        if (!isUserAuthenticated()) {
            showLoginAlert();
            return;
        }
        
        $.post('/api/comments/like', {
            comment_id: commentId,
            _token: '{{ csrf_token() }}'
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

    // Report comment with rich modal (same as view/photos & FYP)
    function openReportModal(commentId) {
        document.querySelectorAll('.comment-dropdown-menu').forEach(menu => { menu.style.display = 'none'; });
        const existing = document.getElementById('commentReportModal');
        if (existing) existing.remove();
        const modalHtml = `
        <div class="modal fade" id="commentReportModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-flag me-2"></i>Laporkan Komentar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3">Pilih alasan yang paling sesuai. Laporanmu akan ditinjau oleh admin.</p>
                        <form id="commentReportForm">
                            <input type="hidden" name="comment_id" value="${commentId}">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r1" value="spam" checked>
                                    <label class="form-check-label" for="r1">Spam atau iklan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r2" value="hate_speech">
                                    <label class="form-check-label" for="r2">Ujaran kebencian / SARA</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r3" value="harassment">
                                    <label class="form-check-label" for="r3">Pelecehan atau perundungan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r4" value="sexual_content">
                                    <label class="form-check-label" for="r4">Konten seksual / tidak pantas</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r5" value="violence">
                                    <label class="form-check-label" for="r5">Kekerasan atau ancaman</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="reason" id="r6" value="other">
                                    <label class="form-check-label" for="r6">Lainnya</label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Keterangan (opsional)</label>
                                <textarea name="details" class="form-control" rows="3" placeholder="Jelaskan detail laporan (opsional)"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" id="submitCommentReportBtn">Kirim Laporan</button>
                    </div>
                </div>
            </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('commentReportModal'));
        modal.show();
        document.getElementById('submitCommentReportBtn').onclick = function() {
            const form = document.getElementById('commentReportForm');
            const formData = new FormData(form);
            fetch('/api/comments/report', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('Laporan dikirim. Terima kasih.');
                    bootstrap.Modal.getInstance(document.getElementById('commentReportModal')).hide();
                    document.getElementById('commentReportModal').remove();
                } else {
                    alert(data.message || 'Gagal mengirim laporan');
                }
            })
            .catch(() => alert('Gagal mengirim laporan'));
        };
    }

    function openContentReportModal(type, id) {
        const existing = document.getElementById('contentReportModal');
        if (existing) existing.remove();
        const modalHtml = `
        <div class="modal fade" id="contentReportModal" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-flag me-2"></i>Laporkan Konten</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <p class="text-muted mb-2">Pilih alasan yang paling sesuai. Laporanmu akan ditinjau oleh admin.</p>
                <form id="contentReportForm">
                  <input type="hidden" name="type" value="${type}">
                  <input type="hidden" name="id" value="${id}">
                  <div class="mb-2">
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_spam" value="spam" checked><label class="form-check-label" for="cr_spam">Spam atau iklan</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_hate" value="hate_speech"><label class="form-check-label" for="cr_hate">Ujaran kebencian / SARA</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_harass" value="harassment"><label class="form-check-label" for="cr_harass">Pelecehan atau perundungan</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_sex" value="sexual_content"><label class="form-check-label" for="cr_sex">Konten seksual / tidak pantas</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_violence" value="violence"><label class="form-check-label" for="cr_violence">Kekerasan atau ancaman</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="reason" id="cr_other" value="other"><label class="form-check-label" for="cr_other">Lainnya</label></div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Keterangan (opsional)</label>
                    <textarea name="details" class="form-control" rows="3" placeholder="Jelaskan detail laporan (opsional)"></textarea>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="submitContentReport()"><i class="fas fa-flag me-1"></i>Kirim</button>
              </div>
            </div>
          </div>
        </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        new bootstrap.Modal(document.getElementById('contentReportModal')).show();
    }

    function submitContentReport() {
        const form = document.getElementById('contentReportForm');
        const fd = new FormData(form);
        fetch('{{ route('admin.fyp.report') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: new URLSearchParams(Array.from(fd.entries()))
        }).then(r=>r.json()).then(res=>{
            if (res.error) { alert(res.error); return; }
            alert('Report terkirim');
            const modalEl = document.getElementById('contentReportModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
        }).catch(()=> alert('Gagal mengirim report'));
    }

    // Handle window resize to switch between mobile and desktop comment panels
    window.addEventListener('resize', function() {
        if (isCommentsOpen) {
            const isMobile = window.innerWidth <= 768;
            const desktopPanel = document.getElementById('commentsPanel');
            const mobilePanel = document.getElementById('commentsPanelMobile');
            
            if (isMobile && desktopPanel.classList.contains('active')) {
                // Switch from desktop to mobile
                desktopPanel.classList.remove('active');
                document.getElementById('focusedGalleryContainer').classList.remove('active');
                setTimeout(() => {
                    mobilePanel.classList.add('active');
                }, 100);
                
                // Copy comments to mobile container
                const desktopComments = document.getElementById('commentsList').innerHTML;
                document.getElementById('commentsListMobile').innerHTML = desktopComments;
            } else if (!isMobile && mobilePanel.classList.contains('active')) {
                // Switch from mobile to desktop
                mobilePanel.classList.remove('active');
                setTimeout(() => {
                    desktopPanel.classList.add('active');
                    document.getElementById('focusedGalleryContainer').classList.add('active');
                }, 100);
                
                // Copy comments to desktop container
                const mobileComments = document.getElementById('commentsListMobile').innerHTML;
                document.getElementById('commentsList').innerHTML = mobileComments;
                
                // Recreate focused gallery
                if (currentGalleryCard) {
                    const cardClone = currentGalleryCard.cloneNode(true);
                    const focusedContainer = document.querySelector('.focused-gallery-card');
                    focusedContainer.innerHTML = '';
                    focusedContainer.appendChild(cardClone);
                    
                    // Remove interaction from cloned card
                    const clonedButtons = cardClone.querySelectorAll('button');
                    clonedButtons.forEach(btn => {
                        btn.style.pointerEvents = 'none';
                        btn.style.opacity = '0.7';
                    });
                }
            }
        }
    });

    // Override Global Interaction System's comment handling
    // Intercept comment button clicks before the global system handles them
    document.addEventListener('click', function(e) {
        const commentBtn = e.target.closest('.comment-btn, [data-action="comment"], .gallery-comment-btn');
        
        if (commentBtn) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            console.log('📝 Intercepted comment button click:', commentBtn);
            
            // Get gallery ID from various possible attributes
            const galleryId = commentBtn.getAttribute('data-gallery-id') || 
                             commentBtn.getAttribute('data-id') || 
                             commentBtn.closest('[data-gallery-id]')?.getAttribute('data-gallery-id');
            
            if (galleryId) {
                // Get gallery info
                const galleryName = commentBtn.getAttribute('data-gallery-name') || 
                                  commentBtn.closest('.gallery-card')?.querySelector('.card-title')?.textContent || 
                                  'Gallery';
                
                const galleryImage = commentBtn.getAttribute('data-gallery-image') || 
                                   commentBtn.closest('.gallery-card')?.querySelector('img')?.src || 
                                   '';
                
                console.log('🎯 Opening comment system for gallery:', galleryId);
                
                // Set attributes if missing
                if (!commentBtn.getAttribute('data-gallery-name')) {
                    commentBtn.setAttribute('data-gallery-name', galleryName);
                }
                if (!commentBtn.getAttribute('data-gallery-image')) {
                    commentBtn.setAttribute('data-gallery-image', galleryImage);
                }
                
                toggleComments(galleryId, 'gallery', commentBtn);
            } else {
                console.error('❌ No gallery ID found for comment button');
            }
            
            return false;
        }
    }, true); // Use capture phase to intercept before other listeners

    // Listen for Global Interaction System events
    window.addEventListener('fyp-comments-open', function(event) {
        const { type, id } = event.detail;
        console.log('📡 Received fyp-comments-open event:', { type, id });
        
        // Find the comment button for this gallery
        const commentBtn = document.querySelector(`[data-id="${id}"].comment-btn, [data-gallery-id="${id}"]`);
        if (commentBtn) {
            toggleComments(id, type === 'photo' ? 'foto' : 'gallery', commentBtn);
        }
    });

    // Override Global Interaction System's handleComment method with retry
    function overrideGlobalInteractionSystem() {
        if (window.GlobalInteractionSystem) {
            const originalHandleComment = window.GlobalInteractionSystem.handleComment.bind(window.GlobalInteractionSystem);
            window.GlobalInteractionSystem.handleComment = function(type, id) {
                console.log('🔄 GlobalInteractionSystem.handleComment called:', { type, id });
                
                // Check if we're on the galleries page
                if (window.location.pathname.includes('/galleries')) {
                    console.log('🎯 On galleries page, using custom comment system');
                    
                    // Find the comment button and trigger our system
                    const commentBtn = document.querySelector(`[data-id="${id}"].comment-btn, [data-gallery-id="${id}"]`);
                    if (commentBtn) {
                        const galleryName = commentBtn.getAttribute('data-gallery-name') || 
                                          commentBtn.closest('.gallery-card')?.querySelector('.card-title')?.textContent || 
                                          'Gallery';
                        
                        const galleryImage = commentBtn.getAttribute('data-gallery-image') || 
                                           commentBtn.closest('.gallery-card')?.querySelector('img')?.src || 
                                           '';
                        
                        if (!commentBtn.getAttribute('data-gallery-name')) {
                            commentBtn.setAttribute('data-gallery-name', galleryName);
                        }
                        if (!commentBtn.getAttribute('data-gallery-image')) {
                            commentBtn.setAttribute('data-gallery-image', galleryImage);
                        }
                        
                        toggleComments(id, type === 'foto' ? 'foto' : 'gallery', commentBtn);
                        return;
                    }
                }
                
                // Fall back to original behavior for other pages
                originalHandleComment(type, id);
            };
            
            console.log('🔧 Successfully overrode GlobalInteractionSystem.handleComment for galleries page');
            return true;
        }
        return false;
    }
    
    // Try to override immediately
    if (!overrideGlobalInteractionSystem()) {
        // If not available, try again in 100ms
        setTimeout(() => {
            if (!overrideGlobalInteractionSystem()) {
                // If still not available, try again in 500ms
                setTimeout(overrideGlobalInteractionSystem, 500);
            }
        }, 100);
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadPrivacySettings();
        
        // Add smooth scrolling to comments list
        const commentsList = document.getElementById('commentsList');
        const commentsListMobile = document.getElementById('commentsListMobile');
        
        [commentsList, commentsListMobile].forEach(list => {
            if (list) {
                list.style.scrollBehavior = 'smooth';
            }
        });
        
        console.log('🚀 Gallery comment system initialized with Global Interaction System integration');
    });
</script>
@endsection