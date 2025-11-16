<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Gallery;
use App\Models\Like;
use App\Models\Komentar;
use App\Models\Share;
use App\Models\Bookmark;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FYPController extends Controller
{
    /**
     * Display the FYP (For You Page) for admin
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all'); // all, photos, galleries
        
        // Get random content based on filter
        $content = $this->getRandomContent($filter);
        
        // Get interaction counts for each content
        $content = $this->addInteractionCounts($content);
        
        return view('admin.fyp.index', compact('content', 'filter'));
    }
    
    /**
     * Get random content based on filter
     */
    protected function getRandomContent($filter)
    {
        $content = collect();
        
        if ($filter === 'all' || $filter === 'photos') {
            $photos = Foto::with(['user', 'petugas', 'kategori', 'gallery'])
                ->inRandomOrder()
                ->limit($filter === 'photos' ? 20 : 10)
                ->get()
                ->map(function ($photo) {
                    return [
                        'type' => 'photo',
                        'id' => $photo->id,
                        'data' => $photo,
                        'created_at' => $photo->created_at,
                    ];
                });
            $content = $content->merge($photos);
        }
        
        if ($filter === 'all' || $filter === 'galleries') {
            $galleries = Gallery::with(['user', 'petugas', 'kategori', 'fotos'])
                ->inRandomOrder()
                ->limit($filter === 'galleries' ? 20 : 10)
                ->get()
                ->map(function ($gallery) {
                    return [
                        'type' => 'gallery',
                        'id' => $gallery->id,
                        'data' => $gallery,
                        'created_at' => $gallery->created_at,
                    ];
                });
            $content = $content->merge($galleries);
        }
        
        // Shuffle the combined content
        return $content->shuffle();
    }
    
    /**
     * Add interaction counts to content
     */
    protected function addInteractionCounts($content)
    {
        return $content->map(function ($item) {
            $item['interactions'] = $this->getInteractionCounts($item['type'], $item['id']);
            return $item;
        });
    }
    
    /**
     * Get interaction counts for a specific content
     */
    protected function getInteractionCounts($type, $id)
    {
        $model = $type === 'photo' ? Foto::class : Gallery::class;
        
        return [
            'likes' => Like::where('likeable_type', $model)
                ->where('likeable_id', $id)
                ->count(),
            'comments' => Komentar::where($type === 'photo' ? 'foto_id' : 'gallery_id', $id)
                ->count(),
            'shares' => Share::where('shareable_type', $model)
                ->where('shareable_id', $id)
                ->count(),
            'bookmarks' => Bookmark::where('bookmarkable_type', $model)
                ->where('bookmarkable_id', $id)
                ->count(),
        ];
    }
    
    /**
     * Toggle like for content
     */
    public function toggleLike(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = $request->type === 'photo' ? Foto::class : Gallery::class;
        $content = $model::findOrFail($request->id);
        
        $like = Like::where('user_id', $userId)
            ->where('likeable_type', $model)
            ->where('likeable_id', $request->id)
            ->first();
        
        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $userId,
                'likeable_type' => $model,
                'likeable_id' => $request->id,
            ]);
            $liked = true;
        }
        
        $likesCount = Like::where('likeable_type', $model)
            ->where('likeable_id', $request->id)
            ->count();
        
        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likesCount,
        ]);
    }
    
    /**
     * Toggle bookmark for content
     */
    public function toggleBookmark(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = $request->type === 'photo' ? Foto::class : Gallery::class;
        $content = $model::findOrFail($request->id);
        
        $bookmark = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $request->id)
            ->first();
        
        if ($bookmark) {
            $bookmark->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id' => $userId,
                'bookmarkable_type' => $model,
                'bookmarkable_id' => $request->id,
            ]);
            $bookmarked = true;
        }
        
        $bookmarksCount = Bookmark::where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $request->id)
            ->count();
        
        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
            'bookmarks_count' => $bookmarksCount,
        ]);
    }
    
    /**
     * Share content
     */
    public function share(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = $request->type === 'photo' ? Foto::class : Gallery::class;
        $content = $model::findOrFail($request->id);
        
        Share::create([
            'user_id' => $userId,
            'shareable_type' => $model,
            'shareable_id' => $request->id,
        ]);
        
        $sharesCount = Share::where('shareable_type', $model)
            ->where('shareable_id', $request->id)
            ->count();
        
        return response()->json([
            'success' => true,
            'shares_count' => $sharesCount,
        ]);
    }
    
    /**
     * Report content
     */
    public function report(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
            'reason' => 'required|string|max:500',
            'details' => 'nullable|string|max:1000',
        ]);
        
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = $request->type === 'photo' ? Foto::class : Gallery::class;
        $content = $model::findOrFail($request->id);
        
        // Check if already reported by this user
        $existingReport = Report::where('reporter_user_id', $userId)
            ->where('reportable_type', $model)
            ->where('reportable_id', $request->id)
            ->first();
        
        if ($existingReport) {
            return response()->json(['error' => 'Content already reported'], 400);
        }
        
        Report::create([
            'reporter_user_id' => $userId,
            'reportable_type' => $model,
            'reportable_id' => $request->id,
            'reason' => $request->reason,
            'details' => $request->details,
            'status' => 'pending',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Content reported successfully',
        ]);
    }
    
    /**
     * Get current user ID (check both guards)
     */
    protected function getCurrentUserId()
    {
        if (Auth::guard('petugas')->check()) {
            // For petugas, we need to get the corresponding user_id from users table
            $petugas = Auth::guard('petugas')->user();
            $user = \App\Models\User::where('email', $petugas->email)->first();
            return $user ? $user->id : null;
        } elseif (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        }
        return null;
    }
    
    /**
     * Check if user has liked/bookmarked content
     */
    public function checkUserInteractions(Request $request)
    {
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $model = $request->type === 'photo' ? Foto::class : Gallery::class;
        
        $liked = Like::where('user_id', $userId)
            ->where('likeable_type', $model)
            ->where('likeable_id', $request->id)
            ->exists();
        
        $bookmarked = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $request->id)
            ->exists();
        
        return response()->json([
            'success' => true,
            'liked' => $liked,
            'bookmarked' => $bookmarked,
        ]);
    }
}
