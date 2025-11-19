<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | NoirVault Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome with fallback -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://use.fontawesome.com/releases/v6.4.0/css/all.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        :root {
            --primary: #00bcd4;
            --primary-dark: #0097a7;
            --dark: #000000;
            --light: #ffffff;
        }
        
        /* Admin Logo Styling - Large and Consistent */
        .admin-logo {
            height: 70px;
            width: auto;
            transition: all 0.3s ease;
            filter: brightness(1.2) drop-shadow(0 0 10px rgba(0, 188, 212, 0.3));
        }
        
        .admin-logo:hover {
            transform: scale(1.1) rotate(2deg);
            filter: brightness(1.4) drop-shadow(0 0 15px rgba(0, 188, 212, 0.5));
        }
        
        .admin-title {
            color: var(--light) !important;
            font-weight: 900;
            font-size: 1.3rem;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
            transition: all 0.3s ease;
        }
        
        .admin-title:hover {
            color: #00bcd4 !important;
            text-shadow: 0 0 30px rgba(0, 188, 212, 0.8);
        }
        
        .admin-brand-container {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .admin-brand-container:hover {
            background: rgba(0, 188, 212, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 188, 212, 0.2);
        }
        
        .admin-brand-container:hover .admin-logo {
            transform: scale(1.1) rotate(2deg);
            filter: brightness(1.4) drop-shadow(0 0 15px rgba(0, 188, 212, 0.5));
        }
        
        .admin-brand-container:hover .admin-title {
            color: #00bcd4 !important;
            text-shadow: 0 0 30px rgba(0, 188, 212, 0.8);
        }
        
        /* Responsive adjustments for admin logo */
        @media (max-width: 768px) {
            .admin-logo {
                height: 50px;
            }
            
            .admin-title {
                font-size: 1.1rem;
                letter-spacing: 1px;
            }
        }

        /* Premium Sidebar with Glassmorphism - Matching Public Navbar */
        .sidebar {
            background: rgba(0, 0, 0, 0.4) !important;
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            height: 100vh;
            color: white;
            width: 260px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid rgba(0, 188, 212, 0.2);
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.1);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Animated border gradient for sidebar */
        .sidebar::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(180deg, 
                transparent 0%, 
                #00bcd4 25%, 
                #9c27b0 50%, 
                #00bcd4 75%, 
                transparent 100%);
            background-size: 100% 200%;
            animation: borderFlowVertical 4s linear infinite;
            opacity: 0.8;
        }
        
        @keyframes borderFlowVertical {
            0% { background-position: 0% 0%; }
            100% { background-position: 0% 200%; }
        }
        
        @keyframes borderFlow {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        /* Enhanced sidebar brand styling */
        .sidebar .navbar-brand, .sidebar h4 {
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--light) !important;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.5);
            position: relative;
            display: inline-block;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .sidebar .navbar-brand:hover, .sidebar h4:hover {
            color: #00bcd4 !important;
            text-shadow: 0 0 30px rgba(0, 188, 212, 0.8),
                         0 0 60px rgba(0, 188, 212, 0.4);
            transform: translateY(-2px);
        }

        /* Premium nav links with effects matching public navbar */
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0.3rem 0;
            position: relative;
            padding: 0.8rem 1rem !important;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Glowing underline effect for sidebar links */
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 20%;
            background: linear-gradient(90deg, #00bcd4, #ffffff);
            box-shadow: 0 0 10px rgba(0, 188, 212, 0.8);
            transition: width 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Particle burst effect for sidebar links */
        .sidebar .nav-link::after {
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

        .sidebar .nav-link:hover {
            color: #00bcd4 !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
            transform: translateX(8px);
            background: rgba(0, 188, 212, 0.1) !important;
        }

        .sidebar .nav-link:hover::before {
            width: 60%;
        }

        .sidebar .nav-link:hover::after {
            width: 100px;
            height: 100px;
            opacity: 0.4;
            animation: particleBurst 0.8s ease-out;
        }

        /* Active nav link */
        .sidebar .nav-link.active {
            color: #00bcd4 !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 0.8);
            background: rgba(0, 188, 212, 0.15) !important;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active::before {
            width: 60%;
        }

        @keyframes particleBurst {
            0% {
                width: 0;
                height: 0;
                opacity: 0.4;
            }
            100% {
                width: 120px;
                height: 120px;
                opacity: 0;
            }
        }

        /* Icon animations */
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(0, 188, 212, 0.6));
        }

        .sidebar .nav-link.active i {
            transform: scale(1.15);
            filter: drop-shadow(0 0 6px rgba(0, 188, 212, 0.5));
        }
        
        /* Ensure ALL sidebar text is white - CRITICAL FIX */
        .sidebar,
        .sidebar *,
        .sidebar h1, .sidebar h2, .sidebar h3, .sidebar h4, .sidebar h5, .sidebar h6,
        .sidebar p, .sidebar span, .sidebar div, .sidebar small, .sidebar strong,
        .sidebar .dropdown-menu,
        .sidebar .dropdown-item {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        /* Override any Bootstrap classes that force dark text */
        .sidebar .text-dark {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        /* Fix user icon in white circle */
        .sidebar .bg-white i {
            color: rgba(0, 0, 0, 0.8) !important;
        }
        
        /* Fix role badge to match theme */
        .sidebar .badge {
            background: rgba(0, 188, 212, 0.35) !important;
            color: #ffffff !important;
            border: 1px solid rgba(0, 188, 212, 0.7) !important;
        }

        /* Ultra-specific override for sidebar role badge so page-level .badge rules (e.g. admin/komentar) cannot override it */
        .sidebar .role-badge,
        .sidebar .role-badge * {
            background: rgba(0, 188, 212, 0.45) !important;
            color: #ffffff !important;
            border-color: rgba(0, 188, 212, 0.85) !important;
        }
        
        /* Fix dropdown styling */
        .sidebar .dropdown-menu {
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(0, 188, 212, 0.3) !important;
        }
        
        .sidebar .dropdown-item {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        .sidebar .dropdown-item:hover {
            background: rgba(0, 188, 212, 0.2) !important;
            color: #00bcd4 !important;
        }
        
        .sidebar .dropdown-item.text-danger {
            color: #ff6b6b !important;
        }
        
        .sidebar .dropdown-item.text-danger:hover {
            color: #ff5252 !important;
        }
        
        /* Fix horizontal rule */
        .sidebar hr {
            border-color: rgba(255, 255, 255, 0.2) !important;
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
            /* Hide legacy top-left toggle on mobile; use centered FAB instead */
            .sidebar-toggle {
                display: none !important;
            }
        }
        
        .sidebar-toggle {
            display: none !important;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1001;
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: white;
            padding: 12px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .sidebar-toggle:hover {
            background: rgba(0, 188, 212, 1);
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4);
        }

        /* Floating Sidebar FAB */
        .sidebar-fab {
            position: fixed;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1100;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(0, 188, 212, 0.3);
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.3);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .sidebar-fab:hover {
            background: rgba(0, 188, 212, 1);
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.4);
        }

        /* On tablet/mobile: place FAB next to sidebar edge, centered vertically */
        @media (max-width: 992px) {
            .sidebar-fab {
                left: 16px;
            }

            /* When sidebar is open, move FAB to the right edge of the sidebar (260px) */
            .sidebar.show + .sidebar-fab {
                left: 260px;
            }
        }
        /* Premium Glassmorphism Stat Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.1);
            border: 1px solid rgba(0, 188, 212, 0.2);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #00bcd4 25%, #ffffff 50%, #00bcd4 75%, transparent 100%);
            background-size: 200% 100%;
            animation: borderFlow 4s linear infinite;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.2);
            border-color: rgba(0, 188, 212, 0.4);
        }
        /* Premium Glassmorphism Stat Icons */
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: rgba(0, 188, 212, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.2);
            color: #00bcd4;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 188, 212, 0.3), transparent);
            transform: translate(-50%, -50%);
            transition: all 0.6s ease;
            opacity: 0;
        }
        
        .stat-card:hover .stat-icon {
            transform: scale(1.1);
            background: rgba(0, 188, 212, 0.2);
            border-color: rgba(0, 188, 212, 0.4);
            box-shadow: 0 0 20px rgba(0, 188, 212, 0.3);
        }
        
        .stat-card:hover .stat-icon::after {
            width: 80px;
            height: 80px;
            opacity: 0.4;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        /* Premium Glassmorphism Cards */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.1);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.08);
            margin-bottom: 25px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #00bcd4 50%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.15);
            border-color: rgba(0, 188, 212, 0.2);
        }
        
        .card:hover::before {
            opacity: 1;
        }
        /* Premium Glassmorphism Buttons */
        .btn-primary {
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: all 0.6s ease;
        }
        
        .btn-primary:hover {
            background: rgba(0, 188, 212, 1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 188, 212, 0.4);
            border-color: rgba(0, 188, 212, 0.5);
        }
        
        .btn-primary:hover::before {
            width: 100px;
            height: 100px;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.2);
            color: #00bcd4;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(0, 188, 212, 0.1);
            border-color: rgba(0, 188, 212, 0.4);
            transform: translateY(-2px);
        }
        /* Premium Glassmorphism Alerts */
        .alert {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.2);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 188, 212, 0.1);
            color: rgba(0, 0, 0, 0.8);
            position: relative;
            overflow: hidden;
        }
        
        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #00bcd4, #ffffff, #00bcd4);
            background-size: 200% 100%;
            animation: borderFlow 3s linear infinite;
        }
        
        .alert-success {
            border-color: rgba(0, 188, 212, 0.3);
        }
        
        .alert-info {
            border-color: rgba(0, 188, 212, 0.4);
        }
        /* Premium Glassmorphism Tables */
        .table-responsive {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.1);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.08);
        }
        
        .table th {
            background: rgba(0, 188, 212, 0.05);
            backdrop-filter: blur(10px);
            border: none;
            font-weight: 700;
            color: #00bcd4;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
        }
        
        .table td {
            vertical-align: middle;
            border-color: rgba(0, 188, 212, 0.1);
            padding: 1rem;
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(0, 188, 212, 0.03);
        }
        
        .table tbody tr:hover td {
            color: rgba(0, 0, 0, 0.9);
        }
        /* Premium Glassmorphism Interaction Buttons */
        .interaction-btn {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.2);
            padding: 10px 15px;
            border-radius: 25px;
            cursor: pointer;
            color: #00bcd4;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .interaction-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(0, 188, 212, 0.1);
            transform: translate(-50%, -50%);
            transition: all 0.5s ease;
        }
        
        .interaction-btn:hover {
            transform: translateY(-3px);
            background: rgba(0, 188, 212, 0.1);
            border-color: rgba(0, 188, 212, 0.4);
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.2);
        }
        
        .interaction-btn:hover::before {
            width: 100px;
            height: 100px;
        }
        
        .interaction-btn.liked {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border-color: rgba(231, 76, 60, 0.2);
        }
        
        .interaction-btn.liked::before {
            background: rgba(231, 76, 60, 0.1);
        }
        
        .interaction-btn.bookmarked {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
            border-color: rgba(243, 156, 18, 0.2);
        }
        
        .interaction-btn.shared {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
            border-color: rgba(52, 152, 219, 0.2);
        }
        /* Premium Card Hover Effects */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card-hover::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #00bcd4, transparent, #00bcd4);
            background-size: 200% 200%;
            border-radius: inherit;
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
            animation: borderFlow 3s linear infinite;
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.2);
        }
        
        .card-hover:hover::before {
            opacity: 0.6;
        }
        /* Premium Glassmorphism Category Filter */
        .category-filter {
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .category-filter::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #ffffff 25%, #00bcd4 50%, #ffffff 75%, transparent 100%);
            background-size: 200% 100%;
            animation: borderFlow 4s linear infinite;
        }
            margin-bottom: 30px;
        }
        /* Premium Glassmorphism Nav Pills */
        .nav-pills .nav-link {
            color: rgba(0, 0, 0, 0.6);
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 188, 212, 0.1);
            margin: 0 5px;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .nav-pills .nav-link:hover {
            background: rgba(0, 188, 212, 0.1);
            border-color: rgba(0, 188, 212, 0.3);
            color: #00bcd4;
            transform: translateY(-2px);
        }
        
        .nav-pills .nav-link.active {
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
        }
        /* Premium Glassmorphism Stats Card */
        .stats-card {
            background: rgba(0, 188, 212, 0.9);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 188, 212, 0.3);
            color: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.2);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #ffffff 25%, #00bcd4 50%, #ffffff 75%, transparent 100%);
            background-size: 200% 100%;
            animation: borderFlow 4s linear infinite;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 188, 212, 0.3);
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
    
    <!-- Admin White Theme Override -->
    <style>
        /* Override the dark theme for admin pages to use white background */
        html, body {
            background: #ffffff !important;
            color: #333333 !important;
        }
        
        /* Premium Main Content Area */
        .main-content {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.95) 0%, 
                rgba(240, 248, 255, 0.98) 50%, 
                rgba(255, 255, 255, 0.95) 100%) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            color: rgba(0, 0, 0, 0.87) !important;
            min-height: 100vh;
            position: relative;
        }
        
        .main-content::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 188, 212, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 188, 212, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(0, 188, 212, 0.01) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Premium Glassmorphism Cards Override */
        .card, .stat-card {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            color: rgba(0, 0, 0, 0.87) !important;
            border: 1px solid rgba(0, 188, 212, 0.2) !important;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.1) !important;
        }
        
        .card-header, .card-footer {
            background: rgba(0, 188, 212, 0.05) !important;
            backdrop-filter: blur(10px) !important;
            color: #00bcd4 !important;
            border-color: rgba(0, 188, 212, 0.2) !important;
            font-weight: 600 !important;
        }
        
        .card-body {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px) !important;
            color: rgba(0, 0, 0, 0.87) !important;
        }

        /* Global admin action buttons (view / edit / delete / add) */
        .btn-view-cyan {
            background-color: #00bcd4 !important;
            border-color: #00bcd4 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 188, 212, 0.35) !important;
            transition: all 0.25s ease;
        }
        .btn-view-cyan i {
            color: #ffffff !important;
        }
        .btn-view-cyan:hover,
        .btn-view-cyan:focus {
            background-color: #00a0b7 !important;
            border-color: #0097a7 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px rgba(0, 188, 212, 0.45) !important;
            transform: translateY(-1px);
        }
        .btn-view-cyan:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0, 188, 212, 0.3) !important;
        }

        .btn-edit-aqua {
            background-color: #00d2b8 !important;
            border-color: #00bca4 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 210, 184, 0.35) !important;
            transition: all 0.25s ease;
        }
        .btn-edit-aqua i {
            color: #ffffff !important;
        }
        .btn-edit-aqua:hover,
        .btn-edit-aqua:focus {
            background-color: #00b49a !important;
            border-color: #009e86 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px rgba(0, 180, 154, 0.45) !important;
            transform: translateY(-1px);
        }
        .btn-edit-aqua:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0, 255, 255, 0.3) !important;
        }

        .btn-delete-red {
            background-color: #f44336 !important;
            border-color: #f44336 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(244, 67, 54, 0.35) !important;
            transition: all 0.25s ease;
        }
        .btn-delete-red i {
            color: #ffffff !important;
        }
        .btn-delete-red:hover,
        .btn-delete-red:focus {
            background-color: #d32f2f !important;
            border-color: #c62828 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px rgba(244, 67, 54, 0.45) !important;
            transform: translateY(-1px);
        }
        .btn-delete-red:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3) !important;
        }

        .btn-add-deepsky {
            background-color: #00bfff !important;
            border-color: #00bfff !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0, 191, 255, 0.4) !important;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-add-deepsky i {
            color: #ffffff !important;
        }
        .btn-add-deepsky:hover,
        .btn-add-deepsky:focus {
            background-color: #00a5db !important;
            border-color: #0094c4 !important;
            color: #ffffff !important;
            box-shadow: 0 6px 14px rgba(0, 191, 255, 0.6) !important;
            transform: translateY(-1px);
        }
        .btn-add-deepsky:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0, 191, 255, 0.4) !important;
        }

        /* Premium Text Colors */
        .text-muted {
            color: rgba(0, 0, 0, 0.6) !important;
        }
        
        .text-dark {
            color: rgba(0, 0, 0, 0.87) !important;
        }
        
        .text-primary {
            color: #00bcd4 !important;
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: rgba(0, 0, 0, 0.9) !important;
            font-weight: 700 !important;
        }
        
        p, span, div {
            color: rgba(0, 0, 0, 0.8) !important;
        }
        
        /* Premium Transparent Glassmorphism Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(40px) saturate(200%) !important;
            -webkit-backdrop-filter: blur(40px) saturate(200%) !important;
            border-bottom: 1px solid rgba(0, 188, 212, 0.2) !important;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.15) !important;
            position: relative;
        }
        
        .navbar::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #00bcd4 25%, #ffffff 50%, #00bcd4 75%, transparent 100%);
            background-size: 200% 100%;
            animation: borderFlow 4s linear infinite;
            opacity: 0.8;
        }
        
        .navbar-brand {
            color: #00bcd4 !important;
            font-weight: 900 !important;
            text-shadow: 0 0 25px rgba(0, 188, 212, 0.8) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            border-radius: 12px !important;
            padding: 8px 16px !important;
        }
        
        .navbar-brand:hover {
            color: #00bcd4 !important;
            background: rgba(255, 255, 255, 0.2) !important;
            text-shadow: 0 0 30px rgba(0, 188, 212, 1) !important;
            transform: scale(1.05) !important;
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4) !important;
        }
        
        .navbar-nav .nav-link {
            color: rgba(0, 0, 0, 0.9) !important;
            font-weight: 700 !important;
            transition: all 0.3s ease !important;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.8) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px) !important;
            border-radius: 8px !important;
            padding: 8px 16px !important;
            margin: 0 4px !important;
        }
        
        .navbar-nav .nav-link:hover {
            color: #00bcd4 !important;
            background: rgba(255, 255, 255, 0.2) !important;
            text-shadow: 0 0 20px rgba(0, 188, 212, 1) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3) !important;
        }
        
        /* Premium Transparent Navbar Elements */
        .navbar .navbar-text,
        .navbar .dropdown-toggle,
        .navbar .btn,
        .navbar span,
        .navbar p {
            color: rgba(0, 0, 0, 0.9) !important;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.6) !important;
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px) !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
        }
        
        .navbar .dropdown-menu {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(0, 188, 212, 0.3) !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 188, 212, 0.2) !important;
        }
        
        .navbar .dropdown-item {
            color: rgba(0, 0, 0, 0.8) !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        
        .navbar .dropdown-item:hover {
            background: rgba(0, 188, 212, 0.1) !important;
            color: #00bcd4 !important;
            text-shadow: 0 0 10px rgba(0, 188, 212, 0.5) !important;
        }
        
        .navbar .btn-outline-light,
        .navbar .btn-light,
        .navbar .btn {
            color: rgba(0, 0, 0, 0.9) !important;
            border: 1px solid rgba(0, 188, 212, 0.3) !important;
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(10px) !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.6) !important;
            transition: all 0.3s ease !important;
        }
        
        .navbar .btn-outline-light:hover,
        .navbar .btn-light:hover,
        .navbar .btn:hover {
            background: rgba(0, 188, 212, 0.2) !important;
            color: #00bcd4 !important;
            border-color: rgba(0, 188, 212, 0.5) !important;
            text-shadow: 0 0 15px rgba(0, 188, 212, 0.8) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3) !important;
        }
        
        /* Premium Glassmorphism Tables Override */
        .table {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px) !important;
            color: rgba(0, 0, 0, 0.87) !important;
        }
        
        .table th {
            background: rgba(0, 188, 212, 0.08) !important;
            backdrop-filter: blur(10px) !important;
            color: #00bcd4 !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }
        
        .table td {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(5px) !important;
            color: rgba(0, 0, 0, 0.8) !important;
            border-color: rgba(0, 188, 212, 0.1) !important;
        }
        
        .table tbody tr:hover {
            background: rgba(0, 188, 212, 0.05) !important;
        }
        
        .table tbody tr:hover td {
            color: rgba(0, 0, 0, 0.9) !important;
        }
        
        /* Premium Glassmorphism Forms */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            color: rgba(0, 0, 0, 0.87) !important;
            border: 1px solid rgba(0, 188, 212, 0.2) !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.05) !important;
            transition: all 0.3s ease !important;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.95) !important;
            border-color: rgba(0, 188, 212, 0.5) !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 188, 212, 0.25) !important;
        }
        
        /* Premium Glassmorphism Alerts Override */
        .alert-success {
            background: rgba(0, 188, 212, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            color: rgba(0, 0, 0, 0.8) !important;
            border: 1px solid rgba(0, 188, 212, 0.3) !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 20px rgba(0, 188, 212, 0.1) !important;
        }
        
        .alert-danger {
            background: rgba(231, 76, 60, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            color: rgba(0, 0, 0, 0.8) !important;
            border: 1px solid rgba(231, 76, 60, 0.3) !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 20px rgba(231, 76, 60, 0.1) !important;
        }
        
        .alert-info {
            background: rgba(52, 152, 219, 0.1) !important;
            backdrop-filter: blur(15px) !important;
            color: rgba(0, 0, 0, 0.8) !important;
            border: 1px solid rgba(52, 152, 219, 0.3) !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 20px rgba(52, 152, 219, 0.1) !important;
        }
        
        /* Buttons - keep original styling but ensure they work on white bg */
        .btn {
            border: 1px solid transparent;
        }
        
        /* Premium Glassmorphism Breadcrumb */
        .breadcrumb {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(0, 188, 212, 0.1) !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.05) !important;
        }
        
        .breadcrumb-item a {
            color: #00bcd4 !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        
        .breadcrumb-item a:hover {
            color: rgba(0, 188, 212, 0.8) !important;
            text-shadow: 0 0 5px rgba(0, 188, 212, 0.3) !important;
        }
        
        .breadcrumb-item.active {
            color: rgba(0, 0, 0, 0.6) !important;
        }
        
        /* Override any remaining dark theme elements */
        .bg-light {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px) !important;
            color: rgba(0, 0, 0, 0.87) !important;
        }
        
        .bg-white {
            background: #ffffff !important;
            color: #333333 !important;
        }
        
        /* Premium Glassmorphism Pagination */
        .page-link {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px) !important;
            color: #00bcd4 !important;
            border: 1px solid rgba(0, 188, 212, 0.2) !important;
            border-radius: 10px !important;
            margin: 0 2px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        
        .page-link:hover {
            background: rgba(0, 188, 212, 0.1) !important;
            color: #00bcd4 !important;
            border-color: rgba(0, 188, 212, 0.4) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.2) !important;
        }
        
        .page-item.active .page-link {
            background: rgba(0, 188, 212, 0.9) !important;
            backdrop-filter: blur(15px) !important;
            color: #ffffff !important;
            border-color: rgba(0, 188, 212, 0.5) !important;
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3) !important;
        }
    </style>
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
        
        /* Ensure no overlay blocks content - EXCLUDE MODALS */
        body:not(.modal-open) * {
            pointer-events: auto !important;
        }
        
        /* Fix modal pointer events and z-index issues */
        .modal {
            pointer-events: auto !important;
            z-index: 1055 !important;
        }
        
        .modal-backdrop {
            pointer-events: auto !important;
            z-index: 1050 !important;
        }
        
        .modal-dialog {
            pointer-events: auto !important;
        }
        
        .modal-content {
            pointer-events: auto !important;
        }
        
        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden !important;
        }
        
        /* Fix fullscreen modal and other high z-index elements */
        .fullscreen-modal {
            pointer-events: auto !important;
            z-index: 9999 !important;
        }
        
        .dropdown-menu {
            pointer-events: auto !important;
            z-index: 1060 !important;
        }
        
        /* Fix file upload modals specifically */
        .file-input-wrapper input[type=file] {
            pointer-events: auto !important;
        }
        
        .file-input-label {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
        
        /* Fix image preview interactions */
        .image-preview-item {
            pointer-events: auto !important;
        }
        
        .image-preview-btn, .image-remove-btn, .photo-remove {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
        
        /* Fix form interactions */
        .modal form, .modal input, .modal textarea, .modal select, .modal button {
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
                    <div class="text-center mb-4">
                        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center justify-content-center mb-2 admin-brand-container text-decoration-none">
                            <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" class="admin-logo me-2">
                            <div class="text-start">
                                <h4 class="mb-0 admin-title">NoirVault</h4>
                                <small class="text-white-50">Admin Panel</small>
                            </div>
                        </a>
                    </div>
                    
                    <div class="text-center mb-4">
                        <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        @php
                            // Check which guard is actually authenticated
                            $currentUser = null;
                            $currentRole = '';
                            $isSuperAdmin = false;
                            $displayName = 'Admin';
                            $displayRole = 'Admin';
                            if (Auth::guard('petugas')->check()) {
                                $currentUser = Auth::guard('petugas')->user();
                                $isSuperAdmin = ($currentUser && method_exists($currentUser, 'isSuperAdmin')) ? $currentUser->isSuperAdmin() : false;
                                $displayName = $currentUser->nama ?? $currentUser->username ?? 'Admin';
                                $displayRole = $isSuperAdmin ? 'Super Admin' : ucfirst($currentUser->role ?? 'Admin');
                            } elseif (Auth::guard('web')->check()) {
                                $currentUser = Auth::guard('web')->user();
                                $isSuperAdmin = ($currentUser && method_exists($currentUser, 'isSuperAdmin')) ? $currentUser->isSuperAdmin() : false;
                                $displayName = $currentUser->nama ?? $currentUser->name ?? 'Admin';
                                $displayRole = $isSuperAdmin ? 'Super Admin' : ucfirst($currentUser->role ?? 'Admin');
                            }
                        @endphp
                        <h6 class="mt-2 mb-1">{{ $displayName }}</h6>
                        <small class="text-white-50">{{ $currentUser ? $currentUser->email : 'admin@smkn4.com' }}</small>
                        <div class="mt-1">
                            <span class="badge role-badge">{{ $displayRole }}</span>
                        </div>
                    </div>

                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">
                            <i class="fas fa-chart-line me-2"></i> Analytics
                        </a>
                        <a class="nav-link d-flex justify-content-between align-items-center {{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'active' : '' }}" data-bs-toggle="collapse" href="#manageContents" role="button" aria-expanded="{{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'true' : 'false' }}" aria-controls="manageContents">
                            <span><i class="fas fa-layer-group me-2"></i> Manage Contents</span>
                            <i class="fas fa-chevron-down small"></i>
                        </a>
                        <div class="collapse {{ (request()->routeIs('fotos.*') || request()->routeIs('galleries.*') || request()->routeIs('kategoris.*')) ? 'show' : '' }}" id="manageContents">
                            <nav class="nav flex-column ms-3">
                                <a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}">
                                    <i class="fas fa-folder me-2"></i> Galleries
                                </a>
                                <a class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}" href="{{ route('kategoris.index') }}">
                                    <i class="fas fa-tags me-2"></i> Categories
                                </a>
                            </nav>
                        </div>
                        <a class="nav-link d-flex justify-content-between align-items-center {{ (request()->routeIs('admin.komentar.*') || request()->routeIs('information.admin') || request()->routeIs('agenda.admin')) ? 'active' : '' }}" data-bs-toggle="collapse" href="#manageCommunity" role="button" aria-expanded="{{ (request()->routeIs('admin.komentar.*') || request()->routeIs('information.admin') || request()->routeIs('agenda.admin')) ? 'true' : 'false' }}" aria-controls="manageCommunity">
                            <span><i class="fas fa-users me-2"></i> Manage Publication</span>
                            <i class="fas fa-chevron-down small"></i>
                        </a>
                        <div class="collapse {{ (request()->routeIs('admin.komentar.*') || request()->routeIs('information.admin') || request()->routeIs('agenda.admin')) ? 'show' : '' }}" id="manageCommunity">
                            <nav class="nav flex-column ms-3">
                                <a class="nav-link {{ request()->routeIs('admin.komentar.*') ? 'active' : '' }}" href="{{ route('admin.komentar.index') }}">
                                    <i class="fas fa-comments me-2"></i> Manage Comments
                                </a>
                                <a class="nav-link {{ request()->routeIs('information.admin') ? 'active' : '' }}" href="{{ route('information.admin') }}">
                                    <i class="fas fa-info-circle me-2"></i> Manage Information
                                </a>
                                <a class="nav-link {{ request()->routeIs('agenda.admin') ? 'active' : '' }}" href="{{ route('agenda.admin') }}">
                                    <i class="fas fa-calendar-alt me-2"></i> Manage Agenda
                                </a>
                            </nav>
                        </div>
                        @php
                            // Check which guard is actually authenticated
                            $isAdmin = false;
                            $isSuperAdmin = false;
                            
                            if (auth()->guard('petugas')->check()) {
                                $petugas = auth()->guard('petugas')->user();
                                $isAdmin = $petugas && ($petugas->isAdmin() || $petugas->isSuperAdmin());
                                $isSuperAdmin = $petugas && $petugas->isSuperAdmin();
                            } elseif (auth()->guard('web')->check()) {
                                $user = auth()->guard('web')->user();
                                $isAdmin = $user && $user->canAccessAdmin();
                                $isSuperAdmin = $user && $user->isSuperAdmin();
                            }
                        @endphp
                        @if($isAdmin)
                        <a class="nav-link {{ (request()->routeIs('admin.management') || request()->routeIs('admin.management.*')) ? 'active' : '' }}" href="{{ route('admin.management') }}">
                            <i class="fas fa-user-shield me-2"></i> Management Admin
                        </a>
                        @endif
                        <hr class="my-3">
                        <div class="nav-item dropdown dropup">
                            <a class="nav-link dropdown-toggle" href="#" id="settingsMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="settingsMenu">
                                <li><a class="dropdown-item" href="#" onclick="openAdminProfileSettingsModal()"><i class="fas fa-user-edit me-2"></i>Profile Setting</a></li>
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

    <!-- Collapsible sidebar controller (persistent, tooltips, responsive) -->
    <script>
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
                    // mobile: hide collapse state
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.remove('show');
                    document.documentElement.classList.remove('sb-open');
                } else {
                    // desktop: apply saved state
                    const saved2 = localStorage.getItem('sb_collapsed');
                    const shouldCollapse2 = saved2 === null ? true : saved2 === '1';
                    sidebar.classList.toggle('collapsed', shouldCollapse2);
                    sidebar.classList.remove('show');
                    document.documentElement.classList.toggle('sb-open', !shouldCollapse2);
                }
            });
        });
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const isOpen = sidebar.classList.toggle('show');
            // If desktop, reflect state in 'collapsed' and persist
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

        // CSRF Token setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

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
        
        // Minimal Modal fixes - Only fix interaction issues
        $(document).ready(function() {
            console.log('🔧 Applying minimal modal fixes...');
            
            // Only fix interactions when modal is shown - NO visual changes
            $(document).on('show.bs.modal', '.modal', function() {
                console.log('🚀 Modal showing:', this.id);
                const modal = $(this);
                
                // Only fix pointer-events for interactivity
                modal.css('pointer-events', 'auto');
                
                // Fix only interactive elements
                modal.find('input, textarea, select, button, .btn, .form-control, .btn-close, label').css('pointer-events', 'auto');
            });
            
            // Fix backdrop only 
            $(document).on('shown.bs.modal', '.modal', function() {
                $('.modal-backdrop').css('pointer-events', 'none');
            });
            
            console.log('✅ Minimal modal fixes applied');
        });

        <!-- Admin Profile Settings Modal Functions -->
        function openAdminProfileSettingsModal() {
            const modalElement = document.getElementById('adminProfileSettingsModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        }

        async function saveAdminProfileSettings() {
            const name = document.getElementById('adminProfileName').value.trim();
            const username = document.getElementById('adminProfileUsername').value.trim();
            const errorDiv = document.getElementById('adminUsernameError');
            
            errorDiv.style.display = 'none';
            
            if (!name || !username) {
                alert('Name and username are required');
                return;
            }
            
            try {
                const response = await fetch('/api/admin/update-profile', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        name: name,
                        username: username
                    })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    if (data.success) {
                        // Close modal and show success
                        const modal = bootstrap.Modal.getInstance(document.getElementById('adminProfileSettingsModal'));
                        modal.hide();
                        
                        // Update displayed name in sidebar if exists
                        const sidebarName = document.querySelector('.sidebar h6');
                        if (sidebarName) {
                            sidebarName.textContent = name;
                        }
                        
                        alert('Profile updated successfully!');
                    } else {
                        if (data.errors && data.errors.username) {
                            errorDiv.textContent = data.errors.username[0];
                            errorDiv.style.display = 'block';
                        } else {
                            alert('Error updating profile: ' + (data.message || 'Unknown error'));
                        }
                    }
                } else {
                    alert('Error updating profile: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating profile. Please try again.');
            }
        }
    </script>

    <!-- Admin Profile Settings Modal -->
    <div class="modal fade" id="adminProfileSettingsModal" tabindex="-1" aria-labelledby="adminProfileSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content admin-profile-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminProfileSettingsModalLabel">
                        <i class="fas fa-user-edit me-2"></i>Admin Profile Setting
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="adminProfileForm">
                        <div class="mb-3">
                            <label for="adminProfileName" class="form-label">Name</label>
                            <input type="text" class="form-control admin-profile-input" id="adminProfileName" value="{{ $displayName }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="adminProfileUsername" class="form-label">Username</label>
                            <input type="text" class="form-control admin-profile-input" id="adminProfileUsername" value="{{ $currentUser ? ($currentUser->username ?? '') : '' }}" required>
                            <div id="adminUsernameError" class="text-danger mt-1" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <label for="adminProfileEmail" class="form-label">Email</label>
                            <input type="email" class="form-control admin-profile-input" id="adminProfileEmail" value="{{ $currentUser ? $currentUser->email : '' }}" readonly>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveAdminProfileSettings()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <style>
    /* Admin Profile Modal Styling - Admin Theme Friendly */
    .admin-profile-modal {
        background: rgba(255, 255, 255, 0.98) !important; /* Light background like other admin modals */
        backdrop-filter: blur(15px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(15px) saturate(180%) !important;
        border: 2px solid rgba(0, 188, 212, 0.3) !important;
        border-radius: 15px !important;
        box-shadow: 0 8px 32px rgba(0, 188, 212, 0.15) !important;
        color: rgba(0, 0, 0, 0.87) !important; /* Dark text for readability */
        pointer-events: auto !important;
    }

    .admin-profile-modal .modal-header {
        background: rgba(0, 188, 212, 0.08) !important;
        backdrop-filter: blur(10px) !important;
        border-bottom: 1px solid rgba(0, 188, 212, 0.2) !important;
        border-radius: 15px 15px 0 0 !important;
        color: rgba(0, 0, 0, 0.87) !important;
        pointer-events: auto !important;
    }

    .admin-profile-modal .modal-title {
        color: #00bcd4 !important;
        font-weight: 700 !important;
        text-shadow: none !important; /* Remove glow for admin theme */
    }

    .admin-profile-modal .modal-body {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        pointer-events: auto !important;
        color: rgba(0, 0, 0, 0.87) !important;
    }

    .admin-profile-modal .modal-footer {
        background: rgba(0, 188, 212, 0.03) !important;
        backdrop-filter: blur(10px) !important;
        border-top: 1px solid rgba(0, 188, 212, 0.15) !important;
        border-radius: 0 0 15px 15px !important;
        pointer-events: auto !important;
    }

    .admin-profile-input {
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(0, 188, 212, 0.3) !important;
        border-radius: 12px !important;
        color: rgba(0, 0, 0, 0.87) !important; /* Dark text for admin theme */
        transition: all 0.3s ease !important;
        pointer-events: auto !important;
    }

    .admin-profile-input:focus {
        background: rgba(255, 255, 255, 0.95) !important;
        border-color: rgba(0, 188, 212, 0.6) !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 188, 212, 0.25) !important;
        color: rgba(0, 0, 0, 0.9) !important;
        outline: none !important;
    }

    .admin-profile-input::placeholder {
        color: rgba(0, 0, 0, 0.6) !important;
    }

    .admin-profile-input[readonly] {
        background: rgba(255, 255, 255, 0.7) !important;
        color: rgba(0, 0, 0, 0.6) !important;
        border-color: rgba(0, 188, 212, 0.2) !important;
    }

    .admin-profile-modal .form-label {
        color: rgba(0, 0, 0, 0.87) !important;
        font-weight: 600 !important;
        margin-bottom: 0.5rem !important;
    }

    .admin-profile-modal .btn-close {
        pointer-events: auto !important;
        cursor: pointer !important;
        filter: none !important; /* Normal close button for light theme */
        opacity: 0.8 !important;
        transition: all 0.3s ease !important;
    }

    .admin-profile-modal .btn-close:hover {
        opacity: 1 !important;
        transform: scale(1.1) !important;
    }

    .admin-profile-modal .btn {
        pointer-events: auto !important;
        cursor: pointer !important;
        font-weight: 600 !important;
        border-radius: 12px !important;
        transition: all 0.3s ease !important;
    }

    .admin-profile-modal .btn-primary {
        background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
        border: 1px solid rgba(0, 188, 212, 0.4) !important;
        box-shadow: 0 4px 15px rgba(0, 188, 212, 0.2) !important;
    }

    .admin-profile-modal .btn-primary:hover {
        background: linear-gradient(135deg, #0097a7, #00838f) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(0, 188, 212, 0.4) !important;
    }

    .admin-profile-modal .btn-secondary {
        background: rgba(0, 0, 0, 0.05) !important;
        border: 1px solid rgba(0, 0, 0, 0.2) !important;
        color: rgba(0, 0, 0, 0.7) !important;
    }

    .admin-profile-modal .btn-secondary:hover {
        background: rgba(0, 0, 0, 0.1) !important;
        color: rgba(0, 0, 0, 0.9) !important;
        transform: translateY(-2px) !important;
        border-color: rgba(0, 0, 0, 0.3) !important;
    }

    .admin-profile-modal .text-danger {
        color: #ff6b6b !important;
        font-weight: 600 !important;
        font-size: 0.875rem !important;
    }

    .admin-profile-modal .text-muted {
        color: rgba(0, 0, 0, 0.6) !important;
        font-size: 0.875rem !important;
    }

    /* Ensure modal is clickable */
    #adminProfileSettingsModal {
        pointer-events: auto !important;
    }

    #adminProfileSettingsModal * {
        pointer-events: auto !important;
    }

    /* Fix modal backdrop - Standard Bootstrap behavior */
    .modal-backdrop {
        pointer-events: none !important;
    }

    /* Universal Modal Fixes - ONLY pointer-events for interaction */
    .modal {
        pointer-events: auto !important;
    }

    .modal-dialog {
        pointer-events: auto !important;
    }

    .modal-content {
        pointer-events: auto !important;
    }

    /* Only fix interaction issues - NO visual changes */
    .modal input,
    .modal textarea, 
    .modal select,
    .modal button,
    .modal .btn,
    .modal .form-control,
    .modal .btn-close,
    .modal label {
        pointer-events: auto !important;
    }

    /* Ensure modals are interactive when shown */
    .modal.show {
        pointer-events: auto !important;
    }
    </style>

    @yield('scripts')
</body>
</html>
