<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Petugas;
use App\Mail\OtpMail;
use App\Services\SmsService;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan halaman registrasi
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|min:10|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Generate OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = now()->addMinutes(10); // OTP valid for 10 minutes

        $user = User::create([
            'nama' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
            'is_verified' => false,
            'status' => 'unverified', // Set as unverified until OTP verification
            'role' => 'user',
            'admin_request_status' => 'none',
        ]);

        // Send OTP via email
        try {
            Mail::to($user->email)->send(new OtpMail($otpCode, $user->nama, $otpExpiresAt));
            \Log::info('OTP email sent to: ' . $user->email);
        } catch (\Exception $e) {
            // Log error but continue (for development)
            \Log::error('Failed to send OTP email: ' . $e->getMessage());
        }

        // Send OTP via SMS if phone is provided
        if ($request->phone) {
            try {
                $smsService = new SmsService();
                $smsResult = $smsService->sendOtp($request->phone, $otpCode, $otpExpiresAt);
                if ($smsResult) {
                    \Log::info('OTP SMS sent to: ' . $request->phone);
                } else {
                    \Log::warning('OTP SMS failed for: ' . $request->phone);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send SMS OTP: ' . $e->getMessage());
            }
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Registration successful! Please verify your OTP.',
                'success' => true,
                'email' => $user->email,
                'phone' => $user->phone,
                'otp_for_testing' => $otpCode, // Remove this in production!
                'redirect_to_otp' => true
            ]);
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please verify your OTP.');
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'User not found.',
                    'success' => false
                ], 404);
            }
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Check if OTP is correct and not expired
        if ($user->otp_code !== $request->otp) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid OTP code.',
                    'success' => false
                ], 422);
            }
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        if ($user->otp_expires_at < now()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'OTP has expired. Please request a new one.',
                    'success' => false
                ], 422);
            }
            return back()->withErrors(['otp' => 'OTP has expired.']);
        }

        // Mark user as verified (this will auto-set status to 'verified')
        $user->markAsVerified();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Email verified successfully! Please login.',
                'success' => true
            ]);
        }

        return redirect()->route('login')->with('success', 'Email verified! You can now login.');
    }

    /**
     * Update phone and resend OTP via SMS
     */
    public function updatePhoneAndResendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'phone' => 'required|string|min:10|max:20',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'User not found.',
                    'success' => false
                ], 404);
            }
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Generate new OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = now()->addMinutes(10);

        // Update phone and OTP
        $user->update([
            'phone' => $request->phone,
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        // Send OTP via SMS
        try {
            $smsService = new SmsService();
            $smsService->sendOtp($request->phone, $otpCode, $otpExpiresAt);
        } catch (\Exception $e) {
            \Log::error('Failed to send SMS OTP: ' . $e->getMessage());
            // Continue anyway for development
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'OTP sent to your phone.',
                'success' => true,
                'otp_for_testing' => $otpCode, // Remove in production!
            ]);
        }

        return back()->with('success', 'OTP sent to your phone.');
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'method' => 'required|in:email,sms',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'User not found.',
                    'success' => false
                ], 404);
            }
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Generate new OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpExpiresAt = now()->addMinutes(10);

        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        // Send OTP based on method
        if ($request->method === 'email') {
            try {
                Mail::to($user->email)->send(new OtpMail($otpCode, $user->nama, $otpExpiresAt));
            } catch (\Exception $e) {
                \Log::error('Failed to send OTP email: ' . $e->getMessage());
            }
        } else {
            // SMS
            try {
                $smsService = new SmsService();
                $smsService->sendOtp($user->phone, $otpCode, $otpExpiresAt);
            } catch (\Exception $e) {
                \Log::error('Failed to send SMS OTP: ' . $e->getMessage());
            }
        }
        
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $request->method === 'email' ? 'OTP sent to your email.' : 'OTP sent to your phone.',
                'success' => true,
                'otp_for_testing' => $otpCode, // Remove in production!
            ]);
        }

        return back()->with('success', 'OTP resent successfully.');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $password = $request->password;
        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL);

        // Coba login sebagai petugas/admin dulu
        $petugas = Petugas::where(function($query) use ($login, $isEmail) {
            if ($isEmail) {
                $query->where('email', $login);
            } else {
                $query->where('username', $login);
            }
        })->first();

        if ($petugas && Hash::check($password, $petugas->password)) {
            // Pastikan tidak ada sesi user yang aktif
            if (Auth::guard('web')->check()) {
                Auth::logout();
            }
            // Login sebagai petugas/admin
            Auth::guard('petugas')->login($petugas);
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Login successful!',
                    'redirect' => route('admin.dashboard')
                ]);
            }

            if ($petugas->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang Admin ' . $petugas->nama . '!');
            } else {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang Petugas!');
            }
        }
        
        // Jika bukan petugas, coba login sebagai user biasa
        if ($isEmail) {
            // Login dengan email
            $user = User::where('email', $login)->first();
        } else {
            // Login dengan username atau nama
            $user = User::where('username', $login)
                ->orWhere('nama', $login)
                ->first();
        }

        // Jika user ditemukan dan password cocok
        if ($user && Hash::check($password, $user->password)) {
            // Check user status before allowing login
            if ($user->isBlocked()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your account has been blocked by an administrator.',
                        'redirect' => '/blocked'
                    ], 403);
                }
                return redirect('/blocked')->with('error', 'Your account has been blocked by an administrator.');
            }

            if ($user->isUnverified()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Please verify your email before logging in.',
                        'redirect' => '/verify-otp?email=' . urlencode($user->email)
                    ], 403);
                }
                return redirect('/verify-otp')->with(['error' => 'Please verify your email before logging in.', 'email' => $user->email]);
            }
            
            // Pastikan tidak ada sesi guard lain yang aktif
            if (Auth::guard('petugas')->check()) {
                Auth::guard('petugas')->logout();
            }
            
            // Login user
            Auth::login($user);
            $request->session()->regenerate();
            
            if ($request->expectsJson()) {
                $redirectUrl = ($user->isSuperAdmin() || $user->isAdmin()) 
                    ? route('admin.dashboard') 
                    : route('user.home');
                    
                return response()->json([
                    'message' => 'Login successful!',
                    'redirect' => $redirectUrl
                ]);
            }
            
            // Redirect berdasarkan role
            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang ' . $user->nama . '!');
            } else {
                // User biasa diarahkan ke halaman /user (logged in state)
                return redirect()->route('user.home')->with('success', 'Login berhasil! Selamat datang ' . $user->nama . '!');
            }
        }

        // Jika login gagal
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invalid email/username or password.',
                'errors' => [
                    'login' => ['Invalid email/username or password.']
                ]
            ], 422);
        }
        
        return back()->withErrors([
            'login' => 'Invalid email/username or password.',
        ])->withInput($request->only('login'));
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        // Check guard yang aktif untuk redirect yang tepat
        $isAdmin = Auth::guard('petugas')->check() || (Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isSuperAdmin()));
        
        // Logout dari guard yang aktif
        if (Auth::guard('petugas')->check()) {
            Auth::guard('petugas')->logout();
        } else {
            Auth::logout();
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Admin/Petugas → login page, User biasa → public home page
        if ($isAdmin) {
            return redirect()->route('login')->with('success', 'Logout berhasil!');
        } else {
            return redirect()->route('home')->with('success', 'Logout berhasil!');
        }
    }

    /**
     * Menampilkan dashboard admin/petugas
     */
    public function dashboard()
    {
        // Cek apakah user adalah petugas/admin dari kedua guard
        if (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            
            $totalFotos = \App\Models\Foto::count();
            $totalGalleries = \App\Models\Gallery::count();
            $totalKategoris = \App\Models\Kategori::count();
            $totalUsers = User::count();
            
            return view('auth.dashboard', compact('petugas', 'totalFotos', 'totalGalleries', 'totalKategoris', 'totalUsers'));
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            
            // Cek apakah user dari web guard adalah admin atau super_admin
            if ($user && ($user->isAdmin() || $user->isSuperAdmin())) {
                $totalFotos = \App\Models\Foto::count();
                $totalGalleries = \App\Models\Gallery::count();
                $totalKategoris = \App\Models\Kategori::count();
                $totalUsers = User::count();
                
                return view('auth.dashboard', compact('user', 'totalFotos', 'totalGalleries', 'totalKategoris', 'totalUsers'));
            }
        }
        
        return redirect()->route('login')->with('error', 'Silakan login sebagai petugas/admin.');
    }

    /**
     * Menampilkan dashboard user
     */
    public function userDashboard()
    {
        $user = Auth::user();
        
        // Cek apakah user adalah admin
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('admin.dashboard')->with('error', 'Petugas/Admin harus menggunakan dashboard admin.');
        }
        
        $userFotos = \App\Models\Foto::where('user_id', $user->id)->count();
        $userGalleries = \App\Models\Gallery::where('user_id', $user->id)->count();
        
        return view('auth.user-dashboard', compact('user', 'userFotos', 'userGalleries'));
    }

    /**
     * Membuat petugas/admin default
     */
    public function createAdmin()
    {
        // Cek apakah sudah ada admin
        $admin = Petugas::where('email', 'admin@smkn4.com')->first();
        
        if (!$admin) {
            Petugas::create([
                'nama' => 'Administrator SMKN 4',
                'username' => 'admin',
                'email' => 'admin@smkn4.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'aktif',
            ]);
            
            return redirect()->route('login')->with('success', 'Admin berhasil dibuat! Username: admin, Email: admin@smkn4.com, Password: admin123');
        }
        
        return redirect()->route('login')->with('info', 'Admin sudah ada! Username: admin, Email: admin@smkn4.com, Password: admin123');
    }
}
