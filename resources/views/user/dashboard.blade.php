@extends('layouts.user')

@section('title', 'User Dashboard')
@section('page-title', 'User Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-3">Selamat Datang, {{ auth()->user()->nama }}! 👋</h2>
        <p class="text-muted">Explore dan nikmati koleksi foto & gallery SMKN 4</p>
    </div>
</div>

<!-- Main Features -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-compass fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">FYP - For You Page</h5>
                <p class="card-text">Discover trending photos and galleries curated for you.</p>
                <a href="{{ route('user.fyp.index') }}" class="btn btn-primary">Explore FYP</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-images fa-3x text-success"></i>
                </div>
                <h5 class="card-title">View Photos</h5>
                <p class="card-text">Browse all public photos from the community.</p>
                <a href="{{ route('view.photos') }}" class="btn btn-success">View Photos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-layer-group fa-3x text-info"></i>
                </div>
                <h5 class="card-title">View Galleries</h5>
                <p class="card-text">Explore curated photo galleries and collections.</p>
                <a href="{{ route('view.galleries') }}" class="btn btn-info">View Galleries</a>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4"><i class="fas fa-chart-line me-2"></i>Gallery Statistics</h5>
                @php
                    $totalPhotos = \App\Models\Foto::count();
                    $totalGalleries = \App\Models\Gallery::count();
                    $totalCategories = \App\Models\Kategori::count();
                @endphp
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-image fa-2x text-primary mb-2"></i>
                            <h3 class="mb-0">{{ $totalPhotos }}</h3>
                            <small class="text-muted">Total Photos</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-images fa-2x text-success mb-2"></i>
                            <h3 class="mb-0">{{ $totalGalleries }}</h3>
                            <small class="text-muted">Total Galleries</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-tags fa-2x text-info mb-2"></i>
                            <h3 class="mb-0">{{ $totalCategories }}</h3>
                            <small class="text-muted">Categories</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Banner -->
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Note:</strong> Anda dapat melihat, like, share, bookmark, dan comment pada semua content. Untuk upload content, silakan hubungi admin.
        </div>
    </div>
</div>
@endsection
