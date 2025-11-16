<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Gallery;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewController extends Controller
{
    /**
     * Show the main view page with tabs for foto and gallery
     */
    public function index(Request $request)
    {
        $kategoris = Kategori::all();
        
        // Get category filter from request
        $selectedCategory = $request->get('category');
        
        // Build query for fotos - only show approved content
        $fotosQuery = Foto::with(['user', 'petugas', 'kategori', 'likes', 'bookmarks'])
            ->withCount(['likes', 'shares', 'komentar']);
        if ($selectedCategory && $selectedCategory !== 'all') {
            $fotosQuery->where('kategori_id', $selectedCategory);
        }
        // Order by total interactions first, then newest (so items with 0 go last)
        $fotosQuery->orderByRaw('(likes_count + shares_count + komentar_count) DESC, created_at DESC');
        
        $fotos = $fotosQuery->paginate(12, ['*'], 'fotos_page');
            
        // Build query for galleries
        $galleriesQuery = Gallery::with(['user', 'petugas', 'kategori', 'likes', 'bookmarks', 'fotos']);
        if ($selectedCategory && $selectedCategory !== 'all') {
            $galleriesQuery->where('kategori_id', $selectedCategory);
        }
        $galleries = $galleriesQuery->orderBy('created_at', 'desc')
            ->paginate(12, ['*'], 'galleries_page');

        $layout = $this->getLayoutForUser();
        return view('view.index', compact('fotos', 'galleries', 'kategoris', 'selectedCategory', 'layout'));
    }

    /**
     * Show photos page
     */
    public function photos(Request $request)
    {
        $kategoris = Kategori::all();
        
        // Get filters from request
        $selectedCategory = $request->get('category');
        $galleryStatus = $request->get('gallery_status', 'all');
        $sort = $request->get('sort', 'newest');
        
        // Get photos from Foto model only
        $fotosQuery = Foto::with(['user', 'petugas', 'kategori', 'likes', 'bookmarks', 'gallery', 'shares', 'komentar']);
        
        // Apply category filter
        if ($selectedCategory && $selectedCategory !== 'all') {
            $fotosQuery->where('kategori_id', $selectedCategory);
        }
        
        // Apply gallery status filter (skip when sorting Top Photos)
        if ($sort !== 'top_photos') {
            if ($galleryStatus === 'not_in_gallery') {
                $fotosQuery->whereNull('gallery_id');
            } elseif ($galleryStatus === 'in_gallery') {
                $fotosQuery->whereNotNull('gallery_id');
            }
        }
        
        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $fotosQuery->orderBy('created_at', 'asc');
                break;
            case 'top_photos':
                // Sort by total interactions (likes + bookmarks + shares + comments)
                $fotosQuery->withCount(['likes', 'bookmarks', 'shares', 'komentar'])
                    ->orderByRaw('(likes_count + bookmarks_count + shares_count + komentar_count) DESC, created_at DESC');
                break;
            case 'newest':
            default:
                $fotosQuery->orderBy('created_at', 'desc');
                break;
        }
        
        // Get results
        $allFotos = $fotosQuery->get();
        
        // Apply sorting to combined results if needed
        if ($sort === 'top_photos') {
            $allFotos = $allFotos->sortByDesc(function($foto) {
                $likesCount = $foto->likes_count ?? $foto->likes->count();
                $bookmarksCount = $foto->bookmarks_count ?? $foto->bookmarks->count();
                $sharesCount = $foto->shares_count ?? $foto->shares->count();
                $commentsCount = $foto->komentar_count ?? $foto->komentar->count();
                return $likesCount + $bookmarksCount + $sharesCount + $commentsCount;
            });
        } elseif ($sort === 'oldest') {
            $allFotos = $allFotos->sortBy('created_at');
        } else {
            $allFotos = $allFotos->sortByDesc('created_at');
        }
        
        // Paginate the combined results
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $items = $allFotos->slice($offset, $perPage)->values();
        
        $fotos = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $allFotos->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'pageName' => 'page']
        );

        $layout = $this->getLayoutForUser();
        return view('view.photos', compact('fotos', 'kategoris', 'selectedCategory', 'galleryStatus', 'sort', 'layout'));
    }

    /**
     * Show galleries page
     */
    public function galleries(Request $request)
    {
        $kategoris = Kategori::all();
        
        // Get filters from request
        $selectedCategory = $request->get('category');
        $sort = $request->get('sort', 'newest');
        
        // Build query for galleries
        $galleriesQuery = Gallery::with(['user', 'petugas', 'kategori', 'likes', 'bookmarks', 'fotos', 'shares', 'komentar']);
        
        // Apply category filter
        if ($selectedCategory && $selectedCategory !== 'all') {
            $galleriesQuery->where('kategori_id', $selectedCategory);
        }
        
        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $galleriesQuery->orderBy('created_at', 'asc');
                break;
            case 'top_galleries':
                // Sort by total interactions (likes + bookmarks + shares + comments)
                $galleriesQuery->withCount(['likes', 'bookmarks', 'shares', 'komentar'])
                    ->orderByRaw('(likes_count + bookmarks_count + shares_count + komentar_count) DESC, created_at DESC');
                break;
            case 'newest':
            default:
                $galleriesQuery->orderBy('created_at', 'desc');
                break;
        }
        
        $galleries = $galleriesQuery->paginate(12);

        $layout = $this->getLayoutForUser();
        return view('view.galleries', compact('galleries', 'kategoris', 'selectedCategory', 'sort', 'layout'));
    }

    /**
     * Show fotos by category
     */
    public function fotosByCategory($kategoriId)
    {
        $kategori = Kategori::findOrFail($kategoriId);
        $kategoris = Kategori::all();
        
        $fotos = Foto::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks'])
            ->where('kategori_id', $kategoriId)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $layout = $this->getLayoutForUser();
        return view('view.fotos', compact('fotos', 'kategoris', 'kategori', 'layout'));
    }

    /**
     * Show galleries by category
     */
    public function galleriesByCategory($kategoriId)
    {
        $kategori = Kategori::findOrFail($kategoriId);
        $kategoris = Kategori::all();
        
        $galleries = Gallery::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks', 'fotos'])
            ->where('kategori_id', $kategoriId)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $layout = $this->getLayoutForUser();
        return view('view.galleries', compact('galleries', 'kategoris', 'kategori', 'layout'));
    }

    /**
     * Show single foto detail
     */
    public function showFoto($id)
    {
        $foto = Foto::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks', 'komentar.user'])
            ->findOrFail($id);
            
        $kategoris = Kategori::all();
        
        // Get related fotos from same category
        $relatedFotos = Foto::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks'])
            ->where('kategori_id', $foto->kategori_id)
            ->where('id', '!=', $foto->id)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $layout = $this->getLayoutForUser();
        return view('view.foto-detail', compact('foto', 'kategoris', 'relatedFotos', 'layout'));
    }

    /**
     * Show single gallery detail
     */
    public function showGallery($id)
    {
        $gallery = Gallery::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks', 'fotos.user', 'fotos.petugas', 'komentar.user'])
            ->findOrFail($id);
        
        // Set deskripsi foto yang kosong dengan deskripsi gallery
        foreach ($gallery->fotos as $foto) {
            if (empty($foto->deskripsi) || is_null($foto->deskripsi)) {
                $foto->deskripsi = $gallery->deskripsi;
            }
        }
            
        $kategoris = Kategori::all();
        
        // Get related galleries from same category
        $relatedGalleries = Gallery::with(['user', 'petugas', 'kategori', 'likes', 'shares', 'bookmarks', 'fotos'])
            ->where('kategori_id', $gallery->kategori_id)
            ->where('id', '!=', $gallery->id)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $layout = $this->getLayoutForUser();
        return view('view.gallery-detail', compact('gallery', 'kategoris', 'relatedGalleries', 'layout'));
    }
    
    /**
     * Determine the appropriate layout based on user role
     */
    private function getLayoutForUser()
    {
        // Check if user is admin via petugas guard
        if (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
            if ($user) {
                if ((method_exists($user, 'isAdmin') && $user->isAdmin()) || 
                    (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin())) {
                    return 'layouts.admin';
                }
            }
        }
        
        // Check if user is admin via web guard
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            if ($user) {
                if (method_exists($user, 'canAccessAdmin') && $user->canAccessAdmin()) {
                    return 'layouts.admin';
                }
            }
        }
        
        // Default to user layout
        return 'layouts.user';
    }
}
