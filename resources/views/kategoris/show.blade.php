@extends('layouts.admin')

@section('title', 'Category Details')

@section('page-title', 'Category Details')

@section('styles')
<style>
    .info-item {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #667eea;
        min-width: 120px;
    }
    .photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    .photo-item {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .photo-item:hover {
        transform: translateY(-5px);
    }
    .photo-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    .photo-info {
        padding: 10px;
        background: white;
    }
</style>
@endsection

@section('content')
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <i class="fas fa-tag me-2"></i>
                                Category Details
                            </h3>
                            <div>
                                <a href="{{ route('kategoris.edit', $kategori->id) }}" 
                                   class="btn btn-warning btn-sm me-2">
                                    <i class="fas fa-edit me-1"></i>
                                    Edit
                                </a>
                                <a href="{{ route('kategoris.index') }}" 
                                   class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Back
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="info-item d-flex">
                            <span class="info-label">Category Name:</span>
                            <span class="ms-3 fw-bold">{{ $kategori->nama }}</span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Description:</span>
                            <span class="ms-3">
                                @if($kategori->deskripsi)
                                    {{ $kategori->deskripsi }}
                                @else
                                    <span class="text-muted">No description</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Photo Count:</span>
                            <span class="ms-3">
                                <span class="badge bg-info fs-6">
                                    {{ $kategori->fotos->count() }} photos
                                </span>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Created At:</span>
                            <span class="ms-3">{{ $kategori->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Last Updated:</span>
                            <span class="ms-3">{{ $kategori->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-cog me-2"></i>
                            Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('kategoris.edit', $kategori->id) }}" 
                               class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                Edit Category
                            </a>
                            
                            <form action="{{ route('kategoris.destroy', $kategori->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this category? All photos in this category will be affected.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>
                                    Delete Category
                                </button>
                            </form>
                            
                            <a href="{{ route('kategoris.index') }}" 
                               class="btn btn-secondary">
                                <i class="fas fa-list me-2"></i>
                                View All Categories
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($kategori->fotos->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-images me-2"></i>
                        Photos in This Category
                    </h5>
                </div>
                <div class="card-body">
                    <div class="photo-grid">
                        @foreach($kategori->fotos as $foto)
                            <div class="photo-item">
                                @if($foto->file_path)
                                    <img src="{{ $foto->image_url }}" 
                                         alt="{{ $foto->judul ?? 'Photo' }}"
                                         class="img-fluid">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 150px;">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="photo-info">
                                    <h6 class="mb-1">{{ $foto->judul ?? 'Untitled' }}</h6>
                                    <small class="text-muted">
                                        {{ $foto->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="card mt-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No photos yet</h5>
                    <p class="text-muted">This category does not have any photos yet.</p>
                </div>
            </div>
        @endif
    </div>

@endsection