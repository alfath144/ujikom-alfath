@extends('layouts.admin')

@section('title', 'Edit Gallery')

@section('page-title', 'Edit Gallery')

@section('styles')
<style>
    .btn-warning {
        background: #000;
        border: 2px solid #000;
        color: white;
    }
    .btn-warning:hover {
        background: #333;
        border-color: #333;
        color: white;
    }
    .info-box {
        background: #f8f9fa;
        border-left: 4px solid #000;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .upload-area {
        border: 2px dashed #ddd;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .upload-area:hover {
        border-color: #000;
        background-color: #f8f9fa;
    }
    .upload-area.dragover {
        border-color: #000;
        background-color: #f0f0f0;
    }
    .photo-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        margin-top: 15px;
    }
    .photo-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .photo-item:hover {
        transform: scale(1.05);
    }
    
    .photo-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }
    
    .photo-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 3px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .photo-item:hover .photo-actions {
        opacity: 1;
    }
    
    .photo-remove, .photo-preview-btn {
        background: rgba(0, 0, 0, 0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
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
    
    .photo-preview-btn {
        background: rgba(13, 110, 253, 0.9);
    }
    
    .photo-remove:hover, .photo-preview-btn:hover {
        transform: scale(1.1);
    }
    .cover-upload-container {
        position: relative;
    }
    
    .cover-preview-container {
        margin-top: 10px;
        min-height: 200px;
        border: 2px dashed #ddd;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .cover-preview-container:hover {
        border-color: #000;
        background-color: #f8f9fa;
    }
    
    .cover-preview {
        position: relative;
        max-width: 300px;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .cover-preview img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .photo-preview-container {
        position: relative;
    }
    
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
    
    .cover-upload-text {
        text-align: center;
        padding: 20px;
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
    
    /* File Input Wrapper Styles */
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
        background: #000;
        color: white;
        border: 2px solid #000;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .file-input-label:hover {
        background: #333;
        border-color: #333;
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
    
    /* Photo selection modal styling */
    .photo-card {
        border: 2px solid #333;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        background: #1a1a1a;
        margin-bottom: 20px;
        color: white;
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
        background: #1a1a1a;
    }
    
    .photo-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: white;
    }
    
    .photo-card-description {
        font-size: 0.8rem;
        color: #ccc;
        margin-bottom: 10px;
    }
    
    .photo-card-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.75rem;
        color: #ccc;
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
    
    .photo-badge.current-gallery {
        background: #28a745;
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
        background: #333;
        border: 1px solid #555;
        border-radius: 8px;
        padding: 8px 12px;
        margin-top: 8px;
        font-size: 0.75rem;
        color: #ccc;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .gallery-info i {
        color: #ccc;
        font-size: 0.8rem;
    }
    
    .current-gallery-info {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        border-radius: 4px;
        padding: 8px;
        margin-top: 8px;
        font-size: 0.8rem;
        color: #155724;
        text-align: center;
    }
    
    /* Fixed Modal Footer Styles */
    .modal-footer.fixed-footer {
        position: fixed !important;
        bottom: 0 !important;
        right: 0 !important;
        left: 0 !important;
        background: #1a1a1a !important;
        border-top: 1px solid #333 !important;
        padding: 15px 20px !important;
        z-index: 1055 !important;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.3) !important;
        margin: 0 !important;
        color: white !important;
    }
    
    /* Ensure modal body has enough padding for fixed footer */
    .modal-body.with-fixed-footer {
        padding-bottom: 80px !important;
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
        background: #2a2a2a;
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
        background: #2a2a2a;
        color: white;
    }
    
    .selected-photo-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 4px;
        color: white;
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
    .existing-photos {
        background: #1a1a1a;
        border: 1px solid #333;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        color: white;
        }
        .existing-photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .existing-photo-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .existing-photo-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .existing-photo-overlay {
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
        .existing-photo-item:hover .existing-photo-overlay {
            opacity: 1;
        }
        .existing-photo-actions {
            display: flex;
            gap: 8px;
        }
    
    /* Form elements dark theme */
    .form-control {
        background: #2a2a2a !important;
        border: 1px solid #333 !important;
        color: white !important;
    }
    
    .form-control:focus {
        background: #2a2a2a !important;
        border-color: #000 !important;
        color: white !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.25) !important;
    }
    
    .form-select {
        background: #2a2a2a !important;
        border: 1px solid #333 !important;
        color: white !important;
    }
    
    .form-select:focus {
        background: #2a2a2a !important;
        border-color: #000 !important;
        color: white !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.25) !important;
    }
    
    .form-label {
        color: white !important;
    }
    
    .form-text {
        color: #ccc !important;
    }
    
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
    
    /* Button styles to ensure clickability */
    .btn {
        cursor: pointer !important;
        pointer-events: auto !important;
        user-select: none !important;
    }
    
    .btn:hover {
        opacity: 0.8 !important;
        transform: translateY(-1px) !important;
    }
    
    .btn:active {
        transform: translateY(0) !important;
    }
    
    /* Ensure form is submittable */
    #galleryForm {
        pointer-events: auto !important;
    }
    
    /* Remove any potential blocking styles */
    * {
        pointer-events: auto !important;
    }
    
    /* New Update Button Styles */
    #newUpdateBtn {
        background: #007bff !important;
        border: 2px solid #007bff !important;
        color: white !important;
        padding: 12px 24px !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        cursor: pointer !important;
        pointer-events: auto !important;
        z-index: 9999 !important;
        position: relative !important;
        display: inline-block !important;
        transition: all 0.3s ease !important;
        text-decoration: none !important;
        user-select: none !important;
        touch-action: manipulation !important;
    }
    
    #newUpdateBtn:hover {
        background: #0056b3 !important;
        border-color: #0056b3 !important;
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3) !important;
        text-decoration: none !important;
    }
    
    #newUpdateBtn:active {
        transform: translateY(0) !important;
        background: #004085 !important;
        border-color: #004085 !important;
    }
    
    #newUpdateBtn:focus {
        outline: 3px solid rgba(0, 123, 255, 0.5) !important;
        outline-offset: 2px !important;
    }
    
    #newUpdateBtn:disabled {
        background: #6c757d !important;
        border-color: #6c757d !important;
        cursor: not-allowed !important;
        transform: none !important;
        box-shadow: none !important;
    }
    
    /* Ensure no overlay is blocking the button */
    #newUpdateBtn::before,
    #newUpdateBtn::after {
        display: none !important;
    }
    
    /* Make sure button container doesn't block clicks */
    .d-flex.justify-content-between {
        position: relative !important;
        z-index: 1 !important;
    }
    
    .d-flex.justify-content-between > div {
        position: relative !important;
        z-index: 2 !important;
    }
    </style>
