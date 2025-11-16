@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

@php
use Illuminate\Support\Facades\Auth;
@endphp
<style>
/* Modern Dashboard Styling - Ocean/Cyber Theme */
body {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #00bcd4 100%) !important;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

.dashboard-container {
    background: transparent;
    min-height: 100vh;
    position: relative;
    overflow: hidden;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 80%, rgba(0, 188, 212, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(30, 136, 229, 0.06) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(13, 71, 161, 0.04) 0%, transparent 50%),
        radial-gradient(circle at 70% 60%, rgba(0, 172, 193, 0.05) 0%, transparent 50%);
    z-index: -1;
    pointer-events: none;
}

/* Ocean wave effect */
body::after {
    content: '';
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100px;
    background: linear-gradient(0deg, rgba(0, 188, 212, 0.1) 0%, transparent 100%);
    z-index: -1;
    pointer-events: none;
}

.dashboard-content {
    position: relative;
    z-index: 1;
    padding: 2rem 0;
}

/* Welcome Section */
.welcome-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 25px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 20px 60px rgba(0, 188, 212, 0.1);
    animation: slideInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.welcome-icon {
    background: linear-gradient(135deg, #00bcd4, #1e88e5);
    border-radius: 20px;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
    animation: pulse 2s infinite;
}

.welcome-title {
    background: linear-gradient(135deg, #00bcd4, #1e88e5, #0d47a1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 900;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 0 30px rgba(0, 188, 212, 0.3);
}

/* Modern Stat Cards */
.modern-stat-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.modern-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #00bcd4, #0097a7);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.modern-stat-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(0, 188, 212, 0.2);
    border-color: rgba(0, 188, 212, 0.4);
}

.modern-stat-card:hover::before {
    transform: scaleX(1);
}

.stat-icon-modern {
    width: 70px;
    height: 70px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white !important;
    margin-bottom: 1rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.stat-icon-modern i {
    color: white !important;
    font-size: 1.8rem;
}

.stat-icon-photos {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

.stat-icon-galleries {
    background: linear-gradient(135deg, #0d47a1, #1976d2);
}

.stat-icon-categories {
    background: linear-gradient(135deg, #00acc1, #00bcd4);
}

.modern-stat-card:hover .stat-icon-modern {
    transform: scale(1.1) rotate(5deg);
}

.modern-stat-card:hover .stat-icon-modern i {
    color: white !important;
}

.stat-number {
    font-size: 3rem;
    font-weight: 900;
    color: #333;
    margin-bottom: 0.5rem;
    line-height: 1;
}

.stat-label {
    color: #666;
    font-weight: 600;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Modern Quick Actions Card */
.quick-actions-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 25px;
    padding: 2.5rem;
    box-shadow: 0 20px 60px rgba(0, 188, 212, 0.1);
    animation: slideInUp 1s cubic-bezier(0.4, 0, 0.2, 1);
}

.quick-actions-title {
    color: #333;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
}

.quick-actions-title i {
    background: linear-gradient(135deg, #81d4fa, #00bcd4);
    border-radius: 12px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
    color: #fff;
}

/* Modern Action Buttons */
.modern-action-btn {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 188, 212, 0.2);
    border-radius: 15px;
    padding: 1.5rem 1rem;
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 188, 212, 0.05);
}

.modern-action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 188, 212, 0.1), transparent);
    transition: left 0.5s ease;
}

.modern-action-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 188, 212, 0.15);
    border-color: rgba(0, 188, 212, 0.4);
    color: #00bcd4;
}

.modern-action-btn:hover::before {
    left: 100%;
}

.action-icon {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #1976d2;
    transition: all 0.3s ease;
}

.modern-action-btn:hover .action-icon {
    transform: scale(1.2);
    color: #00bcd4;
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

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
        transform: scale(1);
    }
    50% {
        box-shadow: 0 15px 50px rgba(30, 136, 229, 0.6);
        transform: scale(1.05);
    }
}

