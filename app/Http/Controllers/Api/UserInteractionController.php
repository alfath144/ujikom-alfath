<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserLike;
use App\Models\UserBookmark;
use App\Models\UserShare;
use App\Models\Gallery;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserInteractionController extends Controller
{
    /**
     * Toggle like for gallery or comment
     */
    public function toggleLike(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'target_type' => 'required|in:gallery,comment',
            'target_id' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id();
        $targetType = $request->target_type;
        $targetId = $request->target_id;

        try {
            // Verify target exists
            if ($targetType === 'gallery') {
                $target = Gallery::findOrFail($targetId);
            } elseif ($targetType === 'comment') {
                $target = Komentar::findOrFail($targetId);
            }

            DB::beginTransaction();

            // Check if like exists
            $existingLike = UserLike::byUser($userId)
                                  ->byTarget($targetType, $targetId)
                                  ->first();

            if ($existingLike) {
                // Unlike - remove the like
                $existingLike->delete();
                $action = 'unliked';
            } else {
                // Like - create new like
                UserLike::create([
                    'user_id' => $userId,
                    'target_type' => $targetType,
                    'target_id' => $targetId
                ]);
                $action = 'liked';
            }

            // Get updated count
            $likesCount = UserLike::byTarget($targetType, $targetId)->count();

            DB::commit();

            return response()->json([
                'success' => true,
                'action' => $action,
                'likes_count' => $likesCount,
                'target_type' => $targetType,
                'target_id' => $targetId
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Toggle like failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle like'
            ], 500);
        }
    }

    /**
     * Toggle bookmark for gallery
     */
    public function toggleBookmark(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'gallery_id' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id();
        $galleryId = $request->gallery_id;

        try {
            // Verify gallery exists
            $gallery = Gallery::findOrFail($galleryId);

            DB::beginTransaction();

            // Check if bookmark exists
            $existingBookmark = UserBookmark::byUser($userId)
                                          ->byGallery($galleryId)
                                          ->first();

            if ($existingBookmark) {
                // Unbookmark - remove the bookmark
                $existingBookmark->delete();
                $action = 'unbookmarked';
            } else {
                // Bookmark - create new bookmark
                UserBookmark::create([
                    'user_id' => $userId,
                    'gallery_id' => $galleryId
                ]);
                $action = 'bookmarked';
            }

            // Get updated count
            $bookmarksCount = UserBookmark::byGallery($galleryId)->count();

            DB::commit();

            return response()->json([
                'success' => true,
                'action' => $action,
                'bookmarks_count' => $bookmarksCount,
                'gallery_id' => $galleryId
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Toggle bookmark failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle bookmark'
            ], 500);
        }
    }

    /**
     * Get like/bookmark status for current user
     */
    public function getStatus(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $targets = $request->input('targets', []);
        
        if (!is_array($targets) || empty($targets)) {
            return response()->json([
                'success' => false,
                'message' => 'No targets specified'
            ], 422);
        }

        try {
            $status = [];

            foreach ($targets as $target) {
                if (strpos($target, ':') === false) continue;
                
                [$type, $id] = explode(':', $target, 2);
                
                if ($type === 'gallery') {
                    $isLiked = UserLike::byUser($userId)->byTarget('gallery', $id)->exists();
                    $isBookmarked = UserBookmark::byUser($userId)->byGallery($id)->exists();
                    
                    $status[$target] = [
                        'liked' => $isLiked,
                        'bookmarked' => $isBookmarked
                    ];
                } elseif ($type === 'comment') {
                    $isLiked = UserLike::byUser($userId)->byTarget('comment', $id)->exists();
                    
                    $status[$target] = [
                        'liked' => $isLiked
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'status' => $status
            ]);

        } catch (\Exception $e) {
            \Log::error('Get status failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to get status'
            ], 500);
        }
    }

    /**
     * Track share action
     */
    public function trackShare(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'gallery_id' => 'required|integer|min:1',
            'platform' => 'required|in:copy,whatsapp,facebook,twitter,telegram'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id();
        $galleryId = $request->gallery_id;
        $platform = $request->platform;

        try {
            // Verify gallery exists
            $gallery = Gallery::findOrFail($galleryId);

            DB::beginTransaction();

            // Create share record
            UserShare::create([
                'user_id' => $userId,
                'gallery_id' => $galleryId,
                'platform' => $platform,
                'user_agent' => $request->header('User-Agent'),
                'ip_address' => $request->ip()
            ]);

            // Get updated share count
            $sharesCount = UserShare::byGallery($galleryId)->count();

            DB::commit();

            return response()->json([
                'success' => true,
                'action' => 'shared',
                'platform' => $platform,
                'shares_count' => $sharesCount,
                'gallery_id' => $galleryId
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Track share failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to track share'
            ], 500);
        }
    }

    /**
     * Get gallery counts (likes, bookmarks, comments, shares)
     */
    public function getGalleryCounts($galleryId): JsonResponse
    {
        try {
            $gallery = Gallery::findOrFail($galleryId);

            $likesCount = UserLike::byTarget('gallery', $galleryId)->count();
            $bookmarksCount = UserBookmark::byGallery($galleryId)->count();
            $commentsCount = Komentar::where('gallery_id', $galleryId)->count();
            $sharesCount = UserShare::byGallery($galleryId)->count();

            return response()->json([
                'success' => true,
                'gallery_id' => $galleryId,
                'likes_count' => $likesCount,
                'bookmarks_count' => $bookmarksCount,
                'comments_count' => $commentsCount,
                'shares_count' => $sharesCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Get gallery counts failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to get counts'
            ], 500);
        }
    }
}
