@extends('layouts.admin')

@section('title', 'Manage Galleries')

@section('page-title', 'Manage Galleries')

@section('styles')
<style>
/* Modern Ocean Theme - Galleries Admin */
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.modern-page-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
}

.page-title {
    background: linear-gradient(135deg, #00bcd4, #87ceeb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    text-shadow: none;
}

.modern-gallery-container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
}

/* Modern Gallery Cards */
.modern-gallery-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 0;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
    overflow: hidden;
}

.modern-gallery-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(31, 38, 135, 0.4);
    border-color: rgba(0, 188, 212, 0.5);
}

/* Photo Preview Grid */
.photo-preview-container {
    position: relative;
    height: 250px;
    overflow: hidden;
    border-radius: 20px 20px 0 0;
}

.gallery-card .photo-preview-container {
    height: 250px;
    object-fit: cover;
}

.modern-card-body {
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 0 0 20px 20px;
}
    
    .cover-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 1s ease-in-out;
        z-index: 1;
    }
    
    .cover-image.fade-out {
        opacity: 0;
        z-index: 1;
    }
    
    .photo-grid {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 1fr 1fr;
        gap: 2px;
        opacity: 0;
        transition: opacity 1s ease-in-out;
        z-index: 1;
    }
    
    .photo-grid.fade-in {
        opacity: 1;
        z-index: 2;
    }
    
    .photo-item {
        position: relative;
        overflow: hidden;
    }
    
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .photo-item:hover img {
        transform: scale(1.1);
    }
    
    .photo-count-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        font-weight: bold;
        font-size: 1.2rem;
        backdrop-filter: blur(2px);
    }
    
    .no-cover-placeholder {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 3rem;
        opacity: 0;
        transition: opacity 1s ease-in-out;
        z-index: 1;
    }
    
    .no-cover-placeholder.fade-in {
        opacity: 1;
        z-index: 2;
    }
    
/* Modern Button Styles */
.btn-add {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    border: 2px solid rgba(30, 60, 114, 0.3);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);
}

