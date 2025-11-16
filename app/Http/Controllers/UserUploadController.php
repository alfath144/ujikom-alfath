<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserUploadController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $submissions = Content::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $kategoris = Kategori::orderBy('nama')->get();

        return view('user.upload.index', compact('submissions', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategoris,id',
            'photo' => 'required_if:type,photo|image|mimes:jpeg,png,jpg|max:30720', // 30MB
            'gallery_photos' => 'required_if:type,gallery|array|min:2',
            'gallery_photos.*' => 'image|mimes:jpeg,png,jpg|max:30720',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:30720'
        ], [
            'photo.required_if' => 'Photo is required for photo uploads.',
            'gallery_photos.required_if' => 'At least 2 photos are required for gallery uploads.',
            'gallery_photos.min' => 'Gallery must have at least 2 photos.',
            'photo.max' => 'Photo size must not exceed 30MB.',
            'gallery_photos.*.max' => 'Each photo size must not exceed 30MB.',
            'cover_image.max' => 'Cover image size must not exceed 30MB.',
            'kategori_id.required' => 'Kategori harus dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.'
        ]);

        $user = Auth::guard('web')->user();

        if ($request->type === 'photo') {
            return $this->uploadPhoto($request, $user);
        } else {
            return $this->uploadGallery($request, $user);
        }
    }

    private function uploadPhoto(Request $request, $user)
    {
        $file = $request->file('photo');
        // Use the same folder naming as admin/user photo flows
        $filename = 'fotos/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('public', $filename);
        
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

        Content::create([
            'type' => 'photo',
            'status' => 'pending',
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filename,
            'kategori_id' => $request->kategori_id,
            'user_id' => $user->id
        ]);

        return redirect()->route('user.upload.index')
            ->with('success', 'Photo uploaded successfully! It will be reviewed by admin before being published.');
    }

    private function uploadGallery(Request $request, $user)
    {
        $galleryFiles = [];
        $coverImage = null;

        // Upload gallery photos
        foreach ($request->file('gallery_photos') as $file) {
            $filename = 'galleries/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $filename);
            
            // Copy file to public storage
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

        // Upload cover image if provided
        if ($request->hasFile('cover_image')) {
            $coverFile = $request->file('cover_image');
            $coverFilename = 'galleries/cover_' . Str::uuid() . '.' . $coverFile->getClientOriginalExtension();
            $coverFile->storeAs('public', $coverFilename);
            
            // Copy cover image to public storage
            $storagePath = storage_path('app/public/' . $coverFilename);
            $publicPath = public_path('storage/' . $coverFilename);
            $publicDir = dirname($publicPath);
            if (!file_exists($publicDir)) {
                mkdir($publicDir, 0755, true);
            }
            if (file_exists($storagePath)) {
                copy($storagePath, $publicPath);
            }
            
            $coverImage = $coverFilename;
        } else {
            // Use first photo as cover if no cover specified
            $coverImage = $galleryFiles[0];
        }

        Content::create([
            'type' => 'gallery',
            'status' => 'pending',
            'title' => $request->title,
            'description' => $request->description,
            'gallery_files' => $galleryFiles,
            'cover_image' => $coverImage,
            'kategori_id' => $request->kategori_id,
            'user_id' => $user->id
        ]);

        return redirect()->route('user.upload.index')
            ->with('success', 'Gallery uploaded successfully! It will be reviewed by admin before being published.');
    }

    public function show(Content $content)
    {
        // Ensure user can only view their own content
        if ($content->user_id !== Auth::guard('web')->id()) {
            abort(403);
        }

        return view('user.upload.show', compact('content'));
    }

    public function destroy(Content $content)
    {
        // Ensure user can only delete their own content
        if ($content->user_id !== Auth::guard('web')->id()) {
            abort(403);
        }

        // Only allow deletion if content is pending
        if (!$content->isPending()) {
            return redirect()->back()
                ->with('error', 'Only pending content can be deleted.');
        }

        // Delete files from storage
        if ($content->file_path) {
            Storage::delete('public/' . $content->file_path);
        }

        if ($content->gallery_files) {
            foreach ($content->gallery_files as $file) {
                Storage::delete('public/' . $file);
            }
        }

        if ($content->cover_image) {
            Storage::delete('public/' . $content->cover_image);
        }

        $content->delete();

        return redirect()->route('user.upload.index')
            ->with('success', 'Content deleted successfully.');
    }
}