<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Information - SMKN 4 Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
            --bg-light: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            color: var(--dark);
            overflow-x: hidden;
            min-height: 100vh;
        }
        
        
        .page-content {
            opacity: 1; /* No loading animation - instant show */
        }
        
        html {
            scroll-behavior: smooth;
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

        /* Premium Navigation with Glassmorphism */
        .navbar {
            padding: 1.5rem 0;
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            position: fixed;
            width: 100%;
            z-index: 9999;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(0, 188, 212, 0.2);
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.1);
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

        .navbar-toggler {
            border-color: rgba(0, 188, 212, 0.5);
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 188, 212, 0.85)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Profile Dropdown Styles */
        .profile-dropdown .dropdown-toggle {
            padding: 0.5rem 1rem !important;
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
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(30px) saturate(200%);
            box-shadow: 0 15px 50px rgba(0, 188, 212, 0.3),
                        0 5px 20px rgba(0, 0, 0, 0.5);
            border-bottom: 1px solid rgba(0, 188, 212, 0.4);
        }

        .navbar.scrolled::before {
            opacity: 1;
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
        
        /* Profile Dropdown Styles - Consistent with all pages */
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

        /* Hero Section */
        .hero-section {
            padding: 150px 0 120px;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: pageTransitionSlideUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }

        .hero-section::before {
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


        /* Floating Category Navigation Button */
        .category-nav-btn {
            position: fixed;
            top: 50%;
            right: -32.5px;
            transform: translateY(-50%);
            z-index: 1000;
            width: 65px;
            height: 65px;
            background: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.6);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 2px solid rgba(0, 188, 212, 0.3);
            opacity: 0.5;
        }

        /* Show full circle ONLY when active (clicked) */
        .category-nav-btn.active {
            right: 25px;
            transform: translateY(-50%);
            opacity: 1;
        }

        /* Wave Ripple Effect on Hover */
        .category-nav-btn::before,
        .category-nav-btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid #00bcd4;
            transform: translate(-50%, -50%);
            opacity: 0;
            pointer-events: none;
        }

        .category-nav-btn.active::before {
            animation: wave 2s ease-out infinite;
        }

        .category-nav-btn.active::after {
            animation: wave 2s ease-out infinite 1s;
        }

        @keyframes wave {
            0% {
                width: 100%;
                height: 100%;
                opacity: 0.8;
            }
            100% {
                width: 200%;
                height: 200%;
                opacity: 0;
            }
        }

        .category-nav-btn.active {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.8),
                        0 0 30px rgba(0, 188, 212, 0.6);
            border-color: #00e5ff;
        }

        /* Subtle hover effect without movement */
        .category-nav-btn:hover {
            border-color: rgba(0, 188, 212, 0.6);
            opacity: 0.7;
        }
        
        .category-nav-btn.active:hover {
            opacity: 1;
        }

        /* Active/Pressed State */
        .category-nav-btn:active,
        .category-nav-btn.pressing {
            transform: translateY(-50%) scale(0.9) rotate(180deg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.9),
                        inset 0 0 20px rgba(0, 188, 212, 0.5);
        }

        /* Pulse Animation on Active */
        .category-nav-btn.pressing .nav-icon circle {
            animation: pulse 0.6s ease-out;
        }

        @keyframes pulse {
            0%, 100% {
                r: 2;
                stroke-width: 3;
            }
            50% {
                r: 14;
                stroke-width: 1;
            }
        }

        /* Responsive positioning */
        @media (max-width: 768px) {
            .category-nav-btn {
                right: -27.5px;
                width: 55px;
                height: 55px;
            }
            
            .category-nav-btn.active {
                right: 20px;
            }
        }

        @media (max-width: 480px) {
            .category-nav-btn {
                right: -25px;
                width: 50px;
                height: 50px;
            }
            
            .category-nav-btn.active {
                right: 15px;
            }
        }

        /* Category Hint Tooltip */
        .category-hint {
            position: fixed;
            top: 50%;
            right: 70px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            color: white;
            border-radius: 50px;
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.4);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .category-hint.show {
            opacity: 1;
            visibility: visible;
            animation: hintSlideIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        
        .category-hint.hide {
            animation: hintSlideOut 0.5s ease forwards;
        }
        
        @keyframes hintSlideIn {
            0% {
                opacity: 0;
                transform: translateY(-50%) translateX(-30px);
            }
            100% {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
        }
        
        @keyframes hintSlideOut {
            0% {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
            100% {
                opacity: 0;
                transform: translateY(-50%) translateX(-30px);
                visibility: hidden;
            }
        }
        
        .hint-text {
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        
        .hint-arrow {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: arrowBounce 1s ease-in-out infinite;
        }
        
        .hint-arrow svg {
            width: 100%;
            height: 100%;
        }
        
        @keyframes arrowBounce {
            0%, 100% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(5px);
            }
        }
        
        /* Hint glow effect */
        .category-hint::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            border-radius: 50px;
            z-index: -1;
            opacity: 0.5;
            filter: blur(8px);
            animation: hintGlow 2s ease-in-out infinite;
        }
        
        @keyframes hintGlow {
            0%, 100% {
                opacity: 0.5;
                filter: blur(8px);
            }
            50% {
                opacity: 0.8;
                filter: blur(12px);
            }
        }
        
        /* Responsive hint */
        @media (max-width: 1024px) {
            .category-hint {
                right: 65px;
                padding: 10px 18px;
            }
            
            .hint-text {
                font-size: 0.85rem;
            }
            
            .hint-arrow {
                width: 20px;
                height: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .category-hint {
                right: 62px;
                padding: 8px 16px;
            }
            
            .hint-text {
                font-size: 0.8rem;
            }
            
            .hint-arrow {
                width: 18px;
                height: 18px;
            }
        }
        
        @media (max-width: 480px) {
            .category-hint {
                right: 58px;
                padding: 8px 14px;
                gap: 8px;
            }
            
            .hint-text {
                font-size: 0.75rem;
            }
            
            .hint-arrow {
                width: 16px;
                height: 16px;
            }
        }

        /* Animated Icon */
        .nav-icon-wrapper {
            position: relative;
            width: 30px;
            height: 30px;
        }

        @media (max-width: 768px) {
            .nav-icon-wrapper {
                width: 26px;
                height: 26px;
            }
        }

        @media (max-width: 480px) {
            .nav-icon-wrapper {
                width: 24px;
                height: 24px;
            }
        }

        .nav-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
        }

        /* Infinite Looping Circles */
        .nav-icon circle {
            stroke: #00bcd4;
            stroke-width: 2;
            fill: none;
            animation: loophole 3s ease-in-out infinite;
        }

        .nav-icon circle:nth-child(1) {
            animation-delay: 0s;
        }

        .nav-icon circle:nth-child(2) {
            animation-delay: 1s;
        }

        .nav-icon circle:nth-child(3) {
            animation-delay: 2s;
        }

        @keyframes loophole {
            0% {
                r: 2;
                opacity: 1;
                stroke-width: 3;
            }
            50% {
                r: 12;
                opacity: 0.5;
                stroke-width: 1.5;
            }
            100% {
                r: 2;
                opacity: 1;
                stroke-width: 3;
            }
        }

        /* Category Modal Popup - Compact Style */
        .category-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .category-modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        .category-modal-content {
            position: fixed;
            top: 50%;
            right: 100px;
            transform: translateY(-50%) translateX(400px);
            width: 320px;
            max-height: 520px;
            padding: 25px 20px;
            background: linear-gradient(135deg, #1a1a2e 0%, #0f0f1e 100%);
            border-radius: 20px;
            border: 2px solid rgba(0, 188, 212, 0.4);
            box-shadow: -10px 10px 60px rgba(0, 0, 0, 0.8),
                        0 0 50px rgba(0, 188, 212, 0.3);
            overflow-y: auto;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .category-modal.active .category-modal-content {
            transform: translateY(-50%) translateX(0);
        }

        /* Custom scrollbar for modal */
        .category-modal-content::-webkit-scrollbar {
            width: 5px;
        }

        .category-modal-content::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .category-modal-content::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            border-radius: 10px;
        }

        .category-modal-content::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #00e5ff, #00bcd4);
        }

        /* Responsive modal */
        @media (max-width: 968px) {
            .category-modal-content {
                right: 80px;
                width: 280px;
                padding: 20px 15px;
            }
        }

        @media (max-width: 768px) {
            .category-modal-content {
                right: 70px;
                width: 260px;
                max-height: 450px;
                padding: 20px 15px;
            }
        }

        @media (max-width: 480px) {
            .category-modal-content {
                right: 60px;
                width: 240px;
                max-height: 400px;
                padding: 18px 12px;
            }
        }

        .modal-title {
            text-align: center;
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        @media (max-width: 768px) {
            .modal-title {
                font-size: 1.1rem;
                margin-bottom: 15px;
                letter-spacing: 1.5px;
            }
        }

        @media (max-width: 480px) {
            .modal-title {
                font-size: 1rem;
                margin-bottom: 12px;
                letter-spacing: 1px;
            }
        }

        .category-grid {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .category-option {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.6) 0%, rgba(22, 33, 62, 0.6) 100%);
            padding: 15px 18px;
            border-radius: 12px;
            border: 1px solid rgba(0, 188, 212, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .category-option {
                padding: 12px 15px;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .category-option {
                padding: 10px 12px;
                gap: 8px;
            }
        }

        .category-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .category-option:hover::before {
            opacity: 0.15;
        }

        .category-option:hover {
            transform: translateX(-5px);
            border-color: #00bcd4;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.2) 0%, rgba(0, 229, 255, 0.15) 100%);
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.4);
        }
        
        /* Active state for current category in viewport - Hitam pekat */
        .category-option.active {
            transform: translateX(-8px) scale(1.02);
            border-color: #00e5ff;
            background: linear-gradient(135deg, #000000 0%, #0a0a0a 100%);
            box-shadow: 0 8px 30px rgba(0, 188, 212, 0.6),
                        0 0 40px rgba(0, 229, 255, 0.4),
                        inset 0 0 30px rgba(0, 188, 212, 0.3);
        }
        
        .category-option.active::before {
            opacity: 0.15;
            background: linear-gradient(135deg, #00e5ff, #00bcd4);
        }
        
        .category-option.active svg {
            stroke: #00e5ff;
            filter: drop-shadow(0 0 10px rgba(0, 229, 255, 0.8));
            transform: scale(1.15);
        }
        
        .category-option.active .category-option-title {
            color: #00e5ff;
            font-weight: 700;
            text-shadow: 0 0 15px rgba(0, 229, 255, 0.6),
                        0 0 30px rgba(0, 188, 212, 0.4);
        }

        .category-option svg {
            width: 24px;
            height: 24px;
            min-width: 24px;
            stroke: #00bcd4;
            stroke-width: 2;
            fill: none;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .category-option svg {
                width: 22px;
                height: 22px;
                min-width: 22px;
            }
        }

        @media (max-width: 480px) {
            .category-option svg {
                width: 20px;
                height: 20px;
                min-width: 20px;
            }
        }

        .category-option:hover svg {
            stroke: #00e5ff;
            transform: scale(1.1);
            filter: drop-shadow(0 0 10px rgba(0, 188, 212, 0.8));
        }

        .category-option-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            flex: 1;
            text-align: left;
        }

        @media (max-width: 768px) {
            .category-option-title {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .category-option-title {
                font-size: 0.85rem;
                letter-spacing: 0.3px;
            }
        }

        /* SVG Icons */
        .category-icon {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Content Section */
        .content-section {
            padding: 80px 0;
            min-height: 500px;
        }

        .info-card {
            background: var(--light);
            border-radius: 24px;
            padding: 45px;
            margin-bottom: 40px;
            box-shadow: 0 15px 70px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(0, 188, 212, 0.1);
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1),
                        box-shadow 0.6s cubic-bezier(0.165, 0.84, 0.44, 1),
                        border-color 0.4s ease;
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
            padding: 45px;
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

        /* Spotlight effect cyan yang mengikuti kursor - style dari gallery public */
        .info-images-slider::after,
        .info-card-image-wrapper::after {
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
            z-index: 5;
            filter: blur(30px);
        }

        .info-card:hover .info-images-slider::after,
        .info-card:hover .info-card-image-wrapper::after {
            opacity: 0.35;
        }
        
        .info-card:hover {
            transform: translateY(-15px) scale(1.01);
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
            height: 500px;
            object-fit: cover;
            border-radius: 24px 24px 0 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            will-change: transform;
            transition: transform 1.2s cubic-bezier(0.165, 0.84, 0.44, 1),
                        filter 0.8s cubic-bezier(0.4, 0, 0.2, 1),
                        box-shadow 0.6s ease;
        }
        
        .info-card:hover .info-card-image {
            transform: scale(1.015);
            filter: brightness(1.02);
        }
        
        /* Wrapper untuk spotlight effect */
        .info-card-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 24px 24px 0 0;
        }

        .info-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-title-icon {
            width: 40px;
            height: 40px;
            padding: 8px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-title-icon svg {
            width: 24px;
            height: 24px;
            stroke: var(--light);
            fill: none;
            stroke-width: 2;
        }

        .info-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: var(--gray);
        }

        .info-meta {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #999;
            font-size: 0.9rem;
        }

        .info-meta svg {
            width: 16px;
            height: 16px;
        }

        .empty-state {
            text-align: center;
            padding: 100px 40px;
        }

        .empty-state svg {
            width: 120px;
            height: 120px;
            stroke: #ddd;
            margin-bottom: 30px;
        }

        .empty-state h3 {
            color: var(--gray);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 40px;
            right: 40px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0, 188, 212, 0.3);
            z-index: 1000;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 188, 212, 0.5);
        }

        .back-to-top svg {
            width: 24px;
            height: 24px;
            stroke: var(--light);
            stroke-width: 3;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .category-tab {
                padding: 12px 20px;
                font-size: 0.85rem;
            }
            
            .info-card {
                padding: 30px;
            }
            
            .info-title {
                font-size: 1.5rem;
            }
        }

        /* ========== IMAGE CAROUSEL SLIDER STYLES ========== */
        .info-images-slider {
            position: relative;
            width: 100%;
            height: 550px;
            overflow: hidden;
            border-radius: 24px 24px 0 0;
            background: #000;
        }

        .info-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: scale(1.05);
            transition: opacity 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                        transform 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 1;
        }

        .info-slide.active {
            opacity: 1;
            transform: scale(1);
            z-index: 2;
        }

        @keyframes slideZoomIn {
            from {
                opacity: 0;
                transform: scale(1.15) rotate(2deg);
            }
            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .info-slide-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            will-change: transform;
            transition: transform 1.2s cubic-bezier(0.165, 0.84, 0.44, 1),
                        filter 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            filter: brightness(1);
        }

        /* Ken Burns Effect - Super Smooth and Subtle */
        .info-slide.active .info-slide-image {
            animation: kenBurnsSmooth 15s ease-in-out infinite alternate;
        }
        
        @keyframes kenBurnsSmooth {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.05);
            }
        }
        
        .info-card:hover .info-slide.active .info-slide-image {
            animation: kenBurnsHover 12s ease-in-out infinite alternate;
        }
        
        @keyframes kenBurnsHover {
            0% {
                transform: scale(1.01);
            }
            100% {
                transform: scale(1.06);
            }
        }

        .info-image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(
                to top,
                rgba(0, 0, 0, 0.9) 0%,
                rgba(0, 0, 0, 0.6) 40%,
                transparent 100%
            );
            z-index: 3;
            pointer-events: none;
        }

        /* Dots Navigation - More Premium */
        .info-slider-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10;
            padding: 12px 20px;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .info-slider-dots .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            border: 2px solid transparent;
        }

        .info-slider-dots .dot:hover {
            background: rgba(255, 255, 255, 0.7);
            transform: scale(1.3);
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.6);
        }

        .info-slider-dots .dot.active {
            width: 40px;
            border-radius: 8px;
            background: linear-gradient(135deg, #00bcd4, #00e5ff);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.8), 
                        0 0 40px rgba(0, 188, 212, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .info-slider-dots .dot.active::before {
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
                transform: translate(-50%, -50%) scale(1.5);
                opacity: 0;
            }
        }

        /* Card Enhancement for Images */
        .info-card.has-image {
            padding: 0;
            overflow: hidden;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }

        .info-card.has-image .info-card-inner {
            padding: 45px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        }

        /* Hapus glow effect overlay yang menutupi foto */

        /* Loading Animation */
        .info-slide-image {
            animation: imageLoad 0.6s ease-out;
        }

        @keyframes imageLoad {
            from {
                opacity: 0;
                filter: blur(10px);
            }
            to {
                opacity: 1;
                filter: blur(0);
            }
        }

        /* Dynamic Image Counter Badge */
        .image-counter-badge {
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

        .image-counter-badge .counter-total {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .image-counter-badge .counter-separator {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 400;
        }

        .image-counter-badge .counter-current {
            color: #fff;
            font-weight: 700;
        }

        /* Responsive Carousel */
        @media (max-width: 768px) {
            .info-images-slider {
                height: 400px;
            }
            
            .info-slider-dots {
                bottom: 20px;
                gap: 8px;
                padding: 8px 16px;
            }
            
            .info-slider-dots .dot {
                width: 10px;
                height: 10px;
            }
            
            .info-slider-dots .dot.active {
                width: 30px;
            }
        }
    </style>
</head>
<body>

<!-- Page Content Wrapper -->
<div class="page-content">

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
                    <a class="nav-link" href="{{ Auth::check() ? route('user.agenda') : route('agenda.public') }}">AGENDA</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ Auth::check() ? route('user.information') : route('information.public') }}">INFORMATION</a>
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
        <div class="hero-content">
            <h1 class="hero-title">School Information</h1>
            <p class="hero-subtitle">Everything you need to know about SMKN 4 Bogor</p>
        </div>
    </div>
</section>

<!-- Floating Category Navigation Button -->
<div class="category-nav-btn" onclick="toggleCategoryModal()">
    <div class="nav-icon-wrapper">
        <svg class="nav-icon" viewBox="0 0 30 30">
            <circle cx="15" cy="15" r="2"/>
            <circle cx="15" cy="15" r="2"/>
            <circle cx="15" cy="15" r="2"/>
        </svg>
    </div>
</div>

<!-- Category Hint Tooltip -->
<div class="category-hint" id="categoryHint">
    <div class="hint-text">
        Click here to see more infos
    </div>
    <div class="hint-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </div>
</div>

<!-- Category Modal Popup -->
<div class="category-modal" id="categoryModal" onclick="closeModalOnBackdrop(event)">
    <div class="category-modal-content" onclick="event.stopPropagation()">
        <h2 class="modal-title">Browse Informations</h2>
        
        <div class="category-grid">
            <div class="category-option" data-target="profile" onclick="selectCategory('profile')">
                <svg viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <div class="category-option-title">School Profile</div>
            </div>
            
            <div class="category-option" data-target="majors" onclick="selectCategory('majors')">
                <svg viewBox="0 0 24 24">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <div class="category-option-title">Majors</div>
            </div>
            
            <div class="category-option" data-target="extracurricular" onclick="selectCategory('extracurricular')">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4M12 8h.01"></path>
                </svg>
                <div class="category-option-title">Extracurricular</div>
            </div>
            
            <div class="category-option" data-target="achievement" onclick="selectCategory('achievement')">
                <svg viewBox="0 0 24 24">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                    <path d="M4 22h16"></path>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path>
                </svg>
                <div class="category-option-title">Achievements</div>
            </div>
            
            <div class="category-option" data-target="location" onclick="selectCategory('location')">
                <svg viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <div class="category-option-title">Location</div>
            </div>
            
            <div class="category-option" data-target="contact" onclick="selectCategory('contact')">
                <svg viewBox="0 0 24 24">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <div class="category-option-title">Contact</div>
            </div>
        </div>
    </div>
</div>

<!-- Content Section -->
<section class="content-section">
    <div class="container">
        @php
        $categoryIcons = [
            'profile' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline>',
            'majors' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>',
            'extracurricular' => '<circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4M12 8h.01"></path>',
            'achievement' => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path>',
            'location' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle>',
            'contact' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>',
        ];
        @endphp

        @foreach(['profile', 'majors', 'extracurricular', 'achievement', 'location', 'contact'] as $category)
        <div class="tab-pane {{ $loop->first ? 'active' : '' }}" data-category="{{ $category }}">
            @if(isset($sections[$category]) && $sections[$category]->count() > 0)
                @foreach($sections[$category] as $section)
                <div class="info-card {{ ($section->image || (!empty($section->images) && is_array($section->images) && count($section->images) > 0)) ? 'has-image' : '' }}" data-section-id="{{ $section->id }}">
                    @if($section->image || (!empty($section->images) && is_array($section->images) && count($section->images) > 0))
                        @php
                            // Get all images (both single and multiple)
                            $allImages = [];
                            if($section->image) {
                                $allImages[] = $section->image_url;
                            }
                            if($section->images && is_array($section->images)) {
                                foreach($section->images as $img) {
                                    // Skip if $img is not a string (defensive against corrupted data)
                                    if(is_string($img) && !empty($img)) {
                                        // Use serve script for reliable image serving
                                        $allImages[] = url('/serve_information_image.php?file=' . urlencode($img));
                                    }
                                }
                            }
                        @endphp
                        
                        <div class="info-images-slider" data-count="{{ count($allImages) }}">
                            @if(count($allImages) > 1)
                            <div class="image-counter-badge">
                                <span class="counter-total">{{ count($allImages) }}</span>
                                <span class="counter-separator">/</span>
                                <span class="counter-current">1</span>
                            </div>
                            @endif
                            @foreach($allImages as $imgIndex => $imageUrl)
                                <div class="info-slide {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ $imageUrl }}" 
                                         class="info-slide-image" 
                                         alt="{{ $section->title }}" 
                                         onerror="if(!this.dataset.fallbackTried){this.dataset.fallbackTried='1';this.src=this.src.replace('serve_information_image.php?file=','/storage/');}else{console.error('Image failed:',this.src);this.parentElement.style.display='none';}" 
                                         loading="lazy">
                                    <div class="info-image-overlay"></div>
                                </div>
                            @endforeach
                            
                            @if(count($allImages) > 1)
                            <div class="info-slider-dots">
                                @for($i = 0; $i < count($allImages); $i++)
                                    <span class="dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
                                @endfor
                            </div>
                            @endif
                        </div>
                    @endif
                    
                    <div class="{{ ($section->image || (!empty($section->images) && is_array($section->images) && count($section->images) > 0)) ? 'info-card-inner' : '' }}">
                        <div class="info-title">
                            <div class="info-title-icon">
                                <svg viewBox="0 0 24 24">
                                    {!! $categoryIcons[$category] !!}
                                </svg>
                            </div>
                            {{ $section->title ?: ($category === 'location' ? 'Location Information' : ($category === 'contact' ? 'Contact Information' : 'Information')) }}
                        </div>
                        
                        <div class="info-content">
                            @if($category === 'location')
                                {{-- Location Display --}}
                                <div style="margin-bottom: 25px;">
                                    <h5 style="color: #00bcd4; margin-bottom: 15px; font-weight: 600;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        </svg>
                                        Address
                                    </h5>
                                    <p style="font-size: 1.1rem; line-height: 1.8;">{{ $section->address }}</p>
                                </div>
                                
                                @if($section->phone_number || $section->email)
                                <div style="margin-bottom: 25px;">
                                    <h5 style="color: #00bcd4; margin-bottom: 15px; font-weight: 600;">Contact Details</h5>
                                    @if($section->phone_number)
                                    <p style="margin-bottom: 10px;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                        <strong>Phone:</strong> {{ $section->phone_number }}
                                    </p>
                                    @endif
                                    @if($section->email)
                                    <p>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <strong>Email:</strong> {{ $section->email }}
                                    </p>
                                    @endif
                                </div>
                                @endif
                                
                                @if($section->map_embed)
                                <div style="margin-top: 30px;">
                                    <h5 style="color: #00bcd4; margin-bottom: 15px; font-weight: 600;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                        Map Location
                                    </h5>
                                    <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.15);">
                                        {!! $section->map_embed !!}
                                    </div>
                                </div>
                                @endif
                            @elseif($category === 'contact')
                                {{-- Contact Display --}}
                                <div style="margin-bottom: 25px;">
                                    <h5 style="color: #00bcd4; margin-bottom: 15px; font-weight: 600;">Contact Details</h5>
                                    <p style="margin-bottom: 10px;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                        <strong>Phone:</strong> {{ $section->phone_number }}
                                    </p>
                                    <p>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <strong>Email:</strong> {{ $section->email }}
                                    </p>
                                </div>
                                
                                @if($section->instagram || $section->tiktok || $section->youtube || $section->telegram)
                                <div style="margin-top: 30px;">
                                    <h5 style="color: #00bcd4; margin-bottom: 20px; font-weight: 600;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px;">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                        </svg>
                                        Social Media
                                    </h5>
                                    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                                        @if($section->instagram)
                                        <a href="{{ $section->instagram }}" target="_blank" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: linear-gradient(135deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(225, 48, 108, 0.3);" onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 10px 30px rgba(225, 48, 108, 0.5)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(225, 48, 108, 0.3)';">
                                            <svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;">
                                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" fill="none" stroke="white" stroke-width="2"></path>
                                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke="white" stroke-width="2"></line>
                                            </svg>
                                            Instagram
                                        </a>
                                        @endif
                                        
                                        @if($section->tiktok)
                                        <a href="{{ $section->tiktok }}" target="_blank" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: linear-gradient(135deg, #000000 0%, #333333 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);" onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.5)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0, 0, 0, 0.3)';">
                                            <svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;">
                                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                            </svg>
                                            TikTok
                                        </a>
                                        @endif
                                        
                                        @if($section->youtube)
                                        <a href="{{ $section->youtube }}" target="_blank" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: linear-gradient(135deg, #FF0000 0%, #CC0000 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(255, 0, 0, 0.3);" onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 10px 30px rgba(255, 0, 0, 0.5)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(255, 0, 0, 0.3)';">
                                            <svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;">
                                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                            </svg>
                                            YouTube
                                        </a>
                                        @endif
                                        
                                        @if($section->telegram)
                                        <a href="{{ $section->telegram }}" target="_blank" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; background: linear-gradient(135deg, #0088cc 0%, #00aced 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(0, 136, 204, 0.3);" onmouseover="this.style.transform='translateY(-5px) scale(1.05)'; this.style.boxShadow='0 10px 30px rgba(0, 136, 204, 0.5)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0, 136, 204, 0.3)';">
                                            <svg viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;">
                                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                            </svg>
                                            Telegram
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            @else
                                {{-- Default Display --}}
                                {!! $section->content !!}
                            @endif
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
                    <h3>No Information Available</h3>
                    <p>Information for this category will be added soon.</p>
                </div>
            @endif
        </div>
        @endforeach
    </div>
</section>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <svg viewBox="0 0 24 24" fill="none">
        <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            
            // Smooth scroll to content
            setTimeout(() => {
                targetPane.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    });
});

// Back to Top Button
const backToTop = document.getElementById('backToTop');

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Animate cards on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
        }
    });
}, observerOptions);

