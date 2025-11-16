@extends('layouts.user')

@section('title', 'Agenda')

@section('page-title', 'Agenda')

@section('content')
<style>
    /* Extra safety - Remove any overlay */
    .page-transition, #pageTransition {
        display: none !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }
    body {
        overflow: auto !important;
        pointer-events: auto !important;
    }
</style>

<script>
    // Extra safety cleanup
    document.body.classList.remove('loading');
    document.body.style.overflow = 'auto';
    document.body.style.pointerEvents = 'auto';
</script>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>School Agenda</h2>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Filter by Category</label>
                    <select class="form-select" id="filterCategory">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter by Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search agenda...">
                </div>
            </div>
        </div>
    </div>

    <!-- Agendas Grid -->
    <div class="row" id="agendasGrid">
        @forelse($agendas as $agenda)
            <div class="col-md-6 col-lg-4 mb-4 agenda-card" data-category="{{ $agenda->category_id }}" data-status="{{ $agenda->status }}">
                <div class="card h-100 shadow-sm">
                    @if($agenda->image)
                        <img src="{{ $agenda->image }}" class="card-img-top" alt="{{ $agenda->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-gradient text-white d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-calendar-alt fa-4x opacity-50"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-info">{{ $agenda->category->name }}</span>
                            @if($agenda->status === 'upcoming')
                                <span class="badge bg-primary">Upcoming</span>
                            @else
                                <span class="badge bg-secondary">Completed</span>
                            @endif
                        </div>
                        <h5 class="card-title">{{ $agenda->title }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($agenda->description, 100) }}</p>
                        <div class="mt-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-primary me-2"></i>
                                <small>{{ $agenda->date->format('d M Y') }}</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-success me-2"></i>
                                <small>{{ substr($agenda->time_start, 0, 5) }} - {{ substr($agenda->time_end, 0, 5) }}</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <small>{{ $agenda->location }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>No agendas found
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
// Filter functionality
document.getElementById('filterCategory').addEventListener('change', filterAgendas);
document.getElementById('filterStatus').addEventListener('change', filterAgendas);
document.getElementById('searchInput').addEventListener('input', filterAgendas);

function filterAgendas() {
    const category = document.getElementById('filterCategory').value;
    const status = document.getElementById('filterStatus').value;
    const search = document.getElementById('searchInput').value.toLowerCase();
    
    const cards = document.querySelectorAll('.agenda-card');
    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        const cardStatus = card.getAttribute('data-status');
        const cardText = card.textContent.toLowerCase();
        
        const matchCategory = !category || cardCategory === category;
        const matchStatus = !status || cardStatus === status;
        const matchSearch = !search || cardText.includes(search);
        
        card.style.display = (matchCategory && matchStatus && matchSearch) ? '' : 'none';
    });
}
</script>
@endsection
