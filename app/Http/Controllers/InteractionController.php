<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Gallery;
use App\Models\Like;
use App\Models\Share;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteractionController extends Controller
{
    /**
     * Get current user from either petugas or web guard
     * Ensures consistency across all roles by using the same user identification
     */
    private function getCurrentUser()
    {
        // Check petugas guard first (for admin/super admin)
        if (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            
            // Always try to find corresponding user by email for consistency
            $user = \App\Models\User::where('email', $petugas->email)->first();
            if ($user) {
                \Log::info("Found user for petugas: {$petugas->email} -> User ID: {$user->id}");
                return $user;
            }
            
            // If no user found, create a user record for the petugas
            // This ensures interactions are consistent across roles
            $user = \App\Models\User::create([
                'name' => $petugas->nama ?? $petugas->name ?? 'Admin',
                'email' => $petugas->email,
                'password' => bcrypt('dummy_password'), // Dummy password since petugas has separate auth
                'email_verified_at' => now(),
            ]);
            
            \Log::info("Created user record for petugas: {$petugas->email} -> User ID: {$user->id}");
            return $user;
        }
        
        // Check web guard (for regular users)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            \Log::info("Found web user: {$user->email} -> User ID: {$user->id}");
            return $user;
        }
        
        \Log::warning('No authenticated user found in any guard');
        return null;
    }

    /**
     * Get model class for content type
     */
    private function getModelForType($type)
    {
        switch ($type) {
            case 'foto':
            case 'photo':
                return Foto::class;
            case 'gallery':
                return Gallery::class;
            case 'content':
                // For content type, we need to determine the actual model based on content type
                // This will be handled in the calling method by checking the content type
                return \App\Models\Content::class;
            default:
                throw new \InvalidArgumentException("Invalid content type: {$type}");
        }
    }

    /**
     * Get the correct model and ID for content interactions
     */
    private function getContentModelAndId($type, $id)
    {
        if ($type === 'content') {
            $content = \App\Models\Content::findOrFail($id);
            
            // For content type, we'll use the content ID directly
            // but we need to ensure the interactions are stored correctly
            if ($content->type === 'photo') {
                // Use Content model but with proper type mapping
                return [\App\Models\Content::class, $content->id];
            } elseif ($content->type === 'gallery') {
                // Use Content model but with proper type mapping
                return [\App\Models\Content::class, $content->id];
            } else {
                throw new \InvalidArgumentException("Unknown content type: {$content->type}");
            }
        }
        
        // For other types, use the original mapping
        $model = $this->getModelForType($type);
        return [$model, $id];
    }

    /**
     * Toggle like for foto, gallery, or content
     */
    public function toggleLike(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:foto,gallery,photo,content',
                'id' => 'required|integer'
            ]);

            $user = $this->getCurrentUser();
            if (!$user) {
                \Log::warning('Interaction toggleLike: No authenticated user found');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Determine model based on type
            [$model, $actualId] = $this->getContentModelAndId($request->type, $request->id);
            $item = $model::findOrFail($actualId);

            $existingLike = Like::where('user_id', $user->id)
                ->where('likeable_id', $actualId)
                ->where('likeable_type', $model)
                ->first();

            if ($existingLike) {
                $existingLike->delete();
                $liked = false;
            } else {
                Like::create([
                    'user_id' => $user->id,
                    'likeable_id' => $actualId,
                    'likeable_type' => $model
                ]);
                $liked = true;
            }

            $likesCount = Like::where('likeable_type', $model)
                ->where('likeable_id', $actualId)
                ->count();

            \Log::info("Like toggled: User {$user->id} " . ($liked ? 'liked' : 'unliked') . " {$request->type} {$request->id}");

            return response()->json([
                'liked' => $liked,
                'likes_count' => $likesCount,
                'success' => true
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in toggleLike: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while processing your request'], 500);
        }
    }

    /**
     * Add share for foto, gallery, or content
     */
    public function addShare(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:foto,gallery,photo,content',
                'id' => 'required|integer',
                'platform' => 'nullable|string|max:50'
            ]);

            $user = $this->getCurrentUser();
            if (!$user) {
                \Log::warning('Interaction addShare: No authenticated user found');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Determine model based on type
            [$model, $actualId] = $this->getContentModelAndId($request->type, $request->id);
            $item = $model::findOrFail($actualId);

            try {
                Share::create([
                    'user_id' => $user->id,
                    'shareable_id' => $actualId,
                    'shareable_type' => $model,
                    'platform' => $request->platform ?? 'general'
                ]);
            } catch (\Exception $e) {
                // If shares table doesn't exist, just return success
                \Log::warning('Shares table not found, returning mock success');
                return response()->json([
                    'shared' => true,
                    'shares_count' => 0,
                    'success' => true
                ]);
            }

            $sharesCount = Share::where('shareable_type', $model)
                ->where('shareable_id', $actualId)
                ->count();

            \Log::info("Content shared: User {$user->id} shared {$request->type} {$request->id}");

            return response()->json([
                'shared' => true,
                'shares_count' => $sharesCount,
                'success' => true
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in addShare: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while sharing'], 500);
        }
    }

    /**
     * Toggle bookmark for foto, gallery, or content
     */
    public function toggleBookmark(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:foto,gallery,photo,content',
                'id' => 'required|integer'
            ]);

            $user = $this->getCurrentUser();
            if (!$user) {
                \Log::warning('Interaction toggleBookmark: No authenticated user found');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Determine model based on type
            [$model, $actualId] = $this->getContentModelAndId($request->type, $request->id);
            $item = $model::findOrFail($actualId);

            $existingBookmark = Bookmark::where('user_id', $user->id)
                ->where('bookmarkable_id', $actualId)
                ->where('bookmarkable_type', $model)
                ->first();

            if ($existingBookmark) {
                $existingBookmark->delete();
                $bookmarked = false;
            } else {
                Bookmark::create([
                    'user_id' => $user->id,
                    'bookmarkable_id' => $actualId,
                    'bookmarkable_type' => $model
                ]);
                $bookmarked = true;
            }

            $bookmarksCount = Bookmark::where('bookmarkable_type', $model)
                ->where('bookmarkable_id', $actualId)
                ->count();

            \Log::info("Bookmark toggled: User {$user->id} " . ($bookmarked ? 'bookmarked' : 'unbookmarked') . " {$request->type} {$request->id}");

            return response()->json([
                'bookmarked' => $bookmarked,
                'bookmarks_count' => $bookmarksCount,
                'success' => true
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in toggleBookmark: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred while processing your request'], 500);
        }
    }

    /**
     * Get interaction counts for foto, gallery, or content
     */
    public function getInteractionCounts(Request $request)
    {
        $request->validate([
            'type' => 'required|in:foto,gallery,photo,content',
            'id' => 'required|integer'
        ]);

        // Determine model based on type
        $model = $this->getModelForType($request->type);
        $item = $model::findOrFail($request->id);

        $user = $this->getCurrentUser();
        $isLiked = $user ? $item->isLikedBy($user->id) : false;
        $isBookmarked = $user ? $item->isBookmarkedBy($user->id) : false;

        return response()->json([
            'likes_count' => $item->likes()->count(),
            'shares_count' => $item->shares()->count(),
            'bookmarks_count' => $item->bookmarks()->count(),
            'is_liked' => $isLiked,
            'is_bookmarked' => $isBookmarked
        ]);
    }

    /**
     * Check user interactions for foto, gallery, or content
     */
    public function checkUserInteractions(Request $request)
    {
        $request->validate([
            'type' => 'required|in:foto,gallery,photo,content',
            'id' => 'required|integer'
        ]);

        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Determine model based on type
        [$model, $actualId] = $this->getContentModelAndId($request->type, $request->id);

        // Check interactions directly from database for consistency
        $liked = Like::where('user_id', $user->id)
            ->where('likeable_type', $model)
            ->where('likeable_id', $actualId)
            ->exists();
            
        $bookmarked = Bookmark::where('user_id', $user->id)
            ->where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $actualId)
            ->exists();

        // Get counts directly from database
        $likesCount = Like::where('likeable_type', $model)
            ->where('likeable_id', $actualId)
            ->count();
            
        $bookmarksCount = Bookmark::where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $actualId)
            ->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'bookmarked' => $bookmarked,
            'likes_count' => $likesCount,
            'bookmarks_count' => $bookmarksCount
        ]);
    }

    /**
     * Check user interactions for multiple content items (batch)
     */
    public function checkBatchUserInteractions(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.type' => 'required|in:foto,gallery,photo,content',
            'items.*.id' => 'required|integer',
        ]);

        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $results = [];
        
        // Group items by type for batch processing
        $itemsByType = [];
        foreach ($request->items as $item) {
            $itemsByType[$item['type']][] = $item['id'];
        }

        // Process each type
        foreach ($itemsByType as $type => $ids) {
            $model = $this->getModelForType($type);
            
            // Batch load user interactions for this type
            $userLikes = Like::where('user_id', $user->id)
                ->where('likeable_type', $model)
                ->whereIn('likeable_id', $ids)
                ->pluck('likeable_id')
                ->toArray();
                
            $userBookmarks = Bookmark::where('user_id', $user->id)
                ->where('bookmarkable_type', $model)
                ->whereIn('bookmarkable_id', $ids)
                ->pluck('bookmarkable_id')
                ->toArray();
            
            // Build results for this type
            foreach ($ids as $id) {
                $results[] = [
                    'type' => $type,
                    'id' => $id,
                    'liked' => in_array($id, $userLikes),
                    'bookmarked' => in_array($id, $userBookmarks),
                ];
            }
        }
        
        return response()->json([
            'success' => true,
            'interactions' => $results,
        ]);
    }
}