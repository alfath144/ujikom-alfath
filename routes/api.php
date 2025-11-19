<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AgendaController;
use App\Http\Controllers\Api\AgendaCategoryController;
use App\Http\Controllers\Api\UserInteractionController;
use App\Http\Controllers\InformationController;
use App\Models\Gallery;
use App\Models\Foto;
use App\Models\Like;
use App\Models\Bookmark;
use App\Models\Share;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Comment API Routes
Route::get('/comments/{type}/{id}', [CommentController::class, 'getComments']);
Route::post('/comments/store', [CommentController::class, 'store']);
Route::post('/comments/like', [CommentController::class, 'like']);
Route::post('/comments/report', [CommentController::class, 'report']);

// New User Interaction API Routes (Protected by auth middleware)
Route::middleware(['web'])->group(function () {
    Route::post('/like/toggle', [UserInteractionController::class, 'toggleLike']);
    Route::post('/bookmark/toggle', [UserInteractionController::class, 'toggleBookmark']);
    Route::post('/share/track', [UserInteractionController::class, 'trackShare']);
    Route::get('/likes/status', [UserInteractionController::class, 'getStatus']);
    Route::get('/gallery/{id}/counts', [UserInteractionController::class, 'getGalleryCounts']);
});

// Gallery Interaction API Routes
Route::post('/galleries/like', function (Request $request) {
    try {
        $request->validate([
            'gallery_id' => 'required|integer'
        ]);

        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            $user = User::where('email', $petugas->email)->first();
            $userId = $user ? $user->id : null;
        }

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $gallery = Gallery::findOrFail($request->gallery_id);
        $existing = Like::where('user_id', $userId)
            ->where('likeable_id', $gallery->id)
            ->where('likeable_type', Gallery::class)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $userId,
                'likeable_id' => $gallery->id,
                'likeable_type' => Gallery::class,
            ]);
            $liked = true;
        }

        $likesCount = Like::where('likeable_id', $gallery->id)
            ->where('likeable_type', Gallery::class)
            ->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'count' => $likesCount,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/galleries/bookmark', function (Request $request) {
    try {
        $request->validate([
            'gallery_id' => 'required|integer'
        ]);

        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            $user = User::where('email', $petugas->email)->first();
            $userId = $user ? $user->id : null;
        }

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $gallery = Gallery::findOrFail($request->gallery_id);
        $existing = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_id', $gallery->id)
            ->where('bookmarkable_type', Gallery::class)
            ->first();

        if ($existing) {
            $existing->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id' => $userId,
                'bookmarkable_id' => $gallery->id,
                'bookmarkable_type' => Gallery::class,
            ]);
            $bookmarked = true;
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/galleries/share', function (Request $request) {
    try {
        $request->validate([
            'gallery_id' => 'required|integer'
        ]);

        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            $user = User::where('email', $petugas->email)->first();
            $userId = $user ? $user->id : null;
        }

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $gallery = Gallery::findOrFail($request->gallery_id);
        
        // Create a share record
        Share::create([
            'user_id' => $userId,
            'shareable_id' => $gallery->id,
            'shareable_type' => Gallery::class,
        ]);

        $sharesCount = Share::where('shareable_id', $gallery->id)
            ->where('shareable_type', Gallery::class)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $sharesCount,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Gallery API Routes
Route::get('/gallery/{id}/photos', function ($id) {
    try {
        $gallery = Gallery::with(['fotos', 'user', 'petugas', 'kategori'])
            ->findOrFail($id);
        
        $photos = $gallery->fotos->map(function ($foto) {
            return [
                'id' => $foto->id,
                'judul' => $foto->judul,
                'deskripsi' => $foto->deskripsi,
                'file_url' => $foto->image_url ?? asset('storage/' . $foto->foto),
                'created_at' => $foto->created_at
            ];
        });
        
        return response()->json([
            'gallery' => [
                'id' => $gallery->id,
                'nama' => $gallery->nama,
                'deskripsi' => $gallery->deskripsi,
                'uploader_name' => $gallery->uploader_name,
                'created_at' => $gallery->created_at
            ],
            'photos' => $photos
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Gallery not found',
            'message' => $e->getMessage()
        ], 404);
    }
});

// Photo Detail API Route for Lightbox Sharing
Route::get('/foto/{id}', function ($id) {
    try {
        $foto = Foto::with(['user', 'petugas', 'kategori'])->findOrFail($id);
        
        return response()->json([
            'id' => $foto->id,
            'judul' => $foto->judul,
            'deskripsi' => $foto->deskripsi,
            'image_url' => $foto->image_url ?? asset('storage/' . $foto->foto),
            'uploader_name' => $foto->uploader_name,
            'kategori' => $foto->kategori ? $foto->kategori->nama : null,
            'created_at' => $foto->created_at
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Photo not found',
            'message' => $e->getMessage()
        ], 404);
    }
});

// Information API Routes - Public access
Route::get('/information', [InformationController::class, 'apiIndex']);
Route::get('/information/category/{category}', [InformationController::class, 'apiByCategory']);
Route::get('/information/{id}', [InformationController::class, 'apiShow'])->where('id', '[0-9]+');

