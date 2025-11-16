<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMKN 4 Gallery - Digital Photo Gallery Platform</title>
    
    @php
        $sharedPhoto = null;
        if (request()->has('photo')) {
            $sharedPhoto = \App\Models\Foto::with(['user', 'petugas', 'kategori'])->find(request()->get('photo'));
        }
    @endphp
    
    @if($sharedPhoto)
        <!-- Open Graph Meta Tags for Social Media Preview -->
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $sharedPhoto->judul }} - SMKN 4 Gallery">
        <meta property="og:description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from SMKN 4 Gallery', 200) }}">
        <meta property="og:image" content="{{ $sharedPhoto->image_url ?? asset('storage/' . $sharedPhoto->foto) }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:url" content="{{ url()->current() }}?photo={{ $sharedPhoto->id }}">
        <meta property="og:site_name" content="SMKN 4 Gallery">
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $sharedPhoto->judul }} - SMKN 4 Gallery">
        <meta name="twitter:description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from SMKN 4 Gallery', 200) }}">
        <meta name="twitter:image" content="{{ $sharedPhoto->image_url ?? asset('storage/' . $sharedPhoto->foto) }}">
        
        <!-- Additional Meta Tags -->
        <meta name="description" content="{{ Str::limit($sharedPhoto->deskripsi ?? 'Check out this amazing photo from SMKN 4 Gallery', 160) }}">
        <meta name="author" content="{{ $sharedPhoto->uploader_name }}">
        
        <title>{{ $sharedPhoto->judul }} - SMKN 4 Gallery</title>
    @else
        <!-- Default Meta Tags -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="SMKN 4 Gallery - Digital Photo Gallery Platform">
        <meta property="og:description" content="Discover and share precious moments in our digital gallery. Explore amazing photos and galleries from SMKN 4 community.">
        <meta property="og:image" content="{{ asset('images/og-default.jpg') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="SMKN 4 Gallery">
        
        <meta name="description" content="Discover and share precious moments in our digital gallery. Explore amazing photos and galleries from SMKN 4 community.">
    @endif
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- 3D Carousel Styles for Newest Photos -->
    <!-- DISABLED: External CSS animations bypass visibility control -->
    <!-- <link href="{{ asset('css/3d-carousel-newest.css') }}" rel="stylesheet"> -->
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
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--dark);
            background: #000000;
            position: relative;
            transition: background 3.5s cubic-bezier(0.76, 0, 0.24, 1);
        }
        
        /* Wipe effect overlay for dramatic transition */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(26, 26, 26, 0.3) 30%,
                rgba(26, 26, 26, 0.6) 50%,
                rgba(26, 26, 26, 0.3) 70%,
                transparent 100%
            );
            transform: translateX(-100%);
            opacity: 0;
            pointer-events: none;
            z-index: 99999;
            transition: transform 0.8s cubic-bezier(0.76, 0, 0.24, 1), opacity 0.8s ease;
        }
        
        /* Motion blur wipe effect when transitioning */
        body.dark-mode-transitioning::before {
            transform: translateX(100%);
            opacity: 1;
            animation: motionBlur 0.8s cubic-bezier(0.76, 0, 0.24, 1);
        }
        
        @keyframes motionBlur {
            0% {
                transform: translateX(-100%) scaleX(1);
                filter: blur(0px);
            }
            50% {
                transform: translateX(0%) scaleX(1.5);
                filter: blur(20px);
            }
            100% {
                transform: translateX(100%) scaleX(1);
                filter: blur(0px);
            }
        }
        
        /* Dark mode when in gallery showcase */
        body.dark-mode {
            background: #1a1a1a;
        }

        html {
            scroll-behavior: smooth;
        }
        
        /* Premium Navigation with Glassmorphism */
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
        
        /* Animated border gradient */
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
        
        /* Navigation Links - Advanced Effects */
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
        
        /* Active nav link */
        .nav-link.active {
            color: #00bcd4 !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
        }
        
        .nav-link.active::before {
            width: 100%;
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
        
        /* Profile Dropdown Styles */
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
        
        /* Hero Section */
        .hero-section {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
            overflow: hidden;
            background: var(--dark);
            z-index: 1;
            transition: filter 0.3s ease-out, opacity 0.3s ease-out;
            will-change: filter, opacity;
        }

        /* 4 Rotating Background Images - Infinite Loop */
        .hero-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .hero-bg-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            animation: bgSlideShow 32s infinite;
            transform: scale(1.1);
        }
        
        .hero-bg-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(0, 0, 0, 0.7) 0%, 
                rgba(0, 188, 212, 0.35) 50%, 
                rgba(255, 255, 255, 0.35) 100%);
            transition: background 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Darken background by default */
        .hero-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            transition: background 0.8s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            z-index: 1;
        }
        
        /* Subtle darken background when hero content is hovered */
        .hero-section.content-hovered .hero-bg::after {
            background: rgba(0, 0, 0, 0.55); /* Slightly darker for better readability */
            opacity: 1;
        }
        
        .hero-section.content-hovered .hero-bg-slide::before {
            background: linear-gradient(135deg, 
                rgba(0, 0, 0, 0.75) 0%, 
                rgba(0, 188, 212, 0.3) 50%, 
                rgba(255, 255, 255, 0.25) 100%);
        }
        
        .hero-bg-slide:nth-child(1) {
            background-image: url('{{ asset('images/hero/hero1.jpeg') }}');
            animation-delay: 0s;
        }
        
        .hero-bg-slide:nth-child(2) {
            background-image: url('{{ asset('images/hero/hero2.jpeg') }}');
            animation-delay: 8s;
        }
        
        .hero-bg-slide:nth-child(3) {
            background-image: url('{{ asset('images/hero/hero3.jpeg') }}');
            animation-delay: 16s;
        }
        
        .hero-bg-slide:nth-child(4) {
            background-image: url('{{ asset('images/hero/hero4.jpeg') }}');
            animation-delay: 24s;
        }
        
        @keyframes bgSlideShow {
            0% {
                opacity: 0;
                transform: scale(1.1);
            }
            8% {
                opacity: 1;
                transform: scale(1);
            }
            25% {
                opacity: 1;
                transform: scale(1.15);
            }
            33% {
                opacity: 0;
                transform: scale(1.2);
            }
            100% {
                opacity: 0;
                transform: scale(1.1);
            }
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
            pointer-events: none;
            z-index: 2;
            transition: background 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Subtle increase overlay darkness on hover */
        .hero-section.content-hovered .hero-overlay {
            background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.4) 100%);
        }

        /* Dark overlay for scroll fade to darkness */
        .hero-dark-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000000;
            opacity: 0;
            pointer-events: none;
            z-index: 5;
            transition: opacity 0.3s ease-out;
            will-change: opacity;
        }
        
        /* Particle System */
        .hero-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            transition: opacity 0.3s ease-out;
            will-change: opacity;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(0, 188, 212, 0.6);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.8);
            animation: floatParticle 15s linear infinite;
        }
        
        @keyframes floatParticle {
            0% {
                transform: translateY(100vh) translateX(0) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) translateX(100px) scale(1);
                opacity: 0;
            }
        }
        
        .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 1s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 3s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 2.5s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 4.5s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 1.5s; }
        .particle:nth-child(10) { left: 15%; animation-delay: 3.5s; }
        
        .hero-content {
            max-width: 900px;
            text-align: center;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
            transition: transform 0.3s ease-out;
            will-change: transform;
        }
        
        /* Minimal hover effects - only background changes, text stays normal */
        .hero-section.content-hovered .hero-title,
        .hero-section.content-hovered .hero-subtitle,
        .hero-section.content-hovered .hero-buttons .btn {
            /* No additional effects - just background brightness change */
        }
        
        .hero-logo-container {
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.1s forwards;
        }
        
        .hero-logo {
            height: 120px;
            width: auto;
            filter: brightness(1.1) drop-shadow(0 8px 25px rgba(0, 188, 212, 0.4));
            transition: all 0.4s ease;
        }
        
        .hero-logo:hover {
            transform: scale(1.05);
            filter: brightness(1.3) drop-shadow(0 12px 35px rgba(0, 188, 212, 0.6));
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 8px;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.3s forwards;
            background: linear-gradient(135deg, #ffffff 0%, #00bcd4 50%, #ffffff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: fadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.3s forwards,
                       gradientFlow 8s ease infinite;
            text-shadow: none;
            position: relative;
            display: inline-block;
            /* Thin black stroke for contrast */
            -webkit-text-stroke: 1px rgba(0, 0, 0, 0.3);
            text-stroke: 1px rgba(0, 0, 0, 0.3);
        }
        
        /* Add glowing effect */
        .hero-title::before {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            z-index: -1;
            background: linear-gradient(135deg, #00bcd4 0%, #ffffff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: blur(20px);
            opacity: 0.7;
        }
        
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
            font-weight: 300;
            line-height: 1.8;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.5s forwards;
            color: rgba(255, 255, 255, 0.95);
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.5),
                         1px 1px 2px rgba(0, 0, 0, 0.4);
            position: relative;
            padding: 1rem 2rem;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .hero-username {
            color: #00bcd4;
            font-weight: 600;
            text-shadow: 0 0 15px rgba(0, 188, 212, 0.6),
                         0 2px 4px rgba(0, 0, 0, 0.5);
            font-size: 1.1em;
            letter-spacing: 1px;
        }

        .hero-buttons {
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.7s forwards;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 1.2rem 3rem;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin: 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 188, 212, 0.4),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4);
            will-change: transform;
        }
        
        /* Text layer above animations for primary button */
        .btn-primary-custom span,
        .btn-primary-custom i {
            position: relative;
            z-index: 2;
        }
        
        /* Shimmer effect - improved */
        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -150%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(255, 255, 255, 0.5) 50%, 
                transparent 100%);
            transition: left 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            transform: skewX(-25deg);
        }
        
        /* Ripple effect - subtle */
        .btn-primary-custom::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1), 
                        height 0.5s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.5s ease;
        }

        .btn-primary-custom:hover::before {
            left: 150%;
        }
        
        .btn-primary-custom:hover::after {
            width: 250px;
            height: 250px;
            opacity: 0;
        }
        
        .btn-outline-custom {
            background: transparent !important;
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.5);
            padding: 1.15rem 3rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        /* Outline button - Slide fill from left to right */
        .btn-outline-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: #ffffff;
            transition: width 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 0;
            will-change: width;
        }
        
        /* Text layer above fill */
        .btn-outline-custom span,
        .btn-outline-custom i {
            position: relative;
            z-index: 1;
            transition: color 0.4s ease 0.2s;
        }
        
        /* Disable inherited ::after from btn-primary-custom */
        .btn-outline-custom::after {
            display: none !important;
        }
        
        /* Hover and Active: slide fill appears */
        .btn-outline-custom:hover::before,
        .btn-outline-custom:active::before {
            width: 100%;
        }
        
        .btn-outline-custom:hover::after,
        .btn-outline-custom:active::after {
            display: none !important;
        }
        
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #0097a7 0%, #00838f 100%);
            transform: translateY(-6px) scale(1.08);
            box-shadow: 0 15px 50px rgba(0, 188, 212, 0.5),
                        0 0 60px rgba(0, 188, 212, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.7);
        }
        
        .btn-primary-custom:active {
            transform: translateY(-2px) scale(1.02);
            transition: all 0.1s ease;
        }
        
        .btn-outline-custom:hover {
            background: transparent !important;
            color: #000;
            border-color: rgba(255, 255, 255, 0.9);
            transform: translateY(-6px) scale(1.08);
            box-shadow: 0 15px 50px rgba(255, 255, 255, 0.5),
                        0 0 60px rgba(255, 255, 255, 0.4),
                        inset 0 1px 0 rgba(0, 188, 212, 0.2);
        }
        
        .btn-outline-custom:hover span,
        .btn-outline-custom:hover i {
            color: #000;
        }
        
        .btn-outline-custom:active {
            transform: translateY(-2px) scale(1.02);
            transition: all 0.1s ease;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            animation: bounce 2s infinite;
        }
        
        .scroll-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.3), transparent);
            animation: pulse 2s infinite;
        }

        .scroll-indicator i {
            font-size: 2rem;
            color: var(--light);
            opacity: 0.9;
            filter: drop-shadow(0 0 10px rgba(0, 188, 212, 0.8));
            position: relative;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-15px); }
            60% { transform: translateX(-50%) translateY(-8px); }
        }
        
        @keyframes pulse {
            0%, 100% {
                width: 60px;
                height: 60px;
                opacity: 0.6;
            }
            50% {
                width: 100px;
                height: 100px;
                opacity: 0;
            }
        }
        
        /* Responsive */
        /* Tablet */
        @media (max-width: 992px) {
            .hero-buttons {
                gap: 1.2rem;
            }
            
            .btn-primary-custom, .btn-outline-custom {
                padding: 1.1rem 2.5rem;
                font-size: 0.95rem;
                letter-spacing: 1.5px;
            }
        }
        
        /* Mobile */
        @media (max-width: 768px) {
            .hero-logo {
                height: 80px;
            }
            
            .hero-title {
                font-size: 2.5rem;
                letter-spacing: 2px;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
                padding: 0.8rem 1.5rem;
            }
            
            .hero-buttons {
                gap: 1rem;
                flex-direction: column;
                width: 100%;
                padding: 0 1rem;
            }
            
            .btn-primary-custom, .btn-outline-custom {
                width: 100%;
                max-width: 400px;
                padding: 1rem 2rem;
                font-size: 0.9rem;
                letter-spacing: 1px;
            }
            
            /* Reduce hover effects on mobile */
            .btn-primary-custom:hover,
            .btn-outline-custom:hover {
                transform: translateY(-4px) scale(1.03);
            }
        }
        
        /* Small Mobile */
        @media (max-width: 576px) {
            .hero-logo {
                height: 60px;
            }
            
            .hero-title {
                font-size: 2rem;
                letter-spacing: 1px;
            }
            
            .hero-subtitle {
                font-size: 0.85rem;
                padding: 0.5rem 1rem;
            }
            
            .hero-buttons {
                gap: 0.8rem;
                padding: 0 0.5rem;
            }
            
            .btn-primary-custom, .btn-outline-custom {
                width: 100%;
                max-width: 100%;
                padding: 0.9rem 1.5rem;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
            }
            
            .particle {
                width: 3px;
                height: 3px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-logo {
                height: 50px;
            }
            
            .hero-title {
                font-size: 1.8rem;
                letter-spacing: 1px;
            }
            
            .hero-subtitle {
                font-size: 0.8rem;
            }
        }
        
        /* Additional responsive rules for consistent appearance */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.8rem;
                letter-spacing: 6px;
            }
        }
        
        @media (max-width: 992px) {
            .hero-title {
                font-size: 3.2rem;
                letter-spacing: 4px;
            }
            
            .hero-logo {
                height: 100px;
            }
        }
        
        /* Cinematic Tech Grid Overlay */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 188, 212, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 188, 212, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 1;
            pointer-events: none;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 50px 50px;
            }
        }
        
        /* Scanline Effect */
        .hero-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(0, 188, 212, 0.8) 50%, 
                transparent 100%);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
            z-index: 5;
            pointer-events: none;
            animation: scanline 4s linear infinite;
        }
        
        @keyframes scanline {
            0% {
                top: -5%;
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                top: 105%;
                opacity: 0;
            }
        }
        
        /* Smooth transitions for hero content - DISABLED */
        /* .hero-content * {
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
        } */
        
        
        .page-wrapper {
            opacity: 1; /* No loading animation - instant show */
        }
        
    </style>
</head>
<body>

