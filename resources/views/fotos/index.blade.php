@extends('layouts.admin')

@section('title', 'Photo List')

@section('page-title', 'Photo List')

@section('content')
<style>
/* Modern Photo Management Styling */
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

/* Fix for form inline in button group */
.d-contents {
    display: contents;
}

/* Modern Header Card */
.modern-header-card {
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

.header-title {
    background: linear-gradient(135deg, #00bcd4, #1976d2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

/* Modern Photo Cards */
.modern-photo-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px) saturate(180%);
    -webkit-backdrop-filter: blur(15px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 18px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(0, 188, 212, 0.08);
    animation: slideInUp 0.8s ease;
    position: relative;
}

.modern-photo-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #00bcd4, #1976d2);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.modern-photo-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 188, 212, 0.15);
    border-color: rgba(0, 188, 212, 0.4);
}

.modern-photo-card:hover::before {
    transform: scaleX(1);
}

.photo-image {
    height: 220px;
    object-fit: cover;
    transition: all 0.3s ease;
}

.modern-photo-card:hover .photo-image {
    transform: scale(1.05);
}

.no-image-placeholder {
    height: 220px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1.1rem;
    font-weight: 500;
}

/* Modern Button Styles */
.btn-add-photo {
    background: linear-gradient(135deg, #87ceeb, #4fc3f7) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 15px rgba(79, 195, 247, 0.3) !important;
    transition: all 0.3s ease !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-add-photo:hover {
    background: linear-gradient(135deg, #4fc3f7, #29b6f6) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(79, 195, 247, 0.4) !important;
    color: white !important;
}

.btn-view {
    background: linear-gradient(135deg, #00bcd4, #00acc1) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 0.5rem 1rem !important;
    transition: all 0.3s ease !important;
}

.btn-view:hover {
    background: linear-gradient(135deg, #00acc1, #0097a7) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(0, 188, 212, 0.3) !important;
    color: white !important;
}

.btn-edit {
    background: linear-gradient(135deg, #26a69a, #4db6ac) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 0.5rem 1rem !important;
    transition: all 0.3s ease !important;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #00897b, #26a69a) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(38, 166, 154, 0.3) !important;
    color: white !important;
}

.btn-delete {
    background: linear-gradient(135deg, #d32f2f, #c62828) !important;
    border: none !important;
    color: white !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 0.5rem 1rem !important;
    transition: all 0.3s ease !important;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #c62828, #b71c1c) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3) !important;
    color: white !important;
}

/* Modern Button Group */
.modern-btn-group {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

/* Card Content Styling */
.card-title {
    color: #333;
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 0.75rem;
}

.card-text {
    color: #666;
    line-height: 1.5;
}

.category-badge {
    background: rgba(0, 188, 212, 0.1);
    color: #00bcd4;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-block;
}

/* Custom Pagination - Hide ugly arrows */
.pagination {
    display: none !important;
}

/* Modern No Content State */
.no-photos-state {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 20px;
    padding: 3rem;
    text-align: center;
    color: #666;
    font-size: 1.1rem;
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

/* Responsive */
@media (max-width: 768px) {
    .modern-header-card {
        padding: 1.5rem;
    }
    
    .header-title {
        font-size: 1.5rem;
    }
    
    .modern-btn-group {
        flex-direction: column;
    }
}
</style>
        <!-- Modern Header -->
        <div class="modern-header-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="header-title">
                        <i class="fas fa-images me-3"></i>
                        Photo Management
                    </h1>
                    <p class="text-muted mb-0" style="font-size: 1.1rem;">Manage all photos in the gallery system</p>
                </div>
                <div>
                    <a href="{{ route('fotos.create') }}" class="btn btn-add-photo">
                        <i class="fas fa-plus me-2"></i>Add New Photo
                    </a>
                </div>
            </div>
        </div>

                <div class="row">
                    @forelse($fotos as $foto)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="modern-photo-card h-100">
                                @if($foto->image_url)
                                    <img src="{{ $foto->image_url }}" class="photo-image w-100" alt="{{ $foto->judul }}">
                                @else
                                    <div class="no-image-placeholder">
                                        <i class="fas fa-image fa-2x mb-2"></i><br>
                                        <span>No Image Available</span>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column p-3">
                                    <h5 class="card-title">{{ $foto->judul }}</h5>
                                    <p class="card-text flex-grow-1" style="min-height: 60px;">
                                        @if($foto->deskripsi)
                                            {{ Str::limit($foto->deskripsi, 120) }}
                                        @else
                                            <span class="text-muted">No description available</span>
                                        @endif
                                    </p>
                                    <div class="mb-3">
                                        <span class="category-badge">
                                            <i class="fas fa-tag me-1"></i>
                                            {{ $foto->kategori->nama ?? 'Uncategorized' }}
                                        </span>
                                    </div>
                                    <div class="modern-btn-group">
                                        <a href="{{ route('fotos.show', $foto->id) }}" class="btn btn-view">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="{{ route('fotos.edit', $foto->id) }}" class="btn btn-edit">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                        <form action="{{ route('fotos.destroy', $foto->id) }}" method="POST" class="d-contents">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this photo?')">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="no-photos-state">
                                <i class="fas fa-images fa-3x mb-3 text-muted"></i>
                                <h4>No Photos Available</h4>
                                <p class="mb-0">Start building your gallery by adding your first photo!</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Hidden - Ugly arrows removed -->
                <div style="display: none;">
                    {{ $fotos->links() }}
                </div>
@endsection 