@extends('layouts.user')

@section('title', 'Detail Gallery')
@section('page-title', 'Detail Gallery')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.galleries') }}">View Contents</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.galleries') }}">Gallery</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($gallery->nama, 30) }}</li>
            </ol>
        </nav>

        <!-- Gallery Header -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="card-title">{{ $gallery->nama }}</h1>
                        <p class="card-text">{{ $gallery->deskripsi }}</p>
                        
                        <!-- Interaction Buttons -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="d-flex align-items-center me-3 gap-3">
                                <button class="btn btn-outline-danger btn-sm interaction-btn like-btn" 
                                        data-type="gallery" data-id="{{ $gallery->id }}" 
                                        data-liked="{{ $gallery->isLikedBy(auth()->id() ?? 0) ? 1 : 0 }}">
                                    <i class="far fa-heart"></i>
                                    <span class="count">{{ $gallery->likes_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn" 
                                        data-type="gallery" data-id="{{ $gallery->id }}"
                                        data-bookmarked="{{ $gallery->isBookmarkedBy(auth()->id() ?? 0) ? 1 : 0 }}">
                                    <i class="far fa-bookmark"></i>
                                    <span class="count">{{ $gallery->bookmarks_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-success btn-sm interaction-btn share-btn" 
                                        data-type="gallery" data-id="{{ $gallery->id }}">
                                    <i class="fas fa-share"></i>
                                    <span class="count">{{ $gallery->shares_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-secondary btn-sm interaction-btn comment-btn" 
                                        data-type="gallery" data-id="{{ $gallery->id }}">
                                    <i class="fas fa-comment"></i>
                                    <span class="count">{{ $gallery->komentar()->count() }}</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $gallery->uploader_name }}
                            @if($gallery->uploader_role === 'super_admin')
                                <span class="badge bg-dark ms-1">Super Admin</span>
                            @elseif($gallery->uploader_role === 'admin')
                                <span class="badge bg-secondary ms-1">Admin</span>
                            @endif
                            <span class="ms-3">
                                <i class="fas fa-clock me-1"></i>{{ $gallery->created_at->diffForHumans() }}
                            </span>
                            <span class="ms-3">
                                <i class="fas fa-images me-1"></i>{{ $gallery->jumlah_foto }} foto
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-danger">{{ $gallery->likes_count }}</h4>
                                    <small class="text-muted">Likes</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-primary">{{ $gallery->bookmarks_count }}</h4>
                                    <small class="text-muted">Bookmarks</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-success">{{ $gallery->shares_count }}</h4>
                                <small class="text-muted">Shares</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photos Grid -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-images me-2"></i>Foto dalam Gallery ({{ $gallery->fotos->count() }})</h5>
            </div>
            <div class="card-body">
                @if($gallery->fotos->count() > 0)
                    <div class="row">
                        @foreach($gallery->fotos as $foto)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card card-hover h-100">
                                <div class="position-relative">
                                    <img src="{{ $foto->image_url }}" class="card-img-top" alt="{{ $foto->judul }}" style="height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <span class="badge bg-primary">{{ $foto->kategori->judul }}</span>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ Str::limit($foto->judul, 30) }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($foto->deskripsi, 60) }}</p>
                                    
                                    <!-- View Button Only for Individual Photos in Gallery Detail -->
                                    <div class="d-flex justify-content-center align-items-center mt-auto">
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
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Gallery kosong</h4>
                        <p class="text-muted">Belum ada foto dalam gallery ini.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Comments hidden on detail: only count is shown above -->

        <!-- Related Galleries -->
        @if($relatedGalleries->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-images me-2"></i>Gallery Terkait</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($relatedGalleries as $relatedGallery)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <a href="{{ route('view.gallery.detail', $relatedGallery->id) }}" class="text-decoration-none">
                            <div class="card card-hover">
                                <img src="{{ $relatedGallery->cover_image_url }}" class="card-img-top" alt="{{ $relatedGallery->nama }}" style="height: 150px; object-fit: cover;">
                                <div class="card-body p-2">
                                    <h6 class="card-title small">{{ Str::limit($relatedGallery->nama, 20) }}</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-images me-1"></i>{{ $relatedGallery->jumlah_foto }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-heart me-1"></i>{{ $relatedGallery->likes_count }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/interactions.js') }}"></script>
<script>
    // Initialize interaction system for gallery detail
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Gallery detail page loaded');
        
        // Initialize interaction system
        if (window.InteractionManager) {
            window.InteractionManager.init();
        }
        
        // Load initial states for this content
        setTimeout(() => {
            if (window.InteractionManager) {
                window.InteractionManager.loadInitialStates();
            }
        }, 1000);
    });
</script>
@endsection
