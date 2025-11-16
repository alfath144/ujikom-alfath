<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMKN 4 Gallery')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #00bcd4;
            --primary-dark: #0097a7;
            --dark: #000000;
            --light: #ffffff;
        }
        
        /* Premium Navigation with Glassmorphism - Same as Home */
        .navbar {
            padding: 1.5rem 0;
            background: rgba(0, 0, 0, 0.4) !important;
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            position: fixed;
            width: 100%;
            z-index: 9999;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(0, 188, 212, 0.2);
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.1);
        }
        
        /* Animated border gradient - INFINITE ANIMATION */
        .navbar::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                #00bcd4 25%, 
                #9c27b0 50%, 
                #00bcd4 75%, 
                transparent 100%);
            background-size: 200% 100%;
            animation: borderFlow 4s linear infinite;
            opacity: 0;
            transition: opacity 0.6s ease;
        }
        
        @keyframes borderFlow {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .navbar.scrolled {
            padding: 1rem 0;
            background: rgba(0, 0, 0, 0.85) !important;
            backdrop-filter: blur(30px) saturate(200%);
            box-shadow: 0 15px 50px rgba(0, 188, 212, 0.3),
                        0 5px 20px rgba(0, 0, 0, 0.5);
            border-bottom: 1px solid rgba(0, 188, 212, 0.4);
        }
        
        .navbar.scrolled::before {
            opacity: 1;
        }
        
        .navbar-brand {
            font-weight: 900;
            font-size: 1.6rem;
            color: var(--light) !important;
            letter-spacing: 3px;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
            position: relative;
            display: inline-block;
        }
        
        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #00bcd4, #9c27b0);
            transition: width 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .navbar-brand:hover {
            color: #00bcd4 !important;
            text-shadow: 0 0 30px rgba(0, 188, 212, 0.8),
                         0 0 60px rgba(0, 188, 212, 0.4);
            transform: translateY(-2px);
        }
        
        .navbar-brand:hover::after {
            width: 100%;
        }
        
        .navbar-logo {
            height: 40px;
            width: auto;
            transition: all 0.3s ease;
            filter: brightness(1.2);
        }
        
        .navbar-brand:hover .navbar-logo {
            transform: scale(1.1) rotate(2deg);
            filter: brightness(1.4) drop-shadow(0 0 10px rgba(0, 188, 212, 0.5));
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0 1rem;
            position: relative;
            padding: 0.6rem 0 !important;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }
        
        /* Glowing underline effect */
        .nav-link::before {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(90deg, #00bcd4, #9c27b0);
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.8);
            transition: width 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        /* Particle burst effect on hover */
        .nav-link::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.4), transparent);
            transform: translate(-50%, -50%);
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            opacity: 0;
            pointer-events: none;
        }
        
        .nav-link:hover {
            color: #00bcd4 !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            width: 100%;
        }
        
        .nav-link:hover::after {
            width: 120px;
            height: 120px;
            opacity: 0.6;
            animation: particleBurst 0.8s ease-out;
        }
        
        @keyframes particleBurst {
            0% {
                width: 0;
                height: 0;
                opacity: 0.6;
            }
            100% {
                width: 150px;
                height: 150px;
                opacity: 0;
            }
        }
        .hero-section {
            /* background overridden by theme-bw.css */
            color: white;
            padding: 60px 0;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .interaction-btn {
            border: none;
            background: none;
            color: #6c757d;
            transition: all 0.3s;
            padding: 8px 12px;
            border-radius: 20px;
        }
        .interaction-btn:hover {
            background: #f8f9fa;
            color: #495057;
        }
        .interaction-btn.active {
            color: #dc3545;
        }
        .interaction-btn.bookmarked {
            color: #ffc107;
        }
        .share-btn {
            color: #28a745;
        }
        .share-btn:hover {
            color: #1e7e34;
        }
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .photo-card {
            /* colors overridden by theme-bw.css */
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .photo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        .photo-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .photo-card:hover .photo-image {
            transform: scale(1.05);
        }
        .photo-info {
            padding: 20px;
        }
        .photo-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        .photo-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .photo-stats {
            display: flex;
            gap: 15px;
        }
        .stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .interaction-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .footer {
            /* colors overridden by theme-bw.css if needed */
            padding: 40px 0;
            margin-top: 60px;
        }
        }
        .search-box::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .search-box:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            color: white;
            box-shadow: none;
        }
    </style>
    <!-- Global Black & White Theme -->
    <link href="{{ asset('css/theme-bw.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
    <!-- Navigation - Premium with Animations -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="navbar-logo me-2">
                SMKN 4 GALLERY
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}">GALLERY</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('agenda') ? 'active' : '' }}" href="/agenda">AGENDA</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('information.public') ? 'active' : '' }}" href="{{ route('information.public') }}">INFORMATION</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.dashboard') }}">DASHBOARD</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">LOGIN</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-camera me-2"></i>SMKN 4 Gallery</h5>
                    <p class="mb-0">Platform galeri foto untuk SMKN 4. Temukan dan bagikan momen terbaik Anda.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; {{ date('Y') }} SMKN 4 Gallery. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/global-interaction-system.js') }}"></script>
    
    <!-- Navbar Scroll Animation Script -->
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const scrollY = window.scrollY;
            
            if (scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>









