@extends('layouts.admin')

@section('title', 'Analytics Dashboard')

@section('page-title', 'Analytics Dashboard')

@section('styles')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Modern Ocean Theme - Analytics */
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.modern-page-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
}

.page-title {
    background: linear-gradient(135deg, #00bcd4, #87ceeb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(31, 38, 135, 0.3);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: white;
}

.stat-icon.blue {
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
}

.stat-icon.purple {
    background: linear-gradient(135deg, #7c4dff, #9575cd);
    box-shadow: 0 4px 15px rgba(124, 77, 255, 0.3);
}

.stat-icon.green {
    background: linear-gradient(135deg, #26a69a, #4db6ac);
    box-shadow: 0 4px 15px rgba(38, 166, 154, 0.3);
}

.stat-icon.orange {
    background: linear-gradient(135deg, #ff9800, #ffa726);
    box-shadow: 0 4px 15px rgba(255, 152, 0, 0.3);
}

.stat-icon.pink {
    background: linear-gradient(135deg, #ec407a, #f06292);
    box-shadow: 0 4px 15px rgba(236, 64, 122, 0.3);
}

.stat-icon.teal {
    background: linear-gradient(135deg, #00acc1, #26c6da);
    box-shadow: 0 4px 15px rgba(0, 172, 193, 0.3);
}

.stat-label {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.stat-value {
    color: white;
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
}

/* Content Cards */
.content-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.2);
}

.content-card-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.content-card-title {
    color: white;
    font-size: 1.25rem;
    font-weight: 700;
    margin: 0;
}

.content-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: white;
}

.content-card-icon i {
    color: #ffffff;
}

/* List Items */
.activity-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.activity-item {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
}

.activity-item:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateX(5px);
}

.activity-info {
    flex: 1;
}

.activity-title {
    color: white;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.activity-meta {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
}

.activity-badge {
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    color: rgba(255, 255, 255, 0.8);
}

.empty-state i {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 1rem;
}

/* Animation */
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

.stat-card,
.content-card {
    animation: slideInUp 0.6s ease-out;
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, rgba(0, 188, 212, 0.3), rgba(135, 206, 235, 0.3));
    border: 1px solid rgba(0, 188, 212, 0.3);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    text-align: center;
    backdrop-filter: blur(15px);
}

.welcome-banner h2 {
    color: white;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-banner p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
    margin: 0;
}

.welcome-banner .emoji {
    font-size: 3rem;
    margin-bottom: 1rem;
}

/* Quick Actions */
.quick-action-btn {
    display: block;
    text-decoration: none;
    color: inherit;
    padding: 1.5rem;
    text-align: center;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    margin-bottom: 1rem;
}

.quick-action-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    text-decoration: none;
    color: inherit;
}

.quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 1rem;
    color: white;
}

.quick-action-text {
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Analytics Tabs */
#analytics-tab-nav {
    background: rgba(255, 255, 255, 0.08);
    border-radius: 999px;
    padding: 0.35rem;
    display: inline-flex;
    backdrop-filter: blur(16px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

#analytics-tab-nav .nav-link {
    border-radius: 999px;
    padding: 0.55rem 1.5rem;
    font-weight: 600;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.75);
    background: transparent;
    border: 1px solid transparent;
    transition: all 0.2s ease;
}

#analytics-tab-nav .nav-link:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
}

#analytics-tab-nav .nav-link.active {
    color: #ffffff;
    background: linear-gradient(135deg, #00bcd4, #764ba2);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
    border-color: rgba(255, 255, 255, 0.25);
}

#analytics-tab-nav .nav-link i {
    font-size: 1rem;
}

/* Report Export Buttons */
.btn-export {
    border: none;
    border-radius: 999px;
    padding: 0.7rem 1.6rem;
    font-weight: 600;
    font-size: 0.95rem;
    letter-spacing: 0.02em;
    color: #ffffff !important;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
    position: relative;
    overflow: hidden;
    transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.4);
    filter: brightness(1.05);
}

