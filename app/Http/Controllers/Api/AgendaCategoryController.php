<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgendaCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AgendaCategoryController extends Controller
{
    /**
     * Check if current user is admin/super_admin
     */
    private function isAdmin()
    {
        $user = null;
        
        if (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            return false;
        }
        
        // Check using helper methods
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }
        
        // Fallback to role check
        return in_array($user->role, ['admin', 'super_admin', 'superadmin', 'petugas']);
    }
    
    /**
     * Get current user ID from the correct guard
     */
    private function getCurrentUserId()
    {
        if (Auth::guard('petugas')->check()) {
            return Auth::guard('petugas')->id();
        } elseif (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        }
        return null;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = AgendaCategory::with('creator')
            ->withCount('agendas')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'agendas_count' => $category->agendas_count,
                    'created_by' => $category->creator_name,
                    'created_at' => $category->created_at->format('Y-m-d H:i:s')
                ];
            })
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check admin/super_admin access
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:agenda_categories,name',
            'description' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $category = AgendaCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => $this->getCurrentUserId()
        ]);

        $category->load('creator');

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = AgendaCategory::with(['creator', 'agendas'])->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Check admin/super_admin access
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $category = AgendaCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255|unique:agenda_categories,name,' . $id,
            'description' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $category->update($request->only(['name', 'description']));
        $category->load('creator');

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Check admin/super_admin access
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $category = AgendaCategory::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        // Check if category has agendas
        if ($category->agendas()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with existing agendas. Please reassign or delete agendas first.'
            ], 409);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
