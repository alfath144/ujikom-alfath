<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\Api\CommentController as ApiCommentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\UserDashboardController;
// use App\Http\Controllers\UserFYPController; // DISABLED: FYP feature removed
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\UserUploadController;
use App\Http\Controllers\AdminSubmissionController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\AgendaAdminController;
use Illuminate\Support\Facades\DB;
use App\Models\Foto;
use App\Models\Kategori;
use App\Models\User;
use App\Models\UserLike;
use App\Models\UserBookmark;

// Routes untuk autentikasi (tidak perlu login)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Blocked account page
Route::get('/blocked', function () {
    return view('blocked');
})->name('blocked');

// Test login page (simple form without React)
Route::get('/test-login', function () {
    return view('test-login');
})->name('test-login');

// User Routes (untuk user yang sudah login) - Same pages, different URLs
Route::middleware(['auth:web'])->group(function () {
    Route::get('/user', function () {
        return view('welcome');
    })->name('user.home');
    
    Route::get('/user/galleries', function () {
        $userId = auth()->id();

        $query = \App\Models\Gallery::with(['user', 'kategori'])
            ->withCount(['fotos', 'likes', 'shares', 'komentar', 'bookmarks']);
        
        if (request('kategori')) {
            $query->where('kategori_id', request('kategori'));
        }
        
        if (request('role')) {
            $query->where('role', request('role'));
        }

        if (request('search')) {
            $query->where('nama', 'like', '%' . request('search') . '%');
        }

        // Interaction filter: liked/bookmarked for current user only
        $interaction = request('interaction');
        if ($interaction === 'liked' && $userId) {
            $likedIds = UserLike::byUser($userId)
                ->where('target_type', 'gallery')
                ->pluck('target_id');
            $query->whereIn('id', $likedIds);
        } elseif ($interaction === 'bookmarked' && $userId) {
            $bookmarkedIds = UserBookmark::byUser($userId)
                ->pluck('gallery_id');
            $query->whereIn('id', $bookmarkedIds);
        }
        
        $sort = request('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        // 4 highlight + 9 standard = 13 per page
        $galleries = $query->paginate(13);
        return view('public.galleries', compact('galleries'));
    })->name('user.galleries');
    
    Route::get('/user/agenda', function (\Illuminate\Http\Request $request) {
        $search = $request->input('search', '');
        
        $query = \App\Models\Agenda::with(['category', 'creator', 'updater', 'petugasCreator', 'petugasUpdater']);
        
        if (!empty($search)) {
            $query->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%']);
        }
        
        $agendas = $query->orderBy('date', 'asc')
            ->get()
            ->map(function ($agenda) {
                $timeEnd = $agenda->until_complete ? 'Until Complete' : substr($agenda->time_end, 0, 5);
                $lastUpdatedBy = $agenda->updater_name ?? $agenda->creator_name;
                
                return [
                    'id' => $agenda->id,
                    'title' => $agenda->title,
                    'description' => $agenda->description,
                    'date' => $agenda->date->format('Y-m-d'),
                    'time' => substr($agenda->time_start, 0, 5) . ' - ' . $timeEnd,
                    'location' => $agenda->location,
                    'category' => $agenda->category->name,
                    'image' => $agenda->image,
                    'status' => $agenda->status,
                    'last_updated_by' => $lastUpdatedBy,
                    'last_updated_on' => $agenda->updated_at->format('F d, Y \a\t g:i A')
                ];
            })->toArray();
        
        return view('public.agenda', compact('agendas', 'search'));
    })->name('user.agenda');
    
    Route::get('/user/information', [InformationController::class, 'publicIndex'])->name('user.information');
});

// Public agenda page - Dynamic from database
Route::get('/agenda_public', function (\Illuminate\Http\Request $request) {
    // Get search keyword from request
    $search = $request->input('search', '');
    
    // Fetch agendas from database with search filter
    $query = \App\Models\Agenda::with(['category', 'creator', 'updater', 'petugasCreator', 'petugasUpdater']);
    
    // Apply search filter if search keyword exists (case insensitive)
    if (!empty($search)) {
        $query->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%']);
    }
    
    $agendas = $query->orderBy('date', 'asc')
        ->get()
        ->map(function ($agenda) {
            $timeEnd = $agenda->until_complete ? 'Until Complete' : substr($agenda->time_end, 0, 5);
            
            // Get last updated by name
            $lastUpdatedBy = $agenda->updater_name ?? $agenda->creator_name;
            
            return [
                'id' => $agenda->id,
                'title' => $agenda->title,
                'description' => $agenda->description,
                'date' => $agenda->date->format('Y-m-d'),
                'time' => substr($agenda->time_start, 0, 5) . ' - ' . $timeEnd,
                'location' => $agenda->location,
                'category' => $agenda->category->name,
                'image' => $agenda->image,
                'status' => $agenda->status,
                'last_updated_by' => $lastUpdatedBy,
                'last_updated_on' => $agenda->updated_at->format('F d, Y \a\t g:i A')
            ];
        })->toArray();
    
    return view('public.agenda', compact('agendas', 'search'));
})->name('agenda.public');

// Public information page (accessible to everyone)
Route::get('/information_public', [InformationController::class, 'publicIndex'])->name('information.public');

// Public galleries listing (no interactions) for non-logged-in users
Route::get('/public/galleries', function () {
    $query = \App\Models\Gallery::with(['user', 'kategori'])
        ->withCount(['fotos', 'likes', 'shares', 'komentar']);
    
    // Filter by category if provided
    if (request('kategori')) {
        $query->where('kategori_id', request('kategori'));
    }
    
    // Filter by role if provided
    if (request('role')) {
        $query->where('role', request('role'));
    }

    // Search by gallery name if provided
    if (request('search')) {
        $query->where('nama', 'like', '%' . request('search') . '%');
    }
    
    // Sort by newest or oldest
    $sort = request('sort', 'newest');
    if ($sort === 'oldest') {
        $query->orderBy('created_at', 'asc');
    } else {
        $query->orderBy('created_at', 'desc');
    }
    
    // 4 highlight + 9 standard = 13 per page
    $galleries = $query->paginate(13);
    return view('public.galleries', compact('galleries'));
})->name('public.galleries');

// API endpoint to get gallery photos
Route::get('/api/gallery/{id}/photos', function ($id) {
    $gallery = \App\Models\Gallery::with(['user', 'petugas', 'fotos'])->findOrFail($id);
    
    $photos = $gallery->fotos->map(function($foto) {
        return [
            'id' => $foto->id,
            'judul' => $foto->judul,
            'deskripsi' => $foto->deskripsi,
            'file_url' => $foto->file ? asset('storage/' . $foto->file) : asset('storage/' . $foto->file_path),
            'uploader_name' => $foto->uploader_name ?? 'Unknown',
        ];
    });
    
    return response()->json([
        'gallery' => [
            'id' => $gallery->id,
            'nama' => $gallery->nama,
            'deskripsi' => $gallery->deskripsi,
            'uploader_name' => $gallery->uploader_name,
            'uploader_role' => $gallery->uploader_role,
            'user' => [
                'name' => $gallery->uploader_name
            ]
        ],
        'photos' => $photos
    ]);
});

// Download compressed image endpoint
Route::post('/download-compressed', [DownloadController::class, 'downloadCompressed'])->name('download.compressed');

// Download original image endpoint
Route::post('/download-original', [DownloadController::class, 'downloadOriginal'])->name('download.original');

// Test route for file storage
Route::get('/test-storage/{id?}', function ($id = null) {
    try {
        // Test database connection
        DB::connection()->getPdo();
        
        if ($id) {
            $foto = DB::table('foto')->where('id', $id)->first();
            if (!$foto) {
                return response('Foto not found', 404);
            }
            
            $file = $foto->file ?? $foto->file_path;
            $storagePath = storage_path('app/public/' . ltrim($file, '/'));
            
            return [
                'id' => $foto->id,
                'judul' => $foto->judul,
                'file' => $foto->file,
                'file_path' => $foto->file_path,
                'storage_path' => $storagePath,
                'file_exists' => file_exists($storagePath),
                'storage_disk' => 'public',
                'files_in_storage' => count(glob(storage_path('app/public/*')))
            ];
        }
        
        // List first 5 photos
        $fotos = DB::table('foto')->take(5)->get();
        
        return $fotos->map(function($foto) {
            $file = $foto->file ?? $foto->file_path;
            $storagePath = storage_path('app/public/' . ltrim($file, '/'));
            
            return [
                'id' => $foto->id,
                'judul' => $foto->judul,
                'file' => $foto->file,
                'file_path' => $foto->file_path,
                'exists' => file_exists($storagePath),
                'path' => $storagePath
            ];
        });
    } catch (\Exception $e) {
        return [
            'error' => $e->getMessage(),
            'database_connected' => DB::connection()->getDatabaseName(),
            'tables' => DB::select('SHOW TABLES'),
            'storage_path' => storage_path(),
            'public_path' => public_path(),
            'base_path' => base_path()
        ];
    }
});


// Menggunakan hanya halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
// Redirect register ke login
Route::get('/register', function () {
    return redirect()->route('login');
})->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend-otp');
Route::post('/update-phone-resend-otp', [AuthController::class, 'updatePhoneAndResendOtp'])->name('update-phone-resend-otp');
Route::get('/create-admin', [AuthController::class, 'createAdmin'])->name('create-admin');

// Route untuk test koneksi database (tidak perlu login)
Route::get('/test-db', function () {
    try {
        $tables = DB::select('SHOW TABLES');
        $fotoCount = DB::table('foto')->count();
        $galleryCount = DB::table('gallery')->count();
        $kategoriCount = DB::table('kategori')->count();
        $komentarCount = DB::table('komentar')->count();
        $petugasCount = DB::table('petugas')->count();
        $postsCount = DB::table('posts')->count();
        $profileCount = DB::table('profile')->count();
        $usersCount = DB::table('users')->count();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Database terhubung dengan sukses!',
            'tables' => $tables,
            'counts' => [
                'foto' => $fotoCount,
                'gallery' => $galleryCount,
                'kategori' => $kategoriCount,
                'komentar' => $komentarCount,
                'petugas' => $petugasCount,
                'posts' => $postsCount,
                'profile' => $profileCount,
                'users' => $usersCount,
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal terhubung ke database: ' . $e->getMessage()
        ]);
    }
});

