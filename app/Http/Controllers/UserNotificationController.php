<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Petugas;
use App\Models\User;

class UserNotificationController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        if (!Schema::hasTable('notifications')) {
            $notifications = collect([]);
            return view('user.notifications.index', [
                'notifications' => new \Illuminate\Pagination\LengthAwarePaginator($notifications, 0, 15, 1, [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ])
            ])->with('error', 'Notifications are not set up yet. Please run migrations.');
        }

        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('user.notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        $user = Auth::guard('web')->user();
        if (Schema::hasTable('notifications')) {
            Notification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }
        return back()->with('success', 'All notifications marked as read.');
    }

    public function show($id)
    {
        $user = Auth::guard('web')->user();
        if (!Schema::hasTable('notifications')) {
            abort(404);
        }

        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }

        $adminName = null;
        $adminEmail = null;
        $adminId = $notification->meta['admin_id'] ?? null;
        if ($adminId) {
            $petugas = Petugas::find($adminId);
            if ($petugas) {
                $adminName = $petugas->nama ?? ($petugas->name ?? null);
                $adminEmail = $petugas->email ?? null;
            } else {
                $adminUser = User::find($adminId);
                if ($adminUser) {
                    $adminName = $adminUser->nama ?? ($adminUser->name ?? null);
                    $adminEmail = $adminUser->email ?? null;
                }
            }
        }

        return view('user.notifications.show', [
            'notification' => $notification,
            'adminName' => $adminName,
            'adminEmail' => $adminEmail,
        ]);
    }

    public function destroy($id)
    {
        $user = Auth::guard('web')->user();
        if (!Schema::hasTable('notifications')) {
            return redirect()->route('user.notifications.index')
                ->with('error', 'Notifications are not set up.');
        }

        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        $notification->delete();

        return redirect()->route('user.notifications.index')
            ->with('success', 'Notification deleted.');
    }
}