<!-- Page Wrapper -->
<div class="page-wrapper">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="navbar-logo me-2">
                SMKN 4 GALLERY
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- All Menu Items (Kanan) -->
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ Auth::check() ? route('user.home') : route('home') }}">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Auth::check() ? route('user.galleries') : route('public.galleries') }}">GALLERY</a>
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
        <div class="hero-bg">
            <div class="hero-bg-slide"></div>
            <div class="hero-bg-slide"></div>
            <div class="hero-bg-slide"></div>
            <div class="hero-bg-slide"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-dark-overlay"></div>
        <div class="hero-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <div class="hero-content">
            @if(request()->is('user'))
                {{-- User Home (/user) - Personal Welcome --}}
                <div class="hero-logo-container">
                    <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="hero-logo">
                </div>
                <h1 class="hero-title" data-text="SMKN 4 GALLERY">SMKN 4 GALLERY</h1>
                <p class="hero-subtitle">Hi <span class="hero-username">{{ Auth::user()->nama ?? Auth::user()->username }}</span>, ready to capture amazing moments?</p>
                <div class="hero-buttons">
                    <a href="{{ route('user.galleries') }}" class="btn btn-primary-custom">
                        <i class="fas fa-images me-2"></i>
                        <span>VIEW GALLERY</span>
                    </a>
                </div>
            @else
                {{-- Public Home (/) - Default --}}
                <div class="hero-logo-container">
                    <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="hero-logo">
                </div>
                <h1 class="hero-title" data-text="SMKN 4 GALLERY">SMKN 4 GALLERY</h1>
                <p class="hero-subtitle">Discover and share precious moments</p>
                <div class="hero-buttons">
                    <a href="{{ route('public.galleries') }}" class="btn btn-primary-custom">
                        <i class="fas fa-images me-2"></i>
                        <span>VIEW GALLERY</span>
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary-custom btn-outline-custom">
                        <i class="fas fa-user-plus me-2"></i>
                        <span>REGISTER NOW</span>
                    </a>
                </div>
            @endif
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <script>
    // Smooth Hero Disappear/Appear Animation on Scroll - Fade to Darkness
    document.addEventListener('DOMContentLoaded', function() {
        const heroSection = document.querySelector('.hero-section');
        const heroContent = document.querySelector('.hero-content');
        const heroParticles = document.querySelector('.hero-particles');
        const heroDarkOverlay = document.querySelector('.hero-dark-overlay');
        
        let ticking = false;

        function updateHeroOnScroll() {
            const scrolled = window.pageYOffset;
            const windowHeight = window.innerHeight;
            const scrollProgress = Math.min(scrolled / windowHeight, 1);

            // Blur effect (0 to 8px)
            const blurAmount = scrollProgress * 8;
            
            // Opacity effect (1 to 0.3) - less fade since we have dark overlay
            const opacity = 1 - (scrollProgress * 0.7);
            
            // Scale effect (1 to 0.95)
            const scale = 1 - (scrollProgress * 0.05);
            
            // Dark overlay opacity (0 to 0.95) - fades to almost complete darkness
            const darkOverlayOpacity = scrollProgress * 0.95;
            
            // Apply smooth transforms
            heroSection.style.filter = `blur(${blurAmount}px)`;
            heroSection.style.opacity = opacity;
            heroContent.style.transform = `scale(${scale}) translateY(${scrollProgress * 20}px)`;
            
            // Particles fade faster
            if (heroParticles) {
                heroParticles.style.opacity = 1 - (scrollProgress * 1.2);
            }

            // Dark overlay intensifies as you scroll
            if (heroDarkOverlay) {
                heroDarkOverlay.style.opacity = darkOverlayOpacity;
            }

            ticking = false;
        }

        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateHeroOnScroll);
                ticking = true;
            }
        }

        window.addEventListener('scroll', requestTick, { passive: true });
        
        // Initial state
        updateHeroOnScroll();
    });
    </script>
    
    <style>
        /* Gallery Preview Section */
        .gallery-preview {
            padding: 6rem 0;
            background: #ffffff;
            position: relative;
            margin-top: 100vh;
            z-index: 10;
            transition: color 0.8s ease;
            overflow: hidden;
            transform: translateZ(0);
            will-change: auto;
        }
        
        /* Background layers for smooth transition */
        .gallery-preview::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1a1a1a;
            opacity: 0;
            transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 0;
            transform: translateZ(0);
            will-change: opacity;
        }
        
        /* Animated gradient wave overlay - optimized */
        .gallery-preview::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.15) 0%, transparent 70%);
            opacity: 0;
            transform: scale(0) rotate(0deg) translateZ(0);
            transition: all 1.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 0;
            will-change: transform, opacity;
        }
        
        .gallery-preview.dark-mode::before {
            opacity: 1;
        }
        
        .gallery-preview.dark-mode::after {
            opacity: 1;
            transform: scale(1.5) rotate(180deg) translateZ(0);
            animation: waveRotate 30s linear infinite;
            animation-play-state: running;
        }
        
        /* Pause animation when not visible to save performance */
        .gallery-preview:not(.in-view).dark-mode::after {
            animation-play-state: paused;
        }
        
        @keyframes waveRotate {
            0% { transform: scale(1.5) rotate(180deg) translateZ(0); }
            100% { transform: scale(1.5) rotate(540deg) translateZ(0); }
        }
        
        /* Ensure content is above background */
        .gallery-preview > * {
            position: relative;
            z-index: 1;
        }
        
        .section-title {
            transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(0) translateZ(0);
            will-change: transform;
        }
        
        .section-subtitle {
            transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.2s;
            transform: translateY(0) translateZ(0);
            will-change: transform;
        }
        
        .gallery-preview.dark-mode .section-title {
            color: #fff;
            text-shadow: 0 0 30px rgba(0, 188, 212, 0.5);
            transform: translateY(-10px) scale(1.05) translateZ(0);
            animation: titleGlow 4s ease-in-out infinite alternate;
        }
        
        /* Reduced glow intensity for better performance */
        @keyframes titleGlow {
            0% {
                text-shadow: 0 0 30px rgba(0, 188, 212, 0.5);
            }
            100% {
                text-shadow: 0 0 40px rgba(0, 188, 212, 0.7), 0 0 60px rgba(255, 255, 255, 0.3);
            }
        }
        
        .gallery-preview.dark-mode .section-subtitle {
            color: rgba(255, 255, 255, 0.7);
            transform: translateY(-5px) translateZ(0);
        }
        
        .gallery-card {
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateZ(0);
            will-change: transform, box-shadow;
        }
        
        .gallery-preview.dark-mode .gallery-card {
            box-shadow: 0 20px 60px rgba(0, 188, 212, 0.3);
            border: 1px solid rgba(0, 188, 212, 0.2);
            animation: cardFadeIn 1s ease-out backwards;
        }
        
        /* Stagger animation for cards */
        .gallery-preview.dark-mode .gallery-card:nth-child(1) {
            animation-delay: 0.2s;
        }
        .gallery-preview.dark-mode .gallery-card:nth-child(2) {
            animation-delay: 0.4s;
        }
        .gallery-preview.dark-mode .gallery-card:nth-child(3) {
            animation-delay: 0.6s;
        }
        .gallery-preview.dark-mode .gallery-card:nth-child(4) {
            animation-delay: 0.8s;
        }
        
        @keyframes cardFadeIn {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .gallery-preview.dark-mode .gallery-card:hover {
            box-shadow: 0 30px 80px rgba(0, 188, 212, 0.6);
            border-color: rgba(0, 188, 212, 0.5);
        }
        

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--dark);
            transition: color 3.5s cubic-bezier(0.76, 0, 0.24, 1), 
                        text-shadow 3.5s cubic-bezier(0.76, 0, 0.24, 1), 
                        transform 3.5s cubic-bezier(0.76, 0, 0.24, 1);
        }
        
        /* Dark mode for gallery showcase titles */
        body.dark-mode .gallery-preview .section-title {
            color: #ffffff;
            text-shadow: 0 0 40px rgba(0, 188, 212, 0.8), 
                         0 0 80px rgba(0, 188, 212, 0.4),
                         0 0 120px rgba(0, 188, 212, 0.2);
            transform: translateY(-8px) scale(1.02);
        }

        .section-subtitle {
            text-align: center;
            color: var(--gray);
            font-size: 1.1rem;
            margin-bottom: 4rem;
            font-weight: 300;
            transition: color 3.5s cubic-bezier(0.76, 0, 0.24, 1), 
                        text-shadow 3.5s cubic-bezier(0.76, 0, 0.24, 1),
                        opacity 3.5s cubic-bezier(0.76, 0, 0.24, 1);
        }
        
        body.dark-mode .gallery-preview .section-subtitle {
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
            opacity: 0.95;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 992px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
        
        .gallery-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.15);
            background: #fff;
        }
        
        .gallery-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.3), rgba(255, 255, 255, 0.3));
            opacity: 0;
            transition: opacity 0.6s ease;
            z-index: 1;
            pointer-events: none;
        }

        .gallery-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 70px rgba(0, 188, 212, 0.4);
        }
        
        .gallery-card:hover::before {
            opacity: 1;
        }
        
        .gallery-image-container {
            position: relative;
            height: 350px;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .gallery-image-container {
                height: 280px;
            }
        }
        
        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            filter: brightness(0.95) contrast(1.05);
        }
        
        .gallery-card:hover .gallery-image {
            transform: scale(1.2) rotate(2deg);
            filter: brightness(1.1) contrast(1.1) saturate(1.2);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0.3) 100%);
            color: var(--light);
            padding: 2rem 1.5rem 1.5rem;
            transform: translateY(0);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 2;
        }
        
        .gallery-overlay::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #00bcd4, #ffffff, #00bcd4);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-card:hover .gallery-overlay {
            background: linear-gradient(to top, rgba(0, 188, 212, 0.98) 0%, rgba(255, 255, 255, 0.85) 100%);
            padding: 2.5rem 1.5rem 1.5rem;
        }
        
        .gallery-card:hover .gallery-overlay::before {
            transform: scaleX(1);
        }
        
        .gallery-title {
            color: var(--light);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            letter-spacing: 0.5px;
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .gallery-card:hover .gallery-title {
            transform: translateY(-5px);
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
        }
        
        .gallery-meta {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.8rem;
            transform: translateY(0);
            opacity: 0.9;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) 0.1s;
        }
        
        .gallery-card:hover .gallery-meta {
            transform: translateY(-3px);
            opacity: 1;
        }
        
        .gallery-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: transform 0.3s ease;
        }
        
        .gallery-meta span:hover {
            transform: scale(1.1);
        }

        .gallery-meta i {
            color: var(--light);
            opacity: 0.9;
            transition: all 0.3s ease;
        }
        
        .gallery-card:hover .gallery-meta i {
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .view-more-section {
            text-align: center;
            margin-top: 3rem;
        }

        .btn-view-more {
            background: transparent;
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.8);
            padding: 1rem 3rem;
            font-weight: 600;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 0;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-view-more::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
            z-index: -1;
        }

        .btn-view-more:hover::before {
            transform: scaleX(1);
        }

        .btn-view-more:hover {
            color: var(--light);
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
        }
    </style>

    <!-- Gallery Preview Section -->
    <section class="gallery-preview" id="galleryShowcase">
        <div class="container">
            <h2 class="section-title">GALLERY SHOWCASE</h2>
            <p class="section-subtitle">Explore our best collection of moments from the community</p>
            
            @php
                $galleries = \App\Models\Gallery::with(['user', 'petugas', 'kategori', 'fotos'])
                    ->withCount('fotos')
                    ->orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();
                
                $isAuthenticated = auth()->check();
            @endphp
            
            <div class="gallery-showcase-modern">
                @forelse($galleries as $index => $gallery)
                    <div class="gallery-card-modern" data-gallery-id="{{ $gallery->id }}">
                        @php
                            $galleryPhotos = $gallery->fotos->take(5);
                        @endphp
                        <div class="gallery-images-slider">
                            @if(count($galleryPhotos) > 1)
                            <div class="gallery-counter-badge">
                                <span class="counter-total">{{ count($galleryPhotos) }}</span>
                                <span class="counter-separator">/</span>
                                <span class="counter-current">1</span>
                            </div>
                            @endif
                            @forelse($galleryPhotos as $photo)
                                <div class="gallery-slide {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ $photo->image_url ?? asset('images/default-gallery.jpg') }}" 
                                         alt="{{ $photo->judul }}" 
                                         class="gallery-slide-image">
                                </div>
                            @empty
                                <div class="gallery-slide active">
                                    {{-- Use cover accessor (auto or manual) --}}
                                    <img src="{{ $gallery->cover_image_url }}" 
                                         alt="{{ $gallery->nama }}" 
                                         class="gallery-slide-image">
                                </div>
                            @endforelse
                            <div class="gallery-gradient-overlay"></div>
                        </div>
                        <div class="gallery-content-modern">
                            <div class="gallery-header-modern">
                                <h3 class="gallery-title-modern">{{ $gallery->nama }}</h3>
                                <p class="gallery-description-modern">{{ Str::limit($gallery->deskripsi, 120) }}</p>
                            </div>
                            <div class="gallery-meta-modern">
                                <div class="meta-item">
                                    <i class="fas fa-user"></i>
                                    <span>{{ $gallery->uploader_name }}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-images"></i>
                                    <span>{{ $gallery->fotos_count }} {{ $gallery->fotos_count === 1 ? 'Photo' : 'Photos' }}</span>
                                </div>
                                @if($gallery->kategori)
                                <div class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ $gallery->kategori->nama }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="gallery-actions-modern">
                                <button class="gallery-view-btn" onclick="incrementGalleryView({{ $gallery->id }}); window.location.href='{{ route('public.galleries') }}?open={{ $gallery->id }}'" title="View All Photos">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="gallery-slider-dots">
                                @for($i = 0; $i < min(count($galleryPhotos), 5); $i++)
                                    <span class="dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
                                @endfor
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada galeri yang tersedia</p>
                    </div>
                @endforelse
            </div>
            
            <div class="view-more-section">
                <a href="{{ $isAuthenticated ? route('galleries.index') : route('public.galleries') }}" class="btn btn-view-more">
                    VIEW ALL GALLERIES <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Latest Photos Section -->
    <section class="latest-photos-section" style="padding: 6rem 0; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%); position: relative; overflow: hidden; z-index: 10;">
        <!-- Animated Background -->
        <div class="animated-bg">
            <div class="bg-circle" style="top: -10%; left: -5%; width: 400px; height: 400px;"></div>
            <div class="bg-circle" style="bottom: -15%; right: -10%; width: 500px; height: 500px;"></div>
            <div class="bg-wave"></div>
        </div>

        <!-- Title Section with Container -->
        <div class="container" style="position: relative; z-index: 2; margin-bottom: 3rem;">
            <h2 class="section-title" style="color: #fff; text-shadow: 0 0 30px rgba(0, 188, 212, 0.5);">NEWEST PHOTOS</h2>
            <p class="section-subtitle" style="color: rgba(255, 255, 255, 0.8);">Explore the latest photos shared by our community</p>
        </div>
        
        @php
            $latestPhotos = \App\Models\Foto::with(['user', 'petugas', 'kategori'])
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();
        @endphp
        
        @if($latestPhotos->count() > 0)
        <!-- Full Width Infinite Carousel -->
        <div class="infinite-carousel-wrapper" style="position: relative; z-index: 2;">
            <!-- Dynamic Connection Lines Canvas -->
            <canvas id="connectionCanvas" class="connection-canvas"></canvas>
            
            <div class="infinite-carousel-track" id="carouselTrack">
                @foreach($latestPhotos as $index => $photo)
                    <div class="carousel-photo-card" data-index="{{ $index }}">
                        <div class="carousel-photo-inner">
                            <div class="carousel-photo-image" style="cursor: pointer;">
                                <img src="{{ $photo->image_url ?? 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" 
                                     alt="{{ $photo->judul }}">
                                <div class="carousel-photo-glow"></div>
                            </div>
                            <div class="carousel-photo-info">
                                <h5 class="carousel-photo-title">{{ Str::limit($photo->judul, 35) }}</h5>
                                <p class="carousel-photo-author">
                                    <i class="fas fa-user"></i> {{ $photo->uploader_name }}
                                </p>
                                @if($photo->kategori)
                                <span class="carousel-photo-badge">
                                    <i class="fas fa-tag"></i> {{ $photo->kategori->nama }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            @for($i = 0; $i < min($latestPhotos->count(), 8); $i++)
                <div class="carousel-dot" data-index="{{ $i }}"></div>
            @endfor
        </div>
        
        <!-- Navigation Arrows -->
        <div class="carousel-navigation">
            <button class="carousel-arrow prev-arrow" id="prevBtn" title="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="carousel-arrow next-arrow" id="nextBtn" title="Next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <!-- Photo Lightbox Modal -->
        <div id="photoLightbox" class="photo-lightbox">
            <div class="lightbox-header">
                <div class="lightbox-info">
                    <h3 id="lightboxTitle"></h3>
                    <p id="lightboxAuthor"></p>
                </div>
                <button class="lightbox-close" onclick="closePhotoLightbox()" title="Close (ESC)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="lightbox-content">
                <img id="lightboxImage" src="" alt="">
            </div>
            <div class="lightbox-toolbar">
                <button class="toolbar-btn" onclick="zoomIn()" title="Zoom In (+)">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button class="toolbar-btn" onclick="zoomOut()" title="Zoom Out (-)">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button class="toolbar-btn" onclick="resetZoom()" title="Reset Zoom (0)">
                    <i class="fas fa-compress"></i>
                </button>
                <button class="toolbar-btn" onclick="rotateImage()" title="Rotate (R)">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button class="toolbar-btn" onclick="downloadCurrentPhoto()" title="Download">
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
        
        <!-- Download Confirmation Modal -->
        <div id="downloadModal" class="download-modal">
            <div class="download-modal-content">
                <div class="download-modal-header">
                    <div class="download-icon">
                        <i class="fas fa-download"></i>
                    </div>
                    <h3>Download Photo</h3>
                </div>
                <div class="download-modal-body">
                    <div class="download-photo-preview">
                        <img id="downloadPhotoPreview" src="" alt="Photo Preview">
                    </div>
                    <div class="download-info">
                        <h4 id="downloadPhotoTitle">Photo Title</h4>
                        <p class="download-author">
                            <i class="fas fa-user"></i> <span id="downloadPhotoAuthor">Author</span>
                        </p>
                        <div class="download-options">
                            <div class="download-option" data-quality="full" onclick="selectDownloadOption('full')">
                                <div class="option-icon">
                                    <i class="fas fa-file-image"></i>
                                </div>
                                <div class="option-content">
                                    <span class="option-title">Full Resolution</span>
                                    <span class="option-desc">Original file, no compression</span>
                                </div>
                                <div class="option-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="download-option" data-quality="high" onclick="selectDownloadOption('high')">
                                <div class="option-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="option-content">
                                    <span class="option-title">High Quality</span>
                                    <span class="option-desc">Light compression, excellent quality</span>
                                </div>
                                <div class="option-check">
                                    <i class="fas fa-circle"></i>
                                </div>
                            </div>
                            <div class="download-option" data-quality="low" onclick="selectDownloadOption('low')">
                                <div class="option-icon">
                                    <i class="fas fa-compress"></i>
                                </div>
                                <div class="option-content">
                                    <span class="option-title">Low Quality</span>
                                    <span class="option-desc">Heavy compression, smaller file</span>
                                </div>
                                <div class="option-check">
                                    <i class="fas fa-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="download-modal-footer">
                    <button class="download-btn-cancel" onclick="closeDownloadModal()">
                        Cancel
                    </button>
                    <button class="download-btn-confirm" onclick="confirmDownload()">
                        <i class="fas fa-download"></i> Download Now
                    </button>
                </div>
                
                <!-- Progress Bar -->
                <div id="downloadProgress" class="download-progress" style="display: none;">
                    <div class="progress-info">
                        <span id="progressText">Processing...</span>
                        <span id="progressPercent">0%</span>
                    </div>
                    <div class="progress-bar">
                        <div id="progressFill" class="progress-fill"></div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="container" style="position: relative; z-index: 2;">
            <div class="text-center py-5">
                <p style="color: rgba(255, 255, 255, 0.6);">Belum ada foto tersedia</p>
            </div>
        </div>
        @endif
    </section>

    <style>
        /* Animated Background */
        .animated-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        /* Pause animations when section not in view */
        .latest-photos-section:not(.in-view) .bg-circle,
        .latest-photos-section:not(.in-view) .bg-wave {
            animation-play-state: paused;
        }
        
        /* Completely disable animations on low-end devices until section is visible */
        .animations-disabled *,
        .animations-disabled::before,
        .animations-disabled::after {
            animation: none !important;
            transition: none !important;
        }

        .gallery-preview.gallery-paused,
        .gallery-preview.gallery-paused * {
            animation-play-state: paused !important;
        }

        .gallery-preview.gallery-paused.dark-mode::after {
            animation-play-state: paused !important;
        }

        .gallery-preview.gallery-paused .gallery-card-modern,
        .gallery-preview.gallery-paused .gallery-card-modern * {
            pointer-events: none !important;
            cursor: default !important;
            transition: none !important;
        }

        .gallery-preview.gallery-paused .gallery-card-modern:hover,
        .gallery-preview.gallery-paused .gallery-card-modern:hover *,
        .gallery-preview.gallery-paused .gallery-card-modern:hover .gallery-slide-image,
        .gallery-preview.gallery-paused .gallery-card-modern:hover .gallery-slider-dots .dot {
            transform: none !important;
            box-shadow: none !important;
            filter: none !important;
        }
        
        /* Disable animations on all sections when not in view on low-end devices */
        .low-end-device .gallery-preview:not(.in-view) *,
        .low-end-device .gallery-preview:not(.in-view)::before,
        .low-end-device .gallery-preview:not(.in-view)::after {
            animation: none !important;
        }
        
        .low-end-device .latest-photos-section:not(.in-view) *,
        .low-end-device .latest-photos-section:not(.in-view)::before,
        .low-end-device .latest-photos-section:not(.in-view)::after {
            animation: none !important;
        }
        
        /* Reduce expensive effects on low-end devices */
        .low-end-device .gallery-preview.dark-mode .section-title {
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.3) !important;
            animation: none !important;
        }
        
        .low-end-device .gallery-card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }
        
        /* Mobile: Disable all background animations */
        @media (max-width: 768px) {
            .gallery-preview::after,
            .bg-circle,
            .bg-wave {
                animation: none !important;
            }
            
            .section-title {
                animation: none !important;
            }
        }
        
        /* COMPLETELY STOP carousel animations when section not visible */
        .carousel-paused .infinite-carousel-track,
        .carousel-paused .carousel-photo-card,
        .carousel-paused .infinite-carousel-track *,
        .carousel-paused .carousel-photo-card * {
            animation: none !important;
            animation-play-state: paused !important;
            pointer-events: none !important;
            cursor: default !important;
        }
        
        /* Disable ALL hover effects when carousel paused */
        .carousel-paused .carousel-photo-card:hover,
        .carousel-paused .carousel-photo-card:hover *,
        .carousel-paused .carousel-photo-card:hover .carousel-photo-inner,
        .carousel-paused .carousel-photo-card:hover .carousel-photo-image,
        .carousel-paused .carousel-photo-card:hover .carousel-photo-image img,
        .carousel-paused .carousel-photo-card:hover .carousel-photo-glow,
        .carousel-paused .carousel-arrow:hover,
        .carousel-paused .carousel-dot:hover,
        .carousel-paused .action-btn:hover {
            transform: none !important;
            box-shadow: none !important;
            filter: none !important;
            opacity: inherit !important;
            background: inherit !important;
            color: inherit !important;
            scale: 1 !important;
        }
        
        .carousel-paused .connection-canvas {
            display: none !important;
            opacity: 0;
            pointer-events: none;
        }
        
        /* Enable carousel ONLY when section active */
        .carousel-active .infinite-carousel-track,
        .carousel-active .carousel-photo-card {
            animation-play-state: running !important;
        }
        
        .carousel-active .carousel-photo-card,
        .carousel-active .carousel-photo-card * {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
        
        .carousel-active .connection-canvas {
            display: block !important;
            opacity: 1;
        }
        
        /* Navigation controls disabled when paused */
        .carousel-paused .carousel-arrow,
        .carousel-paused .carousel-dot {
            opacity: 0.3 !important;
            pointer-events: none !important;
            cursor: not-allowed !important;
        }
        
        /* Navigation controls enabled when active */
        .carousel-active .carousel-arrow,
        .carousel-active .carousel-dot {
            opacity: 1 !important;
            pointer-events: auto !important;
            cursor: pointer !important;
        }
        
        /* Stop ALL animations when not visible */
        .latest-photos-section:not(.carousel-active) .infinite-carousel-wrapper *,
        .latest-photos-section:not(.carousel-active) .infinite-carousel-wrapper::before,
        .latest-photos-section:not(.carousel-active) .infinite-carousel-wrapper::after {
            animation: none !important;
        }
        
        /* Essential Carousel Styles - Inline (from disabled external CSS) */
        .infinite-carousel-wrapper {
            position: relative;
            width: 100vw;
            left: 50%;
            transform: translateX(-50%);
            overflow: hidden;
            padding: 4rem 0;
            perspective: 1200px;
            perspective-origin: center center;
        }
        
        .infinite-carousel-track {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 500px;
            transform-style: preserve-3d;
        }
        
        .carousel-photo-card {
            position: absolute;
            width: 350px;
            height: 480px;
            transition: all 0.7s cubic-bezier(0.34, 1.2, 0.64, 1);
            transform-style: preserve-3d;
        }
        
        .carousel-photo-card[data-position="active"] {
            opacity: 1;
            transform: translateX(0) translateZ(0) scale(1.1) rotateY(0deg);
            z-index: 10;
        }
        
        .carousel-photo-card[data-position="left-1"] {
            opacity: 0.7;
            transform: translateX(-420px) translateZ(-150px) scale(0.85) rotateY(35deg);
            z-index: 5;
        }
        
        .carousel-photo-card[data-position="right-1"] {
            opacity: 0.7;
            transform: translateX(420px) translateZ(-150px) scale(0.85) rotateY(-35deg);
            z-index: 5;
        }
        
        .carousel-photo-card[data-position="left-2"] {
            opacity: 0.4;
            transform: translateX(-720px) translateZ(-280px) scale(0.7) rotateY(50deg);
            z-index: 2;
        }
        
        .carousel-photo-card[data-position="right-2"] {
            opacity: 0.4;
            transform: translateX(720px) translateZ(-280px) scale(0.7) rotateY(-50deg);
            z-index: 2;
        }
        
        .carousel-photo-card[data-position="hidden"] {
            opacity: 0;
            transform: translateX(0) translateZ(-400px) scale(0.5);
            z-index: 0;
        }
        
        .carousel-photo-inner {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 60px rgba(0, 0, 0, 0.6);
        }
        
        .carousel-photo-image {
            width: 100%;
            height: 320px;
            overflow: hidden;
        }
        
        .carousel-photo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .carousel-photo-info {
            background: linear-gradient(to bottom, #fff 0%, #fafafa 100%);
            padding: 1.5rem;
        }
        
        .carousel-photo-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 0.5rem 0;
        }
        
        .carousel-photo-author {
            font-size: 0.85rem;
            color: #666;
        }
        
        .carousel-arrow {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.6);
            color: #00bcd4;
            border: 2px solid rgba(0, 188, 212, 0.5);
            cursor: pointer;
        }
        
        .carousel-arrow:hover {
            background: #00bcd4;
            color: #000;
        }
        
        .carousel-indicators {
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 2.5rem;
        }
        
        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .carousel-dot.active {
            background: #00bcd4;
            transform: scale(1.3);
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.15) 0%, transparent 70%);
            animation: float 30s ease-in-out infinite;
            transform: translateZ(0);
            will-change: transform;
            backface-visibility: hidden;
        }

        .bg-circle:nth-child(2) {
            animation-delay: -15s;
            animation-duration: 35s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) scale(1) translateZ(0);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1) translateZ(0);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9) translateZ(0);
            }
        }

        .bg-wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 100px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(0, 188, 212, 0.1) 25%, 
                rgba(0, 150, 199, 0.15) 50%, 
                rgba(0, 188, 212, 0.1) 75%, 
                transparent 100%);
            animation: wave 20s linear infinite;
            transform: translateZ(0);
            will-change: transform;
            backface-visibility: hidden;
        }

        @keyframes wave {
            0% {
                transform: translateX(0) translateZ(0);
            }
            100% {
                transform: translateX(-50%) translateZ(0);
            }
        }

        /* Infinite Carousel */
        .infinite-carousel-wrapper {
            position: relative;
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            overflow: hidden;
            padding: 4rem 0;
            perspective: 2500px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Connection Canvas */
        .connection-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            opacity: 0.85;
        }

        .infinite-carousel-track {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            width: 100%;
            height: 580px;
            transform-style: preserve-3d;
            z-index: 2;
        }

        .infinite-carousel-track:hover {
            animation-play-state: paused;
        }

        /* Photo Cards */
        .carousel-photo-card {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 380px;
            height: auto;
            transition: all 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform-style: preserve-3d;
            box-sizing: border-box;
            will-change: transform, opacity;
        }

        /* Pause animation on hover */
        .infinite-carousel-wrapper:hover .carousel-photo-card {
            animation-play-state: paused;
        }

        /* 3D Carousel Positions */
        .carousel-photo-card[data-position="active"] {
            transform: translate(-50%, -50%) translateX(0) translateZ(0) rotateY(0deg) scale(1);
            opacity: 1;
            z-index: 10;
        }

        .carousel-photo-card[data-position="left-1"] {
            transform: translate(-50%, -50%) translateX(-450px) translateZ(-250px) rotateY(35deg) scale(0.82);
            opacity: 0.6;
            z-index: 5;
        }

        .carousel-photo-card[data-position="right-1"] {
            transform: translate(-50%, -50%) translateX(450px) translateZ(-250px) rotateY(-35deg) scale(0.82);
            opacity: 0.6;
            z-index: 5;
        }

        .carousel-photo-card[data-position="left-2"] {
            transform: translate(-50%, -50%) translateX(-850px) translateZ(-450px) rotateY(45deg) scale(0.65);
            opacity: 0.3;
            z-index: 2;
        }

        .carousel-photo-card[data-position="right-2"] {
            transform: translate(-50%, -50%) translateX(850px) translateZ(-450px) rotateY(-45deg) scale(0.65);
            opacity: 0.3;
            z-index: 2;
        }

        .carousel-photo-card[data-position="hidden"] {
            transform: translate(-50%, -50%) translateX(0) translateZ(-700px) scale(0.4);
            opacity: 0;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes cardFadeIn {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .carousel-photo-inner {
            width: 100%;
            max-width: 100%;
            height: 100%;
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.6), 
                        0 5px 15px rgba(0, 0, 0, 0.3);
            background: #fff;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .carousel-photo-card:hover .carousel-photo-inner {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 70px rgba(0, 188, 212, 0.5),
                        0 10px 30px rgba(0, 188, 212, 0.3),
                        0 0 0 1px rgba(0, 188, 212, 0.5);
        }

        .carousel-photo-image {
            width: 100%;
            height: 380px;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
        }

        .carousel-photo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: brightness(0.92) contrast(1.05) saturate(1.1);
        }

        .carousel-photo-card:hover .carousel-photo-image img {
            transform: scale(1.08) rotate(1deg);
            filter: brightness(1) contrast(1.1) saturate(1.2);
        }

        /* Cyan Glow Effect */
        .carousel-photo-glow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, 
                rgba(0, 188, 212, 0.3) 0%, 
                rgba(0, 150, 199, 0.2) 40%,
                transparent 70%);
            opacity: 0;
            transition: opacity 0.6s ease, transform 0.6s ease;
            pointer-events: none;
            mix-blend-mode: screen;
            transform: scale(0.8);
        }

        .carousel-photo-card:hover .carousel-photo-glow {
            opacity: 0.7;
            transform: scale(1.2);
        }

        /* Shimmer Effect */
        .carousel-photo-image::after {
            content: '';
            position: absolute;
            top: -100%;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 255, 255, 0.3) 50%,
                transparent 100%
            );
            transform: rotate(45deg);
            transition: all 0.6s ease;
        }

        .carousel-photo-card:hover .carousel-photo-image::after {
            top: 100%;
            left: 100%;
        }

        /* Action Buttons */
        .carousel-photo-actions {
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

        .carousel-photo-card:hover .carousel-photo-actions {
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

        /* Info Box */
        .carousel-photo-info {
            background: linear-gradient(to bottom, #fff 0%, #fafafa 100%);
            padding: 1.5rem;
            position: relative;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-sizing: border-box;
            overflow: hidden;
            word-wrap: break-word;
        }

        .carousel-photo-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(0, 188, 212, 0.3) 50%,
                transparent 100%
            );
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .carousel-photo-card:hover .carousel-photo-info {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
        }

        .carousel-photo-card:hover .carousel-photo-info::before {
            opacity: 1;
        }

        .carousel-photo-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.8rem;
            letter-spacing: 0.3px;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            line-height: 1.4;
            position: relative;
            display: block;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }

        .carousel-photo-title::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00bcd4, #0097a7);
            transition: width 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .carousel-photo-card:hover .carousel-photo-title {
            color: #fff;
            transform: translateX(4px);
        }

        .carousel-photo-card:hover .carousel-photo-title::after {
            width: 100%;
        }

        .carousel-photo-author {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.4s ease;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }

        .carousel-photo-card:hover .carousel-photo-author {
            color: rgba(255, 255, 255, 0.9);
        }

        .carousel-photo-author i {
            color: #00bcd4;
            transition: all 0.4s ease;
        }

        .carousel-photo-card:hover .carousel-photo-author i {
            color: #00bcd4;
        }

        .carousel-photo-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.1), rgba(0, 150, 199, 0.15));
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: #00bcd4;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .carousel-photo-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .carousel-photo-card:hover .carousel-photo-badge {
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.3), rgba(0, 150, 199, 0.4));
            border-color: rgba(0, 188, 212, 0.8);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.4);
        }

        .carousel-photo-card:hover .carousel-photo-badge::before {
            left: 100%;
        }

        /* Carousel Indicators */
        .carousel-indicators {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4rem;
            margin-top: 1rem;
            position: relative;
            z-index: 10;
            padding: 0 2rem;
        }

        /* Connecting Lines */
        .carousel-indicators::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: calc(100% - 4rem);
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(255, 255, 255, 0.2) 10%,
                rgba(255, 255, 255, 0.2) 90%,
                transparent 100%
            );
            z-index: -1;
        }

        .carousel-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 2;
        }

        .carousel-dot::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0;
            height: 0;
            border-radius: 50%;
            background: #00bcd4;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
        }

        /* Line progress effect */
        .carousel-dot::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            transform: translateY(-50%);
            width: 4rem;
            height: 2px;
            background: linear-gradient(90deg, #00bcd4 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .carousel-dot:last-child::after {
            display: none;
        }

        .carousel-dot.active {
            background: #00bcd4;
            border-color: #00bcd4;
            transform: scale(1.5);
            box-shadow: 0 0 25px rgba(0, 188, 212, 0.8),
                        0 0 50px rgba(0, 188, 212, 0.5),
                        0 0 75px rgba(0, 188, 212, 0.3);
        }

        .carousel-dot.active::before {
            width: 100%;
            height: 100%;
            animation: dotPulse 2s ease-in-out infinite;
        }

        .carousel-dot.active::after {
            opacity: 1;
            animation: lineProgress 0.5s ease-out;
        }

        @keyframes dotPulse {
            0%, 100% {
                opacity: 0.8;
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.3);
            }
        }

        @keyframes lineProgress {
            from {
                width: 0;
                opacity: 1;
            }
            to {
                width: 4rem;
                opacity: 1;
            }
        }

        .carousel-dot:hover {
            background: rgba(0, 188, 212, 0.6);
            border-color: #00bcd4;
            transform: scale(1.3);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.6);
        }

        /* Navigation Arrows */
        .carousel-navigation {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            margin-top: 3.5rem;
            position: relative;
            z-index: 10;
        }

        .carousel-arrow {
            width: 60px;
            height: 60px;
            min-width: 60px;
            min-height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.7));
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
        }

        .carousel-arrow::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border-radius: 50%;
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: scale(0);
        }

        .carousel-arrow::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.4s ease;
        }

        .carousel-arrow i {
            position: relative;
            z-index: 3;
            font-size: 1.3rem;
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }

        .carousel-arrow:hover {
            border-color: #00bcd4;
            transform: scale(1.1) translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 188, 212, 0.3),
                        0 0 20px rgba(0, 188, 212, 0.2);
            border-radius: 50%;
        }

        .carousel-arrow:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .carousel-arrow:hover::after {
            width: 30px;
            height: 30px;
        }

        .carousel-arrow:hover i {
            transform: scale(1.2);
            color: #fff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .prev-arrow:hover i {
            animation: smoothSlideLeft 1.2s ease-in-out infinite;
        }

        .next-arrow:hover i {
            animation: smoothSlideRight 1.2s ease-in-out infinite;
        }

        @keyframes smoothSlideLeft {
            0%, 100% {
                transform: translateX(0) scale(1.2);
            }
            25% {
                transform: translateX(-3px) scale(1.25);
            }
            50% {
                transform: translateX(-6px) scale(1.2);
            }
            75% {
                transform: translateX(-3px) scale(1.25);
            }
        }

        @keyframes smoothSlideRight {
            0%, 100% {
                transform: translateX(0) scale(1.2);
            }
            25% {
                transform: translateX(3px) scale(1.25);
            }
            50% {
                transform: translateX(6px) scale(1.2);
            }
            75% {
                transform: translateX(3px) scale(1.25);
            }
        }

        .carousel-arrow:active {
            transform: scale(0.95) translateY(1px);
            transition: all 0.15s ease;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        }

        /* Ensure perfect circle shape at all times */
        .carousel-arrow,
        .carousel-arrow:hover,
        .carousel-arrow:active,
        .carousel-arrow:focus {
            border-radius: 50% !important;
            aspect-ratio: 1 / 1;
        }

        .carousel-arrow:active::before {
            transform: scale(0.9);
            opacity: 0.8;
        }

        .carousel-arrow:active i {
            transform: scale(0.9);
        }

        /* Ripple effect on click */
        .carousel-arrow.clicked::after {
            animation: ripple 0.6s ease-out;
        }

        @keyframes ripple {
            0% {
                width: 0;
                height: 0;
                opacity: 1;
            }
            100% {
                width: 80px;
                height: 80px;
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .infinite-carousel-wrapper {
                perspective: 1500px;
                padding: 3rem 0;
            }

            .infinite-carousel-track {
                height: 480px;
            }

            .carousel-photo-card {
                width: 300px;
            }

            .carousel-photo-card[data-position="active"] {
                transform: translate(-50%, -50%) translateX(0) translateZ(0) rotateY(0deg) scale(1);
            }

            .carousel-photo-card[data-position="left-1"] {
                transform: translate(-50%, -50%) translateX(-350px) translateZ(-200px) rotateY(30deg) scale(0.75);
            }

            .carousel-photo-card[data-position="right-1"] {
                transform: translate(-50%, -50%) translateX(350px) translateZ(-200px) rotateY(-30deg) scale(0.75);
            }

            .carousel-photo-card[data-position="left-2"],
            .carousel-photo-card[data-position="right-2"] {
                opacity: 0;
                pointer-events: none;
            }

            .carousel-photo-image {
                height: 340px;
            }

            .carousel-photo-title {
                font-size: 1rem;
            }

            .carousel-photo-author {
                font-size: 0.8rem;
            }

            .carousel-photo-info {
                padding: 1.2rem;
            }

            .carousel-indicators {
                gap: 2.5rem;
                padding: 0 1rem;
            }

            .carousel-dot::after {
                width: 2.5rem;
            }

            @keyframes lineProgress {
                from {
                    width: 0;
                    opacity: 1;
                }
                to {
                    width: 2.5rem;
                    opacity: 1;
                }
            }
        }

        @media (max-width: 480px) {
            .infinite-carousel-wrapper {
                perspective: 1000px;
                padding: 2rem 0;
            }

            .infinite-carousel-track {
                height: 420px;
            }

            .carousel-photo-card {
                width: 260px;
            }

            .carousel-photo-card[data-position="active"] {
                transform: translate(-50%, -50%) translateX(0) translateZ(0) rotateY(0deg) scale(0.95);
            }

            .carousel-photo-card[data-position="left-1"] {
                transform: translate(-50%, -50%) translateX(-280px) translateZ(-150px) rotateY(25deg) scale(0.7);
                opacity: 0.5;
            }

            .carousel-photo-card[data-position="right-1"] {
                transform: translate(-50%, -50%) translateX(280px) translateZ(-150px) rotateY(-25deg) scale(0.7);
                opacity: 0.5;
            }

            .carousel-photo-image {
                height: 300px;
            }

            .carousel-photo-info {
                padding: 1rem;
            }
        }

        /* Photo Lightbox Styles */
        .photo-lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.98);
            z-index: 999999 !important;
            animation: fadeIn 0.3s ease;
        }

        .photo-lightbox.active {
            display: flex;
            flex-direction: column;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Lightbox Header */
        .lightbox-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 1000000 !important;
        }

        .lightbox-info {
            flex: 1;
            min-width: 0;
            position: relative;
            z-index: 1000001 !important;
        }

        .lightbox-info h3 {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            position: relative;
            z-index: 1000001 !important;
        }

        .lightbox-info p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            position: relative;
            z-index: 1000001 !important;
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
            flex-shrink: 0;
            z-index: 1000001 !important;
            position: relative;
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

        #lightboxImage {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
            cursor: grab;
            user-select: none;
            -webkit-user-drag: none;
        }

        #lightboxImage:active {
            cursor: grabbing;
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
            position: relative;
            z-index: 1000000 !important;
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
                width: 55px;
                height: 55px;
                font-size: 1.3rem;
            }
        }

        /* Download Modal Styles */
        .download-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: 100001;
            animation: fadeIn 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .download-modal.active {
            display: flex;
        }

        .download-modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            max-width: 450px;
            width: 90%;
            animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }

        .download-modal-header {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            padding: 1.5rem;
            text-align: center;
            color: #fff;
        }

        .download-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
            }
        }

        .download-modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .download-modal-body {
            padding: 1.5rem;
        }

        .download-photo-preview {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
            background: #f0f0f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .download-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .download-info {
            text-align: center;
        }

        .download-info h4 {
            color: #1a1a1a;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .download-author {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .download-specs {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #00bcd4;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .spec-item i {
            font-size: 1rem;
        }

        /* Download Options Styles */
        .download-options {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .download-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }

        .download-option:hover {
            border-color: #00bcd4;
            background: #f0fdff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.15);
        }

        .download-option.selected {
            border-color: #00bcd4;
            background: linear-gradient(135deg, #f0fdff, #e8f8ff);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.2);
        }

        .option-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 8px;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }

        .download-option.selected .option-icon {
            background: #00bcd4;
            color: white;
        }

        .option-icon i {
            font-size: 1.2rem;
        }

        .option-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .option-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.2rem;
        }

        .option-desc {
            font-size: 0.85rem;
            color: #666;
        }

        .option-check {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            transition: all 0.3s ease;
        }

        .download-option.selected .option-check {
            color: #00bcd4;
        }

        .option-check i {
            font-size: 1.1rem;
        }

        /* Download Progress Bar */
        .download-progress {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .progress-info #progressText {
            color: #333;
            font-weight: 500;
        }

        .progress-info #progressPercent {
            color: #00bcd4;
            font-weight: 600;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #00bcd4, #0097a7);
            border-radius: 4px;
            width: 0%;
            transition: width 0.3s ease;
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .download-modal-footer {
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            display: flex;
            gap: 1rem;
            border-top: 1px solid #e0e0e0;
        }

        .download-btn-cancel,
        .download-btn-confirm {
            flex: 1;
            padding: 0.9rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .download-btn-cancel {
            background: #fff;
            color: #666;
            border: 2px solid #e0e0e0;
        }

        .download-btn-cancel:hover {
            background: #f5f5f5;
            border-color: #999;
            color: #333;
            transform: translateY(-2px);
        }

        .download-btn-confirm {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
        }

        .download-btn-confirm:hover {
            background: linear-gradient(135deg, #0097a7, #00838f);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4);
        }

        .download-btn-confirm:active,
        .download-btn-cancel:active {
            transform: translateY(0);
        }

        /* Responsive Download Modal */
        @media (max-width: 576px) {
            .download-modal-content {
                width: 95%;
            }

            .download-modal-header {
                padding: 1.2rem;
            }

            .download-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .download-modal-header h3 {
                font-size: 1.3rem;
            }

            .download-photo-preview {
                height: 150px;
            }

            .download-info h4 {
                font-size: 1.1rem;
            }

            .download-options {
                gap: 0.6rem;
            }

            .download-option {
                padding: 0.8rem;
            }

            .option-icon {
                width: 35px;
                height: 35px;
                margin-right: 0.8rem;
            }

            .option-icon i {
                font-size: 1rem;
            }

            .option-title {
                font-size: 0.9rem;
            }

            .option-desc {
                font-size: 0.75rem;
            }

            .download-modal-footer {
                flex-direction: column;
                padding: 1rem;
            }

            .download-btn-cancel,
            .download-btn-confirm {
                width: 100%;
            }
        }
    </style>

    <script>
        // OLD CAROUSEL SCRIPT REMOVED - NOW USING 3D CAROUSEL
        // The 3D carousel is loaded from /js/3d-carousel-newest.js

        // Dynamic Connection Lines Animation
        (function() {
            const canvas = document.getElementById('connectionCanvas');
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');
            const wrapper = document.querySelector('.infinite-carousel-wrapper');
            
            // Set canvas size
            function resizeCanvas() {
                canvas.width = wrapper.offsetWidth;
                canvas.height = wrapper.offsetHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);
            
            // Particle system for connection points
            const particles = [];
            const maxParticles = 8;
            
            class Particle {
                constructor(card, index) {
                    this.card = card;
                    this.index = index;
                    this.x = 0;
                    this.y = 0;
                    this.updatePosition();
                }
                
                updatePosition() {
                    if (!this.card) return;
                    const rect = this.card.getBoundingClientRect();
                    const wrapperRect = wrapper.getBoundingClientRect();
                    
                    this.x = rect.left - wrapperRect.left + rect.width / 2;
                    this.y = rect.top - wrapperRect.top + rect.height / 2;
                }
            }
            
            // Initialize particles
            function initParticles() {
                particles.length = 0;
                const cards = document.querySelectorAll('.carousel-photo-card');
                cards.forEach((card, index) => {
                    if (index < maxParticles) {
                        particles.push(new Particle(card, index));
                    }
                });
            }
            
            // Draw connections
            function drawConnections() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Update particle positions
                particles.forEach(p => p.updatePosition());
                
                // Draw lines between visible cards
                particles.forEach((p1, i) => {
                    particles.forEach((p2, j) => {
                        if (i >= j) return;
                        
                        const distance = Math.hypot(p2.x - p1.x, p2.y - p1.y);
                        
                        // Only draw lines between nearby cards
                        if (distance < 600) {
                            const opacity = Math.max(0, 1 - distance / 600);
                            
                            // Create gradient line
                            const gradient = ctx.createLinearGradient(p1.x, p1.y, p2.x, p2.y);
                            gradient.addColorStop(0, `rgba(0, 188, 212, ${opacity * 0.75})`);
                            gradient.addColorStop(0.5, `rgba(0, 150, 199, ${opacity * 0.9})`);
                            gradient.addColorStop(1, `rgba(0, 188, 212, ${opacity * 0.75})`);
                            
                            // Draw line with glow effect
                            ctx.strokeStyle = gradient;
                            ctx.lineWidth = 3;
                            ctx.shadowBlur = 25;
                            ctx.shadowColor = 'rgba(0, 188, 212, 0.8)';
                            
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            
                            // Draw curved line
                            const midX = (p1.x + p2.x) / 2;
                            const midY = (p1.y + p2.y) / 2;
                            const cpY = midY - distance * 0.15; // Control point for curve
                            
                            ctx.quadraticCurveTo(midX, cpY, p2.x, p2.y);
                            ctx.stroke();
                            
                            // Draw connection nodes
                            [p1, p2].forEach(p => {
                                ctx.shadowBlur = 20;
                                ctx.fillStyle = `rgba(0, 188, 212, ${opacity * 0.9})`;
                                ctx.beginPath();
                                ctx.arc(p.x, p.y, 5, 0, Math.PI * 2);
                                ctx.fill();
                                
                                // Inner glow
                                ctx.fillStyle = `rgba(255, 255, 255, ${opacity * 1})`;
                                ctx.beginPath();
                                ctx.arc(p.x, p.y, 2.5, 0, Math.PI * 2);
                                ctx.fill();
                            });
                        }
                    });
                });
                
                ctx.shadowBlur = 0;
            }
            
            // Animation loop with STRICT visibility control
            let isAnimating = true;
            let animationFrameId = null;
            let lastDrawTime = 0;
            
            function animate() {
                // STRICT CHECK: Only animate if section has carousel-active class
                const section = document.querySelector('.latest-photos-section');
                const isCarouselActive = section && section.classList.contains('carousel-active');
                
                if (isCarouselActive && isAnimating) {
                    // Draw connections ONLY when active
                    const now = Date.now();
                    if (now - lastDrawTime > 16) { // ~60fps
                        drawConnections();
                        lastDrawTime = now;
                    }
                } else {
                    // COMPLETELY CLEAR canvas when not active
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
                
                animationFrameId = requestAnimationFrame(animate);
            }
            
            // Initialize and start
            setTimeout(() => {
                initParticles();
                animate();
            }, 500);
            
            // Reinitialize on carousel change (ONLY when carousel-active)
            setInterval(() => {
                const section = document.querySelector('.latest-photos-section');
                if (section && section.classList.contains('carousel-active')) {
                    initParticles();
                }
            }, 100);
            
            // Stop animation when page is hidden
            document.addEventListener('visibilitychange', () => {
                isAnimating = !document.hidden;
                if (document.hidden) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
            });
        })();

        // Share Photo Function
        let currentShareData = {};
        
        function sharePhoto(title, url, imageUrl, author) {
            // Store share data
            currentShareData = {
                title: title,
                url: url,
                imageUrl: imageUrl,
                author: author
            };
            
            // Store photo data in sessionStorage for URL sharing
            if (imageUrl && author) {
                const photoData = {
                    title: title,
                    imageUrl: imageUrl,
                    author: author
                };
                sessionStorage.setItem('sharedPhotoData', JSON.stringify(photoData));
            }
            
            // Open share modal
            openShareModal(title, url);
        }
        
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
        
        // Close modal on background click
        document.getElementById('shareModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeShareModal();
            }
        });

        function fallbackShare(url) {
            // Copy URL to clipboard
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    // Show notification
                    showNotification('Link copied to clipboard!');
                }).catch(() => {
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = url;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    showNotification('Link copied to clipboard!');
                });
            }
        }

        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #00bcd4, #0097a7);
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0, 188, 212, 0.4);
                z-index: 10000;
                animation: slideIn 0.3s ease-out;
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Add animations for notification
        const style = document.createElement('style');
        style.textContent = `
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
        document.head.appendChild(style);

        // Photo Lightbox Functions
        let currentPhotoUrl = '';
        let currentPhotoTitle = '';
        let currentPhotoAuthor = '';
        let currentPhotoId = null;
        let currentZoom = 1;
        let currentRotation = 0;
        let isDragging = false;
        let startX = 0;
        let startY = 0;
        let translateX = 0;
        let translateY = 0;

        function openPhotoLightbox(imageUrl, title, author, photoId = null) {
            const lightbox = document.getElementById('photoLightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            const lightboxTitle = document.getElementById('lightboxTitle');
            const lightboxAuthor = document.getElementById('lightboxAuthor');

            currentPhotoUrl = imageUrl;
            currentPhotoTitle = title;
            currentPhotoAuthor = author;
            currentPhotoId = photoId;
            currentZoom = 1;
            currentRotation = 0;
            translateX = 0;
            translateY = 0;

            lightboxImage.src = imageUrl;
            lightboxTitle.textContent = title;
            lightboxAuthor.innerHTML = '<i class="fas fa-user"></i> ' + author;

            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';

            updateImageTransform();
        }

        function closePhotoLightbox() {
            const lightbox = document.getElementById('photoLightbox');
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
            
            // Reset image
            currentZoom = 1;
            currentRotation = 0;
            translateX = 0;
            translateY = 0;
        }

        function zoomIn() {
            currentZoom += 0.2;
            if (currentZoom > 3) currentZoom = 3;
            updateImageTransform();
        }

        function zoomOut() {
            currentZoom -= 0.2;
            if (currentZoom < 0.5) currentZoom = 0.5;
            updateImageTransform();
        }

        function resetZoom() {
            currentZoom = 1;
            currentRotation = 0;
            translateX = 0;
            translateY = 0;
            updateImageTransform();
        }

        function rotateImage() {
            currentRotation += 90;
            if (currentRotation >= 360) currentRotation = 0;
            updateImageTransform();
        }

        function updateImageTransform() {
            const lightboxImage = document.getElementById('lightboxImage');
            lightboxImage.style.transform = `scale(${currentZoom}) rotate(${currentRotation}deg) translate(${translateX}px, ${translateY}px)`;
        }

        function downloadCurrentPhoto() {
            if (!currentPhotoUrl) return;
            
            // Download original file
            fetch(currentPhotoUrl)
                .then(response => response.blob())
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = (currentPhotoTitle || 'photo') + '.jpg';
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
                    link.href = currentPhotoUrl;
                    link.download = (currentPhotoTitle || 'photo') + '.jpg';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showDownloadNotification();
                });
        }
        
        function shareCurrentPhoto() {
            if (!currentPhotoUrl) return;
            
            // Use stored photo data
            const title = currentPhotoTitle;
            const author = currentPhotoAuthor;
            const shareUrl = currentPhotoId ? 
                window.location.origin + '?photo=' + currentPhotoId : 
                currentPhotoUrl;
            
            // Use existing share function
            sharePhoto(title, shareUrl, currentPhotoUrl, author);
        }

        // Download Modal Functions
        // Direct download function - No modal, just download original file
        function openDownloadModal(imageUrl, title, author) {
            // Download original file directly
            fetch(imageUrl)
                .then(response => response.blob())
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = title + '.jpg';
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
                    link.href = imageUrl;
                    link.download = title + '.jpg';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showDownloadNotification();
                });
        }
        
        // Elegant Download Notification (Same as galleries page)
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
        
        // Legacy functions - kept for compatibility but not used
        let currentDownloadData = {};
        let selectedQuality = 'full';
        function selectDownloadOption(quality) { }
        function closeDownloadModal() { }
        function confirmDownload() { return; }
        function showProgressBar() { return; }
        function updateProgress(percent, text) { return; }
        function downloadDirect(imageUrl, filename) { return; }
        function downloadWithCompression(imageUrl, filename, quality) { return; }
        
        /* Legacy download functions - NOT USED ANYMORE
        function downloadDirectOld(imageUrl, filename) {
            updateProgress(20, 'Preparing download...');
            
            setTimeout(() => {
                updateProgress(50, 'Downloading file...');
                
                // Method 1: Try server-side download first
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                const token = csrfToken ? csrfToken.getAttribute('content') : '';
                
                const formData = new FormData();
                formData.append('_token', token);
                formData.append('image_url', imageUrl);
                formData.append('filename', filename.replace('.jpg', ''));
                
                fetch('/download-original', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Server download failed');
                    }
                    return response.blob();
                })
                .then(blob => {
                    updateProgress(80, 'Preparing download...');
                    
                    // Create download link
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    link.style.display = 'none';
                    
                    // Force download
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    updateProgress(100, 'Download complete!');
                    
                    // Clean up
                    setTimeout(() => {
                        window.URL.revokeObjectURL(url);
                        closeDownloadModal();
                        showNotification('Full resolution photo downloaded!');
                    }, 500);
                })
                .catch(error => {
                    console.error('Server download failed:', error);
                    updateProgress(60, 'Trying direct download...');
                    
                    // Method 2: Direct download fallback
                    const link = document.createElement('a');
                    link.href = imageUrl;
                    link.download = filename;
                    link.target = '_blank';
                    link.style.display = 'none';
                    
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    updateProgress(100, 'Download complete!');
                    
                    setTimeout(() => {
                        closeDownloadModal();
                        showNotification('Full resolution photo downloaded!');
                    }, 500);
                });
            }, 300);
        }
        
        function downloadWithCompression(imageUrl, filename, quality) {
            updateProgress(5, 'Starting compression...');
            
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const token = csrfToken ? csrfToken.getAttribute('content') : '';
            
            // Create form data
            const formData = new FormData();
            formData.append('_token', token);
            formData.append('image_url', imageUrl);
            formData.append('quality', quality);
            formData.append('filename', filename);
            
            updateProgress(15, 'Sending to server...');
            
            // Reduced timeout for faster feedback
            const timeoutId = setTimeout(() => {
                updateProgress(0, 'Request timeout. Trying direct download...');
                downloadDirect(imageUrl, filename + '_' + quality + '.jpg');
            }, 6000); // Reduced to 6 seconds
            
            // Use fetch API with shorter timeout
            fetch('/download-compressed', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: AbortSignal.timeout(5000) // Reduced to 5 seconds
            })
            .then(response => {
                clearTimeout(timeoutId);
                updateProgress(40, 'Compressing image...');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.blob();
            })
            .then(blob => {
                updateProgress(70, 'Preparing download...');
                
                // Log file size for debugging
                console.log(`Compressed file size: ${(blob.size / 1024 / 1024).toFixed(2)} MB`);
                
                // Create download link
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = filename + '_' + quality + '.jpg';
                link.style.display = 'none';
                
                // Force download
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                updateProgress(100, 'Download complete!');
                
                // Clean up
                setTimeout(() => {
                    window.URL.revokeObjectURL(url);
                    closeDownloadModal();
                    showNotification(`Downloaded compressed photo in ${quality} quality!`);
                }, 300);
            })
            .catch(error => {
                clearTimeout(timeoutId);
                console.error('Download error:', error);
                updateProgress(0, 'Server compression failed. Using direct download...');
                
                // Fallback to direct download
                setTimeout(() => {
                    downloadDirect(imageUrl, filename + '_' + quality + '.jpg');
                }, 500);
            });
        }
        */ // End legacy download functions

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            const lightbox = document.getElementById('photoLightbox');
            if (!lightbox.classList.contains('active')) return;

            switch(e.key) {
                case 'Escape':
                    closePhotoLightbox();
                    break;
                case '+':
                case '=':
                    e.preventDefault();
                    zoomIn();
                    break;
                case '-':
                case '_':
                    e.preventDefault();
                    zoomOut();
                    break;
                case '0':
                    e.preventDefault();
                    resetZoom();
                    break;
                case 'r':
                case 'R':
                    e.preventDefault();
                    rotateImage();
                    break;
            }
        });

        // Drag functionality
        const lightboxImage = document.getElementById('lightboxImage');
        
        lightboxImage.addEventListener('mousedown', function(e) {
            if (currentZoom <= 1) return;
            
            isDragging = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            lightboxImage.style.cursor = 'grabbing';
        });

        document.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            
            e.preventDefault();
            translateX = e.clientX - startX;
            translateY = e.clientY - startY;
            updateImageTransform();
        });

        document.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                lightboxImage.style.cursor = 'grab';
            }
        });

        // Mouse wheel zoom
        document.getElementById('photoLightbox').addEventListener('wheel', function(e) {
            if (!this.classList.contains('active')) return;
            
            e.preventDefault();
            
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        });

        // Close on background click
        document.getElementById('photoLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closePhotoLightbox();
            }
        });

        // Auto-open lightbox from URL parameter
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const photoId = urlParams.get('photo');
            
            if (photoId) {
                // Try to get photo data from sessionStorage first
                const storedData = sessionStorage.getItem('sharedPhotoData');
                
                if (storedData) {
                    const photoData = JSON.parse(storedData);
                    
                    // Delay opening to ensure page is fully loaded
                    setTimeout(() => {
                        openPhotoLightbox(photoData.imageUrl, photoData.title, photoData.author, photoData.id);
                        
                        // Clear the stored data
                        sessionStorage.removeItem('sharedPhotoData');
                        
                        // Remove photo parameter from URL without page reload
                        const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                        window.history.replaceState({path: newUrl}, '', newUrl);
                    }, 500);
                } else {
                    // If no stored data, fetch from backend
                    fetch('/api/foto/' + photoId)
                        .then(response => response.json())
                        .then(data => {
                            if (data && data.image_url) {
                                setTimeout(() => {
                                    openPhotoLightbox(data.image_url, data.judul, data.uploader_name, data.id);
                                    
                                    // Remove photo parameter from URL
                                    const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                                    window.history.replaceState({path: newUrl}, '', newUrl);
                                }, 500);
                            }
                        })
                        .catch(error => {
                            console.log('Error loading photo:', error);
                        });
                }
            }
        });
    </script>

    <!-- Categories Section - Ultra Modern -->
    <section class="categories-section-premium">
        <div class="categories-background-overlay"></div>
        <div class="categories-particles">
            <div class="cat-particle"></div>
            <div class="cat-particle"></div>
            <div class="cat-particle"></div>
            <div class="cat-particle"></div>
            <div class="cat-particle"></div>
        </div>
        <div class="container" style="position: relative; z-index: 2;">
            <h2 class="section-title-premium">NEWEST CATEGORIES</h2>
            <p class="section-subtitle-premium">Explore photos by your favorite categories</p>
            
            @php
                $categories = \App\Models\Kategori::withCount(['fotos', 'galleries'])
                    ->orderBy('updated_at', 'desc')
                    ->limit(4)
                    ->get();
            @endphp
            
            <div class="row g-4">
                @forelse($categories as $category)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="category-card">
                            <div class="category-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <h4>{{ $category->nama }}</h4>
                            <div class="category-stats">
                                <span><i class="fas fa-images"></i> {{ $category->fotos_count }} {{ $category->fotos_count === 1 ? 'Photo' : 'Photos' }}</span>
                                <span><i class="fas fa-folder"></i> {{ $category->galleries_count }} {{ $category->galleries_count === 1 ? 'Gallery' : 'Galleries' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No categories available yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <style>
        /* Premium Categories Section */
        .categories-section-premium {
            padding: 8rem 0;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0a0a0a 100%);
            position: relative;
            z-index: 10;
            overflow: hidden;
        }
        
        .categories-background-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 188, 212, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 188, 212, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            z-index: 0;
        }
        
        /* Floating particles */
        .categories-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        .cat-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(0, 188, 212, 0.6);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.8);
            animation: floatParticle 15s linear infinite;
        }
        
        .cat-particle:nth-child(1) { left: 20%; animation-delay: 0s; }
        .cat-particle:nth-child(2) { left: 40%; animation-delay: 3s; }
        .cat-particle:nth-child(3) { left: 60%; animation-delay: 6s; }
        .cat-particle:nth-child(4) { left: 80%; animation-delay: 9s; }
        .cat-particle:nth-child(5) { left: 50%; animation-delay: 12s; }
        
        .section-title-premium {
            font-size: 3.5rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 5px;
            background: linear-gradient(135deg, #ffffff 0%, #00bcd4 50%, #ffffff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradientFlow 8s ease infinite;
            position: relative;
            text-shadow: 0 0 40px rgba(0, 188, 212, 0.5);
        }
        
        .section-subtitle-premium {
            text-align: center;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.2rem;
            margin-bottom: 4rem;
            font-weight: 300;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .category-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5),
                        inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid rgba(0, 188, 212, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        /* Gradient border animation */
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 24px;
            padding: 2px;
            background: linear-gradient(135deg, #00bcd4, #ffffff, #00bcd4);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, 
                          linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.6s ease;
            background-size: 200% 100%;
            animation: borderGlow 3s linear infinite;
        }
        
        @keyframes borderGlow {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .category-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.25),
                        0 5px 15px rgba(0, 0, 0, 0.3);
            border-color: rgba(0, 188, 212, 0.4);
            background: rgba(255, 255, 255, 0.07);
        }
        
        .category-card:hover::before {
            opacity: 1;
        }

        .category-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            transition: all 0.5s ease;
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.3);
            position: relative;
        }
        
        /* Subtle glow effect */
        .category-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            opacity: 0.3;
            animation: iconPulse 3s ease-in-out infinite;
        }
        
        @keyframes iconPulse {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.3;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.15);
                opacity: 0;
            }
        }

        .category-card:hover .category-icon {
            transform: scale(1.05);
            box-shadow: 0 10px 35px rgba(0, 188, 212, 0.4);
        }

        .category-icon i {
            font-size: 2.5rem;
            color: var(--light);
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.3));
        }

        .category-card h4 {
            font-size: 1.4rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            transition: all 0.4s ease;
        }
        
        .category-card:hover h4 {
            color: #00bcd4;
            text-shadow: 0 0 10px rgba(0, 188, 212, 0.4);
        }

        .category-stats {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .category-stats span {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 20px;
            transition: all 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .category-card:hover .category-stats span {
            background: rgba(0, 188, 212, 0.2);
            border-color: rgba(0, 188, 212, 0.4);
            color: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
        }

        .category-stats i {
            color: #00bcd4;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-title-premium {
                font-size: 2.5rem;
                letter-spacing: 3px;
            }
            
            .section-subtitle-premium {
                font-size: 1rem;
            }
            
            .category-card {
                padding: 2rem 1.5rem;
            }
            
            .category-icon {
                width: 70px;
                height: 70px;
            }
            
            .category-icon i {
                font-size: 2rem;
            }
        }
    </style>

    <!-- Agenda Section - Redesigned -->
    <section id="agenda" style="padding: 6rem 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); position: relative; overflow: hidden; z-index: 10;">
        <!-- Background decoration -->
        <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0, 188, 212, 0.1) 0%, transparent 70%); border-radius: 50%; z-index: 0;"></div>
        <div style="position: absolute; bottom: -150px; left: -150px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(0, 188, 212, 0.08) 0%, transparent 70%); border-radius: 50%; z-index: 0;"></div>
        
        <div class="container" style="position: relative; z-index: 1;">
            <h2 class="section-title" style="color: #1a1a1a;">RECENT EVENTS</h2>
            <p class="section-subtitle" style="color: #666;">Stay updated with our latest activities and events</p>
            
            @php
                // Get recent agendas (both upcoming and recent past events)
                $upcomingAgendas = \App\Models\Agenda::with(['category', 'petugasCreator'])
                    ->where('status', 'upcoming')
                    ->orderBy('date', 'asc')
                    ->limit(4)
                    ->get();
            @endphp
            
            @if($upcomingAgendas->count() > 0)
                <div class="row g-4 mb-5">
                    @foreach($upcomingAgendas as $agenda)
                        <div class="col-lg-3 col-md-6">
                            <div class="agenda-card-summary">
                                <div class="agenda-header-compact">
                                    <div class="agenda-icon-circle">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="agenda-date-compact">
                                        <div class="date-number">{{ $agenda->date->format('d') }}</div>
                                        <div class="date-month">{{ $agenda->date->format('M Y') }}</div>
                                    </div>
                                </div>
                                <div class="agenda-content-compact">
                                    @if($agenda->category)
                                        <span class="agenda-category-tag">
                                            <i class="fas fa-tag"></i> {{ $agenda->category->name }}
                                        </span>
                                    @endif
                                    <h4 class="agenda-title-compact">{{ Str::limit($agenda->title, 45) }}</h4>
                                    <div class="agenda-meta-compact">
                                        <span class="meta-item"><i class="fas fa-clock"></i> {{ $agenda->time_range }}</span>
                                        <span class="meta-item"><i class="fas fa-map-marker-alt"></i> {{ Str::limit($agenda->location, 25) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <p style="color: #999; font-size: 1.1rem;">No upcoming events at the moment</p>
                </div>
            @endif
            
            <!-- Interactive Button to Agenda Public -->
            <div class="text-center mt-5">
                <a href="{{ route('agenda.public') }}" class="btn-view-all-agenda">
                    <span class="btn-text">View All Events</span>
                    <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                    <span class="btn-shine"></span>
                </a>
            </div>
        </div>
    </section>

    <style>
        /* Agenda Card Summary Styles - Compact & Sleek */
        .agenda-card-summary {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15),
                        0 2px 8px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(0, 188, 212, 0.15);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .agenda-card-summary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 4px;
            height: 0;
            background: linear-gradient(180deg, #00bcd4 0%, #0097a7 100%);
            transform: translateY(-50%);
            transition: height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .agenda-card-summary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(0, 188, 212, 0.2),
                        0 3px 12px rgba(0, 0, 0, 0.15);
            border-color: rgba(0, 188, 212, 0.3);
        }

        .agenda-card-summary:hover::before {
            height: 100%;
        }

        .agenda-header-compact {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(0, 188, 212, 0.1);
        }

        .agenda-icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
            flex-shrink: 0;
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: iconPulseSubtle 3s ease-in-out infinite;
            transform-origin: center;
        }

        .agenda-icon-circle i {
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
        }

        .agenda-card-summary:hover .agenda-icon-circle {
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.5);
            transform: scale(1.05) translateY(-2px);
            animation: iconPulseActive 1.5s ease-in-out infinite;
        }

        .agenda-card-summary:hover .agenda-icon-circle i {
            transform: scale(1.15) rotate(5deg);
        }

        .agenda-card-summary:active .agenda-icon-circle {
            transform: scale(0.98);
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.4);
        }

        .agenda-card-summary:active .agenda-icon-circle i {
            transform: scale(1.05) rotate(0deg);
        }

        @keyframes iconPulseSubtle {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
            }
            50% {
                box-shadow: 0 6px 22px rgba(0, 188, 212, 0.45);
            }
        }

        @keyframes iconPulseActive {
            0%, 100% {
                box-shadow: 0 8px 30px rgba(0, 188, 212, 0.5);
            }
            50% {
                box-shadow: 0 12px 40px rgba(0, 188, 212, 0.6);
            }
        }

        .agenda-date-compact {
            flex: 1;
        }

        .date-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1;
            margin-bottom: 0.2rem;
        }

        .date-month {
            font-size: 0.85rem;
            font-weight: 600;
            color: #00bcd4;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .agenda-content-compact {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .agenda-category-tag {
            display: inline-block;
            background: rgba(0, 188, 212, 0.1);
            color: #00bcd4;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
        }

        .agenda-category-tag i {
            margin-right: 0.3rem;
        }

        .agenda-title-compact {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.4;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .agenda-meta-compact {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .agenda-meta-compact .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            padding: 0.4rem 0.8rem;
            background: rgba(0, 188, 212, 0.05);
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .agenda-card-summary:hover .meta-item {
            background: rgba(0, 188, 212, 0.08);
        }

        .agenda-meta-compact i {
            color: #00bcd4;
            font-size: 0.9rem;
        }

        /* Interactive Button Styles */
        .btn-view-all-agenda {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 1.2rem 3rem;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            border-radius: 50px;
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.3);
            transition: all 0.4s ease;
            overflow: hidden;
            letter-spacing: 0.5px;
        }

        .btn-view-all-agenda::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-view-all-agenda:hover::before {
            left: 100%;
        }

        .btn-view-all-agenda:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(0, 188, 212, 0.4);
            color: white;
        }

        .btn-text {
            position: relative;
            z-index: 1;
        }

        .btn-icon {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .btn-view-all-agenda:hover .btn-icon {
            transform: translateX(5px);
        }

        .btn-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 30%;
            height: 100%;
            background: rgba(255, 255, 255, 0.4);
            filter: blur(15px);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                left: -100%;
            }
            50%, 100% {
                left: 150%;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .agenda-card-summary {
                padding: 1.2rem;
            }

            .agenda-icon-circle {
                width: 45px;
                height: 45px;
                font-size: 1.1rem;
            }

            .date-number {
                font-size: 1.5rem;
            }

            .agenda-title-compact {
                font-size: 1rem;
            }

            .btn-view-all-agenda {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
        }

        .feature-card-modern:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card-modern:hover .feature-icon {
            transform: rotateY(360deg);
        }

        .feature-icon i {
            font-size: 2.5rem;
            color: var(--light);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark);
            letter-spacing: 1px;
        }

        .feature-desc {
            color: var(--gray);
            line-height: 1.8;
            font-size: 0.95rem;
        }
    </style>

    <!-- Top Contributors & Recent Activity Section - Professional Premium -->
    <section class="contributors-activity-section">
        <div class="container">
            <div class="row g-4">
                <!-- Top Contributors -->
                <div class="col-lg-6">
                    <div class="section-header-pro">
                        <div class="section-badge"><i class="fas fa-trophy"></i></div>
                        <h3 class="section-title-pro">TOP CONTRIBUTORS</h3>
                        <p class="section-desc-pro">Our most active contributors</p>
                    </div>
                    @php
                        $topContributors = \App\Models\Petugas::withCount(['fotos', 'galleries'])
                            ->where('status', 'aktif')
                            ->having('fotos_count', '>', 0)
                            ->orHaving('galleries_count', '>', 0)
                            ->orderBy('fotos_count', 'desc')
                            ->orderBy('galleries_count', 'desc')
                            ->take(5)
                            ->get();
                    @endphp
                    
                    <div class="contributors-list">
                        @forelse($topContributors as $index => $contributor)
                            <div class="contributor-item">
                                <div class="contributor-rank">{{ $index + 1 }}</div>
                                <div class="contributor-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="contributor-info">
                                    <h5>{{ $contributor->name }}</h5>
                                    <p>{{ $contributor->fotos_count }} {{ $contributor->fotos_count === 1 ? 'Photo' : 'Photos' }} • {{ $contributor->galleries_count }} {{ $contributor->galleries_count === 1 ? 'Gallery' : 'Galleries' }}</p>
                                </div>
                                <div class="contributor-badge">
                                    @if($index === 0)
                                        <i class="fas fa-trophy" style="color: #FFD700;"></i>
                                    @elseif($index === 1)
                                        <i class="fas fa-medal" style="color: #C0C0C0;"></i>
                                    @elseif($index === 2)
                                        <i class="fas fa-award" style="color: #CD7F32;"></i>
                                    @else
                                        <i class="fas fa-star" style="color: var(--primary);"></i>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No contributors yet</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="col-lg-6">
                    <div class="section-header-pro">
                        <div class="section-badge"><i class="fas fa-chart-line"></i></div>
                        <h3 class="section-title-pro">RECENT ACTIVITIES</h3>
                        <p class="section-desc-pro">Latest updates from the platform</p>
                    </div>
                    @php
                        // Collect activities from 4 sources: Photos, Galleries, Agendas, Information
                        $activities = collect();
                        
                        // 1. Photos
                        $photos = \App\Models\Foto::with(['petugas'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get()
                            ->map(function($photo) {
                                return [
                                    'type' => 'photo',
                                    'icon' => 'fa-image',
                                    'color' => '#00bcd4',
                                    'user' => $photo->uploader_name,
                                    'action' => 'added a photo',
                                    'title' => $photo->judul,
                                    'created_at' => $photo->created_at
                                ];
                            });
                        
                        // 2. Galleries
                        $galleries = \App\Models\Gallery::with(['petugas'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get()
                            ->map(function($gallery) {
                                return [
                                    'type' => 'gallery',
                                    'icon' => 'fa-images',
                                    'color' => '#9c27b0',
                                    'user' => $gallery->uploader_name,
                                    'action' => 'created a gallery',
                                    'title' => $gallery->judul,
                                    'created_at' => $gallery->created_at
                                ];
                            });
                        
                        // 3. Agendas
                        $agendas = \App\Models\Agenda::with(['petugasCreator'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get()
                            ->map(function($agenda) {
                                $creator = $agenda->petugasCreator ? $agenda->petugasCreator->name : 'Admin';
                                return [
                                    'type' => 'agenda',
                                    'icon' => 'fa-calendar-alt',
                                    'color' => '#ff5722',
                                    'user' => $creator,
                                    'action' => 'scheduled an event',
                                    'title' => $agenda->title,
                                    'created_at' => $agenda->created_at
                                ];
                            });
                        
                        // 4. Information
                        $informations = \App\Models\InformationSection::with(['creator'])
                            ->orderBy('created_at', 'desc')
                            ->take(10)
                            ->get()
                            ->map(function($info) {
                                $creator = $info->creator ? $info->creator->name : 'Admin';
                                return [
                                    'type' => 'information',
                                    'icon' => 'fa-info-circle',
                                    'color' => '#4caf50',
                                    'user' => $creator,
                                    'action' => 'published information',
                                    'title' => $info->title,
                                    'created_at' => $info->created_at
                                ];
                            });
                        
                        // Merge and sort by created_at, take 5 most recent
                        $recentActivities = $activities
                            ->merge($photos)
                            ->merge($galleries)
                            ->merge($agendas)
                            ->merge($informations)
                            ->sortByDesc('created_at')
                            ->take(5);
                    @endphp
                    
                    <div class="activity-list">
                        @forelse($recentActivities as $activity)
                            <div class="activity-item">
                                <div class="activity-icon" style="background: {{ $activity['color'] }}15; color: {{ $activity['color'] }};">
                                    <i class="fas {{ $activity['icon'] }}"></i>
                                </div>
                                <div class="activity-content">
                                    <h5>{{ $activity['user'] }} <span>{{ $activity['action'] }}</span></h5>
                                    <p>{{ Str::limit($activity['title'], 40) }}</p>
                                    <small>{{ $activity['created_at']->diffForHumans() }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No recent activities</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Professional Contributors & Activity Section */
        .contributors-activity-section {
            padding: 8rem 0;
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            position: relative;
            overflow: hidden;
            z-index: 10;
        }
        
        .contributors-activity-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 188, 212, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 188, 212, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.5;
            pointer-events: none;
        }
        
        /* Section Header Professional */
        .section-header-pro {
            margin-bottom: 2.5rem;
            position: relative;
        }
        
        .section-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            border-radius: 14px;
            margin-bottom: 1rem;
            animation: float 3s ease-in-out infinite;
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .section-badge i {
            font-size: 1.8rem;
            color: #ffffff;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }
        
        .section-header-pro:hover .section-badge {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.4),
                        inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .section-title-pro {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
        }
        
        .section-title-pro::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #00bcd4, #0097a7);
            border-radius: 2px;
        }
        
        .section-desc-pro {
            color: #6c757d;
            font-size: 1rem;
            margin-top: 1rem;
            font-weight: 400;
        }
        
        /* Contributors List */
        .contributors-list {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .contributor-item {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.8rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06),
                        0 1px 4px rgba(0, 0, 0, 0.04);
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        
        .contributor-item:hover {
            transform: translateY(-12px) translateX(10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 188, 212, 0.25),
                        0 8px 20px rgba(0, 0, 0, 0.15),
                        inset 0 1px 0 rgba(255, 255, 255, 0.5);
            border-color: rgba(0, 188, 212, 0.5);
            background: #ffffff;
        }

        .contributor-rank {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            color: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.3rem;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 2;
        }
        
        /* Pulsing ring animation */
        .contributor-rank::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            border-radius: 12px;
            border: 2px solid #00bcd4;
            opacity: 0;
            transition: all 0.6s ease;
        }
        
        .contributor-item:hover .contributor-rank {
            transform: scale(1.2) rotate(10deg);
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.5),
                        inset 0 2px 0 rgba(255, 255, 255, 0.4),
                        0 0 20px rgba(0, 188, 212, 0.4);
            animation: rankPulse 1.5s ease infinite;
        }
        
        .contributor-item:hover .contributor-rank::before {
            width: 140%;
            height: 140%;
            opacity: 0.5;
            animation: ringPulse 1.5s ease infinite;
        }
        
        @keyframes rankPulse {
            0%, 100% { transform: scale(1.2) rotate(10deg); }
            50% { transform: scale(1.25) rotate(10deg); }
        }
        
        @keyframes ringPulse {
            0% {
                width: 140%;
                height: 140%;
                opacity: 0.5;
            }
            100% {
                width: 180%;
                height: 180%;
                opacity: 0;
            }
        }

        .contributor-avatar {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 50%, #006d7a 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.25),
                        inset 0 2px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            z-index: 2;
        }
        
        .contributor-item:hover .contributor-avatar {
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.3),
                        inset 0 2px 0 rgba(255, 255, 255, 0.25);
        }

        .contributor-info {
            flex: 1;
        }

        .contributor-info h5 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0.4rem;
            transition: color 0.3s ease;
        }
        
        .contributor-item:hover .contributor-info h5 {
            color: #00bcd4;
        }

        .contributor-info p {
            font-size: 0.9rem;
            color: #6c757d;
            margin: 0;
            display: flex;
            gap: 0.8rem;
            align-items: center;
        }
        
        .contributor-info p::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 4px;
            background: #00bcd4;
            border-radius: 50%;
        }

        .contributor-badge {
            font-size: 2rem;
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
            position: relative;
            z-index: 2;
        }
        
        .contributor-item:hover .contributor-badge {
            transform: scale(1.3) rotate(20deg) translateY(-5px);
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.3))
                    drop-shadow(0 0 15px rgba(255, 215, 0, 0.5));
            animation: badgeBounce 0.8s ease infinite;
        }
        
        @keyframes badgeBounce {
            0%, 100% { transform: scale(1.3) rotate(20deg) translateY(-5px); }
            50% { transform: scale(1.35) rotate(25deg) translateY(-8px); }
        }

        /* Activity List */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .activity-item {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.8rem;
            display: flex;
            gap: 1.2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06),
                        0 1px 4px rgba(0, 0, 0, 0.04);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        /* Slide effect */
        .activity-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #00bcd4, #0097a7);
            transform: scaleY(0);
            transition: transform 0.4s ease;
        }

        .activity-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 188, 212, 0.15),
                        0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 188, 212, 0.3);
        }
        
        .activity-item:hover::after {
            transform: scaleY(1);
        }

        .activity-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.1), rgba(0, 151, 167, 0.15));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00bcd4;
            font-size: 1.4rem;
            flex-shrink: 0;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.15);
            position: relative;
        }
        
        .activity-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            border-radius: 14px;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .activity-item:hover .activity-icon {
            transform: scale(1.15) rotate(-8deg);
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            color: #ffffff;
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.3);
        }
        
        .activity-icon i {
            position: relative;
            z-index: 1;
        }

        .activity-content {
            flex: 1;
        }

        .activity-content h5 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }
        
        .activity-item:hover .activity-content h5 {
            color: #00bcd4;
        }

        .activity-content h5 span {
            font-weight: 400;
            color: #6c757d;
        }

        .activity-content p {
            font-size: 0.95rem;
            color: #495057;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .activity-content small {
            font-size: 0.85rem;
            color: #00bcd4;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .activity-content small::before {
            content: '⏱';
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-title-pro {
                font-size: 1.8rem;
            }
            
            .contributor-item,
            .activity-item {
                padding: 1.5rem;
            }
            
            .contributor-rank {
                width: 42px;
                height: 42px;
                font-size: 1.1rem;
            }
            
            .contributor-avatar {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }
            
            .activity-icon {
                width: 46px;
                height: 46px;
            }
            
            .activity-icon::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 100%;
                height: 100%;
                border-radius: 14px;
                background: linear-gradient(135deg, #00bcd4, #0097a7);
                opacity: 0;
                transition: opacity 0.4s ease;
            }
            
            .activity-item:hover .activity-icon {
                transform: scale(1.15) rotate(-8deg);
                background: linear-gradient(135deg, #00bcd4, #0097a7);
                color: #ffffff;
                box-shadow: 0 6px 20px rgba(0, 188, 212, 0.3);
            }
            
            .activity-icon i {
                position: relative;
                z-index: 1;
            }

            .activity-content {
                flex: 1;
            }

            .activity-content h5 {
                font-size: 1.05rem;
                font-weight: 700;
                color: #1a1a2e;
                margin-bottom: 0.5rem;
                transition: color 0.3s ease;
            }
            
            .activity-item:hover .activity-content h5 {
                color: #00bcd4;
            }

            .activity-content h5 span {
                font-weight: 400;
                color: #6c757d;
            }

            .activity-content p {
                font-size: 0.95rem;
                color: #495057;
                margin-bottom: 0.5rem;
                line-height: 1.6;
            }

            .activity-content small {
                font-size: 0.85rem;
                color: #00bcd4;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
            }
            
            .activity-content small::before {
                content: '⏱';
                font-size: 0.9rem;
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .section-title-pro {
                    font-size: 1.8rem;
                }
                
                .contributor-item,
                .activity-item {
                    padding: 1.5rem;
                }
                
                .contributor-rank {
                    width: 42px;
                    height: 42px;
                    font-size: 1.1rem;
                }
                
                .contributor-avatar {
                    width: 50px;
                    height: 50px;
                    font-size: 1.5rem;
                }
                
                .activity-icon {
                    width: 46px;
                    height: 46px;
                    font-size: 1.2rem;
                }
            }
        </style>

        <!-- Stats Section - Enhanced with Animation -->
        <section id="stats-section" style="padding: 6rem 0; background: var(--dark); color: var(--light); position: relative; overflow: hidden; z-index: 10;">
            <div class="stats-bg"></div>
            <div class="container" style="position: relative; z-index: 2;">
                <div class="row text-center justify-content-center">
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\Foto::count() }}">0</div>
                            <p class="stat-label">PHOTOS</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\Gallery::count() }}">0</div>
                            <p class="stat-label">GALLERIES</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\Agenda::count() }}">0</div>
                            <p class="stat-label">EVENTS</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\Kategori::count() }}">0</div>
                            <p class="stat-label">CATEGORIES</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\User::count() }}">0</div>
                            <p class="stat-label">USERS</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number" data-count="{{ \App\Models\Petugas::where('status', 'aktif')->count() }}">0</div>
                            <p class="stat-label">ADMINS</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
        // Counter Animation with Intersection Observer
        document.addEventListener('DOMContentLoaded', function() {
            const statsSection = document.getElementById('stats-section');
            const statNumbers = document.querySelectorAll('.stat-number');
            let hasAnimated = false;

            function animateCounter(element) {
                const target = parseInt(element.getAttribute('data-count'));
                const flickerCount = 25; // More flickers for smoother effect
                const flickerSpeed = 30; // Faster speed
                let flickerIndex = 0;

                // Smooth cubic-bezier easing
                element.style.transition = 'all 0.2s cubic-bezier(0.4, 0.0, 0.2, 1)';

                // Random flicker phase with gradual blur/scale reduction
                const flickerInterval = setInterval(() => {
                    const randomNum = Math.floor(Math.random() * (target * 2));
                    element.textContent = randomNum;
                    
                    // Gradual reduction of effects for smooth transition
                    const progress = flickerIndex / flickerCount;
                    const blurAmount = 3 * (1 - progress); // 3px → 0px gradually
                    const scaleAmount = 1 + (0.15 * (1 - progress)); // 1.15 → 1.0 gradually
                    
                    element.style.filter = `blur(${blurAmount}px)`;
                    element.style.transform = `scale(${scaleAmount})`;
                    
                    flickerIndex++;

                    if (flickerIndex >= flickerCount) {
                        clearInterval(flickerInterval);
                        // Final smooth reveal
                        setTimeout(() => {
                            element.style.filter = 'blur(0px)';
                            element.style.transform = 'scale(1)';
                            element.textContent = target;
                        }, 50);
                    }
                }, flickerSpeed);
            }

            // Intersection Observer for scroll detection
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Reset and animate every time section comes into view
                        statNumbers.forEach(stat => {
                            stat.textContent = '0';
                            setTimeout(() => animateCounter(stat), 100);
                        });
                    }
                });
            }, {
                threshold: 0.3 // Trigger when 30% of section is visible
            });

            observer.observe(statsSection);
        });
        </script>

        <style>
            .stats-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(0, 188, 212, 0.1), transparent);
                opacity: 0.3;
            }

            .stat-item {
                padding: 2rem 1rem;
                transition: transform 0.3s ease;
            }

            .stat-item:hover {
                transform: translateY(-10px);
            }

            .stat-number {
                font-size: 4rem;
                font-weight: 800;
                color: var(--primary);
                margin-bottom: 0.5rem;
                line-height: 1;
                will-change: filter, transform;
                transition: filter 0.25s cubic-bezier(0.4, 0.0, 0.2, 1), 
                            transform 0.25s cubic-bezier(0.4, 0.0, 0.2, 1);
            }

            .stat-label {
                font-size: 0.95rem;
                font-weight: 600;
                letter-spacing: 2px;
                color: rgba(255, 255, 255, 0.7);
                margin: 0;
            }

            @media (max-width: 768px) {
                .stat-number {
                    font-size: 2.5rem;
                }
            }
        </style>

        <!-- About Us Section -->
        <section id="informasi" class="about-section">
            <div class="about-bg"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="about-content">
                            <h2 class="section-title text-start mb-4">ABOUT US</h2>
                            <p class="about-text">SMKN 4 Gallery is a digital photo gallery platform specifically designed for SMKN 4 students and teachers. We provide the best solution to access, interact, and download school activity photos easily and securely from anywhere.</p>
                            
                            <div class="about-features">
                                <div class="about-feature-item">
                                    <div class="about-feature-icon">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <div class="about-feature-content">
                                        <h5>Easy Access & Download</h5>
                                        <p>Access and download school photo collections anytime, anywhere with ease</p>
                                    </div>
                                </div>
                                <div class="about-feature-item">
                                    <div class="about-feature-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="about-feature-content">
                                        <h5>Interactive Community</h5>
                                        <p>Engage with others through likes, comments, and share precious moments</p>
                                    </div>
                                </div>
                                <div class="about-feature-item">
                                    <div class="about-feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="about-feature-content">
                                        <h5>Guaranteed Security</h5>
                                        <p>Your privacy and data security are our top priority with secure storage</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="about-cta">
                                <a href="http://127.0.0.1:8000/information_public" class="btn-see-more">
                                    <span class="btn-text">Learn More About School</span>
                                    <span class="btn-icon">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                    <span class="btn-shine"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            /* About Section Base */
            .about-section {
                padding: 8rem 0;
                background: #f8f9fa;
                position: relative;
                z-index: 10;
                overflow: hidden;
            }
            
            .about-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(0, 188, 212, 0.03), transparent);
                pointer-events: none;
            }
            
            .about-bg::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -10%;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(0, 188, 212, 0.08) 0%, transparent 70%);
                border-radius: 50%;
            }
            
            .about-content {
                position: relative;
                z-index: 2;
                padding: 3rem;
                background: white;
                border-radius: 20px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
                border: 1px solid rgba(0, 188, 212, 0.1);
                transition: all 0.4s ease;
            }
            
            .about-content:hover {
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
                transform: translateY(-5px);
            }

            .about-text {
                font-size: 1.1rem;
                color: var(--gray);
                line-height: 1.8;
                margin-bottom: 2.5rem;
                text-align: left;
            }

            .about-features {
                display: flex;
                flex-direction: column;
                gap: 1.8rem;
                margin-bottom: 3rem;
            }

            .about-feature-item {
                display: flex;
                align-items: flex-start;
                gap: 1.5rem;
                padding: 1.5rem;
                background: linear-gradient(135deg, rgba(0, 188, 212, 0.02), rgba(0, 188, 212, 0.05));
                border-radius: 12px;
                border-left: 3px solid transparent;
                transition: all 0.3s ease;
            }
            
            .about-feature-item:hover {
                border-left-color: var(--primary);
                background: linear-gradient(135deg, rgba(0, 188, 212, 0.05), rgba(0, 188, 212, 0.08));
                transform: translateX(5px);
            }

            .about-feature-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, var(--primary), #00e5ff);
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
                box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
            }

            .about-feature-item:hover .about-feature-icon {
                transform: scale(1.1) rotate(-5deg);
                box-shadow: 0 8px 25px rgba(0, 188, 212, 0.5);
            }

            .about-feature-icon i {
                color: var(--light);
                font-size: 1.5rem;
            }

            .about-feature-content h5 {
                font-size: 1.15rem;
                font-weight: 700;
                color: var(--dark);
                margin-bottom: 0.5rem;
            }

            .about-feature-content p {
                color: var(--gray);
                margin: 0;
                font-size: 0.95rem;
                line-height: 1.6;
            }

            /* See More Button */
            .about-cta {
                margin-top: 3rem;
                display: flex;
                justify-content: flex-start;
            }

            .btn-see-more {
                position: relative;
                display: inline-flex;
                align-items: center;
                gap: 1rem;
                padding: 1.2rem 3rem;
                background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
                color: white;
                font-size: 1.1rem;
                font-weight: 700;
                text-decoration: none;
                border-radius: 50px;
                box-shadow: 0 8px 25px rgba(0, 188, 212, 0.3);
                transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                overflow: hidden;
                letter-spacing: 0.5px;
            }

            /* Full sweep effect - covers entire button */
            .btn-see-more::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(120deg, 
                    transparent, 
                    rgba(255, 255, 255, 0.3) 45%,
                    rgba(255, 255, 255, 0.5) 50%,
                    rgba(255, 255, 255, 0.3) 55%,
                    transparent);
                transition: left 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1;
            }
            
            .btn-see-more:hover::before {
                left: 100%;
            }

            /* Pulse animation (continuous) */
            .btn-see-more::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                border-radius: 50px;
                box-shadow: 0 0 0 0 rgba(0, 188, 212, 0.7);
                animation: btnPulse 2s infinite;
            }

            @keyframes btnPulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(0, 188, 212, 0.7);
                }
                70% {
                    box-shadow: 0 0 0 15px rgba(0, 188, 212, 0);
                }
                100% {
                    box-shadow: 0 0 0 0 rgba(0, 188, 212, 0);
                }
            }

            .btn-see-more:hover {
                transform: translateY(-5px) scale(1.08);
                box-shadow: 0 15px 40px rgba(0, 188, 212, 0.4);
                color: white;
            }

            .btn-see-more:active {
                transform: translateY(-2px) scale(1.03);
            }

            .btn-text {
                position: relative;
                z-index: 3;
            }

            .btn-icon {
                position: relative;
                display: flex;
                align-items: center;
                transition: transform 0.3s ease;
                z-index: 3;
            }

            .btn-see-more:hover .btn-icon {
                transform: translateX(8px) rotate(15deg);
            }

            .btn-see-more:active .btn-icon {
                transform: translateX(5px) rotate(0deg);
            }

            /* Shine effect - FROM RIGHT (different from agenda button) */
            .btn-shine {
                position: absolute;
                top: 0;
                right: -100%;
                width: 50%;
                height: 100%;
                background: linear-gradient(-90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                animation: shineSlide 3s infinite;
                z-index: 2;
            }

            @keyframes shineSlide {
                0% {
                    right: -100%;
                }
                50%, 100% {
                    right: 150%;
                }
            }

            .btn-see-more:hover .btn-shine {
                animation: shineFast 0.8s ease;
            }

            @keyframes shineFast {
                0% {
                    right: -100%;
                }
                100% {
                    right: 150%;
                }
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .about-section {
                    padding: 5rem 0;
                }
                
                .about-content {
                    padding: 2rem 1.5rem;
                    border-radius: 15px;
                }
                
                .about-feature-item {
                    padding: 1.2rem;
                    gap: 1.2rem;
                }
                
                .about-feature-icon {
                    width: 50px;
                    height: 50px;
                    border-radius: 12px;
                }
                
                .about-feature-icon i {
                    font-size: 1.2rem;
                }
                
                .about-feature-content h5 {
                    font-size: 1rem;
                }
                
                .about-feature-content p {
                    font-size: 0.9rem;
                }
                
                .btn-see-more {
                    padding: 14px 28px;
                    font-size: 0.9rem;
                }
            }
        </style>

    @if(!request()->is('user'))
    <!-- CTA Section - Only for Public -->
    <section class="cta-section">
        <div class="cta-bg"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="cta-title">JOIN OUR EXCLUSIVE COMMUNITY</h2>
                    <p class="cta-subtitle">Become a member of SMKN 4 Gallery and unlock access to premium features, curated collections, and an elite digital experience designed for excellence.</p>
                    <div class="cta-buttons">
                        <a href="{{ route('register') }}" class="btn-register-premium">
                            <span class="btn-bg-layer"></span>
                            <span class="btn-shine-layer"></span>
                            <span class="btn-content">
                                <i class="fas fa-user-plus"></i>
                                <span class="btn-text">REGISTER NOW</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .cta-section {
            padding: 8rem 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.85), rgba(0, 188, 212, 0.7)), 
                        url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80') center/cover fixed;
            z-index: 10;
            color: var(--light);
            position: relative;
            overflow: hidden;
        }

        .cta-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent, rgba(0, 0, 0, 0.5));
        }

        .cta-section .container {
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 3rem;
            line-height: 1.8;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Premium Register Button */
        .btn-register-premium {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 4rem;
            background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
            color: white;
            font-size: 1.2rem;
            font-weight: 800;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 60px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 188, 212, 0.4),
                        0 0 60px rgba(0, 229, 255, 0.2);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* Animated background layer */
        .btn-bg-layer {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, 
                transparent 0deg, 
                rgba(255, 255, 255, 0.1) 90deg,
                transparent 180deg,
                rgba(255, 255, 255, 0.1) 270deg,
                transparent 360deg);
            animation: rotateBg 4s linear infinite;
        }

        @keyframes rotateBg {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Shine sweep layer */
        .btn-shine-layer {
            position: absolute;
            top: 0;
            left: -150%;
            width: 150%;
            height: 100%;
            background: linear-gradient(110deg,
                transparent 20%,
                rgba(255, 255, 255, 0.3) 40%,
                rgba(255, 255, 255, 0.6) 50%,
                rgba(255, 255, 255, 0.3) 60%,
                transparent 80%);
            animation: shineMove 3s ease-in-out infinite;
        }

        @keyframes shineMove {
            0%, 100% { left: -150%; }
            50% { left: 150%; }
        }

        /* Button content */
        .btn-content {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            z-index: 2;
        }

        .btn-content i {
            font-size: 1.5rem;
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        /* Hover effects */
        .btn-register-premium:hover {
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 20px 60px rgba(0, 188, 212, 0.6),
                        0 0 100px rgba(0, 229, 255, 0.4);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .btn-register-premium:hover .btn-content i {
            transform: rotate(360deg) scale(1.2);
        }

        .btn-register-premium:hover .btn-shine-layer {
            animation: shineFast 0.6s ease-out forwards;
        }

        @keyframes shineFast {
            0% { left: -150%; }
            100% { left: 150%; }
        }

        .btn-register-premium:active {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 15px 45px rgba(0, 188, 212, 0.5);
        }

        /* Tablet */
        @media (max-width: 992px) {
            .cta-title {
                font-size: 2.5rem;
            }

            .cta-subtitle {
                font-size: 1.1rem;
                padding: 0 1rem;
            }

            .btn-register-premium {
                padding: 1.3rem 3rem;
                font-size: 1.1rem;
            }

            .btn-content i {
                font-size: 1.3rem;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .cta-section {
                padding: 4rem 0;
            }

            .cta-title {
                font-size: 1.8rem;
                line-height: 1.3;
            }

            .cta-subtitle {
                font-size: 0.95rem;
                padding: 0 1.5rem;
                line-height: 1.6;
            }

            .cta-buttons {
                flex-direction: column;
                padding: 0 1rem;
            }

            .btn-register-premium {
                padding: 1rem 2rem;
                font-size: 0.95rem;
                width: 100%;
                max-width: 100%;
                letter-spacing: 1px;
            }

            .btn-content {
                gap: 0.8rem;
            }

            .btn-content i {
                font-size: 1.1rem;
            }

            /* Reduce hover effects on mobile for better performance */
            .btn-register-premium:hover {
                transform: translateY(-5px) scale(1.05);
            }
        }

        /* Small Mobile */
        @media (max-width: 576px) {
            .cta-section {
                padding: 3rem 0;
            }

            .cta-title {
                font-size: 1.5rem;
                letter-spacing: 1px;
            }

            .cta-subtitle {
                font-size: 0.85rem;
                padding: 0 1rem;
            }

            .btn-register-premium {
                padding: 0.9rem 1.5rem;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
                border-radius: 50px;
            }

            .btn-content {
                gap: 0.6rem;
            }

            .btn-content i {
                font-size: 1rem;
            }

            .btn-bg-layer,
            .btn-shine-layer {
                display: block; /* Keep animations */
            }
        }
    
    </style>
    @endif

    <!-- Footer -->
    <footer class="footer-modern">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="footer-brand">SMKN 4 GALLERY</h4>
                    <p class="footer-desc">The best digital photo gallery platform to share your precious moments with elegant design and guaranteed security.</p>
                    <div class="social-links">
                        <a href="https://www.tiktok.com/@smkn4kotabogor" class="social-link"><i class="fab fa-tiktok
                        "></i></a>
                        <a href="https://www.instagram.com/smkn4kotabogor/" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="https://m.youtube.com/@smknegeri4bogor905/videos" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 col-lg-3 mb-4 mb-md-0">
                    <h5 class="footer-title">CONTACT US</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <a href="mailto:admin@smkn4bogor.sch.id">admin@smkn4bogor.sch.id</a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Phone</strong>
                                <a href="tel:+6282260168886">+62 822-6016-8886</a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Address</strong>
                                <span>Jl. Raya Tajur, Kampung Buntar, Bogor Barat, Bogor City, West Java, Indonesia.</span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-3">
                    <h5 class="footer-title">EXCLUSIVE UPDATES</h5>
                    <p class="footer-newsletter-text">Sign up for insider access to special offers, early previews, and photography tips.
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} SMKN 4 Gallery. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms & Conditions</a>
                </div>
            </div>
        </div>
        <div class="footer-accent"></div>
    </footer>

    <style>
        .footer-modern {
            background: #0a0a0a;
            color: var(--light);
            padding: 5rem 0 2rem;
            position: relative;
            z-index: 10;
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }

        .footer-desc {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.8;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--primary);
            color: var(--light);
            transform: translateY(-5px);
        }

        .footer-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--light);
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: flex-start;
        }

        .footer-contact i {
            color: var(--primary);
            font-size: 1.1rem;
            margin-top: 0.2rem;
        }

        .footer-contact strong {
            display: block;
            color: var(--light);
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }

        .footer-contact a,
        .footer-contact span {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-contact a:hover {
            color: var(--primary);
        }

        .footer-newsletter-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 0.8rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--light);
            border-radius: 4px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .newsletter-form input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }

        .newsletter-form button {
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            border: none;
            color: var(--light);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .newsletter-form button:hover {
            background: #a30015;
            transform: translateY(-2px);
        }

        .footer-bottom {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.5);
            margin: 0;
            font-size: 0.9rem;
        }

        .footer-bottom-links {
            display: flex;
            gap: 2rem;
        }

        .footer-bottom-links a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-bottom-links a:hover {
            color: var(--primary);
        }

        .footer-accent {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        @media (max-width: 768px) {
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .footer-bottom-links {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        /* Modern Gallery Showcase Styles */
        .gallery-showcase-modern {
            display: flex;
            flex-direction: column;
            gap: 3rem;

        .gallery-card-modern {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                        box-shadow 3.5s cubic-bezier(0.76, 0, 0.24, 1);
            margin-bottom: 3rem;
            background: #fff;
            position: relative;
            will-change: transform;
            contain: layout;
            transform: translate3d(0, 0, 0);
        }
        
        /* Glow effect in dark mode */
        body.dark-mode .gallery-card-modern {
            box-shadow: 0 20px 60px rgba(0, 188, 212, 0.15),
                        0 0 80px rgba(0, 188, 212, 0.05);
        }

        .gallery-card-modern::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.1) 0%, rgba(0, 150, 199, 0.05) 100%);
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            pointer-events: none;
            z-index: 3;
        }

        .gallery-card-modern:hover {
            transform: translate3d(0, -8px, 0) scale(1.02);
            box-shadow: 0 30px 80px rgba(0, 188, 212, 0.2), 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .gallery-card-modern:hover::after {
            opacity: 1;
        }

        .gallery-images-slider {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .gallery-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: scale(1.1);
            transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-slide.active {
            opacity: 1;
            transform: scale(1);
            animation: slideZoomIn 1.2s ease-out;
        }
        
        @keyframes slideZoomIn {
            0% {
                opacity: 0;
                transform: scale(1.3) rotate(3deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .gallery-slide-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: translate3d(0, 0, 0) scale(1);
            transition: transform 15s ease-in-out;
            will-change: transform;
        }
        
        /* Ken Burns - Only on hover for performance */
        .gallery-card-modern:hover .gallery-slide-image {
            transform: translate3d(-2%, -2%, 0) scale(1.08);
        }

        .gallery-gradient-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 40%, rgba(0,0,0,0.1) 70%, transparent 100%);
            pointer-events: none;
            z-index: 1;
        }

        .gallery-content-modern {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 0 20px 20px 0;
            position: relative;
            z-index: 2;
            transition: color 0.4s ease;
            overflow: hidden;
            contain: layout style;
        }

        .gallery-content-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f0f23 100%);
            opacity: 0;
            transform: translateX(-100%);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: -1;
        }

        .gallery-card-modern:hover .gallery-content-modern::before {
            opacity: 1;
            transform: translateX(0);
        }

        .gallery-card-modern:hover .gallery-content-modern {
            color: #fff;
        }

        .gallery-header-modern {
            margin-bottom: 2rem;
        }

        .gallery-title-modern {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
            line-height: 1.2;
            transition: color 0.3s ease, transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .gallery-card-modern:hover .gallery-title-modern {
            color: #fff;
            text-shadow: 0 2px 8px rgba(0, 188, 212, 0.3);
            transform: translate3d(8px, 0, 0);
        }

        .gallery-description-modern {
            font-size: 1rem;
            color: #666;
            line-height: 1.6;
            margin: 0;
            transition: color 0.3s ease, transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .gallery-card-modern:hover .gallery-description-modern {
            color: #e0e0e0;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
            transform: translate3d(6px, 0, 0);
        }

        .gallery-meta-modern {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
            color: #888;
            transition: color 0.3s ease, transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .gallery-card-modern:hover .meta-item {
            color: #b0b0b0;
            transform: translate3d(4px, 0, 0);
        }

        .meta-item i {
            color: var(--primary);
            font-size: 1.1rem;
            width: 20px;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .gallery-card-modern:hover .meta-item i {
            color: #00bcd4;
            text-shadow: 0 0 8px rgba(0, 188, 212, 0.5);
            transform: scale3d(1.1, 1.1, 1);
        }

        .gallery-slider-dots {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .gallery-slider-dots .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.65);  /* Very dark gray - visible on white! */
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .gallery-card-modern:hover .gallery-slider-dots .dot {
            background: rgba(0, 0, 0, 0.8);  /* Almost black on hover */
            transform: scale(1.2);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        }

        .gallery-slider-dots .dot.active {
            background: var(--primary);
            width: 30px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.4);
        }

        .gallery-card-modern:hover .gallery-slider-dots .dot.active {
            background: #00bcd4;
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.6);
            transform: scale(1.05);
        }

        /* Gallery Counter Badge */
        .gallery-counter-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(10px);
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            box-shadow: 
                0 4px 20px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            pointer-events: none;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .gallery-counter-badge .counter-total {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .gallery-counter-badge .counter-separator {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 400;
        }

        .gallery-counter-badge .counter-current {
            color: #fff;
            font-weight: 700;
        }

        .gallery-actions-modern {
            margin: 1.5rem 0;
        }

        .gallery-view-btn {
            width: 50px;
            height: 50px;
            padding: 0;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            border-radius: 50%;
            color: #fff;
            font-weight: 600;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
        }

        .gallery-view-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0097a7, #006064);
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: -1;
        }

        .gallery-view-btn i {
            font-size: 1.2rem;
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            z-index: 1;
        }

        .gallery-view-btn:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 15px 35px rgba(0, 188, 212, 0.5), 0 5px 15px rgba(0, 188, 212, 0.3);
        }

        .gallery-view-btn:hover::before {
            opacity: 1;
        }

        .gallery-view-btn:hover i {
            transform: scale(1.3);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .gallery-view-btn:active {
            transform: translateY(-1px) scale(0.98);
            transition: all 0.15s ease;
        }

        .gallery-card-modern:hover .gallery-view-btn {
            background: linear-gradient(135deg, #fff, #f0f0f0);
            color: #00bcd4;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .gallery-card-modern:hover .gallery-view-btn::before {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
        }

        .gallery-card-modern:hover .gallery-view-btn:hover {
            color: #fff;
        }

        .gallery-card-modern:hover .gallery-view-btn:hover::before {
            opacity: 1;
        }

        /* Gallery Links */
        .gallery-image-link,
        .gallery-content-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .gallery-image-link:hover,
        .gallery-content-link:hover {
            color: inherit;
            text-decoration: none;
        }


        @media (max-width: 992px) {
            .gallery-card-modern {
                grid-template-columns: 1fr;
                height: auto;
            }

            .gallery-images-slider {
                height: 400px;
                border-radius: 20px 20px 0 0;
            }
            
            /* Ensure gradient overlay full coverage on mobile */
            .gallery-gradient-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.5) 50%, rgba(0,0,0,0.2) 80%, transparent 100%);
                pointer-events: none;
                z-index: 1;
            }
            
            .gallery-content-modern {
                border-radius: 0 0 20px 20px;
                background: rgba(255, 255, 255, 1);  /* Full opaque white on mobile */
                width: 100%;
                padding: 2rem;
            }

            .gallery-title-modern {
                font-size: 1.5rem;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced Navbar scroll effect with parallax
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const scrollY = window.scrollY;
            
            if (scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            // Parallax effect for hero content - DISABLED
            // const heroContent = document.querySelector('.hero-content');
            // const heroParticles = document.querySelector('.hero-particles');
            // if (heroContent && scrollY < window.innerHeight) {
            //     heroContent.style.transform = `translateY(${scrollY * 0.5}px)`;
            //     heroContent.style.opacity = 1 - (scrollY / window.innerHeight) * 1.5;
            // }
            // 
            // if (heroParticles && scrollY < window.innerHeight) {
            //     heroParticles.style.transform = `translateY(${scrollY * 0.3}px)`;
            // }
        });
        
        // Mouse move parallax effect on hero section - DISABLED
        // document.addEventListener('DOMContentLoaded', function() {
        //     const heroSection = document.querySelector('.hero-section');
        //     
        //     if (heroSection) {
        //         heroSection.addEventListener('mousemove', function(e) {
        //             const { clientX, clientY } = e;
        //             const { innerWidth, innerHeight } = window;
        //             
        //             const moveX = (clientX - innerWidth / 2) / innerWidth * 20;
        //             const moveY = (clientY - innerHeight / 2) / innerHeight * 20;
        //             
        //             const heroContent = document.querySelector('.hero-content');
        //             if (heroContent) {
        //                 heroContent.style.transform = `translate(${moveX}px, ${moveY}px)`;
        //             }
        //             
        //             // Move particles in opposite direction for depth
        //             const particles = document.querySelectorAll('.particle');
        //             particles.forEach((particle, index) => {
        //                 const speed = (index % 3 + 1) * 0.5;
        //                 particle.style.transform = `translate(${-moveX * speed}px, ${-moveY * speed}px)`;
        //             });
        //         });
        //         
        //         // Reset on mouse leave
        //         heroSection.addEventListener('mouseleave', function() {
        //             const heroContent = document.querySelector('.hero-content');
        //             if (heroContent) {
        //                 heroContent.style.transform = '';
        //             }
        //             
        //             const particles = document.querySelectorAll('.particle');
        //             particles.forEach(particle => {
        //                 particle.style.transform = '';
        //             });
        //         });
        //     }
        // });
        
        // Interactive dimming effect - brighten background on content hover
        document.addEventListener('DOMContentLoaded', function() {
            const heroSection = document.querySelector('.hero-section');
            const heroTitle = document.querySelector('.hero-title');
            const heroSubtitle = document.querySelector('.hero-subtitle');
            const heroButtons = document.querySelector('.hero-buttons');
            const heroBtnElements = document.querySelectorAll('.hero-buttons .btn');
            
            if (heroSection) {
                // Function to brighten background
                function brightenBackground() {
                    heroSection.classList.add('content-hovered');
                }
                
                // Function to darken background
                function darkenBackground() {
                    heroSection.classList.remove('content-hovered');
                }
                
                // Add hover listeners to interactive elements
                [heroTitle, heroSubtitle, heroButtons].forEach(element => {
                    if (element) {
                        element.addEventListener('mouseenter', brightenBackground);
                        element.addEventListener('mouseleave', darkenBackground);
                    }
                });
                
                // Add hover listeners to buttons individually
                heroBtnElements.forEach(btn => {
                    btn.addEventListener('mouseenter', brightenBackground);
                    btn.addEventListener('mouseleave', darkenBackground);
                });
            }
        });



        // Device Performance Detection & Adaptive Animation System
        document.addEventListener('DOMContentLoaded', function() {
            // Detect device performance
            let isLowEndDevice = false;
            
            // Check hardware concurrency (CPU cores)
            const cores = navigator.hardwareConcurrency || 2;
            
            // Check device memory (if available)
            const memory = navigator.deviceMemory || 4;
            
            // Detect if low-end device
            if (cores <= 2 || memory <= 2) {
                isLowEndDevice = true;
            }
            
            // FPS Monitoring for dynamic lag detection
            let lastTime = performance.now();
            let frames = 0;
            let fps = 60;
            let lagDetected = false;
            
            function measureFPS() {
                frames++;
                const currentTime = performance.now();
                
                if (currentTime >= lastTime + 1000) {
                    fps = Math.round((frames * 1000) / (currentTime - lastTime));
                    frames = 0;
                    lastTime = currentTime;
                    
                    // If FPS drops below 30, consider device as low-end
                    if (fps < 30 && !lagDetected) {
                        lagDetected = true;
                        isLowEndDevice = true;
                        document.body.classList.add('low-end-device');
                        document.body.classList.remove('high-end-device');
                        console.log('LAG DETECTED! FPS:', fps, '- Switching to low-end mode');
                    }
                }
                
                requestAnimationFrame(measureFPS);
            }
            
            // Start FPS monitoring
            requestAnimationFrame(measureFPS);
            
            // Add class to body for low-end devices
            if (isLowEndDevice) {
                document.body.classList.add('low-end-device');
                console.log('Low-end device detected - Animations will only run when sections are visible');
            } else {
                document.body.classList.add('high-end-device');
                console.log('High-end device detected - All animations enabled');
            }
            
            const gallerySection = document.querySelector('.gallery-preview');
            
            if (gallerySection) {
                // On low-end devices, disable animations by default
                if (isLowEndDevice) {
                    gallerySection.classList.add('animations-disabled');
                }
                
                const observerOptions = {
                    root: null,
                    rootMargin: '-20% 0px -20% 0px',
                    threshold: 0
                };
                
                let galleryDarkModeTimeout = null;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            if (galleryDarkModeTimeout) {
                                clearTimeout(galleryDarkModeTimeout);
                            }

                            galleryDarkModeTimeout = setTimeout(() => {
                                const rect = entry.target.getBoundingClientRect();
                                const viewportHeight = window.innerHeight;
                                const stillVisible = rect.top < viewportHeight && rect.bottom > 0;

                                if (stillVisible) {
                                    if (isLowEndDevice) {
                                        gallerySection.classList.remove('animations-disabled');
                                    }

                                    gallerySection.classList.add('dark-mode');
                                    gallerySection.classList.add('in-view');
                                }
                            }, 1500);
                        } else {
                            if (galleryDarkModeTimeout) {
                                clearTimeout(galleryDarkModeTimeout);
                                galleryDarkModeTimeout = null;
                            }

                            gallerySection.classList.remove('dark-mode');
                            gallerySection.classList.remove('in-view');
                        }
                    });
                }, observerOptions);
                
                observer.observe(gallerySection);

                let galleryActivationTimeout = null;

                gallerySection.classList.add('gallery-paused');
                gallerySection.classList.remove('gallery-active');

                const galleryAnimationObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        const isVisible = entry.isIntersecting;

                        if (isVisible) {
                            gallerySection.classList.add('gallery-paused');
                            gallerySection.classList.remove('gallery-active');

                            if (galleryActivationTimeout) {
                                clearTimeout(galleryActivationTimeout);
                            }

                            galleryActivationTimeout = setTimeout(() => {
                                const rect = entry.target.getBoundingClientRect();
                                const viewportHeight = window.innerHeight;
                                const stillVisible = rect.top < viewportHeight && rect.bottom > 0;

                                if (stillVisible) {
                                    gallerySection.classList.remove('gallery-paused');
                                    gallerySection.classList.add('gallery-active');

                                    if (isLowEndDevice) {
                                        gallerySection.classList.remove('animations-disabled');
                                    }
                                }
                            }, 1500);
                        } else {
                            if (galleryActivationTimeout) {
                                clearTimeout(galleryActivationTimeout);
                                galleryActivationTimeout = null;
                            }

                            gallerySection.classList.add('gallery-paused');
                            gallerySection.classList.remove('gallery-active');

                            if (isLowEndDevice) {
                                gallerySection.classList.add('animations-disabled');
                            }
                        }
                    });
                }, {
                    root: null,
                    rootMargin: '0px',
                    threshold: [0, 0.3, 0.6, 1]
                });

                galleryAnimationObserver.observe(gallerySection);
            }
            
            // Strict animation control for sections not in viewport
            const performanceObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        
                        // Enable animations when visible
                        if (isLowEndDevice) {
                            entry.target.classList.remove('animations-disabled');
                        }
                    } else {
                        entry.target.classList.remove('in-view');
                        
                        // Disable animations when not visible
                        if (isLowEndDevice) {
                            entry.target.classList.add('animations-disabled');
                        }
                    }
                });
            }, {
                root: null,
                rootMargin: '50px',
                threshold: 0.01
            });
            
            // Observe sections for performance
            const latestPhotosSection = document.querySelector('.latest-photos-section');
            if (latestPhotosSection) {
                // On low-end devices, disable animations by default
                if (isLowEndDevice) {
                    latestPhotosSection.classList.add('animations-disabled');
                }
                performanceObserver.observe(latestPhotosSection);
            }
            
            // Control carousel animation with 2 SECOND DELAY - STRICT MODE
            let carouselActivationTimeout = null;
            
            const carouselObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.intersectionRatio >= 0.3) {
                        // Section visible (at least 30%) - WAIT 2 seconds before starting
                        console.log('📍 Newest Photos section visible - Waiting 2 seconds...', 'Visibility:', Math.round(entry.intersectionRatio * 100) + '%');
                        
                        // Clear any existing timeout
                        if (carouselActivationTimeout) {
                            clearTimeout(carouselActivationTimeout);
                        }
                        
                        // Set 2 second delay
                        carouselActivationTimeout = setTimeout(() => {
                            // Double check if still visible after 2 seconds
                            const rect = entry.target.getBoundingClientRect();
                            const viewportHeight = window.innerHeight;
                            const isStillVisible = rect.top < viewportHeight && rect.bottom > 0;
                            const visiblePercent = Math.min(1, Math.max(0, (Math.min(rect.bottom, viewportHeight) - Math.max(rect.top, 0)) / rect.height));
                            
                            if (isStillVisible && visiblePercent >= 0.3) {
                                entry.target.classList.add('carousel-active');
                                entry.target.classList.remove('carousel-paused');
                                console.log('✅ CAROUSEL STARTED - User stayed for 2 seconds', 'Visibility:', Math.round(visiblePercent * 100) + '%');
                            } else {
                                console.log('❌ Carousel NOT started - User scrolled away', 'Visibility:', Math.round(visiblePercent * 100) + '%');
                                entry.target.classList.add('carousel-paused');
                                entry.target.classList.remove('carousel-active');
                            }
                        }, 2000); // 2 second delay
                        
                    } else {
                        // Section not visible enough - STOP immediately & cancel delay
                        console.log('🛑 Newest Photos section LEFT viewport - STOPPING carousel');
                        
                        // Cancel activation if user scrolls away before 2 seconds
                        if (carouselActivationTimeout) {
                            clearTimeout(carouselActivationTimeout);
                            carouselActivationTimeout = null;
                            console.log('❌ Activation CANCELLED - User scrolled away before 2 seconds');
                        }
                        
                        // FORCE STOP carousel immediately
                        entry.target.classList.remove('carousel-active');
                        entry.target.classList.add('carousel-paused');
                        console.log('🔴 Carousel is now PAUSED');
                    }
                });
            }, {
                root: null,
                rootMargin: '0px',
                threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1] // Multiple thresholds for better detection
            });
            
            if (latestPhotosSection) {
                // Initialize as paused
                latestPhotosSection.classList.add('carousel-paused');
                latestPhotosSection.classList.remove('carousel-active');
                console.log('🟡 Initial state: Carousel PAUSED');
                
                carouselObserver.observe(latestPhotosSection);
                
                // Additional scroll listener for extra safety
                let scrollCheckInterval = setInterval(() => {
                    const rect = latestPhotosSection.getBoundingClientRect();
                    const viewportHeight = window.innerHeight;
                    const isVisible = rect.top < viewportHeight && rect.bottom > 0;
                    const visiblePercent = Math.min(1, Math.max(0, (Math.min(rect.bottom, viewportHeight) - Math.max(rect.top, 0)) / rect.height));
                    
                    // If section is NOT visible enough and carousel is active, FORCE STOP
                    if ((!isVisible || visiblePercent < 0.3) && latestPhotosSection.classList.contains('carousel-active')) {
                        console.log('⚠️ FORCE STOP - Section not visible enough:', Math.round(visiblePercent * 100) + '%');
                        latestPhotosSection.classList.remove('carousel-active');
                        latestPhotosSection.classList.add('carousel-paused');
                        
                        // Cancel any pending activation
                        if (carouselActivationTimeout) {
                            clearTimeout(carouselActivationTimeout);
                            carouselActivationTimeout = null;
                        }
                    }
                }, 200); // Check every 200ms
            }
        });
        
        // Gallery Auto Slider
        document.addEventListener('DOMContentLoaded', function() {
            const galleryCards = document.querySelectorAll('.gallery-card-modern');
            const gallerySection = document.querySelector('.gallery-preview');
            
            galleryCards.forEach(card => {
                const slides = card.querySelectorAll('.gallery-slide');
                const dots = card.querySelectorAll('.dot');
                let currentSlide = 0;
                
                if (slides.length <= 1) return;
                
                // Function to update slide
                function goToSlide(index) {
                    currentSlide = index;
                    
                    // Update slides
                    slides.forEach((slide, i) => {
                        slide.classList.toggle('active', i === currentSlide);
                    });
                    
                    // Update dots
                    dots.forEach((dot, i) => {
                        dot.classList.toggle('active', i === currentSlide);
                    });
                    
                    // Update counter badge
                    const counterBadge = card.querySelector('.gallery-counter-badge .counter-current');
                    if (counterBadge) {
                        counterBadge.textContent = currentSlide + 1;
                    }
                }
                
                // Auto slide every 3 seconds, only when gallery section is active
                const autoSlide = setInterval(() => {
                    if (!gallerySection || !gallerySection.classList.contains('gallery-active')) {
                        return;
                    }
                    goToSlide((currentSlide + 1) % slides.length);
                }, 3000);
                
                // Manual dot click
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        clearInterval(autoSlide);
                        goToSlide(index);
                    });
                });
            });
        });
        
        // Smooth Background Transition: Light to Dark Mode (Racing Car Wipe Effect)
        document.addEventListener('DOMContentLoaded', function() {
            const galleryShowcase = document.getElementById('galleryShowcase');
            
            if (!galleryShowcase) return;
            
            let transitionTimeout = null;
            
            // Intersection Observer for smooth transition
            const observerOptions = {
                root: null,
                rootMargin: '-15% 0px -15% 0px', // Trigger when 15% visible from top/bottom
                threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1]
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.intersectionRatio > 0.35) {
                        // Entering gallery showcase - hold current state for 1.5 seconds, then transition to dark
                        clearTimeout(transitionTimeout);
                        
                        // Hold current background for 1.5 seconds before starting transition
                        transitionTimeout = setTimeout(() => {
                            // Add transitioning class for wipe effect
                            document.body.classList.add('dark-mode-transitioning');
                            
                            // Add dark mode after short delay
                            setTimeout(() => {
                                document.body.classList.add('dark-mode');
                            }, 100);
                            
                            // Remove transitioning class after wipe completes
                            setTimeout(() => {
                                document.body.classList.remove('dark-mode-transitioning');
                            }, 1000);
                        }, 1500); // Hold for 1.5 seconds first
                        
                    } else if (entry.intersectionRatio < 0.2) {
                        // Exiting gallery showcase - hold current state for 1.5 seconds, then transition to light
                        clearTimeout(transitionTimeout);
                        
                        // Hold current background for 1.5 seconds before starting transition
                        transitionTimeout = setTimeout(() => {
                            // Add transitioning class for reverse wipe
                            document.body.classList.add('dark-mode-transitioning');
                            
                            // Remove dark mode
                            document.body.classList.remove('dark-mode');
                            
                            // Remove transitioning class after wipe completes
                            setTimeout(() => {
                                document.body.classList.remove('dark-mode-transitioning');
                            }, 1000);
                        }, 1500); // Hold for 1.5 seconds first before exiting
                    }
                });
            }, observerOptions);
            
            observer.observe(galleryShowcase);
        });
    </script>
    
    <!-- 3D Carousel Controller for Newest Photos -->
    <!-- DISABLED: External carousel controller bypasses visibility control -->
    <!-- <script src="{{ asset('js/3d-carousel-newest.js') }}"></script> -->
    
    <!-- Inline Carousel Controller with Visibility Control -->
    <script>
    (function() {
        'use strict';
        
        const CONFIG = {
            autoPlayInterval: 2300,
            transitionDuration: 700,
        };
        
        let currentIndex = 0;
        let totalCards = 0;
        let autoPlayTimer = null;
        let isTransitioning = false;
        let carouselTrack = null;
        let cards = [];
        let dots = [];
        let prevBtn = null;
        let nextBtn = null;
        let globalHoverResumeTimeout = null;
        
        function init() {
            carouselTrack = document.getElementById('carouselTrack');
            if (!carouselTrack) return;
            
            cards = Array.from(carouselTrack.querySelectorAll('.carousel-photo-card'));
            totalCards = cards.length;
            if (totalCards === 0) return;
            
            prevBtn = document.getElementById('prevBtn');
            nextBtn = document.getElementById('nextBtn');
            dots = Array.from(document.querySelectorAll('.carousel-dot'));
            
            setupEventListeners();
            updateCarousel(false);
            
            // DON'T start autoplay here - wait for carousel-active class
            console.log('✅ Carousel controller loaded (waiting for activation)');
        }
        
        function setupEventListeners() {
            if (prevBtn) prevBtn.addEventListener('click', () => navigate('prev'));
            if (nextBtn) nextBtn.addEventListener('click', () => navigate('next'));
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    if (!isTransitioning) {
                        currentIndex = index;
                        updateCarousel();
                        resetAutoPlay();
                    }
                });
            });
            
            // Hover pause functionality (will use global timeout)
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    const section = document.querySelector('.latest-photos-section');
                    if (section && section.classList.contains('carousel-active')) {
                        // Clear resume timeout if exists
                        if (globalHoverResumeTimeout) {
                            clearTimeout(globalHoverResumeTimeout);
                            globalHoverResumeTimeout = null;
                        }
                        // Pause immediately
                        pauseAutoPlay();
                        console.log('🖱️ Card HOVERED - Carousel PAUSED');
                    }
                });
                
                card.addEventListener('mouseleave', () => {
                    const section = document.querySelector('.latest-photos-section');
                    if (section && section.classList.contains('carousel-active')) {
                        // Clear any existing timeout
                        if (globalHoverResumeTimeout) {
                            clearTimeout(globalHoverResumeTimeout);
                        }
                        // Resume after 1 second
                        console.log('⏳ Hover released - Waiting 1 second before resume...');
                        globalHoverResumeTimeout = setTimeout(() => {
                            // Double check still active
                            const section = document.querySelector('.latest-photos-section');
                            if (section && section.classList.contains('carousel-active')) {
                                startAutoPlay();
                                console.log('▶️ Carousel RESUMED after 1 second delay');
                            }
                            globalHoverResumeTimeout = null;
                        }, 1000);
                    }
                });
            });
            
            // Touch support
            let touchStartX = 0;
            if (carouselTrack) {
                carouselTrack.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                });
                carouselTrack.addEventListener('touchend', (e) => {
                    const touchEndX = e.changedTouches[0].screenX;
                    const swipeDistance = touchEndX - touchStartX;
                    if (Math.abs(swipeDistance) > 50) {
                        navigate(swipeDistance > 0 ? 'prev' : 'next');
                    }
                });
            }
        }
        
        function navigate(direction) {
            // STRICT CHECK: Only navigate if carousel is active
            const section = document.querySelector('.latest-photos-section');
            if (!section || !section.classList.contains('carousel-active')) {
                console.log('🚫 Navigation blocked - Carousel not active');
                return;
            }
            
            if (isTransitioning) return;
            
            if (direction === 'next') {
                currentIndex = (currentIndex + 1) % totalCards;
            } else if (direction === 'prev') {
                currentIndex = (currentIndex - 1 + totalCards) % totalCards;
            }
            
            updateCarousel();
            resetAutoPlay();
        }
        
        function updateCarousel(animate = true) {
            if (animate) {
                isTransitioning = true;
                setTimeout(() => isTransitioning = false, CONFIG.transitionDuration);
            }
            
            cards.forEach((card, index) => {
                const position = getCardPosition(index);
                card.setAttribute('data-position', position);
                card.style.zIndex = getZIndex(position);
            });
            
            updateDots();
        }
        
        function getCardPosition(cardIndex) {
            const diff = ((cardIndex - currentIndex + totalCards) % totalCards);
            if (diff === 0) return 'active';
            if (diff === 1) return 'right-1';
            if (diff === totalCards - 1) return 'left-1';
            if (diff === 2) return 'right-2';
            if (diff === totalCards - 2) return 'left-2';
            return 'hidden';
        }
        
        function getZIndex(position) {
            const map = { 'active': 10, 'left-1': 5, 'right-1': 5, 'left-2': 2, 'right-2': 2, 'hidden': 0 };
            return map[position] || 0;
        }
        
        function updateDots() {
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        }
        
        function startAutoPlay() {
            // STRICT CHECK: Only start if carousel is active
            const section = document.querySelector('.latest-photos-section');
            if (!section || !section.classList.contains('carousel-active')) {
                console.log('🚫 AutoPlay blocked - Carousel not active');
                return;
            }
            
            if (autoPlayTimer) return;
            
            autoPlayTimer = setInterval(() => {
                // DOUBLE CHECK on each interval
                const section = document.querySelector('.latest-photos-section');
                if (section && section.classList.contains('carousel-active')) {
                    navigate('next');
                } else {
                    // Stop autoplay if carousel became inactive
                    pauseAutoPlay();
                    console.log('🛑 AutoPlay stopped - Carousel became inactive');
                }
            }, CONFIG.autoPlayInterval);
            
            console.log('▶️ AutoPlay STARTED');
        }
        
        function pauseAutoPlay() {
            if (autoPlayTimer) {
                clearInterval(autoPlayTimer);
                autoPlayTimer = null;
                console.log('⏸️ AutoPlay PAUSED');
            }
        }
        
        function resetAutoPlay() {
            pauseAutoPlay();
            startAutoPlay();
        }
        
        // Monitor carousel-active class changes
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.attributeName === 'class') {
                    const section = mutation.target;
                    if (section.classList.contains('carousel-active')) {
                        console.log('🟢 Carousel became ACTIVE - Starting autoplay');
                        startAutoPlay();
                    } else {
                        console.log('🔴 Carousel became INACTIVE - Stopping autoplay');
                        pauseAutoPlay();
                        // Clear any pending hover resume timeout
                        if (globalHoverResumeTimeout) {
                            clearTimeout(globalHoverResumeTimeout);
                            globalHoverResumeTimeout = null;
                            console.log('🚫 Hover resume timeout CANCELLED');
                        }
                    }
                }
            });
        });
        
        // Start observing
        const section = document.querySelector('.latest-photos-section');
        if (section) {
            observer.observe(section, { attributes: true, attributeFilter: ['class'] });
        }
        
        // Initialize
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        
    })();
    </script>

    <!-- Mobile Navbar Auto-Close Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.getElementById('navbarNav');
            const navbarToggler = document.querySelector('.navbar-toggler');
            
            if (!navbar || !navbarToggler) return; // Safety check
            
            // Close navbar when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsideNavbar = navbar.contains(event.target);
                const isClickOnToggler = navbarToggler.contains(event.target);
                
                if (!isClickInsideNavbar && !isClickOnToggler && navbar.classList.contains('show')) {
                    // Use Bootstrap's collapse method to close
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
        });
    </script>

</div><!-- End .page-wrapper -->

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
    
    // Hide previous error
    errorDiv.style.display = 'none';
    
    // Basic validation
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
            // Success - close modal and refresh page
            const modal = bootstrap.Modal.getInstance(document.getElementById('profileSettingsModal'));
            modal.hide();
            
            // Update displayed name in navbar
            document.querySelector('.profile-name').textContent = name;
            document.querySelector('.dropdown-user-info strong').textContent = name;
            
            // Show success message
            alert('Profile updated successfully!');
        } else {
            // Error - show validation message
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