// Route untuk test model (tidak perlu login)
Route::get('/test-model', function () {
    try {
        // Test model Foto
        $fotos = Foto::all();
        
        // Test model Kategori
        $kategoris = Kategori::all();
        
        // Test model User
        $users = User::all();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Model berfungsi dengan baik!',
            'data' => [
                'fotos_count' => $fotos->count(),
                'kategoris_count' => $kategoris->count(),
                'users_count' => $users->count(),
                'sample_fotos' => $fotos->take(3)->toArray(),
                'sample_kategoris' => $kategoris->take(3)->toArray(),
                'sample_users' => $users->take(3)->toArray(),
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Error pada model: ' . $e->getMessage()
        ]);
    }
});

    // DISABLED: User Dashboard (User sekarang langsung ke public page)
    // Routes untuk user biasa (dilindungi middleware auth)
    // Route::middleware(['auth'])->group(function () {
    //     // Dashboard User
    //     Route::get('/user-dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    //     
    //     // Routes untuk User Komentar
    //     Route::get('/user/komentar', [KomentarController::class, 'userIndex'])->name('user.komentar.index');
    // });

// Routes untuk Komentar (bisa diakses user biasa dan admin)
Route::post('/fotos/{foto}/komentar', [KomentarController::class, 'storePhoto'])->name('komentar.store.photo');
Route::post('/galleries/{gallery}/komentar', [KomentarController::class, 'storeGallery'])->name('komentar.store.gallery');
Route::put('/komentar/{komentar}', [KomentarController::class, 'update'])->name('komentar.update');
Route::delete('/komentar/{komentar}', [KomentarController::class, 'destroy'])->name('komentar.destroy');

