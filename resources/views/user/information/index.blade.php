@extends('layouts.user')

@section('title', 'School Information')
@section('page-title', 'School Information')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>
                <i class="fas fa-info-circle text-primary"></i> School Information
            </h2>
            <p class="text-muted">Explore information about SMKN 4 Bogor</p>
        </div>
    </div>

    <!-- Category Tabs -->
    <ul class="category-tabs">
        <li>
            <button class="category-tab active" data-category="profile">
                <svg class="category-icon" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span>School Profile</span>
            </button>
        </li>
        <li>
            <button class="category-tab" data-category="majors">
                <svg class="category-icon" viewBox="0 0 24 24">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>Majors</span>
            </button>
        </li>
        <li>
            <button class="category-tab" data-category="extracurricular">
                <svg class="category-icon" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4M12 8h.01"></path>
                </svg>
                <span>Extracurricular</span>
            </button>
        </li>
        <li>
            <button class="category-tab" data-category="achievement">
                <svg class="category-icon" viewBox="0 0 24 24">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                    <path d="M4 22h16"></path>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path>
                </svg>
                <span>Achievements</span>
            </button>
        </li>
        <li>
            <button class="category-tab" data-category="location_contact">
                <svg class="category-icon" viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span>Location</span>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    @php
    $categoryIcons = [
        'profile' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline>',
        'majors' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>',
        'extracurricular' => '<circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4M12 8h.01"></path>',
        'achievement' => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path>',
        'location_contact' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle>',
    ];
    @endphp

    @foreach(['profile', 'majors', 'extracurricular', 'achievement', 'location_contact'] as $category)
    <div class="tab-pane {{ $loop->first ? 'active' : '' }}" data-category="{{ $category }}">
        @if(isset($sections[$category]) && $sections[$category]->count() > 0)
            @foreach($sections[$category] as $section)
            <div class="info-card {{ $section->image ? 'has-image' : '' }}">
                @if($section->image)
                <img src="{{ $section->image_url }}" class="info-card-image" alt="{{ $section->title }}" onerror="console.error('Image failed:', this.src, 'Raw:', '{{ $section->image }}'); this.style.display='none';">
                @endif
                
                <div class="{{ $section->image ? 'info-card-inner' : '' }}">
                    <div class="info-title">
                        <div class="info-title-icon">
                            <svg viewBox="0 0 24 24">
                                {!! $categoryIcons[$category] !!}
                            </svg>
                        </div>
                        {{ $section->title }}
                    </div>
                    
                    <div class="info-content">
                        {!! $section->content !!}
                    </div>
                    
                    <div class="info-meta" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Last updated by: <strong>{{ $section->updater->username ?? $section->creator->username ?? 'Admin' }}</strong>
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Last updated on: {{ $section->updated_at->format('F d, Y') }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9z"></path>
                    <polyline points="8.5 4 12 1 15.5 4"></polyline>
                    <line x1="12" y1="1" x2="12" y2="9"></line>
                </svg>
                <h4>No Information Available</h4>
                <p>Information for this category will be added soon.</p>
            </div>
        @endif
    </div>
    @endforeach
</div>

@section('scripts')
<script>
// Category Tab Switching
document.querySelectorAll('.category-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        // Remove active class from all tabs
        document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
        
        // Add active class to clicked tab
        this.classList.add('active');
        
        // Hide all tab panes
        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
        
        // Show selected tab pane
        const category = this.getAttribute('data-category');
        const targetPane = document.querySelector(`.tab-pane[data-category="${category}"]`);
        if (targetPane) {
            targetPane.classList.add('active');
        }
    });
});

// Mouse tracking for glow effect
document.querySelectorAll('.info-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        card.style.setProperty('--mouse-x', x + '%');
        card.style.setProperty('--mouse-y', y + '%');
    });
});
</script>
@endsection
@endsection

@section('styles')
<style>
    :root {
        --primary: #00bcd4;
        --primary-dark: #0097a7;
    }

    .category-tabs {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 0;
        margin-bottom: 50px;
        list-style: none;
    }

    .category-tab {
        padding: 12px 25px;
        background: var(--light, #fff);
        border: 2px solid #e0e0e0;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-tab::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        transform: translate(-50%, -50%);
        transition: width 0.6s ease, height 0.6s ease;
        z-index: 0;
    }

    .category-tab span {
        position: relative;
        z-index: 1;
    }

    .category-tab:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 188, 212, 0.3);
    }

    .category-tab:hover::before {
        width: 300px;
        height: 300px;
    }

    .category-tab:hover span {
        color: #fff;
    }

    .category-tab.active {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-color: var(--primary);
        color: #fff;
        box-shadow: 0 10px 40px rgba(0, 188, 212, 0.4);
        transform: translateY(-3px);
    }

    .category-tab.active span {
        color: #fff;
    }

    .category-icon {
        width: 20px;
        height: 20px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .info-card {
        background: #fff;
        border-radius: 24px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 15px 70px rgba(0, 0, 0, 0.12);
        border: 1px solid rgba(0, 188, 212, 0.1);
        transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        opacity: 0;
        transform: translateY(60px) scale(0.95);
        animation: fadeInUp 1s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        position: relative;
        overflow: hidden;
    }

    .info-card.has-image {
        padding: 0;
    }

    .info-card-inner {
        padding: 40px;
    }

    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), #00e5ff, var(--primary));
        background-size: 200% 100%;
        transform: scaleX(0);
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: shimmer 3s linear infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .info-card:hover::before {
        transform: scaleX(1);
    }

    .info-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(0, 188, 212, 0.1) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.6s ease;
        pointer-events: none;
    }

    .info-card:hover::after {
        opacity: 1;
    }

    .info-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 30px 90px rgba(0, 188, 212, 0.25), 0 0 60px rgba(0, 188, 212, 0.1);
        border-color: rgba(0, 188, 212, 0.3);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .info-card:nth-child(2) {
        animation-delay: 0.1s;
    }

    .info-card:nth-child(3) {
        animation-delay: 0.2s;
    }

    .info-card-image {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 24px 24px 0 0;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        transition: all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .info-card:hover .info-card-image {
        transform: scale(1.05);
        filter: brightness(1.1) contrast(1.05);
    }

    .info-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #000;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .info-title-icon {
        width: 36px;
        height: 36px;
        padding: 7px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-title-icon svg {
        width: 22px;
        height: 22px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
    }

    .info-content {
        font-size: 1.05rem;
        line-height: 1.9;
        color: #666;
    }

    .info-meta {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #999;
        font-size: 0.9rem;
    }

    .info-meta svg {
        width: 16px;
        height: 16px;
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
    }

    .empty-state {
        text-align: center;
        padding: 80px 40px;
    }

    .empty-state svg {
        width: 100px;
        height: 100px;
        stroke: #ddd;
        margin-bottom: 25px;
    }

    .empty-state h4 {
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
    }
</style>
@endsection