document.querySelectorAll('.info-card').forEach(card => {
    observer.observe(card);
    
    // Mouse tracking for spotlight effect on image area
    const imageArea = card.querySelector('.info-images-slider, .info-card-image-wrapper');
    if (imageArea) {
        imageArea.addEventListener('mousemove', (e) => {
            const rect = imageArea.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            imageArea.style.setProperty('--mouse-x', x + '%');
            imageArea.style.setProperty('--mouse-y', y + '%');
        });
    }
});

// Navbar scroll effect
const navbar = document.querySelector('.navbar');
window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ========== IMAGE CAROUSEL AUTO-SLIDE ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎠 Initializing Information Image Carousels...');
    
    const infoCards = document.querySelectorAll('.info-card[data-section-id]');
    
    infoCards.forEach((card, cardIndex) => {
        const slides = card.querySelectorAll('.info-slide');
        const dots = card.querySelectorAll('.info-slider-dots .dot');
        
        if (slides.length <= 1) {
            console.log(`Card ${cardIndex}: Single image, skipping carousel`);
            return; // Skip if only one image
        }
        
        console.log(`Card ${cardIndex}: Found ${slides.length} slides, ${dots.length} dots`);
        
        let currentSlide = 0;
        let autoSlideInterval;
        
        // Function to go to specific slide
        function goToSlide(index) {
            // Remove active from current
            slides[currentSlide].classList.remove('active');
            if (dots[currentSlide]) {
                dots[currentSlide].classList.remove('active');
            }
            
            // Set new current
            currentSlide = index;
            
            // Add active to new
            slides[currentSlide].classList.add('active');
            if (dots[currentSlide]) {
                dots[currentSlide].classList.add('active');
            }
            
            // Update counter badge
            const counterBadge = card.querySelector('.image-counter-badge .counter-current');
            if (counterBadge) {
                counterBadge.textContent = currentSlide + 1;
            }
            
            console.log(`Card ${cardIndex}: Slide ${currentSlide + 1}/${slides.length}`);
        }
        
        // Function to go to next slide
        function nextSlide() {
            const nextIndex = (currentSlide + 1) % slides.length; // Infinite loop
            goToSlide(nextIndex);
        }
        
        // Start auto-slide (2 seconds interval)
        function startAutoSlide() {
            stopAutoSlide(); // Clear any existing interval
            autoSlideInterval = setInterval(() => {
                nextSlide();
            }, 2000); // 2 seconds per slide
            console.log(`Card ${cardIndex}: Auto-slide started (2s interval)`);
        }
        
        // Stop auto-slide
        function stopAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                console.log(`Card ${cardIndex}: Auto-slide stopped`);
            }
        }
        
        // Manual dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                console.log(`Card ${cardIndex}: Dot ${index + 1} clicked`);
                
                // Stop auto-slide when user manually navigates
                stopAutoSlide();
                goToSlide(index);
                
                // Resume auto-slide after 5 seconds of inactivity
                setTimeout(() => {
                    startAutoSlide();
                }, 5000);
            });
        });
        
        // Pause on hover
        card.addEventListener('mouseenter', () => {
            stopAutoSlide();
            console.log(`Card ${cardIndex}: Paused on hover`);
        });
        
        // Resume on mouse leave
        card.addEventListener('mouseleave', () => {
            startAutoSlide();
            console.log(`Card ${cardIndex}: Resumed after hover`);
        });
        
        // Start auto-slide on page load
        startAutoSlide();
    });
    
    console.log('✅ Image Carousels initialized successfully!');
});

