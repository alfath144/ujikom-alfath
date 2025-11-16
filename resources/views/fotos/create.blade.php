@extends('layouts.admin')

@section('title', 'Add Photo')

@section('page-title', 'Add Photo')

@section('styles')
<style>
/* Modern Create Photo Styling - Ocean Theme */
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

/* Modern Form Controls */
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
    background: linear-gradient(135deg, #87ceeb, #4fc3f7);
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
    background: linear-gradient(135deg, #4fc3f7, #29b6f6);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(79, 195, 247, 0.4);
}

.file-input-label:hover::before {
    left: 100%;
}
/* Modern Photo Preview */
.photo-preview-container {
    margin-top: 1.5rem;
    text-align: center;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1.5rem;
    border: 1px solid rgba(0, 188, 212, 0.2);
    animation: slideInUp 0.6s ease;
}

/* File name display */
.file-name {
    margin-top: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid rgba(40, 167, 69, 0.3);
    border-radius: 8px;
    color: #28a745;
    font-weight: 500;
    font-size: 0.9rem;
}

.photo-preview {
    max-width: 100%;
    max-height: 350px;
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

/* Modern Buttons */
.btn-create {
    background: linear-gradient(135deg, #4caf50, #45a049) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 2rem !important;
    border-radius: 12px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3) !important;
}

.btn-create:hover {
    background: linear-gradient(135deg, #45a049, #388e3c) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4) !important;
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

/* Modern Fullscreen Modal */
.photo-fullscreen-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(5px);
}

.fullscreen-content {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.fullscreen-image {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    transition: transform 0.3s ease;
    cursor: grab;
}

.fullscreen-image:active {
    cursor: grabbing;
}

.fullscreen-controls {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    padding: 1rem 2rem;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(15px);
    border-radius: 50px;
    border: 1px solid rgba(0, 188, 212, 0.5);
    z-index: 10001;
}

.fullscreen-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(0, 188, 212, 0.3), rgba(0, 150, 199, 0.4));
    border: 2px solid rgba(0, 188, 212, 0.6);
    color: #00bcd4;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.fullscreen-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #00bcd4, #0097a7);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.fullscreen-btn:hover {
    border-color: #00bcd4;
    transform: translateY(-3px) scale(1.1);
    box-shadow: 0 10px 30px rgba(0, 188, 212, 0.5);
}

.fullscreen-btn:hover::before {
    opacity: 1;
}

.fullscreen-btn i {
    position: relative;
    z-index: 1;
    transition: color 0.3s ease;
}

.fullscreen-btn:hover i {
    color: #fff;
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
    position: fixed;
    bottom: 120px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.8);
    color: #ffffff !important;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 14px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 188, 212, 0.5);
    z-index: 10001;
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
        transition: all 0.3s ease;
        border: none;
        width: 100%;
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
    
    /* Preview Action Buttons */
    .preview-actions {
        margin-top: 10px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    
    /* Fullscreen Modal - Gallery Style */
    .fullscreen-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.95);
        backdrop-filter: blur(5px);
    }
    
    .fullscreen-content {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .fullscreen-image {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        transition: transform 0.3s ease;
        cursor: grab;
    }
    
    .fullscreen-image:active {
        cursor: grabbing;
    }
    
    .fullscreen-controls {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem 2rem;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 10000;
    }
    
    .fullscreen-controls .btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(0, 188, 212, 0.2), rgba(0, 150, 199, 0.3));
        border: 2px solid rgba(0, 188, 212, 0.5);
        color: #00bcd4;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        padding: 0;
    }
    
    .fullscreen-controls .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #00bcd4, #0097a7);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .fullscreen-controls .btn:hover {
        border-color: #00bcd4;
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 10px 30px rgba(0, 188, 212, 0.5);
    }
    
    .fullscreen-controls .btn:hover::before {
        opacity: 1;
    }
    
    .fullscreen-controls .btn i {
        position: relative;
        z-index: 1;
        transition: color 0.3s ease;
    }
    
    .fullscreen-controls .btn:hover i {
        color: #fff;
    }
    
    .fullscreen-controls .btn:active {
        transform: translateY(-1px) scale(1.05);
    }
    
    .zoom-info {
        position: absolute;
        bottom: 110px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-size: 14px;
        backdrop-filter: blur(10px);
    }
</style>
@endsection

