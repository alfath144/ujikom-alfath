<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Foto;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use App\Models\AdminNotification;

class UserPhotoController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $photos = Content::where('user_id', $user->id)
            ->where('type', 'photo')
            ->with(['kategori'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('user.photos.index', compact('photos'));
    }

    public function show($id)
    {
        $user = Auth::guard('web')->user();
        $photo = Content::where('user_id', $user->id)
            ->where('type', 'photo')
            ->findOrFail($id);

        return view('user.photos.show', compact('photo'));
    }

    public function edit($id)
    {
        $user = Auth::guard('web')->user();
        $photo = Content::where('user_id', $user->id)
            ->where('type', 'photo')
            ->findOrFail($id);
        
        $kategoris = Kategori::orderBy('nama')->get();

        return view('user.photos.edit', compact('photo', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('user.photos.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategori,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:30720'
        ]);

        $user = Auth::guard('web')->user();

        $file = $request->file('photo');
        
        // Generate unique filename similar to admin upload
        $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $relativePath = 'fotos/' . $fileName;
        
        // Ensure the directory exists and is writable
        $directory = storage_path('app/public/fotos');
        if (!file_exists($directory)) {
            if (!mkdir($directory, 0755, true)) {
                throw new \Exception('Gagal membuat direktori penyimpanan.');
            }
        }
        
        // Store the file using the public disk
        $file->storeAs('fotos', $fileName, 'public');
        
        // Verify the file was stored
        $fullPath = storage_path('app/public/' . $relativePath);
        if (!file_exists($fullPath)) {
            throw new \Exception('File gagal disimpan ke penyimpanan.');
        }

        // Ensure storage link exists so file is publicly accessible
        try {
            if (!is_dir(public_path('storage'))) {
                @Artisan::call('storage:link');
            }
        } catch (\Throwable $e) {
            // ignore
        }
        
        // Copy file to public storage to ensure it's accessible
        $publicPath = public_path('storage/' . $relativePath);
        $publicDir = dirname($publicPath);
        if (!file_exists($publicDir)) {
            mkdir($publicDir, 0755, true);
        }
        if (!copy($fullPath, $publicPath)) {
            \Log::warning("Failed to copy file to public storage: {$relativePath}");
        }

        // Create content in pending status for admin review
        Content::create([
            'type' => 'photo',
            'status' => 'pending',
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $relativePath,
            'kategori_id' => $request->kategori_id,
            'user_id' => $user->id
        ]);

        // Emit admin notification: new photo pending
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('admin_notifications')) {
                AdminNotification::create([
                    'title' => 'User uploaded a new photo',
                    'message' => $user->nama . ' mengunggah foto: ' . $request->title . ' (menunggu persetujuan).',
                    'type' => 'user_upload',
                    'meta' => [
                        'user_id' => $user->id,
                        'user_name' => $user->nama ?? $user->name,
                        'user_email' => $user->email,
                        'content_type' => 'photo',
                        'content_title' => $request->title,
                        'file_path' => $filename,
                    ],
                ]);
            }
        } catch (\Throwable $e) {}

        return redirect()->route('user.photos.index')
            ->with('success', 'Photo uploaded successfully!');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('web')->user();
        $photo = Content::where('user_id', $user->id)
            ->where('type', 'photo')
            ->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'kategori_id' => 'required|exists:kategori,id',
        ]);

        $photo->update([
            'title' => $request->title,
            'description' => $request->description,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('user.photos.index')
            ->with('success', 'Photo updated successfully!');
    }

    public function destroy($id)
    {
        $user = Auth::guard('web')->user();
        $photo = Content::where('user_id', $user->id)
            ->where('type', 'photo')
            ->findOrFail($id);

        // Delete file if exists
        if ($photo->file_path && Storage::exists('public/' . $photo->file_path)) {
            Storage::delete('public/' . $photo->file_path);
        }

        $photo->delete();

        return redirect()->route('user.photos.index')
            ->with('success', 'Photo deleted successfully!');
    }
}