// Category Modal Functions
function toggleCategoryModal() {
    const modal = document.getElementById('categoryModal');
    const btn = document.querySelector('.category-nav-btn');
    
    // Add pressing animation
    btn.classList.add('pressing');
    setTimeout(() => btn.classList.remove('pressing'), 600);
    
    modal.classList.toggle('active');
    
    // Toggle active class on button to keep it visible
    if (modal.classList.contains('active')) {
        btn.classList.add('active');
    } else {
        btn.classList.remove('active');
    }
}

function closeModalOnBackdrop(event) {
    // Close modal if clicked outside content area
    if (event.target.id === 'categoryModal') {
        toggleCategoryModal();
    }
}

function selectCategory(category) {
    // Close modal
    toggleCategoryModal();
    
    // Find and show the corresponding tab pane
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('active');
    });
    
    const targetPane = document.querySelector(`[data-category="${category}"]`);
    if (targetPane) {
        targetPane.classList.add('active');
        
        // Smooth scroll to the selected section with offset for navbar
        setTimeout(() => {
            const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 80;
            const targetPosition = targetPane.offsetTop - navbarHeight - 20;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
            
            // Manually trigger active state update
            setTimeout(() => {
                document.querySelectorAll('.category-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                const activeOption = document.querySelector(`.category-option[data-target="${category}"]`);
                if (activeOption) {
                    activeOption.classList.add('active');
                }
            }, 500);
        }, 100);
    }
}