// Routes untuk View (halaman khusus untuk menampilkan foto dan gallery dengan interaksi) - Public access
Route::get('/view', [ViewController::class, 'index'])->name('view.index');
// NOTE: These routes are still needed for public/user areas, only removed from admin navbar
Route::get('/view/photos', [ViewController::class, 'photos'])->name('view.photos');
Route::get('/view/galleries', [ViewController::class, 'galleries'])->name('view.galleries');
Route::get('/view/fotos', [ViewController::class, 'fotosByCategory'])->name('view.fotos');
Route::get('/view/fotos/category/{kategoriId}', [ViewController::class, 'fotosByCategory'])->name('view.fotos.category');
Route::get('/view/galleries/category/{kategoriId}', [ViewController::class, 'galleriesByCategory'])->name('view.galleries.category');
Route::get('/view/foto/{id}', [ViewController::class, 'showFoto'])->name('view.foto.detail');
Route::get('/view/photos/{id}', [ViewController::class, 'showFoto'])->name('view.photo.detail');
Route::get('/view/galleries/{id}', [ViewController::class, 'showGallery'])->name('view.gallery.detail');
Route::get('/view/gallery/{id}', [ViewController::class, 'showGallery'])->name('view.gallery.detail');

// Comments API (use web session auth so interactions work in View Contents)
Route::get('/api/comments/{type}/{id}', [ApiCommentController::class, 'getComments']);
Route::post('/api/comments/store', [ApiCommentController::class, 'store']);
Route::post('/api/comments/like', [ApiCommentController::class, 'like']);
Route::post('/api/comments/report', [ApiCommentController::class, 'report']);

