<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AgendaController extends Controller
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
    public function index(Request $request)
    {
        $query = Agenda::with(['category', 'creator', 'updater']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Auto-update status for past events
        $this->updatePastEvents();

        // Sort by date (upcoming first)
        $agendas = $query->orderBy('date', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $agendas->map(function ($agenda) {
                return [
                    'id' => $agenda->id,
                    'title' => $agenda->title,
                    'description' => $agenda->description,
                    'category' => [
                        'id' => $agenda->category->id,
                        'name' => $agenda->category->name
                    ],
                    'status' => $agenda->status,
                    'date' => $agenda->date->format('Y-m-d'),
                    'formatted_date' => $agenda->formatted_date,
                    'time_start' => $agenda->time_start,
                    'time_end' => $agenda->time_end,
                    'until_complete' => $agenda->until_complete,
                    'time_range' => $agenda->time_range,
                    'location' => $agenda->location,
                    'image' => $agenda->image,
                    'created_by' => $agenda->creator_name,
                    'updated_by' => $agenda->updater_name,
                    'created_at' => $agenda->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $agenda->updated_at->format('Y-m-d H:i:s')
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:agenda_categories,id',
            'status' => 'in:upcoming,completed',
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'nullable|date_format:H:i',
            'until_complete' => 'nullable|boolean',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048'
        ]);

        // Custom validation: Either time_end OR until_complete must be provided
        $validator->after(function ($validator) use ($request) {
            if (!$request->time_end && !$request->until_complete) {
                $validator->errors()->add('time_end', 'Either time end or until complete must be specified.');
            }
            if ($request->time_end && $request->until_complete) {
                $validator->errors()->add('time_end', 'Cannot specify both time end and until complete.');
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get all data except image and _method
        $data = $request->except(['image', '_method']);
        $data['created_by'] = $this->getCurrentUserId();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('agendas', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        // Auto-set status based on date
        if (!isset($data['status'])) {
            $data['status'] = Carbon::parse($request->date)->isFuture() ? 'upcoming' : 'completed';
        }

        $agenda = Agenda::create($data);
        $agenda->load(['category', 'creator', 'petugasCreator', 'petugasUpdater']);

        return response()->json([
            'success' => true,
            'message' => 'Agenda created successfully',
            'data' => $agenda
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $agenda = Agenda::with(['category', 'creator', 'updater', 'petugasCreator', 'petugasUpdater'])->find($id);

        if (!$agenda) {
            return response()->json([
                'success' => false,
                'message' => 'Agenda not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $agenda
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

        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json([
                'success' => false,
                'message' => 'Agenda not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'category_id' => 'sometimes|required|exists:agenda_categories,id',
            'status' => 'sometimes|in:upcoming,completed',
            'date' => 'sometimes|required|date',
            'time_start' => 'sometimes|required',
            'time_end' => 'nullable|date_format:H:i',
            'until_complete' => 'nullable|boolean',
            'location' => 'sometimes|required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get all data except image and _method
        $data = $request->except(['image', '_method']);
        $data['updated_by'] = $this->getCurrentUserId();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($agenda->image && Storage::disk('public')->exists($agenda->image)) {
                Storage::disk('public')->delete($agenda->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('agendas', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        $agenda->update($data);
        $agenda->load(['category', 'creator', 'updater', 'petugasCreator', 'petugasUpdater']);

        return response()->json([
            'success' => true,
            'message' => 'Agenda updated successfully',
            'data' => $agenda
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

        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json([
                'success' => false,
                'message' => 'Agenda not found'
            ], 404);
        }

        // Delete image
        if ($agenda->image && Storage::disk('public')->exists($agenda->image)) {
            Storage::disk('public')->delete($agenda->image);
        }

        $agenda->delete();

        return response()->json([
            'success' => true,
            'message' => 'Agenda deleted successfully'
        ]);
    }

    /**
     * Auto-update status for past events
     */
    private function updatePastEvents()
    {
        Agenda::where('status', 'upcoming')
            ->where('date', '<', Carbon::today())
            ->update(['status' => 'completed']);
    }
}