.btn-export:active {
    transform: translateY(0);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
}

.btn-export i {
    font-size: 1.05rem;
}

.btn-export span {
    color: #ffffff !important;
}

.btn-export * {
    color: #ffffff !important;
}

.btn-export::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.28), transparent 55%);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
}

.btn-export:hover::before {
    opacity: 1;
}

.btn-export-pdf {
    background: linear-gradient(135deg, #d32f2f, #f44336);
}

.btn-export-docx {
    background: linear-gradient(135deg, #1565c0, #1e88e5);
}

.btn-export-excel {
    background: linear-gradient(135deg, #2e7d32, #43a047);
}
</style>
@endsection

@section('content')
    <div class="mb-4">
        <ul class="nav nav-pills" id="analytics-tab-nav">
            <li class="nav-item">
                <button type="button" class="nav-link active" id="analytics-tab-button" onclick="showAnalyticsTab('dashboard')">
                    <i class="fas fa-chart-line me-2"></i>
                    Analytics
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" id="reports-tab-button" onclick="showAnalyticsTab('reports')">
                    <i class="fas fa-file-alt me-2"></i>
                    Reports
                </button>
            </li>
        </ul>
    </div>

    <div id="analytics-dashboard-section">
        <!-- Modern Header -->
        <div class="modern-page-header">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-chart-line me-3"></i>
                    Analytics Dashboard
                </h1>
                <p class="text-white-50 mb-0" style="font-size: 1.1rem;">
                    Monitor your gallery performance and statistics
                </p>
            </div>
        </div>

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="emoji">📊</div>
            <h2>Welcome to Analytics!</h2>
            <p>Here you can view comprehensive statistics and insights about your gallery system</p>
        </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-label">Total Photos</div>
            <div class="stat-value">{{ number_format($analytics['total_photos']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-photo-video"></i>
            </div>
            <div class="stat-label">Total Galleries</div>
            <div class="stat-value">{{ number_format($analytics['total_galleries']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-label">Total Views</div>
            <div class="stat-value">{{ number_format($analytics['total_views']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-heart"></i>
            </div>
            <div class="stat-label">Total Likes</div>
            <div class="stat-value">{{ number_format($analytics['total_likes']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon pink">
                <i class="fas fa-comments"></i>
            </div>
            <div class="stat-label">Comments</div>
            <div class="stat-value">{{ number_format($analytics['total_comments']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon teal">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-label">Engagement</div>
            <div class="stat-value">{{ number_format($analytics['total_engagement']) }}</div>
        </div>
    </div>

    <!-- Upload Metrics Row -->
    <div class="row mb-4">
        <div class="col-lg-3">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-upload"></i>
                </div>
                <div class="stat-label">This Month</div>
                <div class="stat-value">{{ $analytics['uploads_this_month'] }}</div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-label">Last Month</div>
                <div class="stat-value">{{ $analytics['uploads_last_month'] }}</div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="stat-label">Avg/Week</div>
                <div class="stat-value">{{ $analytics['avg_uploads_per_week'] }}</div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-label">Most Active</div>
                <div class="stat-value" style="font-size: 1rem;">
                    @if($analytics['most_active_uploader'])
                        {{ $analytics['most_active_uploader']->uploader_name ?? 'Admin' }}
                    @else
                        No data
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <!-- Monthly Uploads Chart -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="content-card-title">Monthly Upload Trends</h3>
                </div>
                <div style="position: relative; height: 300px;">
                    <canvas id="monthlyUploadsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Engagement Breakdown -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="content-card-title">Engagement Breakdown</h3>
                </div>
                <div style="position: relative; height: 300px;">
                    <canvas id="engagementChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="row">
        <!-- Recent Photos -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3 class="content-card-title">Recent Photos</h3>
                </div>
                @if($analytics['recent_photos']->count() > 0)
                    <ul class="activity-list">
                        @foreach($analytics['recent_photos'] as $photo)
                            <li class="activity-item">
                                <div class="activity-info">
                                    <div class="activity-title">{{ $photo->judul }}</div>
                                    <div class="activity-meta">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $photo->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <span class="activity-badge">
                                    <i class="fas fa-eye me-1"></i>
                                    View
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="empty-state">
                        <i class="fas fa-image"></i>
                        <p>No recent photos</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Galleries -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-photo-video"></i>
                    </div>
                    <h3 class="content-card-title">Recent Galleries</h3>
                </div>
                @if($analytics['recent_galleries']->count() > 0)
                    <ul class="activity-list">
                        @foreach($analytics['recent_galleries'] as $gallery)
                            <li class="activity-item">
                                <div class="activity-info">
                                    <div class="activity-title">{{ $gallery->nama }}</div>
                                    <div class="activity-meta">
                                        <i class="fas fa-images me-1"></i>
                                        {{ $gallery->fotos->count() }} photos
                                        <i class="fas fa-calendar ms-2 me-1"></i>
                                        {{ $gallery->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <span class="activity-badge">
                                    <i class="fas fa-eye me-1"></i>
                                    View
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="empty-state">
                        <i class="fas fa-photo-video"></i>
                        <p>No recent galleries</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Top Viewed Galleries -->
    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-icon">
                <i class="fas fa-eye"></i>
            </div>
            <h3 class="content-card-title">Top Viewed Galleries</h3>
        </div>
        @if($analytics['top_viewed_galleries']->count() > 0)
            <div class="table-responsive">
                <table class="table" style="color: white;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.2);">
                            <th style="color: rgba(255,255,255,0.9); border: none;">#</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Gallery</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Category</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Views</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($analytics['top_viewed_galleries'] as $index => $gallery)
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="border: none;">{{ $index + 1 }}</td>
                            <td style="border: none;">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $gallery->cover_image_url }}" alt="{{ $gallery->nama }}" 
                                         style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; margin-right: 10px;">
                                    <span>{{ Str::limit($gallery->nama, 30) }}</span>
                                </div>
                            </td>
                            <td style="border: none;">
                                <span class="badge" style="background: rgba(0,188,212,0.3); color: white;">
                                    {{ $gallery->kategori->nama ?? 'No Category' }}
                                </span>
                            </td>
                            <td style="border: none;">
                                <span style="color: #00bcd4; font-weight: 600;">{{ number_format($gallery->views) }}</span>
                            </td>
                            <td style="border: none; color: rgba(255,255,255,0.7);">
                                {{ $gallery->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-eye"></i>
                <p>No gallery views recorded yet</p>
            </div>
        @endif
    </div>

    <!-- Gallery Popularity Score -->
    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h3 class="content-card-title">Top Galleries by Popularity Score</h3>
        </div>
        @if($analytics['top_galleries_by_score']->count() > 0)
            <div class="table-responsive">
                <table class="table" style="color: white;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.2);">
                            <th style="color: rgba(255,255,255,0.9); border: none;">#</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Gallery</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Score</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Views</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Likes</th>
                            <th style="color: rgba(255,255,255,0.9); border: none;">Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($analytics['top_galleries_by_score'] as $index => $gallery)
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <td style="border: none;">
                                @if($index == 0)
                                    <i class="fas fa-crown" style="color: #ffd700;"></i> 1
                                @elseif($index == 1)
                                    <i class="fas fa-medal" style="color: #c0c0c0;"></i> 2
                                @elseif($index == 2)
                                    <i class="fas fa-medal" style="color: #cd7f32;"></i> 3
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>
                            <td style="border: none;">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $gallery->cover_image_url }}" alt="{{ $gallery->nama }}" 
                                         style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; margin-right: 10px;">
                                    <span>{{ Str::limit($gallery->nama, 25) }}</span>
                                </div>
                            </td>
                            <td style="border: none;">
                                <span style="color: #ffd700; font-weight: 700; font-size: 1.1rem;">
                                    {{ number_format($gallery->calculated_score) }}
                                </span>
                            </td>
                            <td style="border: none; color: #00bcd4;">{{ number_format($gallery->views) }}</td>
                            <td style="border: none; color: #e91e63;">{{ number_format($gallery->likes_count) }}</td>
                            <td style="border: none; color: #4caf50;">{{ number_format($gallery->komentar->count()) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-trophy"></i>
                <p>No popularity data available yet</p>
            </div>
        @endif
    </div>

    <!-- Category Analytics and User Behavior -->
    <div class="row">
        <!-- Category Performance -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="content-card-title">Category Performance</h3>
                </div>
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <div style="padding: 1rem; background: rgba(0,188,212,0.2); border-radius: 12px; margin-bottom: 1rem;">
                            <div style="color: #00bcd4; font-size: 1.5rem; font-weight: 700;">
                                {{ $analytics['top_category_by_galleries']->nama ?? 'No Data' }}
                            </div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                                Most Galleries ({{ $analytics['top_category_by_galleries']->galleries_count ?? 0 }})
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="padding: 1rem; background: rgba(156,39,176,0.2); border-radius: 12px;">
                            <div style="color: #9c27b0; font-size: 1.5rem; font-weight: 700;">
                                {{ $analytics['top_category_by_views']->nama ?? 'No Data' }}
                            </div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                                Most Views ({{ number_format($analytics['top_category_by_views']->total_views ?? 0) }})
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Active Users -->
        <div class="col-lg-6">
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="content-card-title">Most Active Users</h3>
                </div>
                @if($analytics['top_active_users']->count() > 0)
                    <ul class="activity-list">
                        @foreach($analytics['top_active_users']->take(5) as $user)
                            <li class="activity-item">
                                <div class="activity-info">
                                    <div class="activity-title">{{ $user->nama ?? $user->username }}</div>
                                    <div class="activity-meta">
                                        <i class="fas fa-chart-line me-1"></i>
                                        {{ $user->total_interactions }} total interactions
                                    </div>
                                </div>
                                <span class="activity-badge">
                                    {{ $user->total_interactions }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>No active users data yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- System Health -->
    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-icon">
                <i class="fas fa-heartbeat"></i>
            </div>
            <h3 class="content-card-title">System Health</h3>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="text-center" style="padding: 1rem;">
                    <div style="color: #4caf50; font-size: 2rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div style="color: white; font-weight: 600;">System Status</div>
                    <div style="color: rgba(255, 255, 255, 0.7);">Online</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center" style="padding: 1rem;">
                    <div style="color: #00bcd4; font-size: 2rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-database"></i>
                    </div>
                    <div style="color: white; font-weight: 600;">Database</div>
                    <div style="color: rgba(255, 255, 255, 0.7);">Connected</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center" style="padding: 1rem;">
                    <div style="color: #ff9800; font-size: 2rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-server"></i>
                    </div>
                    <div style="color: white; font-weight: 600;">Server Load</div>
                    <div style="color: rgba(255, 255, 255, 0.7);">Normal</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center" style="padding: 1rem;">
                    <div style="color: #9c27b0; font-size: 2rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div style="color: white; font-weight: 600;">Security</div>
                    <div style="color: rgba(255, 255, 255, 0.7);">Protected</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-icon">
                <i class="fas fa-bolt"></i>
            </div>
            <h3 class="content-card-title">Quick Actions</h3>
        </div>
        <div class="row">
            <div class="col-md-3">
                <a href="{{ route('fotos.create') }}" class="quick-action-btn">
                    <div class="quick-action-icon blue">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="quick-action-text">Add Photo</div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('galleries.create') }}" class="quick-action-btn">
                    <div class="quick-action-icon purple">
                        <i class="fas fa-folder-plus"></i>
                    </div>
                    <div class="quick-action-text">Create Gallery</div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('kategoris.index') }}" class="quick-action-btn">
                    <div class="quick-action-icon green">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="quick-action-text">Manage Categories</div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.komentar.index') }}" class="quick-action-btn">
                    <div class="quick-action-icon orange">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="quick-action-text">View Comments</div>
                </a>
            </div>
        </div>
    </div>

    </div> <!-- end #analytics-dashboard-section -->

    <div id="analytics-reports-section" style="display: none;">
        <div class="content-card">
            <div class="content-card-header">
                <div class="content-card-icon">
                    <i class="fas fa-file-export"></i>
                </div>
                <h3 class="content-card-title">Reports</h3>
            </div>

            <h2 class="text-xl font-semibold">Export Reports</h2>
            <p>Download detailed analytics reports in PDF, DOCX, or Excel format.</p>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <button class="btn-export btn-export-pdf" type="button" onclick="exportPDF()">
                    <i class="fas fa-file-pdf"></i>
                    <span>Export PDF</span>
                </button>
                <button class="btn-export btn-export-docx" type="button" onclick="exportDOC()">
                    <i class="fas fa-file-word"></i>
                    <span>Export DOCX</span>
                </button>
                <button class="btn-export btn-export-excel" type="button" onclick="exportXLSX()">
                    <i class="fas fa-file-excel"></i>
                    <span>Export Excel</span>
                </button>
            </div>

            <form id="export-pdf-form" action="{{ route('admin.analytics.export.pdf') }}" method="POST" class="d-none">
                @csrf
            </form>
            <form id="export-docx-form" action="{{ route('admin.analytics.export.docx') }}" method="POST" class="d-none">
                @csrf
            </form>
            <form id="export-excel-form" action="{{ route('admin.analytics.export.excel') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function showAnalyticsTab(tab) {
    const dashboardSection = document.getElementById('analytics-dashboard-section');
    const reportsSection = document.getElementById('analytics-reports-section');
    const dashboardBtn = document.getElementById('analytics-tab-button');
    const reportsBtn = document.getElementById('reports-tab-button');

    if (tab === 'reports') {
        if (dashboardSection) dashboardSection.style.display = 'none';
        if (reportsSection) reportsSection.style.display = '';
        if (dashboardBtn) dashboardBtn.classList.remove('active');
        if (reportsBtn) reportsBtn.classList.add('active');
    } else {
        if (dashboardSection) dashboardSection.style.display = '';
        if (reportsSection) reportsSection.style.display = 'none';
        if (dashboardBtn) dashboardBtn.classList.add('active');
        if (reportsBtn) reportsBtn.classList.remove('active');
    }
}

function exportPDF() {
    const form = document.getElementById('export-pdf-form');
    if (form) form.submit();
}

function exportDOC() {
    const form = document.getElementById('export-docx-form');
    if (form) form.submit();
}

function exportXLSX() {
    const form = document.getElementById('export-excel-form');
    if (form) form.submit();
}

document.addEventListener('DOMContentLoaded', function() {
    // Monthly Uploads Chart
    const monthlyCtx = document.getElementById('monthlyUploadsChart').getContext('2d');
    const monthlyData = @json($analytics['monthly_uploads']);
    
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [{
                label: 'Uploads',
                data: monthlyData.map(item => item.count),
                borderColor: '#00bcd4',
                backgroundColor: 'rgba(0, 188, 212, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00bcd4',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: 'white'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.8)'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                },
                y: {
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.8)'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                }
            }
        }
    });

    // Engagement Breakdown Chart
    const engagementCtx = document.getElementById('engagementChart').getContext('2d');
    
    new Chart(engagementCtx, {
        type: 'doughnut',
        data: {
            labels: ['Views', 'Likes', 'Comments', 'Shares', 'Bookmarks'],
            datasets: [{
                data: [
                    {{ $analytics['total_views'] }},
                    {{ $analytics['total_likes'] }},
                    {{ $analytics['total_comments'] }},
                    {{ $analytics['total_shares'] }},
                    {{ $analytics['total_bookmarks'] }}
                ],
                backgroundColor: [
                    '#00bcd4',
                    '#e91e63',
                    '#4caf50',
                    '#ff9800',
                    '#9c27b0'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: 'white',
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
});
</script>
@endsection