Route::middleware(['petugas'])->group(function () {

    // Admin reports API for Manage Submissions
    Route::get('/admin/api/reports', [AdminReportController::class, 'list']);
    Route::post('/admin/api/reports/{id}/resolve', [AdminReportController::class, 'resolve']);
    Route::post('/admin/api/reports/{id}/reject', [AdminReportController::class, 'reject']);
});

// DISABLED: FYP feature removed
// Routes untuk User (guard web): FYP halaman publik pengguna terautentikasi
Route::middleware([])->group(function () {
    // Route::get('/user/fyp', [UserFYPController::class, 'index'])->name('user.fyp.index');
    // Route::get('/user/fyp/content', [UserFYPController::class, 'getContent'])->name('user.fyp.content');
    // Route::post('/user/fyp/like', [UserFYPController::class, 'toggleLike'])->name('user.fyp.like');
    // Route::post('/user/fyp/bookmark', [UserFYPController::class, 'toggleBookmark'])->name('user.fyp.bookmark');
    // Route::post('/user/fyp/share', [UserFYPController::class, 'share'])->name('user.fyp.share');
    // Route::post('/user/fyp/report', [UserFYPController::class, 'report'])->name('user.fyp.report');
    // Route::post('/user/fyp/check-interactions', [UserFYPController::class, 'checkUserInteractions'])->name('user.fyp.checkInteractions');
    // Route::post('/user/fyp/check-batch-interactions', [UserFYPController::class, 'checkBatchUserInteractions'])->name('user.fyp.checkBatchInteractions');
    
    // DISABLED: User Agenda Page (User gunakan public agenda)
    // User Agenda Page (read-only)
    // Route::get('/agenda_user', [AgendaAdminController::class, 'userIndex'])->name('agenda.user');
});

