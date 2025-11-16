<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        if (!Schema::hasTable('admin_notifications')) {
            $notifications = collect([]);
            return view('admin.notifications.index', [
                'notifications' => new \Illuminate\Pagination\LengthAwarePaginator($notifications, 0, 15, 1, [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ])
            ])->with('error', 'Admin notifications are not set up yet. Please run migrations.');
        }

        $notifications = AdminNotification::orderBy('created_at', 'desc')->paginate(15);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = AdminNotification::findOrFail($id);
        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }

        $userName = $notification->meta['user_name'] ?? null;
        $userEmail = $notification->meta['user_email'] ?? null;
        $contentId = $notification->meta['content_id'] ?? null;
        $contentType = $notification->meta['content_type'] ?? null;

        return view('admin.notifications.show', compact('notification', 'userName', 'userEmail', 'contentId', 'contentType'));
    }

    public function destroy($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', 'Notification deleted.');
    }

    public function markAllRead()
    {
        if (Schema::hasTable('admin_notifications')) {
            AdminNotification::whereNull('read_at')->update(['read_at' => now()]);
        }
        return back()->with('success', 'All admin notifications marked as read.');
    }
}


