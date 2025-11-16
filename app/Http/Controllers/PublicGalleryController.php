<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicGalleryController extends Controller
{
    /**
     * Display a listing of galleries for public viewing.
     */
    public function index(Request $request)
    {
        // Only show approved galleries from Gallery table (admin approved)
        $query = Gallery::with(['user', 'petugas', 'kategori', 'fotos', 'likes', 'shares', 'bookmarks', 'komentar.user'])
            ->withCount(['likes', 'shares', 'bookmarks', 'komentar', 'fotos']);

        // Filter by category
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_id', $request->kategori);
        }

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Search by gallery title/name
        if ($request->has('search') && $request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Sort galleries
        if ($request->has('sort')) {
            if ($request->sort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $galleries = $query->paginate(12);
        $kategoris = Kategori::all();

        return view('public.galleries.index', compact('galleries', 'kategoris'));
    }

    /**
     * Display the specified gallery for public viewing.
     */
    public function show($id)
    {
        $gallery = Gallery::with(['user', 'petugas', 'kategori', 'fotos.user', 'fotos.petugas', 'likes.user', 'shares.user', 'bookmarks.user', 'komentar.user'])
            ->withCount(['likes', 'shares', 'bookmarks', 'komentar', 'fotos'])
            ->findOrFail($id);

        // Get related galleries from same category
        $relatedGalleries = Gallery::with(['user', 'petugas', 'kategori'])
            ->withCount(['likes', 'shares', 'bookmarks', 'fotos'])
            ->where('kategori_id', $gallery->kategori_id)
            ->where('id', '!=', $gallery->id)
            ->latest()
            ->limit(6)
            ->get();

        return view('public.galleries.show', compact('gallery', 'relatedGalleries'));
    }
}