// User Routes - Requires authentication
Route::middleware(['auth:web'])->group(function () {
    // ===== USER UPLOAD DISABLED =====
    // User biasa TIDAK BISA upload, edit, atau delete content
    // Hanya admin/super admin yang bisa upload
    
    // DISABLED: User Upload Routes (Photos)
    // Route::get('/user/photos/create', [\App\Http\Controllers\UserPhotoController::class, 'create'])->name('user.photos.create');
    // Route::post('/user/photos', [\App\Http\Controllers\UserPhotoController::class, 'store'])->name('user.photos.store');

    // DISABLED: User Upload Routes (Galleries)
    // Route::get('/user/galleries/create', [\App\Http\Controllers\UserGalleryController::class, 'create'])->name('user.galleries.create');
    // Route::post('/user/galleries', [\App\Http\Controllers\UserGalleryController::class, 'store'])->name('user.galleries.store');
    // Route::get('/user/api/photos-for-gallery', [\App\Http\Controllers\UserGalleryController::class, 'getUserPhotosForGallery'])->name('user.api.photos-for-gallery');
    
    // DISABLED: Debug route
    // Route::get('/debug/user-photos', function() { ... });

    // DISABLED: User Notifications (User gunakan public page)
    // User Notifications (ALLOWED)
    // Route::get('/user/notifications', [\App\Http\Controllers\UserNotificationController::class, 'index'])->name('user.notifications.index');
    // Route::post('/user/notifications/read-all', [\App\Http\Controllers\UserNotificationController::class, 'markAllRead'])->name('user.notifications.readAll');
    // Route::get('/user/notifications/{id}', [\App\Http\Controllers\UserNotificationController::class, 'show'])->name('user.notifications.show');
    // Route::delete('/user/notifications/{id}', [\App\Http\Controllers\UserNotificationController::class, 'destroy'])->name('user.notifications.destroy');
    
    // DISABLED: User Information (User gunakan public information page)
    // User Information (Read-only)
    // Route::get('/information_user', [InformationController::class, 'userIndex'])->name('information.user');
    
    // DISABLED: User Management Routes (View, Edit, Delete own content)
    // Route::get('/user/photos', [\App\Http\Controllers\UserPhotoController::class, 'index'])->name('user.photos.index');
    // Route::get('/user/photos/{id}', [\App\Http\Controllers\UserPhotoController::class, 'show'])->name('user.photos.show');
    // Route::get('/user/photos/{id}/edit', [\App\Http\Controllers\UserPhotoController::class, 'edit'])->name('user.photos.edit');
    // Route::put('/user/photos/{id}', [\App\Http\Controllers\UserPhotoController::class, 'update'])->name('user.photos.update');
    // Route::delete('/user/photos/{id}', [\App\Http\Controllers\UserPhotoController::class, 'destroy'])->name('user.photos.destroy');
    
    // Route::get('/user/galleries', [\App\Http\Controllers\UserGalleryController::class, 'index'])->name('user.galleries.index');
    // Route::get('/user/galleries/{id}', [\App\Http\Controllers\UserGalleryController::class, 'show'])->name('user.galleries.show');
    // Route::get('/user/galleries/{id}/edit', [\App\Http\Controllers\UserGalleryController::class, 'edit'])->name('user.galleries.edit');
    // Route::put('/user/galleries/{id}', [\App\Http\Controllers\UserGalleryController::class, 'update'])->name('user.galleries.update');
    // Route::delete('/user/galleries/{id}', [\App\Http\Controllers\UserGalleryController::class, 'destroy'])->name('user.galleries.destroy');
    
    // Route::get('/user/categories', [\App\Http\Controllers\UserCategoryController::class, 'index'])->name('user.categories.index');
});

