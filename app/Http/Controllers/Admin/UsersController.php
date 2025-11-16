<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
    /**
     * Display a listing of users with search, filter, and pagination
     */
    public function index(Request $request)
    {
        // Check access permissions
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return redirect()->route('user.galleries')->with('error', 'Access denied');
        }

        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%") 
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role') && $request->get('role') !== 'all') {
            $query->where('role', $request->get('role'));
        }

        // Filter by status
        if ($request->filled('status') && $request->get('status') !== 'all') {
            $status = $request->get('status');
            if ($status === 'verified') {
                $query->where('is_verified', 1)->where('status', '!=', 'blocked');
            } elseif ($status === 'unverified') {
                $query->where('is_verified', 0)->where('status', '!=', 'blocked');
            } elseif ($status === 'blocked') {
                $query->where('status', 'blocked');
            }
        }

        // Order by latest
        $query->orderBy('created_at', 'desc');

        // Paginate
        $users = $query->paginate(15)->withQueryString();

        // Calculate status counts for filters
        $statusCounts = [
            'all' => User::count(),
            'verified' => User::where('is_verified', 1)->where('status', '!=', 'blocked')->count(),
            'unverified' => User::where('is_verified', 0)->where('status', '!=', 'blocked')->count(),
            'blocked' => User::where('status', 'blocked')->count(),
        ];

        $roleCounts = [
            'all' => User::count(),
            'user' => User::where('role', 'user')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'superadmin' => User::where('role', 'superadmin')->count(),
        ];

        return view('admin.users.index', compact('users', 'statusCounts', 'roleCounts'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return redirect()->route('user.galleries')->with('error', 'Access denied');
        }

        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin,superadmin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check role permissions
        $currentUser = Auth::user();
        if ($request->role === 'superadmin' && $currentUser->role !== 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Only superadmin can create superadmin users'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'status' => 'unverified',
                'is_verified' => 0,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user'
            ], 500);
        }
    }

    /**
     * Show the form for editing a user
     */
    public function edit(User $user)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return redirect()->route('user.galleries')->with('error', 'Access denied');
        }

        $currentUser = Auth::user();
        
        // Check permissions for editing different roles
        if ($user->role === 'superadmin' && $currentUser->role !== 'superadmin') {
            return redirect()->back()->with('error', 'Only superadmin can edit superadmin users');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $currentUser = Auth::user();

        // Check permissions
        if ($user->role === 'superadmin' && $currentUser->role !== 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Only superadmin can edit superadmin users'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin,superadmin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check role change permissions
        if ($request->role !== $user->role) {
            if ($request->role === 'superadmin' && $currentUser->role !== 'superadmin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only superadmin can promote users to superadmin'
                ], 403);
            }
            
            if ($user->role === 'superadmin' && $currentUser->role !== 'superadmin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only superadmin can demote superadmin users'
                ], 403);
            }
        }

        try {
            DB::beginTransaction();

            $user->update([
                'nama' => $request->nama,
                'username' => $request->username,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'user' => $user->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user'
            ], 500);
        }
    }

    /**
     * Toggle user block status
     */
    public function toggleBlock(User $user): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $currentUser = Auth::user();

        // Check permissions
        if ($user->role === 'superadmin' && $currentUser->role !== 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Only superadmin can block/unblock superadmin users'
            ], 403);
        }

        // Prevent self-blocking
        if ($user->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot block yourself'
            ], 403);
        }

        try {
            DB::beginTransaction();

            if ($user->status === 'blocked') {
                // Unblock: revert to auto status based on verification
                $newStatus = $user->is_verified ? 'verified' : 'unverified';
                $user->update(['status' => $newStatus]);
                $action = 'unblocked';
            } else {
                // Block user
                $user->update(['status' => 'blocked']);
                $action = 'blocked';
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'action' => $action,
                'message' => "User has been {$action} successfully",
                'user' => $user->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status'
            ], 500);
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $currentUser = Auth::user();

        // Check permissions
        if ($user->role === 'superadmin' && $currentUser->role !== 'superadmin') {
            return response()->json([
                'success' => false,
                'message' => 'Only superadmin can delete superadmin users'
            ], 403);
        }

        // Prevent self-deletion
        if ($user->id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete yourself'
            ], 403);
        }

        try {
            DB::beginTransaction();
            
            $user->delete();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user'
            ], 500);
        }
    }

    /**
     * Get users data for AJAX refresh
     */
    public function getData(Request $request): JsonResponse
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        return response()->json([
            'success' => true,
            'html' => view('admin.users.table', [
                'users' => $this->getUsersQuery($request)->paginate(15)->withQueryString()
            ])->render()
        ]);
    }

    /**
     * Helper method to build users query
     */
    private function getUsersQuery(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%") 
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->get('role') !== 'all') {
            $query->where('role', $request->get('role'));
        }

        if ($request->filled('status') && $request->get('status') !== 'all') {
            $status = $request->get('status');
            if ($status === 'verified') {
                $query->where('is_verified', 1)->where('status', '!=', 'blocked');
            } elseif ($status === 'unverified') {
                $query->where('is_verified', 0)->where('status', '!=', 'blocked');
            } elseif ($status === 'blocked') {
                $query->where('status', 'blocked');
            }
        }

        return $query->orderBy('created_at', 'desc');
    }
}