@section('content')
        <!-- Modern Header -->
        <div class="modern-page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-camera me-3"></i>
                        Add New Photo
                    </h1>
                    <p class="text-muted mb-0" style="font-size: 1.1rem;">Upload and manage a new photo in your gallery</p>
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
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('fotos.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="judul" class="form-label">
                                    <i class="fas fa-heading text-primary me-2"></i>Photo Title
                                </label>
                                <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Enter a descriptive title for your photo" required>
                            </div>

                            <div class="mb-4">
                                <label for="deskripsi" class="form-label">
                                    <i class="fas fa-align-left text-info me-2"></i>Description
                                </label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Describe your photo (optional)">{{ old('deskripsi') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="kategori_id" class="form-label">
                                    <i class="fas fa-tags text-warning me-2"></i>Category
                                </label>
                                <select class="form-select" id="kategori_id" name="kategori_id" required>
                                    <option value="">Choose a category</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="file" class="form-label">
                                    <i class="fas fa-image text-success me-2"></i>Upload Photo
                                </label>
                                <div class="file-input-wrapper">
                                    <input type="file" class="form-control file-input-hidden" id="file" name="file" accept="image/*" onchange="previewCreateImage(this)" required>
                                    <label for="file" class="file-input-label" style="cursor: pointer;">
                                        <i class="fas fa-cloud-upload-alt me-3"></i>
                                        <span>Choose Photo File</span>
                                        <br>
                                        <small style="opacity: 0.8;">Drag and drop or click to browse</small>
                                    </label>
                                </div>
                                <div class="file-name" id="fileName" style="display: none;"></div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Supported formats: JPG, PNG, GIF, WebP. Maximum file size: 30MB.
                                </div>
                                
                                <!-- Photo Preview -->
                                <div class="photo-preview-container" id="photoPreviewContainer" style="display: none;">
                                    <img id="photoPreview" class="photo-preview" src="" alt="Preview" onclick="openPhotoFullscreen(this)" style="cursor: pointer;" title="Click to view fullscreen">
                                    <div class="preview-info" id="previewInfo"></div>
                                    <div class="preview-actions">
                                        <button type="button" class="btn btn-sm" style="background: rgba(0, 188, 212, 0.9); color: white; border: none; border-radius: 8px;" onclick="openPhotoFullscreen(document.getElementById('photoPreview'))">
                                            <i class="fas fa-expand me-1"></i> View Fullscreen
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="modern-btn-group">
                                <button type="submit" class="btn btn-create">
                                    <i class="fas fa-save me-2"></i>Create Photo
                                </button>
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
// Preview create image function - Global scope (same as edit page)
window.previewCreateImage = function(input) {
    console.log('previewCreateImage called with file:', input.files ? input.files[0] : 'No files');
    
    const photoPreviewContainer = document.getElementById('photoPreviewContainer');
    const photoPreview = document.getElementById('photoPreview');
    const previewInfo = document.getElementById('previewInfo');
    const fileName = document.getElementById('fileName');
    const file = input.files ? input.files[0] : null;
    
    if (!photoPreviewContainer || !photoPreview || !previewInfo || !fileName) {
        console.error('Preview elements not found:', { photoPreviewContainer, photoPreview, previewInfo, fileName });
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
        
        // Show file name
        fileName.textContent = file.name;
        fileName.style.display = 'block';
        
        // Update file input label
        const fileInputLabel = document.querySelector('.file-input-label');
        if (fileInputLabel) {
            fileInputLabel.innerHTML = '<i class="fas fa-check me-2"></i>Photo Selected Successfully!';
            fileInputLabel.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
        }
        
        // Create preview
        const reader = new FileReader();
        reader.onload = function(e) {
            console.log('File read successfully, showing preview');
            photoPreview.src = e.target.result;
            photoPreviewContainer.style.display = 'block';
            
            // Show file info
            const fileSizeKB = Math.round(file.size / 1024);
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            const sizeText = fileSizeKB < 1024 ? `${fileSizeKB} KB` : `${fileSizeMB} MB`;
            
            previewInfo.innerHTML = `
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
        // Reset everything
        if (fileName) fileName.style.display = 'none';
        if (photoPreviewContainer) photoPreviewContainer.style.display = 'none';
        const fileInputLabel = document.querySelector('.file-input-label');
        if (fileInputLabel) {
            fileInputLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-3"></i><span>Choose Photo File</span><br><small style="opacity: 0.8;">Drag and drop or click to browse</small>';
            fileInputLabel.style.background = 'linear-gradient(135deg, #87ceeb, #4fc3f7)';
        }
    }
};

document.addEventListener('DOMContentLoaded', function() {
    console.log('Create page DOM loaded - using onchange approach like edit page');
    
    // Photo Fullscreen Functionality (same as edit page)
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