<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Foto;
use App\Models\Content;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use App\Models\AdminNotification;

class UserGalleryController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $galleries = Content::where('user_id', $user->id)
            ->where('type', 'gallery')
            ->with(['kategori'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('user.galleries.index', compact('galleries'));
    }

    public function show($id)
    {
        $user = Auth::guard('web')->user();
        $gallery = Content::where('user_id', $user->id)
            ->where('type', 'gallery')
            ->with(['kategori'])
            ->findOrFail($id);

        return view('user.galleries.show', compact('gallery'));
    }

    public function edit($id)
    {
        $user = Auth::guard('web')->user();
        $gallery = Content::where('user_id', $user->id)
            ->where('type', 'gallery')
            ->findOrFail($id);
        
        $kategoris = Kategori::orderBy('nama')->get();

        return view('user.galleries.edit', compact('gallery', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('user.galleries.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategori,id',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg|max:30720',
            'existing_photos' => 'nullable|array',
            'existing_photos.*' => 'exists:foto,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:30720'
        ]);

        $user = Auth::guard('web')->user();

        // Check if at least one photo is provided (either new or existing)
        $hasNewPhotos = $request->hasFile('fotos') && count($request->file('fotos')) > 0;
        $hasExistingPhotos = $request->has('existing_photos') && is_array($request->existing_photos) && count(array_filter($request->existing_photos)) > 0;
        
        if (!$hasNewPhotos && !$hasExistingPhotos) {
            return back()->withErrors(['fotos' => 'Anda harus menambahkan minimal satu foto (baru atau yang sudah ada)'])->withInput();
        }

        $galleryFiles = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $filename = 'galleries/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public', $filename);
                
                // Copy file to public storage to ensure it's accessible
                $storagePath = storage_path('app/public/' . $filename);
                $publicPath = public_path('storage/' . $filename);
                $publicDir = dirname($publicPath);
                if (!file_exists($publicDir)) {
                    mkdir($publicDir, 0755, true);
                }
                if (file_exists($storagePath)) {
                    copy($storagePath, $publicPath);
                }
                
                $galleryFiles[] = $filename;
            }
        }

        // Handle existing photos
        $existingPhotoFiles = [];
        if ($request->has('existing_photos') && is_array($request->existing_photos)) {
            $existingPhotoIds = array_filter($request->existing_photos);
            
            foreach ($existingPhotoIds as $photoId) {
                if ($photoId) {
                    $existingPhoto = Foto::where('user_id', $user->id)->find($photoId);
                    
                    if ($existingPhoto && ($existingPhoto->file_path || $existingPhoto->file)) {
                        $existingPhotoFiles[] = $existingPhoto->file_path ?: $existingPhoto->file;
                    }
                }
            }
        }

        $coverImage = null;
        if ($request->hasFile('cover_image')) {
            $coverFile = $request->file('cover_image');
            $coverFilename = 'galleries/cover_' . Str::uuid() . '.' . $coverFile->getClientOriginalExtension();
            $coverFile->storeAs('public', $coverFilename);
            $coverImage = $coverFilename;
        }

        // Determine cover
        $allFiles = array_merge($galleryFiles, $existingPhotoFiles);
        if (!$coverImage && count($allFiles) > 0) {
            $coverImage = $allFiles[0];
        }

        // Create content in pending status for admin review
        Content::create([
            'type' => 'gallery',
            'status' => 'pending',
            'title' => $request->title,
            'description' => $request->description,
            'cover_image' => $coverImage,
            'gallery_files' => array_merge($galleryFiles, $existingPhotoFiles),
            'kategori_id' => $request->kategori_id,
            'user_id' => $user->id,
        ]);

        // Ensure storage link exists so files are publicly accessible
        try {
            if (!is_dir(public_path('storage'))) {
                @Artisan::call('storage:link');
            }
        } catch (\Throwable $e) {}

        return redirect()->route('user.galleries.index')
            ->with('success', 'Gallery uploaded successfully!');
    }

    public function getUserPhotosForGallery()
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        try {
            $photos = Foto::where('user_id', $user->id)
                ->latest()
                ->get(['id','judul','deskripsi','file_path','file','gallery_id','created_at']);

            $result = $photos->map(function ($p) {
                $path = $p->file_path ?: $p->file;
                return [
                    'id' => $p->id,
                    'judul' => $p->judul,
                    'deskripsi' => $p->deskripsi,
                    'file_path' => $path,
                    'created_at' => $p->created_at,
                    'gallery_id' => $p->gallery_id,
                ];
            });

            return response()->json($result);
        } catch (\Exception $e) {
            \Log::error('Error loading user photos for gallery selection: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load photos'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('web')->user();
        $gallery = Content::where('user_id', $user->id)
            ->where('type', 'gallery')
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategori,id',
        ]);

        $gallery->update([
            'title' => $request->title,
            'description' => $request->description,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('user.galleries.index')
            ->with('success', 'Gallery updated successfully!');
    }

    public function destroy($id)
    {
        $user = Auth::guard('web')->user();
        $gallery = Content::where('user_id', $user->id)
            ->where('type', 'gallery')
            ->findOrFail($id);

        // Delete gallery files if exist
        if ($gallery->gallery_files && is_array($gallery->gallery_files)) {
            foreach ($gallery->gallery_files as $file) {
                if ($file && Storage::exists('public/' . $file)) {
                    Storage::delete('public/' . $file);
                }
            }
        }

        // Delete cover image if exists
        if ($gallery->cover_image && Storage::exists('public/' . $gallery->cover_image)) {
            Storage::delete('public/' . $gallery->cover_image);
        }

        $gallery->delete();

        return redirect()->route('user.galleries.index')
            ->with('success', 'Gallery deleted successfully!');
    }
}
