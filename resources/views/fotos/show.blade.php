@extends('layouts.admin')

@section('title', $foto->judul)

@section('page-title', 'Photo Details')

@section('styles')
<style>
/* Modern View Photo Styling - Ocean Theme */
body {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #00bcd4 100%) !important;
}

.main-content {
    background: transparent !important;
}

.container-fluid {
    background: transparent !important;
}

/* Ensure sidebar and navbar stay above background */
.sidebar {
    z-index: 1000 !important;
}

.navbar {
    z-index: 1030 !important;
}

/* Modern Page Header */
.modern-page-header {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.1);
    animation: slideInUp 0.6s ease;
}

.page-title {
    background: linear-gradient(135deg, #00bcd4, #1976d2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

/* Modern Photo Display Container */
.modern-photo-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.08);
    animation: slideInUp 0.8s ease;
    position: relative;
    margin-bottom: 2rem;
}

.modern-photo-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #00bcd4, #1976d2);
    border-radius: 20px 20px 0 0;
}

/* Modern Info Cards */
.modern-info-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 18px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 188, 212, 0.08);
    animation: slideInUp 1s ease;
    position: relative;
}

.modern-info-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #00bcd4, #1976d2);
    border-radius: 18px 18px 0 0;
}
/* Photo Display */
.photo-display {
    text-align: center;
    position: relative;
}

.photo-image {
    max-width: 100%;
    height: auto;
    max-height: 70vh;
    border-radius: 15px;
    box-shadow: 0 15px 50px rgba(0, 188, 212, 0.2);
    cursor: pointer;
    transition: all 0.4s ease;
    border: 2px solid rgba(0, 188, 212, 0.3);
}

.photo-image:hover {
    transform: scale(1.02);
    box-shadow: 0 20px 60px rgba(0, 188, 212, 0.3);
    border-color: #00bcd4;
}

.photo-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 188, 212, 0.9));
    color: white;
    padding: 1rem;
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 0 0 15px 15px;
}

.photo-image:hover + .photo-overlay,
.photo-overlay:hover {
    opacity: 1;
}

