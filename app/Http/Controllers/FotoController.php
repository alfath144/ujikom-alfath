<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fotos = Foto::with(['user', 'petugas', 'kategori'])->latest()->paginate(12);
        return view('fotos.index', compact('fotos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('fotos.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:30720',
                'kategori_id' => 'required|exists:kategori,id'
            ]);

            // Get current logged in user (check both guards)
            $userId = null;
            if (Auth::guard('web')->check()) {
                $userId = Auth::guard('web')->id();
            } elseif (Auth::guard('petugas')->check()) {
                $userId = Auth::guard('petugas')->id();
            } else {
                return back()->with('error', 'Please login first.');
            }

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            
            // Clean filename and create a unique name
            $cleanName = preg_replace('/[^a-zA-Z0-9_.-]/', '_', $originalName);
            $fileName = time() . '_' . $cleanName;
            $relativePath = 'fotos/' . $fileName;
            
            // Ensure the directory exists and is writable
            $directory = storage_path('app/public/fotos');
            if (!file_exists($directory)) {
                if (!mkdir($directory, 0755, true)) {
                    throw new \Exception('Failed to create storage directory.');
                }
            }
            
            // Debug: Log file info
            \Log::info('Uploading file: ' . $fileName);
            \Log::info('File size: ' . $file->getSize());
            \Log::info('File mime: ' . $file->getMimeType());
            \Log::info('Target directory: ' . $directory);
            \Log::info('Is directory writable: ' . (is_writable($directory) ? 'Yes' : 'No'));
            
            // Store the file using the public disk
            $file->storeAs('fotos', $fileName, 'public');
            
            // Verify the file was stored
            $fullPath = storage_path('app/public/' . $relativePath);
            if (!file_exists($fullPath)) {
                throw new \Exception('File failed to save to storage.');
            }
            
            // Log storage result
            \Log::info('File stored at: ' . $relativePath);
            \Log::info('Full path: ' . $fullPath);
            \Log::info('File size on disk: ' . filesize($fullPath));

            // Create the database record
            $foto = Foto::create([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'file_path' => $relativePath,
                'kategori_id' => $request->kategori_id,
                'user_id' => $userId,
            ]);

            \Log::info('Foto created with ID: ' . $foto->id);

            // Sync storage files to public
            $this->syncStorageFiles();

            return redirect()->route('fotos.index')
                ->with('success', 'Photo added successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Error uploading file: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Delete the file if it was partially uploaded
            if (isset($fullPath) && file_exists($fullPath)) {
                unlink($fullPath);
            }
            
            return redirect()->back()
                ->with('error', 'Failed to upload photo: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $foto = Foto::with(['user', 'petugas', 'kategori', 'komentar.user'])->findOrFail($id);
        return view('fotos.show', compact('foto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $foto = Foto::findOrFail($id);
        $kategoris = Kategori::all();
        return view('fotos.edit', compact('foto', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $foto = Foto::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:30720',
            'kategori_id' => 'required|exists:kategori,id'
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori_id' => $request->kategori_id,
        ];

        if ($request->hasFile('file')) {
            // Delete old file
            if ($foto->file) {
                Storage::disk('public')->delete($foto->file);
            }
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            // Replace spaces with underscores to avoid URL issues
            $cleanName = str_replace(' ', '_', $originalName);
            $fileName = time() . '_' . $cleanName;
            $filePath = $file->storeAs('fotos', $fileName, 'public');
            $data['file'] = $filePath;
            $data['file_path'] = $filePath;
        }

        $foto->update($data);

        return redirect()->route('fotos.index')->with('success', 'Photo updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $foto = Foto::findOrFail($id);
        
        // Delete file from storage
        if ($foto->file) {
            Storage::disk('public')->delete($foto->file);
        }
        
        $foto->delete();

        return redirect()->route('fotos.index')->with('success', 'Photo deleted successfully!');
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
}
