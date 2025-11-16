<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicPhotoController extends Controller
{
    /**
     * Display a listing of photos for public viewing.
     */
    public function index(Request $request)
    {
        // Only show approved photos from Foto table (admin approved)
        $query = Foto::with(['user', 'kategori', 'likes', 'shares', 'bookmarks', 'komentar.user'])
            ->withCount(['likes', 'shares', 'bookmarks', 'komentar']);

        // Filter by category
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_id', $request->kategori);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $fotos = $query->latest()->paginate(12);
        $kategoris = Kategori::all();

        return view('public.photos.index', compact('fotos', 'kategoris'));
    }

    /**
     * Display the specified photo for public viewing.
     */
    public function show($id)
    {
        $foto = Foto::with(['user', 'kategori', 'likes.user', 'shares.user', 'bookmarks.user', 'komentar.user'])
            ->withCount(['likes', 'shares', 'bookmarks', 'komentar'])
            ->findOrFail($id);

        // Get related photos from same category
        $relatedFotos = Foto::with(['user', 'kategori'])
            ->withCount(['likes', 'shares', 'bookmarks'])
            ->where('kategori_id', $foto->kategori_id)
            ->where('id', '!=', $foto->id)
            ->latest()
            ->limit(6)
            ->get();

        return view('public.photos.show', compact('foto', 'relatedFotos'));
    }
}