@extends('layouts.admin')

@section('title', 'Edit Photo')

@section('page-title', 'Edit Photo')

@section('styles')
<style>
/* Modern Edit Photo Styling - Ocean Theme */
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

/* Modern Form Container */
.modern-form-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 18px;
    padding: 2.5rem;
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.08);
    animation: slideInUp 0.8s ease;
    position: relative;
}

.modern-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #00bcd4, #1976d2);
    border-radius: 18px 18px 0 0;
}

/* Form Controls */
.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.75rem;
    font-size: 1rem;
}

.form-control, .form-select {
    border: 2px solid rgba(0, 188, 212, 0.2);
    border-radius: 12px;
    padding: 0.75rem 1rem;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    font-size: 1rem;
}

.form-control:focus, .form-select:focus {
    border-color: #00bcd4;
    box-shadow: 0 0 0 0.2rem rgba(0, 188, 212, 0.25);
    background: rgba(255, 255, 255, 0.95);
    transform: translateY(-1px);
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

/* Current Image Display */
.current-image-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    border: 1px solid rgba(0, 188, 212, 0.2);
    text-align: center;
    margin-bottom: 1.5rem;
}

/* Photo Preview Container for New Photos */
.photo-preview-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    border: 1px solid rgba(0, 188, 212, 0.2);
    text-align: center;
    animation: slideInUp 0.6s ease;
}

.photo-preview {
    max-width: 100%;
    max-height: 300px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 188, 212, 0.2);
    border: 2px solid rgba(0, 188, 212, 0.3);
    transition: all 0.4s ease;
}

.photo-preview:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.3);
    border-color: #00bcd4;
}

.preview-info {
    margin-top: 1rem;
    padding: 1rem;
    background: rgba(0, 188, 212, 0.1);
    border-radius: 12px;
    font-size: 0.95rem;
    color: #00bcd4;
    font-weight: 500;
}

.current-image {
    max-width: 100%;
    max-height: 300px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 188, 212, 0.2);
    border: 2px solid rgba(0, 188, 212, 0.3);
    transition: all 0.4s ease;
}

.current-image:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.3);
    border-color: #00bcd4;
}
/* Modern File Upload */
.file-input-wrapper {
    position: relative;
    overflow: hidden;
    display: block;
    width: 100%;
    margin-bottom: 1rem;
}

.file-input-hidden {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
}

.file-input-wrapper input[type=file] {
    position: absolute;
    left: -9999px;
}

