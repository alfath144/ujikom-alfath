@extends('layouts.user')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-tags me-2"></i>
                        Available Categories
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <!-- Info Notice -->
                <div class="alert alert-info mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x text-info me-3"></i>
                        <div>
                            <h6 class="mb-1 text-info">📋 Category Information</h6>
                            <p class="mb-0 text-muted">Categories help organize your photos and galleries. You can use existing categories when uploading your content.</p>
                        </div>
                    </div>
                </div>

                @if($categories->count() > 0)
                    <div class="row">
                        @foreach($categories as $category)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-tag fa-3x text-primary"></i>
                                        </div>
                                        <h5 class="card-title">{{ $category->nama }}</h5>
                                        <p class="card-text">
                                            @if($category->deskripsi)
                                                {{ Str::limit($category->deskripsi, 100) }}
                                            @else
                                                <span class="text-muted">No description</span>
                                            @endif
                                        </p>
                                        <div class="mt-auto">
                                            <span class="badge bg-secondary">
                                                {{ $category->fotos_count ?? 0 }} photos
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted mb-3">No Categories Available</h4>
                        <p class="text-muted mb-4">Categories will be created by administrators. Contact admin to add new categories.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
