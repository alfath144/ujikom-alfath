<?php

namespace App\Http\Controllers;

use App\Models\InformationSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InformationController extends Controller
{
    /**
     * Check if user is authenticated from any guard
     */
    private function getAuthenticatedUser()
    {
        // Check petugas guard first (for admin/superadmin)
        if (Auth::guard('petugas')->check()) {
            return Auth::guard('petugas')->user();
        }
        
        // Check web guard (for users with admin role)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            // Allow if user has admin permissions
            if ($user && (method_exists($user, 'canAccessAdmin') && $user->canAccessAdmin())) {
                return $user;
            }
            return $user; // Return anyway, let route middleware handle authorization
        }
        
        // Check default auth (fallback)
        if (Auth::check()) {
            return Auth::user();
        }
        
        return null;
    }

    /**
     * Display admin information management page
     */
    public function adminIndex()
    {
        $sections = InformationSection::with(['creator', 'updater'])
            ->orderBy('category')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');
        
        \Log::info('Admin index loaded', [
            'total_sections' => $sections->flatten()->count(),
            'sections_with_images' => $sections->flatten()->filter(fn($s) => !empty($s->image))->count(),
            'sample_images' => $sections->flatten()->filter(fn($s) => !empty($s->image))->take(2)->map(fn($s) => [
                'id' => $s->id,
                'image' => $s->image,
                'image_url' => $s->image_url
            ])->values()
        ]);
        
        return view('admin.information.index', compact('sections'));
    }

    /**
     * Display user information page (read-only)
     */
    public function userIndex()
    {
        $sections = InformationSection::with(['creator', 'updater'])
            ->orderBy('category')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');
        
        return view('user.information.index', compact('sections'));
    }

    /**
     * Display public information page (read-only, for guests)
     */
    public function publicIndex()
    {
        $sections = InformationSection::with(['creator', 'updater'])
            ->orderBy('category')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');
        
        \Log::info('Public index loaded', [
            'total_sections' => $sections->flatten()->count(),
            'sections_with_images' => $sections->flatten()->filter(fn($s) => !empty($s->image))->count()
        ]);
        
        return view('public.information', compact('sections'));
    }

    /**
     * Get all information sections (API)
     */
    public function apiIndex(Request $request)
    {
        $query = InformationSection::with(['creator', 'updater']);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $sections = $query->orderBy('category')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sections
        ]);
    }

    /**
     * Get information by category (API)
     */
    public function apiByCategory($category)
    {
        $sections = InformationSection::with(['creator', 'updater'])
            ->where('category', $category)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sections
        ]);
    }

    /**
     * Get single information section by ID (API)
     */
    public function apiShow($id)
    {
        $section = InformationSection::with(['creator', 'updater'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $section
        ]);
    }

    /**
     * Store a newly created information section
     */
    public function store(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser();
            
            \Log::info('Store attempt', [
                'user' => $user ? $user->id : 'none',
                'guard_petugas' => Auth::guard('petugas')->check(),
                'guard_web' => Auth::guard('web')->check(),
                'request_data' => $request->except('image')
            ]);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login first.'
                ], 401);
            }

            // Base validation for category
            $request->validate([
                'category' => 'required|in:profile,majors,extracurricular,achievement,location,contact',
            ]);
            
            // Dynamic validation based on category
            $validated = $this->validateByCategory($request);

            $validated['created_by'] = $user->id;
            $validated['updated_by'] = $user->id; // Set initial updater same as creator

            // Ensure title and content have default values for location/contact (database NOT NULL)
            $category = $request->input('category');
            if ($category === 'location' || $category === 'contact') {
                if (empty($validated['title'])) {
                    $validated['title'] = ucfirst($category) . ' Information';
                }
                if (empty($validated['content'])) {
                    $validated['content'] = '';
                }
            }

        // Handle single image upload (backward compatibility)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('information', 'public');
            $validated['image'] = $imagePath;
            
            \Log::info('Single image uploaded on store', [
                'original_name' => $image->getClientOriginalName(),
                'stored_path' => $imagePath,
            ]);
        }

        // Handle multiple images upload
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('information', 'public');
                $imagePaths[] = $imagePath;
                
                \Log::info('Multiple image uploaded on store', [
                    'original_name' => $image->getClientOriginalName(),
                    'stored_path' => $imagePath,
                ]);
            }
            $validated['images'] = $imagePaths;
        }

            $section = InformationSection::create($validated);
            
            // Refresh to get accessor values
            $section->refresh();
            
            \Log::info('Section created', [
                'id' => $section->id,
                'image_field' => $section->image,
                'image_url' => $section->image_url,
                'validated_data' => $validated
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Information section created successfully',
                'data' => $section->load(['creator', 'updater'])
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error on store', [
                'errors' => $e->errors()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Exception on store', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create information section',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified information section
     */
    public function update(Request $request, $id)
    {
        try {
            $user = $this->getAuthenticatedUser();
            
            \Log::info('Update attempt', [
                'id' => $id,
                'user' => $user ? $user->id : 'none',
                'guard_petugas' => Auth::guard('petugas')->check(),
                'guard_web' => Auth::guard('web')->check(),
                'request_data' => $request->except('image', '_method')
            ]);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login first.'
                ], 401);
            }

            $section = InformationSection::findOrFail($id);

            // Base validation for category
            $request->validate([
                'category' => 'required|in:profile,majors,extracurricular,achievement,location,contact',
                'delete_images' => 'nullable|array', // Array of image paths to delete
            ]);
            
            // Dynamic validation based on category
            $validated = $this->validateByCategory($request);
            $validated['updated_by'] = $user->id;

            // Ensure title and content have default values for location/contact (database NOT NULL)
            $category = $request->input('category');
            if ($category === 'location' || $category === 'contact') {
                if (empty($validated['title'])) {
                    $validated['title'] = ucfirst($category) . ' Information';
                }
                if (empty($validated['content'])) {
                    $validated['content'] = '';
                }
            }

        // Handle single image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($section->image) {
                Storage::disk('public')->delete($section->image);
                \Log::info('Old single image deleted', ['path' => $section->image]);
            }

            $image = $request->file('image');
            $imagePath = $image->store('information', 'public');
            $validated['image'] = $imagePath;
            
            \Log::info('Single image uploaded on update', [
                'original_name' => $image->getClientOriginalName(),
                'stored_path' => $imagePath,
            ]);
        }

        // CRITICAL: Start with existing images from database
        // Only modify if there are deletions or new uploads
        $currentImages = $section->images ?? [];
        
        // Clean existing images array first (defensive against corrupted data)
        $cleanCurrentImages = [];
        if (is_array($currentImages)) {
            foreach ($currentImages as $img) {
                if (is_string($img) && !empty($img)) {
                    $cleanCurrentImages[] = $img;
                }
            }
        }
        
        \Log::info('Update images - Initial state', [
            'section_id' => $id,
            'existing_images' => $cleanCurrentImages,
            'has_delete_request' => $request->has('delete_images'),
            'has_upload_request' => $request->hasFile('images'),
        ]);
        
        // Handle deleting specific images from multiple images
        if ($request->has('delete_images') && is_array($request->delete_images)) {
            foreach ($request->delete_images as $deleteImage) {
                Storage::disk('public')->delete($deleteImage);
                \Log::info('Multiple image deleted', ['path' => $deleteImage]);
                
                // Remove from current images array
                $cleanCurrentImages = array_filter($cleanCurrentImages, function($img) use ($deleteImage) {
                    return $img !== $deleteImage;
                });
            }
            $cleanCurrentImages = array_values($cleanCurrentImages); // Re-index
            
            \Log::info('After deletion', ['remaining_images' => $cleanCurrentImages]);
        }

        // Handle multiple images upload (APPEND to existing, not replace!)
        if ($request->hasFile('images')) {
            \Log::info('New images being uploaded', [
                'count' => count($request->file('images')),
                'existing_count' => count($cleanCurrentImages),
            ]);
            
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('information', 'public');
                $cleanCurrentImages[] = $imagePath; // APPEND to existing array!
                
                \Log::info('New image uploaded and appended', [
                    'original_name' => $image->getClientOriginalName(),
                    'stored_path' => $imagePath,
                    'total_images_now' => count($cleanCurrentImages),
                ]);
            }
        }
        
        // IMPORTANT: Always set the images field to the merged result
        // This ensures we keep old images + new uploads
        $validated['images'] = $cleanCurrentImages;
        
        \Log::info('Final images array to save', [
            'total_count' => count($cleanCurrentImages),
            'images' => $cleanCurrentImages,
        ]);

            $section->update($validated);
            
            // Refresh to get latest data
            $section->refresh();
            
            \Log::info('Section updated', [
                'id' => $section->id,
                'image_field' => $section->image,
                'image_url' => $section->image_url,
                'validated_data' => $validated
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Information section updated successfully',
                'data' => $section->fresh(['creator', 'updater'])
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error on update', [
                'id' => $id,
                'errors' => $e->errors()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Model not found on update', ['id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'Information section not found'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Exception on update', [
                'id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update information section',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified information section
     */
    public function destroy($id)
    {
        try {
            $user = $this->getAuthenticatedUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login first.'
                ], 401);
            }

            $section = InformationSection::findOrFail($id);

            // Delete image if exists
            if ($section->image) {
                Storage::disk('public')->delete($section->image);
            }

            $section->delete();

            return response()->json([
                'success' => true,
                'message' => 'Information section deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Information section not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete information section',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dynamic validation based on category
     */
    private function validateByCategory(Request $request)
    {
        $category = $request->input('category');
        
        switch ($category) {
            case 'location':
                return $request->validate([
                    'category' => 'required',
                    'title' => 'nullable|string|max:255',
                    'content' => 'nullable|string',
                    'address' => 'required|string|max:255',
                    'map_embed' => 'nullable|string',
                    'phone_number' => 'nullable|string|max:50',
                    'email' => 'nullable|email|max:100',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'images' => 'nullable|array|max:10',
                    'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                ], [
                    'images.*.image' => 'Each file must be an image',
                    'images.*.mimes' => 'Images must be jpeg, png, jpg, gif, or webp',
                    'images.*.max' => 'Each image must not exceed 5MB',
                ]);
                
            case 'contact':
                return $request->validate([
                    'category' => 'required',
                    'title' => 'nullable|string|max:255',
                    'content' => 'nullable|string',
                    'phone_number' => 'required|string|max:50',
                    'email' => 'required|email|max:100',
                    'instagram' => 'nullable|string|max:100',
                    'tiktok' => 'nullable|string|max:100',
                    'youtube' => 'nullable|string|max:100',
                    'telegram' => 'nullable|string|max:100',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'images' => 'nullable|array|max:10',
                    'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                ], [
                    'images.*.image' => 'Each file must be an image',
                    'images.*.mimes' => 'Images must be jpeg, png, jpg, gif, or webp',
                    'images.*.max' => 'Each image must not exceed 5MB',
                ]);
                
            default:
                // Default validation for profile, majors, extracurricular, achievement
                return $request->validate([
                    'category' => 'required',
                    'title' => 'required|string|max:255',
                    'content' => 'required|string',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
                    'images' => 'nullable|array|max:10', // Max 10 images at once
                    'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB per file
                ], [
                    'images.*.image' => 'Each file must be an image',
                    'images.*.mimes' => 'Images must be jpeg, png, jpg, gif, or webp',
                    'images.*.max' => 'Each image must not exceed 5MB',
                    'images.max' => 'You can upload maximum 10 images at once',
                ]);
        }
    }

}
