<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda - SMKN 4 Gallery</title>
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
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--dark);
            background: var(--bg-light);
        }

        html {
            scroll-behavior: smooth;
        }
        
        /* Page Transition Animation - Elegant & Lightweight */
        @keyframes pageTransitionFadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
        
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
        
        /* Page wrapper with transition */
        .page-content {
            animation: pageTransitionFadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity;
        }
        
        /* Hero section slides up */
        .hero-agenda {
            animation: pageTransitionSlideUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }
        
        /* Content sections stagger animation */
        .agenda-section {
            animation: pageTransitionSlideUp 1s cubic-bezier(0.4, 0, 0.2, 1) 0.2s backwards;
            will-change: opacity, transform;
        }
        
        /* Navbar - No animation, appears instantly */
        .navbar {
            animation: none;
            opacity: 1;
        }
        
        /* Footer fades in last */
        footer {
            animation: pageTransitionFadeIn 1s cubic-bezier(0.4, 0, 0.2, 1) 0.4s backwards;
        }
        
        /* Cleanup will-change after animation */
        @media (prefers-reduced-motion: no-preference) {
            .hero-agenda,
            .agenda-section {
                animation-fill-mode: forwards;
            }
        }
        
        /* Disable animations for users who prefer reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .page-content,
            .hero-agenda,
            .agenda-section,
            footer {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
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
        
        /* Profile Dropdown Styles - EXACT MATCH WITH HOME */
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
            background: rgba(0, 0, 0, 0.3);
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
        .hero-agenda {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            padding: 150px 0 120px;
            position: relative;
            overflow: hidden;
            z-index: 1;
            margin-bottom: 60px;
        }

        .hero-agenda::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(0,188,212,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--light);
            margin-bottom: 1rem;
            letter-spacing: 2px;
            opacity: 0;
            transform: translateY(60px);
            animation: slideUpFadeIn 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(60px);
            animation: slideUpFadeIn 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
        }
        
        /* Smooth Slide Up Animation for Hero */
        @keyframes slideUpFadeIn {
            0% {
                opacity: 0;
                transform: translateY(60px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Subtitle specific opacity */
        .hero-subtitle {
            animation-name: slideUpFadeInSubtitle;
        }
        
        @keyframes slideUpFadeInSubtitle {
            0% {
                opacity: 0;
                transform: translateY(60px);
            }
            100% {
                opacity: 0.7;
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

        /* Agenda Section */
        .agenda-timeline {
            padding: 80px 0;
            position: relative;
            z-index: 1;
        }
        .agenda-section {
            background: var(--light);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--dark);
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
        }

        .section-subtitle {
            text-align: center;
            color: var(--gray);
            margin-bottom: 2rem;
            font-size: 1.1rem;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards;
        }

        /* Search Container */
        .search-container {
            max-width: 600px;
            margin: 0 auto 3rem;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 2px solid var(--primary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.1);
        }

        .search-box:focus-within {
            box-shadow: 0 6px 25px rgba(0, 188, 212, 0.25);
            border-color: var(--primary-dark);
        }

        .search-box i.fa-search {
            color: var(--primary);
            font-size: 1.1rem;
            margin-right: 1rem;
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 1rem;
            color: var(--dark);
            background: transparent;
        }

        .search-box input::placeholder {
            color: var(--gray);
        }

        .clear-btn {
            background: transparent;
            border: none;
            color: var(--gray);
            cursor: pointer;
            padding: 0.25rem 0.5rem;
            font-size: 1.1rem;
            transition: color 0.3s ease;
            margin-left: 0.5rem;
        }

        .clear-btn:hover {
            color: var(--primary);
        }

        .search-result-text {
            text-align: center;
            margin-top: 1rem;
            color: var(--gray);
            font-size: 0.95rem;
        }

        .search-result-text strong {
            color: var(--primary);
        }

        /* Tab Navigation */
        .agenda-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            padding: 0 1rem;
            opacity: 0;
            transform: translateY(40px);
            animation: slideUpElement 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards;
        }

        .tab-button {
            padding: 0.75rem 2rem;
            border: 2px solid var(--primary);
            background: transparent;
            color: var(--primary);
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-button:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }

        .tab-button.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.3);
        }

        .tab-button i {
            font-size: 0.9rem;
        }

        /* Status Badge */
        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .status-badge {
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .status-badge i {
            font-size: 0.65rem;
        }

        .status-upcoming {
            background: linear-gradient(135deg, #00bcd4, #00acc1);
            color: white;
            box-shadow: 
                0 4px 15px rgba(0, 188, 212, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            animation: statusPulse 2s ease-in-out infinite;
        }

        .status-completed {
            background: linear-gradient(135deg, #9e9e9e, #757575);
            color: white;
            box-shadow: 
                0 4px 15px rgba(158, 158, 158, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        @keyframes statusPulse {
            0%, 100% {
                box-shadow: 
                    0 4px 15px rgba(0, 188, 212, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }
            50% {
                box-shadow: 
                    0 6px 20px rgba(0, 188, 212, 0.6),
                    inset 0 1px 0 rgba(255, 255, 255, 0.4);
            }
        }

        /* Timeline */
        .timeline {
            position: relative;
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 0;
        }

        /* Vertical center line with animated gradient */
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: linear-gradient(
                180deg,
                transparent 0%,
                var(--primary) 5%,
                var(--primary-dark) 50%,
                var(--primary) 95%,
                transparent 100%
            );
            border-radius: 2px;
            animation: pulseGlow 3s ease-in-out infinite;
        }

        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(0, 188, 212, 0.3);
                opacity: 0.8;
            }
            50% {
                box-shadow: 0 0 15px rgba(0, 188, 212, 0.6);
                opacity: 1;
            }
        }

        .timeline-item {
            display: flex;
            justify-content: flex-end;
            padding-right: calc(50% + 80px);
            padding-left: 0;
            position: relative;
            margin-bottom: 80px;
            min-height: 200px;
            will-change: opacity, transform;
            opacity: 0 !important;
            transform: translateY(60px) scale(0.9) !important;
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        
        .timeline-item.visible {
            opacity: 1 !important;
            transform: translateY(0) scale(1) !important;
        }
        
        .timeline-item.hidden {
            display: none !important;
            opacity: 0 !important;
        }

        .timeline-item:nth-child(even) {
            justify-content: flex-start;
            padding-right: 0;
            padding-left: calc(50% + 80px);
        }

        .timeline-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 
                0 10px 40px rgba(0, 188, 212, 0.1),
                0 5px 20px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            width: 100%;
            max-width: 550px;
            position: relative;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 188, 212, 0.2);
            backdrop-filter: blur(10px);
            /* Gradient border effect */
            background-clip: padding-box;
        }

        /* Glass morphism glow effect */
        .timeline-content::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(135deg, 
                rgba(0, 188, 212, 0.4) 0%,
                rgba(0, 150, 199, 0.2) 50%,
                rgba(0, 188, 212, 0.4) 100%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .timeline-content:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 
                0 20px 60px rgba(0, 188, 212, 0.2),
                0 10px 30px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border-color: rgba(0, 188, 212, 0.4);
        }

        .timeline-content:hover::before {
            opacity: 1;
        }

        /* Timeline Image */
        .timeline-image {
            margin-bottom: 1.5rem;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 
                0 8px 25px rgba(0, 188, 212, 0.15),
                0 3px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Image shine effect */
        .timeline-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: left 0.6s ease;
        }

        .timeline-content:hover .timeline-image::after {
            left: 100%;
        }

        .timeline-image img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease, filter 0.3s ease;
        }

        .timeline-content:hover .timeline-image img {
            transform: scale(1.08);
            filter: brightness(1.05) contrast(1.05);
        }

        /* Make cards with images taller */
        .timeline-item.has-image .timeline-content {
            min-height: 450px;
        }

        /* Horizontal connecting line from dot to card - animated like growing roots */
        /* Default (odd): card kiri, garis ke kiri */
        .timeline-item::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(to left, var(--primary) 0%, rgba(0, 188, 212, 0.6) 50%, transparent 100%);
            transform: translateY(-50%);
            margin-right: 10px;
            z-index: 1;
            opacity: 0;
            will-change: width, opacity;
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.5);
            transition: width 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s,
                        opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.2s;
        }

        /* Trigger animation when visible */
        .timeline-item.visible::after {
            width: 70px;
            opacity: 1;
            transition-delay: 0s;
        }

        /* Even: card kanan, garis ke kanan */
        .timeline-item:nth-child(even)::after {
            left: 50%;
            right: auto;
            background: linear-gradient(to right, var(--primary) 0%, rgba(0, 188, 212, 0.6) 50%, transparent 100%);
            margin-right: 0;
            margin-left: 10px;
        }

        .timeline-item:nth-child(even).visible::after {
            width: 70px;
            opacity: 1;
        }


        /* Center dot with pulse animation */
        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 16px;
            height: 16px;
            background: var(--primary);
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 0 0 0 rgba(0, 188, 212, 0.4);
            z-index: 2;
            animation: pulseDot 2s ease-out infinite;
        }

        @keyframes pulseDot {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 188, 212, 0.4);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(0, 188, 212, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 188, 212, 0);
            }
        }

        .timeline-date {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            box-shadow: 
                0 4px 15px rgba(0, 188, 212, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .timeline-date::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: left 0.5s ease;
        }

        .timeline-content:hover .timeline-date {
            transform: translateY(-2px);
            box-shadow: 
                0 6px 20px rgba(0, 188, 212, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .timeline-content:hover .timeline-date::before {
            left: 100%;
        }

        .timeline-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
        }

        .timeline-content:hover .timeline-title {
            transform: translateX(5px);
            filter: brightness(1.2);
        }

        .timeline-description {
            color: #555;
            line-height: 1.8;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }

        .timeline-content:hover .timeline-description {
            color: #333;
        }

        .timeline-meta {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .meta-item i {
            color: var(--primary);
            transition: transform 0.3s ease;
        }

        .timeline-content:hover .meta-item i {
            transform: scale(1.2) rotate(5deg);
        }

        /* Accessibility - Reduce animations for users who prefer reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .timeline::before,
            .timeline-dot,
            .timeline-item::after,
            .timeline-item {
                animation: none !important;
                transition: none !important;
            }

            .timeline-item {
                opacity: 1 !important;
                transform: none !important;
            }

            .timeline-item::after {
                width: 70px;
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .search-container {
                padding: 0 1rem;
            }

            .search-box {
                padding: 0.6rem 1rem;
            }

            .search-box input {
                font-size: 0.9rem;
            }

            .agenda-tabs {
                flex-direction: column;
                gap: 0.75rem;
                padding: 0 1.5rem;
            }

            .tab-button {
                width: 100%;
                justify-content: center;
                padding: 0.65rem 1.5rem;
                font-size: 0.95rem;
            }

            .timeline::before {
                left: 30px;
                transform: translateX(0);
            }

            .timeline-item,
            .timeline-item:nth-child(even) {
                justify-content: flex-start;
                padding-left: 90px;
                padding-right: 0;
                margin-bottom: 60px;
            }

            /* Mobile: semua card di kanan, semua garis ke kanan */
            .timeline-item::after,
            .timeline-item:nth-child(even)::after {
                left: 30px;
                right: auto;
                margin-left: 8px;
                margin-right: 0;
                background: linear-gradient(to right, var(--primary) 0%, rgba(0, 188, 212, 0.6) 50%, transparent 100%);
                width: 0;
                opacity: 0;
            }

            .timeline-item.visible::after,
            .timeline-item:nth-child(even).visible::after {
                width: 50px;
                opacity: 1;
            }

            .timeline-dot {
                left: 30px;
                transform: translate(0, -50%);
            }

            .timeline-content {
                width: 100%;
            }

            .timeline-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .status-badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.75rem;
            }

            .timeline-image img {
                height: 200px;
            }

            .timeline-item.has-image .timeline-content {
                min-height: auto;
            }

            .hero-title {
                font-size: 2.5rem;
            }
        }

        /* Footer */
        footer {
            background: #000;
            color: rgba(255, 255, 255, 0.7);
            padding: 3rem 0 1.5rem;
            margin-top: 80px;
        }

        .footer-content {
            text-align: center;
        }

        .footer-content p {
            margin: 0;
            font-size: 0.9rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary);
        }
    </style>
