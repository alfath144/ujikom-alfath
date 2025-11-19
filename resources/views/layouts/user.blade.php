<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'User Dashboard') - NoirVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome with fallback (SRI removed to prevent blocking due to mismatched digest) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://use.fontawesome.com/releases/v6.4.0/css/all.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            color: white;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        /* Ensure sidebar content is scrollable */
        .sidebar .nav {
            flex-wrap: nowrap;
        }
        
        /* Smooth scrolling */
        .sidebar {
            scroll-behavior: smooth;
        }
        .main-content {
            background: transparent;
            min-height: 100vh;
            margin-left: 0; /* sidebar hidden by default */
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block !important;
            }
        }
        
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: #667eea;
            border: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .sidebar-logo {
            height: 32px;
            width: auto;
            transition: all 0.3s ease;
            filter: brightness(1.1);
        }
        
        .sidebar h4:hover .sidebar-logo {
            transform: scale(1.1);
            filter: brightness(1.3) drop-shadow(0 0 8px rgba(255, 255, 255, 0.3));
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
        }
        .table td {
            vertical-align: middle;
            border-color: #e9ecef;
        }
        .interaction-btn {
            transition: all 0.3s ease;
            border: none;
            background: none;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
        }
        .interaction-btn:hover {
            transform: translateY(-2px);
        }
        .interaction-btn.liked {
            color: #e74c3c;
        }
        .interaction-btn.bookmarked {
            color: #f39c12;
        }
        .interaction-btn.shared {
            color: #3498db;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .category-filter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .nav-pills .nav-link {
            color: #6c757d;
            font-weight: 500;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .stats-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }
        .loading {
            display: none;
        }
        .loading.show {
            display: block;
        }
        @yield('styles')
    </style>
    <!-- Global Black & White Theme -->
    <link href="{{ asset('css/theme-bw.css') }}" rel="stylesheet">
    <script>
        // Pre-paint: keep sidebar open across navigations on desktop without flicker
        (function(){
            try {
                var saved = localStorage.getItem('sb_collapsed');
                var isDesktop = window.matchMedia('(min-width: 993px)').matches;
                if (isDesktop && saved === '0') {
                    document.documentElement.classList.add('sb-open');
                }
            } catch (e) {}
        })();
    </script>
    
    <style>
        /* FORCE REMOVE ANY LOADING OVERLAY - CRITICAL FIX */
        .page-transition,
        #pageTransition {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            z-index: -9999 !important;
        }
        
        body.loading {
            overflow: auto !important;
            pointer-events: auto !important;
        }
        
        body::before,
        body::after {
            display: none !important;
        }
        
        /* Ensure no overlay blocks content */
        * {
            pointer-events: auto !important;
        }
    </style>