// Close modal with ESC key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const modal = document.getElementById('categoryModal');
        if (modal.classList.contains('active')) {
            toggleCategoryModal();
        }
    }
});

// Scroll to top on page load
window.addEventListener('load', () => {
    window.scrollTo(0, 0);
    initScrollSpy();
    
    // Set initial active category (School Profile by default)
    setTimeout(() => {
        const firstCategory = document.querySelector('.category-option[data-target="profile"]');
        if (firstCategory) {
            firstCategory.classList.add('active');
        }
    }, 100);
});

// Scroll Spy - Highlight active category based on scroll position
function initScrollSpy() {
    const sections = document.querySelectorAll('.tab-pane');
    const categoryOptions = document.querySelectorAll('.category-option');
    
    const observerOptions = {
        root: null,
        rootMargin: '-20% 0px -60% 0px',
        threshold: 0
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const activeCategory = entry.target.getAttribute('data-category');
                
                // Remove active class from all options
                categoryOptions.forEach(option => {
                    option.classList.remove('active');
                });
                
                // Add active class to current category
                const activeOption = document.querySelector(`.category-option[data-target="${activeCategory}"]`);
                if (activeOption) {
                    activeOption.classList.add('active');
                }
            }
        });
    }, observerOptions);
    
    // Observe all sections
    sections.forEach(section => {
        observer.observe(section);
    });
}

