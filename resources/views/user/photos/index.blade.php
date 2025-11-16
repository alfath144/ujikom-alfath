@extends('layouts.user')

@section('title', 'My Photos')
@section('page-title', 'My Photos')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-images me-2 text-primary"></i>
                    My Photos
                </h1>
                <p class="text-muted mb-0">Manage your uploaded photos</p>
            </div>
            <div>
                <a href="{{ route('user.photos.create') }}" class="btn btn-success">
                    <i class="fas fa-upload me-2"></i>Upload Photo
                </a>
            </div>
        </div>

        <!-- Pending Notice -->
        <div class="alert alert-warning mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-clock fa-2x text-warning me-3"></i>
                <div>
                    <h6 class="mb-1 text-warning">⏳ Pending Approval System</h6>
                    <p class="mb-0 text-muted">Your uploaded photos will be reviewed by admin before being published. You will receive notifications after admin approves or rejects your content.</p>
                </div>
            </div>
        </div>

        <div class="row">
            @forelse($photos as $photo)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @php
                            $path = $photo->file_path ?? '';
                            $normalized = ltrim(str_replace('\\\\','/', $path), '/');
                            if (Str::startsWith($normalized, 'public/')) { $normalized = substr($normalized, 7); }
                            if (Str::startsWith($normalized, 'storage/')) { $normalized = substr($normalized, 8); }
                            $fallback = $normalized ? url('/storage/' . $normalized) : null;
                            $src = $fallback;
                        @endphp
                        @if($src)
                            <img src="{{ $src }}" class="card-img-top" alt="{{ $photo->title }}" style="height: 200px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ asset('images/default-photo.jpg') }}';">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $photo->title }}</h5>
                            <p class="card-text flex-grow-1" style="min-height: 60px;">
                                @if($photo->description)
                                    {{ Str::limit($photo->description, 100) }}
                                @else
                                    <span class="text-muted">No description</span>
                                @endif
                            </p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Category: {{ $photo->kategori->nama ?? 'No category' }}
                                </small>
                            </p>
                            
                            <!-- Status Badge -->
                            <div class="mb-2">
                                @if($photo->status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pending Review
                                    </span>
                                @elseif($photo->status === 'published')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Published
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>Rejected
                                    </span>
                                    @if($photo->rejection_reason)
                                        <br><small class="text-danger">{{ $photo->rejection_reason }}</small>
                                    @endif
                                @endif
                            </div>
                            
                            <div class="btn-group" role="group">
                                <a href="{{ route('user.photos.show', $photo->id) }}" class="btn btn-sm btn-info">View</a>
                                @if($photo->status === 'pending')
                                    <a href="{{ route('user.photos.edit', $photo->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('user.photos.destroy', $photo->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this photo?')">Delete</button>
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
                        <h4 class="text-muted mb-3">No Photos Yet</h4>
                        <p class="text-muted mb-2">Let’s upload your first photo! Your content will be reviewed by an admin before it goes public.</p>
                        <p class="text-muted">Once approved, it will appear here and on the public page.</p>
                        <a href="{{ route('user.photos.create') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-upload me-2"></i>Upload Photo
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($photos->count() > 0)
            <div class="d-flex justify-content-center">
                {{ $photos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
