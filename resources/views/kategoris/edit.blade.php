@extends('layouts.admin')

@section('title', 'Edit Category')

@section('page-title', 'Edit Category')

@section('styles')
<style>
    .btn-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);
        border: none;
        color: white;
    }
    .btn-warning:hover {
        background: linear-gradient(135deg, #e0a800 0%, #e67e00 100%);
        color: white;
    }
    .info-box {
        background: #f8f9fa;
        border-left: 4px solid #667eea;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Edit Category: {{ $kategori->nama }}
                        </h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="info-box">
                            <h6 class="mb-2">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Category Information
                            </h6>
                            <p class="mb-1">
                                <strong>Created at:</strong> {{ $kategori->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="mb-1">
                                <strong>Last updated:</strong> {{ $kategori->updated_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="mb-0">
                                <strong>Photo count:</strong> {{ $kategori->fotos->count() }} photos
                            </p>
                        </div>

                        <form action="{{ route('kategoris.update', $kategori->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">
                                    <i class="fas fa-tag me-2"></i>
                                    Category Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" 
                                       name="nama" 
                                       value="{{ old('nama', $kategori->nama) }}" 
                                       placeholder="Enter category name"
                                       required>
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    Category name that will be shown to users
                                </div>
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
                                          placeholder="Enter category description (optional)">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    Short description about this category (maximum 1000 characters)
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('kategoris.show', $kategori->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Details
                                </a>
                                <div>
                                    <a href="{{ route('kategoris.index') }}" class="btn btn-outline-secondary me-2">
                                        <i class="fas fa-list me-2"></i>
                                        View All
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save me-2"></i>
                                        Update Category
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
@endsection