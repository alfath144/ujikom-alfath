<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Login / Register - NoirVault</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-page" data-auth-root>
        <div class="auth-card">
            <header class="auth-header">
                <img src="{{ asset('images/logo_smkn4.png') }}" alt="SMKN 4 Logo" style="width:80px;height:auto;margin-bottom:8px;">
                <h1 class="auth-title">NoirVault</h1>
                <p class="auth-subtitle">Sign in or create an account to continue</p>
            </header>

            <div class="auth-tabs">
                <button type="button" class="tab-button" data-auth-tab="login">Login</button>
                <button type="button" class="tab-button" data-auth-tab="register">Register</button>
            </div>

            <section class="auth-panel" data-auth-panel="login">
                <form id="login-form" class="auth-form" method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="login">Email / Username</label>
                        <input id="login" name="login" type="text" class="form-input" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="login-password">Password</label>
                        <div class="password-field">
                            <input id="login-password" name="password" type="password" class="form-input" autocomplete="current-password" required>
                            <button type="button" class="password-toggle" data-password-toggle="login-password" aria-label="Show password">
                                <svg class="password-toggle-icon password-toggle-icon-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="password-toggle-icon password-toggle-icon-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.77 21.77 0 0 1 5.06-5.94" />
                                    <path d="M9.88 9.88A3 3 0 0 1 14.12 14.12" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="primary-button">Sign in</button>
                        <p id="login-error" class="form-error"></p>
                        <button type="button" class="secondary-button" onclick="window.location.href='{{ route('home') }}'">
                            Home
                        </button>
                        <p style="font-size:.8rem;color:var(--auth-muted);text-align:center;margin:4px 0 0;">
                            Back to home page
                        </p>
                    </div>
                </form>
            </section>

            <section class="auth-panel" data-auth-panel="register">
                <form id="register-form" class="auth-form" method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="name">Full name</label>
                        <input id="name" name="name" type="text" class="form-input" autocomplete="name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <input id="username" name="username" type="text" class="form-input" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-input" autocomplete="email" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="register-password">Password</label>
                            <div class="password-field">
                                <input id="register-password" name="password" type="password" class="form-input" autocomplete="new-password" data-password-helper-id="register-password-helper" required>
                                <button type="button" class="password-toggle" data-password-toggle="register-password" aria-label="Show password">
                                    <svg class="password-toggle-icon password-toggle-icon-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg class="password-toggle-icon password-toggle-icon-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.77 21.77 0 0 1 5.06-5.94" />
                                        <path d="M9.88 9.88A3 3 0 0 1 14.12 14.12" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            <p id="register-password-helper" class="password-helper">At least 8 characters. Use letters, numbers, and symbols for a stronger password.</p>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <div class="password-field">
                                <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" required>
                                <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Show password">
                                    <svg class="password-toggle-icon password-toggle-icon-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg class="password-toggle-icon password-toggle-icon-hide" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C5 20 1 12 1 12a21.77 21.77 0 0 1 5.06-5.94" />
                                        <path d="M9.88 9.88A3 3 0 0 1 14.12 14.12" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="primary-button">Create account</button>
                        <p id="register-error" class="form-error"></p>
                        <p id="register-success" class="form-success"></p>
                    </div>
                </form>
            </section>

            <section class="auth-panel" data-auth-panel="otp">
                <div class="auth-otp">
                    <h2 class="otp-heading">Verify your OTP</h2>
                    <p class="otp-text">
                        Enter the OTP code sent to
                        <span id="otp-email-text">your email address</span>
                    </p>
                    <form id="otp-form" class="auth-form" data-action="{{ route('verify-otp') }}">
                        <input id="otp-email-input" type="hidden" name="email" value="">
                        <div class="form-group">
                            <label class="form-label" for="otp-box-0">OTP code</label>
                            <div class="otp-input-row">
                                <input id="otp-box-0" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="0" required>
                                <input id="otp-box-1" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="1" required>
                                <input id="otp-box-2" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="2" required>
                                <input id="otp-box-3" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="3" required>
                                <input id="otp-box-4" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="4" required>
                                <input id="otp-box-5" type="text" class="form-input otp-box" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-otp-input data-otp-index="5" required>
                            </div>
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="primary-button">Verify</button>
                            <p id="otp-error" class="form-error"></p>
                            <p id="otp-success" class="form-success"></p>
                        </div>
                    </form>
                </div>
            </section>

            <footer class="auth-meta">
                <span>New accounts are created as <strong>user</strong>. Admin and super admin accounts will still be redirected to the admin dashboard after login.</span>
            </footer>
        </div>
    </div>
    
    <script src="{{ asset('js/auth-page.js') }}" defer></script>
</body>
</html>
