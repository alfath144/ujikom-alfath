@extends('layouts.user')

@section('title', 'My Galleries')
@section('page-title', 'My Galleries')

@section('styles')
<style>
    /* Photo Preview Grid */
    .photo-preview-container {
        position: relative;
        height: 200px;
        overflow: hidden;
    }
    
    .gallery-card .photo-preview-container {
        height: 200px;
        object-fit: cover;
    }
    
    .gallery-card .photo-preview-container.card-img-top {
        position: relative;
        overflow: hidden;
        border-radius: 0.375rem 0.375rem 0 0;
    }
    
    .gallery-card .card-body {
        position: relative;
        z-index: 10;
        background: white;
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
        z-index: 2;
    }
    
    .photo-grid img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.8;
    }
    
    .photo-count {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
        z-index: 3;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-images me-2 text-primary"></i>
                    My Galleries
                </h1>
                <p class="text-muted mb-0">Manage your uploaded galleries</p>
            </div>
            <div>
                <a href="{{ route('user.galleries.create') }}" class="btn btn-success">
                    <i class="fas fa-upload me-2"></i>Upload Gallery
                </a>
            </div>
        </div>

        <!-- Pending Notice -->
        <div class="alert alert-warning mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-clock fa-2x text-warning me-3"></i>
                <div>
                    <h6 class="mb-1 text-warning">⏳ Pending Approval System</h6>
                    <p class="mb-0 text-muted">Your uploaded galleries will be reviewed by admin before being published. You will receive notifications after admin approves or rejects your content.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @forelse($galleries as $gallery)
                <div class="col-md-4 mb-4">
                    <div class="card gallery-card h-100">
                        <div class="photo-preview-container card-img-top">
                            {{-- Always show cover (auto or manual) via accessor --}}
                            <img src="{{ $gallery->cover_image_url }}" class="cover-image" alt="{{ $gallery->nama }}">
                            
                            @if($gallery->gallery_files && count($gallery->gallery_files) > 1)
                                <div class="photo-grid">
                                    @foreach(array_slice($gallery->gallery_files, 0, 4) as $index => $file)
                                        <img src="{{ asset('storage/' . ltrim($file, '/')) }}" alt="Gallery Photo {{ $index + 1 }}">
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="photo-count">
                                <i class="fas fa-images me-1"></i>{{ count($gallery->gallery_files ?? []) }} photos
                            </div>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $gallery->title }}</h5>
                            <p class="card-text flex-grow-1" style="min-height: 60px;">
                                @if($gallery->description)
                                    {{ Str::limit($gallery->description, 100) }}
                                @else
                                    <span class="text-muted">No description</span>
                                @endif
                            </p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Category: {{ $gallery->kategori->nama ?? 'No category' }}
                                </small>
                            </p>
                            
                            <!-- Status Badge -->
                            <div class="mb-2">
                                @if($gallery->status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pending Review
                                    </span>
                                @elseif($gallery->status === 'published')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Published
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>Rejected
                                    </span>
                                    @if($gallery->rejection_reason)
                                        <br><small class="text-danger">{{ $gallery->rejection_reason }}</small>
                                    @endif
                                @endif
                            </div>
                            
                            <div class="btn-group" role="group">
                                <a href="{{ route('user.galleries.show', $gallery->id) }}" class="btn btn-sm btn-info">View</a>
                                @if($gallery->status === 'pending')
                                    <a href="{{ route('user.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('user.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this gallery?')">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-cloud-upload-alt fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted mb-3">No Galleries Yet</h4>
                        <p class="text-muted mb-2">Create your first gallery of photos! Submissions are reviewed by an admin before publishing.</p>
                        <p class="text-muted">Approved galleries will appear here and on the public page.</p>
                        <a href="{{ route('user.galleries.create') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-upload me-2"></i>Upload Gallery
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($galleries->count() > 0)
            <div class="d-flex justify-content-center">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
