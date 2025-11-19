<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Foto;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    /**
     * Store a newly created comment for photo
     */
    public function storePhoto(Request $request, $fotoId)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:komentar,id',
        ]);

        $foto = Foto::findOrFail($fotoId);

        // Cek apakah user login sebagai user biasa atau admin
        $userId = null;
        $userType = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
            $userType = 'user';
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
            $userType = 'petugas';
        } else {
            return back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $komentar = Komentar::create([
            'isi' => $request->isi,
            'user_id' => $userId,
            'foto_id' => $fotoId,
            'gallery_id' => null,
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Store a newly created comment for gallery
     */
    public function storeGallery(Request $request, $galleryId)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:komentar,id',
        ]);

        $gallery = Gallery::findOrFail($galleryId);

        // Cek apakah user login sebagai user biasa atau admin
        $userId = null;
        $userType = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
            $userType = 'user';
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
            $userType = 'petugas';
        } else {
            return back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $komentar = Komentar::create([
            'isi' => $request->isi,
            'user_id' => $userId,
            'foto_id' => null,
            'gallery_id' => $galleryId,
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Update the specified comment
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
        ]);

        $komentar = Komentar::findOrFail($id);

        // Cek apakah user yang login adalah pemilik komentar atau admin
        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
        }

        if ($komentar->user_id != $userId && !Auth::guard('petugas')->check()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk mengedit komentar ini.');
        }

        $komentar->update([
            'isi' => $request->isi,
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui!');
    }

    /**
     * Remove the specified comment
     */
    public function destroy($id)
    {
        $komentar = Komentar::findOrFail($id);

        // Cek apakah user yang login adalah pemilik komentar atau admin
        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
        }

        if ($komentar->user_id != $userId && !Auth::guard('petugas')->check()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk menghapus komentar ini.');
        }

        $komentar->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }

    /**
     * Display admin comment management page
     */
    public function adminIndex(Request $request)
    {
        $query = Komentar::with(['user', 'foto', 'gallery', 'parent', 'replies'])->whereNotNull('isi');


        // Filter by status (using simple logic since there's no status field)
        if ($request->filled('status_filter')) {
            if ($request->status_filter === 'active') {
                // Filter for active comments (not reported)
                $query->where(function($q) {
                    $q->where('isi', 'not like', '%spam%')
                      ->where('isi', 'not like', '%hate%')
                      ->where('isi', 'not like', '%abuse%')
                      ->where('isi', 'not like', '%inappropriate%');
                });
            } elseif ($request->status_filter === 'reported') {
                // Filter for reported comments
                $query->where(function($q) {
                    $q->where('isi', 'like', '%spam%')
                      ->orWhere('isi', 'like', '%hate%')
                      ->orWhere('isi', 'like', '%abuse%')
                      ->orWhere('isi', 'like', '%inappropriate%');
                });
            }
        }

        // Filter by specific content
        if ($request->filled('content_type') && $request->filled('content_id')) {
            if ($request->content_type === 'foto') {
                $query->where('foto_id', $request->content_id);
            } elseif ($request->content_type === 'gallery') {
                $query->where('gallery_id', $request->content_id);
            }
        }

        // Filter by user name (use `nama` column from users table)
        if ($request->filled('user_filter')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->user_filter . '%');
            });
        }

        // Filter by type (foto or gallery)
        if ($request->filled('type_filter')) {
            if ($request->type_filter === 'foto') {
                $query->whereNotNull('foto_id')->whereNull('gallery_id');
            } elseif ($request->type_filter === 'gallery') {
                $query->whereNotNull('gallery_id')->whereNull('foto_id');
            }
        }

        // Filter by date
        if ($request->filled('date_filter')) {
            $query->whereNotNull('created_at')->whereDate('created_at', $request->date_filter);
        }

        $komentars = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(20);

        // Get data for dropdowns and modal - same as manage content pages
        $fotos = Foto::with(['user', 'kategori'])->orderBy('created_at', 'desc')->get();
        $galleries = Gallery::with(['user', 'kategori', 'fotos'])->orderBy('created_at', 'desc')->get();


        return view('admin.komentar.index', compact('komentars', 'fotos', 'galleries'));
    }

    /**
     * Store a new comment by admin
     */
    public function adminStore(Request $request)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
            'type' => 'required|in:foto,gallery',
            'target_id' => 'required|integer',
        ]);

        // Get current logged in user (admin)
        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
        } else {
            return back()->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'isi' => $request->isi,
            'user_id' => $userId,
        ];

        if ($request->type === 'foto') {
            $data['foto_id'] = $request->target_id;
            $data['gallery_id'] = null;
        } else {
            $data['gallery_id'] = $request->target_id;
            $data['foto_id'] = null;
        }

        Komentar::create($data);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Delete comment by admin (can delete any comment)
     * Also deletes all replies (cascade delete)
     */
    public function adminDestroy($id)
    {
        try {
            $komentar = Komentar::findOrFail($id);
            
            // Delete all replies first (cascade delete)
            $replies = $komentar->replies;
            foreach ($replies as $reply) {
                // Recursively delete replies of replies if any
                $this->deleteRepliesRecursively($reply);
                $reply->delete();
            }
            
            // Delete the parent comment
            $komentar->delete();

            return back()->with('success', 'Comment and all its replies have been deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete comment: ' . $e->getMessage());
        }
    }
    
    /**
     * Recursively delete all replies
     */
    private function deleteRepliesRecursively($komentar)
    {
        $replies = $komentar->replies;
        foreach ($replies as $reply) {
            $this->deleteRepliesRecursively($reply);
            $reply->delete();
        }
    }

    /**
     * Return replies for a specific parent comment (JSON for admin UI)
     */
    public function adminReplies($id)
    {
        $parent = Komentar::with(['replies.user'])->findOrFail($id);

        $replies = $parent->replies->map(function ($reply) {
            return [
                'id' => $reply->id,
                'komentar' => $reply->isi,
                'user' => $reply->user ? ($reply->user->nama ?? $reply->user->name ?? ('User #'.$reply->user_id)) : ('User #'.$reply->user_id),
                'created_at' => $reply->created_at ? $reply->created_at->format('d/m/Y H:i') : 'N/A',
                'likes_count' => \App\Models\Like::where('likeable_id', $reply->id)
                    ->where('likeable_type', \App\Models\Komentar::class)
                    ->count(),
            ];
        });

        return response()->json(['success' => true, 'replies' => $replies]);
    }

    /**
     * Get parent comment for a specific comment (JSON for admin UI)
     */
    public function adminParent($id)
    {
        $comment = Komentar::with(['parent.user'])->findOrFail($id);
        
        if (!$comment->parent) {
            return response()->json(['success' => false, 'message' => 'No parent comment found']);
        }

        $parent = [
            'id' => $comment->parent->id,
            'komentar' => $comment->parent->isi,
            'user' => $comment->parent->user ? ($comment->parent->user->nama ?? $comment->parent->user->name ?? ('User #'.$comment->parent->user_id)) : ('User #'.$comment->parent->user_id),
            'created_at' => $comment->parent->created_at ? $comment->parent->created_at->format('d/m/Y H:i') : 'N/A',
            'likes_count' => \App\Models\Like::where('likeable_id', $comment->parent->id)
                ->where('likeable_type', \App\Models\Komentar::class)
                ->count(),
        ];

        return response()->json(['success' => true, 'parent' => $parent]);
    }

    /**
     * Display user comment management page
     */
    public function userIndex()
    {
        // Cek apakah user login sebagai user biasa atau admin
        $userId = null;
        if (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        } elseif (Auth::guard('petugas')->check()) {
            $userId = Auth::guard('petugas')->id();
        } else {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $komentars = Komentar::with(['foto', 'gallery'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('user.komentar.index', compact('komentars'));
    }
}
