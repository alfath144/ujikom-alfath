<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Gallery;
use App\Models\Kategori;
use App\Models\Petugas;
use App\Models\User;
use App\Models\Komentar;
use App\Models\Like;
use App\Models\Share;
use App\Models\Bookmark;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Basic Content Stats
        $totalPhotos = Foto::count();
        $totalGalleries = Gallery::count();
        $totalCategories = Kategori::count();
        $totalAdmins = Petugas::count();
        $totalUsers = User::count();
        $totalComments = Komentar::count();
        
        // Interaction Stats
        $totalLikes = Like::where('likeable_type', 'App\Models\Gallery')->count();
        $totalShares = Share::where('shareable_type', 'App\Models\Gallery')->count();
        $totalBookmarks = Bookmark::where('bookmarkable_type', 'App\Models\Gallery')->count();
        $totalViews = Gallery::sum('views') ?? 0;
        
        // Engagement Score (total of all interactions)
        $totalEngagement = $totalLikes + $totalComments + $totalBookmarks + $totalShares;
        
        // Content Upload Metrics
        $uploadsThisMonth = Gallery::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $uploadsLastMonth = Gallery::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
            
        // Monthly uploads for chart (last 12 months)
        $monthlyUploads = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Gallery::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $monthlyUploads[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        
        // Most Active Uploader
        $mostActiveUploader = Gallery::select('user_id', DB::raw('COUNT(*) as upload_count'))
            ->groupBy('user_id')
            ->orderBy('upload_count', 'desc')
            ->with(['petugas', 'user'])
            ->first();
            
        // Average uploads per week (last 4 weeks)
        $avgUploadsPerWeek = Gallery::where('created_at', '>=', now()->subWeeks(4))
            ->count() / 4;
        
        // Viewer Analytics
        $topViewedGallery = Gallery::orderBy('views', 'desc')->first();
        $topViewedGalleries = Gallery::orderBy('views', 'desc')
            ->take(10)
            ->get();
            
        // Trending galleries (last 7 days - we'll simulate this for now)
        $trendingGalleries = Gallery::where('created_at', '>=', now()->subDays(7))
            ->orderBy('views', 'desc')
            ->take(10)
            ->get();
        
        // Gallery Popularity Score
        $topGalleriesByScore = Gallery::all()->map(function ($gallery) {
            $gallery->calculated_score = $gallery->popularity_score;
            return $gallery;
        })->sortByDesc('calculated_score')->take(10);
        
        $lowestPerformingGallery = Gallery::all()->map(function ($gallery) {
            $gallery->calculated_score = $gallery->popularity_score;
            return $gallery;
        })->sortBy('calculated_score')->first();
        
        // Category Analytics
        $topCategoryByGalleries = Kategori::withCount('galleries')
            ->orderBy('galleries_count', 'desc')
            ->first();
            
        $topCategoryByViews = Kategori::with('galleries')
            ->get()
            ->map(function ($category) {
                $category->total_views = $category->galleries->sum('views');
                return $category;
            })
            ->sortByDesc('total_views')
            ->first();
            
        $categoryEngagement = Kategori::with(['galleries.likes', 'galleries.komentar', 'galleries.shares', 'galleries.bookmarks'])
            ->get()
            ->map(function ($category) {
                $totalLikes = $category->galleries->sum(function ($gallery) {
                    return $gallery->likes->count();
                });
                $totalComments = $category->galleries->sum(function ($gallery) {
                    return $gallery->komentar->count();
                });
                $totalShares = $category->galleries->sum(function ($gallery) {
                    return $gallery->shares->count();
                });
                $totalBookmarks = $category->galleries->sum(function ($gallery) {
                    return $gallery->bookmarks->count();
                });
                
                $category->engagement_score = $totalLikes + $totalComments + $totalShares + $totalBookmarks;
                return $category;
            })
            ->sortByDesc('engagement_score');
        
        // User Interaction Behavior
        $mostActiveLiker = User::withCount(['likes' => function ($query) {
            $query->where('likeable_type', 'App\Models\Gallery');
        }])->orderBy('likes_count', 'desc')->first();
        
        $mostActiveCommenter = User::withCount('komentars')->orderBy('komentars_count', 'desc')->first();
        
        $mostActiveBookmarker = User::withCount(['bookmarks' => function ($query) {
            $query->where('bookmarkable_type', 'App\Models\Gallery');
        }])->orderBy('bookmarks_count', 'desc')->first();
        
        $mostActiveSharer = User::withCount(['shares' => function ($query) {
            $query->where('shareable_type', 'App\Models\Gallery');
        }])->orderBy('shares_count', 'desc')->first();
        
        // Top 10 most active users (by total interactions)
        $topActiveUsers = User::with(['likes', 'komentars', 'bookmarks', 'shares'])
            ->get()
            ->map(function ($user) {
                $user->total_interactions = 
                    $user->likes->where('likeable_type', 'App\Models\Gallery')->count() +
                    $user->komentars->count() +
                    $user->bookmarks->where('bookmarkable_type', 'App\Models\Gallery')->count() +
                    $user->shares->where('shareable_type', 'App\Models\Gallery')->count();
                return $user;
            })
            ->sortByDesc('total_interactions')
            ->take(10);

        $analytics = [
            // Basic Stats
            'total_photos' => $totalPhotos,
            'total_galleries' => $totalGalleries,
            'total_categories' => $totalCategories,
            'total_admins' => $totalAdmins,
            'total_users' => $totalUsers,
            'total_comments' => $totalComments,
            
            // Interaction Stats
            'total_likes' => $totalLikes,
            'total_shares' => $totalShares,
            'total_bookmarks' => $totalBookmarks,
            'total_views' => $totalViews,
            'total_engagement' => $totalEngagement,
            
            // Content Upload Metrics
            'uploads_this_month' => $uploadsThisMonth,
            'uploads_last_month' => $uploadsLastMonth,
            'monthly_uploads' => $monthlyUploads,
            'most_active_uploader' => $mostActiveUploader,
            'avg_uploads_per_week' => round($avgUploadsPerWeek, 1),
            
            // Viewer Analytics
            'top_viewed_gallery' => $topViewedGallery,
            'top_viewed_galleries' => $topViewedGalleries,
            'trending_galleries' => $trendingGalleries,
            
            // Popularity Score
            'top_galleries_by_score' => $topGalleriesByScore,
            'lowest_performing_gallery' => $lowestPerformingGallery,
            
            // Category Analytics
            'top_category_by_galleries' => $topCategoryByGalleries,
            'top_category_by_views' => $topCategoryByViews,
            'category_engagement' => $categoryEngagement->take(10),
            
            // User Behavior
            'most_active_liker' => $mostActiveLiker,
            'most_active_commenter' => $mostActiveCommenter,
            'most_active_bookmarker' => $mostActiveBookmarker,
            'most_active_sharer' => $mostActiveSharer,
            'top_active_users' => $topActiveUsers,
            
            // Recent activity
            'recent_photos' => Foto::latest()->take(5)->get(),
            'recent_galleries' => Gallery::latest()->take(5)->get(),
            'recent_comments' => Komentar::latest()->take(5)->get(),
            
            // Top categories by photo count
            'top_categories' => Kategori::withCount('fotos')
                ->orderBy('fotos_count', 'desc')
                ->take(5)
                ->get(),
        ];
        
        return view('admin.analytics.index', compact('analytics'));
    }
}
