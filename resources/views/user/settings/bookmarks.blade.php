@extends('layouts.user')

@section('title', 'My Bookmarks')
@section('page-title', 'My Bookmarks')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Settings Menu</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('user.settings.profile') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i>Profile Settings
                    </a>
                    <a href="{{ route('user.settings.bookmarks') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-bookmark me-2"></i>My Bookmarks
                    </a>
                    <a href="#" class="list-group-item list-group-item-action disabled">
                        <i class="fas fa-images me-2"></i>Gallery Settings (coming soon)
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">My Bookmarks</h5>
                    <span class="badge bg-light text-dark">{{ count($bookmarkedItems) }} items</span>
                </div>
                <div class="card-body">
                    @if(count($bookmarkedItems) > 0)
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            @foreach($bookmarkedItems as $item)
                                <div class="col">
                                    <div class="card h-100 bookmark-card">
                                        <div class="position-relative">
                                            <img src="{{ asset('storage/' . $item['thumbnail']) }}" class="card-img-top bookmark-img" alt="{{ $item['title'] }}">
                                            <span class="position-absolute top-0 end-0 badge {{ $item['type'] === 'photo' ? 'bg-info' : 'bg-success' }} m-2">
                                                {{ $item['type'] === 'photo' ? 'Photo' : 'Gallery' }}
                                            </span>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate">{{ $item['title'] }}</h5>
                                            <p class="card-text small text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->format('d M Y') }}</p>
                                            <p class="card-text description-text">{{ Str::limit($item['description'], 60) }}</p>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="btn-group">
                                                    <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-danger interaction-btn bookmark-btn active bookmarked"
                                                            data-action="bookmark"
                                                            data-type="{{ $item['type'] === 'photo' ? 'content' : 'gallery' }}"
                                                            data-id="{{ $item['id'] }}"
                                                            data-bookmarked="1">
                                                        <i class="fas fa-bookmark"></i> Remove
                                                    </button>
                                                </div>
                                                <small class="text-muted">
                                                    <i class="fas fa-heart text-danger"></i> {{ $item['interactions']['likes'] }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bookmark fa-4x text-muted mb-3"></i>
                            <h4>No bookmarks yet</h4>
                            <p class="text-muted">You haven't bookmarked any content yet. Browse photos and galleries to bookmark items you like.</p>
                            <a href="{{ route('view.index') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-search me-2"></i>Browse Content
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bookmark-card {
        transition: transform 0.2s;
    }
    .bookmark-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .bookmark-img {
        height: 160px;
        object-fit: cover;
    }
    .description-text {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.875rem;
    }
</style>
@endsection