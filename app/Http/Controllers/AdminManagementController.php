<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    /**
     * Check if current user is super admin from either guard
     */
    private function isSuperAdmin()
    {
        // Check which guard is actually authenticated
        if (auth()->guard('petugas')->check()) {
            $petugas = auth()->guard('petugas')->user();
            return $petugas && $petugas->isSuperAdmin();
        } elseif (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            return $user && $user->isSuperAdmin();
        }
        
        return false;
    }
    public function index()
    {
        // Check if user is admin or super admin
        $isAdmin = false;
        $isSuperAdmin = $this->isSuperAdmin();
        
        if (auth()->guard('petugas')->check()) {
            $petugas = auth()->guard('petugas')->user();
            $isAdmin = $petugas && ($petugas->isAdmin() || $petugas->isSuperAdmin());
        } elseif (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            $isAdmin = $user && $user->canAccessAdmin();
        }
        
        if (!$isAdmin) {
            abort(403, 'Unauthorized. Admin access required.');
        }
        
        $pendingUsers = User::where('admin_request_status', 'pending')->get();
        
        // All admins can see admin users list, but only super admin can edit
        $adminUsers = User::whereIn('role', ['super_admin', 'admin'])->get();

        // Default active tab is 'pending' for both admin and super admin
        request()->merge(['tab' => request('tab', 'pending')]);
        return view('admin.management', compact('pendingUsers', 'adminUsers', 'isSuperAdmin'));
    }

    public function approveRequest($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'role' => 'admin',
            'admin_request_status' => 'approved'
        ]);

        return redirect()->back()->with('success', 'User has been approved as admin.');
    }

    public function rejectRequest($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'admin_request_status' => 'rejected'
        ]);

        return redirect()->back()->with('success', 'User request has been rejected.');
    }

    public function show($id)
    {
        // Only super admin can view admin details
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        // Only super admin can update admin details
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Admin has been updated successfully.');
    }

    public function demoteAdmin($id)
    {
        // Only super admin can demote admin
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::findOrFail($id);
        
        if ($user->role === 'super_admin') {
            return redirect()->back()->with('error', 'Cannot demote super admin.');
        }

        $user->update([
            'role' => 'user',
            'admin_request_status' => 'none'
        ]);

        return redirect()->back()->with('success', 'Admin has been demoted to user.');
    }

    public function deleteAdmin($id)
    {
        // Only super admin can delete admin
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        $user = User::findOrFail($id);
        
        if ($user->role === 'super_admin') {
            return redirect()->back()->with('error', 'Cannot delete super admin.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Admin has been deleted successfully.');
    }
}