</head>
<body>
    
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
                        <a class="nav-link" href="{{ Auth::check() ? route('user.home') : route('home') }}">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Auth::check() ? route('user.galleries') : route('public.galleries') }}">GALLERY</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ Auth::check() ? route('user.agenda') : route('agenda.public') }}">AGENDA</a>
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

    <!-- Page Content Wrapper for Transition -->
    <div class="page-content">
    
    <!-- Hero Section -->
    <section class="hero-agenda">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">SCHOOL EVENTS</h1>
                <p class="hero-subtitle">Don't miss out on various exciting activities and events at SMKN 4 Bogor</p>
            </div>
        </div>
    </section>

    <!-- Agenda Timeline Section -->
    <section class="agenda-section">
        <div class="container">
            <h2 class="section-title">EVENT SCHEDULE</h2>
            <p class="section-subtitle">Timeline of school activities and events</p>
            
            <!-- Search Box -->
            <div class="search-container">
                <form action="{{ route('agenda.public') }}" method="GET" id="searchForm">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" 
                               name="search" 
                               id="searchInput" 
                               placeholder="Search events by title..." 
                               value="{{ $search ?? '' }}"
                               autocomplete="off">
                        @if(!empty($search))
                            <button type="button" id="clearSearch" class="clear-btn">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </form>
                @if(!empty($search))
                    <p class="search-result-text">
                        <i class="fas fa-filter me-2"></i>Showing results for: <strong>"{{ $search }}"</strong>
                    </p>
                @endif
            </div>
            
            <!-- Tab Navigation -->
            <div class="agenda-tabs">
                <button class="tab-button active" data-status="upcoming">
                    <i class="fas fa-calendar-check me-2"></i>Upcoming
                </button>
                <button class="tab-button" data-status="completed">
                    <i class="fas fa-calendar-times me-2"></i>Completed
                </button>
            </div>

            <div class="timeline">
                @foreach($agendas as $agenda)
                <div class="timeline-item {{ $agenda['image'] ? 'has-image' : '' }}" data-status="{{ $agenda['status'] }}">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        @if($agenda['image'])
                            <div class="timeline-image">
                                <img src="/serve_agenda_image.php?file={{ $agenda['image'] }}" alt="{{ $agenda['title'] }}" loading="lazy" onerror="this.onerror=null; this.src='{{ asset('storage/' . $agenda['image']) }}'">
                            </div>
                        @endif
                        <div class="timeline-header">
                            <span class="timeline-date">
                                <i class="fas fa-calendar-alt me-2"></i>
                                {{ \Carbon\Carbon::parse($agenda['date'])->format('F d, Y') }}
                            </span>
                            <span class="status-badge status-{{ $agenda['status'] }}">
                                @if($agenda['status'] === 'upcoming')
                                    <i class="fas fa-circle me-1"></i>Upcoming
                                @else
                                    <i class="fas fa-check-circle me-1"></i>Completed
                                @endif
                            </span>
                        </div>
                        <h3 class="timeline-title">{{ $agenda['title'] }}</h3>
                        <p class="timeline-description">{{ $agenda['description'] }}</p>
                        <div class="timeline-meta">
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $agenda['location'] }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>{{ $agenda['time'] }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-tag"></i>
                                <span>{{ $agenda['category'] }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-user-edit"></i>
                                <span>Updated by {{ $agenda['last_updated_by'] }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar-day"></i>
                                <span>{{ $agenda['last_updated_on'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    
    </div>
    <!-- End Page Content Wrapper -->

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <p>&copy; 2025 SMKN 4 Gallery. All rights reserved.</p>
                <div class="footer-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('public.galleries') }}">Gallery</a>
                    <a href="{{ route('agenda.public') }}">Agenda</a>
                    <a href="#informasi">Informasi</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Tab filtering functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const timelineItems = document.querySelectorAll('.timeline-item');

        // Function to filter agenda items
        function filterAgenda(status) {
            timelineItems.forEach(item => {
                const itemStatus = item.getAttribute('data-status');
                if (itemStatus === status) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        // Add click event to tab buttons
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                tabButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Get status from data attribute
                const status = this.getAttribute('data-status');
                
                // Filter agenda items
                filterAgenda(status);
            });
        });

        // Simple and robust scroll animation for timeline
        function initTimelineAnimation() {
            const observerOptions = {
                threshold: 0.2,
                rootMargin: '0px 0px -80px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (!entry.target.classList.contains('hidden')) {
                            entry.target.classList.add('visible');
                        }
                    } else {
                        entry.target.classList.remove('visible');
                    }
                });
            }, observerOptions);

            // Observe all timeline items
            document.querySelectorAll('.timeline-item').forEach(item => {
                observer.observe(item);
            });
        }

        // Initialize on page load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                filterAgenda('upcoming');
                setTimeout(initTimelineAnimation, 200);
            });
        } else {
            filterAgenda('upcoming');
            setTimeout(initTimelineAnimation, 200);
        }

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        const clearSearchBtn = document.getElementById('clearSearch');
        
        // Debounce function to prevent too many requests
        let searchTimeout;
        function debounceSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchForm.submit();
            }, 500); // Wait 500ms after user stops typing
        }
        
        // Auto-submit on input with debounce
        if (searchInput) {
            searchInput.addEventListener('input', debounceSearch);
            
            // Submit on Enter key
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    searchForm.submit();
                }
            });
        }
        
        // Clear search button
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                searchForm.submit();
            });
        }

        // Mobile Navbar Auto-Close
        const navbar = document.getElementById('navbarNav');
        const navbarToggler = document.querySelector('.navbar-toggler');
        
        if (navbar && navbarToggler) { // Safety check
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

</body>
</html>
