<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Foto;
use App\Models\Gallery;
use App\Models\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class AdminSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Content::with(['user', 'approver']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        // Search by title or user name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('nama', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(Content $content)
    {
        $content->load(['user', 'approver']);
        return view('admin.submissions.show', compact('content'));
    }

    public function approve(Content $content)
    {
        $adminId = Auth::guard('petugas')->id() ?: Auth::guard('web')->id();
        if (!$adminId) {
            return redirect()->route('login')->with('error', 'Please login as admin to approve content.');
        }

        DB::transaction(function () use ($content, $adminId) {
            // Publish to main tables so it appears across the app
            if ($content->type === 'photo') {
                Foto::create([
                    'judul' => $content->title,
                    'deskripsi' => $content->description,
                    'file_path' => $content->file_path,
                    'kategori_id' => $content->kategori_id,
                    'user_id' => $content->user_id,
                ]);
            } elseif ($content->type === 'gallery') {
                $gallery = Gallery::create([
                    'nama' => $content->title,
                    'deskripsi' => $content->description,
                    'cover_image' => $content->cover_image,
                    'kategori_id' => $content->kategori_id,
                    'user_id' => $content->user_id,
                ]);

                if (is_array($content->gallery_files)) {
                    foreach ($content->gallery_files as $file) {
                        Foto::create([
                            'judul' => $content->title,
                            'deskripsi' => $content->description,
                            'file_path' => $file,
                            'kategori_id' => $content->kategori_id,
                            'user_id' => $content->user_id,
                            'gallery_id' => $gallery->id,
                        ]);
                    }
                }
            }

            // Mark as approved/published
            $content->approve($adminId);
        });

        // Ensure storage is linked/synced so images are publicly accessible
        try {
            // Try Laravel's standard storage link if not present
            if (!is_dir(public_path('storage'))) {
                @Artisan::call('storage:link');
            }
        } catch (\Throwable $e) {
            // ignore
        }

        // Notify user after transaction commit (only if notifications table exists)
        if (Schema::hasTable('notifications')) {
            try {
                Notification::create([
                    'user_id' => $content->user_id,
                    'title' => 'Your ' . $content->type . ' was approved',
                    'message' => 'An admin approved your ' . $content->type . ': ' . $content->title . '.',
                    'type' => 'approval',
                    'meta' => [
                        'content_id' => $content->id,
                        'content_type' => $content->type,
                        'admin_id' => $adminId,
                    ],
                ]);
            } catch (\Throwable $e) {
                // ignore notification failure
            }
        }

        return redirect()->route('admin.submissions.index')->with('success', 'Content approved successfully!');
    }

    public function reject(Request $request, Content $content)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $adminId = Auth::guard('petugas')->id() ?: Auth::guard('web')->id();
        if (!$adminId) {
            return redirect()->route('login')->with('error', 'Please login as admin to reject content.');
        }
        
        $content->reject($request->rejection_reason, $adminId);

        // Notify user (only if notifications table exists)
        if (Schema::hasTable('notifications')) {
            try {
                Notification::create([
                    'user_id' => $content->user_id,
                    'title' => 'Your ' . $content->type . ' was rejected',
                    'message' => 'An admin rejected your ' . $content->type . ': ' . $content->title . "\nReason: " . $request->rejection_reason,
                    'type' => 'rejection',
                    'meta' => [
                        'content_id' => $content->id,
                        'content_type' => $content->type,
                        'admin_id' => $adminId,
                    ],
                ]);
            } catch (\Throwable $e) {
                // ignore notification failure
            }
        }

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Content rejected successfully!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'content_ids' => 'required|array',
            'content_ids.*' => 'exists:contents,id'
        ]);

        $adminId = Auth::guard('petugas')->id() ?: Auth::guard('web')->id();
        if (!$adminId) {
            return redirect()->route('login')->with('error', 'Please login as admin to perform bulk actions.');
        }
        $contentIds = $request->content_ids;

        switch ($request->action) {
            case 'approve':
                // Publish each content similar to single approve flow
                $contents = Content::whereIn('id', $contentIds)->get();
                foreach ($contents as $content) {
                    DB::transaction(function () use ($content, $adminId) {
                        if ($content->type === 'photo') {
                            Foto::create([
                                'judul' => $content->title,
                                'deskripsi' => $content->description,
                                'file_path' => $content->file_path,
                                'kategori_id' => $content->kategori_id,
                                'user_id' => $content->user_id,
                            ]);
                        } elseif ($content->type === 'gallery') {
                            $gallery = Gallery::create([
                                'nama' => $content->title,
                                'deskripsi' => $content->description,
                                'cover_image' => $content->cover_image,
                                'kategori_id' => $content->kategori_id,
                                'user_id' => $content->user_id,
                            ]);

                            if (is_array($content->gallery_files)) {
                                foreach ($content->gallery_files as $file) {
                                    Foto::create([
                                        'judul' => $content->title,
                                        'deskripsi' => $content->description,
                                        'file_path' => $file,
                                        'kategori_id' => $content->kategori_id,
                                        'user_id' => $content->user_id,
                                        'gallery_id' => $gallery->id,
                                    ]);
                                }
                            }
                        }

                        $content->approve($adminId);
                    });
                }

                // Ensure storage link exists once
                try {
                    if (!is_dir(public_path('storage'))) {
                        @\Artisan::call('storage:link');
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
                // Create notifications for approved contents
                if (Schema::hasTable('notifications')) {
                    try {
                        $approvedContents = Content::whereIn('id', $contentIds)->get(['id', 'user_id', 'title', 'type']);
                        foreach ($approvedContents as $content) {
                            Notification::create([
                                'user_id' => $content->user_id,
                                'title' => 'Your ' . $content->type . ' was approved',
                                'message' => 'An admin approved your ' . $content->type . ': ' . $content->title . '.',
                                'type' => 'approval',
                                'meta' => [
                                    'content_id' => $content->id,
                                    'content_type' => $content->type,
                                    'admin_id' => $adminId,
                                ],
                            ]);
                        }
                    } catch (\Throwable $e) {
                        // ignore notification failure
                    }
                }
                $message = 'Selected contents approved successfully!';
                break;

            case 'reject':
                $request->validate([
                    'rejection_reason' => 'required|string|max:500'
                ]);
                
                Content::whereIn('id', $contentIds)->update([
                    'status' => 'rejected',
                    'approved_by' => $adminId,
                    'approved_at' => now(),
                    'rejection_reason' => $request->rejection_reason
                ]);
                // Create notifications for rejected contents
                if (Schema::hasTable('notifications')) {
                    try {
                        $rejectedContents = Content::whereIn('id', $contentIds)->get(['id', 'user_id', 'title', 'type']);
                        foreach ($rejectedContents as $content) {
                            Notification::create([
                                'user_id' => $content->user_id,
                                'title' => 'Your ' . $content->type . ' was rejected',
                                'message' => 'An admin rejected your ' . $content->type . ': ' . $content->title . "\nReason: " . $request->rejection_reason,
                                'type' => 'rejection',
                                'meta' => [
                                    'content_id' => $content->id,
                                    'content_type' => $content->type,
                                    'admin_id' => $adminId,
                                ],
                            ]);
                        }
                    } catch (\Throwable $e) {
                        // ignore notification failure
                    }
                }
                $message = 'Selected contents rejected successfully!';
                break;

            case 'delete':
                Content::whereIn('id', $contentIds)->delete();
                $message = 'Selected contents deleted successfully!';
                break;
        }

        return redirect()->route('admin.submissions.index')
            ->with('success', $message);
    }

    public function statistics()
    {
        $stats = [
            'total' => Content::count(),
            'pending' => Content::pending()->count(),
            'published' => Content::published()->count(),
            'rejected' => Content::rejected()->count(),
            'photos' => Content::photos()->count(),
            'galleries' => Content::galleries()->count(),
        ];

        return response()->json($stats);
    }
}