/* Modern Buttons */
.btn-view {
    background: linear-gradient(135deg, #00bcd4, #00acc1) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3) !important;
}

.btn-view:hover {
    background: linear-gradient(135deg, #00acc1, #0097a7) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4) !important;
    color: white !important;
}

.btn-edit {
    background: linear-gradient(135deg, #26a69a, #4db6ac) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(38, 166, 154, 0.3) !important;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #00897b, #26a69a) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(38, 166, 154, 0.4) !important;
    color: white !important;
}

.btn-delete {
    background: linear-gradient(135deg, #d32f2f, #c62828) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3) !important;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #c62828, #b71c1c) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(211, 47, 47, 0.4) !important;
    color: white !important;
}

.btn-back {
    background: linear-gradient(135deg, #6c757d, #5a6268) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3) !important;
}

.btn-back:hover {
    background: linear-gradient(135deg, #5a6268, #495057) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4) !important;
    color: white !important;
}

/* Modern Button Group */
.modern-btn-group {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 188, 212, 0.2);
}

/* Info Sections */
.info-section {
    margin-bottom: 1.5rem;
}

.info-label {
    font-weight: 600;
    color: #00bcd4;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.info-value {
    color: #333;
    font-size: 1rem;
    line-height: 1.6;
}

.category-badge {
    background: linear-gradient(135deg, #00bcd4, #0097a7);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-block;
}

/* Animations */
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

/* BRAND NEW SOLID FULLSCREEN MODAL */
.photo-fullscreen-modal {
    display: none;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 999999 !important;
    background: rgba(0, 0, 0, 0.95) !important;
    backdrop-filter: blur(8px) !important;
    margin: 0 !important;
    padding: 0 !important;
}

.fullscreen-content {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    width: 100vw !important;
    height: 100vh !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
}

.fullscreen-image {
    max-width: 85vw !important;
    max-height: 85vh !important;
    object-fit: contain !important;
    transition: transform 0.3s ease !important;
    cursor: grab !important;
    display: block !important;
}

.fullscreen-image:active {
    cursor: grabbing !important;
}

.fullscreen-controls {
    position: fixed !important;
    bottom: 40px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 1.5rem !important;
    padding: 1.2rem 2.5rem !important;
    background: rgba(0, 0, 0, 0.9) !important;
    backdrop-filter: blur(20px) !important;
    border-radius: 60px !important;
    border: 2px solid rgba(0, 188, 212, 0.7) !important;
    z-index: 999999 !important;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8) !important;
}

.fullscreen-btn {
    width: 55px !important;
    height: 55px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, rgba(0, 188, 212, 0.4), rgba(0, 150, 199, 0.5)) !important;
    border: 3px solid rgba(0, 188, 212, 0.8) !important;
    color: #00bcd4 !important;
    font-size: 1.3rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    position: relative !important;
    overflow: hidden !important;
    box-shadow: 0 5px 20px rgba(0, 188, 212, 0.4) !important;
}

.fullscreen-btn::before {
    content: '' !important;
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
    opacity: 0 !important;
    transition: opacity 0.3s ease !important;
}

.fullscreen-btn:hover {
    border-color: #00bcd4 !important;
    transform: translateY(-4px) scale(1.15) !important;
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.6) !important;
}

.fullscreen-btn:hover::before {
    opacity: 1 !important;
}

.fullscreen-btn i {
    position: relative !important;
    z-index: 1 !important;
    transition: color 0.3s ease !important;
}

.fullscreen-btn:hover i {
    color: #fff !important;
}

/* Close button in controls - RED COLOR */
.fullscreen-btn.close-btn {
    background: linear-gradient(135deg, rgba(255, 71, 87, 0.4), rgba(220, 53, 69, 0.5)) !important;
    border: 3px solid rgba(255, 71, 87, 0.8) !important;
    color: #ff4757 !important;
    box-shadow: 0 5px 20px rgba(255, 71, 87, 0.4) !important;
}

.fullscreen-btn.close-btn::before {
    background: linear-gradient(135deg, #ff4757, #dc3545) !important;
}

.fullscreen-btn.close-btn:hover {
    border-color: #ff4757 !important;
    transform: translateY(-4px) scale(1.15) !important;
    box-shadow: 0 15px 40px rgba(255, 71, 87, 0.6) !important;
}

.zoom-info {
    position: fixed !important;
    bottom: 140px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    background: rgba(0, 0, 0, 0.9) !important;
    color: #ffffff !important;
    padding: 0.8rem 1.5rem !important;
    border-radius: 25px !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    backdrop-filter: blur(15px) !important;
    border: 2px solid rgba(0, 188, 212, 0.6) !important;
    z-index: 999999 !important;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.7) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .modern-page-header,
    .modern-photo-container,
    .modern-info-card {
        padding: 1.5rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .modern-btn-group {
        flex-direction: column;
        align-items: center;
    }
    
    .modern-btn-group .btn {
        width: 200px;
    }
    
    .fullscreen-controls {
        bottom: 20px;
        padding: 0.75rem 1rem;
        gap: 0.5rem;
    }
    
    .fullscreen-btn {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .fullscreen-close {
        top: 20px;
        right: 20px;
        font-size: 2rem;
    }
}
        border: 1px solid #333;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        color: white;
    }
    .photo-info h2,
    .photo-info h3,
    .photo-info h4,
    .photo-info h5,
    .photo-info h6,
    .photo-info p,
    .photo-info span,
    .photo-info strong {
        color: white !important;
    }
    .photo-info .text-muted {
        color: #ccc !important;
    }
    .comment-section {
        background: #1a1a1a;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        color: white;
    }
    .comment-section h3,
    .comment-section h4 {
        color: white !important;
    }
    
    .add-comment-form {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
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
        
        /* Fullscreen Modal Styles */
        .fullscreen-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.95);
            backdrop-filter: blur(5px);
        }
        .fullscreen-content {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fullscreen-image {
            max-width: 95%;
            max-height: 95%;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .fullscreen-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10000;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }
        .fullscreen-close:hover {
            background: rgba(255,255,255,0.2);
        }
        .fullscreen-info {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: white;
            background: rgba(0,0,0,0.7);
            padding: 15px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        .fullscreen-controls {
            position: absolute;
            bottom: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
        }
        .fullscreen-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .fullscreen-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        .photo-actions {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            gap: 10px;
        }
        .action-btn {
            background: rgba(0,0,0,0.7);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            font-size: 14px;
        }
        .action-btn:hover {
            background: rgba(0,0,0,0.9);
            color: white;
        }
        .zoom-controls {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .zoom-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 15px;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .zoom-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        .zoom-btn.left {
            left: 20px;
        }
        .zoom-btn.right {
            right: 20px;
        }
    </style>
@endsection

@section('content')
        <!-- Modern Header -->
        <div class="modern-page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-eye me-3"></i>
                        {{ $foto->judul }}
                    </h1>
                    <p class="text-muted mb-0" style="font-size: 1.1rem;">
                        <a href="{{ route('fotos.index') }}" class="text-decoration-none text-muted">
                            <i class="fas fa-images me-1"></i>Photos
                        </a>
                        <i class="fas fa-chevron-right mx-2"></i>
                        Photo Details
                    </p>
                </div>
                <div>
                    <a href="{{ route('fotos.index') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Photos
                    </a>
                </div>
            </div>
        </div>

        <!-- Modern Photo Display -->
        <div class="modern-photo-container">
            <div class="photo-display">
                @if($foto->image_url)
                    <img src="{{ $foto->image_url }}" 
                         alt="{{ $foto->judul }}" 
                         class="photo-image"
                         id="photoImage"
                         onclick="openPhotoFullscreen(this)"
                         data-title="{{ $foto->judul }}"
                         data-description="{{ $foto->deskripsi ?? 'No description' }}"
                         data-category="{{ $foto->kategori->nama ?? 'No category' }}"
                         data-date="{{ $foto->created_at->format('d M Y H:i') }}">
                    <div class="mt-4">
                        <p class="text-muted text-center mb-3" style="font-size: 0.95rem;">
                            <i class="fas fa-info-circle me-2"></i>
                            Click on the photo to view in fullscreen mode
                        </p>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Photo not available
                    </div>
                @endif
            </div>
        </div>

        <!-- Photo Information Card -->
        <div class="row">
            <div class="col-lg-8">
                <div class="modern-info-card">
                    <h3 class="mb-4" style="color: #333; font-weight: 700;">
                        <i class="fas fa-info-circle text-primary me-2"></i>Photo Information
                    </h3>

                    @if($foto->deskripsi)
                        <div class="info-section">
                            <div class="info-label">
                                <i class="fas fa-align-left me-2"></i>Description
                            </div>
                            <div class="info-value">{{ $foto->deskripsi }}</div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-section">
                                <div class="info-label">
                                    <i class="fas fa-tags me-2"></i>Category
                                </div>
                                <div class="info-value">
                                    <span class="category-badge">
                                        {{ $foto->kategori->nama ?? 'Uncategorized' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-section">
                                <div class="info-label">
                                    <i class="fas fa-user me-2"></i>Uploaded by
                                </div>
                                <div class="info-value">{{ $foto->uploader_name ?? 'Admin' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-section">
                                <div class="info-label">
                                    <i class="fas fa-calendar-plus me-2"></i>Created Date
                                </div>
                                <div class="info-value">{{ $foto->created_at->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-section">
                                <div class="info-label">
                                    <i class="fas fa-calendar-check me-2"></i>Last Updated
                                </div>
                                <div class="info-value">{{ $foto->updated_at->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="modern-info-card">
                    <h3 class="mb-4" style="color: #333; font-weight: 700;">
                        <i class="fas fa-tools text-primary me-2"></i>Actions
                    </h3>

                    <div class="d-grid gap-3">
                        <button class="btn btn-view" onclick="openPhotoFullscreen(document.getElementById('photoImage'))">
                            <i class="fas fa-expand me-2"></i>Fullscreen View
                        </button>
                        
                        <a href="{{ route('fotos.edit', $foto->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit me-2"></i>Edit Photo
                        </a>

                        <form action="{{ route('fotos.destroy', $foto->id) }}" method="POST" class="mb-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete w-100" 
                                    onclick="return confirm('Are you sure you want to delete this photo?')">
                                <i class="fas fa-trash me-2"></i>Delete Photo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!-- Modern Fullscreen Photo Modal -->
<div id="photoFullscreenModal" class="photo-fullscreen-modal">
    <div class="fullscreen-content">
        <img id="fullscreenPhotoImage" class="fullscreen-image" src="" alt="Fullscreen Photo">
        
        <!-- Controls - Only 4 buttons -->
        <div class="fullscreen-controls">
            <button class="fullscreen-btn" onclick="zoomOutPhoto()" title="Zoom Out">
                <i class="fas fa-search-minus"></i>
            </button>
            <button class="fullscreen-btn" onclick="resetZoomPhoto()" title="Reset Zoom">
                <i class="fas fa-expand-arrows-alt"></i>
            </button>
            <button class="fullscreen-btn" onclick="zoomInPhoto()" title="Zoom In">
                <i class="fas fa-search-plus"></i>
            </button>
            <button class="fullscreen-btn close-btn" onclick="closePhotoFullscreen()" title="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Zoom Info -->
        <div id="photoZoomInfo" class="zoom-info">Zoom: 100%</div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo Fullscreen Functionality
    window.currentZoom = 1;
    window.minZoom = 0.1;
    window.maxZoom = 5;
    
    window.openPhotoFullscreen = function(imgElement) {
        const modal = document.getElementById('photoFullscreenModal');
        const fullscreenImg = document.getElementById('fullscreenPhotoImage');
        
        if (imgElement && imgElement.src) {
            // LOCK BODY SCROLL COMPLETELY
            document.body.style.overflow = 'hidden';
            document.body.style.position = 'fixed';
            document.body.style.top = `-${window.scrollY}px`;
            document.body.style.width = '100%';
            document.documentElement.style.overflow = 'hidden';
            
            fullscreenImg.src = imgElement.src;
            modal.style.display = 'block';
            resetZoomPhoto();
            
            console.log('Fullscreen opened - scroll locked');
        }
    };
    
    window.closePhotoFullscreen = function() {
        const modal = document.getElementById('photoFullscreenModal');
        
        // RESTORE SCROLL POSITION
        const scrollY = document.body.style.top;
        document.body.style.position = '';
        document.body.style.top = '';
        document.body.style.overflow = '';
        document.body.style.width = '';
        document.documentElement.style.overflow = '';
        window.scrollTo(0, parseInt(scrollY || '0') * -1);
        
        modal.style.display = 'none';
        resetZoomPhoto();
        
        console.log('Fullscreen closed - scroll restored');
    };
    
    window.zoomInPhoto = function() {
        if (currentZoom < maxZoom) {
            currentZoom += 0.2;
            updateZoomPhoto();
        }
    };
    
    window.zoomOutPhoto = function() {
        if (currentZoom > minZoom) {
            currentZoom -= 0.2;
            updateZoomPhoto();
        }
    };
    
    window.resetZoomPhoto = function() {
        currentZoom = 1;
        updateZoomPhoto();
    };
    
    window.updateZoomPhoto = function() {
        const img = document.getElementById('fullscreenPhotoImage');
        const zoomInfo = document.getElementById('photoZoomInfo');
        
        img.style.transform = `scale(${currentZoom})`;
        zoomInfo.textContent = `Zoom: ${Math.round(currentZoom * 100)}%`;
    };
    
    // Close modal on background click
    document.getElementById('photoFullscreenModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePhotoFullscreen();
        }
    });
    
    // Keyboard controls
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('photoFullscreenModal');
        if (modal.style.display === 'block') {
            switch(e.key) {
                case 'Escape':
                    closePhotoFullscreen();
                    break;
                case '=':
                case '+':
                    zoomInPhoto();
                    break;
                case '-':
                    zoomOutPhoto();
                    break;
                case '0':
                    resetZoomPhoto();
                    break;
            }
        }
    });
    
    // Auto-hide success messages after 5 seconds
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