/* Fix main content and admin layout backgrounds */
.main-content {
    background: transparent !important;
    position: relative;
    z-index: 1;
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

/* Alert styling for ocean/cyber theme */
.alert-success {
    background: rgba(0, 188, 212, 0.1) !important;
    backdrop-filter: blur(15px) !important;
    border: 1px solid rgba(0, 188, 212, 0.3) !important;
    border-radius: 15px !important;
    color: rgba(0, 0, 0, 0.8) !important;
    box-shadow: 0 4px 20px rgba(0, 188, 212, 0.1) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-section {
        padding: 2rem;
        text-align: center;
    }
    
    .welcome-title {
        font-size: 2rem;
    }
    
    .modern-stat-card {
        padding: 1.5rem;
        text-align: center;
    }
    
    .stat-number {
        font-size: 2.5rem;
    }
    
    .quick-actions-card {
        padding: 2rem;
    }
    
    .modern-action-btn {
        padding: 1rem;
    }
    
    .action-icon {
        font-size: 1.5rem;
    }
}
</style>

<div class="dashboard-container">
    <div class="dashboard-content">
        <div class="container-fluid">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="welcome-section">
                                <div class="d-flex align-items-center">
                                    <div class="welcome-icon me-4">
                                        <i class="fas fa-tachometer-alt" style="font-size: 2rem; color: white;"></i>
                                    </div>
                                    <div>
                                        @php
                                            $currentUser = null;
                                            $displayName = 'Admin';
                                            
                                            if (Auth::guard('petugas')->check()) {
                                                $currentUser = Auth::guard('petugas')->user();
                                                $displayName = $currentUser->name ?? $currentUser->nama ?? $currentUser->username ?? 'Admin';
                                            } elseif (Auth::guard('web')->check()) {
                                                $currentUser = Auth::guard('web')->user();
                                                $displayName = $currentUser->nama ?? $currentUser->name ?? $currentUser->username ?? 'Admin';
                                            }
                                        @endphp
                                        <h1 class="welcome-title">Welcome, {{ $displayName }}!</h1>
                                        <p class="text-muted mb-0" style="font-size: 1.1rem;">Here's an overview of your SMKN 4 Gallery management system</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="modern-stat-card">
                                <div class="stat-icon-modern stat-icon-photos">
                                    <i class="fas fa-images"></i>
                                </div>
                                <div class="stat-number">{{ $totalFotos }}</div>
                                <div class="stat-label">Total Photos</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="modern-stat-card">
                                <div class="stat-icon-modern stat-icon-galleries">
                                    <i class="fas fa-folder"></i>
                                </div>
                                <div class="stat-number">{{ $totalGalleries }}</div>
                                <div class="stat-label">Total Galleries</div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="modern-stat-card">
                                <div class="stat-icon-modern stat-icon-categories">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div class="stat-number">{{ $totalKategoris }}</div>
                                <div class="stat-label">Total Categories</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="quick-actions-card">
                                <h5 class="quick-actions-title">
                                    <i class="fas fa-bolt"></i>
                                    Quick Actions
                                </h5>
                                <div class="row">
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('fotos.create') }}" class="modern-action-btn w-100">
                                            <i class="fas fa-plus action-icon"></i>
                                            <span>Add Photo</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('galleries.create') }}" class="modern-action-btn w-100">
                                            <i class="fas fa-folder-plus action-icon"></i>
                                            <span>Create Gallery</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('kategoris.create') }}" class="modern-action-btn w-100">
                                            <i class="fas fa-tag action-icon"></i>
                                            <span>Add Category</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('fotos.index') }}" class="modern-action-btn w-100">
                                            <i class="fas fa-eye action-icon"></i>
                                            <span>View Photos</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('admin.komentar.index') }}" class="modern-action-btn w-100">
                                            <i class="fas fa-comments action-icon"></i>
                                            <span>Comments</span>
                                        </a>
                                    </div>
                                    <div class="col-md-4 col-lg-2 mb-3">
                                        <a href="{{ route('view.index') }}" class="modern-action-btn w-100" target="_blank">
                                            <i class="fas fa-external-link-alt action-icon"></i>
                                            <span>View Gallery</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
@endsection