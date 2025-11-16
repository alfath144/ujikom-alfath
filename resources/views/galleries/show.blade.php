@extends('layouts.admin')

@section('title', $gallery->nama)

@section('page-title', 'Detail Gallery')

@section('styles')
<style>
    .gallery-hero {
        position: relative;
        height: 300px;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 30px;
    }
    .gallery-hero img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gallery-hero-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        color: white;
        padding: 30px 20px 20px;
    }
    .gallery-info {
        background: #1a1a1a;
        border: 1px solid #333;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        color: white;
    }
    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-icon {
        width: 40px;
        height: 40px;
        background: #000;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    .info-content h6 {
        margin: 0;
        color: white;
        font-weight: 600;
    }
    .info-content p {
        margin: 0;
        color: #ccc;
    }
    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .photo-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
        background: #1a1a1a;
        border: 1px solid #333;
    }
    .photo-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .photo-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .photo-item:hover .photo-overlay {
            opacity: 1;
        }
        .photo-actions {
            display: flex;
            gap: 10px;
        }
        .photo-info {
            padding: 15px;
        }
        .photo-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: white;
        }
        .photo-date {
            font-size: 0.9rem;
            color: #ccc;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            color: white;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            background: #000;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
        }
        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
        }
        .stat-label {
            color: #ccc;
            font-weight: 500;
        }
        
        /* Comment Styles */
        .comments-list {
            max-height: 500px;
            overflow-y: auto;
        }
        .comment-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        .comment-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        .comment-item .btn-group {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .comment-item:hover .btn-group {
            opacity: 1;
        }
        .comment-item textarea {
            resize: vertical;
            min-height: 60px;
        }
        .alert {
            transition: opacity 0.3s ease;
        }
        
        /* Dark theme for cards */
        .card {
            background: #1a1a1a !important;
            border: 1px solid #333 !important;
            color: white !important;
        }
        .card-header {
            background: #2a2a2a !important;
            border-bottom: 1px solid #333 !important;
            color: white !important;
        }
        .card-body {
            background: #1a1a1a !important;
            color: white !important;
        }
        
        /* Dark theme for body */
        body {
            background: #1a1a1a !important;
            color: white !important;
        }
        
        /* Dark theme for text elements */
        .text-muted {
            color: #ccc !important;
        }
        
        /* Dark theme for badges */
        .badge.bg-light {
            background: #333 !important;
            color: white !important;
        }
    </style>
@endsection

@section('content')
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Gallery Header (no inline cover image) -->
        <div class="gallery-hero bg-dark d-flex align-items-end">
            <div class="w-100 gallery-hero-overlay" style="position: relative; background: transparent; color: inherit;">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <h1 class="mb-2">{{ $gallery->nama }}</h1>
                        @if($gallery->deskripsi)
                            <p class="mb-0">{{ $gallery->deskripsi }}</p>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        @if($gallery->cover_image)
                            <button type="button" class="btn btn-primary" onclick="openCoverFullscreen()">
                                <i class="fas fa-expand me-2"></i>Lihat Cover Fullscreen
                            </button>
                        @endif
                        <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Gallery
                        </a>
                        <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-number">{{ $gallery->fotos->count() }}</div>
                <div class="stat-label">Total Foto</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-folder"></i>
                </div>
                <div class="stat-number">{{ $gallery->kategori->nama ?? 'N/A' }}</div>
                <div class="stat-label">Kategori</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-number">{{ $gallery->uploader_name }}</div>
                <div class="stat-label">Pembuat</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-number">{{ $gallery->created_at->format('d/m/Y') }}</div>
                <div class="stat-label">Dibuat</div>
            </div>
        </div>

        <!-- Gallery Information -->
        <div class="gallery-info">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="mb-3">
                        <i class="fas fa-images me-2"></i>{{ $gallery->nama }}
                    </h2>
            @if($gallery->deskripsi)
                        <p class="text-muted mb-3">{{ $gallery->deskripsi }}</p>
            @endif

                    <!-- Detail Information -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user me-2 text-primary"></i>
                                <span><strong>Dibuat oleh:</strong> {{ $gallery->uploader_name }}</span>
                </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-tags me-2 text-primary"></i>
                                <span><strong>Kategori:</strong> 
                                    <span class="badge bg-primary ms-1">{{ $gallery->kategori->nama ?? 'N/A' }}</span>
                                </span>
                </div>
            </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar me-2 text-primary"></i>
                                <span><strong>Tanggal dibuat:</strong> {{ $gallery->created_at->format('d M Y H:i') }}</span>
                </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                <span><strong>Terakhir diupdate:</strong> {{ $gallery->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
                </div>
            </div>

                <div class="col-md-4 text-end">
                    <div class="d-flex flex-column gap-2">
                        @if($gallery->cover_image)
                            <button class="btn btn-primary" onclick="openCoverFullscreen()">
                                <i class="fas fa-expand me-2"></i>Lihat Cover Fullscreen
                            </button>
                        @endif
                        <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Gallery
                        </a>
                        <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus gallery ini?')">
                                <i class="fas fa-trash me-2"></i>Hapus Gallery
                            </button>
                        </form>
                    </div>
                    </div>
                </div>
        </div>

        <!-- Photos Section -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-images me-2"></i>
                        Foto dalam Gallery
                    </h4>
                    <span class="badge bg-light text-dark fs-6">
                        {{ $gallery->fotos->count() }} foto
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($gallery->fotos->count() > 0)
                    <div class="photo-grid">
                        @foreach($gallery->fotos as $foto)
                            <div class="photo-item">
                                @if($foto->file_path)
                                    <img src="{{ $foto->image_url }}" 
                                         alt="{{ $foto->judul ?? 'Foto' }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <!-- Read-only: remove overlay actions -->
                                
                                <div class="photo-info">
                                    <div class="photo-title">{{ $foto->judul ?? 'Tanpa Judul' }}</div>
                                    <div class="photo-date">{{ $foto->created_at->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada foto</h5>
                        <p class="text-muted">Gallery ini belum memiliki foto</p>
                        <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Foto
                        </a>
                    </div>
                @endif
            </div>
        </div>


    </div>

@endsection

@section('scripts')
<script>
    // Cover fullscreen handlers
    function openCoverFullscreen() {
        const modal = document.getElementById('coverFullscreenModal');
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    function closeCoverFullscreen() {
        const modal = document.getElementById('coverFullscreenModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCoverFullscreen();
        }
    });
</script>

<!-- Simple fullscreen modal for cover image -->
@if($gallery->cover_image)
<div id="coverFullscreenModal" style="display:none; position:fixed; inset:0; z-index:1050; background:rgba(0,0,0,.95);">
    <span onclick="closeCoverFullscreen()" style="position:absolute; top:20px; right:30px; color:#fff; font-size:40px; cursor:pointer">&times;</span>
    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:20px;">
        <img src="{{ $gallery->cover_image_url }}" alt="{{ $gallery->nama }}" style="max-width:95%; max-height:95%; object-fit:contain; border-radius:8px; box-shadow:0 8px 32px rgba(0,0,0,.3);">
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    // Auto-hide success messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const successMessages = document.querySelectorAll('.alert-success');
        successMessages.forEach(function(message) {
            setTimeout(function() {
                message.style.opacity = '0';
                setTimeout(function() {
                    message.remove();
                }, 300);
            }, 5000);
        });
    });
</script>
@endsection 