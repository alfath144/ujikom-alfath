<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Petugas;
use App\Models\Agenda;
use App\Models\InformationSection;
use App\Models\Gallery;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminManagementController extends Controller
{
    /**
     * Check if current user is super admin from either guard.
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

    /**
     * Check if current authenticated user is admin or super admin.
     */
    private function isAdminContext(): bool
    {
        if (auth()->guard('petugas')->check()) {
            $petugas = auth()->guard('petugas')->user();
            return $petugas && ($petugas->isAdmin() || $petugas->isSuperAdmin());
        } elseif (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
            return $user && $user->canAccessAdmin();
        }

        return false;
    }

    public function index()
    {
        $isAdmin = $this->isAdminContext();
        $isSuperAdmin = $this->isSuperAdmin();

        if (!$isAdmin) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        // Load admin accounts from petugas_new table (support both 'super_admin' and 'superadmin' values)
        $admins = Petugas::whereIn('role', ['super_admin', 'superadmin', 'admin'])
            ->orderBy('name')
            ->get();

        // Users available to be promoted to admin (for Add Admin modal)
        $availableUsers = collect();
        if ($isSuperAdmin) {
            $existingEmails = Petugas::pluck('email')
                ->filter()
                ->all();

            $availableUsers = User::when($existingEmails, function ($query) use ($existingEmails) {
                    $query->whereNotIn('email', $existingEmails);
                })
                ->orderBy('nama')
                ->get();
        }

        return view('admin.management', compact('admins', 'isSuperAdmin', 'availableUsers'));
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

    /**
     * Store a new admin in petugas_new based on a user record.
     */
    public function storeAdmin(Request $request)
    {
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Super admin privileges required.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin,super_admin',
        ]);

        $user = User::findOrFail($validated['user_id']);

        // Prevent duplicate admin for the same email
        if (Petugas::where('email', $user->email)->exists()) {
            return redirect()->back()->with('error', 'An admin account with this email already exists.');
        }

        DB::transaction(function () use ($user, $validated) {
            // Refresh from database to ensure we use the latest profile data
            $user->refresh();

            $name = $user->name ?? $user->username;
            $username = $user->username;

            // Create the admin account in petugas_new using the most recent name/username
            Petugas::create([
                'name' => $name,
                'username' => $username,
                'email' => $user->email,
                // Reuse the existing (hashed) password so the credentials stay the same
                'password' => $user->password,
                'role' => $validated['role'],
                'status' => 'aktif',
            ]);

            // Once promoted, remove the original account from the regular users table
            // so the account only exists as an admin in petugas_new.
            $user->delete();
        });

        return redirect()->route('admin.management')->with('success', 'Admin account created successfully. The user has been moved from the users table and keeps the same password.');
    }

    /**
     * Show admin details and basic activity log for modal view.
     */
    public function showAdmin($id)
    {
        if (!$this->isAdminContext()) {
            abort(403, 'Unauthorized access.');
        }

        $admin = Petugas::findOrFail($id);

        // Basic activity summary
        $agendasCreated = Agenda::where('created_by', $admin->id)->count();
        $informationCreated = InformationSection::where('created_by', $admin->id)->count();
        $galleriesCreated = Gallery::where('user_id', $admin->id)->count();
        $photosUploaded = Foto::where('user_id', $admin->id)->count();

        return response()->json([
            'id' => $admin->id,
            'name' => $admin->name,
            'username' => $admin->username,
            'email' => $admin->email,
            'role' => $admin->role,
            'status' => $admin->status,
            'created_at' => optional($admin->created_at)->toDateTimeString(),
            'created_at_human' => optional($admin->created_at)->diffForHumans(),
            'updated_at' => optional($admin->updated_at)->toDateTimeString(),
            'updated_at_human' => optional($admin->updated_at)->diffForHumans(),
            'role_changed_at' => null, // Not tracked yet
            'last_login_at' => null, // Not tracked yet
            'activity' => [
                'agendas_created' => $agendasCreated,
                'information_created' => $informationCreated,
                'galleries_created' => $galleriesCreated,
                'photos_uploaded' => $photosUploaded,
            ],
        ]);
    }

    /**
     * Update admin details and role in petugas_new.
     */
    public function updateAdmin(Request $request, $id)
    {
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Super admin privileges required.');
        }

        $admin = Petugas::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:petugas_new,username,' . $admin->id,
            'email' => 'required|email|max:255|unique:petugas_new,email,' . $admin->id,
            // Role can be switched between user/admin/super_admin. When set to "user",
            // the account will be moved back to the users table.
            'role' => 'required|in:user,admin,super_admin',
            'status' => 'required|string|max:50',
        ]);

        // If role is changed to "user", move the account from petugas_new back to users table
        if ($validated['role'] === 'user') {
            DB::transaction(function () use ($admin, $validated) {
                // Try to find an existing user with the same email
                $existingUser = User::where('email', $validated['email'])->first();

                $isActive = $admin->status === 'aktif' || strtolower((string) $admin->status) === 'active';

                $userData = [
                    'nama' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    // Reuse the current (hashed) password from petugas_new so the
                    // credentials remain the same after demotion.
                    'password' => $admin->password,
                    'role' => 'user',
                    'status' => $isActive ? 'verified' : 'unverified',
                    'is_verified' => $isActive,
                    'admin_request_status' => 'none',
                ];

                if ($existingUser) {
                    DB::table('users')
                        ->where('id', $existingUser->id)
                        ->update(array_merge($userData, [
                            'updated_at' => now(),
                        ]));
                } else {
                    DB::table('users')->insert(array_merge($userData, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }

                // Remove the admin record from petugas_new once it has been moved
                $admin->delete();
            });

            return redirect()->route('admin.management')->with('success', 'Admin account has been moved back to regular users.');
        }

        // Otherwise, just update the admin record in petugas_new
        $admin->update($validated);

        return redirect()->route('admin.management')->with('success', 'Admin account has been updated successfully.');
    }

    /**
     * Permanently delete an admin account from petugas_new.
     */
    public function destroyAdmin($id)
    {
        if (!$this->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Super admin privileges required.');
        }

        $admin = Petugas::findOrFail($id);

        // Optional safety: avoid deleting the last super admin
        if ($admin->isSuperAdmin() && Petugas::where('role', 'super_admin')->count() <= 1) {
            return redirect()->back()->with('error', 'You cannot delete the last super admin account.');
        }

        $admin->delete();

        return redirect()->route('admin.management')->with('success', 'Admin account has been deleted successfully.');
    }
}