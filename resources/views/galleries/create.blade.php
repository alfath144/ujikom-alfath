@extends('layouts.admin')

@section('title', 'Create New Gallery')

@section('page-title', 'Create New Gallery')

@section('styles')
<style>
/* Modern Ocean Theme - Create Gallery */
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
}

.modern-form-container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
}

/* Form Styling */
.form-label {
    color: white !important;
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.form-control, .form-select {
    background: rgba(255, 255, 255, 0.15) !important;
    border: 2px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 12px !important;
    color: white !important;
    padding: 0.75rem 1rem !important;
}

.form-control:focus, .form-select:focus {
    background: rgba(255, 255, 255, 0.2) !important;
    border-color: #00bcd4 !important;
    color: white !important;
    box-shadow: 0 0 0 0.2rem rgba(0, 188, 212, 0.25) !important;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.6) !important;
}

.form-text {
    color: rgba(255, 255, 255, 0.8) !important;
    font-size: 0.875rem;
}

/* Modern Buttons */
.btn-create {
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    border: 2px solid rgba(0, 188, 212, 0.3);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
}

.btn-create:hover {
    background: linear-gradient(135deg, #26c6da, #00acc1);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 188, 212, 0.4);
    color: white;
}

.btn-back {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    color: white;
}

/* Alert Styling */
.alert-danger {
    background: rgba(244, 67, 54, 0.2);
    border: 1px solid rgba(244, 67, 54, 0.3);
    border-radius: 15px;
    color: white;
    backdrop-filter: blur(10px);
}

    .photo-preview-container {
        margin-top: 15px;
        text-align: center;
        position: relative;
    }
    .photo-preview {
        max-width: 100%;
        max-height: 300px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    .photo-preview:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .preview-info {
        margin-top: 10px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 0.9rem;
        color: #6c757d;
    }
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }
    .file-input-label {
        display: block;
        padding: 12px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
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
    
    /* Multiple photos preview */
    .multiple-photos-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        margin-top: 15px;
    }
    .photo-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .photo-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Existing photos selection */
    .existing-photos-preview {
        margin-top: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    .selected-photo-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: white;
        border: 2px solid #28a745;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        transition: all 0.3s ease;
    }
    .selected-photo-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }
    .selected-photo-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }
    .selected-photo-info {
        padding: 12px;
        background: white;
    }
    .selected-photo-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 4px;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .selected-photo-badge {
        display: inline-block;
        background: #28a745;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .selected-photo-item .remove-selected {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(220, 53, 69, 0.95);
        color: white;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    .selected-photo-item .remove-selected:hover {
        background: #dc3545;
        transform: scale(1.1);
    }
    
    /* Upload area styling */
    .upload-area {
        border: 2px dashed #ddd;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background: #fafafa;
    }
    .upload-area:hover {
        border-color: #667eea;
        background-color: #f8f9ff;
    }
    .upload-area.dragover {
        border-color: #667eea;
        background-color: #f0f2ff;
    }
    
    /* Photo selection modal styling */
    .photo-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        background: white;
        margin-bottom: 20px;
        position: relative;
    }
    .photo-card:hover {
        border-color: #007bff;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,123,255,0.3);
    }
    .photo-card.selected {
        border-color: #28a745 !important;
        border-width: 3px !important;
        background: #d4edda !important;
        transform: scale(1.02) !important;
        box-shadow: 0 0 20px rgba(40, 167, 69, 0.5) !important;
    }
    
    .photo-card.selected .photo-card-body {
        background: #d4edda !important;
    }
    
    .photo-card.selected .photo-card-title,
    .photo-card.selected .photo-card-description,
    .photo-card.selected .photo-card-meta {
        color: #155724 !important;
    }
    
    /* Checkmark overlay for selected photos */
    .photo-card.selected::before {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        top: 10px;
        left: 10px;
        background: #28a745;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        z-index: 10;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        animation: checkmarkPop 0.3s ease;
    }
    
    @keyframes checkmarkPop {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    /* Pulse animation for selected cards */
    .photo-card.selected {
        animation: selectedPulse 0.5s ease;
    }
    
    @keyframes selectedPulse {
        0%, 100% {
            transform: scale(1.02);
        }
        50% {
            transform: scale(1.05);
        }
    }
    .photo-card.unavailable {
        opacity: 0.6;
        cursor: not-allowed;
        border-color: #dee2e6;
    }
    .photo-card.unavailable:hover {
        transform: none;
        box-shadow: none;
        border-color: #dee2e6;
    }
    .photo-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .photo-card-body {
        padding: 15px;
    }
    .photo-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
    }
    .photo-card-description {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    .photo-card-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.75rem;
        color: #6c757d;
    }
    .photo-card-meta i {
        width: 12px;
    }
    .photo-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #007bff;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .photo-badge.gallery {
        background: #6c757d;
    }
    .view-gallery-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        margin-top: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
    }
    .view-gallery-btn:hover {
        background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.4);
    }
    
    .gallery-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border: 1px solid #2196f3;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.75rem;
        color: #1976d2;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .gallery-info i {
        color: #2196f3;
        font-size: 0.8rem;
    }
    
    /* Fixed Modal Footer Styles */
    .modal-footer.fixed-footer {
        position: fixed !important;
        bottom: 0 !important;
        right: 0 !important;
        left: 0 !important;
        background: white !important;
        border-top: 1px solid #dee2e6 !important;
        padding: 15px 20px !important;
        z-index: 1055 !important;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1) !important;
        margin: 0 !important;
    }
    
    /* Ensure modal body has enough padding for fixed footer */
    .modal-body.with-fixed-footer {
        padding-bottom: 80px !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .modal-footer.fixed-footer {
            padding: 10px 15px !important;
        }
        .modal-body.with-fixed-footer {
            padding-bottom: 70px !important;
        }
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
    
    /* Photo Actions */
    .photo-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 5px;
        opacity: 1;
        z-index: 10;
    }
    
    .photo-preview-btn, .photo-remove {
        background: rgba(13, 110, 253, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .photo-remove {
        background: rgba(220, 53, 69, 0.9);
    }
    
    .photo-preview-btn:hover, .photo-remove:hover {
        transform: scale(1.1);
    }
    
    /* Cover Preview Actions */
    .cover-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 5px;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 10;
    }
    
    .photo-preview-container:hover .cover-actions {
        opacity: 1;
    }
    
    .cover-actions .btn {
        background: rgba(0, 0, 0, 0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .cover-actions .btn:hover {
        transform: scale(1.1);
    }
    
    /* Disabled state styling */
    .form-select:disabled,
    .form-control:disabled {
        background-color: #f8f9fa !important;
        opacity: 0.5 !important;
        cursor: not-allowed !important;
    }
    
    .form-select:disabled option {
        color: #6c757d !important;
    }
    
    /* New category section styling */
    #newCategorySection {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    #newCategorySection.active {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    /* Button states */
    .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
        <!-- Modern Header -->
        <div class="modern-page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="fas fa-plus me-3"></i>
                        Create New Gallery
                    </h1>
                    <p class="text-white-50 mb-0" style="font-size: 1.1rem;">
                        Add a new gallery to organize your photos
                    </p>
                </div>
                <div>
                    <a href="{{ route('galleries.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Galleries
                    </a>
                </div>
            </div>
        </div>

        <!-- Modern Form Container -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="modern-form-container">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" id="galleryForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">
                                            <i class="fas fa-tag me-2"></i>
                                            Gallery Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nama') is-invalid @enderror" 
                                               id="nama" 
                                               name="nama" 
                                               value="{{ old('nama') }}" 
                                               placeholder="Enter gallery name"
                                               required>
                                        @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            Name that will be displayed for this gallery
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="kategori_id" class="form-label">
                                            <i class="fas fa-folder me-2"></i>
                                            Category <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                                id="kategori_id" 
                                                name="kategori_id" 
                                                required>
                                            <option value="">Select Category</option>
                                            @foreach($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}" 
                                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            Select an existing category or create a new category below
                                        </div>
                                    </div>

                                    <!-- New Category Section -->
                                    <div class="card mb-3" id="newCategorySection" style="display: none;">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="fas fa-plus me-2"></i>
                                                Create New Category
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="new_kategori_nama" class="form-label">
                                                    <i class="fas fa-tag me-2"></i>
                                                    New Category Name <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('new_kategori_nama') is-invalid @enderror" 
                                                       id="new_kategori_nama" 
                                                       name="new_kategori_nama" 
                                                       value="{{ old('new_kategori_nama') }}" 
                                                       placeholder="Enter new category name">
                                                @error('new_kategori_nama')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="new_kategori_deskripsi" class="form-label">
                                                    <i class="fas fa-align-left me-2"></i>
                                                    Category Description <span class="text-muted">(Optional)</span>
                                                </label>
                                                <textarea class="form-control @error('new_kategori_deskripsi') is-invalid @enderror" 
                                                          id="new_kategori_deskripsi" 
                                                          name="new_kategori_deskripsi" 
                                                          rows="3" 
                                                          placeholder="Enter category description (optional)">{{ old('new_kategori_deskripsi') }}</textarea>
                                                @error('new_kategori_deskripsi')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                                <div class="form-text">
                                                    Brief description about this category
                                                </div>
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-success btn-sm" id="saveNewCategory">
                                                    <i class="fas fa-save me-1"></i>
                                                    Save Category
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm" id="cancelNewCategory">
                                                    <i class="fas fa-times me-1"></i>
                                                    Cancel
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Add New Category Button -->
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="addNewCategoryBtn">
                                            <i class="fas fa-plus me-1"></i>
                                            Create New Category
                                        </button>
                                    </div>

                                    <div class="mb-3">
                                        <label for="deskripsi" class="form-label">
                                            <i class="fas fa-align-left me-2"></i>
                                            Description
                                        </label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" 
                                                  name="deskripsi" 
                                                  rows="4" 
                                                  placeholder="Enter gallery description (optional)">{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            Brief description about this gallery
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="cover_image" class="form-label">
                                            <i class="fas fa-image me-2"></i>
                                            Cover Image <span class="text-muted">(Optional)</span>
                                        </label>
                                        <div class="file-input-wrapper">
                                            <label for="cover_image" class="file-input-label" id="coverLabel">
                                                <i class="fas fa-cloud-upload-alt me-2"></i>
                                                Select Cover Image
                                            </label>
                                        <input type="file" 
                                               class="form-control @error('cover_image') is-invalid @enderror" 
                                               id="cover_image" 
                                               name="cover_image" 
                                                   accept="image/*">
                                        </div>
                                        <div class="file-name" id="coverFileName" style="display: none;"></div>
                                        @error('cover_image')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            <strong>Manual Cover (Optional):</strong> Upload a custom image for gallery cover (max 30MB).<br>
                                            <strong>If left empty:</strong> Gallery will automatically use the latest photo as cover and always update to newest photo.<br>
                                            <strong>If filled:</strong> Manual cover will remain until you delete or replace it.
                                        </div>
                                        
                                        <!-- Cover Preview Grid -->
                                        <div class="multiple-photos-preview" id="coverPreviewGrid"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="fotos" class="form-label">
                                            <i class="fas fa-images me-2"></i>
                                            Upload New Photos <span class="text-muted">(Optional)</span>
                                        </label>
                                        <div class="file-input-wrapper">
                                            <label for="fotos" class="file-input-label">
                                                <i class="fas fa-cloud-upload-alt me-2"></i>
                                                Select New Photos
                                            </label>
                                            <input type="file" 
                                                   class="form-control @error('fotos.*') is-invalid @enderror" 
                                                   id="fotos" 
                                                   name="fotos[]" 
                                                   accept="image/*"
                                                   multiple>
                                        </div>
                                        <div class="file-name" id="fotosFileName" style="display: none;"></div>
                                        @error('fotos.*')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text">
                                            Upload new photos to add to gallery (max 30MB per photo). Optional if you have already selected existing photos below.
                                        </div>
                                        
                                        <!-- Multiple Photos Preview -->
                                        <div class="multiple-photos-preview" id="multiplePhotosPreview"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Existing Photos Section -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-images me-2"></i>
                                        Select Existing Photos
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-folder-open me-2"></i>
                                            Photos from Collection <span class="text-muted">(Optional)</span>
                                        </label>
                                        
                                        <!-- Photo Selection Button -->
                                        <div class="file-input-wrapper">
                                            <button type="button" class="file-input-label" id="selectPhotosBtn">
                                                <i class="fas fa-images me-2"></i>
                                                Select Photos from Collection
                                            </button>
                                        </div>
                                        
                                        <div class="form-text">
                                            <strong>Select at least one photo</strong> - You can select existing photos, upload new photos, or combine both.
                                        </div>
                                        
                                        <!-- Selected Existing Photos Preview -->
                                        <div class="existing-photos-preview" id="existingPhotosPreview"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    Create Gallery
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        <!-- Photo Selection Modal -->
        <div class="modal fade" id="photoSelectionModal" tabindex="-1" aria-labelledby="photoSelectionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content" style="position: relative;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="photoSelectionModalLabel">
                            <i class="fas fa-images me-2"></i>
                            Pilih Foto untuk Gallery
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body with-fixed-footer">
                        <!-- Available Photos Section -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-check-circle me-2"></i>
                                Foto yang Tersedia
                            </h6>
                            <p class="text-muted mb-3">Pilih foto yang ingin ditambahkan ke gallery ini</p>
                            <div class="row" id="availablePhotosContainer">
                                <!-- Available photos will be loaded here -->
                            </div>
                        </div>

                        <!-- Unavailable Photos Section -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-lock me-2"></i>
                                Foto yang Sudah Berada di Gallery
                            </h6>
                            <p class="text-muted mb-3">Foto-foto ini sudah digunakan di gallery lain</p>
                            <div class="row" id="unavailablePhotosContainer">
                                <!-- Unavailable photos will be loaded here -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- Fixed Action Buttons -->
                    <div class="modal-footer fixed-footer">
                        <div class="d-flex justify-content-end w-100">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>
                                Tutup
                            </button>
                            <button type="button" class="btn btn-primary" id="confirmPhotoSelection">
                                <i class="fas fa-check me-2"></i>
                                Konfirmasi Pilihan (<span id="selectedCount">0</span> foto)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Fullscreen Modal -->
    <div id="fullscreenModal" class="fullscreen-modal">
        <div class="fullscreen-content">
            <img id="fullscreenImage" class="fullscreen-image" src="" alt="Fullscreen Preview">
            <div class="fullscreen-controls">
                <button type="button" class="btn btn-sm" onclick="zoomIn()" title="Zoom In">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button type="button" class="btn btn-sm" onclick="zoomOut()" title="Zoom Out">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button type="button" class="btn btn-sm" onclick="resetZoom()" title="Reset Zoom">
                    <i class="fas fa-expand-arrows-alt"></i>
                </button>
                <button type="button" class="btn btn-sm" onclick="closeFullscreen()" title="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="zoom-info" id="zoomInfo">
                Zoom: 100%
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // New Category functionality
        const addNewCategoryBtn = document.getElementById('addNewCategoryBtn');
        const newCategorySection = document.getElementById('newCategorySection');
        const cancelNewCategoryBtn = document.getElementById('cancelNewCategory');
        const saveNewCategoryBtn = document.getElementById('saveNewCategory');
        const kategoriSelect = document.getElementById('kategori_id');
        const newKategoriNama = document.getElementById('new_kategori_nama');
        const newKategoriDeskripsi = document.getElementById('new_kategori_deskripsi');

        // Function to disable existing category dropdown
        function disableExistingCategory() {
            kategoriSelect.disabled = true;
            kategoriSelect.style.opacity = '0.5';
            kategoriSelect.style.cursor = 'not-allowed';
            kategoriSelect.style.backgroundColor = '#f8f9fa';
            kategoriSelect.required = false;
        }

        // Function to enable existing category dropdown
        function enableExistingCategory() {
            kategoriSelect.disabled = false;
            kategoriSelect.style.opacity = '1';
            kategoriSelect.style.cursor = 'pointer';
            kategoriSelect.style.backgroundColor = '';
            kategoriSelect.required = true;
        }

        // Function to disable new category form
        function disableNewCategory() {
            newKategoriNama.disabled = true;
            newKategoriDeskripsi.disabled = true;
            newKategoriNama.style.opacity = '0.5';
            newKategoriDeskripsi.style.opacity = '0.5';
            newKategoriNama.style.cursor = 'not-allowed';
            newKategoriDeskripsi.style.cursor = 'not-allowed';
            newKategoriNama.required = false;
        }

        // Function to enable new category form
        function enableNewCategory() {
            newKategoriNama.disabled = false;
            newKategoriDeskripsi.disabled = false;
            newKategoriNama.style.opacity = '1';
            newKategoriDeskripsi.style.opacity = '1';
            newKategoriNama.style.cursor = 'text';
            newKategoriDeskripsi.style.cursor = 'text';
            newKategoriNama.required = true;
        }

        // Show new category section
        addNewCategoryBtn.addEventListener('click', function() {
            newCategorySection.style.display = 'block';
            newCategorySection.classList.add('active');
            addNewCategoryBtn.style.display = 'none';
            
            // Disable existing category dropdown
            disableExistingCategory();
            
            // Enable new category form
            enableNewCategory();
            
            // Clear existing category selection
            kategoriSelect.value = '';
        });

        // Cancel new category
        cancelNewCategoryBtn.addEventListener('click', function() {
            newCategorySection.style.display = 'none';
            newCategorySection.classList.remove('active');
            addNewCategoryBtn.style.display = 'inline-block';
            
            // Enable existing category dropdown
            enableExistingCategory();
            
            // Disable new category form
            disableNewCategory();
            
            // Clear new category form
            newKategoriNama.value = '';
            newKategoriDeskripsi.value = '';
        });

        // Save new category
        saveNewCategoryBtn.addEventListener('click', function() {
            const nama = newKategoriNama.value.trim();
            const deskripsi = newKategoriDeskripsi.value.trim();

            if (!nama) {
                alert('Nama kategori harus diisi!');
                newKategoriNama.focus();
                return;
            }

            // Create new option and add to select
            const newOption = document.createElement('option');
            newOption.value = 'new_' + Date.now(); // Temporary ID
            newOption.textContent = nama;
            newOption.selected = true;
            newOption.dataset.newCategory = 'true';
            newOption.dataset.nama = nama;
            newOption.dataset.deskripsi = deskripsi;

            // Add to select
            kategoriSelect.appendChild(newOption);
            kategoriSelect.value = newOption.value;

            // Hide new category section
            newCategorySection.style.display = 'none';
            newCategorySection.classList.remove('active');
            addNewCategoryBtn.style.display = 'inline-block';
            
            // Keep existing category dropdown disabled since we're using new category
            disableExistingCategory();
            
            // Disable new category form
            disableNewCategory();

            // Clear form
            newKategoriNama.value = '';
            newKategoriDeskripsi.value = '';

            // Show success message
            alert('Kategori baru akan dibuat saat gallery disimpan!');
        });

        // Reset new category form when existing category is selected
        kategoriSelect.addEventListener('change', function() {
            if (this.value && !this.options[this.selectedIndex].dataset.newCategory) {
                // Existing category selected, hide new category section
                newCategorySection.style.display = 'none';
                newCategorySection.classList.remove('active');
                addNewCategoryBtn.style.display = 'inline-block';
                
                // Enable existing category dropdown
                enableExistingCategory();
                
                // Disable new category form
                disableNewCategory();
            }
        });

        // Initialize: both should be enabled initially
        enableExistingCategory();
        disableNewCategory();

    // Cover image preview
        const coverInput = document.getElementById('cover_image');
        const coverLabel = document.getElementById('coverLabel');
        const coverFileName = document.getElementById('coverFileName');

        coverInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file
                if (!file.type.startsWith('image/')) {
                    alert('Silakan pilih file gambar yang valid!');
                    resetCoverInput();
                    return;
                }
                
                if (file.size > 30 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 30MB.');
                    resetCoverInput();
                    return;
                }
                
                // Show file name
                coverFileName.textContent = `1 file dipilih: ${file.name}`;
                coverFileName.style.display = 'block';
                
                // Update label
                coverLabel.innerHTML = '<i class="fas fa-check me-2"></i>Cover Dipilih';
                coverLabel.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
                
                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const coverPreviewGrid = document.getElementById('coverPreviewGrid');
                    coverPreviewGrid.innerHTML = `
                        <div class="photo-item" id="coverPhotoItem">
                            <img src="${e.target.result}" alt="Cover Preview">
                            <div class="photo-actions">
                                <button type="button" class="photo-preview-btn" onclick="previewFullscreen('${e.target.result}')" title="Preview Fullscreen">
                                    <i class="fas fa-expand"></i>
                                </button>
                                <button type="button" class="photo-remove" onclick="removeCover()" title="Hapus Cover">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                resetCoverInput();
            }
        });

        function resetCoverInput() {
            coverInput.value = '';
            coverFileName.style.display = 'none';
            document.getElementById('coverPreviewGrid').innerHTML = '';
            coverLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Cover Image';
            coverLabel.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        }

        // Multiple photos preview - Global variables to store all selected photos
        window.allSelectedPhotos = []; // Store all selected photos (make it global)
        let photoCounter = 0; // Counter for unique photo IDs
        
        const fotosInput = document.getElementById('fotos');
        const fotosLabel = document.querySelector('label[for="fotos"]');
        const fotosFileName = document.getElementById('fotosFileName');
        const multiplePhotosPreview = document.getElementById('multiplePhotosPreview');

        fotosInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            
            if (files.length > 0) {
                console.log('Files selected:', files.length);
                
                // Process each file
                files.forEach((file, index) => {
                    console.log('Processing file:', file.name, 'Type:', file.type, 'Size:', file.size);
                    
                    if (file.type.startsWith('image/')) {
                        if (file.size > 30 * 1024 * 1024) {
                            alert(`File ${file.name} terlalu besar! Maksimal 30MB.`);
                            return;
                        }
                        
                        // Create photo data
                        const photoData = {
                            id: photoCounter++,
                            file: file,
                            src: null,
                            name: file.name
                        };
                        
                        // Add to array
                        window.allSelectedPhotos.push(photoData);
                        console.log('Added to array:', photoData);
                        
                        // Create preview with loading
                        createPhotoPreviewWithLoading(photoData);
                        
                        // Read file
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            console.log('FileReader onload for:', file.name);
                            console.log('Result length:', e.target.result.length);
                            console.log('Result starts with:', e.target.result.substring(0, 50));
                            
                            if (e.target.result && e.target.result.startsWith('data:image/')) {
                                photoData.src = e.target.result;
                                updatePhotoPreviewImage(photoData.id, e.target.result);
                                updateFotosDisplay();
                                console.log('Photo preview updated successfully');
                            } else {
                                console.error('Invalid file data');
                                showPhotoError(photoData.id, 'Invalid file data');
                            }
                        };
                        
                        reader.onerror = function(e) {
                            console.error('FileReader error:', e);
                            showPhotoError(photoData.id, 'Failed to read file');
                        };
                        
                        reader.readAsDataURL(file);
                    } else {
                        alert(`File ${file.name} bukan gambar yang valid.`);
                    }
                });
                
                // Clear input
                fotosInput.value = '';
            }
        });

        function createPhotoPreviewWithLoading(photoData) {
            console.log('Creating photo preview with loading for:', photoData.name);
            
            const photoItem = document.createElement('div');
            photoItem.className = 'photo-item';
            photoItem.setAttribute('data-photo-id', photoData.id);
            
            // Create loading placeholder
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'photo-loading';
            loadingDiv.style.cssText = 'width: 100%; height: 120px; background: #f8f9fa; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #6c757d; font-size: 12px; border: 2px dashed #dee2e6;';
            loadingDiv.innerHTML = '<div style="width: 20px; height: 20px; border: 2px solid #6c757d; border-top: 2px solid transparent; border-radius: 50%; animation: spin 1s linear infinite; margin-bottom: 8px;"></div><div>Loading...</div>';
            
            // Create remove button
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'photo-remove';
            removeButton.setAttribute('data-photo-id', photoData.id);
            removeButton.innerHTML = '<i class="fas fa-times"></i>';
            removeButton.addEventListener('click', function() {
                removeMultiplePhoto(photoData.id);
            });
            
            // Append elements
            photoItem.appendChild(loadingDiv);
            photoItem.appendChild(removeButton);
            multiplePhotosPreview.appendChild(photoItem);
            
            console.log('Photo preview with loading created');
        }

        function updatePhotoPreviewImage(photoId, src) {
            console.log('Updating photo preview image for ID:', photoId);
            
            const photoItem = document.querySelector(`[data-photo-id="${photoId}"]`);
            if (!photoItem) {
                console.error('Photo item not found for ID:', photoId);
                return;
            }
            
            // Remove loading placeholder
            const loadingDiv = photoItem.querySelector('.photo-loading');
            if (loadingDiv) {
                loadingDiv.remove();
            }
            
            // Create image element
            const img = document.createElement('img');
            img.src = src;
            img.alt = 'Photo preview';
            img.style.cssText = 'width: 100%; height: 120px; object-fit: cover; display: block;';
            
            // Add error handler
            img.onerror = function() {
                console.error('Image failed to load:', this.src);
                this.style.display = 'none';
                const errorDiv = document.createElement('div');
                errorDiv.style.cssText = 'width: 100%; height: 120px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dc3545; font-size: 12px; border: 2px solid #dc3545;';
                errorDiv.textContent = 'Failed to load';
                photoItem.insertBefore(errorDiv, photoItem.querySelector('.photo-remove'));
            };
            
            // Add load handler
            img.onload = function() {
                console.log('Image loaded successfully for ID:', photoId);
            };
            
            // Create photo actions container
            const photoActions = document.createElement('div');
            photoActions.className = 'photo-actions';
            
            // Create fullscreen button
            const fullscreenBtn = document.createElement('button');
            fullscreenBtn.type = 'button';
            fullscreenBtn.className = 'photo-preview-btn';
            fullscreenBtn.title = 'Preview Fullscreen';
            fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
            fullscreenBtn.addEventListener('click', function() {
                previewFullscreen(src);
            });
            
            // Create remove button
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'photo-remove';
            removeBtn.title = 'Hapus Foto';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.addEventListener('click', function() {
                removeMultiplePhoto(photoId);
            });
            
            // Add buttons to actions container
            photoActions.appendChild(fullscreenBtn);
            photoActions.appendChild(removeBtn);
            
            // Insert image and actions
            photoItem.insertBefore(img, photoItem.querySelector('.photo-remove'));
            photoItem.insertBefore(photoActions, photoItem.querySelector('.photo-remove'));
            
            // Remove the old remove button
            const oldRemoveBtn = photoItem.querySelector('.photo-remove');
            if (oldRemoveBtn) {
                oldRemoveBtn.remove();
            }
        }

        function showPhotoError(photoId, message) {
            console.log('Showing photo error for ID:', photoId, 'Message:', message);
            
            const photoItem = document.querySelector(`[data-photo-id="${photoId}"]`);
            if (!photoItem) return;
            
            // Remove loading placeholder
            const loadingDiv = photoItem.querySelector('.photo-loading');
            if (loadingDiv) {
                loadingDiv.remove();
            }
            
            // Create error message
            const errorDiv = document.createElement('div');
            errorDiv.style.cssText = 'width: 100%; height: 120px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dc3545; font-size: 12px; border: 2px solid #dc3545;';
            errorDiv.textContent = message;
            photoItem.insertBefore(errorDiv, photoItem.querySelector('.photo-remove'));
        }

        function updateFotosDisplay() {
            const totalPhotos = window.allSelectedPhotos.length;
            
            if (totalPhotos > 0) {
                // Show file names
                const fileNames = window.allSelectedPhotos.map(p => p.name).join(', ');
                fotosFileName.textContent = `${totalPhotos} file dipilih: ${fileNames}`;
                fotosFileName.style.display = 'block';
                
                // Update label dynamically
                if (totalPhotos === 1) {
                    fotosLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Tambah Foto Lain';
                } else {
                    fotosLabel.innerHTML = `<i class="fas fa-check me-2"></i>Tambah Foto Lain (${totalPhotos} foto)`;
                }
                fotosLabel.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
                
                // Update the file input to include all selected files
                updateFileInput();
            } else {
                resetFotosInput();
            }
        }

        function updateFileInput() {
            // For now, we'll rely on the form submission to handle the files
            // The files are stored in window.allSelectedPhotos array
            // We'll create a custom form submission that includes these files
        }

        function updateFileInputBeforeSubmit() {
            // Create a new file input with all selected files
            const newFileInput = document.createElement('input');
            newFileInput.type = 'file';
            newFileInput.name = 'fotos[]';
            newFileInput.multiple = true;
            newFileInput.style.display = 'none';
            
            // Try to use DataTransfer if available, otherwise use alternative method
            try {
                const dataTransfer = new DataTransfer();
                
                // Add all selected files
                window.allSelectedPhotos.forEach(photo => {
                    dataTransfer.items.add(photo.file);
                });
                
                // Set files to the new input
                newFileInput.files = dataTransfer.files;
            } catch (error) {
                console.error('DataTransfer not supported, using alternative method:', error);
                // Alternative: create individual file inputs for each file
                window.allSelectedPhotos.forEach((photo, index) => {
                    const fileInput = document.createElement('input');
                    fileInput.type = 'file';
                    fileInput.name = 'fotos[]';
                    fileInput.style.display = 'none';
                    
                    // Create a new FileList-like object
                    const fileList = {
                        0: photo.file,
                        length: 1,
                        item: function(index) {
                            return index === 0 ? photo.file : null;
                        }
                    };
                    
                    // Set the file
                    Object.defineProperty(fileInput, 'files', {
                        value: fileList,
                        writable: false
                    });
                    
                    newFileInput.parentNode.appendChild(fileInput);
                });
            }
            
            // Replace the original file input
            const originalInput = document.getElementById('fotos');
            originalInput.parentNode.replaceChild(newFileInput, originalInput);
            newFileInput.id = 'fotos';
        }

        function removeMultiplePhoto(photoId) {
            // Remove from allSelectedPhotos array
            window.allSelectedPhotos = window.allSelectedPhotos.filter(photo => photo.id !== photoId);
            
            // Remove from DOM
            const photoElement = document.querySelector(`[data-photo-id="${photoId}"]`);
            if (photoElement) {
                photoElement.remove();
            }
            
            // Update display
            updateFotosDisplay();
        }

        function resetFotosInput() {
            window.allSelectedPhotos = []; // Clear all selected photos
            fotosInput.value = '';
            fotosFileName.style.display = 'none';
            multiplePhotosPreview.innerHTML = '';
            fotosLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Foto Baru';
            fotosLabel.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        }

        // Photo selection modal
        const selectPhotosBtn = document.getElementById('selectPhotosBtn');
        const photoSelectionModal = new bootstrap.Modal(document.getElementById('photoSelectionModal'));
        const existingPhotosPreview = document.getElementById('existingPhotosPreview');
        const availablePhotosContainer = document.getElementById('availablePhotosContainer');
        const unavailablePhotosContainer = document.getElementById('unavailablePhotosContainer');
        const selectedCount = document.getElementById('selectedCount');
        const confirmPhotoSelection = document.getElementById('confirmPhotoSelection');
        
        let selectedPhotos = [];
        let allPhotos = [];

        // Open modal when button is clicked
        selectPhotosBtn.addEventListener('click', function() {
            // Show loading state
            availablePhotosContainer.innerHTML = `
                <div class="col-12">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat foto...</p>
                    </div>
                </div>
            `;
            unavailablePhotosContainer.innerHTML = '';
            
            photoSelectionModal.show();
            loadPhotos();
        });

        // Load photos from server
        async function loadPhotos() {
            try {
                console.log('Loading photos...');
                const response = await fetch('/api/photos-for-gallery');
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Photos data:', data);
                allPhotos = data;
                renderPhotos();
            } catch (error) {
                console.error('Error loading photos:', error);
                alert('Gagal memuat foto: ' + error.message);
                
                // Show error message in modal
                availablePhotosContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Gagal memuat foto: ${error.message}
                        </div>
                    </div>
                `;
            }
        }

        // Render photos in modal
        function renderPhotos() {
            console.log('Rendering photos, total:', allPhotos.length);
            
            const availablePhotos = allPhotos.filter(photo => !photo.gallery_id);
            const unavailablePhotos = allPhotos.filter(photo => photo.gallery_id);
            
            console.log('Available photos:', availablePhotos.length);
            console.log('Unavailable photos:', unavailablePhotos.length);

            // Render available photos
            availablePhotosContainer.innerHTML = '';
            if (availablePhotos.length === 0) {
                availablePhotosContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada foto yang tersedia untuk ditambahkan ke gallery.
                        </div>
                    </div>
                `;
            } else {
                availablePhotos.forEach(photo => {
                    const photoCard = createPhotoCard(photo, false);
                    availablePhotosContainer.appendChild(photoCard);
                });
            }

            // Render unavailable photos
            unavailablePhotosContainer.innerHTML = '';
            if (unavailablePhotos.length === 0) {
                unavailablePhotosContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Semua foto tersedia untuk ditambahkan ke gallery.
                        </div>
                    </div>
                `;
            } else {
                unavailablePhotos.forEach(photo => {
                    const photoCard = createPhotoCard(photo, true);
                    unavailablePhotosContainer.appendChild(photoCard);
                });
            }
        }

        // Create photo card element
        function createPhotoCard(photo, isUnavailable) {
            const col = document.createElement('div');
            col.className = 'col-md-4 col-lg-3';
            
            const card = document.createElement('div');
            card.className = `photo-card ${isUnavailable ? 'unavailable' : ''}`;
            card.dataset.photoId = photo.id;
            
            if (!isUnavailable) {
                card.addEventListener('click', function() {
                    togglePhotoSelection(photo.id, card);
                });
            }

            const imageUrl = photo.file_path ? `/storage/${photo.file_path}` : '/images/no-image.jpg';
            const title = photo.judul || `Foto ${photo.id}`;
            const description = photo.deskripsi || 'Tidak ada deskripsi';
            const category = photo.kategori ? photo.kategori.nama : 'Tanpa Kategori';
            const user = photo.user ? photo.user.nama : 'Administrator';
            const date = new Date(photo.created_at).toLocaleDateString('id-ID');
            const galleryName = photo.gallery ? photo.gallery.nama : 'Gallery Tidak Diketahui';

            card.innerHTML = `
                <div class="position-relative">
                    <img src="${imageUrl}" alt="${title}">
                    <div class="photo-badge ${isUnavailable ? 'gallery' : ''}">${isUnavailable ? 'Gallery' : 'Foto'}</div>
                    ${!isUnavailable ? `
                        <div class="photo-actions" style="position: absolute; top: 5px; right: 5px;">
                            <button type="button" class="photo-preview-btn" onclick="previewFullscreen('${imageUrl}')" title="Preview Fullscreen">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    ` : ''}
                </div>
                <div class="photo-card-body">
                    <div class="photo-card-title">${title}</div>
                    <div class="photo-card-description">${description}</div>
                    <div class="photo-card-meta">
                        <span><i class="fas fa-user"></i> ${user}</span>
                        <span><i class="fas fa-tag"></i> ${category}</span>
                        <span><i class="fas fa-calendar"></i> ${date}</span>
                    </div>
                    ${isUnavailable ? `
                        <div class="gallery-info">
                            <i class="fas fa-folder"></i>
                            <span>Gallery: ${galleryName}</span>
                        </div>
                        <a href="/view/gallery/${photo.gallery_id}" class="view-gallery-btn" target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>Lihat Gallery
                        </a>
                    ` : ''}
                </div>
            `;

            col.appendChild(card);
            return col;
        }

        // Toggle photo selection
        function togglePhotoSelection(photoId, cardElement) {
            const index = selectedPhotos.findIndex(p => p.id === photoId);
            
            if (index > -1) {
                // Remove from selection
                selectedPhotos.splice(index, 1);
                cardElement.classList.remove('selected');
            } else {
                // Add to selection
                const photo = allPhotos.find(p => p.id === photoId);
                selectedPhotos.push(photo);
                cardElement.classList.add('selected');
            }
            
            updateSelectedCount();
        }

        // Update selected count
        function updateSelectedCount() {
            selectedCount.textContent = selectedPhotos.length;
        }

        // Confirm photo selection
        confirmPhotoSelection.addEventListener('click', function() {
            if (selectedPhotos.length === 0) {
                alert('Pilih minimal satu foto!');
                return;
            }
            
            // Update preview
            updateSelectedPhotosPreview();
            
            // Add hidden inputs to form for selected photos
            addSelectedPhotosToForm();
            
            // Close modal
            photoSelectionModal.hide();
        });

        // Add selected photos to form as hidden inputs
        function addSelectedPhotosToForm() {
            // Remove existing hidden inputs for existing_photos
            const existingInputs = document.querySelectorAll('input[name="existing_photos[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Add new hidden inputs for each selected photo
            const form = document.getElementById('galleryForm');
            selectedPhotos.forEach(photo => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'existing_photos[]';
                input.value = photo.id;
                form.appendChild(input);
            });
            
            console.log('Added', selectedPhotos.length, 'photos to form');
        }

        // Update selected photos preview
        function updateSelectedPhotosPreview() {
            existingPhotosPreview.innerHTML = '';
            
            if (selectedPhotos.length === 0) {
                existingPhotosPreview.innerHTML = '<p style="color: #6c757d; text-align: center; padding: 20px;">Belum ada foto yang dipilih</p>';
                return;
            }
            
            selectedPhotos.forEach(photo => {
                const imageUrl = photo.file_path ? `/storage/${photo.file_path}` : '/images/no-image.jpg';
                const title = photo.judul || `Foto ${photo.id}`;
                const category = photo.kategori ? photo.kategori.nama : 'Tanpa Kategori';
                
                const selectedItem = document.createElement('div');
                selectedItem.className = 'selected-photo-item';
                selectedItem.innerHTML = `
                    <img src="${imageUrl}" alt="${title}">
                    <div class="selected-photo-info">
                        <div class="selected-photo-title" title="${title}">${title}</div>
                        <span class="selected-photo-badge">
                            <i class="fas fa-check-circle me-1"></i>Terpilih
                        </span>
                    </div>
                    <button type="button" class="remove-selected" data-photo-id="${photo.id}" title="Hapus dari pilihan">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                // Add event listener to remove button
                const removeButton = selectedItem.querySelector('.remove-selected');
                removeButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    removeSelectedPhoto(photo.id);
                });
                
                // Add click to preview fullscreen
                const img = selectedItem.querySelector('img');
                img.addEventListener('click', function() {
                    previewFullscreen(imageUrl);
                });
                img.style.cursor = 'pointer';
                
                existingPhotosPreview.appendChild(selectedItem);
            });
        }

        // Function to remove selected photo from collection
        function removeSelectedPhoto(photoId) {
            console.log('Removing selected photo:', photoId);
            selectedPhotos = selectedPhotos.filter(p => p.id !== photoId);
            updateSelectedPhotosPreview();
            
            // Update hidden inputs in form
            addSelectedPhotosToForm();
            
            // Update modal selection state
            const card = document.querySelector(`[data-photo-id="${photoId}"]`);
            if (card) {
                card.classList.remove('selected');
            }
        }

        // Form validation
        document.getElementById('galleryForm').addEventListener('submit', function(e) {
            const newPhotos = window.allSelectedPhotos.length;
            const existingPhotos = selectedPhotos.length;
            const coverImage = document.getElementById('cover_image').files.length;
            const selectedKategori = kategoriSelect.value;
            const selectedOption = kategoriSelect.options[kategoriSelect.selectedIndex];
            
            // Debug logging
            console.log('Form submission debug:');
            console.log('New photos:', newPhotos);
            console.log('Existing photos:', existingPhotos);
            console.log('Cover image:', coverImage);
            console.log('Selected kategori:', selectedKategori);

            console.log('All selected photos:', window.allSelectedPhotos);
            console.log('Selected photos:', selectedPhotos);
            
            // Check if at least one photo is provided (new or existing)
            if (newPhotos === 0 && existingPhotos === 0) {
                e.preventDefault();
                alert('Anda harus memilih minimal satu foto - baik foto yang sudah ada atau upload foto baru!');
                return false;
            }
            
            // Handle new category creation
            if (selectedOption && selectedOption.dataset.newCategory === 'true') {
                // Add new category data to form
                const newCategoryNamaInput = document.createElement('input');
                newCategoryNamaInput.type = 'hidden';
                newCategoryNamaInput.name = 'new_kategori_nama';
                newCategoryNamaInput.value = selectedOption.dataset.nama;
                this.appendChild(newCategoryNamaInput);

                const newCategoryDeskripsiInput = document.createElement('input');
                newCategoryDeskripsiInput.type = 'hidden';
                newCategoryDeskripsiInput.name = 'new_kategori_deskripsi';
                newCategoryDeskripsiInput.value = selectedOption.dataset.deskripsi || '';
                this.appendChild(newCategoryDeskripsiInput);

                // Clear the kategori_id since we're creating a new one
                kategoriSelect.value = '';
            }
            
            // If no cover image is provided, warn user that first photo will be used as cover
            if (coverImage === 0 && (newPhotos > 0 || existingPhotos > 0)) {
                const confirmMessage = 'Anda belum memilih cover image. Foto pertama yang dipilih akan menjadi cover gallery. Lanjutkan?';
                if (!confirm(confirmMessage)) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Update the file input with all selected photos before submission
            updateFileInputBeforeSubmit();
            
            // Hidden inputs for existing photos are already added by addSelectedPhotosToForm()
            // No need to add them again here
        });
    });

    // Global functions for fullscreen modal
    let currentZoom = 1;
    let isDragging = false;
    let startX, startY, translateX = 0, translateY = 0;

    // Remove cover function
    function removeCover() {
        resetCoverInput();
    }

    // Fullscreen preview function
    function previewFullscreen(imageSrc) {
        const fullscreenImg = document.getElementById('fullscreenImage');
        const modal = document.getElementById('fullscreenModal');
        
        if (imageSrc) {
            fullscreenImg.src = imageSrc;
        } else {
            // Use current preview image
            const previewImg = document.getElementById('coverPreviewImg');
            if (previewImg.src) {
                fullscreenImg.src = previewImg.src;
            } else {
                alert('Tidak ada gambar untuk ditampilkan!');
                return;
            }
        }
        
        modal.style.display = 'block';
        resetZoom();
        document.body.style.overflow = 'hidden';
    }

    // Close fullscreen
    function closeFullscreen() {
        document.getElementById('fullscreenModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Zoom functions
    function zoomIn() {
        currentZoom = Math.min(currentZoom * 1.2, 5);
        updateZoom();
    }

    function zoomOut() {
        currentZoom = Math.max(currentZoom / 1.2, 0.1);
        updateZoom();
    }

    function resetZoom() {
        currentZoom = 1;
        translateX = 0;
        translateY = 0;
        updateZoom();
    }

    function updateZoom() {
        const img = document.getElementById('fullscreenImage');
        const zoomInfo = document.getElementById('zoomInfo');
        
        img.style.transform = `scale(${currentZoom}) translate(${translateX}px, ${translateY}px)`;
        zoomInfo.textContent = `Zoom: ${Math.round(currentZoom * 100)}%`;
    }

    // Mouse wheel zoom
    document.getElementById('fullscreenImage').addEventListener('wheel', function(e) {
        e.preventDefault();
        if (e.deltaY < 0) {
            zoomIn();
        } else {
            zoomOut();
        }
    });

    // Drag functionality
    document.getElementById('fullscreenImage').addEventListener('mousedown', function(e) {
        isDragging = true;
        startX = e.clientX - translateX;
        startY = e.clientY - translateY;
        this.style.cursor = 'grabbing';
    });

    document.addEventListener('mousemove', function(e) {
        if (isDragging) {
            translateX = e.clientX - startX;
            translateY = e.clientY - startY;
            updateZoom();
        }
    });

    document.addEventListener('mouseup', function() {
        if (isDragging) {
            isDragging = false;
            document.getElementById('fullscreenImage').style.cursor = 'grab';
        }
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFullscreen();
        }
    });

    // Close modal on background click
    document.getElementById('fullscreenModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeFullscreen();
        }
    });
</script>
@endsection 