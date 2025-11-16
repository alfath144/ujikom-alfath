<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Like;
use App\Models\Komentar;
use App\Models\Share;
use App\Models\Bookmark;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserFYPController extends Controller
{
    /**
     * Display FYP for regular users
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $content = $this->getRandomContent($filter);
        $content = $this->addInteractionCounts($content);

        return view('user.fyp.index', compact('content', 'filter'));
    }

    /**
     * Get FYP content via API (for AJAX loading)
     */
    public function getContent(Request $request)
    {
        try {
            $filter = $request->get('filter', 'all');
            $content = $this->getRandomContent($filter);
            $content = $this->addInteractionCounts($content);

            return response()->json([
                'success' => true,
                'content' => $content,
                'filter' => $filter
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting FYP content: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to load content'
            ], 500);
        }
    }
    
    /**
     * Get random content based on filter (using Foto & Gallery models - same as admin)
     */
    protected function getRandomContent($filter)
    {
        $content = collect();
        
        // Use Foto model (admin uploads) instead of Content
        if ($filter === 'all' || $filter === 'photos') {
            $photos = \App\Models\Foto::with(['user', 'petugas', 'kategori'])
                ->inRandomOrder()
                ->limit($filter === 'photos' ? 20 : 10)
                ->get()
                ->map(function ($photo) {
                    return [
                        'type' => 'foto',
                        'id' => $photo->id,
                        'data' => $photo,
                        'created_at' => $photo->created_at,
                    ];
                });
            $content = $content->merge($photos);
        }
        
        // Use Gallery model (admin uploads) instead of Content
        if ($filter === 'all' || $filter === 'galleries') {
            $galleries = \App\Models\Gallery::with(['user', 'petugas', 'kategori', 'fotos'])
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
     * Add interaction counts to content (optimized)
     */
    protected function addInteractionCounts($content)
    {
        if ($content->isEmpty()) {
            return $content;
        }

        // Get all content IDs for batch processing
        $photoIds = $content->where('type', 'photo')->pluck('id')->toArray();
        $galleryIds = $content->where('type', 'gallery')->pluck('id')->toArray();
        
        // Batch load interaction counts
        $photoLikes = $this->getBatchInteractionCounts('photo', $photoIds, 'likes');
        $photoBookmarks = $this->getBatchInteractionCounts('photo', $photoIds, 'bookmarks');
        $photoShares = $this->getBatchInteractionCounts('photo', $photoIds, 'shares');
        $photoComments = $this->getBatchCommentsCount('photo', $photoIds);
        
        $galleryLikes = $this->getBatchInteractionCounts('gallery', $galleryIds, 'likes');
        $galleryBookmarks = $this->getBatchInteractionCounts('gallery', $galleryIds, 'bookmarks');
        $galleryShares = $this->getBatchInteractionCounts('gallery', $galleryIds, 'shares');
        $galleryComments = $this->getBatchCommentsCount('gallery', $galleryIds);

        // User-specific interactions (liked/bookmarked)
        $userId = Auth::guard('web')->id();
        $userLikes = [];
        $userBookmarks = [];
        if ($userId) {
            $allIds = $content->pluck('id')->toArray();
            $userLikes = Like::where('user_id', $userId)
                ->where('likeable_type', Content::class)
                ->whereIn('likeable_id', $allIds)
                ->pluck('likeable_id')
                ->toArray();
            $userBookmarks = Bookmark::where('user_id', $userId)
                ->where('bookmarkable_type', Content::class)
                ->whereIn('bookmarkable_id', $allIds)
                ->pluck('bookmarkable_id')
                ->toArray();
        }

        return $content->map(function ($item) use ($photoLikes, $photoBookmarks, $photoShares, $photoComments, $galleryLikes, $galleryBookmarks, $galleryShares, $galleryComments, $userLikes, $userBookmarks) {
            $id = $item['id'];
            
            if ($item['type'] === 'photo') {
                $item['interactions'] = [
                    'likes' => $photoLikes[$id] ?? 0,
                    'bookmarks' => $photoBookmarks[$id] ?? 0,
                    'shares' => $photoShares[$id] ?? 0,
                    'comments' => $photoComments[$id] ?? 0,
                    'user_liked' => in_array($id, $userLikes),
                    'user_bookmarked' => in_array($id, $userBookmarks),
                ];
            } else {
                $item['interactions'] = [
                    'likes' => $galleryLikes[$id] ?? 0,
                    'bookmarks' => $galleryBookmarks[$id] ?? 0,
                    'shares' => $galleryShares[$id] ?? 0,
                    'comments' => $galleryComments[$id] ?? 0,
                    'user_liked' => in_array($id, $userLikes),
                    'user_bookmarked' => in_array($id, $userBookmarks),
                ];
            }
            
            return $item;
        });
    }
    
    /**
     * Get batch interaction counts for multiple content items
     */
    protected function getBatchInteractionCounts($type, $ids, $interactionType)
    {
        if (empty($ids)) {
            return [];
        }

        $model = Content::class;
        $results = [];

        switch ($interactionType) {
            case 'likes':
                $counts = Like::where('likeable_type', $model)
                    ->whereIn('likeable_id', $ids)
                    ->selectRaw('likeable_id, COUNT(*) as count')
                    ->groupBy('likeable_id')
                    ->pluck('count', 'likeable_id');
                break;
            case 'bookmarks':
                $counts = Bookmark::where('bookmarkable_type', $model)
                    ->whereIn('bookmarkable_id', $ids)
                    ->selectRaw('bookmarkable_id, COUNT(*) as count')
                    ->groupBy('bookmarkable_id')
                    ->pluck('count', 'bookmarkable_id');
                break;
            case 'shares':
                $counts = Share::where('shareable_type', $model)
                    ->whereIn('shareable_id', $ids)
                    ->selectRaw('shareable_id, COUNT(*) as count')
                    ->groupBy('shareable_id')
                    ->pluck('count', 'shareable_id');
                break;
            default:
                return [];
        }

        // Initialize all IDs with 0 count
        foreach ($ids as $id) {
            $results[$id] = $counts[$id] ?? 0;
        }

        return $results;
    }

    /**
     * Get batch comments count for multiple content items
     */
    protected function getBatchCommentsCount($type, $ids)
    {
        if (empty($ids)) {
            return [];
        }

        $results = [];

        if ($type === 'photo') {
            $counts = Komentar::whereIn('foto_id', $ids)
                ->selectRaw('foto_id, COUNT(*) as count')
                ->groupBy('foto_id')
                ->pluck('count', 'foto_id');
        } elseif ($type === 'gallery') {
            $counts = Komentar::whereIn('gallery_id', $ids)
                ->selectRaw('gallery_id, COUNT(*) as count')
                ->groupBy('gallery_id')
                ->pluck('count', 'gallery_id');
        } else {
            return [];
        }

        // Initialize all IDs with 0 count
        foreach ($ids as $id) {
            $results[$id] = $counts[$id] ?? 0;
        }

        return $results;
    }

    /**
     * Get interaction counts for a specific content (legacy method)
     */
    protected function getInteractionCounts($type, $id)
    {
        $model = Content::class;
        
        return [
            'likes' => Like::where('likeable_type', $model)
                ->where('likeable_id', $id)
                ->count(),
            'comments' => $this->getCommentsCount($type, $id),
            'shares' => Share::where('shareable_type', $model)
                ->where('shareable_id', $id)
                ->count(),
            'bookmarks' => Bookmark::where('bookmarkable_type', $model)
                ->where('bookmarkable_id', $id)
                ->count(),
        ];
    }
    
    /**
     * Get comments count for content (using foreign key relationship)
     */
    protected function getCommentsCount($type, $id)
    {
        if ($type === 'photo') {
            return Komentar::where('foto_id', $id)->count();
        } elseif ($type === 'gallery') {
            return Komentar::where('gallery_id', $id)->count();
        }
        
        return 0;
    }
    
    /**
     * Toggle like for content (user)
     */
    public function toggleLike(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = Content::class;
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
     * Toggle bookmark for content (user)
     */
    public function toggleBookmark(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = Content::class;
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
     * Share content (user)
     */
    public function share(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = Content::class;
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
            'message' => 'Content shared successfully',
            'shares_count' => $sharesCount,
        ]);
    }
    
    /**
     * Report content (user)
     */
    public function report(Request $request)
    {
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
        ]);
        
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $model = Content::class;
        
        // Check if user already reported this content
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
     * Check if user has liked/bookmarked content (user)
     */
    public function checkUserInteractions(Request $request)
    {
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $request->validate([
            'type' => 'required|in:photo,gallery',
            'id' => 'required|integer',
        ]);
        
        $model = Content::class;
        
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

    /**
     * Check user interactions for multiple content items (batch)
     */
    public function checkBatchUserInteractions(Request $request)
    {
        $userId = Auth::guard('web')->id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $request->validate([
            'items' => 'required|array',
            'items.*.type' => 'required|in:photo,gallery',
            'items.*.id' => 'required|integer',
        ]);
        
        $model = Content::class;
        $results = [];
        
        // Get all IDs for batch processing
        $allIds = collect($request->items)->pluck('id')->toArray();
        
        // Batch load user interactions
        $userLikes = Like::where('user_id', $userId)
            ->where('likeable_type', $model)
            ->whereIn('likeable_id', $allIds)
            ->pluck('likeable_id')
            ->toArray();
            
        $userBookmarks = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', $model)
            ->whereIn('bookmarkable_id', $allIds)
            ->pluck('bookmarkable_id')
            ->toArray();
        
        // Build results
        foreach ($request->items as $item) {
            $results[] = [
                'type' => $item['type'],
                'id' => $item['id'],
                'liked' => in_array($item['id'], $userLikes),
                'bookmarked' => in_array($item['id'], $userBookmarks),
            ];
        }
        
        return response()->json([
            'success' => true,
            'interactions' => $results,
        ]);
    }
}