</head>
<body>
    <script>
        // FORCE CLEANUP - Run immediately before anything else
        (function() {
            document.body.classList.remove('loading');
            document.body.style.overflow = 'auto';
            document.body.style.pointerEvents = 'auto';
            
            // Remove any overlay elements
            const overlays = document.querySelectorAll('.page-transition, #pageTransition, [class*="transition"], [class*="overlay"]');
            overlays.forEach(function(el) {
                if (el) {
                    el.style.display = 'none';
                    el.style.opacity = '0';
                    el.style.visibility = 'hidden';
                    el.style.pointerEvents = 'none';
                    el.style.zIndex = '-9999';
                    if (el.parentNode) {
                        el.parentNode.removeChild(el);
                    }
                }
            });
        })();
    </script>
    
    <div class="container-fluid p-0">
        <!-- Mobile Sidebar Toggle -->
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Sidebar (default collapsed) -->
        <div class="sidebar collapsed" id="sidebar">
                <div class="p-3 pb-5">
                    <h4 class="text-center mb-4 d-flex align-items-center justify-content-center">
                        <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="sidebar-logo me-2">
                        NoirVault
                    </h4>
                    
                    <div class="text-center mb-4">
                        <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        @php
                            // Get user from the correct guard
                            $currentUser = null;
                            $isAdminGuard = Auth::guard('petugas')->check();
                            $isUserGuard = Auth::guard('web')->check();
                            if ($isAdminGuard) {
                                $currentUser = Auth::guard('petugas')->user();
                                $displayName = $currentUser->nama ?? $currentUser->username ?? 'Admin';
                                $displayRole = $currentUser->role === 'super_admin' ? 'Super Admin' : ucfirst($currentUser->role ?? 'Admin');
                            } elseif ($isUserGuard) {
                                $currentUser = Auth::guard('web')->user();
                                $displayName = $currentUser->nama ?? $currentUser->name ?? 'User';
                                $displayRole = ucfirst($currentUser->role ?? 'User');
                            } else {
                                $displayName = 'User';
                                $displayRole = 'User';
                            }
                        @endphp
                        <h6 class="mt-2 mb-1">{{ $displayName }}</h6>
                        <small class="text-white-50">{{ $currentUser ? $currentUser->email : 'user@smkn4.com' }}</small>
                        <div class="mt-1">
                            <span class="badge bg-white text-dark">{{ $displayRole }}</span>
                        </div>
                    </div>

                    <nav class="nav flex-column">
                        @php
                            // Use the same logic as above for consistency
                            $isAdminGuard = Auth::guard('petugas')->check();
                            $isUserGuard = Auth::guard('web')->check();
                        @endphp
                        
                        @if($isAdminGuard)
                            <!-- Admin Navigation -->
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                            <a class="nav-link {{ request()->routeIs('view.*') ? 'active' : '' }}" href="{{ route('view.photos') }}">
                                <i class="fas fa-eye me-2"></i> View Contents
                            </a>
                            <a class="nav-link d-flex justify-content-between align-items-center {{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'active' : '' }}" data-bs-toggle="collapse" href="#manageContents" role="button" aria-expanded="{{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'true' : 'false' }}" aria-controls="manageContents">
                                <span><i class="fas fa-layer-group me-2"></i> Manage Contents</span>
                                <i class="fas fa-chevron-down small"></i>
                            </a>
                            <div class="collapse {{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'show' : '' }}" id="manageContents">
                                <nav class="nav flex-column ms-3">
                                    <a class="nav-link {{ request()->routeIs('fotos.*') ? 'active' : '' }}" href="{{ route('fotos.index') }}">
                                        <i class="fas fa-image me-2"></i> Photos
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}">
                                        <i class="fas fa-images me-2"></i> Galleries
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}" href="{{ route('kategoris.index') }}">
                                        <i class="fas fa-tags me-2"></i> Categories
                                    </a>
                                </nav>
                            </div>
                            <a class="nav-link d-flex justify-content-between align-items-center {{ (request()->routeIs('admin.komentar.*') || request()->routeIs('admin.reports.*')) ? 'active' : '' }}" data-bs-toggle="collapse" href="#manageCommunity" role="button" aria-expanded="{{ (request()->routeIs('admin.komentar.*') || request()->routeIs('admin.reports.*')) ? 'true' : 'false' }}" aria-controls="manageCommunity">
                                <span><i class="fas fa-users me-2"></i> Manage Community/Interaction</span>
                                <i class="fas fa-chevron-down small"></i>
                            </a>
                            <div class="collapse {{ (request()->routeIs('admin.komentar.*') || request()->routeIs('admin.reports.*')) ? 'show' : '' }}" id="manageCommunity">
                                <nav class="nav flex-column ms-3">
                                    <a class="nav-link {{ request()->routeIs('admin.komentar.*') ? 'active' : '' }}" href="{{ route('admin.komentar.index') }}">
                                        <i class="fas fa-comments me-2"></i> Manage Comments
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                                        <i class="fas fa-flag me-2"></i> Manage Reports
                                    </a>
                                </nav>
                            </div>
                            <a class="nav-link {{ request()->routeIs('agenda.admin') ? 'active' : '' }}" href="{{ route('agenda.admin') }}">
                                <i class="fas fa-calendar-alt me-2"></i> Manage Agenda
                            </a>
                            @php
                                // Check if user can access admin management
                                $isAdmin = false;
                                $isSuperAdmin = false;
                                
                                if ($isAdminGuard) {
                                    $user = Auth::guard('petugas')->user();
                                    $isAdmin = ($user && method_exists($user, 'canAccessAdmin')) ? $user->canAccessAdmin() : false;
                                    $isSuperAdmin = ($user && method_exists($user, 'isSuperAdmin')) ? $user->isSuperAdmin() : false;
                                } elseif ($isUserGuard) {
                                    $user = Auth::guard('web')->user();
                                    $isAdmin = ($user && method_exists($user, 'canAccessAdmin')) ? $user->canAccessAdmin() : false;
                                    $isSuperAdmin = ($user && method_exists($user, 'isSuperAdmin')) ? $user->isSuperAdmin() : false;
                                }
                            @endphp
                            @if($isAdmin)
                            <a class="nav-link {{ (request()->routeIs('admin.management') || request()->routeIs('admin.management.*')) ? 'active' : '' }}" href="{{ route('admin.management') }}">
                                <i class="fas fa-user-shield me-2"></i> Management Admin
                            </a>
                            @endif
                        @else
                            <!-- User Navigation -->
                            <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                            <a class="nav-link {{ request()->routeIs('view.*') ? 'active' : '' }}" href="{{ route('view.photos') }}">
                                <i class="fas fa-eye me-2"></i> View Contents
                            </a>

                            @php
                                $unreadCount = 0;
                                try {
                                    if ($isUserGuard && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                                        $unreadCount = \App\Models\Notification::where('user_id', Auth::guard('web')->id())
                                            ->whereNull('read_at')
                                            ->count();
                                    }
                                } catch (\Throwable $e) {
                                    $unreadCount = 0;
                                }
                            @endphp
                            <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('user.notifications.*') ? 'active' : '' }}" href="{{ route('user.notifications.index') }}">
                                <span><i class="fas fa-bell me-2"></i> Notifications</span>
                                @if($unreadCount > 0)
                                    <span class="badge bg-danger">{{ $unreadCount }}</span>
                                @endif
                            </a>
                            <a class="nav-link {{ request()->routeIs('information.user') ? 'active' : '' }}" href="{{ route('information.user') }}">
                                <i class="fas fa-info-circle me-2"></i> Information
                            </a>
                            <a class="nav-link {{ request()->routeIs('agenda.user') ? 'active' : '' }}" href="{{ route('agenda.user') }}">
                                <i class="fas fa-calendar-alt me-2"></i> Agenda
                            </a>
                        @endif
                        <hr class="my-3">
                        <div class="nav-item dropdown dropup">
                            <a class="nav-link dropdown-toggle" href="#" id="settingsMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="settingsMenu">
                                <li><a class="dropdown-item" href="{{ route('user.settings.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('user.settings.bookmarks') }}"><i class="fas fa-bookmark me-2"></i>My Bookmarks</a></li>
                                <li><a class="dropdown-item disabled" href="#"><i class="fas fa-images me-2"></i>Gallery Settings (soon)</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
        </div>

        <!-- Floating Sidebar FAB (desktop collapsible, mobile off-canvas) -->
        <button id="sidebarFab" class="sidebar-fab" type="button" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Main Content -->
        <div class="main-content">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                    <div class="container-fluid">
                        <span class="navbar-brand">@yield('page-title', 'Dashboard')</span>
                        <div class="navbar-nav ms-auto">
                            <span class="navbar-text me-3">
                                <i class="fas fa-clock me-1"></i>
                                {{ now()->format('d M Y H:i') }}
                            </span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
        </div>
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Global Interaction System (single source of truth) -->
    <script src="{{ asset('js/global-interaction-system.js') }}"></script>
    
    <!-- FontAwesome Fallback Detection -->
    <script>
        // Check if FontAwesome is loaded properly
        document.addEventListener('DOMContentLoaded', function() {
            // Test if FontAwesome is working
            const testIcon = document.createElement('i');
            testIcon.className = 'fas fa-check';
            testIcon.style.visibility = 'hidden';
            testIcon.style.position = 'absolute';
            document.body.appendChild(testIcon);
            
            // Get computed style to check if font is loaded
            const computedStyle = window.getComputedStyle(testIcon, ':before');
            const fontFamily = computedStyle.getPropertyValue('font-family');
            
            // If FontAwesome is not loaded, try alternative CDN
            if (!fontFamily.includes('Font Awesome') && !fontFamily.includes('FontAwesome')) {
                console.warn('FontAwesome not loaded, trying fallback...');
                
                // Remove existing FontAwesome links
                const existingLinks = document.querySelectorAll('link[href*="font-awesome"], link[href*="fontawesome"]');
                existingLinks.forEach(link => link.remove());
                
                // Add fallback FontAwesome from different CDN
                const fallbackLink = document.createElement('link');
                fallbackLink.rel = 'stylesheet';
                fallbackLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css';
                fallbackLink.integrity = 'sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==';
                fallbackLink.crossOrigin = 'anonymous';
                document.head.appendChild(fallbackLink);
                
                // If still not working, try another fallback
                setTimeout(() => {
                    const testIcon2 = document.createElement('i');
                    testIcon2.className = 'fas fa-check';
                    testIcon2.style.visibility = 'hidden';
                    testIcon2.style.position = 'absolute';
                    document.body.appendChild(testIcon2);
                    
                    const computedStyle2 = window.getComputedStyle(testIcon2, ':before');
                    const fontFamily2 = computedStyle2.getPropertyValue('font-family');
                    
                    if (!fontFamily2.includes('Font Awesome') && !fontFamily2.includes('FontAwesome')) {
                        console.warn('FontAwesome still not working, using local fallback...');
                        
                        // Add local fallback styles
                        const fallbackStyle = document.createElement('style');
                        fallbackStyle.textContent = `
                            .fas, .far, .fab, .fal, .fad {
                                font-family: "Font Awesome 5 Free", "Font Awesome 5 Brands", "Font Awesome 5 Pro" !important;
                                font-weight: 900 !important;
                                font-style: normal !important;
                                font-variant: normal !important;
                                text-rendering: auto !important;
                                line-height: 1 !important;
                                -webkit-font-smoothing: antialiased !important;
                                -moz-osx-font-smoothing: grayscale !important;
                            }
                            
                            /* Fallback icons using Unicode */
                            .fa-plus:before { content: "\\f067"; }
                            .fa-tag:before { content: "\\f02b"; }
                            .fa-folder:before { content: "\\f07b"; }
                            .fa-align-left:before { content: "\\f036"; }
                            .fa-image:before { content: "\\f03e"; }
                            .fa-images:before { content: "\\f302"; }
                            .fa-cloud-upload-alt:before { content: "\\f382"; }
                            .fa-arrow-left:before { content: "\\f060"; }
                            .fa-save:before { content: "\\f0c7"; }
                            .fa-bars:before { content: "\\f0c9"; }
                            .fa-user:before { content: "\\f007"; }
                            .fa-tachometer-alt:before { content: "\\f3fd"; }
                            .fa-eye:before { content: "\\f06e"; }
                            .fa-layer-group:before { content: "\\f5fd"; }
                            .fa-chevron-down:before { content: "\\f078"; }
                            .fa-tags:before { content: "\\f02c"; }
                            .fa-users:before { content: "\\f0c0"; }
                            .fa-paper-plane:before { content: "\\f1d8"; }
                            .fa-comments:before { content: "\\f086"; }
                            .fa-flag:before { content: "\\f71e"; }
                            .fa-sign-out-alt:before { content: "\\f2f5"; }
                            .fa-clock:before { content: "\\f017"; }
                            .fa-check-circle:before { content: "\\f058"; }
                            .fa-exclamation-triangle:before { content: "\\f071"; }
                            .fa-times:before { content: "\\f00d"; }
                        `;
                        document.head.appendChild(fallbackStyle);
                    }
                    
                    document.body.removeChild(testIcon2);
                }, 1000);
            }
            
            document.body.removeChild(testIcon);
        });
    </script>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const isOpen = sidebar.classList.toggle('show');
            const isDesktop = window.matchMedia('(min-width: 993px)').matches;
            if (isDesktop) {
                sidebar.classList.toggle('collapsed', !isOpen);
                localStorage.setItem('sb_collapsed', isOpen ? '0' : '1');
                document.documentElement.classList.toggle('sb-open', isOpen);
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Collapsible sidebar controller (persistent, tooltips, responsive)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const fab = document.getElementById('sidebarFab');
            const mqMobile = window.matchMedia('(max-width: 992px)');

            // Restore collapsed state on desktop
            const saved = localStorage.getItem('sb_collapsed');
            if (!mqMobile.matches) {
                const shouldCollapse = saved === null ? true : saved === '1';
                sidebar.classList.toggle('collapsed', shouldCollapse);
                document.documentElement.classList.toggle('sb-open', !shouldCollapse);
            } else {
                sidebar.classList.remove('collapsed');
            }

            function toggleCollapsedDesktop() {
                const collapsed = sidebar.classList.toggle('collapsed');
                localStorage.setItem('sb_collapsed', collapsed ? '1' : '0');
                document.documentElement.classList.toggle('sb-open', !collapsed);
            }

            function toggleMobileOffcanvas() {
                sidebar.classList.toggle('show');
            }

            function handleFabClick() {
                if (mqMobile.matches) {
                    toggleMobileOffcanvas();
                } else {
                    toggleCollapsedDesktop();
                }
            }

            if (fab) fab.addEventListener('click', handleFabClick);

            // Tooltips for collapsed state
            document.querySelectorAll('#sidebar .nav-link').forEach(link => {
                const text = link.textContent.trim();
                if (!link.title) link.title = text;
                new bootstrap.Tooltip(link, { placement: 'right' });
            });

            // Update on viewport change
            mqMobile.addEventListener('change', (e) => {
                if (e.matches) {
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.remove('show');
                    document.documentElement.classList.remove('sb-open');
                } else {
                    const saved = localStorage.getItem('sb_collapsed');
                    const shouldCollapse = saved === null ? true : saved === '1';
                    sidebar.classList.toggle('collapsed', shouldCollapse);
                    document.documentElement.classList.toggle('sb-open', !shouldCollapse);
                }
            });
        });
    </script>

    <script>
        // CSRF Token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script>
        // Interaction functions
        function toggleLike(type, id, button) {
            @if(!(Auth::guard('web')->check() || Auth::guard('petugas')->check()))
                alert('Silakan login terlebih dahulu untuk melakukan interaksi');
                return;
            @endif

            const loading = button.find('.loading');
            const icon = button.find('i:not(.loading)');
            const countSpan = button.find('.count');

            loading.show();
            button.prop('disabled', true);

            $.post('{{ route("api.interaction.like") }}', {
                type: type,
                id: id
            })
            .done(function(response) {
                if (response.liked) {
                    button.addClass('liked');
                    icon.removeClass('far').addClass('fas');
                } else {
                    button.removeClass('liked');
                    icon.removeClass('fas').addClass('far');
                }
                countSpan.text(response.likes_count);
            })
            .fail(function(xhr) {
                if (xhr.status === 401) {
                    alert('Silakan login terlebih dahulu');
                } else {
                    alert('Terjadi kesalahan saat melakukan like');
                }
            })
            .always(function() {
                loading.hide();
                button.prop('disabled', false);
            });
        }

        function toggleBookmark(type, id, button) {
            @if(!(Auth::guard('web')->check() || Auth::guard('petugas')->check()))
                alert('Silakan login terlebih dahulu untuk melakukan interaksi');
                return;
            @endif

            const loading = button.find('.loading');
            const icon = button.find('i:not(.loading)');
            const countSpan = button.find('.count');

            loading.show();
            button.prop('disabled', true);

            $.post('{{ route("api.interaction.bookmark") }}', {
                type: type,
                id: id
            })
            .done(function(response) {
                if (response.bookmarked) {
                    button.addClass('bookmarked');
                    icon.removeClass('far').addClass('fas');
                } else {
                    button.removeClass('bookmarked');
                    icon.removeClass('fas').addClass('far');
                }
                countSpan.text(response.bookmarks_count);
            })
            .fail(function(xhr) {
                if (xhr.status === 401) {
                    alert('Silakan login terlebih dahulu');
                } else {
                    alert('Terjadi kesalahan saat melakukan bookmark');
                }
            })
            .always(function() {
                loading.hide();
                button.prop('disabled', false);
            });
        }

        function addShare(type, id, button, platform = 'general') {
            @if(!(Auth::guard('web')->check() || Auth::guard('petugas')->check()))
                alert('Silakan login terlebih dahulu untuk melakukan interaksi');
                return;
            @endif

            const loading = button.find('.loading');
            const countSpan = button.find('.count');

            loading.show();
            button.prop('disabled', true);

            $.post('{{ route("api.interaction.share") }}', {
                type: type,
                id: id,
                platform: platform
            })
            .done(function(response) {
                button.addClass('shared');
                countSpan.text(response.shares_count);
                alert('Berhasil dibagikan!');
            })
            .fail(function(xhr) {
                if (xhr.status === 401) {
                    alert('Silakan login terlebih dahulu');
                } else {
                    alert('Terjadi kesalahan saat melakukan share');
                }
            })
            .always(function() {
                loading.hide();
                button.prop('disabled', false);
            });
        }

        // Initialize interaction states on page load
        $(document).ready(function() {
            $('.interaction-btn').each(function() {
                const button = $(this);
                const type = button.data('type');
                const id = button.data('id');
                const isLiked = button.data('liked') === 1;
                const isBookmarked = button.data('bookmarked') === 1;

                if (button.hasClass('like-btn')) {
                    if (isLiked) {
                        button.addClass('liked');
                        button.find('i').removeClass('far').addClass('fas');
                    }
                } else if (button.hasClass('bookmark-btn')) {
                    if (isBookmarked) {
                        button.addClass('bookmarked');
                        button.find('i').removeClass('far').addClass('fas');
                    }
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