.btn-add:hover {
    background: linear-gradient(135deg, #2a5298, #3d6ab8);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(30, 60, 114, 0.4);
    color: white;
}

.btn-view {
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    border: 2px solid rgba(0, 188, 212, 0.3);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.btn-view:hover {
    background: linear-gradient(135deg, #26c6da, #00acc1);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 188, 212, 0.4);
    color: white;
}

.btn-edit {
    background: linear-gradient(135deg, #26a69a, #4db6ac);
    border: 2px solid rgba(38, 166, 154, 0.3);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #4db6ac, #80cbc4);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(38, 166, 154, 0.4);
    color: white;
}

.btn-delete {
    background: linear-gradient(135deg, #d32f2f, #f44336);
    border: 2px solid rgba(211, 47, 47, 0.3);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #f44336, #ef5350);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(211, 47, 47, 0.4);
    color: white;
}

/* Card Content Styling */
.card-title {
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 0.75rem;
}

.card-text {
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.5;
}

.text-muted {
    color: rgba(255, 255, 255, 0.7) !important;
}

/* Badge Styling */
.badge {
    background: linear-gradient(135deg, #00bcd4, #26c6da) !important;
    border-radius: 12px;
    padding: 0.5rem 1rem;
    font-weight: 600;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: rgba(255, 255, 255, 0.8);
}

.empty-state i {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 20px;
}

.empty-state h4 {
    color: white;
    font-weight: 600;
}

/* Animation */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modern-gallery-card {
    animation: slideInUp 0.6s ease-out;
}

/* Success Alert */
.alert-success {
    background: rgba(76, 175, 80, 0.2);
    border: 1px solid rgba(76, 175, 80, 0.3);
    border-radius: 15px;
    color: white;
    backdrop-filter: blur(10px);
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

        <!-- Modern Header -->
        <div class="modern-page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-images me-3"></i>
                        Manage Galleries
                    </h1>
                    <p class="text-white-50 mb-0" style="font-size: 1.1rem;">
                        Create and manage your photo galleries
                    </p>
                </div>
                <div>
                    <a href="{{ route('galleries.create') }}" class="btn-add">
                        <i class="fas fa-plus me-2"></i>
                        Add Gallery
                    </a>
                </div>
            </div>
        </div>

        <!-- Modern Gallery Container -->
        <div class="modern-gallery-container">
            <div class="galleries-grid">
                @if($galleries->count() > 0)
                    <div class="row">
                        @foreach($galleries as $gallery)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="modern-gallery-card h-100" data-gallery-id="{{ $gallery->id }}">
                                    <div class="photo-preview-container">
                                        {{-- Always show cover (auto or manual) via accessor --}}
                                        <img src="{{ $gallery->cover_image_url }}" 
                                             alt="{{ $gallery->nama }}" 
                                             class="cover-image"
                                             id="cover-{{ $gallery->id }}">
                                        
                                        @if($gallery->fotos->count() > 0)
                                            <div class="photo-grid" id="photos-{{ $gallery->id }}">
                                                @php
                                                    $firstFourPhotos = $gallery->fotos->take(4);
                                                    $remainingCount = $gallery->fotos->count() - 4;
                                                @endphp
                                                
                                                @foreach($firstFourPhotos as $index => $foto)
                                                    <div class="photo-item">
                                                        @if($index === 3 && $remainingCount > 0)
                                                            <img src="{{ $foto->image_url }}" alt="{{ $foto->judul }}">
                                                            <div class="photo-count-overlay">
                                                                +{{ $remainingCount }} more
                                                            </div>
                                                        @else
                                                            <img src="{{ $foto->image_url }}" alt="{{ $foto->judul }}">
                                                        @endif
                                                    </div>
                                                @endforeach
                                                
                                                @if($gallery->fotos->count() < 4)
                                                    @for($i = $gallery->fotos->count(); $i < 4; $i++)
                                                        <div class="photo-item bg-light d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endfor
                                                @endif
                                            </div>
                                        @else
                                            <div class="no-cover-placeholder" id="no-photos-{{ $gallery->id }}">
                                                <i class="fas fa-images"></i>
                                            </div>
                                        @endif
                                        
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-primary">
                                                {{ $gallery->kategori->nama ?? 'No Category' }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="modern-card-body d-flex flex-column">
                                        <h5 class="card-title">{{ $gallery->nama }}</h5>
                                        
                                        @if($gallery->deskripsi)
                                            <p class="card-text flex-grow-1" style="min-height: 60px;">
                                                {{ Str::limit($gallery->deskripsi, 100) }}
                                            </p>
                                        @else
                                            <p class="card-text flex-grow-1" style="min-height: 60px;">
                                                <span class="text-muted">No description</span>
                                            </p>
                                        @endif
                                        
                                        <div class="mb-3">
                                            <p class="card-text mb-1">
                                                <small class="text-muted">
                                                    <i class="fas fa-tag me-1"></i>
                                                    {{ $gallery->kategori->nama ?? 'No category' }}
                                                </small>
                                            </p>
                                            
                                            <p class="card-text mb-1">
                                                <small class="text-muted">
                                                    <i class="fas fa-images me-1"></i>
                                                    {{ $gallery->fotos->count() }} Photos
                                                    <i class="fas fa-user ms-2 me-1"></i>
                                                    {{ $gallery->uploader_name }}
                                                </small>
                                            </p>
                                            
                                            <p class="card-text mb-0">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $gallery->created_at->format('d M Y') }}
                                                </small>
                                            </p>
                                        </div>
                                        
                                        <div class="d-flex gap-2" role="group">
                                            <a href="{{ route('galleries.show', $gallery->id) }}" class="btn-view flex-fill text-center">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn-edit flex-fill text-center">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="flex-fill">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete w-100" onclick="return confirm('Are you sure you want to delete this gallery?')">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-images"></i>
                        <h4 class="mb-3">No galleries yet</h4>
                        <p class="mb-4">Start by creating your first gallery to showcase your photos</p>
                        <a href="{{ route('galleries.create') }}" class="btn-add" style="display: inline-block; padding: 1rem 2rem; font-size: 1.1rem;">
                            <i class="fas fa-plus me-2"></i>
                            Create First Gallery
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate gallery cards
    const galleryCards = document.querySelectorAll('.modern-gallery-card');
    
    galleryCards.forEach(function(card) {
        const galleryId = card.getAttribute('data-gallery-id');
        const coverImage = document.getElementById('cover-' + galleryId);
        const photoGrid = document.getElementById('photos-' + galleryId);
        const noPhotosPlaceholder = document.getElementById('no-photos-' + galleryId);
        
        // Only animate if there's a cover image and photos
        if (coverImage && photoGrid) {
            setTimeout(function() {
                coverImage.classList.add('fade-out');
                photoGrid.classList.add('fade-in');
            }, 4000); // 4 seconds delay
        } else if (noPhotosPlaceholder) {
            // If no cover image but has photos, show photos immediately
            setTimeout(function() {
                noPhotosPlaceholder.classList.add('fade-in');
            }, 100);
        } else if (photoGrid) {
            // If no cover image but has photos, show photos immediately
            setTimeout(function() {
                photoGrid.classList.add('fade-in');
            }, 100);
        }
    });
});
</script>
@endsection 