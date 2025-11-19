<!DOCTYPE html>
<html lang="id">
<head>
    <!-- UPDATED: 2025-01-10 09:33 - NAVBAR FIXED -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    @php
        // Authentication and URL redirection logic
        $isAuthenticated = Auth::check();
        $currentUrl = request()->url();
        $currentPath = request()->path();
        
        // Preserve current query string for redirects so filters stay applied
        $queryString = request()->getQueryString();
        $querySuffix = $queryString ? ('?' . $queryString) : '';
        
        // Determine correct URL based on authentication status
        $shouldRedirect = false;
        $redirectUrl = '';
        
        if ($isAuthenticated && $currentPath === 'public/galleries') {
            $shouldRedirect = true;
            $redirectUrl = route('user.galleries') . $querySuffix;
        } elseif (!$isAuthenticated && $currentPath === 'user/galleries') {
            $shouldRedirect = true;
            $redirectUrl = route('public.galleries') . $querySuffix;
        }
        
        $sharedPhoto = null;
        $sharedGallery = null;
        if (request()->has('photo')) {
            // Get photo from gallery's photos
            $photoId = request()->get('photo');
            $sharedPhoto = \App\Models\Foto::with(['user', 'petugas', 'kategori', 'gallery'])->find($photoId);
            if ($sharedPhoto && $sharedPhoto->gallery_id) {
                $sharedGallery = \App\Models\Gallery::with(['fotos'])->find($sharedPhoto->gallery_id);
            }
        }
    @endphp
    
    @if($shouldRedirect)
        <script>
            // Redirect to correct URL based on authentication status
            window.location.replace('{{ $redirectUrl }}');
        </script>
    @endif
    
    @if($sharedPhoto)
        <!-- Open Graph Meta Tags for Social Media Preview -->
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $sharedPhoto->judul }} - NoirVault">
        <meta property="og:description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from NoirVault', 200) }}">
        <meta property="og:image" content="{{ $sharedPhoto->image_url ?? asset('storage/' . $sharedPhoto->foto) }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:url" content="{{ url()->current() }}?photo={{ $sharedPhoto->id }}">
        <meta property="og:site_name" content="NoirVault">
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $sharedPhoto->judul }} - NoirVault">
        <meta name="twitter:description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from NoirVault', 200) }}">
        <meta name="twitter:image" content="{{ $sharedPhoto->image_url ?? asset('storage/' . $sharedPhoto->foto) }}">
        
        <!-- Additional Meta Tags -->
        <meta name="description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from NoirVault', 160) }}">
        <meta name="author" content="{{ $sharedPhoto->uploader_name }}">
        
        <title>{{ $sharedPhoto->judul }} - NoirVault</title>
    @else
        <!-- Default Meta Tags -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="NoirVault - Semua Gallery">
        <meta property="og:description" content="Discover and share precious moments in our digital gallery. Explore amazing photos and galleries from SMKN 4 community.">
        <meta property="og:image" content="{{ asset('images/og-default.jpg') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="NoirVault">
        
        <meta name="description" content="Discover and share precious moments in our digital gallery. Explore amazing photos and galleries from SMKN 4 community.">
        
        <title>NoirVault - Semua Gallery</title>
    @endif
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00bcd4;
            --primary-dark: #0097a7;
            --dark: #000000;
            --light: #ffffff;
            --gray: #666666;
            --bg-light: #f5f5f5;
        }
        
        /* Fix bookmark button alignment */
        [data-action="bookmark"],
        .gallery-bookmark-btn {
            min-width: auto !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            vertical-align: middle !important;
        }
        
        /* Ensure all interaction buttons have same alignment */
        [data-action="like"],
        [data-action="comment"], 
        [data-action="bookmark"],
        .gallery-like-btn,
        .gallery-bookmark-btn {
            display: inline-flex !important;
            align-items: center !important;
            vertical-align: middle !important;
            height: auto !important;
            line-height: 1 !important;
        }
        
        /* Fix interaction button container alignment */
        .gallery-card .d-flex,
        .interaction-buttons,
        .btn-group {
            align-items: center !important;
        }
        
        /* Specific button height normalization */
        .btn-sm {
            min-height: 32px !important;
            display: inline-flex !important;
            align-items: center !important;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            transition: background 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                #000000 0%, 
                #1a1a1a 25%, 
                #2d2d2d 50%, 
                #1a1a1a 75%, 
                #000000 100%);
            background-size: 400% 400%;
            opacity: 0;
            z-index: -1;
            pointer-events: none;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            animation: gradientMove 15s ease infinite;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        /* Page Transition Animation for Hero Section */
        @keyframes pageTransitionSlideUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body.dark-mode::before {
            opacity: 1;
        }

        body.dark-mode {
            color: var(--light);
        }

        /* Premium Navigation with Glassmorphism - Same as Home - v2.0 */
        .navbar {
            padding: 1.5rem 0;
            background: rgba(0, 0, 0, 0.4) !important;
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 10000 !important;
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
                #ffffff 50%, 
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
            background: linear-gradient(90deg, #00bcd4, #ffffff);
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
        
        /* Profile Dropdown Styles - EXACT COPY FROM HOME */
        .profile-dropdown .dropdown-toggle {
            padding: 0.6rem 1.25rem !important;
            border-radius: 50px;
            background: rgba(0, 188, 212, 0.1);
            border: 2px solid rgba(0, 188, 212, 0.3);
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }
        
        .profile-dropdown .dropdown-toggle:hover {
            background: rgba(0, 188, 212, 0.2);
            border-color: #00bcd4;
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.4);
        }
        
        .profile-dropdown .dropdown-toggle::before,
        .profile-dropdown .dropdown-toggle::after {
            display: none;
        }
        
        .profile-name {
            color: #fff !important;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .profile-dropdown-menu {
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 2px solid rgba(0, 188, 212, 0.4);
            border-radius: 15px;
            padding: 0.5rem 0;
            min-width: 270px;
            box-shadow: 0 10px 40px rgba(0, 188, 212, 0.4);
            margin-top: 0.5rem !important;
        }
        
        .dropdown-user-info {
            padding: 0.5rem 1rem;
        }
        
        .dropdown-user-info strong {
            color: #00bcd4;
            font-size: 1rem;
        }
        
        .profile-dropdown-menu .dropdown-item {
            color: #fff;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .profile-dropdown-menu .dropdown-item:hover {
            background: rgba(0, 188, 212, 0.2);
            color: #00bcd4;
            padding-left: 2rem;
        }
        
        .profile-dropdown-menu .dropdown-item.text-danger:hover {
            background: rgba(255, 0, 0, 0.2);
            color: #ff4444;
        }
        
        .profile-dropdown-menu .dropdown-divider {
            border-color: rgba(0, 188, 212, 0.2);
        }
        
        /* Login Button Special Style */
        .btn-login-nav {
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.15), rgba(0, 150, 199, 0.15));
            border: 2px solid rgba(0, 188, 212, 0.4);
            border-radius: 50px;
            padding: 0.5rem 1.5rem !important;
            margin: 0 0.5rem !important;
            color: #fff !important;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .btn-login-nav:hover {
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.3), rgba(0, 150, 199, 0.3));
            border-color: #00bcd4;
            color: #00bcd4 !important;
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
            transform: translateY(-2px);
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
            background: linear-gradient(90deg, #00bcd4, #ffffff);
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
        
        /* Active nav link */
        .nav-link.active {
            color: #00bcd4 !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
        }
        
        .nav-link.active::before {
            width: 100%;
        }
        
        /* Mobile navbar toggler - Cyan color */
        .navbar-toggler {
            border-color: rgba(0, 188, 212, 0.5);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 188, 212, 0.85)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* Login Button Special Style */
        .btn-login-nav {
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.15), rgba(0, 150, 199, 0.15));
            border: 2px solid rgba(0, 188, 212, 0.4);
            border-radius: 50px;
            padding: 0.5rem 1.5rem !important;
            margin: 0 0.5rem !important;
            color: #fff !important;
            transition: all 0.3s ease;
        }
        
        .btn-login-nav:hover {
            background: rgba(0, 188, 212, 0.25);
            border-color: #00bcd4;
            color: #fff !important;
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.5);
            transform: translateY(-2px);
        }
        
        .btn-login-nav i {
            color: #00bcd4;
            transition: all 0.3s ease;
        }
        
        .btn-login-nav:hover i {
            color: #fff;
        }
        
        /* Mobile Navbar - NO CUSTOM STYLES, USE BOOTSTRAP DEFAULT */

        /* Hero Section */
        .hero-section {
            padding: 150px 0 120px;
            margin-bottom: 60px;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(0, 188, 212, 0.8)),
                        url('https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
            background-attachment: fixed;
            background-position: top center;
            color: var(--light);
            text-align: center;
            position: relative;
            z-index: 1;
            overflow: hidden;
            animation: pageTransitionSlideUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0;
            transform: translateY(60px);
            animation: slideUpFadeIn 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0;
            margin-bottom: 2rem;
            transform: translateY(60px);
            animation: slideUpFadeIn 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
        }
        
        /* Smooth Slide Up Animation */
        @keyframes slideUpFadeIn {
            0% {
                opacity: 0;
                transform: translateY(60px);
            }
            100% {
                opacity: 0.9;
                transform: translateY(0);
            }
        }
        
        /* Slide up animation for other elements */
        @keyframes slideUpElement {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Filter Section */
        .filter-section {
            padding: 3rem 0;
            background: var(--bg-light);
            position: relative;
            z-index: 100;
        }

        .filter-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }

        .filter-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
        }

        .filter-form {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards;
        }
        
        /* Search input wrapper takes full row */
        .filter-form > .search-input-wrapper {
            flex: 1 1 100%;
        }

        /* Real-time Search Input Styling - FULL WIDTH, SEPARATE ROW */
        .search-input-wrapper {
            position: relative;
            width: 100%;
            max-width: 100%;
            animation: slideInSearch 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-bottom: 1.5rem;
        }
        
        @keyframes slideInSearch {
            0% {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .search-input {
            width: 100%;
            height: 60px;
            padding: 0 50px 0 50px;
            border: 2px solid rgba(0, 188, 212, 0.4);
            border-radius: 50px;
            background: #001f3f;
            backdrop-filter: blur(10px);
            color: var(--light);
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }
        
        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .search-input:focus {
            border-color: var(--primary);
            background: #002a5c;
            box-shadow: 0 0 30px rgba(0, 188, 212, 0.4),
                        0 10px 40px rgba(0, 188, 212, 0.2);
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.2rem;
            pointer-events: none;
            transition: color 0.3s ease;
            z-index: 1;
        }
        
        .search-input:focus ~ .search-icon {
            color: var(--light);
        }
        
        @keyframes iconPulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.6;
            }
        }
        
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(-50%) scale(0.8);
            }
            100% {
                opacity: 1;
                transform: translateY(-50%) scale(1);
            }
        }
        
        .clear-search {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .clear-search:hover {
            background: rgba(255, 0, 0, 0.3);
            color: #ff4444;
            transform: translateY(-50%) scale(1.15) rotate(90deg);
        }
        
        .btn-search {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 50px;
            color: var(--light);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 20px;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
            min-width: 120px;
        }

        .btn-search::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-search:hover {
            transform: translateY(-5px) scale(1.15) rotate(360deg);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.6), 
                        0 0 30px rgba(0, 188, 212, 0.4),
                        inset 0 0 20px rgba(255, 255, 255, 0.2);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            animation: pulse 1s infinite;
        }

        .btn-search:hover::before {
            width: 100%;
            height: 100%;
        }

        .btn-search:hover i {
            animation: searchBounce 0.6s ease infinite;
        }

        .btn-search:active {
            animation: explode 0.5s ease;
        }

        .btn-search.searching {
            animation: searching 1s ease;
            pointer-events: none;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 15px 40px rgba(0, 188, 212, 0.6), 
                            0 0 30px rgba(0, 188, 212, 0.4),
                            inset 0 0 20px rgba(255, 255, 255, 0.2);
            }
            50% {
                box-shadow: 0 15px 40px rgba(0, 188, 212, 0.8), 
                            0 0 50px rgba(0, 188, 212, 0.6),
                            inset 0 0 30px rgba(255, 255, 255, 0.3);
            }
        }

        @keyframes searchBounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.3);
            }
        }

        @keyframes explode {
            0% {
                transform: scale(1) rotate(0deg);
            }
            25% {
                transform: scale(1.3) rotate(90deg);
            }
            50% {
                transform: scale(0.8) rotate(180deg);
            }
            75% {
                transform: scale(1.2) rotate(270deg);
            }
            100% {
                transform: scale(1) rotate(360deg);
            }
        }

        @keyframes searching {
            0% {
                transform: scale(1) rotate(0deg);
                box-shadow: 0 5px 20px rgba(0, 188, 212, 0.3);
            }
            20% {
                transform: scale(1.5) rotate(180deg);
                box-shadow: 0 20px 60px rgba(0, 188, 212, 0.8);
            }
            40% {
                transform: scale(0.5) rotate(360deg);
                box-shadow: 0 10px 40px rgba(0, 188, 212, 0.6);
            }
            60% {
                transform: scale(1.3) rotate(540deg);
                box-shadow: 0 25px 70px rgba(0, 188, 212, 0.9);
            }
            80% {
                transform: scale(0.7) rotate(720deg);
                box-shadow: 0 15px 50px rgba(0, 188, 212, 0.7);
            }
            100% {
                transform: scale(1) rotate(1080deg);
                box-shadow: 0 5px 20px rgba(0, 188, 212, 0.3);
            }
        }

        /* Search Animation Overlay */
        .search-animation-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 99999;
            display: none;
        }

        .search-animation-overlay.active {
            display: block;
        }

        .search-animation-icon {
            position: absolute;
            color: rgba(0, 151, 167, 0.15);
            font-size: 60px;
            opacity: 0;
            will-change: transform, opacity;
        }

        .search-animation-icon.animate {
            animation: searchIconExpand 1.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes searchIconExpand {
            0% {
                transform: translate(-50%, -50%) scale(0) rotate(0deg);
                opacity: 0;
            }
            5% {
                opacity: 1;
            }
            15% {
                transform: translate(-50%, -50%) scale(1.5) rotate(180deg);
                opacity: 0.9;
            }
            30% {
                transform: translate(-50%, -50%) scale(3) rotate(360deg);
                opacity: 0.8;
            }
            45% {
                transform: translate(-50%, -50%) scale(8) rotate(540deg);
                opacity: 0.6;
            }
            60% {
                transform: translate(-50%, -50%) scale(20) rotate(720deg);
                opacity: 0.4;
            }
            75% {
                transform: translate(-50%, -50%) scale(40) rotate(900deg);
                opacity: 0.2;
            }
            85% {
                transform: translate(-50%, -50%) scale(60) rotate(1080deg);
                opacity: 0.1;
            }
            95% {
                transform: translate(-50%, -50%) scale(80) rotate(1260deg);
                opacity: 0.05;
            }
            100% {
                transform: translate(-50%, -50%) scale(100) rotate(1440deg);
                opacity: 0;
            }
        }

        /* Performance optimization */
        .search-animation-icon {
            backface-visibility: hidden;
            perspective: 1000px;
            transform-style: preserve-3d;
        }

        .dropdown-filter {
            position: relative;
            min-width: 300px;
            z-index: 1000;
        }

        .dropdown-toggle {
            width: 100%;
            padding: 1rem 1.5rem;
            background: var(--light);
            border: 2px solid #ddd;
            border-radius: 12px;
            color: var(--dark);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .dropdown-toggle::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.15), transparent);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .dropdown-toggle:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.3),
                        0 0 20px rgba(0, 188, 212, 0.1);
            transform: translateY(-2px);
            background: linear-gradient(135deg, #ffffff 0%, rgba(0, 188, 212, 0.05) 100%);
        }

        .dropdown-toggle:hover::before {
            width: 300%;
            height: 300%;
        }

        .dropdown-toggle:active {
            transform: scale(0.98);
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.2);
        }

        .dropdown-toggle i.fa-chevron-down {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .dropdown-toggle:hover i.fa-chevron-down {
            color: var(--primary);
            transform: scale(1.2);
        }

        .dropdown-toggle.active {
            border-color: var(--primary);
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.4),
                        inset 0 2px 4px rgba(0, 188, 212, 0.1);
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.05) 0%, #ffffff 100%);
        }

        .dropdown-toggle.active i.fa-chevron-down {
            transform: rotate(180deg) scale(1.1);
            color: var(--primary);
        }

        /* Icon filter animation */
        .dropdown-toggle i.fa-filter,
        .dropdown-toggle i.fa-sort,
        .dropdown-toggle i.fa-user-shield {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .dropdown-toggle:hover i.fa-filter,
        .dropdown-toggle:hover i.fa-sort,
        .dropdown-toggle:hover i.fa-user-shield {
            transform: scale(1.15) rotate(5deg);
            color: var(--primary);
            filter: drop-shadow(0 2px 4px rgba(0, 188, 212, 0.3));
        }

        .dropdown-toggle.active i.fa-filter,
        .dropdown-toggle.active i.fa-sort,
        .dropdown-toggle.active i.fa-user-shield {
            animation: filterPulse 1s ease infinite;
        }

        @keyframes filterPulse {
            0%, 100% {
                transform: scale(1) rotate(0deg);
            }
            50% {
                transform: scale(1.15) rotate(5deg);
            }
        }

        .dropdown-menu:not(.profile-dropdown-menu) {
            position: absolute;
            top: calc(100% + 0.5rem);
            left: 0;
            width: 100%;
            background: var(--light);
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            max-height: 400px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-30px) scale(0.9) rotateX(-15deg);
            transform-origin: top center;
            transition: none;
            border: 2px solid rgba(0, 188, 212, 0.1);
            pointer-events: none;
        }

        .dropdown-menu:not(.profile-dropdown-menu).show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            animation: menuSlideDown 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .dropdown-menu:not(.profile-dropdown-menu).closing {
            animation: menuSlideUp 0.4s cubic-bezier(0.4, 0, 1, 0.5) forwards;
        }

        @keyframes menuSlideDown {
            0% {
                opacity: 0;
                transform: translateY(-30px) scale(0.85) rotateX(-15deg);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }
            60% {
                transform: translateY(8px) scale(1.03) rotateX(2deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            }
        }

        @keyframes menuSlideUp {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            }
            100% {
                opacity: 0;
                transform: translateY(-30px) scale(0.85) rotateX(-15deg);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                visibility: hidden;
            }
        }

        .dropdown-menu.show .dropdown-item {
            animation: itemFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) backwards;
        }

        .dropdown-menu.show .dropdown-item:nth-child(1) { animation-delay: 0.05s; }
        .dropdown-menu.show .dropdown-item:nth-child(2) { animation-delay: 0.1s; }
        .dropdown-menu.show .dropdown-item:nth-child(3) { animation-delay: 0.15s; }
        .dropdown-menu.show .dropdown-item:nth-child(4) { animation-delay: 0.2s; }
        .dropdown-menu.show .dropdown-item:nth-child(5) { animation-delay: 0.25s; }
        .dropdown-menu.show .dropdown-item:nth-child(6) { animation-delay: 0.3s; }
        .dropdown-menu.show .dropdown-item:nth-child(7) { animation-delay: 0.35s; }
        .dropdown-menu.show .dropdown-item:nth-child(8) { animation-delay: 0.4s; }

        @keyframes itemFadeIn {
            0% {
                opacity: 0;
                transform: translateX(-20px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid #f0f0f0;
            position: relative;
            overflow: hidden;
        }

        .dropdown-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(0, 188, 212, 0.08) 0%, transparent 100%);
            padding-left: 2rem;
            transform: translateX(5px);
        }

        .dropdown-item:hover::before {
            transform: scaleY(1);
        }

        .dropdown-item:hover i {
            transform: scale(1.2) rotate(10deg);
            color: var(--primary);
        }

        .dropdown-item:hover .badge {
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(0, 188, 212, 0.3);
        }

        .dropdown-item:active {
            transform: translateX(3px) scale(0.98);
        }

        .dropdown-item.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--light);
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.4);
            animation: activeItemPulse 2s ease infinite;
        }

        .dropdown-item.active::before {
            transform: scaleY(1);
            background: var(--light);
            width: 6px;
        }

        .dropdown-item.active i {
            color: var(--light);
            animation: activeIconSpin 3s linear infinite;
        }

        .dropdown-item i {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes activeItemPulse {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(0, 188, 212, 0.4);
            }
            50% {
                box-shadow: 0 4px 20px rgba(0, 188, 212, 0.6);
            }
        }

        @keyframes activeIconSpin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .dropdown-item span:first-of-type {
            flex: 1;
            margin-left: 0.5rem;
        }

        .dropdown-item .badge {
            background: rgba(0, 188, 212, 0.1);
            color: var(--primary);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dropdown-item .badge::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .dropdown-item:hover .badge::before {
            width: 150%;
            height: 150%;
        }

        .dropdown-item.active .badge {
            background: rgba(255, 255, 255, 0.2);
            color: var(--light);
            animation: badgeBounce 1s ease infinite;
        }

        @keyframes badgeBounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.15);
            }
        }

        /* Scrollbar for dropdown */
        .dropdown-menu::-webkit-scrollbar {
            width: 6px;
        }

        .dropdown-menu::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .dropdown-menu::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        .dropdown-menu::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Gallery Grid */
        .gallery-section {
            padding: 3rem 0 5rem;
        }

        .gallery-grid {
            display: flex;
            gap: 1rem;
            width: 100%;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 1rem;
        }

        @media (max-width: 1200px) {
            .gallery-grid {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 768px) {
            .gallery-grid {
                flex-direction: column;
            }
        }

        .gallery-card {
            background: var(--light);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease forwards;
            flex: 1;
            min-width: 0;
            height: 520px;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 769px) {
            .gallery-grid:hover .gallery-card {
                flex: 0.25;
                filter: brightness(0.7) saturate(0.5);
                transform: scale(0.95);
            }

            .gallery-grid:hover .gallery-card:hover {
                flex: 1.3;
                filter: brightness(1) saturate(1);
                transform: scale(1);
                z-index: 100;
            }
        }

        @media (max-width: 768px) {
            .gallery-card {
                height: 480px;
                flex: none;
                width: 100%;
            }
        }

        .gallery-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, 
                #008b9a, 
                #00a8b8, 
                #006b77, 
                #007b87);
            background-size: 400% 400%;
            border-radius: 14px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.5s ease;
            animation: gradientShift 3s ease infinite;
        }

        .gallery-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), 
                rgba(0, 188, 212, 0.35) 0%, 
                rgba(0, 188, 212, 0.15) 25%,
                transparent 45%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            filter: blur(30px);
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gallery-card:nth-child(1) { animation-delay: 0.1s; }
        .gallery-card:nth-child(2) { animation-delay: 0.2s; }
        .gallery-card:nth-child(3) { animation-delay: 0.3s; }
        .gallery-card:nth-child(4) { animation-delay: 0.4s; }
        .gallery-card:nth-child(5) { animation-delay: 0.5s; }
        .gallery-card:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (min-width: 769px) {
            .gallery-card:hover {
                box-shadow: 0 30px 60px rgba(0, 123, 135, 0.25),
                            0 0 40px rgba(0, 107, 119, 0.15),
                            inset 0 0 30px rgba(0, 139, 154, 0.05);
            }

            .gallery-card:hover::before {
                opacity: 1;
            }

            .gallery-card:hover::after {
                opacity: 0.35;
            }
        }

        @media (max-width: 768px) {
            .gallery-card:hover {
                transform: translateY(-10px) scale(1.02);
                box-shadow: 0 20px 40px rgba(0, 123, 135, 0.25);
            }
        }

        .gallery-card:active {
            transform: scale(0.98);
            transition: all 0.1s ease;
        }

        .gallery-image-wrapper {
            position: relative;
            flex: 1;
            overflow: hidden;
            min-height: 200px;
            background: var(--primary);
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            filter: brightness(1) saturate(1);
        }

        /* Photo slideshow animation on hover */
        .gallery-image.photo-transitioning {
            animation: photoFadeSlide 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes photoFadeSlide {
            0% {
                opacity: 0;
                transform: scale(1.1) translateY(20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @media (min-width: 769px) {
            .gallery-grid:hover .gallery-card:hover .gallery-image-wrapper {
                background: transparent;
            }

            .gallery-grid:hover .gallery-card:hover .gallery-image {
                object-fit: cover;
                transform: scale(1.1);
                filter: brightness(1.1) saturate(1.2);
            }
        }

        @media (max-width: 768px) {
            .gallery-card:hover .gallery-image {
                transform: scale(1.1);
                filter: brightness(1.1) saturate(1.2);
            }
        }

        .gallery-card:active .gallery-image {
            transform: scale(0.98);
            filter: brightness(0.95);
        }

        .gallery-category-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(0, 0, 0, 0.85);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            z-index: 10;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-card:hover .gallery-category-badge {
            transform: translateY(-5px) scale(1.1);
            background: #000000;
            color: #00e5ff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            font-weight: 800;
        }

        .gallery-card:active .gallery-category-badge {
            transform: translateY(-3px) scale(1.05);
        }

        .gallery-role-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            padding: 0.6rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 10;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-card:hover .gallery-role-badge {
            transform: translateY(-5px) scale(1.1);
            background: #000000 !important;
            color: #00e5ff !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        }

        .gallery-card:hover .gallery-role-badge i {
            color: #00e5ff !important;
        }

        .gallery-card:active .gallery-role-badge {
            transform: translateY(-3px) scale(1.05);
        }

        .role-user {
            background: rgba(255, 255, 255, 0.95);
            color: #000000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .gallery-card:hover .role-user {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .role-admin {
            background: rgba(255, 255, 255, 0.95);
            color: #000000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .gallery-card:hover .role-admin {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .role-super-admin {
            background: rgba(255, 255, 255, 0.95);
            color: #000000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .gallery-card:hover .role-super-admin {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .gallery-role-badge i {
            font-size: 0.85rem;
            transition: transform 0.3s ease;
        }

        .role-user i,
        .role-admin i,
        .role-super-admin i {
            color: #000000;
        }

        .gallery-card:hover .gallery-role-badge i {
            transform: rotate(360deg);
        }

        /* Bottom Info Container - Uploader and Photos */
        .gallery-bottom-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            padding: 0;
            margin-top: 1rem;
        }

        /* Uploader Badge at Bottom of Gallery Highlights Card */
        .gallery-uploader-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.05), rgba(0, 0, 0, 0.08));
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #000000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            flex: 1;
        }

        .gallery-uploader-badge i {
            font-size: 0.95rem;
            color: #000000;
            transition: transform 0.3s ease;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.08);
            border-radius: 50%;
            padding: 4px;
        }

        .gallery-card:hover .gallery-uploader-badge {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.08), rgba(0, 0, 0, 0.12));
            border-color: rgba(0, 0, 0, 0.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .gallery-card:hover .gallery-uploader-badge i {
            transform: rotate(360deg);
            background: rgba(0, 0, 0, 0.15);
        }

        /* Photos Count Badge */
        .gallery-photos-count {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            background: rgba(0, 0, 0, 0.05);
            border: 2px solid rgba(0, 0, 0, 0.15);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #000000;
            transition: all 0.3s ease;
        }

        .gallery-photos-count i {
            font-size: 0.9rem;
            color: #000000;
        }

        .gallery-card:hover .gallery-photos-count {
            background: rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 0, 0, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Gallery Slider Dots - Dynamic Navigation */
        .gallery-slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            display: flex;
            gap: 12px;
            z-index: 10;
            padding: 12px 20px;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .gallery-card:hover .gallery-slider-dots {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
            pointer-events: all;
        }

        .gallery-slider-dots .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            border: 2px solid transparent;
        }

        .gallery-slider-dots .dot:hover {
            background: rgba(255, 255, 255, 0.7);
            transform: scale(1.3);
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.6);
        }

        .gallery-slider-dots .dot.active {
            width: 40px;
            border-radius: 8px;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.8), 
                        0 0 40px rgba(0, 188, 212, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .gallery-slider-dots .dot.active::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            border-radius: inherit;
            background: inherit;
            opacity: 0.3;
            animation: dotPulse 2s ease-in-out infinite;
        }

        @keyframes dotPulse {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.3;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.4);
                opacity: 0;
            }
        }

        .gallery-content {
            padding: 1rem 1.25rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            flex-shrink: 0;
            position: relative;
            min-height: 240px;
        }

        .gallery-content-default {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-content-interactions {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            opacity: 0;
            visibility: hidden;
            transform: scale(0.8);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .interaction-stats-wrapper {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            width: 100%;
        }

        .interaction-login-notice {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            padding: 0.6rem 1.2rem;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.15), rgba(0, 151, 167, 0.15));
            border-radius: 50px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .interaction-login-notice i {
            color: #8b0000;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .interaction-login-notice .login-link {
            color: #0f3460;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }

        .interaction-login-notice .login-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        @media (min-width: 769px) {
            .gallery-grid:hover .gallery-card .gallery-content {
                opacity: 0.5;
                transform: scale(0.95);
            }

            .gallery-grid:hover .gallery-card:hover .gallery-content {
                opacity: 1;
                transform: scale(1);
            }

            .gallery-grid:hover .gallery-card:hover .gallery-content-default {
                opacity: 0;
                visibility: hidden;
                transform: translateY(-20px) scale(0.9);
            }

            .gallery-grid:hover .gallery-card:hover .gallery-content-interactions {
                opacity: 1;
                visibility: visible;
                transform: scale(1);
            }

            .gallery-grid:hover .gallery-card:hover .interaction-login-notice {
                opacity: 1;
                transform: translateY(0);
                transition-delay: 0.2s;
            }

            .gallery-grid:hover .gallery-card:hover .interaction-login-notice:hover {
                background: linear-gradient(135deg, #000000, #0a0a0a, #000000);
                transform: translateY(-2px) scale(1.05);
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.9),
                            0 0 0 1px rgba(0, 0, 0, 0.8),
                            inset 0 1px 0 rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(0, 0, 0, 0.95);
            }

            .gallery-grid:hover .gallery-card:hover .interaction-login-notice:hover i {
                transform: rotate(360deg) scale(1.2);
                color: #ffffff;
                filter: drop-shadow(0 0 2px rgba(255, 255, 255, 0.3));
            }

            .gallery-grid:hover .gallery-card:hover .interaction-login-notice:hover .login-link {
                color: #ffffff;
                text-shadow: 0 0 3px rgba(255, 255, 255, 0.4);
                font-weight: 700;
            }
        }

        .gallery-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            transition: color 0.3s ease;
        }

        .gallery-description {
            color: var(--gray);
            font-size: 0.85rem;
            line-height: 1.5;
            margin-bottom: 0.8rem;
            transition: color 0.3s ease;
        }

        /* Hover state: All text becomes pitch black */
        @media (min-width: 769px) {
            .highlight-grid:hover .gallery-card:hover .gallery-title {
                color: #000000;
                font-weight: 800;
            }

            .highlight-grid:hover .gallery-card:hover .gallery-description {
                color: #1a1a1a;
                font-weight: 600;
            }
        }

        .gallery-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
            padding-top: 0.75rem;
            border-top: 1px solid #eee;
        }

        /* Interaction Stats Styling */
        .interaction-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0.5rem;
            border-radius: 12px;
            user-select: none;
        }

        /* Make interaction buttons clickable - only active when card is hovered */
        .interaction-item.gallery-like-btn,
        .interaction-item.gallery-share-btn,
        .interaction-item.gallery-bookmark-btn,
        .interaction-item.gallery-comment-btn {
            pointer-events: none;
        }

        .gallery-card:hover .interaction-item.gallery-like-btn,
        .gallery-card:hover .interaction-item.gallery-share-btn,
        .gallery-card:hover .interaction-item.gallery-bookmark-btn,
        .gallery-card:hover .interaction-item.gallery-comment-btn {
            pointer-events: auto;
        }

        .interaction-item:hover {
            background: rgba(0, 188, 212, 0.1);
            transform: translateY(-5px);
        }

        .interaction-item:active {
            transform: translateY(0);
        }

        /* Liked/Bookmarked State for interaction items - Solid Black */
        .interaction-item.liked .fa-heart,
        .interaction-item.bookmarked .fa-star,
        .interaction-item.gallery-bookmark-btn.bookmarked .fa-star {
            color: #000000 !important;
            animation: iconPop 0.2s ease;
        }
        
        /* Share/Comment State - Cyan */
        .interaction-item.shared .fa-share-alt,
        .interaction-item.commented .fa-comment {
            color: #00bcd4;
            animation: iconPop 0.2s ease;
        }

        .interaction-item i {
            font-size: 2.5rem;
            transition: all 0.3s ease;
            color: #000000;
        }
        
        /* Force solid icons to be visible */
        .interaction-item i.fas {
            font-weight: 900;
        }

        .interaction-count {
            font-size: 2rem;
            font-weight: 800;
            color: #0f3460;
            line-height: 1;
        }

        .interaction-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a1a2e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (min-width: 769px) {
            .gallery-grid:hover .gallery-card:hover .interaction-item i {
                transform: scale(1.15);
            }
        }

        .gallery-meta-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            color: var(--gray);
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 0.5rem 0.4rem;
            border-radius: 8px;
            user-select: none;
        }
        
        .gallery-meta-item span {
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Make interaction buttons clickable - only active when card is hovered */
        .gallery-meta-item.gallery-like-btn,
        .gallery-meta-item.gallery-share-btn,
        .gallery-meta-item.gallery-bookmark-btn,
        .gallery-meta-item.gallery-comment-btn {
            pointer-events: none;
            position: relative;
        }

        .gallery-card:hover .gallery-meta-item.gallery-like-btn,
        .gallery-card:hover .gallery-meta-item.gallery-share-btn,
        .gallery-card:hover .gallery-meta-item.gallery-bookmark-btn,
        .gallery-card:hover .gallery-meta-item.gallery-comment-btn {
            pointer-events: auto;
        }

        .gallery-meta-item.gallery-like-btn:hover,
        .gallery-meta-item.gallery-share-btn:hover,
        .gallery-meta-item.gallery-bookmark-btn:hover,
        .gallery-meta-item.gallery-comment-btn:hover {
            transform: translateY(-3px);
            font-weight: 800;
        }

        .gallery-meta-item.gallery-like-btn:active,
        .gallery-meta-item.gallery-share-btn:active,
        .gallery-meta-item.gallery-bookmark-btn:active,
        .gallery-meta-item.gallery-comment-btn:active {
            transform: translateY(0);
        }

        /* Liked/Bookmarked State - Solid Black */
        .gallery-meta-item.liked .fa-heart,
        .gallery-meta-item.bookmarked .fa-star,
        .gallery-meta-item.gallery-bookmark-btn.bookmarked .fa-star {
            color: #000000 !important;
            animation: iconPop 0.2s ease;
        }
        
        /* Share/Comment State - Cyan */
        .gallery-meta-item.shared .fa-share-alt,
        .gallery-meta-item.commented .fa-comment {
            color: #00bcd4;
            animation: iconPop 0.2s ease;
        }

        /* Simple pop animation */
        @keyframes iconPop {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1.1); }
        }
        
        /* Heart pulse animation for like */
        @keyframes heartPulse {
            0% { transform: scale(1.1); }
            25% { transform: scale(1.15); }
            50% { transform: scale(1.1); }
            75% { transform: scale(1.15); }
            100% { transform: scale(1.1); }
        }
        
        /* Enhanced animations for authenticated users */
        .gallery-like-btn.liked i.fa-heart,
        .gallery-bookmark-btn.bookmarked i.fa-star {
            transition: all 0.3s ease;
        }
        
        /* Ensure animations work in all gallery sections */
        .highlight-grid .gallery-like-btn.liked i.fa-heart,
        .standard-grid .gallery-like-btn.liked i.fa-heart,
        .highlight-grid .gallery-bookmark-btn.bookmarked i.fa-star,
        .standard-grid .gallery-bookmark-btn.bookmarked i.fa-star {
            color: #000000 !important;
            transform: scale(1.1);
        }

        @media (min-width: 769px) {
            .highlight-grid:hover .gallery-card:hover .gallery-meta-item {
                transform: translateY(-2px);
                color: #000000;
                font-weight: 700;
            }
        }

        .gallery-meta-item i {
            font-size: 1.2rem;
            transition: all 0.3s ease;
            color: #000000;
        }
        
        /* Force solid icons to be visible */
        .gallery-meta-item i.fas {
            font-weight: 900;
        }

        @media (min-width: 769px) {
            .highlight-grid:hover .gallery-card:hover .gallery-meta-item i {
                transform: scale(1.15);
            }
        }

        /* Pagination wrapper: summary on first line, links on second line */
        .pagination-box {
            margin-top: 2.25rem;
            text-align: center;
        }
        .pagination-summary {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        /* Pagination - compact & modern */
        .pagination {
            margin-top: 0.25rem;
            display: flex;
            justify-content: center;
            gap: 0.3rem;
        }

        .pagination .page-link {
            background: var(--light);
            border: 1px solid #ddd;
            color: var(--dark);
            padding: 0.36rem 0.85rem;
            border-radius: 999px;
            font-weight: 500;
            font-size: 0.85rem;
            line-height: 1.2;
            min-width: 2.35rem;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.25s ease;
        }

        /* Previous / Next arrows: slightly narrower */
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding-inline: 0.6rem;
            font-size: 0; /* hide text label */
            position: relative;
        }

        .pagination .page-item:first-child .page-link::before,
        .pagination .page-item:last-child .page-link::before {
            display: inline-block;
            font-size: 0.82rem;
            line-height: 1;
        }

        .pagination .page-item:first-child .page-link::before {
            content: '‹';
        }

        .pagination .page-item:last-child .page-link::before {
            content: '›';
        }

        .pagination .page-link:hover,
        .pagination .page-item.active .page-link {
            background: var(--primary);
            color: var(--light);
            border-color: var(--primary);
            box-shadow: 0 6px 14px rgba(0, 188, 212, 0.25);
        }

        .pagination .page-item.disabled .page-link {
            opacity: 0.6;
            box-shadow: none;
        }

        /* Extra compact on small screens */
        @media (max-width: 576px) {
            .pagination {
                gap: 0.25rem;
            }
            .pagination .page-link {
                padding: 0.3rem 0.7rem;
                font-size: 0.82rem;
                min-width: 2.1rem;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-state i {
            font-size: 5rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .category-filters {
                justify-content: flex-start;
            }

            .gallery-content {
                min-height: 180px;
            }

            .interaction-stats-wrapper {
                flex-direction: column;
                gap: 0.8rem;
            }

            .interaction-item {
                width: 100%;
                padding: 0.5rem 0;
            }
            
            /* Responsive Search Input */
            .search-input-wrapper {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .search-input {
                font-size: 0.9rem;
                height: 55px;
            }
            
            .btn-search {
                width: 100%;
                min-width: 100%;
                border-radius: 50px;
            }
            
            .filter-form {
                flex-direction: column;
            }
            
            .dropdown-filter {
                width: 100%;
            }
            
            .dropdown-toggle {
                width: 100%;
            }
            
            /* Responsive Gallery Slider Dots */
            .gallery-slider-dots {
                bottom: 15px;
                gap: 10px;
                padding: 10px 16px;
            }
            
            .gallery-slider-dots .dot {
                width: 10px;
                height: 10px;
            }
            
            .gallery-slider-dots .dot.active {
                width: 30px;
            }

            .interaction-login-notice {
                margin-top: 0.8rem;
                padding: 0.7rem 1rem;
                font-size: 0.8rem;
            }

            .interaction-login-notice .login-link {
                font-size: 0.8rem;
            }

            .gallery-content-interactions {
                padding: 1.5rem 1rem;
                gap: 1rem;
            }

            .gallery-card:hover .interaction-login-notice:hover {
                background: linear-gradient(135deg, #000000, #0a0a0a, #000000);
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.9),
                            0 0 0 1px rgba(0, 0, 0, 0.8),
                            inset 0 1px 0 rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(0, 0, 0, 0.95);
                transform: translateY(-2px) scale(1.05);
            }

            .gallery-card:hover .interaction-login-notice:hover i {
                color: #ffffff;
                filter: drop-shadow(0 0 2px rgba(255, 255, 255, 0.3));
            }

            .gallery-card:hover .interaction-login-notice:hover .login-link {
                color: #ffffff;
                text-shadow: 0 0 3px rgba(255, 255, 255, 0.4);
                font-weight: 700;
            }
        }

        /* ========================================
           OPTIMIZED TWO-SECTION LAYOUT
           ======================================== */
        
        /* Section Titles */
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
        }
        
        .section-title i {
            color: var(--primary);
            font-size: 1.8rem;
            filter: drop-shadow(0 0 10px rgba(0, 188, 212, 0.6));
        }

        /* Highlight Section - Interactive Animation */
        .highlight-section {
            margin-bottom: 4rem;
        }

        .highlight-grid {
            display: flex;
            gap: 1rem;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .highlight-grid .gallery-card {
            will-change: flex, filter, transform;
        }

        /* Desktop: Expand/Shrink Animation */
        @media (min-width: 769px) {
            .highlight-grid:hover .gallery-card {
                flex: 0.25;
                filter: brightness(0.7) saturate(0.5);
                transform: scale(0.95);
            }

            .highlight-grid:hover .gallery-card:hover {
                flex: 1.3;
                filter: brightness(1) saturate(1);
                transform: scale(1);
                z-index: 100;
            }
        }

        /* Mobile: Tap/Active Animation */
        @media (max-width: 768px) {
            .highlight-grid {
                flex-direction: column;
            }

            .highlight-grid .gallery-card {
                height: 480px;
                width: 100%;
            }

            /* Active state for mobile tap */
            .highlight-grid .gallery-card.active {
                transform: scale(1.02);
                filter: brightness(1.1) saturate(1.2);
                box-shadow: 0 20px 60px rgba(0, 123, 135, 0.3);
                z-index: 100;
            }

            .highlight-grid .gallery-card.active .gallery-content-default {
                opacity: 0;
                visibility: hidden;
            }

            .highlight-grid .gallery-card.active .gallery-content-interactions {
                opacity: 1;
                visibility: visible;
            }
        }
        
        /* Mobile: Disable interaction content, keep default always visible */
        @media (max-width: 768px) {
            .gallery-content-interactions {
                display: none !important;
            }
            
            .gallery-content-default {
                opacity: 1 !important;
                visibility: visible !important;
                transform: translateY(0) !important;
            }
            
            .gallery-card.active .gallery-content-default {
                opacity: 1 !important;
                visibility: visible !important;
            }
        }

        /* Standard Section - Lightweight Grid */
        .standard-section {
            margin-bottom: 3rem;
        }

        .standard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .standard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .standard-grid {
                grid-template-columns: 1fr;
            }
            
            /* Responsive grid overlay text */
            .more-count {
                font-size: 0.95rem;
            }
            
            /* Adjust card height on mobile */
            .standard-card-image-wrapper {
                height: 220px;
            }
            
            /* Smaller eye button on mobile */
            .gallery-eye-btn {
                width: 42px;
                height: 42px;
                top: 0.75rem;
                left: 0.75rem;
            }
            
            .gallery-eye-btn i {
                font-size: 1.1rem;
            }
            
            .gallery-eye-btn:hover i {
                font-size: 1.3rem;
            }
        }

        .standard-card {
            background: var(--light);
            border-radius: 16px;
            overflow: hidden;
            cursor: default;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            will-change: transform;
        }

        .standard-card:hover,
        .standard-card:active {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 40px rgba(0, 123, 135, 0.15),
                        0 0 20px rgba(0, 107, 119, 0.1);
        }

        /* Advanced Card Image Wrapper with Looping Animation */
        .standard-card-image-wrapper {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            background: var(--dark);
        }

        /* Cover Phase - Seamless Crossfade */
        .standard-cover-phase {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1),
                        visibility 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity;
            z-index: 1;
        }

        .standard-cover-phase.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }

        .standard-cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.1);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .standard-cover-phase.active .standard-cover-img {
            transform: scale(1);
        }

        .standard-card:hover .standard-cover-img {
            transform: scale(1.08);
        }

        /* Grid Phase - Seamless Crossfade */
        .standard-grid-phase {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1),
                        visibility 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity;
            z-index: 1;
        }

        .standard-grid-phase.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }

        /* Grid cell stagger animation - Seamless */
        .standard-grid-phase.active .grid-cell {
            animation: gridCellReveal 0.6s cubic-bezier(0.23, 1, 0.32, 1) backwards;
        }

        .standard-grid-phase.active .grid-cell[data-cell="0"] {
            animation-delay: 0.15s;
        }

        .standard-grid-phase.active .grid-cell[data-cell="1"] {
            animation-delay: 0.25s;
        }

        .standard-grid-phase.active .grid-cell[data-cell="2"] {
            animation-delay: 0.35s;
        }

        .standard-grid-phase.active .grid-cell[data-cell="3"] {
            animation-delay: 0.45s;
        }

        @keyframes gridCellReveal {
            0% {
                opacity: 0;
                transform: scale(0.92);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* 2x2 Grid Layout */
        .grid-2x2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 2px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.05);
            transform: scale(1.02);
            transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .standard-grid-phase.active .grid-2x2 {
            transform: scale(1);
        }

        .grid-cell {
            position: relative;
            overflow: hidden;
            background: var(--gray-light);
        }

        .grid-cell.empty {
            background: rgba(0, 0, 0, 0.05);
        }

        .grid-cell img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1);
            transition: transform 0.3s ease;
        }

        .standard-card:hover .grid-cell img {
            transform: scale(1.1);
        }

        /* Grid Overlay for "+X more" - Enhanced with Animation */
        .grid-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.75), rgba(0, 188, 212, 0.35));
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
            animation: overlayPulse 2s ease-in-out infinite;
        }

        .more-count {
            color: var(--light);
            font-size: 1.2rem;
            font-weight: 800;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
            letter-spacing: 0.5px;
            animation: textGlow 2s ease-in-out infinite;
        }

        @keyframes overlayPulse {
            0%, 100% {
                background: linear-gradient(135deg, rgba(0, 0, 0, 0.75), rgba(0, 188, 212, 0.35));
            }
            50% {
                background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(0, 188, 212, 0.45));
            }
        }

        @keyframes textGlow {
            0%, 100% {
                text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8),
                             0 0 20px rgba(0, 188, 212, 0.3);
            }
            50% {
                text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8),
                             0 0 30px rgba(0, 188, 212, 0.6),
                             0 0 40px rgba(0, 188, 212, 0.4);
            }
        }

        /* Category Badge (stays on top) */
        .standard-card-image-wrapper .category-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(0, 0, 0, 0.8);
            color: var(--primary);
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        /* Interactive Eye Icon Button - Top Left */
        .gallery-eye-btn {
            position: absolute;
            top: 1rem;
            left: 1rem;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.9), rgba(0, 150, 167, 0.9));
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 15;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 188, 212, 0.4),
                        0 0 40px rgba(0, 188, 212, 0.2);
            overflow: hidden;
            opacity: 0;
            transform: scale(0.8) translateY(-10px);
        }

        .standard-card:hover .gallery-eye-btn,
        .standard-card:active .gallery-eye-btn,
        .gallery-card:hover .gallery-eye-btn,
        .gallery-card:active .gallery-eye-btn {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .gallery-eye-btn:hover {
            transform: scale(1.15) rotate(8deg);
            background: linear-gradient(135deg, rgba(0, 188, 212, 1), rgba(0, 150, 167, 1));
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.6),
                        0 0 60px rgba(0, 188, 212, 0.4),
                        inset 0 0 20px rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .gallery-eye-btn:active {
            transform: scale(1.05) rotate(0deg);
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.8),
                        0 0 40px rgba(0, 188, 212, 0.6);
        }

        .gallery-eye-btn i {
            color: var(--light);
            font-size: 1.3rem;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
            position: relative;
            z-index: 2;
        }

        .gallery-eye-btn:hover i {
            font-size: 1.5rem;
            animation: eyeBlink 0.6s ease infinite;
        }

        /* Eye Blink Animation */
        @keyframes eyeBlink {
            0%, 100% {
                transform: scaleY(1);
            }
            50% {
                transform: scaleY(0.1);
            }
        }

        /* Ripple Effect */
        .eye-ripple {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.6), transparent);
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            opacity: 0;
            pointer-events: none;
            z-index: 1;
        }

        .gallery-eye-btn:active .eye-ripple {
            animation: rippleEffect 0.6s ease-out;
        }

        @keyframes rippleEffect {
            0% {
                transform: translate(-50%, -50%) scale(0);
                opacity: 1;
            }
            100% {
                transform: translate(-50%, -50%) scale(2.5);
                opacity: 0;
            }
        }

        /* Pulse animation when card is idle */
        .gallery-eye-btn::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.6), transparent);
            border-radius: 50%;
            animation: eyePulse 2s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes eyePulse {
            0%, 100% {
                opacity: 0;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.2);
            }
        }

        /* Overlay for data attributes (invisible) */
        .standard-card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .standard-card-content {
            padding: 1.5rem;
        }

        /* Standard Card Header - Uploader and Photos Count */
        .standard-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            gap: 0.5rem;
        }

        .uploader-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .photos-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.9rem;
            background: rgba(0, 188, 212, 0.1);
            border: 2px solid #00bcd4;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #00bcd4;
            transition: all 0.3s ease;
        }

        .photos-count-badge i {
            font-size: 1rem;
            color: #00bcd4;
        }

        .photos-count-badge:hover {
            background: rgba(0, 188, 212, 0.2);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.3);
        }

        .uploader-badge.role-user {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .uploader-badge.role-admin {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .uploader-badge.role-super-admin {
            background: linear-gradient(135deg, #87CEEB 0%, #00BFFF 100%);
            color: #000000;
        }

        .standard-card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.8rem;
            line-height: 1.3;
        }

        .standard-card-description {
            font-size: 0.95rem;
            color: var(--gray);
            margin-bottom: 1rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .standard-card-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .standard-card-meta span {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0.5rem 0.4rem;
            border-radius: 8px;
            user-select: none;
        }
        
        .standard-card-meta span > span {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .standard-card-meta span.gallery-like-btn:hover,
        .standard-card-meta span.gallery-share-btn:hover,
        .standard-card-meta span.gallery-bookmark-btn:hover,
        .standard-card-meta span.gallery-comment-btn:hover {
            background: rgba(0, 188, 212, 0.1);
            transform: translateY(-2px);
            font-weight: 700;
        }

        .standard-card-meta span.gallery-like-btn:active,
        .standard-card-meta span.gallery-share-btn:active,
        .standard-card-meta span.gallery-bookmark-btn:active,
        .standard-card-meta span.gallery-comment-btn:active {
            transform: translateY(0);
        }

        /* Liked/Bookmarked State for standard grid - Solid Black */
        .standard-card-meta span.liked .fa-heart,
        .standard-card-meta span.bookmarked .fa-star,
        .standard-card-meta span.gallery-bookmark-btn.bookmarked .fa-star {
            color: #000000 !important;
            animation: iconPop 0.2s ease;
        }
        
        /* Share/Comment State - Cyan */
        .standard-card-meta span.shared .fa-share-alt,
        .standard-card-meta span.commented .fa-comment {
            color: #00bcd4;
            animation: iconPop 0.2s ease;
        }

        .standard-card-meta i {
            color: #000000;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        /* Force solid icons to be visible */
        .standard-card-meta i.fas {
            font-weight: 900;
        }

        /* Lazy Loading Optimization */
        .standard-card-image img[loading="lazy"] {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
        }
        
        /* Custom Login Alert Modal */
        .login-alert-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            z-index: 99999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .login-alert-overlay.show {
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
        }
        
        .login-alert-box {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 2px solid #00bcd4;
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 188, 212, 0.3);
            transform: scale(0.8) translateY(-20px);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .login-alert-overlay.show .login-alert-box {
            transform: scale(1) translateY(0);
        }
        
        .login-alert-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #00bcd4, #00838f);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
            position: relative;
            z-index: 1;
            animation: iconPulse 2s ease-in-out infinite;
        }
        
        .login-alert-icon i {
            animation: lockShake 2s ease-in-out infinite;
        }
        
        @keyframes iconPulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
            }
            50% { 
                transform: scale(1.05);
                box-shadow: 0 15px 40px rgba(0, 188, 212, 0.6);
            }
        }
        
        @keyframes lockShake {
            0%, 100% { transform: rotate(0deg); }
            10%, 30% { transform: rotate(-5deg); }
            20%, 40% { transform: rotate(5deg); }
            50% { transform: rotate(0deg); }
        }
        
        .login-alert-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffffff;
            text-align: center;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .login-alert-message {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
            text-align: center;
            margin-bottom: 2rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .login-alert-buttons {
            display: flex;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .login-alert-btn {
            flex: 1;
            padding: 0.9rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .login-alert-btn-primary {
            background: linear-gradient(135deg, #00bcd4, #00838f);
            color: white;
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.4);
        }
        
        .login-alert-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.6);
        }
        
        .login-alert-btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .login-alert-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-3px);
        }
        
        /* Share Gallery Modal Styles */
        .share-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 100000;
            animation: fadeIn 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .share-modal.active {
            display: flex;
        }

        .share-modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
            animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .share-modal-header {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
        }

        .share-modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .share-modal-close {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .share-modal-close:hover {
            background: rgba(255, 0, 0, 0.8);
            border-color: #ff0000;
            transform: rotate(90deg) scale(1.1);
        }

        .share-modal-body {
            padding: 2rem;
        }

        .share-modal-title {
            font-size: 1rem;
            color: #333;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .share-link-container {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .share-link-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #333;
            background: #fff;
            transition: all 0.3s ease;
        }

        .share-link-input:focus {
            outline: none;
            border-color: #00bcd4;
            box-shadow: 0 0 0 3px rgba(0, 188, 212, 0.1);
        }

        .share-copy-btn {
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .share-copy-btn:hover {
            background: linear-gradient(135deg, #0097a7, #00838f);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.3);
        }

        .share-copy-btn:active {
            transform: translateY(0);
        }

        .share-copy-btn.copied {
            background: linear-gradient(135deg, #4caf50, #388e3c);
        }

        .share-or {
            text-align: center;
            color: #999;
            font-size: 0.9rem;
            margin: 1.5rem 0 1rem;
            position: relative;
        }

        .share-or::before,
        .share-or::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 35%;
            height: 1px;
            background: #e0e0e0;
        }

        .share-or::before {
            left: 0;
        }

        .share-or::after {
            right: 0;
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .share-btn-social {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .share-btn-social::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: scale(0);
            transition: transform 0.3s ease;
            border-radius: 50%;
        }

        .share-btn-social:hover::before {
            transform: scale(1);
        }

        .share-btn-social:hover {
            transform: translateY(-5px) scale(1.1);
        }

        .share-btn-social i {
            position: relative;
            z-index: 1;
        }

        .share-btn-social.whatsapp {
            background: linear-gradient(135deg, #25d366, #128c7e);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }

        .share-btn-social.facebook {
            background: linear-gradient(135deg, #1877f2, #0d65d9);
            box-shadow: 0 8px 20px rgba(24, 119, 242, 0.4);
        }

        .share-btn-social.twitter {
            background: linear-gradient(135deg, #1da1f2, #0c85d0);
            box-shadow: 0 8px 20px rgba(29, 161, 242, 0.4);
        }

        .share-btn-social.telegram {
            background: linear-gradient(135deg, #0088cc, #006699);
            box-shadow: 0 8px 20px rgba(0, 136, 204, 0.4);
        }
        
        /* Notification Animations */
        @keyframes slideInNotif {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutNotif {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
        
        /* Responsive Mobile */
        @media (max-width: 768px) {
            .login-alert-box {
                padding: 2rem 1.5rem;
                max-width: 90%;
                border-radius: 16px;
            }
            
            .login-alert-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
                margin-bottom: 1rem;
            }
            
            .login-alert-title {
                font-size: 1.4rem;
                margin-bottom: 0.75rem;
            }
            
            .login-alert-message {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }
            
            .login-alert-buttons {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .login-alert-btn {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .login-alert-box {
                padding: 1.5rem 1rem;
                max-width: 95%;
            }
            
            .login-alert-icon {
                width: 50px;
                height: 50px;
                font-size: 1.6rem;
                margin-bottom: 0.75rem;
            }
            
            .login-alert-title {
                font-size: 1.2rem;
                margin-bottom: 0.5rem;
            }
            
            .login-alert-message {
                font-size: 0.85rem;
                margin-bottom: 1.25rem;
            }
            
            .login-alert-btn {
                padding: 0.7rem 1rem;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
            }
            
            /* Share Modal Responsive */
            .share-modal-content {
                width: 95%;
            }

            .share-modal-header {
                padding: 1rem 1.5rem;
            }

            .share-modal-header h3 {
                font-size: 1.2rem;
            }

            .share-modal-body {
                padding: 1.5rem;
            }

            .share-link-container {
                flex-direction: column;
            }

            .share-copy-btn {
                width: 100%;
                justify-content: center;
            }

            .share-btn-social {
                width: 55px;
                height: 55px;
                font-size: 1.3rem;
            }
        }
        
        /* Notification Responsive Mobile */
        @media (max-width: 768px) {
            @keyframes slideInNotif {
                from {
                    transform: translateY(-100px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutNotif {
                from {
                    transform: translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateY(-100px);
                    opacity: 0;
                }
            }
        }
    </style>
</head>
<body>
    
    <!-- Navbar - Exact Copy from Home Page -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ Auth::check() ? route('user.home') : route('home') }}">
                <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="navbar-logo me-2">
                NoirVault
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- All Menu Items (Kanan) -->
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Auth::check() ? route('user.home') : route('home') }}">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ Auth::check() ? route('user.galleries') : route('public.galleries') }}">GALLERY</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Auth::check() ? route('user.agenda') : route('agenda.public') }}">AGENDA</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Auth::check() ? route('user.information') : route('information.public') }}">INFORMATION</a>
                    </li>
                    
                    <!-- Auth Section -->
                    @guest
                        <!-- Not Logged In -->
                        <li class="nav-item">
                            <a class="nav-link btn-login-nav" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> LOGIN
                            </a>
                        </li>
                    @else
                        <!-- Logged In -->
                        <li class="nav-item dropdown profile-dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-2" style="font-size: 1.5rem;"></i>
                                <span class="profile-name">{{ Auth::user()->nama ?? Auth::user()->username }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu" aria-labelledby="profileDropdown">
                                <li class="dropdown-header">
                                    <div class="dropdown-user-info">
                                        <strong>{{ Auth::user()->nama ?? Auth::user()->username }}</strong>
                                        <small class="text-white-50 d-block">{{ Auth::user()->email }}</small>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="openProfileSettingsModal(); return false;">
                                        <i class="fas fa-user-edit me-2"></i> Profile Setting
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">GALLERY SHOWCASE</h1>
            <p class="hero-subtitle">Explore the best gallery collections from SMKN 4 community</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-wrapper">
                <h3 class="filter-title">FILTER & SORT</h3>
                
                @php
                    // Use appropriate route for filter form based on current path
                    $filterAction = ($currentPath === 'user/galleries')
                        ? route('user.galleries')
                        : route('public.galleries');
                @endphp

                <form id="filterForm" method="GET" action="{{ $filterAction }}" class="filter-form">
                    <!-- Real-time Search Input -->
                    <div class="search-input-wrapper">
                        <input type="text" 
                               id="searchInput" 
                               name="search" 
                               class="search-input" 
                               placeholder="Search galleries by title..." 
                               value="{{ request('search') }}"
                               autocomplete="off">
                        <i class="fas fa-search search-icon"></i>
                        <button type="button" id="clearSearch" class="clear-search" style="display: none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="dropdown-filter">
                        <button type="button" class="dropdown-toggle" id="categoryDropdown" onclick="toggleDropdown('category')">
                            <i class="fas fa-filter me-2"></i>
                            <span id="selectedCategoryText">
                                @php
                                    $categories = \App\Models\Kategori::withCount('galleries')->orderBy('nama')->get();
                                    $selectedCat = $categories->firstWhere('id', request('kategori'));
                                @endphp
                                {{ $selectedCat ? $selectedCat->nama : 'All Categories' }}
                            </span>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <input type="hidden" name="kategori" id="selectedCategory" value="{{ request('kategori') }}">
                        <div class="dropdown-menu" id="categoryDropdownMenu">
                            <a href="javascript:void(0)" onclick="selectCategory('', 'All Categories')" 
                               class="dropdown-item {{ !request('kategori') ? 'active' : '' }}">
                                <i class="fas fa-th me-2"></i>
                                <span>All Categories</span>
                                <span class="badge">{{ \App\Models\Gallery::count() }}</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="javascript:void(0)" onclick="selectCategory('{{ $cat->id }}', '{{ $cat->nama }}')" 
                                   class="dropdown-item {{ request('kategori') == $cat->id ? 'active' : '' }}">
                                    <i class="fas fa-tag me-2"></i>
                                    <span>{{ $cat->nama }}</span>
                                    <span class="badge">{{ $cat->galleries_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sort Filter -->
                    <div class="dropdown-filter">
                        <button type="button" class="dropdown-toggle" id="sortDropdown" onclick="toggleDropdown('sort')">
                            <i class="fas fa-sort me-2"></i>
                            <span id="selectedSortText">
                                @php
                                    $sortLabel = 'Newest';
                                    if (request('sort') === 'oldest') {
                                        $sortLabel = 'Oldest';
                                    }
                                @endphp
                                {{ $sortLabel }}
                            </span>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <input type="hidden" name="sort" id="selectedSort" value="{{ request('sort', 'newest') }}">
                        <div class="dropdown-menu" id="sortDropdownMenu">
                            <a href="javascript:void(0)" onclick="selectSort('newest', 'Newest')" 
                               class="dropdown-item {{ !request('sort') || request('sort') === 'newest' ? 'active' : '' }}">
                                <i class="fas fa-arrow-down me-2"></i>
                                <span>Newest</span>
                            </a>
                            <a href="javascript:void(0)" onclick="selectSort('oldest', 'Oldest')" 
                               class="dropdown-item {{ request('sort') === 'oldest' ? 'active' : '' }}">
                                <i class="fas fa-arrow-up me-2"></i>
                                <span>Oldest</span>
                            </a>
                        </div>
                    </div>
                    @if($currentPath === 'user/galleries')
                    <div class="dropdown-filter">
                        <button type="button" class="dropdown-toggle" id="interactionDropdown" onclick="toggleDropdown('interaction')">
                            <i class="fas fa-heart me-2"></i>
                            <span id="selectedInteractionText">
                                @php
                                    $interaction = request('interaction');
                                    $interactionLabel = 'All Interactions';
                                    if ($interaction === 'liked') {
                                        $interactionLabel = 'Liked';
                                    } elseif ($interaction === 'bookmarked') {
                                        $interactionLabel = 'Bookmarked';
                                    }
                                @endphp
                                {{ $interactionLabel }}
                            </span>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </button>
                        <input type="hidden" name="interaction" id="selectedInteraction" value="{{ request('interaction') }}">
                        <div class="dropdown-menu" id="interactionDropdownMenu">
                            <a href="javascript:void(0)" onclick="selectInteraction('', 'All Interactions')" 
                               class="dropdown-item {{ !request('interaction') ? 'active' : '' }}">
                                <i class="fas fa-circle-notch me-2"></i>
                                <span>All Interactions</span>
                            </a>
                            <a href="javascript:void(0)" onclick="selectInteraction('liked', 'Liked')" 
                               class="dropdown-item {{ request('interaction') === 'liked' ? 'active' : '' }}">
                                <i class="fas fa-heart me-2"></i>
                                <span>Liked</span>
                            </a>
                            <a href="javascript:void(0)" onclick="selectInteraction('bookmarked', 'Bookmarked')" 
                               class="dropdown-item {{ request('interaction') === 'bookmarked' ? 'active' : '' }}">
                                <i class="fas fa-star me-2"></i>
                                <span>Bookmarked</span>
                            </a>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </section>

    <!-- Search Animation Overlay -->
    <div id="searchAnimationOverlay" class="search-animation-overlay">
        <i class="fas fa-search search-animation-icon"></i>
    </div>
    
    <!-- Custom Login Alert Modal -->
    <div id="loginAlertOverlay" class="login-alert-overlay">
        <div class="login-alert-box">
            <div class="login-alert-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h3 class="login-alert-title">Login Required</h3>
            <p class="login-alert-message">
                Please login to interact with galleries. Like, bookmark, and comment features are available for registered users only.
            </p>
            <div class="login-alert-buttons">
                <button class="login-alert-btn login-alert-btn-secondary" onclick="closeLoginAlert()">
                    Cancel
                </button>
                <button class="login-alert-btn login-alert-btn-primary" onclick="goToLogin()">
                    Login Now
                </button>
            </div>
        </div>
    </div>
    
    <!-- Share Gallery Modal -->
    <div id="shareGalleryModal" class="share-modal">
        <div class="share-modal-content">
            <div class="share-modal-header">
                <h3><i class="fas fa-share-alt"></i> Share Gallery</h3>
                <button class="share-modal-close" onclick="closeShareGalleryModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="share-modal-body">
                <p class="share-modal-title" id="shareGalleryTitle"></p>
                <div class="share-link-container">
                    <input type="text" id="shareGalleryLink" readonly class="share-link-input">
                    <button class="share-copy-btn" onclick="copyGalleryShareLink()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <div class="share-options">
                    <p class="share-or">Or share via:</p>
                    <div class="share-buttons">
                        <button class="share-btn-social whatsapp" onclick="shareGalleryToWhatsApp()" title="Share to WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button class="share-btn-social facebook" onclick="shareGalleryToFacebook()" title="Share to Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                        <button class="share-btn-social twitter" onclick="shareGalleryToTwitter()" title="Share to Twitter">
                            <i class="fab fa-twitter"></i>
                        </button>
                        <button class="share-btn-social telegram" onclick="shareGalleryToTelegram()" title="Share to Telegram">
                            <i class="fab fa-telegram-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            @if($galleries->count() > 0)
                @php
                    // Split galleries: first 4 for highlight, rest for standard
                    $highlightGalleries = $galleries->take(4);
                    $standardGalleries = $galleries->skip(4);
                @endphp
                
                <!-- Section 1: Animated Highlight Grid (First 4) -->
                @if($highlightGalleries->count() > 0)
                <div class="highlight-section">
                    <h2 class="section-title">
                        <i class="fas fa-star"></i> Gallery Highlights
                    </h2>
                    <div class="highlight-grid" id="highlightGrid">
                        @foreach($highlightGalleries as $gallery)
                        <div class="gallery-card" data-gallery-id="{{ $gallery->id }}">
                            <div class="gallery-image-wrapper">
                                @if($gallery->kategori)
                                    <div class="gallery-category-badge">
                                        {{ $gallery->kategori->nama }}
                                    </div>
                                @endif
                                @php
                                    $uploaderName = $gallery->uploader_name;
                                    $uploaderRole = $gallery->uploader_role;
                                    
                                    $roleBadgeClass = 'role-user';
                                    $roleIcon = 'fa-user';
                                    
                                    if ($uploaderRole === 'admin') {
                                        $roleBadgeClass = 'role-admin';
                                        $roleIcon = 'fa-user-tie';
                                    } elseif ($uploaderRole === 'super_admin') {
                                        $roleBadgeClass = 'role-super-admin';
                                        $roleIcon = 'fa-user-cog';
                                    }
                                @endphp
                                
                                <!-- Eye Icon Button - Opens Gallery Modal -->
                                <button class="gallery-eye-btn" onclick="openGalleryModal({{ $gallery->id }}); incrementGalleryView({{ $gallery->id }}); event.stopPropagation();" title="View Gallery">
                                    <i class="fas fa-eye"></i>
                                    <span class="eye-ripple"></span>
                                </button>
                                @php
                                    // Build array of all photos including cover
                                    $allPhotos = [];
                                    
                                    // Add cover (auto or manual) via accessor first
                                    $coverUrl = $gallery->cover_image_url;
                                    if ($coverUrl && !str_contains($coverUrl, 'default-gallery.jpg')) {
                                        $allPhotos[] = $coverUrl;
                                    }
                                    
                                    // Add all gallery photos sorted from newest to oldest
                                    if ($gallery->fotos && $gallery->fotos->count() > 0) {
                                        foreach ($gallery->fotos->sortByDesc('created_at') as $photo) {
                                            $photoUrl = $photo->image_url;
                                            // Avoid duplicate if photo is same as cover
                                            if (!in_array($photoUrl, $allPhotos)) {
                                                $allPhotos[] = $photoUrl;
                                            }
                                        }
                                    }
                                    
                                    // Use cover accessor or fallback
                                    $displayImage = $gallery->cover_image_url;
                                @endphp
                                <img src="{{ $displayImage }}" 
                                     alt="{{ $gallery->nama }}" 
                                     class="gallery-image"
                                     data-gallery-id="{{ $gallery->id }}"
                                     data-photos="{{ json_encode($allPhotos) }}">
                                @if(count($allPhotos) > 1)
                                <div class="gallery-slider-dots">
                                    @foreach($allPhotos as $index => $photo)
                                        <span class="dot {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></span>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            <div class="gallery-content">
                                <!-- Default Content (Normal State) -->
                                <div class="gallery-content-default">
                                    <h3 class="gallery-title">{{ $gallery->nama }}</h3>
                                    <p class="gallery-description">
                                        {{ Str::limit($gallery->deskripsi ?? 'No description', 100) }}
                                    </p>
                                    <div class="gallery-meta">
                                        <div class="gallery-meta-item gallery-like-btn" data-gallery-id="{{ $gallery->id }}" data-action="like">
                                            <i class="far fa-heart"></i>
                                            <span>{{ $gallery->likes_count ?? 0 }}</span>
                                        </div>
                                        <div class="gallery-meta-item gallery-bookmark-btn" data-gallery-id="{{ $gallery->id }}" data-action="bookmark">
                                            <i class="far fa-star"></i>
                                            <span>{{ $gallery->bookmarks_count ?? 0 }}</span>
                                        </div>
                                        <div class="gallery-meta-item gallery-share-btn" data-gallery-id="{{ $gallery->id }}" data-action="share">
                                            <i class="fas fa-share-alt"></i>
                                            <span>{{ $gallery->shares_count ?? 0 }}</span>
                                        </div>
                                        <div class="gallery-meta-item gallery-comment-btn" data-gallery-id="{{ $gallery->id }}" data-action="comment">
                                            <i class="fas fa-comment"></i>
                                            <span>{{ $gallery->komentar_count ?? 0 }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Uploader Badge and Photos Count at Bottom -->
                                    <div class="gallery-bottom-info">
                                        <div class="gallery-uploader-badge {{ $roleBadgeClass }}">
                                            <i class="fas {{ $roleIcon }}"></i>
                                            <span>{{ $uploaderName }}</span>
                                        </div>
                                        <div class="gallery-photos-count">
                                            <i class="fas fa-images"></i>
                                            <span>{{ $gallery->fotos_count }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Interaction Stats (Hover State) -->
                                <div class="gallery-content-interactions">
                                    <div class="interaction-stats-wrapper">
                                        <div class="interaction-item gallery-like-btn" data-gallery-id="{{ $gallery->id }}" data-action="like">
                                            <i class="far fa-heart"></i>
                                            <span class="interaction-count">{{ $gallery->likes_count ?? 0 }}</span>
                                            <span class="interaction-label">Likes</span>
                                        </div>
                                        <div class="interaction-item gallery-share-btn" data-gallery-id="{{ $gallery->id }}" data-action="share">
                                            <i class="fas fa-share-alt"></i>
                                            <span class="interaction-count">{{ $gallery->shares_count ?? 0 }}</span>
                                            <span class="interaction-label">Shares</span>
                                        </div>
                                        <div class="interaction-item gallery-bookmark-btn" data-gallery-id="{{ $gallery->id }}" data-action="bookmark">
                                            <i class="far fa-star"></i>
                                            <span class="interaction-count">{{ $gallery->bookmarks_count ?? 0 }}</span>
                                            <span class="interaction-label">Bookmarks</span>
                                        </div>
                                        <div class="interaction-item gallery-comment-btn" data-gallery-id="{{ $gallery->id }}" data-action="comment">
                                            <i class="fas fa-comment"></i>
                                            <span class="interaction-count">{{ $gallery->komentar_count ?? 0 }}</span>
                                            <span class="interaction-label">Comments</span>
                                        </div>
                                    </div>
                                    @if(!$isAuthenticated)
                                    <div class="interaction-login-notice">
                                        <i class="fas fa-info-circle"></i>
                                        <a href="{{ route('login') }}" class="login-link">Please login to interact</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Section 2: Standard Grid (Remaining Galleries) -->
                @if($standardGalleries->count() > 0)
                <div class="standard-section">
                    <h2 class="section-title">
                        <i class="fas fa-images"></i> All Galleries
                    </h2>
                    <div class="standard-grid">
                        @foreach($standardGalleries as $gallery)
                        <div class="standard-card" data-gallery-id="{{ $gallery->id }}">
                            @php
                                // Build array of all photos
                                $allPhotos = [];
                                $coverUrl = $gallery->cover_image_url;
                                if ($coverUrl && !str_contains($coverUrl, 'default-gallery.jpg')) {
                                    $allPhotos[] = $coverUrl;
                                }
                                
                                if ($gallery->fotos && $gallery->fotos->count() > 0) {
                                    foreach ($gallery->fotos->sortByDesc('created_at') as $photo) {
                                        $photoUrl = $photo->image_url;
                                        if (!in_array($photoUrl, $allPhotos)) {
                                            $allPhotos[] = $photoUrl;
                                        }
                                    }
                                }
                                
                                $uploaderRole = $gallery->uploader_role;
                                $roleBadgeClass = 'role-user';
                                $roleIcon = 'fa-user';
                                
                                if ($uploaderRole === 'admin') {
                                    $roleBadgeClass = 'role-admin';
                                    $roleIcon = 'fa-user-tie';
                                } elseif ($uploaderRole === 'super_admin') {
                                    $roleBadgeClass = 'role-super-admin';
                                    $roleIcon = 'fa-user-cog';
                                }
                            @endphp
                            
                            <div class="standard-card-image-wrapper">
                                <!-- Cover Image Phase -->
                                <div class="standard-cover-phase active">
                                    <img src="{{ $gallery->cover_image_url }}" 
                                         alt="{{ $gallery->nama }}"
                                         class="standard-cover-img"
                                         loading="lazy">
                                </div>
                                
                                <!-- 4-Image Grid Phase -->
                                @if(count($allPhotos) > 1)
                                <div class="standard-grid-phase">
                                    <div class="grid-2x2">
                                        @php
                                            // Get 4 images starting from index 1 (skip cover)
                                            $gridPhotos = array_slice($allPhotos, 1, 4);
                                            $totalPhotos = count($allPhotos);
                                            $gridPhotosCount = count($gridPhotos);
                                            // Calculate remaining: total - cover(1) - grid(4) = total - 5
                                            $remainingCount = max(0, $totalPhotos - 5);
                                        @endphp
                                        
                                        @foreach($gridPhotos as $index => $photoUrl)
                                            <div class="grid-cell" data-cell="{{ $index }}">
                                                <img src="{{ $photoUrl }}" 
                                                     alt="{{ $gallery->nama }}"
                                                     loading="lazy">
                                                
                                                {{-- Show overlay on LAST cell if there are remaining photos --}}
                                                @if($loop->last && $remainingCount > 0)
                                                    <div class="grid-overlay">
                                                        <span class="more-count">+{{ $remainingCount }} more</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                        
                                        {{-- Fill empty cells if less than 4 photos --}}
                                        @for($i = $gridPhotosCount; $i < 4; $i++)
                                            <div class="grid-cell empty" data-cell="{{ $i }}"></div>
                                        @endfor
                                    </div>
                                </div>
                                @endif
                                
                                @if($gallery->kategori)
                                    <span class="category-badge">{{ $gallery->kategori->nama }}</span>
                                @endif
                                
                                <!-- Eye Icon Button - Opens Gallery Modal -->
                                <button class="gallery-eye-btn" onclick="openGalleryModal({{ $gallery->id }}); incrementGalleryView({{ $gallery->id }}); event.stopPropagation();" title="View Gallery">
                                    <i class="fas fa-eye"></i>
                                    <span class="eye-ripple"></span>
                                </button>
                                
                                <div class="standard-card-overlay" data-gallery-id="{{ $gallery->id }}" data-photos="{{ json_encode($allPhotos) }}"></div>
                            </div>
                            
                            <div class="standard-card-content">
                                <div class="standard-card-header">
                                    <div class="uploader-badge {{ $roleBadgeClass }}">
                                        <i class="fas {{ $roleIcon }}"></i>
                                        <span>{{ $gallery->uploader_name }}</span>
                                    </div>
                                    <div class="photos-count-badge">
                                        <i class="fas fa-images"></i>
                                        <span>{{ $gallery->fotos_count }}</span>
                                    </div>
                                </div>
                                <h3 class="standard-card-title">{{ $gallery->nama }}</h3>
                                <p class="standard-card-description">
                                    {{ Str::limit($gallery->deskripsi ?? 'No description', 100) }}
                                </p>
                                <div class="standard-card-meta">
                                    <span class="gallery-like-btn" data-gallery-id="{{ $gallery->id }}" data-action="like"><i class="far fa-heart"></i><span>{{ $gallery->likes_count ?? 0 }}</span></span>
                                    <span class="gallery-bookmark-btn" data-gallery-id="{{ $gallery->id }}" data-action="bookmark"><i class="far fa-star"></i><span>{{ $gallery->bookmarks_count ?? 0 }}</span></span>
                                    <span class="gallery-share-btn" data-gallery-id="{{ $gallery->id }}" data-action="share"><i class="fas fa-share-alt"></i><span>{{ $gallery->shares_count ?? 0 }}</span></span>
                                    <span class="gallery-comment-btn" data-gallery-id="{{ $gallery->id }}" data-action="comment"><i class="fas fa-comment"></i><span>{{ $gallery->komentar_count ?? 0 }}</span></span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Pagination -->
                <div class="pagination-box">
                    <div class="pagination-summary">
                        Showing {{ $galleries->firstItem() }} to {{ $galleries->lastItem() }} of {{ $galleries->total() }} results
                    </div>
                    <div class="pagination">
                        {{ $galleries->appends(['kategori' => request('kategori'), 'sort' => request('sort'), 'role' => request('role')])->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>No Galleries Yet</h3>
                    <p>No galleries available for this category.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Gallery Modal -->
    <div id="galleryModal" class="modal-gallery">
        <div class="modal-gallery-overlay" onclick="closeGalleryModal()"></div>
        <div class="modal-gallery-content">
            <button class="modal-close" onclick="closeGalleryModal()">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="modal-header">
                <h2 id="modalGalleryTitle"></h2>
                <p id="modalGalleryDescription"></p>
                <div class="modal-meta">
                    <span id="modalGalleryUser"></span>
                    <span id="modalGalleryCount"></span>
                </div>
            </div>

            <div class="modal-photos-grid" id="modalPhotosGrid">
                <!-- Photos will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Photo Lightbox Modal (Same as Home) -->
    <div id="photoViewerModal" class="photo-lightbox">
        <div class="lightbox-header">
            <div class="lightbox-info">
                <h3 id="photoViewerTitle"></h3>
                <p id="photoViewerAuthor"><i class="fas fa-user"></i> <span id="photoViewerUploader"></span></p>
            </div>
            <button class="lightbox-close" onclick="closePhotoViewer()" title="Close (ESC)">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="lightbox-content">
            <button class="photo-nav-btn prev-photo-btn" onclick="prevPhoto()" id="prevPhotoBtn">
                <i class="fas fa-chevron-left"></i>
            </button>
            <img id="photoViewerImage" src="" alt="">
            <button class="photo-nav-btn next-photo-btn" onclick="nextPhoto()" id="nextPhotoBtn">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="lightbox-toolbar">
            <button class="toolbar-btn" onclick="zoomInPhoto()" title="Zoom In (+)">
                <i class="fas fa-search-plus"></i>
            </button>
            <button class="toolbar-btn" onclick="zoomOutPhoto()" title="Zoom Out (-)">
                <i class="fas fa-search-minus"></i>
            </button>
            <button class="toolbar-btn" onclick="resetZoomPhoto()" title="Reset Zoom (0)">
                <i class="fas fa-compress"></i>
            </button>
            <button class="toolbar-btn" onclick="rotatePhoto()" title="Rotate (R)">
                <i class="fas fa-sync-alt"></i>
            </button>
            <button class="toolbar-btn" onclick="downloadPhoto()" title="Download">
                <i class="fas fa-download"></i>
            </button>
            <button class="toolbar-btn" onclick="shareCurrentPhoto()" title="Share">
                <i class="fas fa-share-alt"></i>
            </button>
        </div>
    </div>

    <!-- Share Modal -->
    <div id="shareModal" class="share-modal">
        <div class="share-modal-content">
            <div class="share-modal-header">
                <h3><i class="fas fa-share-alt"></i> Share Photo</h3>
                <button class="share-modal-close" onclick="closeShareModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="share-modal-body">
                <p class="share-modal-title" id="shareModalTitle"></p>
                <div class="share-link-container">
                    <input type="text" id="shareLink" readonly class="share-link-input">
                    <button class="share-copy-btn" onclick="copyShareLink()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <div class="share-options">
                    <p class="share-or">Or share via:</p>
                    <div class="share-buttons">
                        <button class="share-btn-social whatsapp" onclick="shareToWhatsApp()" title="Share to WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button class="share-btn-social facebook" onclick="shareToFacebook()" title="Share to Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                        <button class="share-btn-social twitter" onclick="shareToTwitter()" title="Share to Twitter">
                            <i class="fab fa-twitter"></i>
                        </button>
                        <button class="share-btn-social telegram" onclick="shareToTelegram()" title="Share to Telegram">
                            <i class="fab fa-telegram-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Gallery Modal */
        .modal-gallery {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .modal-gallery.active {
            display: flex;
        }

        .modal-gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.3s ease;
        }

        .modal-gallery-content {
            position: relative;
            background: var(--light);
            border-radius: 20px;
            max-width: 1400px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            z-index: 2;
            animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: 50px;
            height: 50px;
            background: #e53935;
            border: none;
            border-radius: 50%;
            color: var(--light);
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: #c62828;
            transform: rotate(90deg) scale(1.1);
        }

        .modal-header {
            padding: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--light);
            border-radius: 20px 20px 0 0;
        }

        .modal-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            word-break: break-word;
        }

        .modal-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }

        .modal-meta {
            display: flex;
            gap: 2rem;
            font-size: 0.95rem;
            flex-wrap: wrap;
        }

        .modal-meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-photos-grid {
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .modal-gallery {
                padding: 1rem;
            }

            .modal-gallery-content {
                max-height: 95vh;
            }

            .modal-close {
                top: 0.75rem;
                right: 0.75rem;
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }

            .modal-header {
                padding: 2.5rem 1.5rem 1.5rem;
            }

            .modal-header h2 {
                font-size: 1.4rem;
                line-height: 1.1;
                margin-bottom: 0.75rem;
                margin-right: 3.5rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .modal-header p {
                font-size: 0.9rem;
                margin-bottom: 0.75rem;
                margin-right: 3.5rem;
            }

            .modal-meta {
                flex-direction: column;
                gap: 0.25rem;
                font-size: 0.85rem;
                margin-right: 3.5rem;
            }
        }

        @media (max-width: 768px) {
            .modal-photos-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1rem;
                padding: 1rem;
            }
        }

        .modal-photo-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 1;
            opacity: 0;
            transform: scale(0.8);
            animation: photoFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .modal-photo-item:nth-child(1) { animation-delay: 0.1s; }
        .modal-photo-item:nth-child(2) { animation-delay: 0.15s; }
        .modal-photo-item:nth-child(3) { animation-delay: 0.2s; }
        .modal-photo-item:nth-child(4) { animation-delay: 0.25s; }
        .modal-photo-item:nth-child(5) { animation-delay: 0.3s; }
        .modal-photo-item:nth-child(6) { animation-delay: 0.35s; }
        .modal-photo-item:nth-child(7) { animation-delay: 0.4s; }
        .modal-photo-item:nth-child(8) { animation-delay: 0.45s; }

        @keyframes photoFadeIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-photo-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-photo-item:hover img {
            transform: scale(1.15);
        }

        .modal-photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.9), transparent);
            color: var(--light);
            padding: 1.5rem 1rem 1rem;
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-photo-item:hover .modal-photo-overlay {
            transform: translateY(0);
        }

        .modal-photo-overlay h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .modal-photo-overlay p {
            font-size: 0.85rem;
            opacity: 0.9;
            margin: 0;
        }

        /* Action Buttons for Modal Photos (Same as Home) */
        .modal-photo-actions {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            gap: 0.5rem;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 10;
        }

        .modal-photo-item:hover .modal-photo-actions {
            opacity: 1;
            transform: translateY(0);
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .action-btn:hover {
            background: #00bcd4;
            border-color: #00bcd4;
            transform: scale(1.1);
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.5);
        }

        .action-btn i {
            font-size: 0.9rem;
        }

        .share-btn:hover {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
        }

        .download-btn:hover {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
        }

        /* Toast Notification Animations */
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        /* Photo Lightbox Styles (Same as Home) */
        .photo-lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.98);
            z-index: 11000;
            animation: fadeIn 0.3s ease;
        }

        .photo-lightbox.active {
            display: flex;
            flex-direction: column;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Lightbox Header */
        .lightbox-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .lightbox-info h3 {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .lightbox-info p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .lightbox-close {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lightbox-close:hover {
            background: rgba(255, 0, 0, 0.8);
            border-color: #ff0000;
            transform: rotate(90deg) scale(1.1);
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.5);
        }

        /* Lightbox Content */
        .lightbox-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            padding: 2rem;
        }

        #photoViewerImage {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
            cursor: grab;
            user-select: none;
            -webkit-user-drag: none;
        }

        #photoViewerImage:active {
            cursor: grabbing;
        }

        /* Photo Navigation Buttons */
        .photo-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(0, 188, 212, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .prev-photo-btn {
            left: 2rem;
        }

        .next-photo-btn {
            right: 2rem;
        }

        .photo-nav-btn:hover {
            background: rgba(0, 188, 212, 1);
            transform: translateY(-50%) scale(1.15);
            box-shadow: 0 10px 30px rgba(0, 188, 212, 0.6);
        }

        .photo-nav-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        /* Lightbox Toolbar */
        .lightbox-toolbar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .toolbar-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.2), rgba(0, 150, 199, 0.3));
            border: 2px solid rgba(0, 188, 212, 0.5);
            color: #00bcd4;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .toolbar-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .toolbar-btn:hover {
            border-color: #00bcd4;
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 10px 30px rgba(0, 188, 212, 0.5);
        }

        .toolbar-btn:hover::before {
            opacity: 1;
        }

        .toolbar-btn i {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .toolbar-btn:hover i {
            color: #fff;
        }

        .toolbar-btn:active {
            transform: translateY(-1px) scale(1.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .lightbox-header {
                padding: 1rem;
            }

            .lightbox-info h3 {
                font-size: 1.2rem;
            }

            .lightbox-info p {
                font-size: 0.85rem;
            }

            .lightbox-close {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .lightbox-content {
                padding: 1rem;
            }

            .lightbox-toolbar {
                padding: 1rem;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .toolbar-btn {
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            .photo-nav-btn {
                width: 45px;
                height: 45px;
                font-size: 1.2rem;
            }

            .prev-photo-btn {
                left: 1rem;
            }

            .next-photo-btn {
                right: 1rem;
            }
        }

        /* Loading State */
        .modal-loading {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray);
        }

        .modal-loading i {
            font-size: 3rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Scrollbar */
        .modal-gallery-content::-webkit-scrollbar {
            width: 10px;
        }

        .modal-gallery-content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .modal-gallery-content::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
        }

        .modal-gallery-content::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Share Modal Styles */
        .share-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 100000;
            animation: fadeIn 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .share-modal.active {
            display: flex;
        }

        .share-modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
            animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .share-modal-header {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
        }

        .share-modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .share-modal-close {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .share-modal-close:hover {
            background: rgba(255, 0, 0, 0.8);
            border-color: #ff0000;
            transform: rotate(90deg) scale(1.1);
        }

        .share-modal-body {
            padding: 2rem;
        }

        .share-modal-title {
            font-size: 1rem;
            color: #333;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .share-link-container {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .share-link-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #333;
            background: #fff;
            transition: all 0.3s ease;
        }

        .share-link-input:focus {
            outline: none;
            border-color: #00bcd4;
            box-shadow: 0 0 0 3px rgba(0, 188, 212, 0.1);
        }

        .share-copy-btn {
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .share-copy-btn:hover {
            background: linear-gradient(135deg, #0097a7, #00838f);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.3);
        }

        .share-copy-btn:active {
            transform: translateY(0);
        }

        .share-copy-btn.copied {
            background: linear-gradient(135deg, #4caf50, #388e3c);
        }

        .share-or {
            text-align: center;
            color: #999;
            font-size: 0.9rem;
            margin: 1.5rem 0 1rem;
            position: relative;
        }

        .share-or::before,
        .share-or::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 35%;
            height: 1px;
            background: #e0e0e0;
        }

        .share-or::before {
            left: 0;
        }

        .share-or::after {
            right: 0;
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .share-btn-social {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .share-btn-social::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: scale(0);
            transition: transform 0.3s ease;
            border-radius: 50%;
        }

        .share-btn-social:hover::before {
            transform: scale(1);
        }

        .share-btn-social:hover {
            transform: translateY(-5px) scale(1.1);
        }

        .share-btn-social i {
            position: relative;
            z-index: 1;
        }

        .share-btn-social.whatsapp {
            background: linear-gradient(135deg, #25d366, #128c7e);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }

        .share-btn-social.facebook {
            background: linear-gradient(135deg, #1877f2, #0d65d9);
            box-shadow: 0 8px 20px rgba(24, 119, 242, 0.4);
        }

        .share-btn-social.twitter {
            background: linear-gradient(135deg, #1da1f2, #0c85d0);
            box-shadow: 0 8px 20px rgba(29, 161, 242, 0.4);
        }

        .share-btn-social.telegram {
            background: linear-gradient(135deg, #0088cc, #006699);
            box-shadow: 0 8px 20px rgba(0, 136, 204, 0.4);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .share-modal-content {
                width: 95%;
            }

            .share-modal-header {
                padding: 1rem 1.5rem;
            }

            .share-modal-header h3 {
                font-size: 1.2rem;
            }

            .share-modal-body {
                padding: 1.5rem;
            }

            .share-link-container {
                flex-direction: column;
            }

            .share-copy-btn {
                width: 100%;
                justify-content: center;
            }

            .share-btn-social {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        /* Toast notification animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Authentication status from PHP
        const IS_AUTHENTICATED = {{ $isAuthenticated ? 'true' : 'false' }};
        
        // Base URL from config
        const APP_URL = "{{ config('app.url') }}";
        
        let currentPhotos = [];
        let currentPhotoIndex = 0;

        // ========================================
        // LOOPING CARD ANIMATION - SECTION 2 (ALL GALLERIES)
        // ========================================
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🎬 Initializing looping card animations...');
            
            const standardCards = document.querySelectorAll('.standard-card');
            console.log('📦 Found', standardCards.length, 'standard cards');
            
            standardCards.forEach((card, cardIndex) => {
                const coverPhase = card.querySelector('.standard-cover-phase');
                const gridPhase = card.querySelector('.standard-grid-phase');
                const overlay = card.querySelector('.grid-overlay');
                const moreCount = card.querySelector('.more-count');
                
                // Debug overlay
                if (overlay && moreCount) {
                    console.log('✅ Card', cardIndex, 'has overlay with:', moreCount.textContent);
                }
                
                // Only animate if grid phase exists (more than 1 photo)
                if (!gridPhase || !coverPhase) {
                    console.log('⏭️  Card', cardIndex, 'has no grid phase, skipping animation');
                    return;
                }
                
                let isShowingCover = true;
                let loopInterval = null;
                
                // Random initial delay (0-2s) for unsynchronized start
                const initialDelay = Math.random() * 2000;
                
                function switchPhase() {
                    if (isShowingCover) {
                        // Seamless crossfade to grid
                        gridPhase.classList.add('active');
                        setTimeout(() => {
                            coverPhase.classList.remove('active');
                        }, 50); // Minimal overlap for seamless transition
                        isShowingCover = false;
                        console.log('🎞️  Card', cardIndex, '→ Grid view');
                    } else {
                        // Seamless crossfade to cover
                        coverPhase.classList.add('active');
                        setTimeout(() => {
                            gridPhase.classList.remove('active');
                        }, 50); // Minimal overlap for seamless transition
                        isShowingCover = true;
                        console.log('📸 Card', cardIndex, '→ Cover view');
                    }
                }
                
                // Start the loop after initial delay
                setTimeout(() => {
                    console.log('🎯 Card', cardIndex, 'starting infinite loop (3s interval)');
                    loopInterval = setInterval(switchPhase, 3000); // Switch every 3 seconds
                }, initialDelay);
                
                // Cleanup on page unload
                window.addEventListener('beforeunload', () => {
                    if (loopInterval) {
                        clearInterval(loopInterval);
                    }
                });
            });
            
            console.log('✨ Looping card animations initialized successfully!');
        });

        // Photo slideshow on hover - Improved version (SECTION 1 - HIGHLIGHTS)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing photo slideshow...');
            
            const galleryCards = document.querySelectorAll('.gallery-card');
            console.log('Found', galleryCards.length, 'gallery cards');
            
            galleryCards.forEach((card, cardIndex) => {
                const img = card.querySelector('.gallery-image[data-photos]');
                const dots = card.querySelectorAll('.gallery-slider-dots .dot');
                
                if (!img) {
                    console.log('Card', cardIndex, 'has no gallery-image with data-photos');
                    return;
                }
                
                const photosData = img.getAttribute('data-photos');
                console.log('Card', cardIndex, 'photos data:', photosData);
                
                let photos = [];
                try {
                    photos = JSON.parse(photosData);
                } catch (e) {
                    console.error('Error parsing photos data for card', cardIndex, ':', e);
                    return;
                }
                
                if (!photos || photos.length < 2) {
                    console.log('Card', cardIndex, 'has only', photos.length, 'photo(s), skipping slideshow');
                    return;
                }
                
                console.log('Card', cardIndex, 'initialized with', photos.length, 'photos');
                
                let currentIndex = 0;
                let intervalId = null;
                const originalSrc = img.src;
                
                // Function to update active dot
                function updateActiveDot(index) {
                    dots.forEach((dot, i) => {
                        if (i === index) {
                            dot.classList.add('active');
                        } else {
                            dot.classList.remove('active');
                        }
                    });
                }
                
                // Function to change photo
                function changePhoto(index) {
                    currentIndex = index;
                    
                    console.log('Card', cardIndex, 'changing to photo', currentIndex + 1, 'of', photos.length);
                    
                    img.classList.add('photo-transitioning');
                    img.src = photos[currentIndex];
                    
                    // Update dots
                    updateActiveDot(currentIndex);
                    
                    setTimeout(() => {
                        img.classList.remove('photo-transitioning');
                    }, 800);
                }
                
                // Auto-slide on hover
                card.addEventListener('mouseenter', function(e) {
                    console.log('Mouse entered card', cardIndex);
                    
                    // Reset index
                    currentIndex = 0;
                    
                    // Clear any existing interval
                    if (intervalId) {
                        clearInterval(intervalId);
                    }
                    
                    // Start slideshow immediately
                    function autoChange() {
                        const nextIndex = (currentIndex + 1) % photos.length;
                        changePhoto(nextIndex);
                    }
                    
                    // Start interval - change every 2 seconds
                    intervalId = setInterval(autoChange, 2000);
                    
                    // Immediately show first photo
                    changePhoto(0);
                });
                
                card.addEventListener('mouseleave', function(e) {
                    console.log('Mouse left card', cardIndex);
                    
                    // Stop slideshow
                    if (intervalId) {
                        clearInterval(intervalId);
                        intervalId = null;
                    }
                    
                    // Reset to original image
                    currentIndex = 0;
                    img.classList.add('photo-transitioning');
                    img.src = originalSrc;
                    updateActiveDot(0);
                    setTimeout(() => {
                        img.classList.remove('photo-transitioning');
                    }, 800);
                });
                
                // Manual dot navigation
                dots.forEach((dot, dotIndex) => {
                    dot.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Clear auto-slide interval
                        if (intervalId) {
                            clearInterval(intervalId);
                            intervalId = null;
                        }
                        
                        // Change to clicked photo
                        changePhoto(dotIndex);
                        
                        // Restart auto-slide after manual click
                        setTimeout(() => {
                            if (card.matches(':hover')) {
                                intervalId = setInterval(() => {
                                    const nextIndex = (currentIndex + 1) % photos.length;
                                    changePhoto(nextIndex);
                                }, 2000);
                            }
                        }, 100);
                    });
                });
            });
            
            console.log('Photo slideshow initialization complete');
        });

        async function openGalleryModal(galleryId) {
            const modal = document.getElementById('galleryModal');
            const photosGrid = document.getElementById('modalPhotosGrid');
            
            // Show modal
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Show loading
            photosGrid.innerHTML = '<div class="modal-loading"><i class="fas fa-spinner"></i><p>Loading photos...</p></div>';
            
            try {
                // Fetch gallery data
                const response = await fetch(`/api/gallery/${galleryId}/photos`);
                const data = await response.json();
                
                // Update header
                document.getElementById('modalGalleryTitle').textContent = data.gallery.nama;
                document.getElementById('modalGalleryDescription').textContent = data.gallery.deskripsi || 'No description';
                document.getElementById('modalGalleryUser').innerHTML = `<i class="fas fa-user"></i> ${data.gallery.uploader_name}`;
                document.getElementById('modalGalleryCount').innerHTML = `<i class="fas fa-images"></i> ${data.photos.length} Photos`;
                
                // Store photos for viewer
                currentPhotos = data.photos;
                
                // Display photos
                if (data.photos.length > 0) {
                    photosGrid.innerHTML = data.photos.map((photo, index) => `
                        <div class="modal-photo-item" onclick="openPhotoViewer(${index})">
                            <img src="${photo.file_url}" alt="${photo.judul}">
                            <div class="modal-photo-actions" onclick="event.stopPropagation()">
                                <button class="action-btn share-btn" onclick="event.stopPropagation(); sharePhotoFromModal('${photo.judul.replace(/'/g, "\\'")}'  , '${photo.file_url}', '${photo.uploader_name}', ${photo.id})" title="Share">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn download-btn" onclick="event.stopPropagation(); downloadPhotoFromModal('${photo.file_url}', '${photo.judul.replace(/'/g, "\\'")}')" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                            <div class="modal-photo-overlay">
                                <h4>${photo.judul}</h4>
                                <p>${photo.deskripsi || ''}</p>
                            </div>
                        </div>
                    `).join('');
                } else {
                    photosGrid.innerHTML = '<div class="modal-loading"><p>No photos in this gallery</p></div>';
                }
            } catch (error) {
                console.error('Error loading gallery:', error);
                photosGrid.innerHTML = '<div class="modal-loading"><p>Failed to load photos</p></div>';
            }
        }

        function closeGalleryModal() {
            const modal = document.getElementById('galleryModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        let photoZoom = 1;
        let photoRotation = 0;
        let currentPhotoData = null;

        function openPhotoViewer(index) {
            currentPhotoIndex = index;
            const photo = currentPhotos[index];
            currentPhotoData = photo;
            const modal = document.getElementById('photoViewerModal');
            
            // Reset zoom and rotation
            photoZoom = 1;
            photoRotation = 0;
            
            const img = document.getElementById('photoViewerImage');
            img.src = photo.file_url;
            img.style.transform = 'scale(1) rotate(0deg)';
            
            document.getElementById('photoViewerTitle').textContent = photo.judul;
            document.getElementById('photoViewerUploader').textContent = photo.uploader_name || 'Unknown';
            
            // Update navigation buttons
            document.getElementById('prevPhotoBtn').disabled = false;
            document.getElementById('nextPhotoBtn').disabled = false;
            
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closePhotoViewer() {
            const modal = document.getElementById('photoViewerModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
            photoZoom = 1;
            photoRotation = 0;
        }

        function zoomInPhoto() {
            photoZoom = Math.min(photoZoom + 0.25, 3);
            updatePhotoTransform();
        }

        function zoomOutPhoto() {
            photoZoom = Math.max(photoZoom - 0.25, 0.5);
            updatePhotoTransform();
        }

        function resetZoomPhoto() {
            photoZoom = 1;
            photoRotation = 0;
            updatePhotoTransform();
        }

        function rotatePhoto() {
            photoRotation = (photoRotation + 90) % 360;
            updatePhotoTransform();
        }

        function updatePhotoTransform() {
            const img = document.getElementById('photoViewerImage');
            img.style.transform = `scale(${photoZoom}) rotate(${photoRotation}deg)`;
        }

        function downloadPhoto() {
            if (!currentPhotoData) return;
            
            // Download original file
            fetch(currentPhotoData.file_url)
                .then(response => response.blob())
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = currentPhotoData.judul + '.jpg';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    window.URL.revokeObjectURL(url);
                    
                    // Show elegant notification
                    showDownloadNotification();
                })
                .catch(error => {
                    console.error('Download error:', error);
                    // Fallback to direct download
                    const link = document.createElement('a');
                    link.href = currentPhotoData.file_url;
                    link.download = currentPhotoData.judul + '.jpg';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showDownloadNotification();
                });
        }

        // Share modal data
        let currentShareData = {};

        function shareCurrentPhoto() {
            if (!currentPhotoData) return;
            
            // Create share URL with photo parameter using APP_URL
            const shareUrl = APP_URL + '/public/galleries?photo=' + currentPhotoData.id;
            
            // Store share data
            currentShareData = {
                title: currentPhotoData.judul,
                url: shareUrl,
                imageUrl: currentPhotoData.file_url,
                author: currentPhotoData.uploader_name
            };
            
            // Open share modal
            openShareModal(currentPhotoData.judul, shareUrl);
        }

        // Share photo from modal grid
        function sharePhotoFromModal(title, url, uploader, photoId) {
            // Create share URL with photo parameter using APP_URL
            const shareUrl = APP_URL + '/public/galleries?photo=' + photoId;
            
            // Store share data
            currentShareData = {
                title: title,
                url: shareUrl,
                imageUrl: url,
                author: uploader
            };
            
            // Open share modal
            openShareModal(title, shareUrl);
        }

        // Share Modal Functions
        function openShareModal(title, url) {
            const modal = document.getElementById('shareModal');
            const titleEl = document.getElementById('shareModalTitle');
            const linkEl = document.getElementById('shareLink');
            
            titleEl.textContent = title;
            linkEl.value = url;
            
            modal.classList.add('active');
        }

        function closeShareModal() {
            const modal = document.getElementById('shareModal');
            modal.classList.remove('active');
        }

        function copyShareLink() {
            const linkInput = document.getElementById('shareLink');
            const copyBtn = document.querySelector('.share-copy-btn');
            
            // Select and copy
            linkInput.select();
            linkInput.setSelectionRange(0, 99999); // For mobile
            
            navigator.clipboard.writeText(linkInput.value).then(() => {
                // Change button appearance
                const originalHTML = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                copyBtn.classList.add('copied');
                
                // Reset after 2 seconds
                setTimeout(() => {
                    copyBtn.innerHTML = originalHTML;
                    copyBtn.classList.remove('copied');
                }, 2000);
                
                showNotification('Link copied to clipboard!');
            }).catch(() => {
                // Fallback for older browsers
                document.execCommand('copy');
                showNotification('Link copied to clipboard!');
            });
        }

        function shareToWhatsApp() {
            const message = `Check out this photo: *${currentShareData.title}*\n\n${currentShareData.url}`;
            const text = encodeURIComponent(message);
            window.open(`https://wa.me/?text=${text}`, '_blank');
            closeShareModal();
        }

        function shareToFacebook() {
            const url = encodeURIComponent(currentShareData.url);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
            closeShareModal();
        }

        function shareToTwitter() {
            const text = encodeURIComponent(currentShareData.title);
            const url = encodeURIComponent(currentShareData.url);
            window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank', 'width=600,height=400');
            closeShareModal();
        }

        function shareToTelegram() {
            const message = `Check out this photo: ${currentShareData.title}`;
            const text = encodeURIComponent(message);
            window.open(`https://t.me/share/url?url=${encodeURIComponent(currentShareData.url)}&text=${text}`, '_blank');
            closeShareModal();
        }

        function showNotification(message) {
            const toast = document.createElement('div');
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                bottom: 2rem;
                right: 2rem;
                background: #00bcd4;
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 188, 212, 0.3);
                z-index: 99999;
                animation: slideIn 0.3s ease;
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        // Close modal on background click
        document.getElementById('shareModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeShareModal();
            }
        });

        // Download photo from modal grid
        function downloadPhotoFromModal(url, filename) {
            // Download original file
            fetch(url)
                .then(response => response.blob())
                .then(blob => {
                    const blobUrl = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = blobUrl;
                    link.download = filename + '.jpg';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    window.URL.revokeObjectURL(blobUrl);
                    
                    // Show elegant notification
                    showDownloadNotification();
                })
                .catch(error => {
                    console.error('Download error:', error);
                    // Fallback to direct download
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename + '.jpg';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showDownloadNotification();
                });
        }
        
        // Elegant Download Notification
        function showDownloadNotification() {
            const notification = document.createElement('div');
            notification.innerHTML = `
                <div style="display: flex; align-items: flex-start; gap: 1rem; position: relative;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #00bcd4, #0097a7); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; flex-shrink: 0;">
                        <i class="fas fa-download"></i>
                    </div>
                    <div style="flex: 1; padding-right: 1.5rem;">
                        <div style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.25rem; color: #1a1a1a;">
                            Download Started
                        </div>
                        <div style="font-size: 0.9rem; color: #666; line-height: 1.5;">
                            Thank you for appreciating our gallery. Your download will begin shortly.
                        </div>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" style="position: absolute; top: -0.5rem; right: -0.5rem; width: 28px; height: 28px; border-radius: 50%; background: rgba(0, 0, 0, 0.1); border: none; color: #666; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; font-size: 1rem;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            // Check if mobile
            const isMobile = window.innerWidth <= 768;
            
            notification.className = 'download-notification';
            notification.style.cssText = `
                position: fixed;
                ${isMobile ? 'top: 1rem; right: 1rem; left: 1rem;' : 'top: 2rem; right: 2rem;'}
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                color: #1a1a1a;
                padding: 1.5rem;
                border-radius: 16px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(0, 188, 212, 0.2);
                z-index: 999999;
                animation: slideDownNotifIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
                ${isMobile ? 'max-width: calc(100% - 2rem);' : 'max-width: 400px;'}
                border: 2px solid rgba(0, 188, 212, 0.3);
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 4 seconds
            setTimeout(() => {
                notification.style.animation = 'slideUpNotifOut 0.3s ease-out';
                setTimeout(() => {
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 4000);
        }
        
        // Add download notification animations
        const downloadNotifStyle = document.createElement('style');
        downloadNotifStyle.textContent = `
            @keyframes slideDownNotifIn {
                from {
                    transform: translateY(-100px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideUpNotifOut {
                from {
                    transform: translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateY(-100px);
                    opacity: 0;
                }
            }
            
            .download-notification button:hover {
                background: rgba(255, 0, 0, 0.1) !important;
                color: #ff0000 !important;
                transform: scale(1.1);
            }
            
            @media (max-width: 768px) {
                .download-notification {
                    top: 1rem !important;
                    right: 1rem !important;
                    left: 1rem !important;
                    max-width: calc(100% - 2rem) !important;
                }
                
                .download-notification > div {
                    gap: 0.75rem !important;
                }
                
                .download-notification > div > div:first-child {
                    width: 40px !important;
                    height: 40px !important;
                    font-size: 1.2rem !important;
                }
                
                .download-notification > div > div:nth-child(2) > div:first-child {
                    font-size: 1rem !important;
                }
                
                .download-notification > div > div:nth-child(2) > div:last-child {
                    font-size: 0.85rem !important;
                }
            }
        `;
        document.head.appendChild(downloadNotifStyle);

        function prevPhoto() {
            if (currentPhotoIndex > 0) {
                openPhotoViewer(currentPhotoIndex - 1);
            } else {
                openPhotoViewer(currentPhotos.length - 1);
            }
        }

        function nextPhoto() {
            if (currentPhotoIndex < currentPhotos.length - 1) {
                openPhotoViewer(currentPhotoIndex + 1);
            } else {
                openPhotoViewer(0);
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const photoViewer = document.getElementById('photoViewerModal');
            if (photoViewer.classList.contains('active')) {
                if (e.key === 'ArrowLeft') prevPhoto();
                if (e.key === 'ArrowRight') nextPhoto();
                if (e.key === 'Escape') closePhotoViewer();
                if (e.key === '+' || e.key === '=') zoomInPhoto();
                if (e.key === '-') zoomOutPhoto();
                if (e.key === '0') resetZoomPhoto();
                if (e.key === 'r' || e.key === 'R') rotatePhoto();
            }
            
            const galleryModal = document.getElementById('galleryModal');
            if (galleryModal.classList.contains('active') && e.key === 'Escape') {
                closeGalleryModal();
            }
        });

        // Dropdown toggle with animation
        function toggleDropdown(type) {
            const categoryDropdown = document.getElementById('categoryDropdownMenu');
            const categoryButton = document.getElementById('categoryDropdown');
            const sortDropdown = document.getElementById('sortDropdownMenu');
            const sortButton = document.getElementById('sortDropdown');
            const interactionDropdown = document.getElementById('interactionDropdownMenu');
            const interactionButton = document.getElementById('interactionDropdown');
            
            // Check if the clicked dropdown is currently open
            let isCurrentlyOpen = false;
            let currentDropdown = null;
            let currentButton = null;
            
            if (type === 'category') {
                isCurrentlyOpen = categoryButton.classList.contains('active');
                currentDropdown = categoryDropdown;
                currentButton = categoryButton;
            } else if (type === 'sort') {
                isCurrentlyOpen = sortButton.classList.contains('active');
                currentDropdown = sortDropdown;
                currentButton = sortButton;
            } else if (type === 'interaction' && interactionButton && interactionDropdown) {
                isCurrentlyOpen = interactionButton.classList.contains('active');
                currentDropdown = interactionDropdown;
                currentButton = interactionButton;
            }
            
            // Function to close dropdown with animation
            function closeDropdown(dropdown, button) {
                if (dropdown && dropdown.classList.contains('show')) {
                    dropdown.classList.add('closing');
                    button.classList.remove('active');
                    
                    setTimeout(() => {
                        dropdown.classList.remove('show', 'closing');
                    }, 400); // Match animation duration
                }
            }
            
            // Close all other dropdowns with animation
            if (type !== 'category') closeDropdown(categoryDropdown, categoryButton);
            if (type !== 'sort') closeDropdown(sortDropdown, sortButton);
            if (type !== 'interaction' && interactionDropdown && interactionButton) closeDropdown(interactionDropdown, interactionButton);
            
            // If the clicked dropdown was open, close it with animation
            if (isCurrentlyOpen && currentDropdown && currentButton) {
                closeDropdown(currentDropdown, currentButton);
            } 
            // If it was closed, open it
            else if (currentDropdown && currentButton) {
                currentDropdown.classList.remove('closing');
                currentDropdown.classList.add('show');
                currentButton.classList.add('active');
            }
        }

        // Helper function to close dropdown with animation
        function closeDropdownWithAnimation(dropdown, button) {
            dropdown.classList.add('closing');
            button.classList.remove('active');
            
            setTimeout(() => {
                dropdown.classList.remove('show', 'closing');
            }, 400);
        }

        // Select functions
        function selectCategory(value, text) {
            document.getElementById('selectedCategory').value = value;
            document.getElementById('selectedCategoryText').textContent = text;
            closeDropdownWithAnimation(
                document.getElementById('categoryDropdownMenu'),
                document.getElementById('categoryDropdown')
            );
            
            // Submit form immediately to get filtered results from server
            document.getElementById('filterForm').submit();
        }

        function selectSort(value, text) {
            document.getElementById('selectedSort').value = value;
            document.getElementById('selectedSortText').textContent = text;
            closeDropdownWithAnimation(
                document.getElementById('sortDropdownMenu'),
                document.getElementById('sortDropdown')
            );
            
            // Submit form immediately to get sorted results from server
            document.getElementById('filterForm').submit();
        }
        
        function selectInteraction(value, text) {
            const interactionInput = document.getElementById('selectedInteraction');
            const interactionText = document.getElementById('selectedInteractionText');
            if (interactionInput) {
                interactionInput.value = value;
            }
            if (interactionText) {
                interactionText.textContent = text;
            }
            const interactionDropdown = document.getElementById('interactionDropdownMenu');
            const interactionButton = document.getElementById('interactionDropdown');
            if (interactionDropdown && interactionButton) {
                closeDropdownWithAnimation(interactionDropdown, interactionButton);
            }
            document.getElementById('filterForm').submit();
        }

        // Real-time Search Functionality
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearch');
        
        // Debounce function for performance
        function debounce(func, delay) {
            return function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(func, delay);
            };
        }
        
        // Real-time search with filter/sort integration - SUPPORTS BOTH SECTIONS
        function performSearch() {
            const searchTerm = searchInput.value.trim().toLowerCase();
            
            // Get BOTH highlight cards (.gallery-card) and standard cards (.standard-card)
            const highlightCards = document.querySelectorAll('.gallery-card');
            const standardCards = document.querySelectorAll('.standard-card');
            const allCards = [...highlightCards, ...standardCards];
            
            let visibleCount = 0;
            
            // Get current filter values (category and sort only)
            const selectedCategory = document.getElementById('selectedCategory').value;
            const selectedSort = document.getElementById('selectedSort').value;
            
            allCards.forEach(card => {
                // Try both .gallery-title (highlight) and .standard-card-title (standard grid)
                const titleElement = card.querySelector('.gallery-title') || card.querySelector('.standard-card-title');
                const title = titleElement?.textContent.trim().toLowerCase() || '';
                
                // Get card's category ID for exact matching
                const cardCategoryBadge = card.querySelector('.gallery-category-badge, .category-badge');
                let cardCategoryId = '';
                
                // Extract category ID from data attribute if available
                const galleryId = card.getAttribute('data-gallery-id');
                if (galleryId && cardCategoryBadge) {
                    // We'll match by text for now, but exact ID matching would be better
                    cardCategoryId = cardCategoryBadge.textContent.trim();
                }
                
                // Check search match - case insensitive using kolom 'nama'
                const searchMatch = !searchTerm || title.includes(searchTerm);
                
                // Check category match (if filter is applied)
                let categoryMatch = true;
                if (selectedCategory && cardCategoryBadge) {
                    // For more accurate filtering, we check if the category name matches
                    const categoryText = cardCategoryBadge.textContent.trim();
                    const selectedCategoryText = document.getElementById('selectedCategoryText').textContent.trim();
                    categoryMatch = categoryText === selectedCategoryText || !selectedCategory;
                } else if (!selectedCategory) {
                    categoryMatch = true;
                } else {
                    categoryMatch = false;
                }
                
                // Show/hide card based on all conditions (search + category)
                if (searchMatch && categoryMatch) {
                    card.style.display = '';
                    card.style.animation = 'fadeInUp 0.4s ease forwards';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide "no results" message
            updateNoResultsMessage(visibleCount, searchTerm);
        }
        
        // Update or create no results message
        function updateNoResultsMessage(count, searchTerm) {
            const highlightSection = document.querySelector('.highlight-section');
            const standardSection = document.querySelector('.standard-section');
            let noResultsDiv = document.getElementById('noSearchResults');
            
            if (count === 0 && searchTerm) {
                if (!noResultsDiv) {
                    noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'noSearchResults';
                    noResultsDiv.className = 'no-results-message';
                    noResultsDiv.innerHTML = `
                        <i class="fas fa-search" style="font-size: 4rem; color: rgba(0, 188, 212, 0.3); margin-bottom: 1rem;"></i>
                        <h3 style="color: var(--light); margin-bottom: 0.5rem;">No galleries found</h3>
                        <p style="color: rgba(255, 255, 255, 0.6);">Try adjusting your search term or filters</p>
                    `;
                    noResultsDiv.style.textAlign = 'center';
                    noResultsDiv.style.padding = '4rem 2rem';
                    noResultsDiv.style.animation = 'fadeInUp 0.4s ease forwards';
                    
                    if (standardSection) {
                        standardSection.appendChild(noResultsDiv);
                    } else if (highlightSection) {
                        highlightSection.appendChild(noResultsDiv);
                    }
                }
            } else if (noResultsDiv) {
                noResultsDiv.remove();
            }
        }
        
        // Search input event listener with instant debounce (100ms)
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function() {
                const value = searchInput.value.trim();
                
                // Show/hide clear button
                if (value) {
                    clearSearchBtn.style.display = 'flex';
                    clearSearchBtn.style.animation = 'fadeIn 0.3s ease';
                } else {
                    clearSearchBtn.style.display = 'none';
                }
                
                // Perform search - instant, case insensitive search by nama/title
                performSearch();
            }, 100));
            
            // Enter key to apply all filters
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('filterForm').submit();
                }
            });
        }
        
        // Clear search button
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearSearchBtn.style.display = 'none';
                performSearch();
                searchInput.focus();
            });
        }
        
        // Initial search on page load (if search term exists)
        document.addEventListener('DOMContentLoaded', function() {
            if (searchInput && searchInput.value.trim()) {
                clearSearchBtn.style.display = 'flex';
                performSearch();
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const categoryDropdown = document.getElementById('categoryDropdownMenu');
            const categoryButton = document.getElementById('categoryDropdown');
            const sortDropdown = document.getElementById('sortDropdownMenu');
            const sortButton = document.getElementById('sortDropdown');
            const roleDropdown = document.getElementById('roleDropdownMenu');
            const roleButton = document.getElementById('roleDropdown');
            const interactionDropdown = document.getElementById('interactionDropdownMenu');
            const interactionButton = document.getElementById('interactionDropdown');
            
            if (!categoryButton.contains(e.target) && !categoryDropdown.contains(e.target)) {
                if (categoryDropdown.classList.contains('show')) {
                    closeDropdownWithAnimation(categoryDropdown, categoryButton);
                }
            }
            
            if (!sortButton.contains(e.target) && !sortDropdown.contains(e.target)) {
                if (sortDropdown.classList.contains('show')) {
                    closeDropdownWithAnimation(sortDropdown, sortButton);
                }
            }
            
            if (!roleButton.contains(e.target) && !roleDropdown.contains(e.target)) {
                if (roleDropdown.classList.contains('show')) {
                    closeDropdownWithAnimation(roleDropdown, roleButton);
                }
            }
            
            if (interactionButton && interactionDropdown && !interactionButton.contains(e.target) && !interactionDropdown.contains(e.target)) {
                if (interactionDropdown.classList.contains('show')) {
                    closeDropdownWithAnimation(interactionDropdown, interactionButton);
                }
            }
        });

        // Search animation trigger
        function triggerSearchAnimation(event) {
            // Add searching class to button
            const btn = document.getElementById('searchBtn');
            btn.classList.add('searching');
            
            // Get button position
            const btnRect = btn.getBoundingClientRect();
            const btnCenterX = btnRect.left + btnRect.width / 2;
            const btnCenterY = btnRect.top + btnRect.height / 2;
            
            // Get overlay and icon
            const overlay = document.getElementById('searchAnimationOverlay');
            const icon = overlay.querySelector('.search-animation-icon');
            
            // Set icon position to button position
            icon.style.left = btnCenterX + 'px';
            icon.style.top = btnCenterY + 'px';
            
            // Show overlay and start animation
            overlay.classList.add('active');
            icon.classList.add('animate');
            
            // Clean up after animation
            setTimeout(() => {
                overlay.classList.remove('active');
                icon.classList.remove('animate');
            }, 1800);
            
            // Form will submit naturally after this function
        }

        // Gallery card mouse tracking for spotlight effect
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.gallery-card');
            const body = document.body;
            let hoverTimeout;
            
            cards.forEach(card => {
                card.addEventListener('mousemove', function(e) {
                    const rect = card.getBoundingClientRect();
                    const x = ((e.clientX - rect.left) / rect.width) * 100;
                    const y = ((e.clientY - rect.top) / rect.height) * 100;
                    
                    card.style.setProperty('--mouse-x', x + '%');
                    card.style.setProperty('--mouse-y', y + '%');
                });

                // Add dark mode on hover
                card.addEventListener('mouseenter', function() {
                    clearTimeout(hoverTimeout);
                    body.classList.add('dark-mode');
                });

                card.addEventListener('mouseleave', function() {
                    hoverTimeout = setTimeout(() => {
                        // Check if no card is being hovered
                        const anyHovered = Array.from(cards).some(c => c.matches(':hover'));
                        if (!anyHovered) {
                            body.classList.remove('dark-mode');
                        }
                    }, 100);
                });
            });
        });

        // Auto-open gallery modal if 'open' or 'gallery' parameter is present in URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const openGalleryId = urlParams.get('open') || urlParams.get('gallery');
            
            if (openGalleryId) {
                console.log('Auto-opening gallery modal for ID:', openGalleryId);
                
                // Small delay to ensure page is fully loaded
                setTimeout(() => {
                    openGalleryModal(openGalleryId);
                    
                    // Remove the parameter from URL without page reload
                    const newUrl = window.location.pathname + window.location.search
                        .replace(/[?&](open|gallery)=\d+/, '')
                        .replace(/^&/, '?')
                        .replace(/^\?$/, '');
                    window.history.replaceState({}, '', newUrl || window.location.pathname);
                }, 500);
            }
        });
        
        // Navbar scroll effect - Same as Home
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const scrollY = window.scrollY;
            
            if (scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Auto-open photo from URL parameter
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const photoId = urlParams.get('photo');
            
            if (photoId) {
                @if($sharedPhoto && $sharedGallery)
                    // We have the photo data from backend
                    const photoData = {
                        id: {{ $sharedPhoto->id }},
                        judul: "{{ addslashes($sharedPhoto->judul) }}",
                        file_url: "{{ $sharedPhoto->image_url ?? asset('storage/' . $sharedPhoto->foto) }}",
                        uploader_name: "{{ $sharedPhoto->uploader_name }}",
                        deskripsi: "{{ addslashes($sharedPhoto->deskripsi ?? '') }}",
                        gallery_id: {{ $sharedPhoto->gallery_id }}
                    };
                    
                    const galleryPhotos = {!! json_encode($sharedGallery->fotos->map(function($foto) {
                        return [
                            'id' => $foto->id,
                            'judul' => $foto->judul,
                            'file_url' => $foto->image_url ?? asset('storage/' . $foto->foto),
                            'uploader_name' => $foto->uploader_name,
                            'deskripsi' => $foto->deskripsi ?? ''
                        ];
                    })) !!};
                    
                    // Find the gallery card and click it to open modal
                    setTimeout(() => {
                        const galleryCard = document.querySelector(`[data-gallery-id="${photoData.gallery_id}"]`);
                        if (galleryCard) {
                            // Simulate click to open gallery modal
                            galleryCard.click();
                            
                            // Wait for modal to open, then open the specific photo
                            setTimeout(() => {
                                // Find the photo index in the gallery
                                const photoIndex = galleryPhotos.findIndex(p => p.id == photoData.id);
                                if (photoIndex !== -1) {
                                    openPhotoViewer(photoIndex);
                                }
                                
                                // Remove photo parameter from URL without page reload
                                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                                window.history.replaceState({path: newUrl}, '', newUrl);
                            }, 500);
                        }
                    }, 800);
                @else
                    // Fallback: Try to fetch photo data via API if needed
                    console.log('Photo ID from URL:', photoId);
                @endif
            }
        });

        // Mobile Navbar Auto-Close - Same as Home
        const navbar = document.getElementById('navbarNav');
        const navbarToggler = document.querySelector('.navbar-toggler');
        
        if (navbar && navbarToggler) {
            // Close navbar when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsideNavbar = navbar.contains(event.target);
                const isClickOnToggler = navbarToggler.contains(event.target);
                
                if (!isClickInsideNavbar && !isClickOnToggler && navbar.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbar, {
                        toggle: false
                    });
                    bsCollapse.hide();
                }
            });
            
            // Close navbar when clicking on menu items
            const navLinks = navbar.querySelectorAll('.nav-link');
            navLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    if (navbar.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbar, {
                            toggle: false
                        });
                        bsCollapse.hide();
                    }
                });
            });
        }

        // ========================================
        // MOBILE TAP SUPPORT FOR HIGHLIGHT SECTION
        // ========================================
        document.addEventListener('DOMContentLoaded', function() {
            const highlightGrid = document.getElementById('highlightGrid');
            
            if (!highlightGrid) return; // Exit if no highlight grid
            
            // Detect mobile/touch device
            const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
            
            if (isTouchDevice) {
                const highlightCards = highlightGrid.querySelectorAll('.gallery-card');
                
                highlightCards.forEach(card => {
                    // Prevent default click to allow custom handling
                    card.addEventListener('touchstart', function(e) {
                        // If card is already active and clicked again, open modal
                        if (this.classList.contains('active')) {
                            return; // Let onclick handler open modal
                        }
                        
                        // Otherwise, activate card and prevent modal opening
                        e.stopPropagation();
                        
                        // Remove active from all cards
                        highlightCards.forEach(c => c.classList.remove('active'));
                        
                        // Add active to this card
                        this.classList.add('active');
                    }, { passive: true });
                });
                
                // Remove active state when tapping outside
                document.addEventListener('touchstart', function(e) {
                    if (!e.target.closest('#highlightGrid .gallery-card')) {
                        highlightCards.forEach(c => c.classList.remove('active'));
                    }
                }, { passive: true });
                
                console.log('✅ Mobile tap support initialized for highlight section');
            }
        });

        // Performance: Lazy load images for standard section
        document.addEventListener('DOMContentLoaded', function() {
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            if (img.dataset.src) {
                                img.src = img.dataset.src;
                                img.removeAttribute('data-src');
                            }
                            observer.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '50px'
                });

                document.querySelectorAll('.standard-card-image img[loading="lazy"]').forEach(img => {
                    imageObserver.observe(img);
                });

                console.log('✅ Lazy loading initialized for standard section');
            }
        });

        // ========================================
        // INTERACTIVE BUTTONS (LIKE, SHARE, BOOKMARK, COMMENT)
        // ========================================
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🎯 Initializing interactive gallery buttons...');
            
            // Store user interactions in localStorage
            const getInteractions = () => {
                const stored = localStorage.getItem('galleryInteractions');
                return stored ? JSON.parse(stored) : {};
            };
            
            const saveInteractions = (interactions) => {
                localStorage.setItem('galleryInteractions', JSON.stringify(interactions));
            };
            
            const updateButtonState = (button, action, isActive) => {
                if (isActive) {
                    // Add the action class for styling
                    button.classList.add(action);
                    console.log(`✨ Added class "${action}" to button`, button);
                    
                    // Change icon from outline (far) to solid (fas) for like and bookmark
                    const icon = button.querySelector('i.fa-heart, i.fa-star');
                    if (icon && (action === 'liked' || action === 'bookmarked')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        
                        // Add pulse animation for visual feedback
                        icon.style.animation = 'none';
                        setTimeout(() => {
                            icon.style.animation = 'iconPop 0.3s ease, heartPulse 0.6s ease';
                        }, 10);
                        
                        console.log(`🔄 Changed icon to solid (fas) for ${action}`, icon);
                    }
                } else {
                    button.classList.remove(action);
                    console.log(`❌ Removed class "${action}" from button`, button);
                    
                    // Change icon from solid (fas) back to outline (far) for like and bookmark
                    const icon = button.querySelector('i.fa-heart, i.fa-star');
                    if (icon && (action === 'liked' || action === 'bookmarked')) {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        
                        // Reset animation
                        icon.style.animation = 'none';
                        
                        console.log(`🔄 Changed icon back to outline (far) for ${action}`, icon);
                    }
                }
            };
            
            const incrementCount = (button, action) => {
                const countElement = button.querySelector('span:not(.interaction-label):not(.eye-ripple)');
                if (countElement) {
                    let text = countElement.textContent.trim();
                    let currentCount = parseInt(text.match(/\d+/)?.[0] || '0');
                    let newCount = currentCount + 1;
                    
                    // Update the text while preserving the label
                    if (button.classList.contains('gallery-meta-item')) {
                        // For meta items: "5 Likes" format
                        countElement.textContent = text.replace(/\d+/, newCount);
                    } else if (button.classList.contains('interaction-item')) {
                        // For interaction items: separate count element
                        const interactionCount = button.querySelector('.interaction-count');
                        if (interactionCount) {
                            interactionCount.textContent = newCount;
                        }
                    } else {
                        // For standard-card-meta: just number
                        countElement.textContent = text.replace(/\d+/, newCount);
                    }
                }
            };
            
            const decrementCount = (button, action) => {
                const countElement = button.querySelector('span:not(.interaction-label):not(.eye-ripple)');
                if (countElement) {
                    let text = countElement.textContent.trim();
                    let currentCount = parseInt(text.match(/\d+/)?.[0] || '0');
                    let newCount = Math.max(0, currentCount - 1);
                    
                    // Update the text while preserving the label
                    if (button.classList.contains('gallery-meta-item')) {
                        countElement.textContent = text.replace(/\d+/, newCount);
                    } else if (button.classList.contains('interaction-item')) {
                        const interactionCount = button.querySelector('.interaction-count');
                        if (interactionCount) {
                            interactionCount.textContent = newCount;
                        }
                    } else {
                        countElement.textContent = text.replace(/\d+/, newCount);
                    }
                }
            };
            
            // Login Alert Functions
            window.showLoginAlert = function() {
                const overlay = document.getElementById('loginAlertOverlay');
                if (overlay) {
                    overlay.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            };
            
            window.closeLoginAlert = function() {
                const overlay = document.getElementById('loginAlertOverlay');
                if (overlay) {
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            };
            
            window.goToLogin = function() {
                window.location.href = '{{ route("login") }}';
            };
            
            // Close alert when clicking overlay
            document.getElementById('loginAlertOverlay')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeLoginAlert();
                }
            });
            
            // Share Gallery Functions
            let currentShareUrl = '';
            let currentShareTitle = '';
            let currentShareGalleryId = '';
            
            // Track share function
            async function trackShare(galleryId, platform) {
                if (!isUserAuthenticated()) {
                    console.log('⚠️ User not authenticated, skip tracking share');
                    return;
                }
                
                try {
                    const response = await fetch('/api/share/track', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            gallery_id: galleryId,
                            platform: platform
                        })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        console.log(`✅ Share tracked: ${platform} for gallery ${galleryId}, total shares: ${data.shares_count}`);
                        
                        // Update share count in UI if visible
                        updateShareCount(galleryId, data.shares_count);
                    }
                } catch (error) {
                    console.error('❌ Failed to track share:', error);
                }
            }
            
            // Update share count in UI
            function updateShareCount(galleryId, shareCount) {
                const shareButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="share"], .gallery-share-btn[data-gallery-id="${galleryId}"]`);
                shareButtons.forEach(btn => {
                    const countSpan = btn.querySelector('span');
                    if (countSpan) {
                        countSpan.textContent = shareCount;
                    }
                });
            }
            
            window.openShareGalleryModal = function(galleryId, galleryTitle) {
                const modal = document.getElementById('shareGalleryModal');
                const titleEl = document.getElementById('shareGalleryTitle');
                const linkEl = document.getElementById('shareGalleryLink');
                
                // Generate URL with gallery parameter for auto-open
                const baseUrl = window.location.origin + window.location.pathname;
                const shareUrl = `${baseUrl}?gallery=${galleryId}`;
                
                currentShareUrl = shareUrl;
                currentShareTitle = galleryTitle;
                currentShareGalleryId = galleryId;
                
                titleEl.textContent = galleryTitle;
                linkEl.value = shareUrl;
                
                modal.classList.add('active');
            };
            
            window.closeShareGalleryModal = function() {
                const modal = document.getElementById('shareGalleryModal');
                modal.classList.remove('active');
            };
            
            window.copyGalleryShareLink = function() {
                const linkInput = document.getElementById('shareGalleryLink');
                const copyBtn = document.querySelector('.share-copy-btn');
                
                linkInput.select();
                
                // Use modern clipboard API
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(linkInput.value).then(() => {
                        const originalHTML = copyBtn.innerHTML;
                        copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                        copyBtn.classList.add('copied');
                        
                        setTimeout(() => {
                            copyBtn.innerHTML = originalHTML;
                            copyBtn.classList.remove('copied');
                        }, 2000);
                        
                        // Track copy action
                        trackShare(currentShareGalleryId, 'copy');
                        
                        showNotification('Link copied to clipboard!');
                    }).catch(() => {
                        // Fallback
                        document.execCommand('copy');
                        showNotification('Link copied to clipboard!');
                    });
                } else {
                    // Fallback for older browsers
                    document.execCommand('copy');
                    
                    const originalHTML = copyBtn.innerHTML;
                    copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                    copyBtn.classList.add('copied');
                    
                    setTimeout(() => {
                        copyBtn.innerHTML = originalHTML;
                        copyBtn.classList.remove('copied');
                    }, 2000);
                    
                    // Track copy action (fallback)
                    trackShare(currentShareGalleryId, 'copy');
                    
                    showNotification('Link copied to clipboard!');
                }
            };
            
            window.shareGalleryToWhatsApp = function() {
                const text = encodeURIComponent(`Check out this gallery: ${currentShareTitle}\n${currentShareUrl}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
                
                // Track WhatsApp share
                trackShare(currentShareGalleryId, 'whatsapp');
                
                showNotification('Shared to WhatsApp!');
            };
            
            window.shareGalleryToFacebook = function() {
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentShareUrl)}`, '_blank');
                
                // Track Facebook share
                trackShare(currentShareGalleryId, 'facebook');
                
                showNotification('Shared to Facebook!');
            };
            
            window.shareGalleryToTwitter = function() {
                const text = encodeURIComponent(`Check out this gallery: ${currentShareTitle}`);
                window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(currentShareUrl)}&text=${text}`, '_blank');
                
                // Track Twitter share
                trackShare(currentShareGalleryId, 'twitter');
                
                showNotification('Shared to Twitter!');
            };
            
            window.shareGalleryToTelegram = function() {
                const text = encodeURIComponent(`Check out this gallery: ${currentShareTitle}\n${currentShareUrl}`);
                window.open(`https://t.me/share/url?url=${encodeURIComponent(currentShareUrl)}&text=${text}`, '_blank');
                
                // Track Telegram share
                trackShare(currentShareGalleryId, 'telegram');
                
                showNotification('Shared to Telegram!');
            };
            
            // Show Notification Function
            window.showNotification = function(message) {
                // Create notification element
                const notification = document.createElement('div');
                notification.textContent = message;
                
                // Check if mobile
                const isMobile = window.innerWidth <= 768;
                
                notification.style.cssText = `
                    position: fixed;
                    ${isMobile ? 'top: 20px; left: 50%; transform: translateX(-50%);' : 'top: 20px; right: 20px;'}
                    background: linear-gradient(135deg, #00bcd4, #0097a7);
                    color: white;
                    padding: 1rem 1.5rem;
                    border-radius: 10px;
                    font-weight: 600;
                    box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
                    z-index: 999999;
                    animation: slideInNotif 0.3s ease-out;
                    white-space: nowrap;
                `;
                
                document.body.appendChild(notification);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.animation = 'slideOutNotif 0.3s ease-out';
                    setTimeout(() => {
                        if (notification.parentNode) {
                            document.body.removeChild(notification);
                        }
                    }, 300);
                }, 3000);
            };
            
            // Close share modal when clicking outside
            document.getElementById('shareGalleryModal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeShareGalleryModal();
                }
            });
            
            // Handle all interaction buttons
            const handleInteraction = (e) => {
                e.preventDefault(); // Prevent default
                
                const button = e.currentTarget;
                const galleryId = button.dataset.galleryId;
                const action = button.dataset.action;
                
                console.log('🔄 Interaction:', { action, galleryId, isAuthenticated: IS_AUTHENTICATED });
                
                // Handle share action - open share modal
                if (action === 'share') {
                    // Get gallery title from card
                    const card = button.closest('.gallery-card, .standard-card');
                    const titleEl = card?.querySelector('.gallery-title, .standard-card-title');
                    const galleryTitle = titleEl?.textContent?.trim() || 'Gallery';
                    
                    openShareGalleryModal(galleryId, galleryTitle);
                    return;
                }
                
                // For non-authenticated users, show login alert for interactive actions
                if (!IS_AUTHENTICATED && (action === 'like' || action === 'bookmark' || action === 'comment')) {
                    console.log('🚫 Guest user trying to interact, showing login alert for action:', action);
                    showLoginAlert();
                    e.stopPropagation();
                    return; // Stop execution
                }
                
                if (!galleryId || !action) return;
                
                e.stopPropagation();
                
                // For authenticated users, make API calls
                if (IS_AUTHENTICATED) {
                    // For comment action, show a temporary notification (since full comment system isn't implemented yet)
                    if (action === 'comment') {
                        // TODO: Implement proper comment modal or redirect to detailed view
                        console.log('Comment action for gallery:', galleryId);
                        showNotification('💬 Comment functionality coming soon!');
                        return; // Don't proceed with API call for comments yet
                    } else {
                        handleAuthenticatedInteraction(galleryId, action, button);
                    }
                } else {
                    // This should never be reached for like/bookmark/comment actions due to the guard above
                    // But keeping it for other potential actions like 'view' or 'share'
                    console.warn('⚠️ Unexpected guest interaction for action:', action);
                    if (action === 'share') {
                        handleGuestInteraction(galleryId, action, button);
                    } else {
                        showLoginAlert();
                    }
                }
            };
                        // Handle interactions for authenticated users (API calls)
            const handleAuthenticatedInteraction = async (galleryId, action, button) => {
                try {
                    // Show immediate visual feedback before API call
                    const currentState = button.classList.contains(action + 'd');
                    const newState = !currentState;
                    
                    // Apply immediate UI update for better UX
                    updateButtonState(button, action + 'd', newState);
                    
                    // Show success notification
                    if (action === 'like') {
                        showNotification(newState ? '❤️ Liked!' : '💔 Unliked');
                    } else if (action === 'bookmark') {
                        showNotification(newState ? '⭐ Bookmarked!' : '🗑️ Removed bookmark');
                    }
                    
                    // Get CSRF token with multiple fallbacks
                    let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (!csrfToken) {
                        csrfToken = document.querySelector('input[name="_token"]')?.value;
                    }
                    if (!csrfToken) {
                        console.warn('⚠️ CSRF token not found!');
                    }
                    
                    let endpoint = '';
                    let data = {
                        type: 'gallery',
                        id: parseInt(galleryId),
                        _token: csrfToken || ''
                    };
                    
                    switch (action) {
                        case 'like':
                            endpoint = '/api/interaction/like';
                            break;
                        case 'bookmark':
                            endpoint = '/api/interaction/bookmark';
                            break;
                        case 'share':
                            endpoint = '/api/interaction/share';
                            data.platform = 'web'; // Add platform for share
                            break;
                        default:
                            console.warn('Unknown action:', action);
                            return;
                    }
                    
                    // Try main endpoint first, fallback to test endpoint if needed
                    let testEndpoint = '';
                    if (action === 'like') {
                        testEndpoint = '/api/test/like';
                    } else if (action === 'bookmark') {
                        testEndpoint = '/api/test/bookmark';
                    }
                    
                    console.log('📡 Making API call:', endpoint, data);
                    console.log('🔐 Auth status check:', IS_AUTHENTICATED);
                    console.log('🎯 Current URL:', window.location.href);
                    
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': data._token,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(data)
                    });
                    
                    console.log('📡 Response status:', response.status);
                    console.log('📡 Response headers:', Object.fromEntries(response.headers.entries()));
                    
                    if (!response.ok) {
                        // Get error details
                        let errorText = '';
                        try {
                            const errorData = await response.json();
                            errorText = errorData.message || errorData.error || 'Unknown error';
                            console.error('❌ API Error Details:', errorData);
                        } catch (e) {
                            errorText = await response.text();
                            console.error('❌ API Error Text:', errorText);
                        }
                        
                        // Try test endpoint if main endpoint fails with auth error
                        if (response.status === 401 && testEndpoint) {
                            console.log('🔄 Retrying with test endpoint:', testEndpoint);
                            
                            const testResponse = await fetch(testEndpoint, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': data._token,
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify(data)
                            });
                            
                            if (testResponse.ok) {
                                // Use test response instead
                                const testResult = await testResponse.json();
                                console.log('✅ Test endpoint success:', testResult);
                                
                                // Process the successful test response
                                if (testResult.success) {
                                    let isActive = false;
                                    let count = 0;
                                    
                                    if (action === 'like') {
                                        isActive = testResult.liked;
                                        count = testResult.likes_count;
                                    } else if (action === 'bookmark') {
                                        isActive = testResult.bookmarked;
                                        count = testResult.bookmarks_count;
                                    }
                                    
                                    updateButtonState(button, action + 'd', isActive);
                                    updateCountFromAPI(button, count);
                                    syncButtons(galleryId, action, isActive);
                                    
                                    setTimeout(() => {
                                        refreshGalleryCount(galleryId);
                                    }, 500);
                                    
                                    console.log(`✅ ${action} updated via test endpoint: active=${isActive}, count=${count}`);
                                    return; // Exit successfully
                                }
                            }
                        }
                        
                        // Revert UI changes if API call fails
                        updateButtonState(button, action + 'd', currentState);
                        throw new Error(`HTTP ${response.status}: ${errorText}`);
                    }
                    
                    const result = await response.json();
                    console.log('✅ API response:', result);
                    
                    // Update UI based on API response (final state)
                    if (result.success) {
                        let isActive = false;
                        let count = 0;
                        
                        if (action === 'like') {
                            isActive = result.liked;
                            count = result.likes_count;
                        } else if (action === 'bookmark') {
                            isActive = result.bookmarked;
                            count = result.bookmarks_count;
                        } else if (action === 'share') {
                            isActive = result.shared;
                            count = result.shares_count;
                        }
                        
                        updateButtonState(button, action + 'd', isActive);
                        
                        // Update count from API response
                        updateCountFromAPI(button, count);
                        
                        // Sync all buttons for this gallery and action
                        syncButtons(galleryId, action, isActive);
                        
                        // Refresh count for this specific gallery to ensure accuracy
                        setTimeout(() => {
                            refreshGalleryCount(galleryId);
                        }, 500);
                        
                        console.log(`✅ ${action} updated: active=${isActive}, count=${count}`);
                    } else {
                        // Revert UI changes if API returns failure
                        updateButtonState(button, action + 'd', currentState);
                        console.warn('API returned success=false');
                    }
                    
                } catch (error) {
                    console.error('❌ API call failed:', error);
                    
                    // Show more specific error message
                    let errorMessage = '❌ Action failed. Please try again.';
                    if (error.message.includes('401')) {
                        errorMessage = '❌ Please login to perform this action.';
                    } else if (error.message.includes('403')) {
                        errorMessage = '❌ You are not authorized to perform this action.';
                    } else if (error.message.includes('500')) {
                        errorMessage = '❌ Server error. Please try again later.';
                    }
                    
                    showNotification(errorMessage);
                    
                    // Revert UI changes on error
                    const revertState = !button.classList.contains(action + 'd');
                    updateButtonState(button, action + 'd', revertState);
                }
            };
            
            // Handle interactions for guest users (localStorage)
            const handleGuestInteraction = (galleryId, action, button) => {
                // Get current interactions
                const interactions = getInteractions();
                if (!interactions[galleryId]) {
                    interactions[galleryId] = {};
                }
                
                // Toggle the action
                const isActive = !interactions[galleryId][action];
                interactions[galleryId][action] = isActive;
                
                // Update state
                updateButtonState(button, action + 'd', isActive);
                
                // Update count
                if (isActive) {
                    incrementCount(button, action);
                    console.log(`✅ Gallery ${galleryId} ${action}d`);
                } else {
                    decrementCount(button, action);
                    console.log(`❌ Gallery ${galleryId} un${action}d`);
                }
                
                // Save to localStorage
                saveInteractions(interactions);
                
                // Update all buttons for this gallery and action (sync between sections)
                syncButtons(galleryId, action, isActive);
            };
            
            // Update count from API response
            const updateCountFromAPI = (button, newCount) => {
                const countElement = button.querySelector('span:not(.interaction-label):not(.eye-ripple)');
                if (countElement) {
                    if (button.classList.contains('gallery-meta-item')) {
                        // For meta items: preserve label format
                        const text = countElement.textContent.trim();
                        countElement.textContent = text.replace(/\d+/, newCount);
                    } else if (button.classList.contains('interaction-item')) {
                        // For interaction items: separate count element
                        const interactionCount = button.querySelector('.interaction-count');
                        if (interactionCount) {
                            interactionCount.textContent = newCount;
                        }
                    } else {
                        // For standard-card-meta: just number
                        const text = countElement.textContent.trim();
                        countElement.textContent = text.replace(/\d+/, newCount);
                    }
                }
            };
            
            const syncButtons = (galleryId, action, isActive) => {
                const allButtons = document.querySelectorAll(
                    `.gallery-${action}-btn[data-gallery-id="${galleryId}"]`
                );
                
                allButtons.forEach(btn => {
                    // Only update if state is different to avoid unnecessary animations
                    const currentState = btn.classList.contains(action + 'd');
                    if (currentState !== isActive) {
                        updateButtonState(btn, action + 'd', isActive);
                    }
                });
            };
            
            // Initialize buttons with saved state
            const initializeButtons = async () => {
                if (IS_AUTHENTICATED) {
                    // For authenticated users, load state from database
                    await loadUserInteractionsFromDatabase();
                } else {
                    // For guest users, load from localStorage
                    const interactions = getInteractions();
                    
                    Object.keys(interactions).forEach(galleryId => {
                        const galleryInteractions = interactions[galleryId];
                        
                        Object.keys(galleryInteractions).forEach(action => {
                            if (galleryInteractions[action]) {
                                const buttons = document.querySelectorAll(
                                    `.gallery-${action}-btn[data-gallery-id="${galleryId}"]`
                                );
                                
                                buttons.forEach(btn => {
                                    updateButtonState(btn, action + 'd', true);
                                });
                            }
                        });
                    });
                }
            };
            
            // Load user interactions from database for authenticated users
            const loadUserInteractionsFromDatabase = async () => {
                try {
                    // Get all gallery IDs from the page
                    const galleryButtons = document.querySelectorAll('[data-gallery-id]');
                    const galleryIds = [...new Set(Array.from(galleryButtons).map(btn => btn.dataset.galleryId))];
                    
                    if (galleryIds.length === 0) return;
                    
                    // Prepare batch request
                    const items = galleryIds.map(id => ({ type: 'gallery', id: parseInt(id) }));
                    
                    console.log('📡 Loading user interactions for galleries:', galleryIds);
                    
                    const response = await fetch('/api/interaction/check-batch', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ items })
                    });
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const result = await response.json();
                    console.log('✅ User interactions loaded:', result);
                    
                    if (result.success && result.interactions) {
                        result.interactions.forEach(interaction => {
                            const galleryId = interaction.id.toString();
                            
                            // Update like buttons
                            if (interaction.liked) {
                                const likeButtons = document.querySelectorAll(
                                    `.gallery-like-btn[data-gallery-id="${galleryId}"]`
                                );
                                likeButtons.forEach(btn => {
                                    updateButtonState(btn, 'liked', true);
                                });
                            }
                            
                            // Update bookmark buttons
                            if (interaction.bookmarked) {
                                const bookmarkButtons = document.querySelectorAll(
                                    `.gallery-bookmark-btn[data-gallery-id="${galleryId}"]`
                                );
                                bookmarkButtons.forEach(btn => {
                                    updateButtonState(btn, 'bookmarked', true);
                                });
                            }
                        });
                    }
                    
                } catch (error) {
                    console.error('❌ Failed to load user interactions:', error);
                }
            };
            
            // Load latest counts from database for all galleries
            const loadLatestCounts = async () => {
                try {
                    // Get all gallery IDs from the page
                    const galleryButtons = document.querySelectorAll('[data-gallery-id]');
                    const galleryIds = [...new Set(Array.from(galleryButtons).map(btn => btn.dataset.galleryId))];
                    
                    if (galleryIds.length === 0) return;
                    
                    console.log('📡 Loading latest counts for galleries:', galleryIds);
                    
                    // Load counts for each gallery
                    for (const galleryId of galleryIds) {
                        try {
                            const response = await fetch(`/api/interaction/counts?type=gallery&id=${galleryId}`, {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });
                            
                            if (response.ok) {
                                const result = await response.json();
                                
                                // Update like counts
                                const likeButtons = document.querySelectorAll(
                                    `.gallery-like-btn[data-gallery-id="${galleryId}"]`
                                );
                                likeButtons.forEach(btn => {
                                    updateCountFromAPI(btn, result.likes_count || 0);
                                });
                                
                                // Update bookmark counts
                                const bookmarkButtons = document.querySelectorAll(
                                    `.gallery-bookmark-btn[data-gallery-id="${galleryId}"]`
                                );
                                bookmarkButtons.forEach(btn => {
                                    updateCountFromAPI(btn, result.bookmarks_count || 0);
                                });
                                
                                // Update share counts
                                const shareButtons = document.querySelectorAll(
                                    `.gallery-share-btn[data-gallery-id="${galleryId}"]`
                                );
                                shareButtons.forEach(btn => {
                                    updateCountFromAPI(btn, result.shares_count || 0);
                                });
                                
                                console.log(`✅ Updated counts for gallery ${galleryId}:`, {
                                    likes: result.likes_count,
                                    bookmarks: result.bookmarks_count,
                                    shares: result.shares_count
                                });
                            }
                        } catch (error) {
                            console.warn(`Failed to load counts for gallery ${galleryId}:`, error);
                        }
                    }
                    
                } catch (error) {
                    console.error('❌ Failed to load latest counts:', error);
                }
            };
            
            // Refresh count for specific gallery
            const refreshGalleryCount = async (galleryId) => {
                try {
                    const response = await fetch(`/api/interaction/counts?type=gallery&id=${galleryId}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    
                    if (response.ok) {
                        const result = await response.json();
                        
                        // Update like counts
                        const likeButtons = document.querySelectorAll(
                            `.gallery-like-btn[data-gallery-id="${galleryId}"]`
                        );
                        likeButtons.forEach(btn => {
                            updateCountFromAPI(btn, result.likes_count || 0);
                        });
                        
                        // Update bookmark counts
                        const bookmarkButtons = document.querySelectorAll(
                            `.gallery-bookmark-btn[data-gallery-id="${galleryId}"]`
                        );
                        bookmarkButtons.forEach(btn => {
                            updateCountFromAPI(btn, result.bookmarks_count || 0);
                        });
                        
                        // Update share counts
                        const shareButtons = document.querySelectorAll(
                            `.gallery-share-btn[data-gallery-id="${galleryId}"]`
                        );
                        shareButtons.forEach(btn => {
                            updateCountFromAPI(btn, result.shares_count || 0);
                        });
                        
                        console.log(`🔄 Refreshed counts for gallery ${galleryId}:`, {
                            likes: result.likes_count,
                            bookmarks: result.bookmarks_count,
                            shares: result.shares_count
                        });
                    }
                } catch (error) {
                    console.warn(`Failed to refresh counts for gallery ${galleryId}:`, error);
                }
            };
            
            // Attach event listeners to all interaction buttons
            const attachListeners = () => {
                const buttons = document.querySelectorAll(
                    '.gallery-like-btn, .gallery-share-btn, .gallery-bookmark-btn, .gallery-comment-btn'
                );
                
                buttons.forEach(button => {
                    button.addEventListener('click', handleInteraction);
                });
                
                console.log(`✅ Attached listeners to ${buttons.length} interaction buttons`);
            };
            
            // Initialize
            const initialize = async () => {
                await initializeButtons();
                attachListeners();
                
                // Load latest counts from database for all users
                await loadLatestCounts();
                
                console.log('✨ Interactive gallery buttons initialized successfully!');
                console.log('🔐 Authentication Status:', IS_AUTHENTICATED ? 'AUTHENTICATED' : 'GUEST');
                console.log('🎯 Current URL Path:', window.location.pathname);
            };
            
            // Test authentication status
            const testAuthStatus = async () => {
                try {
                    const response = await fetch('/api/interaction/counts?type=gallery&id=1', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    console.log('🧪 Auth test response status:', response.status);
                    
                    if (response.status === 401) {
                        console.warn('⚠️ User not authenticated on server side!');
                    } else if (response.ok) {
                        console.log('✅ User authentication confirmed');
                    }
                } catch (error) {
                    console.warn('⚠️ Auth test failed:', error);
                }
            };
            
            // Start initialization
            initialize();
            
            // Test auth status if authenticated
            if (IS_AUTHENTICATED) {
                testAuthStatus();
            }
            
            // Test bookmark button on first load
            setTimeout(() => {
                const testBookmark = document.querySelector('.gallery-bookmark-btn');
                if (testBookmark) {
                    console.log('🔖 Test bookmark button found:', testBookmark);
                    console.log('🔖 Has data-action:', testBookmark.dataset.action);
                    console.log('🔖 Has data-gallery-id:', testBookmark.dataset.galleryId);
                }
            }, 1000);
        });
    </script>
    
    <!-- Blur Overlay -->
    <div id="commentBlurOverlay" class="comment-blur-overlay"></div>

    <!-- Focused Gallery Container (Desktop) -->
    <div id="focusedGalleryContainer" class="focused-gallery-container">
        <div class="focused-gallery-card">
            <!-- Gallery content will be moved here dynamically -->
        </div>
    </div>

    <!-- Comments Panel (Desktop - Right Slide) -->
    <div id="commentsPanel" class="comments-panel">
        <div class="comments-header">
            <div class="gallery-info">
                <h6>Comment</h6>
            </div>
            <button class="btn btn-sm close-btn-modern" onclick="closeComments()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="comments-content">
            <div id="commentsList" class="comments-list">
                <!-- Comments will be loaded here -->
            </div>
        </div>
        
        <div class="comments-footer">
            <form id="addCommentForm">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="comment-input-group">
                    <textarea name="komentar" id="commentText" class="form-control comment-textarea" rows="3" placeholder="Write your comment..." required></textarea>
                    <button class="btn btn-primary comment-submit-btn" type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Comments Panel Mobile (Bottom Slide) -->
    <div id="commentsPanelMobile" class="comments-panel-mobile">
        <div class="mobile-handle"></div>
        
        <!-- Mobile Gallery Display -->
        <div class="mobile-gallery-display">
            <img id="mobileGalleryImage" src="" alt="" class="mobile-gallery-image">
        </div>
        
        <div class="mobile-comments-header">
            <div class="mobile-gallery-info">
                <h6 id="mobileGalleryTitle">Comment</h6>
            </div>
            <button class="btn btn-sm close-btn-modern" onclick="closeComments()">
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>
        
        <div class="mobile-comments-content">
            <div id="commentsListMobile" class="comments-list">
                <!-- Comments will be loaded here -->
            </div>
        </div>
        
        <div class="mobile-comments-footer">
            <form id="addCommentFormMobile">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="comment-input-group">
                    <textarea name="komentar" id="commentTextMobile" class="form-control comment-textarea" rows="3" placeholder="Write your comment..." required></textarea>
                    <button class="btn btn-primary comment-submit-btn" type="submit">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        /* Blur Overlay */
        .comment-blur-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            z-index: 9990;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .comment-blur-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Focused Gallery Container (Desktop) - ENLARGED */
        .focused-gallery-container {
            position: fixed;
            top: 50%;
            left: 25%;
            transform: translate(-50%, -50%);
            z-index: 9995;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            max-width: 500px;
            width: 90%;
        }

        .focused-gallery-container.active {
            opacity: 1;
            visibility: visible;
        }

        .focused-gallery-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 
                0 30px 60px rgba(0, 188, 212, 0.25),
                0 15px 35px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            overflow: hidden;
            transform: scale(0.85);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            background-clip: padding-box;
        }

        .focused-gallery-container.active .focused-gallery-card {
            transform: scale(1.05);
            border-color: rgba(0, 188, 212, 0.3);
        }

        .focused-gallery-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(0, 188, 212, 0.1) 0%, 
                rgba(0, 151, 167, 0.05) 50%, 
                rgba(0, 188, 212, 0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .focused-gallery-container.active .focused-gallery-card::before {
            opacity: 1;
        }

        /* Comments Panel Desktop - MINIMALIS ELEGAN */
        .comments-panel {
            position: fixed;
            top: 0;
            right: -50%;
            width: 50%;
            max-width: 800px;
            min-width: 500px;
            height: 100vh;
            background: rgba(15, 15, 20, 0.95);
            border-left: 2px solid rgba(0, 191, 255, 0.3);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        #commentsPanel.active {
            right: 0;
        }

        .comments-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0, 191, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(20, 20, 30, 0.95);
            color: white;
        }


        .gallery-info h6 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #00bfff;
            letter-spacing: 0.5px;
        }

        .close-btn-modern {
            background: rgba(139, 69, 69, 0.2) !important;
            border: 1px solid rgba(139, 69, 69, 0.4) !important;
            color: #8B4513 !important;
            transition: all 0.3s ease;
            border-radius: 10px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn-modern:hover {
            background: rgba(139, 69, 69, 0.3) !important;
            color: #A0522D !important;
            border-color: #8B4513 !important;
            transform: scale(1.05);
        }

        .gallery-info small {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 400;
        }

        .comments-content {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding-bottom: 110px;
            margin: 0;
        }

        .comments-list {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 20px 30px;
            background: rgba(10, 10, 15, 0.9);
            margin: 0;
            max-height: calc(100vh - 200px);
        }

        .comments-list::-webkit-scrollbar {
            width: 6px;
        }

        .comments-list::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }

        .comments-list::-webkit-scrollbar-thumb {
            background: rgba(0, 191, 255, 0.6);
            border-radius: 3px;
            transition: background 0.2s ease;
        }

        .comments-list::-webkit-scrollbar-thumb:hover {
            background: #00bfff;
        }

        .comments-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            padding: 25px 30px;
            border-top: 1px solid rgba(0, 191, 255, 0.2);
            background: rgba(20, 20, 30, 0.95);
            backdrop-filter: blur(10px);
            z-index: 10001;
            box-sizing: border-box;
        }


        .comment-input-group {
            display: flex;
            gap: 15px;
            align-items: end;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .comment-textarea {
            flex: 1;
            border-radius: 16px;
            border: 1px solid rgba(0, 191, 255, 0.3);
            padding: 16px 20px;
            resize: none;
            font-size: 1rem;
            background: rgba(10, 10, 15, 0.8);
            color: #ffffff !important;
            transition: border-color 0.2s ease;
            min-height: 60px;
            max-height: 120px;
            line-height: 1.5;
            margin: 0;
            box-sizing: border-box;
            width: 100%;
        }

        .comment-textarea::placeholder {
            color: rgba(0, 191, 255, 0.6) !important;
        }

        .comment-textarea:focus {
            outline: none;
            border-color: #00bfff;
            background: rgba(10, 10, 15, 0.9) !important;
        }

        .comment-submit-btn {
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            background: #00bfff !important;
            border: 1px solid #00bfff !important;
            color: white !important;
            transition: all 0.2s ease;
            font-size: 16px;
            flex-shrink: 0;
        }

        .comment-submit-btn:hover {
            background: #0099cc !important;
            border-color: #0099cc !important;
        }

        .comment-submit-btn:active {
            transform: scale(0.95);
        }

        /* Comments Panel Mobile - MINIMALIS ELEGAN */
        .comments-panel-mobile {
            position: fixed;
            bottom: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 15, 20, 0.95);
            border-radius: 0;
            box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            transition: bottom 0.3s ease;
            border-top: 2px solid rgba(0, 191, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .comments-panel-mobile.active {
            bottom: 0;
        }

        .mobile-handle {
            width: 40px;
            height: 4px;
            background: rgba(0, 191, 255, 0.6);
            border-radius: 2px;
            margin: 12px auto;
        }

        .mobile-gallery-display {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(0, 191, 255, 0.1);
        }

        .mobile-gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .mobile-comments-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(0, 191, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(20, 20, 30, 0.95);
            color: white;
        }


        .mobile-gallery-info h6 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #00bfff;
        }

        .mobile-comments-content {
            flex: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding-bottom: 110px;
            margin: 0;
        }

        .mobile-comments-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            padding: 20px 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(20, 20, 30, 0.95);
            backdrop-filter: blur(10px);
            z-index: 10001;
            box-sizing: border-box;
        }


        /* Comment Items - MINIMALIS ELEGAN */
        .comment-item {
            border: 1px solid rgba(0, 191, 255, 0.2);
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 12px;
            background: rgba(15, 15, 20, 0.8);
            transition: border-color 0.2s ease;
        }

        .comment-item:hover {
            border-color: rgba(0, 191, 255, 0.4);
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .comment-user {
            font-weight: 600;
            color: #00bfff !important;
            font-size: 0.9rem;
        }

        .comment-time {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6) !important;
            margin-left: 8px;
        }

        .comment-content {
            margin-bottom: 12px;
            line-height: 1.5;
            color: #ffffff !important;
            font-size: 0.9rem;
        }

        .comment-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .comment-like-btn {
            background: transparent;
            border: none;
            color: rgba(0, 191, 255, 0.8) !important;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 6px;
        }

        .comment-like-btn:hover {
            color: #ff6b6b !important;
            background: rgba(255, 107, 107, 0.1);
        }

        .comment-like-btn.liked {
            color: #ff6b6b !important;
            background: rgba(255, 107, 107, 0.15);
        }

        .comment-reply-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.7) !important;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 6px;
        }

        .comment-reply-btn:hover {
            color: #00bfff !important;
            border-color: rgba(0, 191, 255, 0.4);
        }

        .reply-form {
            margin-top: 12px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .reply-item {
            margin-left: 20px;
            margin-top: 8px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-left: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .comments-panel {
                display: none;
            }
            
            .focused-gallery-container {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .comments-panel-mobile {
                display: none;
            }
        }
    </style>
    
    <script>
        // Comment System Variables
        let currentPostId = null;
        let currentPostType = null;
        let currentGalleryCard = null;
        let isCommentsOpen = false;

        // Check if user is authenticated
        function isUserAuthenticated() {
            return IS_AUTHENTICATED;
        }

        // Use the global showLoginAlert function (defined earlier as window.showLoginAlert)

        // Toggle comments panel
        function toggleComments(postId, postType, buttonElement) {
            // Check authentication for comment viewing - public users must login first
            if (!IS_AUTHENTICATED) {
                console.log('🚫 Guest user trying to view comments, showing login alert');
                showLoginAlert();
                return;
            }

            if (isCommentsOpen && currentPostId === postId) {
                closeComments();
                return;
            }

            currentPostId = postId;
            currentPostType = postType;
            currentGalleryCard = buttonElement.closest('.gallery-card, .standard-card');
            
            // Comments panel will show static "Comment" title only
            
            // Determine if mobile or desktop
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile) {
                openMobileComments();
            } else {
                openDesktopComments();
            }
            
            // Load comments
            const targetContainer = isMobile ? 'commentsListMobile' : 'commentsList';
            loadComments(postId, postType, targetContainer);
            
            isCommentsOpen = true;
        }

        // Open desktop comments with focused gallery
        function openDesktopComments() {
            // Show blur overlay
            document.getElementById('commentBlurOverlay').classList.add('active');
            
            // Move gallery card to focused container
            if (currentGalleryCard) {
                const cardClone = currentGalleryCard.cloneNode(true);
                const focusedContainer = document.querySelector('.focused-gallery-card');
                focusedContainer.innerHTML = '';
                focusedContainer.appendChild(cardClone);
                
                // Remove interaction from cloned card
                const clonedButtons = cardClone.querySelectorAll('button, .gallery-meta-item');
                clonedButtons.forEach(btn => {
                    btn.style.pointerEvents = 'none';
                    btn.style.opacity = '0.7';
                });
            }
            
            // Show focused gallery and comments panel
            setTimeout(() => {
                document.getElementById('focusedGalleryContainer').classList.add('active');
                document.getElementById('commentsPanel').classList.add('active');
            }, 100);
        }

        // Open mobile comments
        function openMobileComments() {
            // Show blur overlay
            document.getElementById('commentBlurOverlay').classList.add('active');
            
            // Get gallery info for mobile display
            if (currentGalleryCard) {
                const galleryImage = currentGalleryCard.querySelector('img');
                const galleryTitle = currentGalleryCard.querySelector('.gallery-title');
                
                if (galleryImage) {
                    document.getElementById('mobileGalleryImage').src = galleryImage.src;
                }
                
                if (galleryTitle) {
                    document.getElementById('mobileGalleryTitle').textContent = galleryTitle.textContent;
                }
            }
            
            // Show mobile comments panel
            setTimeout(() => {
                document.getElementById('commentsPanelMobile').classList.add('active');
            }, 100);
        }

        // Close comments
        function closeComments() {
            // Hide blur overlay
            document.getElementById('commentBlurOverlay').classList.remove('active');
            
            // Hide desktop panels
            document.getElementById('focusedGalleryContainer').classList.remove('active');
            document.getElementById('commentsPanel').classList.remove('active');
            
            // Hide mobile panel
            document.getElementById('commentsPanelMobile').classList.remove('active');
            
            // Clear focused gallery
            setTimeout(() => {
                document.querySelector('.focused-gallery-card').innerHTML = '';
            }, 300);
            
            currentPostId = null;
            currentPostType = null;
            currentGalleryCard = null;
            isCommentsOpen = false;
        }

        // Close on overlay click
        document.getElementById('commentBlurOverlay').addEventListener('click', closeComments);

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isCommentsOpen) {
                closeComments();
            }
        });

        // Load comments from API  
        function loadComments(postId, postType, targetContainer = 'commentsList') {
            console.log('📡 Loading comments for:', { postId, postType, targetContainer });
            
            const container = document.getElementById(targetContainer);
            if (!container) {
                console.error('❌ Container not found:', targetContainer);
                return;
            }
            
            // Show loading state
            container.innerHTML = '<div class="text-center py-4" style="color: rgba(255,255,255,0.7);"><i class="fas fa-spinner fa-spin fa-2x mb-2"></i><p class="mb-0">Loading comments...</p></div>';
            
            fetch(`/api/comments/${postType}/${postId}`)
                .then(response => {
                    console.log('📡 Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('💬 Comments data received:', data);
                    if (data.success) {
                        displayComments(data.comments || [], targetContainer);
                    } else {
                        throw new Error(data.message || 'Failed to load comments');
                    }
                })
                .catch(error => {
                    console.error('❌ Failed to load comments:', error);
                    container.innerHTML = '<p class="text-center py-4" style="color: rgba(255,255,255,0.7);">Failed to load comments: ' + error.message + '</p>';
                });
        }

        // Display comments
        function displayComments(comments, targetContainer = 'commentsList') {
            console.log('🎨 Displaying comments:', comments.length, 'to container:', targetContainer);
            const container = document.getElementById(targetContainer);
            
            if (!container) {
                console.error('❌ Container not found:', targetContainer);
                return;
            }
            
            if (comments.length === 0) {
                console.log('📭 No comments found, showing empty state');
                container.innerHTML = '<div class="text-center py-4" style="color: rgba(255,255,255,0.7);"><i class="fas fa-comments fa-2x mb-2"></i><p class="mb-0">No comments yet</p><small>Be the first to comment!</small></div>';
                return;
            }

            let html = '';
            comments.forEach(comment => {
                html += `
                    <div class="comment-item" data-comment-id="${comment.id}">
                        <div class="comment-header">
                            <div>
                                <span class="comment-user">${comment.user.name}</span>
                                <span class="comment-time">${comment.created_at}</span>
                            </div>
                        </div>
                        <div class="comment-content">${comment.komentar}</div>
                        <div class="comment-actions">
                            <button class="comment-like-btn ${comment.is_liked ? 'liked' : ''}" onclick="toggleCommentLike(${comment.id})">
                                <i class="${comment.is_liked ? 'fas' : 'far'} fa-heart"></i> ${comment.likes_count}
                            </button>
                            <button class="comment-reply-btn" onclick="toggleReplyForm(${comment.id})">
                                <i class="fas fa-reply"></i> Reply
                            </button>
                        </div>
                        <div class="reply-form" id="reply-form-${comment.id}" style="display: none;">
                            <form onsubmit="submitReply(event, ${comment.id})">
                                <div class="comment-input-group">
                                    <textarea name="reply" class="form-control comment-textarea" rows="3" placeholder="Write your reply..." required></textarea>
                                    <button class="btn btn-primary comment-submit-btn" type="submit">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        ${comment.replies ? displayReplies(comment.replies) : ''}
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // Display replies
        function displayReplies(replies) {
            if (!replies || replies.length === 0) return '';
            
            let html = '<div class="replies-container">';
            replies.forEach(reply => {
                html += `
                    <div class="reply-item">
                        <div class="comment-header">
                            <div>
                                <span class="comment-user">${reply.user.name}</span>
                                <span class="comment-time">${reply.created_at}</span>
                            </div>
                        </div>
                        <div class="comment-content">${reply.komentar}</div>
                        <div class="comment-actions">
                            <button class="comment-like-btn ${reply.is_liked ? 'liked' : ''}" onclick="toggleCommentLike(${reply.id})">
                                <i class="${reply.is_liked ? 'fas' : 'far'} fa-heart"></i> ${reply.likes_count}
                            </button>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            return html;
        }

        // Submit comment - Desktop
        document.getElementById('addCommentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!isUserAuthenticated()) {
                showLoginAlert();
                return;
            }
            
            const formData = new FormData(this);
            formData.append('post_id', currentPostId);
            formData.append('post_type', currentPostType);
            
            const submitBtn = this.querySelector('.comment-submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            fetch('/api/comments/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Comment submitted successfully:', data);
                document.getElementById('commentText').value = '';
                loadComments(currentPostId, currentPostType);
            })
            .catch(error => {
                console.error('Failed to submit comment:', error);
                alert('Failed to add comment');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            });
        });

        // Submit comment - Mobile
        document.getElementById('addCommentFormMobile').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!isUserAuthenticated()) {
                showLoginAlert();
                return;
            }
            
            const formData = new FormData(this);
            formData.append('post_id', currentPostId);
            formData.append('post_type', currentPostType);
            
            const submitBtn = this.querySelector('.comment-submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            fetch('/api/comments/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Mobile comment submitted successfully:', data);
                document.getElementById('commentTextMobile').value = '';
                loadComments(currentPostId, currentPostType);
            })
            .catch(error => {
                console.error('Failed to submit mobile comment:', error);
                alert('Failed to add comment');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            });
        });

        // Submit reply
        function submitReply(event, parentId) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            formData.append('post_id', currentPostId);
            formData.append('post_type', currentPostType);
            formData.append('parent_id', parentId);
            
            fetch('/api/comments/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                event.target.reset();
                document.getElementById(`reply-form-${parentId}`).style.display = 'none';
                loadComments(currentPostId, currentPostType);
            })
            .catch(error => {
                alert('Gagal menambahkan balasan');
            });
        }

        // Toggle comment like using new API
        function toggleCommentLike(commentId) {
            if (!isUserAuthenticated()) {
                showLoginAlert();
                return;
            }
            
            // Optimistic UI update
            const likeBtn = document.querySelector(`[onclick="toggleCommentLike(${commentId})"]`);
            if (likeBtn) {
                likeBtn.disabled = true;
                const icon = likeBtn.querySelector('i');
                const countSpan = likeBtn.childNodes[1]; // Text node after icon
                
                // Toggle icon optimistically
                const wasLiked = icon.classList.contains('fas');
                icon.classList.toggle('fas', !wasLiked);
                icon.classList.toggle('far', wasLiked);
                likeBtn.classList.toggle('liked', !wasLiked);
            }
            
            fetch('/api/like/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    target_type: 'comment',
                    target_id: commentId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && likeBtn) {
                    // Update count with server response
                    const countSpan = likeBtn.childNodes[1];
                    if (countSpan) {
                        countSpan.textContent = ` ${data.likes_count}`;
                    }
                }
                // Reload comments to sync all states
                loadComments(currentPostId, currentPostType);
            })
            .catch(error => {
                console.error('Failed to toggle comment like:', error);
                // Rollback optimistic update
                if (likeBtn) {
                    const icon = likeBtn.querySelector('i');
                    const wasLiked = !icon.classList.contains('fas');
                    icon.classList.toggle('fas', wasLiked);
                    icon.classList.toggle('far', !wasLiked);
                    likeBtn.classList.toggle('liked', wasLiked);
                }
                alert('Failed to update like');
            })
            .finally(() => {
                if (likeBtn) {
                    likeBtn.disabled = false;
                }
            });
        }

        // Debouncing object to prevent spam
        const debounceTimers = {};
        
        // New Gallery Like/Bookmark Functions
        function toggleGalleryLike(galleryId) {
            if (!isUserAuthenticated()) {
                showLoginAlert();
                return;
            }
            
            // Prevent spam clicking
            const debounceKey = `like_${galleryId}`;
            if (debounceTimers[debounceKey]) {
                console.log('⏳ Like action debounced for gallery', galleryId);
                return;
            }
            
            // Set debounce timer (300ms - faster response)
            debounceTimers[debounceKey] = setTimeout(() => {
                delete debounceTimers[debounceKey];
            }, 300);
            
            // Find and update all like buttons for this gallery optimistically
            const likeButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="like"], .gallery-like-btn[data-gallery-id="${galleryId}"]`);
            const originalStates = [];
            
            likeButtons.forEach(btn => {
                originalStates.push({
                    btn: btn,
                    wasLiked: btn.classList.contains('liked') || btn.classList.contains('active'),
                    icon: btn.querySelector('i'),
                    count: btn.querySelector('span')?.textContent || '0'
                });
                
                // Optimistic update
                btn.disabled = true;
                const icon = btn.querySelector('i');
                const countSpan = btn.querySelector('span');
                const wasLiked = btn.classList.contains('liked') || btn.classList.contains('active');
                
                // Toggle state
                btn.classList.toggle('liked', !wasLiked);
                btn.classList.toggle('active', !wasLiked);
                if (icon) {
                    icon.classList.toggle('fas', !wasLiked);
                    icon.classList.toggle('far', wasLiked);
                }
                if (countSpan) {
                    const currentCount = parseInt(countSpan.textContent) || 0;
                    countSpan.textContent = wasLiked ? currentCount - 1 : currentCount + 1;
                }
            });
            
            fetch('/api/like/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    target_type: 'gallery',
                    target_id: galleryId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Sync dengan server response (hanya update count, UI state sudah benar dari optimistic)
                    updateGalleryCounts(galleryId, { likes_count: data.likes_count });
                    
                    console.log(`✅ Gallery ${galleryId} ${data.action}, count synced: ${data.likes_count}`);
                } else {
                    throw new Error(data.message || 'Server error');
                }
            })
            .catch(error => {
                console.error('Failed to toggle gallery like:', error);
                // Rollback optimistic updates
                originalStates.forEach(state => {
                    state.btn.classList.toggle('liked', state.wasLiked);
                    state.btn.classList.toggle('active', state.wasLiked);
                    if (state.icon) {
                        state.icon.classList.toggle('fas', state.wasLiked);
                        state.icon.classList.toggle('far', !state.wasLiked);
                    }
                    if (state.btn.querySelector('span')) {
                        state.btn.querySelector('span').textContent = state.count;
                    }
                });
                alert('Failed to update like');
            })
            .finally(() => {
                // Re-enable buttons
                likeButtons.forEach(btn => {
                    btn.disabled = false;
                });
            });
        }

        function toggleGalleryBookmark(galleryId) {
            if (!isUserAuthenticated()) {
                showLoginAlert();
                return;
            }
            
            // Prevent spam clicking
            const debounceKey = `bookmark_${galleryId}`;
            if (debounceTimers[debounceKey]) {
                console.log('⏳ Bookmark action debounced for gallery', galleryId);
                return;
            }
            
            // Set debounce timer (300ms - faster response)
            debounceTimers[debounceKey] = setTimeout(() => {
                delete debounceTimers[debounceKey];
            }, 300);
            
            // Find and update all bookmark buttons for this gallery optimistically
            const bookmarkButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="bookmark"], .gallery-bookmark-btn[data-gallery-id="${galleryId}"]`);
            const originalStates = [];
            
            bookmarkButtons.forEach(btn => {
                originalStates.push({
                    btn: btn,
                    wasBookmarked: btn.classList.contains('bookmarked') || btn.classList.contains('active'),
                    icon: btn.querySelector('i'),
                    count: btn.querySelector('span')?.textContent || '0'
                });
                
                // Optimistic update
                btn.disabled = true;
                const icon = btn.querySelector('i');
                const countSpan = btn.querySelector('span');
                const wasBookmarked = btn.classList.contains('bookmarked') || btn.classList.contains('active');
                
                // Toggle state
                btn.classList.toggle('bookmarked', !wasBookmarked);
                btn.classList.toggle('active', !wasBookmarked);
                if (icon) {
                    icon.classList.toggle('fas', !wasBookmarked);
                    icon.classList.toggle('far', wasBookmarked);
                }
                if (countSpan) {
                    // Hide count for privacy
                    countSpan.style.display = 'none';
                }
            });
            
            fetch('/api/bookmark/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    gallery_id: galleryId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Sync dengan server response (hanya update count, UI state sudah benar dari optimistic)
                    updateGalleryCounts(galleryId, { bookmarks_count: data.bookmarks_count });
                    
                    console.log(`✅ Gallery ${galleryId} ${data.action}, count synced: ${data.bookmarks_count}`);
                } else {
                    throw new Error(data.message || 'Server error');
                }
            })
            .catch(error => {
                console.error('Failed to toggle gallery bookmark:', error);
                // Rollback optimistic updates
                originalStates.forEach(state => {
                    state.btn.classList.toggle('bookmarked', state.wasBookmarked);
                    state.btn.classList.toggle('active', state.wasBookmarked);
                    if (state.icon) {
                        state.icon.classList.toggle('fas', state.wasBookmarked);
                        state.icon.classList.toggle('far', !state.wasBookmarked);
                    }
                    if (state.btn.querySelector('span')) {
                        state.btn.querySelector('span').textContent = state.count;
                    }
                });
                alert('Failed to update bookmark');
            })
            .finally(() => {
                // Re-enable buttons
                bookmarkButtons.forEach(btn => {
                    btn.disabled = false;
                });
            });
        }

        // Toggle reply form
        function toggleReplyForm(commentId) {
            const form = document.getElementById(`reply-form-${commentId}`);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        // Override Global Interaction System methods
        function overrideGlobalInteractionSystem() {
            if (window.GlobalInteractionSystem) {
                // Override comment method
                const originalHandleComment = window.GlobalInteractionSystem.handleComment.bind(window.GlobalInteractionSystem);
                window.GlobalInteractionSystem.handleComment = function(type, id) {
                    console.log('🔄 GlobalInteractionSystem.handleComment overridden:', { type, id });
                    
                    // Use our custom comment system
                    const commentBtn = document.querySelector(`[data-gallery-id="${id}"][data-action="comment"], [data-gallery-id="${id}"].gallery-comment-btn`);
                    if (commentBtn) {
                        const galleryName = commentBtn.closest('.gallery-card, .standard-card')?.querySelector('.gallery-title')?.textContent || 'Gallery';
                        const galleryImage = commentBtn.closest('.gallery-card, .standard-card')?.querySelector('img')?.src || '';
                        
                        // Set attributes for our system
                        commentBtn.setAttribute('data-gallery-name', galleryName);
                        commentBtn.setAttribute('data-gallery-image', galleryImage);
                        
                        toggleComments(id, type === 'foto' ? 'foto' : 'gallery', commentBtn);
                        return;
                    }
                    
                    // Fallback to original behavior
                    originalHandleComment(type, id);
                };

                // Override like method
                if (window.GlobalInteractionSystem.handleLike) {
                    window.GlobalInteractionSystem.handleLike = function(type, id) {
                        console.log('🔄 GlobalInteractionSystem.handleLike overridden:', { type, id });
                        if (type === 'gallery') {
                            toggleGalleryLike(id);
                        }
                        return false; // Prevent default behavior
                    };
                }

                // Override bookmark method
                if (window.GlobalInteractionSystem.handleBookmark) {
                    window.GlobalInteractionSystem.handleBookmark = function(type, id) {
                        console.log('🔄 GlobalInteractionSystem.handleBookmark overridden:', { type, id });
                        if (type === 'gallery') {
                            toggleGalleryBookmark(id);
                        }
                        return false; // Prevent default behavior
                    };
                }
                
                console.log('✅ Successfully overrode GlobalInteractionSystem methods');
                return true;
            }
            return false;
        }
        
        // Try to override immediately and with retries
        if (!overrideGlobalInteractionSystem()) {
            setTimeout(() => {
                if (!overrideGlobalInteractionSystem()) {
                    setTimeout(overrideGlobalInteractionSystem, 500);
                }
            }, 100);
        }

        // Intercept clicks directly on all interaction buttons  
        document.addEventListener('click', function(e) {
            // Handle comment buttons
            const commentBtn = e.target.closest('.gallery-comment-btn, [data-action="comment"]');
            if (commentBtn) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                console.log('📝 Direct comment button click intercepted:', commentBtn);
                
                const galleryId = commentBtn.getAttribute('data-gallery-id') || commentBtn.getAttribute('data-id');
                if (galleryId) {
                    const galleryName = commentBtn.closest('.gallery-card, .standard-card')?.querySelector('.gallery-title')?.textContent || 'Gallery';
                    const galleryImage = commentBtn.closest('.gallery-card, .standard-card')?.querySelector('img')?.src || '';
                    
                    // Set attributes for our system
                    commentBtn.setAttribute('data-gallery-name', galleryName);
                    commentBtn.setAttribute('data-gallery-image', galleryImage);
                    
                    toggleComments(galleryId, 'gallery', commentBtn);
                }
                return false;
            }

            // Handle like buttons
            const likeBtn = e.target.closest('.gallery-like-btn, [data-action="like"]');
            if (likeBtn) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                console.log('❤️ Direct like button click intercepted:', likeBtn);
                
                const galleryId = likeBtn.getAttribute('data-gallery-id') || likeBtn.getAttribute('data-id');
                if (galleryId) {
                    toggleGalleryLike(galleryId);
                }
                return false;
            }

            // Handle bookmark buttons
            const bookmarkBtn = e.target.closest('.gallery-bookmark-btn, [data-action="bookmark"]');
            if (bookmarkBtn) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                console.log('🔖 Direct bookmark button click intercepted:', bookmarkBtn);
                
                const galleryId = bookmarkBtn.getAttribute('data-gallery-id') || bookmarkBtn.getAttribute('data-id');
                if (galleryId) {
                    toggleGalleryBookmark(galleryId);
                }
                return false;
            }
        }, true); // Use capture phase to intercept before other listeners

        // Load initial state from database
        async function loadInitialState() {
            console.log('🔄 Loading initial state from database...');
            
            // Get all gallery IDs on the page
            const galleryButtons = document.querySelectorAll('[data-gallery-id]');
            const galleryIds = [...new Set(Array.from(galleryButtons).map(btn => btn.dataset.galleryId))];
            
            if (galleryIds.length === 0) {
                console.warn('⚠️ No galleries found on page');
                return;
            }
            
            console.log('📊 Found galleries:', galleryIds);
            
            // Load counts for each gallery
            for (const galleryId of galleryIds) {
                try {
                    // Load gallery counts (likes public, bookmarks private)
                    const countsResponse = await fetch(`/api/gallery/${galleryId}/counts`);
                    if (countsResponse.ok) {
                        const countsData = await countsResponse.json();
                        if (countsData.success) {
                            // This will show likes but hide bookmark counts for privacy
                            updateGalleryCounts(galleryId, countsData);
                        }
                    }
                    
                    // Load user status if authenticated
                    if (IS_AUTHENTICATED) {
                        const statusResponse = await fetch(`/api/likes/status?targets[]=gallery:${galleryId}`);
                        if (statusResponse.ok) {
                            const statusData = await statusResponse.json();
                            if (statusData.success) {
                                updateGalleryUserStatus(galleryId, statusData.status[`gallery:${galleryId}`]);
                            }
                        }
                    }
                } catch (error) {
                    console.error(`❌ Failed to load state for gallery ${galleryId}:`, error);
                }
            }
            
            console.log('✅ Initial state loading completed');
        }
        
        // Update gallery counts on UI
        function updateGalleryCounts(galleryId, countsData) {
            // Update like counts (if provided)
            if (countsData.likes_count !== undefined) {
                const likeButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="like"], .gallery-like-btn[data-gallery-id="${galleryId}"]`);
                likeButtons.forEach(btn => {
                    const countSpan = btn.querySelector('span');
                    if (countSpan) {
                        countSpan.textContent = countsData.likes_count;
                        countSpan.style.display = '';
                    }
                });
            }
            
            // Update bookmark counts (visible to users)
            if (countsData.bookmarks_count !== undefined) {
                const bookmarkButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="bookmark"], .gallery-bookmark-btn[data-gallery-id="${galleryId}"]`);
                bookmarkButtons.forEach(btn => {
                    const countSpan = btn.querySelector('span');
                    if (countSpan) {
                        countSpan.textContent = countsData.bookmarks_count;
                        countSpan.style.display = '';
                    }
                });
            }
            
            // Update share counts (if provided)
            if (countsData.shares_count !== undefined) {
                const shareButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="share"], .gallery-share-btn[data-gallery-id="${galleryId}"]`);
                shareButtons.forEach(btn => {
                    const countSpan = btn.querySelector('span');
                    if (countSpan) {
                        countSpan.textContent = countsData.shares_count;
                        countSpan.style.display = '';
                    }
                });
            }
            
            console.log(`📊 Updated counts for gallery ${galleryId}:`, countsData);
        }
        
        // Update user status (liked/bookmarked) on UI
        function updateGalleryUserStatus(galleryId, userStatus) {
            if (!userStatus) return;
            
            // Update like button status (if provided)
            if (userStatus.liked !== undefined) {
                const likeButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="like"], .gallery-like-btn[data-gallery-id="${galleryId}"]`);
                likeButtons.forEach(btn => {
                    const isLiked = userStatus.liked;
                    btn.classList.toggle('liked', isLiked);
                    btn.classList.toggle('active', isLiked);
                    
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fas', isLiked);
                        icon.classList.toggle('far', !isLiked);
                    }
                });
            }
            
            // Update bookmark button status (if provided)
            if (userStatus.bookmarked !== undefined) {
                const bookmarkButtons = document.querySelectorAll(`[data-gallery-id="${galleryId}"][data-action="bookmark"], .gallery-bookmark-btn[data-gallery-id="${galleryId}"]`);
                bookmarkButtons.forEach(btn => {
                    const isBookmarked = userStatus.bookmarked;
                    btn.classList.toggle('bookmarked', isBookmarked);
                    btn.classList.toggle('active', isBookmarked);
                    
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fas', isBookmarked);
                        icon.classList.toggle('far', !isBookmarked);
                    }
                });
            }
            
            console.log(`👤 Updated user status for gallery ${galleryId}:`, userStatus);
        }
        
        // Initialize page
        async function initializePage() {
            console.log('🚀 Initializing page...');
            
            // Load initial state dari database
            await loadInitialState();
            
            console.log('✅ Page initialization completed');
        }
        
        // Add event listeners for share buttons
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                // Share button handler
                if (e.target.closest('[data-action="share"]')) {
                    e.preventDefault();
                    const shareBtn = e.target.closest('[data-action="share"]');
                    const galleryId = shareBtn.dataset.galleryId;
                    
                    // Get gallery title (try to find from card)
                    let galleryTitle = 'Gallery';
                    const galleryCard = shareBtn.closest('.gallery-card, .standard-card');
                    if (galleryCard) {
                        const titleEl = galleryCard.querySelector('.gallery-title, .standard-card-title, h5, h6');
                        if (titleEl) {
                            galleryTitle = titleEl.textContent.trim();
                        }
                    }
                    
                    openShareGalleryModal(galleryId, galleryTitle);
                }
            });
        });
        
        // Run initialization
        initializePage();
        
        console.log('🚀 Custom comment system initialized for public galleries!');
    </script>

    <!-- Global Profile Modal Functions -->
    <script>
    function openProfileSettingsModal() {
        const modalElement = document.getElementById('profileSettingsModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
    </script>

    <!-- Profile Settings Modal - Only for logged in users -->
    @auth
    <div class="modal fade" id="profileSettingsModal" tabindex="-1" aria-labelledby="profileSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content profile-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="profileSettingsModalLabel">
                        <i class="fas fa-user-edit me-2"></i>Profile Setting
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profileSettingsForm">
                        @csrf
                        <div class="mb-3">
                            <label for="profileName" class="form-label text-white">Name</label>
                            <input type="text" class="form-control profile-input" id="profileName" value="{{ Auth::user()->nama ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="profileUsername" class="form-label text-white">Username</label>
                            <input type="text" class="form-control profile-input" id="profileUsername" value="{{ Auth::user()->username }}" required>
                            <div id="usernameError" class="text-danger mt-1" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <label for="profileEmail" class="form-label text-white">Email</label>
                            <input type="email" class="form-control profile-input" id="profileEmail" value="{{ Auth::user()->email }}" readonly>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveProfileSettings()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <style>
    .profile-modal {
        background: linear-gradient(135deg, rgba(0,0,0,0.9) 0%, rgba(0,188,212,0.1) 100%);
        border: 1px solid rgba(0,188,212,0.3);
        border-radius: 15px;
        backdrop-filter: blur(20px);
    }

    .profile-modal .modal-header {
        border-bottom: 1px solid rgba(0,188,212,0.3);
        background: rgba(0,188,212,0.1);
    }

    .profile-modal .modal-title {
        color: white;
        font-weight: 600;
    }

    .profile-modal .modal-footer {
        border-top: 1px solid rgba(0,188,212,0.3);
        background: rgba(0,0,0,0.3);
    }

    .profile-input {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(0,188,212,0.3);
        color: white;
        border-radius: 8px;
    }

    .profile-input:focus {
        background: rgba(255,255,255,0.15);
        border-color: #00bcd4;
        box-shadow: 0 0 10px rgba(0,188,212,0.3);
        color: white;
    }

    .profile-input::placeholder {
        color: rgba(255,255,255,0.6);
    }

    .profile-input[readonly] {
        background: rgba(255,255,255,0.05);
        color: rgba(255,255,255,0.7);
    }
    </style>

    <script>
    async function saveProfileSettings() {
        const name = document.getElementById('profileName').value.trim();
        const username = document.getElementById('profileUsername').value.trim();
        const errorDiv = document.getElementById('usernameError');
        
        errorDiv.style.display = 'none';
        
        if (!name || !username) {
            alert('Name and username are required');
            return;
        }
        
        try {
            const response = await fetch('/api/user/update-profile', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    username: username
                })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('profileSettingsModal'));
                modal.hide();
                
                document.querySelector('.profile-name').textContent = name;
                document.querySelector('.dropdown-user-info strong').textContent = name;
                
                alert('Profile updated successfully!');
            } else {
                if (data.errors && data.errors.username) {
                    errorDiv.textContent = data.errors.username[0];
                    errorDiv.style.display = 'block';
                } else {
                    alert('Error updating profile: ' + (data.message || 'Unknown error'));
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error updating profile. Please try again.');
        }
    }
    </script>
    @endauth

    <!-- Gallery View Tracking Script -->
    <script>
    function incrementGalleryView(galleryId) {
        // Call API to increment view count
        fetch(`/api/gallery/${galleryId}/view`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log(`Gallery ${galleryId} view count incremented to ${data.views}`);
            }
        })
        .catch(error => {
            console.error('Error incrementing view count:', error);
        });
    }
    </script>

</body>
</html>