// Information CRUD - Admin & Superadmin only
Route::middleware(['web'])->group(function () {
    Route::post('/information', [InformationController::class, 'store']);
    Route::put('/information/{id}', [InformationController::class, 'update']);
    Route::delete('/information/{id}', [InformationController::class, 'destroy']);
});

// Agenda API Routes - Public access for GET
Route::get('/agenda', [AgendaController::class, 'index']);
Route::get('/agenda/{id}', [AgendaController::class, 'show']);

// Agenda CRUD - Admin & Superadmin only
// Use web middleware but handle API responses properly in controller
Route::middleware(['web'])->group(function () {
    Route::post('/agenda', [AgendaController::class, 'store'])->name('api.agenda.store');
    Route::post('/agenda/{id}', [AgendaController::class, 'update'])->name('api.agenda.update'); // Accept POST with _method
    Route::put('/agenda/{id}', [AgendaController::class, 'update'])->name('api.agenda.put');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('api.agenda.destroy');
});

// Agenda Category API Routes - Public access for GET
Route::get('/agenda-categories', [AgendaCategoryController::class, 'index']);
Route::get('/agenda-categories/{id}', [AgendaCategoryController::class, 'show']);

// Category CRUD - Admin & Superadmin only
Route::middleware(['web'])->group(function () {
    Route::post('/agenda-categories', [AgendaCategoryController::class, 'store']);
    Route::put('/agenda-categories/{id}', [AgendaCategoryController::class, 'update']);
    Route::delete('/agenda-categories/{id}', [AgendaCategoryController::class, 'destroy']);
});

// User Profile Update - Authenticated users (user / admin / superadmin)
Route::middleware(['web'])->post('/user/update-profile', function (Request $request) {
    // Support both guards so admins/superadmins can also use this from the main site
    $currentUser = null;
    $guard = null;

    if (Auth::guard('petugas')->check()) {
        $currentUser = Auth::guard('petugas')->user();
        $guard = 'petugas';
    } elseif (Auth::guard('web')->check()) {
        $currentUser = Auth::guard('web')->user();
        $guard = 'web';
    }

    if (!$currentUser) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
        ]);

        $username = $request->username;

        // Enforce global username uniqueness across users and petugas_new
        $existingInUsers = DB::table('users')
            ->where('username', $username);
        if ($guard === 'web') {
            $existingInUsers->where('id', '!=', $currentUser->id);
        }

        $existingInPetugas = DB::table('petugas_new')
            ->where('username', $username);
        if ($guard === 'petugas') {
            $existingInPetugas->where('id', '!=', $currentUser->id);
        }

        if ($existingInUsers->exists() || $existingInPetugas->exists()) {
            return response()->json([
                'success' => false,
                'errors' => ['username' => ['Username already exists']],
            ], 422);
        }

        // Update the correct table based on where the account currently lives
        if ($guard === 'petugas') {
            DB::table('petugas_new')
                ->where('id', $currentUser->id)
                ->update([
                    'name' => $request->name,
                    'username' => $username,
                    'updated_at' => now(),
                ]);
        } else {
            $currentUser->nama = $request->name;
            $currentUser->username = $username;
            $currentUser->save();
        }

        return response()->json(['success' => true, 'message' => 'Profile updated successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating profile: ' . $e->getMessage()
        ], 500);
    }
});

// Admin Profile Update - Admin/Petugas authenticated only
Route::middleware(['web'])->post('/admin/update-profile', function (Request $request) {
    $user = null;
    $guard = null;
    
    // Check both admin guards
    if (Auth::guard('petugas')->check()) {
        $user = Auth::guard('petugas')->user();
        $guard = 'petugas';
    } elseif (Auth::guard('web')->check() && Auth::user()->isAdmin()) {
        $user = Auth::user();
        $guard = 'web';
    }
    
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
        ]);

        $username = $request->username;

        // Enforce global username uniqueness across users and petugas_new
        $existingInUsers = DB::table('users')
            ->where('username', $username);
        if ($guard === 'web') {
            $existingInUsers->where('id', '!=', $user->id);
        }

        $existingInPetugas = DB::table('petugas_new')
            ->where('username', $username);
        if ($guard === 'petugas') {
            $existingInPetugas->where('id', '!=', $user->id);
        }

        if ($existingInUsers->exists() || $existingInPetugas->exists()) {
            return response()->json([
                'success' => false,
                'errors' => ['username' => ['Username already exists']],
            ], 422);
        }
        
        if ($guard === 'petugas') {
            // Update petugas_new table
            DB::table('petugas_new')
                ->where('id', $user->id)
                ->update([
                    'name' => $request->name,
                    'username' => $username,
                    'updated_at' => now(),
                ]);
        } else {
            // For regular users with admin role stored in users table
            $user->nama = $request->name;
            $user->username = $username;
            $user->save();
        }
        
        return response()->json(['success' => true, 'message' => 'Admin profile updated successfully']);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating profile: ' . $e->getMessage()
        ], 500);
    }
});
