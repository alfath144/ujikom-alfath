<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Foto;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    private function getAuthContext()
    {
        $userId = null;
        $isSuperAdmin = false;

        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $userId = $user->id;
            if (method_exists($user, 'isSuperAdmin')) {
                $isSuperAdmin = $user->isSuperAdmin();
            }
        } elseif (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
            $userId = $user->id;
            if (method_exists($user, 'isSuperAdmin')) {
                $isSuperAdmin = $user->isSuperAdmin();
            }
        }

        return [$userId, $isSuperAdmin];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'User not authenticated');
        }
        
        // Only show galleries owned by the current user (admin/super admin)
        $query = Gallery::with(['user', 'fotos', 'kategori'])->latest();
        if (!$isSuperAdmin) {
            $query->where('user_id', $userId);
        }
        $galleries = $query->get();

        return view('galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('galleries.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if creating new category
        $isCreatingNewCategory = $request->has('new_kategori_nama') && !empty($request->new_kategori_nama);
        
        if ($isCreatingNewCategory) {
            $request->validate([
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:1000',
                'new_kategori_nama' => 'required|string|max:255|unique:kategori,nama',
                'new_kategori_deskripsi' => 'nullable|string|max:1000',
                'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
                'existing_photos' => 'nullable|array',
                'existing_photos.*' => 'exists:foto,id'
            ]);
        } else {
            $request->validate([
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:1000',
                'kategori_id' => 'required|exists:kategori,id',
                'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
                'existing_photos' => 'nullable|array',
                'existing_photos.*' => 'exists:foto,id'
            ]);
        }

        // Check if at least one photo is provided (either new or existing)
        $hasNewPhotos = $request->hasFile('fotos') && count($request->file('fotos')) > 0;
        $hasExistingPhotos = $request->has('existing_photos') && is_array($request->existing_photos) && count(array_filter($request->existing_photos)) > 0;
        
        if (!$hasNewPhotos && !$hasExistingPhotos) {
            return back()->withErrors(['fotos' => 'Anda harus menambahkan minimal satu foto (baru atau yang sudah ada)'])->withInput();
        }

        // Get current logged in user (check both guards)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'Silakan login terlebih dahulu.');
        }

        // Handle cover image (optional)
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
        $coverPath = $request->file('cover_image')->store('gallery-covers', 'public');
        }

        // Handle category (create new or use existing)
        $kategoriId = null;
        if ($isCreatingNewCategory) {
            // Create new category
            $newKategori = Kategori::create([
                'nama' => $request->new_kategori_nama,
                'deskripsi' => $request->new_kategori_deskripsi,
            ]);
            $kategoriId = $newKategori->id;
        } else {
            // Use existing category
            $kategoriId = $request->kategori_id;
        }

        // Create gallery
        $gallery = Gallery::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'cover_image' => $coverPath,
            'kategori_id' => $kategoriId,
            'user_id' => $userId
        ]);

        // Upload and create new photos
        if ($request->hasFile('fotos')) {
            $photos = $request->file('fotos');
            foreach ($photos as $index => $foto) {
                $fotoPath = $foto->store('gallery-photos', 'public');
                
                $newFoto = Foto::create([
                    'judul' => pathinfo($foto->getClientOriginalName(), PATHINFO_FILENAME),
                    'deskripsi' => null,
                    'file_path' => $fotoPath,
                    'kategori_id' => $kategoriId,
                    'gallery_id' => $gallery->id,
                    'user_id' => $userId
                ]);
            }
        }

        // Handle existing photos if provided
        if ($request->has('existing_photos') && is_array($request->existing_photos)) {
            $existingPhotoIds = array_filter($request->existing_photos);
            
            foreach ($existingPhotoIds as $index => $photoId) {
                if ($photoId) {
                    // Only allow using photos that belong to the current user (admin/super admin)
                    $fotoQuery = Foto::where('id', $photoId);
                    if (!$isSuperAdmin) {
                        $fotoQuery->where('user_id', $userId);
                    }
                    $foto = $fotoQuery->first();
                    if ($foto) {
                        $foto->update(['gallery_id' => $gallery->id]);
                    }
                }
            }
        }

        // IMPORTANT: Do NOT auto-set cover_image!
        // Leave it NULL if user didn't manually upload cover
        // The Model accessor will automatically use last photo as cover
        \Log::info('Gallery created', [
            'manual_cover' => $coverPath ? 'Yes' : 'No (will use last photo auto)',
            'cover_path' => $coverPath
        ]);

        // Sync storage files to public
        $this->syncStorageFiles();

        return redirect()->route('galleries.index')
            ->with('success', 'Galeri berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'User not authenticated');
        }
        
        // Only allow viewing galleries owned by the current user (admin/super admin)
        $query = Gallery::with(['user', 'petugas', 'fotos', 'kategori', 'komentar.user']);
        if (!$isSuperAdmin) {
            $query->where('user_id', $userId);
        }
        $gallery = $query->findOrFail($id);
        
        // Set deskripsi foto yang kosong dengan deskripsi gallery
        foreach ($gallery->fotos as $foto) {
            if (empty($foto->deskripsi) || is_null($foto->deskripsi)) {
                $foto->deskripsi = $gallery->deskripsi;
            }
        }
        
        return view('galleries.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'User not authenticated');
        }
        
        // Only allow editing galleries owned by the current user (admin/super admin)
        $query = Gallery::with(['fotos', 'kategori', 'petugas']);
        if (!$isSuperAdmin) {
            $query->where('user_id', $userId);
        }
        $gallery = $query->findOrFail($id);
        
        // Set deskripsi foto yang kosong dengan deskripsi gallery
        foreach ($gallery->fotos as $foto) {
            if (empty($foto->deskripsi) || is_null($foto->deskripsi)) {
                $foto->deskripsi = $gallery->deskripsi;
            }
        }
        
        $kategoris = Kategori::all();
        return view('galleries.edit', compact('gallery', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     * THIS IS UPDATE OPERATION - NOT DELETE!
     */
    public function update(Request $request, string $id)
    {
        \Log::info('=== GALLERY UPDATE METHOD CALLED (NOT DESTROY!) ===', [
            'gallery_id' => $id,
            'method' => $request->method(),
            'route' => $request->route()->getName(),
            'url' => $request->url(),
            'has_cover_file' => $request->hasFile('cover_image'),
            'has_fotos_file' => $request->hasFile('fotos'),
            'fotos_count' => $request->hasFile('fotos') ? count($request->file('fotos')) : 0,
            'existing_photos' => $request->has('existing_photos') ? count($request->existing_photos) : 0,
            'all_input_keys' => array_keys($request->all())
        ]);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategori,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720'
        ]);

        // Get current logged in user (check both guards)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'Silakan login terlebih dahulu.');
        }

        // Only allow editing galleries owned by the current user (admin/super admin)
        $galleryQuery = Gallery::query();
        if (!$isSuperAdmin) {
            $galleryQuery->where('user_id', $userId);
        }
        $gallery = $galleryQuery->findOrFail($id);
        
        \Log::info('Gallery found for update', [
            'gallery_id' => $gallery->id,
            'nama_lama' => $gallery->nama,
            'nama_baru' => $request->nama,
            'foto_count_sebelum' => $gallery->fotos()->count()
        ]);

        // Handle cover image deletion
        if ($request->input('remove_cover') == '1') {
            // Delete old cover image file
            if ($gallery->cover_image) {
                Storage::disk('public')->delete($gallery->cover_image);
                $gallery->cover_image = null;
                $gallery->save();
                \Log::info('Cover image removed by user');
            }
        }
        
        // Update cover image if provided
        if ($request->hasFile('cover_image')) {
            // Delete old cover image file (not the gallery!)
            if ($gallery->cover_image) {
                Storage::disk('public')->delete($gallery->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('gallery-covers', 'public');
            $gallery->cover_image = $coverPath;
            $gallery->save();
            \Log::info('Cover image updated', ['new_cover' => $coverPath]);
        }

        // UPDATE gallery info (nama, deskripsi, kategori)
        // This is UPDATE operation, NOT DELETE!
        $gallery->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kategori_id' => $request->kategori_id
        ]);
        
        \Log::info('Gallery info UPDATED (not deleted!)', [
            'gallery_id' => $gallery->id,
            'nama' => $gallery->nama
        ]);

        $lastPhotoPath = null; // To store the last photo for auto cover

        // Add new photos if provided (CREATE new photos)
        $newPhotosCount = 0;
        \Log::info('Checking for new photos upload', [
            'has_file' => $request->hasFile('fotos'),
            'files' => $request->file('fotos') ? count($request->file('fotos')) : 0
        ]);
        
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $foto) {
                $fotoPath = $foto->store('gallery-photos', 'public');
                
                // Track last photo for auto cover
                $lastPhotoPath = $fotoPath;
                
                $newFoto = Foto::create([
                    'judul' => pathinfo($foto->getClientOriginalName(), PATHINFO_FILENAME),
                    'deskripsi' => null,
                    'file_path' => $fotoPath,
                    'kategori_id' => $request->kategori_id,
                    'gallery_id' => $gallery->id,
                    'user_id' => $userId
                ]);
                
                \Log::info('Photo created', [
                    'index' => $index,
                    'photo_id' => $newFoto->id,
                    'path' => $fotoPath,
                    'gallery_id' => $gallery->id
                ]);
                
                $newPhotosCount++;
            }
            \Log::info('New photos CREATED (added to gallery)', ['count' => $newPhotosCount]);
        } else {
            \Log::warning('No new photos uploaded in request');
        }

        // Add existing photos to this gallery (UPDATE foto.gallery_id)
        // This ADDS photos to gallery, does NOT delete anything!
        $addedPhotosCount = 0;
        if ($request->has('existing_photos') && is_array($request->existing_photos) && !empty($request->existing_photos)) {
            foreach ($request->existing_photos as $photoId) {
                if ($photoId) {
                    // UPDATE foto.gallery_id to add photo to this gallery
                    $foto = Foto::where('id', $photoId)
                        ->where('user_id', $userId)
                        ->first();
                    if ($foto) {
                        $foto->update(['gallery_id' => $gallery->id]);
                        // Track last photo for auto cover
                        $lastPhotoPath = $foto->file_path;
                        $addedPhotosCount++;
                    }
                }
            }
            \Log::info('Existing photos ADDED to gallery (UPDATE operation)', ['count' => $addedPhotosCount]);
        }

        // Refresh gallery to get current state
        $gallery = $gallery->fresh();
        
        // IMPORTANT: Do NOT auto-set cover_image in database!
        // Let it be NULL if user didn't upload manual cover
        // The Model accessor will handle showing last photo as cover automatically
        \Log::info('Cover logic: Manual cover in DB', [
            'has_manual_cover' => !empty($gallery->cover_image),
            'manual_cover_path' => $gallery->cover_image,
            'new_photos_added' => $newPhotosCount + $addedPhotosCount
        ]);

        // Sync storage files to public
        $this->syncStorageFiles();
        
        // Refresh gallery to get updated relationships
        $gallery = $gallery->fresh();
        $gallery->load('fotos');
        
        $fotoCountAfter = $gallery->fotos()->count();
        \Log::info('=== GALLERY UPDATE COMPLETED ===', [
            'gallery_id' => $gallery->id,
            'foto_count_sesudah' => $fotoCountAfter,
            'new_photos_uploaded' => $newPhotosCount,
            'existing_photos_added' => $addedPhotosCount,
            'operation' => 'UPDATE (NOT DELETE!)',
            'foto_ids' => $gallery->fotos->pluck('id')->toArray()
        ]);

        // Debug: Check cover
        $coverInfo = 'Auto (Foto Terakhir)';
        if ($gallery->cover_image) {
            $coverInfo = 'Manual Cover';
        }
        
        return redirect()->route('galleries.show', $gallery->id)
            ->with('success', 'Galeri berhasil diperbarui! Foto ditambahkan: ' . ($newPhotosCount + $addedPhotosCount) . '. Cover: ' . $coverInfo);
    }

    /**
     * Remove the specified resource from storage.
     * THIS IS DELETE OPERATION!
     */
    public function destroy(string $id)
    {
        \Log::warning('=== GALLERY DESTROY METHOD CALLED (DELETE!) ===', [
            'gallery_id' => $id,
            'WARNING' => 'This will DELETE the gallery!'
        ]);
        
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'User not authenticated');
        }
        
        // Only allow deleting galleries owned by the current user (admin/super admin)
        $galleryQuery = Gallery::query();
        if (!$isSuperAdmin) {
            $galleryQuery->where('user_id', $userId);
        }
        $gallery = $galleryQuery->findOrFail($id);
        
        // Delete cover image
        if ($gallery->cover_image) {
            Storage::disk('public')->delete($gallery->cover_image);
        }
        
        // Remove gallery_id from all photos (don't delete photos)
        // Only remove from photos owned by the current user
        foreach ($gallery->fotos as $foto) {
            if ($isSuperAdmin || $foto->user_id === $userId) {
                $foto->update(['gallery_id' => null]);
            }
        }
        
        $gallery->delete();
        
        return redirect()->route('galleries.index')
            ->with('success', 'Galeri berhasil dihapus!');
    }

    /**
     * Remove a specific photo from gallery
     */
    public function removePhoto(Request $request, $galleryId, $photoId)
    {
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return back()->with('error', 'User not authenticated');
        }
        
        // Only allow removing photos that belong to the current user (admin/super admin)
        // First check if the gallery belongs to the current user
        $galleryQuery = Gallery::query();
        if (!$isSuperAdmin) {
            $galleryQuery->where('user_id', $userId);
        }
        $gallery = $galleryQuery->findOrFail($galleryId);
        
        $fotoQuery = Foto::where('gallery_id', $galleryId);
        if (!$isSuperAdmin) {
            $fotoQuery->where('user_id', $userId);
        }
        $foto = $fotoQuery->findOrFail($photoId);
        
        // Remove gallery_id from photo (don't delete the photo itself)
        $foto->update(['gallery_id' => null]);

        return back()->with('success', 'Foto berhasil dihapus dari gallery!');
    }

    /**
     * Add existing photos to gallery
     */
    public function addExistingPhotos(Request $request, $galleryId)
    {
        $request->validate([
            'photo_ids' => 'required|array',
            'photo_ids.*' => 'exists:foto,id'
        ]);

        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        
        // Only allow accessing galleries owned by the current user (admin/super admin)
        $galleryQuery = Gallery::query();
        if (!$isSuperAdmin) {
            $galleryQuery->where('user_id', $userId);
        }
        $gallery = $galleryQuery->findOrFail($galleryId);
        
        // Only update photos that belong to the current user (admin/super admin)
        $fotoQuery = Foto::whereIn('id', $request->photo_ids);
        if (!$isSuperAdmin) {
            $fotoQuery->where('user_id', $userId);
        }
        $updatedCount = $fotoQuery->update(['gallery_id' => $galleryId]);
        
        return response()->json([
            'success' => true,
            'message' => "Foto berhasil ditambahkan ke gallery! ($updatedCount foto ditambahkan)"
        ]);
    }

    /**
     * Get available photos for adding to gallery
     */
    public function getAvailablePhotos($galleryId)
    {
        // Get current logged in user (admin/super admin)
        [$userId, $isSuperAdmin] = $this->getAuthContext();
        if (!$userId) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        
        // Only allow accessing galleries owned by the current user (admin/super admin)
        $galleryQuery = Gallery::query();
        if (!$isSuperAdmin) {
            $galleryQuery->where('user_id', $userId);
        }
        $gallery = $galleryQuery->findOrFail($galleryId);
        
        // Get photos that don't belong to any gallery or belong to this gallery
        // BUT only photos uploaded by the current user (admin/super admin)
        $availablePhotosQuery = Foto::where(function($query) use ($galleryId) {
                $query->whereNull('gallery_id')
                      ->orWhere('gallery_id', $galleryId);
            })->with(['user', 'kategori']);
        if (!$isSuperAdmin) {
            $availablePhotosQuery->where('user_id', $userId);
        }
        $availablePhotos = $availablePhotosQuery->get();
        
        return response()->json($availablePhotos);
    }

    /**
     * Get all photos for gallery selection modal
     */
    public function getPhotosForGallery()
    {
        try {
            // Get current logged in user (admin/super admin)
            [$userId, $isSuperAdmin] = $this->getAuthContext();
            if (!$userId) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }
            
            // Only get photos uploaded by the current user (admin/super admin)
            $photosQuery = Foto::with(['user', 'kategori', 'gallery'])
                ->orderBy('created_at', 'desc');
            if (!$isSuperAdmin) {
                $photosQuery->where('user_id', $userId);
            }
            $photos = $photosQuery->get();
            
            // Log untuk debugging
            \Log::info('Photos loaded for gallery selection', [
                'user_id' => $userId,
                'total_photos' => $photos->count(),
                'available_photos' => $photos->where('gallery_id', null)->count(),
                'unavailable_photos' => $photos->where('gallery_id', '!=', null)->count()
            ]);
            
            return response()->json($photos);
        } catch (\Exception $e) {
            \Log::error('Error loading photos for gallery selection: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load photos'], 500);
        }
    }

    /**
     * Sync storage files to public directory
     */
    private function syncStorageFiles()
    {
        try {
            $sourceDir = storage_path('app/public');
            $targetDir = public_path('storage');

            // Ensure target directory exists
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Copy new files
            $this->copyRecursive($sourceDir, $targetDir);
            
            \Log::info('Storage files synced successfully');
        } catch (\Exception $e) {
            \Log::error('Error syncing storage files: ' . $e->getMessage());
        }
    }

    /**
     * Copy files recursively
     */
    private function copyRecursive($src, $dst)
    {
        $dir = opendir($src);
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
        }
        
        while (($file = readdir($dir)) !== false) {
            if ($file != '.' && $file != '..') {
                $srcFile = $src . '/' . $file;
                $dstFile = $dst . '/' . $file;
                
                if (is_dir($srcFile)) {
                    $this->copyRecursive($srcFile, $dstFile);
                } else {
                    // Only copy if target file doesn't exist or is older
                    if (!file_exists($dstFile) || filemtime($srcFile) > filemtime($dstFile)) {
                        copy($srcFile, $dstFile);
                    }
                }
            }
        }
        closedir($dir);
    }

    /**
     * Increment view count for a gallery (API endpoint)
     */
    public function incrementView($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            $gallery->incrementViews();
            
            return response()->json([
                'success' => true,
                'message' => 'View count incremented',
                'views' => $gallery->views
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to increment view count'
            ], 500);
        }
    }
}