// Manually trigger scroll spy on scroll
let scrollTimeout;
window.addEventListener('scroll', () => {
    clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(() => {
        updateActiveCategory();
    }, 50);
});

function updateActiveCategory() {
    const sections = document.querySelectorAll('.tab-pane');
    const categoryOptions = document.querySelectorAll('.category-option');
    const scrollPosition = window.scrollY + window.innerHeight / 3;
    
    let currentSection = null;
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            currentSection = section.getAttribute('data-category');
        }
    });
    
    if (currentSection) {
        categoryOptions.forEach(option => {
            option.classList.remove('active');
        });
        
        const activeOption = document.querySelector(`.category-option[data-target="${currentSection}"]`);
        if (activeOption) {
            activeOption.classList.add('active');
        }
    }
}

// Category Hint Tooltip Auto Show/Hide
function showCategoryHint() {
    const hint = document.getElementById('categoryHint');
    const categoryBtn = document.querySelector('.category-nav-btn');
    
    // Don't show if modal is already active
    if (categoryBtn && categoryBtn.classList.contains('active')) {
        return;
    }
    
    // Show hint with animation
    hint.classList.add('show');
    hint.classList.remove('hide');
    
    // Auto hide after 2.5 seconds
    setTimeout(() => {
        hint.classList.remove('show');
        hint.classList.add('hide');
        
        // Remove hide class after animation completes
        setTimeout(() => {
            hint.classList.remove('hide');
        }, 500);
    }, 2500);
}

// Show hint on page load
window.addEventListener('load', () => {
    // Delay hint appearance slightly after page transition
    setTimeout(() => {
        showCategoryHint();
    }, 1500);
});

// Show hint when navigating back to page
document.addEventListener('DOMContentLoaded', () => {
    // Show hint on page visibility change (when user returns to tab)
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            setTimeout(() => {
                showCategoryHint();
            }, 500);
        }
    });
});

// Hide hint when category button is clicked
const originalToggle = toggleCategoryModal;
toggleCategoryModal = function() {
    const hint = document.getElementById('categoryHint');
    hint.classList.remove('show');
    hint.classList.add('hide');
    originalToggle();
};

// Mobile Navbar Auto-Close - Wrapped in DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.getElementById('navbarNav');
    const navbarToggler = document.querySelector('.navbar-toggler');
    
    if (!navbar || !navbarToggler) return; // Safety check
    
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
});
</script>

</div><!-- End .page-content -->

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
