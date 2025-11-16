@extends('layouts.user')

@section('title', 'Detail Foto')
@section('page-title', 'Detail Foto')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.photos') }}">View Contents</a></li>
                <li class="breadcrumb-item"><a href="{{ route('view.fotos') }}">Foto</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($foto->judul, 30) }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Main Photo -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="position-relative">
                        <img src="{{ $foto->image_url }}" class="card-img-top" alt="{{ $foto->judul }}" style="max-height: 600px; object-fit: contain;">
                        <div class="position-absolute top-0 end-0 p-3">
                            <span class="badge bg-primary fs-6">{{ $foto->kategori->judul }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title">{{ $foto->judul }}</h1>
                        <p class="card-text">{{ $foto->deskripsi }}</p>
                        
                        <!-- Interaction Buttons -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <button class="btn btn-outline-danger btn-sm interaction-btn like-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}" 
                                        data-liked="{{ $foto->isLikedBy(auth()->id() ?? 0) ? 1 : 0 }}">
                                    <i class="far fa-heart"></i>
                                    <span class="count">{{ $foto->likes_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-primary btn-sm interaction-btn bookmark-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}"
                                        data-bookmarked="{{ $foto->isBookmarkedBy(auth()->id() ?? 0) ? 1 : 0 }}">
                                    <i class="far fa-bookmark"></i>
                                    <span class="count">{{ $foto->bookmarks_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-success btn-sm interaction-btn share-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}">
                                    <i class="fas fa-share"></i>
                                    <span class="count">{{ $foto->shares_count }}</span>
                                    <span class="loading spinner-border spinner-border-sm" style="display: none;"></span>
                                </button>
                                
                                <button class="btn btn-outline-secondary btn-sm interaction-btn comment-btn" 
                                        data-type="foto" data-id="{{ $foto->id }}">
                                    <i class="fas fa-comment"></i>
                                    <span class="count">{{ $foto->komentar()->count() }}</span>
                                </button>
                            </div>

                            <div class="text-muted">
                                @php
                                    $uploaderName = $foto->user->nama ?? $foto->user->name ?? 'Unknown';
                                    $uploaderRole = $foto->user->role ?? null;
                                @endphp
                                <i class="fas fa-user me-1"></i>{{ $uploaderName }}
                                @if($uploaderRole === 'super_admin')
                                    <span class="badge bg-dark ms-1">Super Admin</span>
                                @elseif($uploaderRole === 'admin')
                                    <span class="badge bg-secondary ms-1">Admin</span>
                                @endif
                                <span class="ms-3">
                                    <i class="fas fa-clock me-1"></i>{{ optional($foto->created_at)->diffForHumans() ?? 'Unknown' }}
                                </span>
                            </div>
                        </div>

                        <!-- Comments hidden on detail: only count is shown above -->
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Photos -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-images me-2"></i>Foto Terkait</h5>
                    </div>
                    <div class="card-body">
                        @if($relatedFotos->count() > 0)
                            <div class="row">
                                @foreach($relatedFotos as $relatedFoto)
                                <div class="col-6 mb-3">
                                    <a href="{{ route('view.foto.detail', $relatedFoto->id) }}" class="text-decoration-none">
                                        <div class="card card-hover">
                                            <img src="{{ $relatedFoto->image_url }}" class="card-img-top" alt="{{ $relatedFoto->judul }}" style="height: 120px; object-fit: cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title small">{{ Str::limit($relatedFoto->judul, 20) }}</h6>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <i class="fas fa-heart me-1"></i>{{ $relatedFoto->likes_count }}
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="fas fa-bookmark me-1"></i>{{ $relatedFoto->bookmarks_count }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted text-center">Tidak ada foto terkait</p>
                        @endif
                    </div>
                </div>

                <!-- Photo Stats -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-danger">{{ $foto->likes_count }}</h4>
                                    <small class="text-muted">Likes</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-primary">{{ $foto->bookmarks_count }}</h4>
                                    <small class="text-muted">Bookmarks</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-success">{{ $foto->shares_count }}</h4>
                                <small class="text-muted">Shares</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/interactions.js') }}"></script>
<script>
    // Initialize interaction system for photo detail
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Photo detail page loaded');
        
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