.file-input-label {
    display: block;
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, #26a69a, #4db6ac);
    color: white;
    border-radius: 12px;
    cursor: pointer;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px dashed rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.file-input-label::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.file-input-label:hover {
    background: linear-gradient(135deg, #00897b, #26a69a);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(38, 166, 154, 0.4);
}

.file-input-label:hover::before {
    left: 100%;
}

/* Modern Buttons */
.btn-update {
    background: linear-gradient(135deg, #26a69a, #4db6ac) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 2rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(38, 166, 154, 0.3) !important;
}

.btn-update:hover {
    background: linear-gradient(135deg, #00897b, #26a69a) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(38, 166, 154, 0.4) !important;
    color: white !important;
}

.btn-view {
    background: linear-gradient(135deg, #00bcd4, #00acc1) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 2rem !important;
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

.btn-cancel {
    background: linear-gradient(135deg, #6c757d, #5a6268) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 2rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3) !important;
}

.btn-cancel:hover {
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
    .modern-form-container {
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
        width: 50px;
        height: 50px;
    }
    
    .zoom-info {
        bottom: 100px;
        font-size: 12px;
    }
}
    .file-input-label:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
    }
    .file-name {
        margin-top: 8px;
        font-size: 0.9rem;
        color: #495057;
        font-weight: 500;
    }
    .photo-preview-container {
        margin-top: 15px;
        text-align: center;
    }
    .photo-preview {
        max-width: 100%;
        max-height: 300px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .image-container {
        max-height: 250px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    .image-container {
        position: relative;
        display: inline-flex;
        margin: 0 auto;
        max-height: 250px;
        align-items: flex-start;
    }
    .fullscreen-btn {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0,0,0,0.6);
        color: white;
        border: none;
        border-radius: 4px;
        padding: 5px 10px;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .fullscreen-btn:hover {
        background: rgba(0,0,0,0.8);
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .current-image {
            max-height: 350px;
        }
    }
    
    @media (max-width: 768px) {
        .current-image {
            max-height: 300px;
        }
    }
    
    @media (max-width: 576px) {
        .current-image {
            max-height: 250px;
        }
    }
</style>
@endsection

@section('content')
        <!-- Modern Header -->
        <div class="modern-page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-edit me-3"></i>
                        Edit Photo
                    </h1>
                    <p class="text-muted mb-0" style="font-size: 1.1rem;">Update photo information and image</p>
                </div>
                <div>
                    <a href="{{ route('fotos.index') }}" class="btn btn-cancel">
                        <i class="fas fa-arrow-left me-2"></i>Back to Photos
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="modern-form-container">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <h6 class="alert-heading">⚠️ Terdapat kesalahan:</h6>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('fotos.update', $foto->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <label for="judul" class="form-label">
                                    <i class="fas fa-heading text-primary me-2"></i>Photo Title
                                </label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                       value="{{ old('judul', $foto->judul) }}" placeholder="Enter a descriptive title for your photo" required>
                            </div>

                            <div class="mb-4">
                                <label for="deskripsi" class="form-label">
                                    <i class="fas fa-align-left text-info me-2"></i>Description
                                </label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Describe your photo (optional)">{{ old('deskripsi', $foto->deskripsi) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="kategori_id" class="form-label">
                                    <i class="fas fa-tags text-warning me-2"></i>Category
                                </label>
                                <select class="form-select" id="kategori_id" name="kategori_id" required>
                                    <option value="">Choose a category</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" 
                                            {{ old('kategori_id', $foto->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Current Photo Display -->
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-image text-success me-2"></i>Current Photo
                                </label>
                                @if($foto->image_url)
                                    <div class="current-image-container">
                                        <img src="{{ $foto->image_url }}" 
                                             alt="{{ $foto->judul }}" 
                                             class="current-image"
                                             style="cursor: pointer;"
                                             onclick="openPhotoFullscreen(this)" 
                                             title="Click to view fullscreen">
                                        <div class="mt-3">
                                            <span class="badge" style="background: rgba(0, 188, 212, 0.1); color: #00bcd4; padding: 0.5rem 1rem; border-radius: 20px;">
                                                <i class="fas fa-info-circle me-1"></i>
                                                @if($foto->file && Storage::disk('public')->exists($foto->file))
                                                    File size: {{ number_format(Storage::disk('public')->size($foto->file) / 1024, 2) }} KB
                                                @else
                                                    Image loaded from external source
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i> No photo available
                                    </div>
                                @endif
                            </div>

                            <div class="mb-4">
                                <label for="file" class="form-label">
                                    <i class="fas fa-sync-alt text-warning me-2"></i>Change Photo (Optional)
                                </label>
                                <div class="file-input-wrapper">
                                    <input type="file" class="form-control file-input-hidden" id="file" name="file" 
                                           accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewNewImage(this)">
                                    <label for="file" class="file-input-label" style="cursor: pointer;">
                                        <i class="fas fa-cloud-upload-alt me-3"></i>
                                        <span>Choose New Photo</span>
                                        <br>
                                        <small style="opacity: 0.8;">Leave empty to keep current photo</small>
                                    </label>
                                </div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Supported formats: JPG, PNG, GIF, WebP. Maximum file size: 30MB.
                                </div>
                                
                                <!-- New Photo Preview -->
                                <div id="filePreview" class="mt-3" style="display: none;">
                                    <div class="photo-preview-container">
                                        <h6 class="mb-2">
                                            <i class="fas fa-eye me-2 text-success"></i>New Photo Preview
                                        </h6>
                                        <img id="newPhotoPreview" class="photo-preview" src="" alt="New Photo Preview" onclick="openPhotoFullscreen(this)" style="cursor: pointer;" title="Click to view fullscreen">
                                        <div class="preview-info mt-2" id="newPreviewInfo"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="modern-btn-group">
                                <button type="submit" class="btn btn-update">
                                    <i class="fas fa-save me-2"></i>Update Photo
                                </button>
                                <a href="{{ route('fotos.show', $foto->id) }}" class="btn btn-view">
                                    <i class="fas fa-eye me-2"></i>View Photo
                                </a>
                                <a href="{{ route('fotos.index') }}" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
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
// Preview new image function - Global scope
window.previewNewImage = function(input) {
    console.log('previewNewImage called with file:', input.files ? input.files[0] : 'No files');
    
    const preview = document.getElementById('filePreview');
    const newPhotoPreview = document.getElementById('newPhotoPreview');
    const newPreviewInfo = document.getElementById('newPreviewInfo');
    const file = input.files ? input.files[0] : null;
    
    if (!preview || !newPhotoPreview || !newPreviewInfo) {
        console.error('Preview elements not found:', { preview, newPhotoPreview, newPreviewInfo });
        return;
    }
    
    if (file) {
        console.log('Processing file:', file.name, file.type, file.size);
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file!');
            input.value = '';
            return;
        }
        
        // Check file size (max 30MB)
        if (file.size > 30 * 1024 * 1024) {
            alert('File size too large. Maximum 30MB.');
            input.value = '';
            return;
        }
        
        // Update file input label
        const fileInputLabel = document.querySelector('.file-input-label');
        if (fileInputLabel) {
            fileInputLabel.innerHTML = '<i class="fas fa-check me-2"></i>New Photo Selected!';
            fileInputLabel.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
        }
        
        // Create preview
        const reader = new FileReader();
        reader.onload = function(e) {
            console.log('File read successfully, showing preview');
            newPhotoPreview.src = e.target.result;
            preview.style.display = 'block';
            
            // Show file info
            const fileSizeKB = Math.round(file.size / 1024);
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            const sizeText = fileSizeKB < 1024 ? `${fileSizeKB} KB` : `${fileSizeMB} MB`;
            
            newPreviewInfo.innerHTML = `
                <strong>📁 ${file.name}</strong><br>
                <small>📏 ${sizeText} • 🖼️ ${file.type}</small>
            `;
        };
        reader.onerror = function() {
            console.error('Error reading file');
            alert('Error reading file. Please try again.');
        };
        reader.readAsDataURL(file);
    } else {
        console.log('No file selected, hiding preview');
        // Reset file input label
        const fileInputLabel = document.querySelector('.file-input-label');
        if (fileInputLabel) {
            fileInputLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-3"></i><span>Choose New Photo</span><br><small style="opacity: 0.8;">Leave empty to keep current photo</small>';
            fileInputLabel.style.background = 'linear-gradient(135deg, #26a69a, #4db6ac)';
        }
        preview.style.display = 'none';
    }
};

document.addEventListener('DOMContentLoaded', function() {
    console.log('Edit page DOM loaded');
    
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
    
    // Add backup click handler for edit page file input
    const editFileInputLabel = document.querySelector('.file-input-label');
    const editFileInput = document.getElementById('file');
    if (editFileInputLabel && editFileInput) {
        editFileInputLabel.addEventListener('click', function(e) {
            console.log('Edit page label clicked, triggering file input');
            editFileInput.click();
        });
    }
    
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
});
</script>
@endsection

@section('styles')
<style>
    /* Fullscreen overlay styles */
    .fullscreen-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        cursor: zoom-out;
    }
    
    .fullscreen-img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }
    
    .close-fullscreen {
        position: absolute;
        top: 20px;
        right: 30px;
        color: #fff;
        font-size: 30px;
        cursor: pointer;
        z-index: 10000;
    }
    
    /* Image container hover effect */
    .image-hover-zoom {
        transition: transform 0.3s;
    }
    
    .image-hover-zoom:hover {
        transform: scale(1.02);
    }
</style>
@endsection

@section('scripts')
<script>
    // Fullscreen and preview functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Fullscreen functionality
        const photoPreview = document.getElementById('photoPreview');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const fullscreenModal = document.getElementById('imageFullscreenModal');
        const fullscreenImage = document.getElementById('fullscreenImage');

        if (fullscreenBtn && fullscreenModal && fullscreenImage && photoPreview) {
            // When button opens the modal, set the image source
            fullscreenBtn.addEventListener('click', function() {
                fullscreenImage.src = photoPreview.src;
                fullscreenImage.alt = photoPreview.alt || 'Preview';
                const modal = new bootstrap.Modal(fullscreenModal);
                modal.show();
            });
        }

        // Close modal when clicking outside the image
        if (fullscreenModal) {
            fullscreenModal.addEventListener('click', function(event) {
                if (event.target === fullscreenModal) {
                    const modal = bootstrap.Modal.getInstance(fullscreenModal);
                    if (modal) {
                        modal.hide();
                    }
                }
            });
        }
    });

</script>
@endsection
