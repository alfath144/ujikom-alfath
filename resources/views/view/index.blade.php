@extends('layouts.user')

@section('title', 'View Contents')
@section('page-title', 'View Contents')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">s
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">View Contents</li>
            </ol>
        </nav>

        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">
                <i class="fas fa-camera me-3"></i>Gallery SMKN 4
            </h1>
            <p class="lead text-muted">Jelajahi koleksi foto dan gallery terbaik dari SMKN 4</p>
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

        <!-- Stats Cards -->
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
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3>{{ $fotos->pluck('user_id')->unique()->count() + $galleries->pluck('user_id')->unique()->count() }}</h3>
                    <p class="mb-0">Kontributor</p>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-pills mb-4" id="contentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="fotos-tab" data-bs-toggle="pill" data-bs-target="#fotos" type="button" role="tab">
                    <i class="fas fa-image me-2"></i>Foto Terbaru ({{ $fotos->total() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="galleries-tab" data-bs-toggle="pill" data-bs-target="#galleries" type="button" role="tab">
                    <i class="fas fa-images me-2"></i>Gallery Terbaru ({{ $galleries->total() }})
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="contentTabsContent">
            <!-- Fotos Tab -->
            <div class="tab-pane fade show active" id="fotos" role="tabpanel">
                @if($fotos->count() > 0)
                    <div class="row">
                        @foreach($fotos as $foto)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card card-hover h-100">
                                <div class="position-relative">
                                    <img src="{{ $foto->image_url }}" class="card-img-top" alt="{{ $foto->judul }}" style="height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <span class="badge bg-primary">{{ $foto->kategori->judul }}</span>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ Str::limit($foto->judul, 30) }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($foto->deskripsi, 80) }}</p>
                                    
                                    <!-- Interaction Buttons -->
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-outline-danger btn-sm interaction-btn like-btn" 
                                                    data-action="like" data-type="foto" data-id="{{ $foto->id }}" 
                                                    data-liked="{{ $foto->isLikedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                                    {{ $foto->isLikedBy(auth()->id() ?? 0) ? 'class=active' : '' }}>
                                                <i class="{{ $foto->isLikedBy(auth()->id() ?? 0) ? 'fas' : 'far' }} fa-heart"></i>
                                                <span class="count">{{ $foto->likes_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn" 
                                                    data-action="bookmark" data-type="foto" data-id="{{ $foto->id }}"
                                                    data-bookmarked="{{ $foto->isBookmarkedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                                    data-is-uploader="{{ auth()->id() == $foto->user_id ? 'true' : 'false' }}"
                                                    data-is-admin="{{ auth()->user() && (auth()->user()->role == 'admin' || auth()->user()->role == 'super_admin') ? 'true' : 'false' }}"
                                                    {{ $foto->isBookmarkedBy(auth()->id() ?? 0) ? 'class=active' : '' }}>
                                                <i class="{{ $foto->isBookmarkedBy(auth()->id() ?? 0) ? 'fas' : 'far' }} fa-bookmark"></i>
                                                <span class="count" {{ !(auth()->id() == $foto->user_id || (auth()->user() && (auth()->user()->role == 'admin' || auth()->user()->role == 'super_admin'))) ? 'style="display:none"' : '' }}>{{ $foto->bookmarks_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-success btn-sm interaction-btn share-btn" 
                                                    data-action="share" data-type="foto" data-id="{{ $foto->id }}">
                                                <i class="fas fa-share"></i>
                                                <span class="count">{{ $foto->shares_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-secondary btn-sm interaction-btn comment-btn" 
                                                    data-action="comment" data-type="foto" data-id="{{ $foto->id }}">
                                                <i class="fas fa-comment"></i>
                                                <span class="count">{{ $foto->komentar()->count() }}</span>
                                            </button>
                                        </div>
                                        
                                        <a href="{{ route('view.foto.detail', $foto->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Lihat
                                        </a>
                                    </div>
                                </div>
                                <div class="card-footer text-muted small">
                                    <i class="fas fa-user me-1"></i>{{ $foto->uploader_name }}
                                    <span class="float-end">
                                        <i class="fas fa-clock me-1"></i>{{ $foto->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $fotos->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum ada foto</h4>
                        <p class="text-muted">Foto akan muncul di sini setelah admin menambahkannya.</p>
                    </div>
                @endif
            </div>

            <!-- Galleries Tab -->
            <div class="tab-pane fade" id="galleries" role="tabpanel">
                @if($galleries->count() > 0)
                    <div class="row">
                        @foreach($galleries as $gallery)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card card-hover h-100">
                                <div class="position-relative">
                                    <img src="{{ $gallery->cover_image_url }}" class="card-img-top" alt="{{ $gallery->nama }}" style="height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <span class="badge bg-primary">{{ $gallery->kategori->judul }}</span>
                                    </div>
                                    <div class="position-absolute bottom-0 start-0 p-2">
                                        <span class="badge bg-dark">
                                            <i class="fas fa-images me-1"></i>{{ $gallery->jumlah_foto }} foto
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ Str::limit($gallery->nama, 30) }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($gallery->deskripsi, 80) }}</p>
                                    
                                    <!-- Interaction Buttons -->
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-outline-danger btn-sm interaction-btn like-btn" 
                                                    data-action="like" data-type="gallery" data-id="{{ $gallery->id }}" 
                                                    data-liked="{{ $gallery->isLikedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                                    {{ $gallery->isLikedBy(auth()->id() ?? 0) ? 'class=active' : '' }}>
                                                <i class="{{ $gallery->isLikedBy(auth()->id() ?? 0) ? 'fas' : 'far' }} fa-heart"></i>
                                                <span class="count">{{ $gallery->likes_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn" 
                                                    data-action="bookmark" data-type="gallery" data-id="{{ $gallery->id }}"
                                                    data-bookmarked="{{ $gallery->isBookmarkedBy(auth()->id() ?? 0) ? 1 : 0 }}"
                                                    data-is-uploader="{{ auth()->id() == $gallery->user_id ? 'true' : 'false' }}"
                                                    data-is-admin="{{ auth()->user() && (auth()->user()->role == 'admin' || auth()->user()->role == 'super_admin') ? 'true' : 'false' }}"
                                                    {{ $gallery->isBookmarkedBy(auth()->id() ?? 0) ? 'class=active' : '' }}>
                                                <i class="{{ $gallery->isBookmarkedBy(auth()->id() ?? 0) ? 'fas' : 'far' }} fa-bookmark"></i>
                                                <span class="count" {{ !(auth()->id() == $gallery->user_id || (auth()->user() && (auth()->user()->role == 'admin' || auth()->user()->role == 'super_admin'))) ? 'style="display:none"' : '' }}>{{ $gallery->bookmarks_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-success btn-sm interaction-btn share-btn" 
                                                    data-action="share" data-type="gallery" data-id="{{ $gallery->id }}">
                                                <i class="fas fa-share"></i>
                                                <span class="count">{{ $gallery->shares_count }}</span>
                                            </button>
                                            
                                            <button type="button" class="btn btn-outline-secondary btn-sm interaction-btn comment-btn" 
                                                    data-action="comment" data-type="gallery" data-id="{{ $gallery->id }}">
                                                <i class="fas fa-comment"></i>
                                                <span class="count">{{ $gallery->komentar()->count() }}</span>
                                            </button>
                                        </div>
                                        
                                        <a href="{{ route('view.gallery.detail', $gallery->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>Lihat
                                        </a>
                                    </div>
                                </div>
                                <div class="card-footer text-muted small">
                                    <i class="fas fa-user me-1"></i>{{ $gallery->uploader_name }}
                                    <span class="float-end">
                                        <i class="fas fa-clock me-1"></i>{{ $gallery->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $galleries->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum ada gallery</h4>
                        <p class="text-muted">Gallery akan muncul di sini setelah admin menambahkannya.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/interactions.js') }}"></script>
<style>
    /* Ensure controls and dropdowns are not clipped */
    .row { overflow: visible; }
    .col-lg-3, .col-md-4, .col-sm-6 { overflow: visible; }

    .card.card-hover { overflow: visible; }
    .card.card-hover .card-body { display: flex; flex-direction: column; }
    .card.card-hover .card-body .mt-auto { margin-top: auto; }

    /* Keep interaction buttons on one line and visible */
    .card.card-hover .btn-group { white-space: nowrap; }
    .card.card-hover .btn { overflow: visible; }
</style>
<script>
    // Initialize interaction system for view index
    document.addEventListener('DOMContentLoaded', function() {
        console.log('View index page loaded');
        
        // Initialize interaction system
        if (window.InteractionManager) {
            window.InteractionManager.init();
        }
        
        // Load initial states for all content
        setTimeout(() => {
            if (window.InteractionManager) {
                window.InteractionManager.loadInitialStates();
            }
        }, 1000);
    });
    
    // Filter by category function
    function filterByCategory(categoryId) {
        if (categoryId === 'all') {
            window.location.href = '{{ route("view.index") }}';
        } else {
            // Filter on the same page with category parameter
            window.location.href = '{{ route("view.index") }}?category=' + categoryId;
        }
    }
</script>
@endsection