// Routes untuk Interaksi (API endpoints) - Require authentication
// Support both web and petugas authentication
Route::middleware(['auth:web,petugas'])->group(function () {
    Route::post('/api/interaction/like', [InteractionController::class, 'toggleLike'])->name('api.interaction.like');
    Route::post('/api/interaction/share', [InteractionController::class, 'addShare'])->name('api.interaction.share');
    Route::post('/api/interaction/bookmark', [InteractionController::class, 'toggleBookmark'])->name('api.interaction.bookmark');
    Route::post('/api/interaction/check', [InteractionController::class, 'checkUserInteractions'])->name('api.interaction.check');
});

// Additional interaction routes that support both authenticated and guest access
Route::post('/api/interaction/check-batch', [InteractionController::class, 'checkBatchUserInteractions'])->name('api.interaction.checkBatch')->middleware(['auth:web,petugas']);
Route::get('/api/interaction/counts', [InteractionController::class, 'getInteractionCounts'])->name('api.interaction.counts'); // Public access for counts

// Testing routes - remove after debugging
Route::post('/api/test/like', [InteractionController::class, 'toggleLike'])->name('api.test.like');
Route::post('/api/test/bookmark', [InteractionController::class, 'toggleBookmark'])->name('api.test.bookmark');

// Gallery view increment API (accessible to both guests and authenticated users)
Route::post('/api/gallery/{id}/view', [\App\Http\Controllers\GalleryController::class, 'incrementView'])->name('gallery.view');

