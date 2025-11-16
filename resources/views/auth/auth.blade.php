<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - SMKN 4 Gallery</title>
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
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 40px 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(0,188,212,0.05) 0%, 
                transparent 50%, 
                rgba(0,188,212,0.05) 100%);
            animation: gradientMove 15s ease infinite;
            pointer-events: none;
        }

        @keyframes gradientMove {
            0%, 100% { transform: translateX(-50%) translateY(-50%); }
            50% { transform: translateX(50%) translateY(50%); }
        }

        .auth-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .auth-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 12px 48px rgba(0, 188, 212, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--light);
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .auth-header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Tab Switcher */
        .tab-switcher {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 6px;
            position: relative;
        }

        .tab-btn {
            flex: 1;
            background: transparent;
            border: none;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .tab-btn:hover {
            color: rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-btn.active {
            color: var(--light);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 15px rgba(0, 188, 212, 0.3);
        }

        .tab-btn i {
            margin-right: 6px;
        }

        /* Form Containers */
        .form-container {
            display: none;
            animation: fadeSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-container.active {
            display: block;
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--primary);
            font-size: 1rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 14px 18px;
            color: var(--light);
            font-size: 0.95rem;
            font-weight: 400;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 188, 212, 0.1);
            color: var(--light);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .input-group {
            position: relative;
        }

        .input-group .btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: rgba(255, 255, 255, 0.6);
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .input-group .btn:hover {
            background: rgba(0, 188, 212, 0.2);
            color: var(--primary);
        }

        .input-group .form-control {
            padding-right: 55px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            color: var(--light);
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            margin-top: 10px;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 188, 212, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
        }

        .invalid-feedback {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 6px;
            display: block;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 30px 25px;
            }
            
            .auth-header h1 {
                font-size: 1.6rem;
            }

            .tab-btn {
                font-size: 0.85rem;
                padding: 10px 15px;
            }
        }
    </style>
    @vite(['resources/css/bmw-headlights.css'])
    
    <!-- Three.js for 3D BMW Headlights (will be enabled after npm run build) -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/three@0.150.0/build/three.min.js"></script> --}}
</head>
<body data-page="auth">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>SMKN 4 Gallery</h1>
                <p id="auth-subtitle">Silakan login untuk melanjutkan</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Terjadi kesalahan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tab Switcher -->
            <div class="tab-switcher">
                <button class="tab-btn {{ request()->routeIs('login') && !$errors->has('name') && !$errors->has('username') && !$errors->has('email') ? 'active' : '' }}" data-tab="login">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>
                <button class="tab-btn {{ request()->routeIs('register') || $errors->has('name') || $errors->has('username') || $errors->has('email') ? 'active' : '' }}" data-tab="register">
                    <i class="fas fa-user-plus"></i>
                    Register
                </button>
            </div>

            <!-- Login Form -->
            <div class="form-container {{ request()->routeIs('login') && !$errors->has('name') && !$errors->has('username') && !$errors->has('email') ? 'active' : '' }}" id="login-form">
                <form method="POST" action="{{ route('login.post') }}" autocomplete="on" onsubmit="return handleSubmit(this)">
                    @csrf
                    
                    <div class="form-group">
                        <label for="login" class="form-label">
                            <i class="fas fa-user"></i>
                            Username atau Email
                        </label>
                        <input type="text" 
                               class="form-control @error('login') is-invalid @enderror" 
                               id="login" 
                               name="login" 
                               value="{{ old('login') }}" 
                               placeholder="Masukkan username atau email"
                               required 
                               autofocus>
                        @error('login')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Masukkan password"
                                   required>
                            <button class="btn" type="button" id="togglePasswordLogin">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" id="login-submit-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Login
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div class="form-container {{ request()->routeIs('register') || $errors->has('name') || $errors->has('username') || $errors->has('email') ? 'active' : '' }}" id="register-form">
                <form method="POST" action="{{ route('register.post') }}" autocomplete="on" onsubmit="return handleSubmit(this)">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i>
                            Nama Lengkap
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Masukkan nama lengkap"
                               required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="fas fa-at"></i>
                            Username
                        </label>
                        <input type="text" 
                               class="form-control @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               placeholder="Masukkan username"
                               required>
                        @error('username')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="Masukkan email"
                               required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_register" class="form-label">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password_register" 
                                   name="password" 
                                   placeholder="Masukkan password"
                                   required>
                            <button class="btn" type="button" id="togglePasswordRegister">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock"></i>
                            Konfirmasi Password
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Konfirmasi password"
                                   required>
                            <button class="btn" type="button" id="togglePasswordConfirm">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="register-submit-btn">
                        <i class="fas fa-user-plus me-2"></i>
                        Daftar Sekarang
                    </button>
                </form>
            </div>

            <div class="footer-text">
                © 2025 SMKN 4 Gallery - Powered by Laravel
            </div>
        </div>
    </div>

    <script>
        function handleSubmit(form) {
            try {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.style.opacity = '0.7';
                    btn.style.cursor = 'not-allowed';
                }
            } catch (e) { /* ignore */ }
            return true; // allow normal submission
        }

        // Tab Switching
        const tabBtns = document.querySelectorAll('.tab-btn');
        const subtitle = document.getElementById('auth-subtitle');
        
        // Set initial subtitle based on active tab
        window.addEventListener('DOMContentLoaded', () => {
            const activeTab = document.querySelector('.tab-btn.active');
            if (activeTab && activeTab.dataset.tab === 'register') {
                subtitle.textContent = 'Daftar akun baru untuk melanjutkan';
            }
        });
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetTab = btn.dataset.tab;
                
                // Remove active from all
                tabBtns.forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.form-container').forEach(f => f.classList.remove('active'));
                
                // Add active to clicked
                btn.classList.add('active');
                document.getElementById(`${targetTab}-form`).classList.add('active');
                
                // Update subtitle
                if (targetTab === 'login') {
                    subtitle.textContent = 'Silakan login untuk melanjutkan';
                } else {
                    subtitle.textContent = 'Daftar akun baru untuk melanjutkan';
                }
                
                // BMW headlights blink on tab switch
                const glows = document.querySelectorAll('.glow-overlay');
                glows.forEach(glow => {
                    glow.style.opacity = '0.3';
                });
                setTimeout(() => {
                    glows.forEach(glow => glow.style.opacity = '');
                }, 150);
            });
        });

        // Toggle password visibility - Login
        document.getElementById('togglePasswordLogin')?.addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Toggle password visibility - Register
        document.getElementById('togglePasswordRegister')?.addEventListener('click', function() {
            const password = document.getElementById('password_register');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        document.getElementById('togglePasswordConfirm')?.addEventListener('click', function() {
            const password = document.getElementById('password_confirmation');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
    
    <!-- BMW M Series 2D Headlights Animation (Original) -->
    @vite(['resources/js/bmw-headlights.js'])
    
    <!-- BMW M Series 3D Headlights Animation (will be enabled after npm run build) -->
    {{-- @vite(['resources/js/bmw-headlights-3d.js']) --}}
</body>
</html>