</head>
<body style="background: #1a1a1a; color: white;">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card" style="background: #1a1a1a; border: 1px solid #333; color: white;">
                    <div class="card-header" style="background: #2a2a2a; border-bottom: 1px solid #333; color: white;">
                        <h3 class="mb-0" style="color: white;">
                            <i class="fas fa-edit me-2"></i>
                            Edit Gallery: {{ $gallery->nama }}
                        </h3>
                    </div>
                    <div class="card-body" style="background: #1a1a1a; color: white;">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="info-box" style="background: #2a2a2a; border-left: 4px solid #000; color: white;">
                            <h6 class="mb-2" style="color: white;">
                                <i class="fas fa-info-circle me-2" style="color: #000;"></i>
                                Informasi Gallery
                            </h6>
                            <p class="mb-1" style="color: white;">
                                <strong>Dibuat:</strong> {{ $gallery->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="mb-1" style="color: white;">
                                <strong>Terakhir diupdate:</strong> {{ $gallery->updated_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="mb-0" style="color: white;">
                                <strong>Jumlah foto saat ini:</strong> {{ $gallery->fotos->count() }} foto
                            </p>
                        </div>

                        <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" id="galleryForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Hidden input to flag cover deletion -->
                            <input type="hidden" name="remove_cover" id="removeCoverFlag" value="0">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label" style="color: white;">
                                            <i class="fas fa-tag me-2"></i>
                                            Nama Gallery <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nama') is-invalid @enderror" 
                                               id="nama" 
                                               name="nama" 
                                               value="{{ old('nama', $gallery->nama) }}" 
                                               placeholder="Masukkan nama gallery"
                                               required
                                               style="background: #2a2a2a; border: 1px solid #333; color: white;">
                                        @error('nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="kategori_id" class="form-label">
                                            <i class="fas fa-folder me-2"></i>
                                            Kategori <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                                id="kategori_id" 
                                                name="kategori_id" 
                                                required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}" 
                                                        {{ old('kategori_id', $gallery->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="deskripsi" class="form-label">
                                            <i class="fas fa-align-left me-2"></i>
                                            Deskripsi
                                        </label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" 
                                                  name="deskripsi" 
                                                  rows="4" 
                                                  placeholder="Masukkan deskripsi gallery (opsional)">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="cover_image" class="form-label">
                                            <i class="fas fa-image me-2"></i>
                                            Cover Image <span class="text-muted">(Opsional)</span>
                                        </label>
                                        <div class="file-input-wrapper">
                                            <label for="cover_image" class="file-input-label" id="coverLabel">
                                                <i class="fas fa-cloud-upload-alt me-2"></i>
                                                @if($gallery->cover_image)
                                                    Pilih Cover Image Lain
                                                @else
                                                    Pilih Cover Image
                                                @endif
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
                                            <strong>Cover Manual (Opsional):</strong> Upload gambar khusus untuk cover gallery (maksimal 30MB).<br>
                                            <strong>Jika dikosongkan:</strong> Gallery akan otomatis menggunakan foto terakhir sebagai cover dan selalu update ke foto terbaru.<br>
                                            <strong>Jika diisi:</strong> Cover manual akan tetap digunakan sampai Anda hapus atau ganti.
                                        </div>
                                        
                                        <!-- Cover Preview Grid -->
                                        <div class="multiple-photos-preview" id="coverPreviewGrid">
                                            @if($gallery->cover_image)
                                                <div class="photo-item" id="coverPhotoItem">
                                                    <img src="{{ $gallery->cover_image_url }}" alt="Cover Preview">
                                                    <div class="photo-actions">
                                                        <button type="button" class="photo-preview-btn" onclick="previewFullscreen('{{ $gallery->cover_image_url }}')" title="Preview Fullscreen">
                                                            <i class="fas fa-expand"></i>
                                                        </button>
                                                        <button type="button" class="photo-remove" onclick="removeCover()" title="Hapus Cover">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="fotos" class="form-label">
                                            <i class="fas fa-images me-2"></i>
                                            Upload Foto Baru <span class="text-muted">(Opsional)</span>
                                        </label>
                                        <div class="file-input-wrapper">
                                            <label for="fotos" class="file-input-label" id="fotosLabel">
                                                <i class="fas fa-cloud-upload-alt me-2"></i>
                                                Pilih Foto Baru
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
                                            Upload foto baru untuk ditambahkan ke gallery (maksimal 30MB per foto). Opsional jika Anda sudah memilih foto yang sudah ada di bawah.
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
                                        Pilih Foto yang Sudah Ada
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-folder-open me-2"></i>
                                            Foto dari Koleksi <span class="text-muted">(Opsional)</span>
                                        </label>
                                        
                                        <!-- Photo Selection Button -->
                                        <div class="file-input-wrapper">
                                            <button type="button" class="file-input-label" id="selectPhotosBtn">
                                                <i class="fas fa-images me-2"></i>
                                                Pilih Foto dari Koleksi
                                            </button>
                                        </div>
                                        
                                        <div class="form-text">
                                            <strong>Pilih minimal satu foto</strong> - Anda bisa memilih foto yang sudah ada, upload foto baru, atau kombinasi keduanya.
                                        </div>
                                        
                                        <!-- Selected Existing Photos Preview -->
                                        <div class="existing-photos-preview" id="existingPhotosPreview"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Existing Photos Section -->
                            @if($gallery->fotos->count() > 0)
                                <div class="existing-photos">
                                    <h5 class="mb-3">
                                        <i class="fas fa-images me-2"></i>
                                        Foto yang Sudah Ada ({{ $gallery->fotos->count() }} foto)
                                    </h5>
                                    <div class="existing-photo-grid">
                                        @foreach($gallery->fotos as $foto)
                                            <div class="existing-photo-item">
                                                @if($foto->file_path)
                                                    <img src="{{ $foto->image_url }}" 
                                                         alt="{{ $foto->judul ?? 'Foto' }}">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="height: 150px;">
                                                        <i class="fas fa-image fa-2x text-muted"></i>
                                                    </div>
                                                @endif
                                                
                                                <div class="existing-photo-overlay">
                                                    <div class="existing-photo-actions">
                                                        <button type="button" class="btn btn-sm btn-info" onclick="previewFullscreen('{{ $foto->image_url }}')" title="Preview Fullscreen">
                                                            <i class="fas fa-expand"></i>
                                                        </button>
                                                        <a href="#" class="btn btn-sm btn-secondary" title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <form action="{{ route('galleries.removePhoto', ['gallery' => $gallery->id, 'photo' => $foto->id]) }}" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini dari gallery?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Foto">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text mt-2">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Hover pada foto untuk melihat opsi aksi
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('galleries.show', $gallery->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Kembali ke Detail
                                </a>
                                <div>
                                    <a href="{{ route('galleries.index') }}" class="btn btn-outline-secondary me-2">
                                        <i class="fas fa-list me-2"></i>
                                        Lihat Semua
                                    </a>
                                    <button type="button" class="btn btn-primary" id="newUpdateBtn" onclick="updateGallery()">
                                        <i class="fas fa-save me-2"></i>
                                        Update Gallery
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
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

                        <!-- Photos Already in Gallery Section -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-lock me-2"></i>
                                Foto yang Sudah Berada di Gallery
                            </h6>
                            <p class="text-muted mb-3">Foto-foto ini sudah ada di gallery ini atau digunakan di gallery lain</p>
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
    // Global variables for fullscreen modal
    let currentZoom = 1;
    let isDragging = false;
    let startX, startY, translateX = 0, translateY = 0;

    // New Update Gallery Function
    function updateGallery() {
        console.log('=== UPDATE GALLERY FUNCTION CALLED ===');
        
        // Get form
        const form = document.getElementById('galleryForm');
        if (!form) {
            alert('Form tidak ditemukan!');
            return;
        }
        
        // FORCE CHECK AND FIX FORM ACTION AND METHOD
        const expectedAction = '{{ route("galleries.update", $gallery->id) }}';
        console.log('Expected action:', expectedAction);
        console.log('Current action:', form.action);
        
        // FORCE form action to be correct
        if (!form.action.includes('/admin/galleries/{{ $gallery->id }}')) {
            console.error('CRITICAL ERROR: Form action is WRONG!');
            console.error('Expected:', expectedAction);
            console.error('Got:', form.action);
            alert('CRITICAL ERROR: Form action salah! Form akan diarahkan ke URL yang benar.');
            form.action = expectedAction;
        }
        
        // CHECK FORM METHOD AND ACTION
        console.log('Form action:', form.action);
        console.log('Form method:', form.method);
        
        // Check _method input - REMOVE OLD ONES FIRST
        const oldMethodInputs = form.querySelectorAll('input[name="_method"]');
        console.log('Found', oldMethodInputs.length, '_method inputs');
        oldMethodInputs.forEach(input => {
            console.log('Removing old _method input with value:', input.value);
            input.remove();
        });
        
        // CREATE NEW _method input with PUT
        console.log('Creating NEW _method input with PUT...');
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        methodInput.id = 'formMethod';
        
        // Insert as FIRST child of form (after CSRF token)
        const csrfInput = form.querySelector('input[name="_token"]');
        if (csrfInput && csrfInput.nextSibling) {
            form.insertBefore(methodInput, csrfInput.nextSibling);
        } else {
            form.insertBefore(methodInput, form.firstChild);
        }
        
        console.log('✅ Created _method input with value:', methodInput.value);
        console.log('✅ _method input name:', methodInput.name);
        console.log('✅ _method input type:', methodInput.type);
        
        // Validate required fields
        const galleryName = document.getElementById('nama').value.trim();
        const categoryId = document.getElementById('kategori_id').value;
        
        if (!galleryName) {
            alert('Nama gallery harus diisi!');
            document.getElementById('nama').focus();
            return;
        }
        
        if (!categoryId) {
            alert('Kategori harus dipilih!');
            document.getElementById('kategori_id').focus();
            return;
        }
        
        // Show loading state
        const updateBtn = document.getElementById('newUpdateBtn');
        const originalText = updateBtn.innerHTML;
        updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        updateBtn.disabled = true;
        
        // Log form data for debugging
        const formData = new FormData(form);
        console.log('=== FORM DATA BEING SUBMITTED ===');
        for (let [key, value] of formData.entries()) {
            console.log(key + ':', value);
        }
        
        // FINAL CHECK
        console.log('=== FINAL CHECK BEFORE SUBMIT ===');
        console.log('Action URL:', form.action);
        console.log('Method:', form.method);
        console.log('_method:', methodInput.value);
        console.log('Expected: PUT for UPDATE (NOT DELETE!)');
        
        // CRITICAL: Double check _method is in FormData
        const finalFormData = new FormData(form);
        let hasMethodPut = false;
        for (let [key, value] of finalFormData.entries()) {
            if (key === '_method') {
                console.log('FOUND _method in FormData:', value);
                hasMethodPut = (value === 'PUT');
            }
        }
        
        if (!hasMethodPut) {
            console.error('CRITICAL ERROR: _method=PUT NOT FOUND in FormData!');
            console.error('This will cause DELETE instead of UPDATE!');
            alert('CRITICAL ERROR: Form data tidak mengandung _method=PUT! Silakan refresh halaman dan coba lagi.');
            updateBtn.innerHTML = originalText;
            updateBtn.disabled = false;
            return;
        }
        
        console.log('✅ VERIFIED: _method=PUT exists in FormData');
        console.log('Submitting form NOW...');
        form.submit();
    }

    // Cover image preview
        const coverInput = document.getElementById('cover_image');
        const coverLabel = document.getElementById('coverLabel');
        const coverFileName = document.getElementById('coverFileName');

    coverInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Reset remove cover flag since user is uploading new cover
            document.getElementById('removeCoverFlag').value = '0';
            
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
            coverLabel.style.background = '#000';
            
            console.log('✅ New cover selected, remove flag reset to 0');
            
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
        @if($gallery->cover_image)
            coverLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Cover Image Lain';
        @else
            coverLabel.innerHTML = '<i class="fas fa-cloud-upload-alt me-2"></i>Pilih Cover Image';
        @endif
        coverLabel.style.background = '#000';
    }

    // Remove cover function
    function removeCover() {
        // Set flag to remove cover from database
        document.getElementById('removeCoverFlag').value = '1';
        
        // Reset input and preview
        resetCoverInput();
        
        console.log('✅ Cover marked for deletion');
    }

    // Multiple photos preview - Global variables to store all selected photos
    window.allSelectedPhotos = []; // Store all selected photos (make it global)
    let photoCounter = 0; // Counter for unique photo IDs
    
    const fotosInput = document.getElementById('fotos');
    const fotosLabel = document.getElementById('fotosLabel');
    const fotosFileName = document.getElementById('fotosFileName');
    const multiplePhotosPreview = document.getElementById('multiplePhotosPreview');

    fotosInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        
        if (files.length > 0) {
            console.log('Files selected:', files.length);
            
            // IMPORTANT: Don't clear input value, we need it for form submission!
            // Create DataTransfer to maintain files in input
            const dataTransfer = new DataTransfer();
            
            // Process each file
            files.forEach((file, index) => {
                console.log('Processing file:', file.name, 'Type:', file.type, 'Size:', file.size);
                
                if (file.type.startsWith('image/')) {
                    if (file.size > 30 * 1024 * 1024) {
                        alert(`File ${file.name} terlalu besar! Maksimal 30MB.`);
                        return;
                    }
                    
                    // Add file to DataTransfer to keep in input
                    dataTransfer.items.add(file);
                    
                    // Create photo data
                    const photoData = {
                        id: photoCounter++,
                        file: file,
                        src: null,
                        name: file.name
                    };
                    
                    // Add to array for preview only
                    window.allSelectedPhotos.push(photoData);
                    console.log('Added to array:', photoData);
                    
                    // Create preview with loading
                    createPhotoPreviewWithLoading(photoData);
                    
                    // Read file for preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        console.log('FileReader onload for:', file.name);
                        
                        if (e.target.result && e.target.result.startsWith('data:image/')) {
                            photoData.src = e.target.result;
                            updatePhotoPreviewImage(photoData.id, e.target.result);
                            updateFotosDisplay();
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
                }
            });
            
            // CRITICAL FIX: Keep files in input for form submission!
            // Don't clear input, update it with DataTransfer instead
            fotosInput.files = dataTransfer.files;
            console.log('✅ Files maintained in input:', fotosInput.files.length);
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
            fotosLabel.style.background = '#000';
        } else {
            resetFotosInput();
        }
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
        fotosLabel.style.background = '#000';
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
        const unavailablePhotos = allPhotos.filter(photo => photo.gallery_id && photo.gallery_id != {{ $gallery->id }});
        const currentGalleryPhotos = allPhotos.filter(photo => photo.gallery_id == {{ $gallery->id }});
        
        console.log('Available photos:', availablePhotos.length);
        console.log('Unavailable photos:', unavailablePhotos.length);
        console.log('Current gallery photos:', currentGalleryPhotos.length);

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

        // Render photos already in this gallery
        unavailablePhotosContainer.innerHTML = '';
        if (currentGalleryPhotos.length === 0 && unavailablePhotos.length === 0) {
            unavailablePhotosContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Tidak ada foto yang sudah berada di gallery.
                    </div>
                </div>
            `;
        } else {
            // Show photos already in this gallery
            currentGalleryPhotos.forEach(photo => {
                const photoCard = createPhotoCard(photo, true, true); // true = unavailable, true = in current gallery
                unavailablePhotosContainer.appendChild(photoCard);
            });
            
            // Show photos in other galleries
            unavailablePhotos.forEach(photo => {
                const photoCard = createPhotoCard(photo, true, false); // true = unavailable, false = in other gallery
                unavailablePhotosContainer.appendChild(photoCard);
            });
        }
    }

    // Create photo card element
    function createPhotoCard(photo, isUnavailable, isInCurrentGallery = false) {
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
                <div class="photo-badge ${isUnavailable ? (isInCurrentGallery ? 'current-gallery' : 'gallery') : ''}">${isUnavailable ? (isInCurrentGallery ? 'Di Gallery Ini' : 'Gallery Lain') : 'Foto'}</div>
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
                    ${!isInCurrentGallery ? `
                        <a href="/view/gallery/${photo.gallery_id}" class="view-gallery-btn" target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>Lihat Gallery
                        </a>
                    ` : `
                        <div class="current-gallery-info">
                            <i class="fas fa-check-circle me-1"></i>
                            <span>Sudah ada di gallery ini</span>
                        </div>
                    `}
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
            existingPhotosPreview.innerHTML = '<p style="color: #ccc; text-align: center; padding: 20px;">Belum ada foto yang dipilih</p>';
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

    // Photo upload area
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fotos');
    const photoPreview = document.getElementById('photoPreview');

    uploadArea.addEventListener('click', () => fileInput.click());

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        handleFiles(files);
    });

    fileInput.addEventListener('change', (e) => {
        handleFiles(e.target.files);
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    addPhotoPreview(e.target.result, file.name);
                }
                reader.readAsDataURL(file);
            }
        });
    }

    function addPhotoPreview(src, name) {
        const photoItem = document.createElement('div');
        photoItem.className = 'photo-item';
        photoItem.innerHTML = `
            <img src="${src}" alt="${name}">
            <div class="photo-actions">
                <button type="button" class="photo-preview-btn" onclick="previewFullscreen('${src}')" title="Preview Fullscreen">
                    <i class="fas fa-expand"></i>
                </button>
                <button type="button" class="photo-remove" onclick="removePhoto(this)" title="Hapus Foto">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        photoPreview.appendChild(photoItem);
    }

    function removePhoto(button) {
        const photoItem = button.closest('.photo-item');
        const photoId = parseInt(photoItem.getAttribute('data-photo-id'));
        
        // Remove from preview
        photoItem.remove();
        
        // Remove from array
        const index = window.allSelectedPhotos.findIndex(p => p.id === photoId);
        if (index > -1) {
            window.allSelectedPhotos.splice(index, 1);
            console.log('Removed photo from array, remaining:', window.allSelectedPhotos.length);
        }
        
        // Update input files with DataTransfer
        const dataTransfer = new DataTransfer();
        window.allSelectedPhotos.forEach(photoData => {
            if (photoData.file) {
                dataTransfer.items.add(photoData.file);
            }
        });
        fotosInput.files = dataTransfer.files;
        console.log('✅ Files updated in input:', fotosInput.files.length);
        
        // Update display
        updateFotosDisplay();
    }

    // Add existing photos to gallery
    function addExistingPhotos() {
        const select = document.getElementById('existing_photos');
        const selectedPhotos = Array.from(select.selectedOptions).map(option => option.value);
        
        if (selectedPhotos.length === 0) {
            alert('Pilih foto yang ingin ditambahkan terlebih dahulu!');
            return;
        }

        // Create form data
        const formData = new FormData();
        selectedPhotos.forEach(photoId => {
            formData.append('photo_ids[]', photoId);
        });

        // Send AJAX request
        fetch(`{{ route('galleries.addPhotos', $gallery->id) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menambahkan foto: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menambahkan foto');
        });
    }
</script>
@endsection 