// Routes untuk petugas/admin (dilindungi middleware petugas)
Route::middleware(['petugas'])->group(function () {
    // Dashboard Admin
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    
    // Analytics
    Route::get('/admin/analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('admin.analytics');
    // Preview endpoints (from Reports tab) - allow GET/POST for safety
    Route::match(['get', 'post'], '/admin/analytics/export/pdf', [\App\Http\Controllers\AnalyticsController::class, 'exportPdf'])->name('admin.analytics.export.pdf');
    Route::match(['get', 'post'], '/admin/analytics/export/docx', [\App\Http\Controllers\AnalyticsController::class, 'exportDocx'])->name('admin.analytics.export.docx');
    Route::match(['get', 'post'], '/admin/analytics/export/excel', [\App\Http\Controllers\AnalyticsController::class, 'exportExcel'])->name('admin.analytics.export.excel');
    // Download endpoints (called from preview page button) - allow GET/POST
    Route::match(['get', 'post'], '/admin/analytics/export/pdf/download', [\App\Http\Controllers\AnalyticsController::class, 'downloadPdf'])->name('admin.analytics.export.pdf.download');
    Route::match(['get', 'post'], '/admin/analytics/export/docx/download', [\App\Http\Controllers\AnalyticsController::class, 'downloadDocx'])->name('admin.analytics.export.docx.download');
    Route::match(['get', 'post'], '/admin/analytics/export/excel/download', [\App\Http\Controllers\AnalyticsController::class, 'downloadExcel'])->name('admin.analytics.export.excel.download');
    
    // Settings
    Route::get('/admin/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('admin.settings.index');
Route::get('/admin/settings/profile', [\App\Http\Controllers\SettingsController::class, 'profile'])->name('admin.settings.profile');
Route::post('/admin/settings/profile', [\App\Http\Controllers\SettingsController::class, 'updateProfile'])->name('admin.settings.profile.update');

// User Settings Routes
Route::get('/user/settings', [\App\Http\Controllers\UserSettingsController::class, 'index'])->name('user.settings.index');
Route::get('/user/settings/profile', [\App\Http\Controllers\UserSettingsController::class, 'profile'])->name('user.settings.profile');
Route::post('/user/settings/profile', [\App\Http\Controllers\UserSettingsController::class, 'updateProfile'])->name('user.settings.profile.update');
Route::get('/user/settings/bookmarks', [\App\Http\Controllers\UserSettingsController::class, 'bookmarks'])->name('user.settings.bookmarks');
    
    // DISABLED: FYP feature removed
    // FYP (For You Page) - Admin only
    // Route::get('/admin/fyp', [\App\Http\Controllers\FYPController::class, 'index'])->name('admin.fyp.index');
    // Route::post('/admin/fyp/like', [\App\Http\Controllers\FYPController::class, 'toggleLike'])->name('admin.fyp.like');
    // Route::post('/admin/fyp/bookmark', [\App\Http\Controllers\FYPController::class, 'toggleBookmark'])->name('admin.fyp.bookmark');
    // Route::post('/admin/fyp/share', [\App\Http\Controllers\FYPController::class, 'share'])->name('admin.fyp.share');
    // Route::post('/admin/fyp/report', [\App\Http\Controllers\FYPController::class, 'report'])->name('admin.fyp.report');
    // Route::post('/admin/fyp/check-interactions', [\App\Http\Controllers\FYPController::class, 'checkUserInteractions'])->name('admin.fyp.checkInteractions');
    
    // Admin Information Management (CRUD access)
    Route::get('/information_admin', [InformationController::class, 'adminIndex'])->name('information.admin');
    
    // Admin Agenda Management (CRUD access)
    Route::get('/agenda_admin', [AgendaAdminController::class, 'index'])->name('agenda.admin');
    
    // Routes untuk Foto
    Route::resource('admin/photos', FotoController::class)->names([
        'index' => 'fotos.index',
        'create' => 'fotos.create',
        'store' => 'fotos.store',
        'show' => 'fotos.show',
        'edit' => 'fotos.edit',
        'update' => 'fotos.update',
        'destroy' => 'fotos.destroy'
    ]);
    
    // Routes untuk Gallery
    Route::resource('admin/galleries', GalleryController::class)->names([
        'index' => 'galleries.index',
        'create' => 'galleries.create',
        'store' => 'galleries.store',
        'show' => 'galleries.show',
        'edit' => 'galleries.edit',
        'update' => 'galleries.update',
        'destroy' => 'galleries.destroy'
    ]);
    Route::delete('/admin/galleries/{gallery}/photos/{photo}', [GalleryController::class, 'removePhoto'])->name('galleries.removePhoto');
    Route::post('/admin/galleries/{gallery}/add-photos', [GalleryController::class, 'addExistingPhotos'])->name('galleries.addPhotos');
    Route::get('/admin/galleries/{gallery}/available-photos', [GalleryController::class, 'getAvailablePhotos'])->name('galleries.availablePhotos');
    
    // API untuk mengambil foto untuk gallery
    Route::get('/api/photos-for-gallery', [GalleryController::class, 'getPhotosForGallery'])->name('api.photos-for-gallery');
    
    // Test route untuk debug foto (temporary, untuk testing)
    Route::get('/test-photos', function() {
        $fotos = \App\Models\Foto::with(['user', 'kategori', 'gallery'])->get();
        return response()->json([
            'total_photos' => $fotos->count(),
            'photos' => $fotos->toArray()
        ]);
    });
    
    // Routes untuk Kategori
    Route::resource('admin/categories', KategoriController::class)->names([
        'index' => 'kategoris.index',
        'create' => 'kategoris.create',
        'store' => 'kategoris.store',
        'show' => 'kategoris.show',
        'edit' => 'kategoris.edit',
        'update' => 'kategoris.update',
        'destroy' => 'kategoris.destroy'
    ]);
    
    // Halaman Admin untuk Kelola Komentar
    Route::get('/admin/komentar', [KomentarController::class, 'adminIndex'])->name('admin.komentar.index');
    Route::delete('/admin/komentar/{id}', [KomentarController::class, 'adminDestroy'])->name('admin.komentar.destroy');
    Route::get('/admin/komentar/{komentar}/replies', [KomentarController::class, 'adminReplies'])->name('admin.komentar.replies');
    Route::get('/admin/komentar/{komentar}/parent', [KomentarController::class, 'adminParent'])->name('admin.komentar.parent');
    
    // Community/Interaction Management Routes
    Route::get('/admin/submissions', [\App\Http\Controllers\Admin\SubmissionController::class, 'index'])->name('admin.submissions.index');
    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    
    // Management Admin Routes (Admin and Super Admin can access)
    Route::get('/admin/management', [AdminManagementController::class, 'index'])->name('admin.management');
    Route::post('/admin/approve-request/{id}', [AdminManagementController::class, 'approveRequest'])->name('admin.approve-request');
    Route::post('/admin/reject-request/{id}', [AdminManagementController::class, 'rejectRequest'])->name('admin.reject-request');

    // Admin accounts management based on petugas_new table
    // View details: available to both admin and super admin
    Route::get('/admin/management/admins/{id}', [AdminManagementController::class, 'showAdmin'])->name('admin.management.admins.show');

    // Create, update, and delete: restricted to super admin only
    Route::middleware(['super_admin'])->group(function () {
        Route::post('/admin/management/admins', [AdminManagementController::class, 'storeAdmin'])->name('admin.management.admins.store');
        Route::put('/admin/management/admins/{id}', [AdminManagementController::class, 'updateAdmin'])->name('admin.management.admins.update');
        Route::delete('/admin/management/admins/{id}', [AdminManagementController::class, 'destroyAdmin'])->name('admin.management.admins.destroy');
    });
    
    // User Management Routes (Admin and Super Admin only)
    Route::get('/admin/users', [\App\Http\Controllers\Admin\UsersController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [\App\Http\Controllers\Admin\UsersController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [\App\Http\Controllers\Admin\UsersController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [\App\Http\Controllers\Admin\UsersController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [\App\Http\Controllers\Admin\UsersController::class, 'update'])->name('admin.users.update');
    Route::put('/admin/users/{user}/block', [\App\Http\Controllers\Admin\UsersController::class, 'toggleBlock'])->name('admin.users.block');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\Admin\UsersController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/users/data', [\App\Http\Controllers\Admin\UsersController::class, 'getData'])->name('admin.users.data');
    
    // Content Submission Management Routes
    Route::get('/admin/submissions', [AdminSubmissionController::class, 'index'])->name('admin.submissions.index');
    Route::get('/admin/submissions/{content}', [AdminSubmissionController::class, 'show'])->name('admin.submissions.show');
    Route::post('/admin/submissions/{content}/approve', [AdminSubmissionController::class, 'approve'])->name('admin.submissions.approve');
    Route::patch('/admin/submissions/{content}/reject', [AdminSubmissionController::class, 'reject'])->name('admin.submissions.reject');
    Route::post('/admin/submissions/bulk', [AdminSubmissionController::class, 'bulkAction'])->name('admin.submissions.bulk');
    Route::get('/admin/submissions/statistics', [AdminSubmissionController::class, 'statistics'])->name('admin.submissions.statistics');
    
    // Admin Notifications
    Route::get('/admin/notifications', [\App\Http\Controllers\AdminNotificationController::class, 'index'])->name('admin.notifications.index');
    Route::get('/admin/notifications/{id}', [\App\Http\Controllers\AdminNotificationController::class, 'show'])->name('admin.notifications.show');
    Route::delete('/admin/notifications/{id}', [\App\Http\Controllers\AdminNotificationController::class, 'destroy'])->name('admin.notifications.destroy');
    Route::post('/admin/notifications/read-all', [\App\Http\Controllers\AdminNotificationController::class, 'markAllRead'])->name('admin.notifications.readAll');
    
    // Super Admin only routes
    Route::middleware(['super_admin'])->group(function () {
        Route::get('/admin/users/{id}', [AdminManagementController::class, 'show'])->name('admin.users.show');
        Route::put('/admin/users/{id}', [AdminManagementController::class, 'update'])->name('admin.users.update');
        Route::post('/admin/demote-admin/{id}', [AdminManagementController::class, 'demoteAdmin'])->name('admin.demote-admin');
        Route::delete('/admin/delete-admin/{id}', [AdminManagementController::class, 'deleteAdmin'])->name('admin.delete-admin');
    });
});