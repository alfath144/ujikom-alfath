<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\Foto;
use App\Models\Gallery;
use App\Models\UserLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CommentController extends Controller
{
    /**
     * Resolve current authenticated actor to users.id consistently
     */
    private function getCurrentUserId()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        }
        if (Auth::guard('petugas')->check()) {
            $petugas = Auth::guard('petugas')->user();
            // Map to users by email to keep a single identity
            $user = \App\Models\User::where('email', $petugas->email)->first();
            return $user ? $user->id : null;
        }
        return null;
    }
    /**
     * Get comments for a specific post
     */
    public function getComments($type, $id)
    {
        try {
            $withRelations = ['user', 'replies.user'];

            $query = Komentar::with($withRelations)
                ->whereNotNull('created_at')
                ->whereNull('parent_id')
                ->orderBy('created_at', 'desc');

            if ($type === 'foto') {
                $query->where('foto_id', $id)->whereNull('gallery_id');
            } elseif ($type === 'gallery') {
                $query->where('gallery_id', $id)->whereNull('foto_id');
            } else {
                return response()->json(['error' => 'Invalid type'], 400);
            }

            // Get current user for like status
            $currentUserId = $this->getCurrentUserId();
            
            $comments = $query->get()->map(function ($comment) use ($currentUserId) {
                $user = $comment->user; // could be null if user deleted
                $userName = $user ? ($user->nama ?? $user->name ?? ('User #'.$comment->user_id)) : ('User #'.$comment->user_id);
                
                // Check if current user liked this comment
                $isLiked = $currentUserId ? UserLike::where('user_id', $currentUserId)
                    ->where('target_type', 'comment')
                    ->where('target_id', $comment->id)
                    ->exists() : false;
                
                return [
                    'id' => $comment->id,
                    'komentar' => $comment->isi,
                    'user' => [
                        'id' => $user ? $user->id : $comment->user_id,
                        'name' => $userName
                    ],
                    'created_at' => $comment->created_at ? $comment->created_at->diffForHumans() : 'Unknown',
                    'likes_count' => UserLike::where('target_type', 'comment')->where('target_id', $comment->id)->count(),
                    'is_liked' => $isLiked,
                    'replies' => $comment->replies->map(function ($reply) use ($currentUserId) {
                        $rUser = $reply->user;
                        $rUserName = $rUser ? ($rUser->nama ?? $rUser->name ?? ('User #'.$reply->user_id)) : ('User #'.$reply->user_id);
                        
                        // Check if current user liked this reply
                        $isReplyLiked = $currentUserId ? UserLike::where('user_id', $currentUserId)
                            ->where('target_type', 'comment')
                            ->where('target_id', $reply->id)
                            ->exists() : false;
                            
                        return [
                            'id' => $reply->id,
                            'komentar' => $reply->isi,
                            'user' => [
                                'id' => $rUser ? $rUser->id : $reply->user_id,
                                'name' => $rUserName
                            ],
                            'created_at' => $reply->created_at ? $reply->created_at->diffForHumans() : 'Unknown',
                            'likes_count' => UserLike::where('target_type', 'comment')->where('target_id', $reply->id)->count(),
                            'is_liked' => $isReplyLiked,
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'comments' => $comments
            ]);

        } catch (\Exception $e) {
            \Log::error('getComments failed', [
                'type' => $type ?? null,
                'id' => $id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a new comment
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                // Terima teks dari 'komentar' (form utama) atau 'reply' (form balasan)
                'komentar' => 'required_without:reply|string|nullable|max:1000',
                'reply' => 'required_without:komentar|string|nullable|max:1000',
                'post_id' => 'required|integer',
                'post_type' => 'required|in:foto,gallery',
                'parent_id' => 'nullable|integer'
            ]);

            // Check authentication (resolve to users.id)
            $userId = $this->getCurrentUserId();
            if (!$userId) {
                // For testing/dev fallback: use first user if available
                $first = \App\Models\User::first();
                if (!$first) {
                    return response()->json(['error' => 'Unauthorized'], 401);
                }
                $userId = $first->id;
            }

            // Verify post exists
            if ($request->post_type === 'foto') {
                $post = Foto::find($request->post_id);
                if (!$post) {
                    return response()->json(['error' => 'Photo not found'], 404);
                }
            } else {
                $post = Gallery::find($request->post_id);
                if (!$post) {
                    return response()->json(['error' => 'Gallery not found'], 404);
                }
            }

            // Create comment
            $commentText = $request->komentar ?? $request->reply;

            $commentData = [
                'isi' => $commentText,
                'user_id' => $userId
            ];

            if ($request->post_type === 'foto') {
                $commentData['foto_id'] = $request->post_id;
                $commentData['gallery_id'] = null;
            } else {
                $commentData['gallery_id'] = $request->post_id;
                $commentData['foto_id'] = null;
            }

            // Parent (reply) if provided and column exists
            $hasParentColumn = Schema::hasColumn('komentar', 'parent_id');
            if ($hasParentColumn && $request->filled('parent_id')) {
                $commentData['parent_id'] = $request->parent_id;
            }

            $comment = Komentar::create($commentData);

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'comment' => $comment
            ]);

        } catch (\Exception $e) {
            \Log::error('store comment failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Like/Unlike a comment
     */
    public function like(Request $request)
    {
        try {
            $request->validate([
                'comment_id' => 'required|integer'
            ]);

            // Check authentication (resolve to users.id)
            $userId = $this->getCurrentUserId();
            if (!$userId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Implement comment likes using new user_likes table
            $comment = Komentar::findOrFail($request->comment_id);
            $existing = UserLike::where('user_id', $userId)
                ->where('target_type', 'comment')
                ->where('target_id', $comment->id)
                ->first();

            $liked = false;
            if ($existing) {
                $existing->delete();
                $liked = false;
            } else {
                UserLike::create([
                    'user_id' => $userId,
                    'target_type' => 'comment',
                    'target_id' => $comment->id,
                ]);
                $liked = true;
            }

            $likesCount = UserLike::where('target_type', 'comment')
                ->where('target_id', $comment->id)
                ->count();

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $likesCount,
            ]);

        } catch (\Exception $e) {
            \Log::error('like comment failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Report a comment
     */
    public function report(Request $request)
    {
        try {
            $request->validate([
                'comment_id' => 'required|integer',
                'reason' => 'required|string|max:100',
                'details' => 'nullable|string|max:1000'
            ]);

            // Check authentication (resolve to users.id)
            $userId = $this->getCurrentUserId();
            if (!$userId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Save report (idempotent by user+reason)
            $report = \App\Models\Report::firstOrCreate(
                [
                    'comment_id' => $request->comment_id,
                    'reporter_user_id' => $userId,
                    'reason' => $request->reason,
                ],
                [
                    'details' => $request->details,
                    'status' => 'pending',
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Report dikirim, akan diperiksa admin',
                'report_id' => $report->id,
            ]);

        } catch (\Exception $e) {
            \Log::error('report comment failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
