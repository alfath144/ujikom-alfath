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
use App\Models\UserLike;
use App\Models\UserBookmark;
use App\Models\UserShare;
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

    public function exportPdf(Request $request)
    {
        $analytics = $this->buildReportData();

        // Always show HTML preview page from the Reports tab
        return view('admin.analytics.report-preview', [
            'title' => 'Analytics Report Preview - PDF',
            'generatedAt' => now(),
            'analytics' => $analytics,
            'format' => 'pdf',
        ]);
    }

    public function exportDocx(Request $request)
    {
        $analytics = $this->buildReportData();

        // Preview uses the same HTML as PDF so it never fails even if PhpWord is missing
        return view('admin.analytics.report-preview', [
            'title' => 'Analytics Report Preview - DOCX',
            'generatedAt' => now(),
            'analytics' => $analytics,
            'format' => 'docx',
        ]);
    }

    public function exportExcel(Request $request)
    {
        $analytics = $this->buildReportData();

        // Preview uses HTML tables; download will stream CSV from downloadExcel()
        return view('admin.analytics.report-preview', [
            'title' => 'Analytics Report Preview - Excel',
            'generatedAt' => now(),
            'analytics' => $analytics,
            'format' => 'excel',
        ]);
    }

    public function downloadPdf()
    {
        $analytics = $this->buildReportData();

        // If dompdf is not installed, stay on preview and show a friendly message
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return back()->with('error', 'PDF download is not available because dompdf/dompdf is not installed on this server.');
        }

        // Render the report HTML and convert it to PDF using dompdf directly
        $html = view('admin.analytics.report-pdf', [
            'title' => 'Gallery Analytics Report',
            'generatedAt' => now(),
            'analytics' => $analytics,
        ])->render();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $fileName = 'gallery-analytics-report-' . now()->format('Y-m-d-His') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    public function downloadDocx()
    {
        $data = $this->buildReportData();

        // If PhpWord is not installed, avoid fatal error and keep user on preview
        if (!class_exists(\PhpOffice\PhpWord\PhpWord::class)) {
            return back()->with('error', 'DOCX download is not available because phpoffice/phpword is not installed on this server.');
        }

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();

        $section->addTitle('Gallery Analytics Report', 1);
        $section->addText('Generated at: ' . now()->toDayDateTimeString());
        $section->addText(' ');

        $this->addDocxGalleryOverview($section, $data);
        $this->addDocxInteractionMetrics($section, $data);
        $this->addDocxViewerStatistics($section, $data);
        $this->addDocxPopularityRanking($section, $data);
        $this->addDocxCategoryPerformance($section, $data);
        $this->addDocxUserActivity($section, $data);
        $this->addDocxDeviceAnalytics($section, $data);
        $this->addDocxHeatmapSummary($section, $data);

        $tempFile = tempnam(sys_get_temp_dir(), 'analytics_docx_');
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        $fileName = 'gallery-analytics-report-' . now()->format('Y-m-d-His') . '.docx';

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function downloadExcel()
    {
        // Fallback implementation using plain CSV so it works without maatwebsite/excel
        $data = $this->buildReportData();
        $fileName = 'gallery-analytics-report-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($data) {
            $out = fopen('php://output', 'w');

            // Overview section
            fputcsv($out, ['[Overview]']);
            fputcsv($out, ['Metric', 'Value']);
            fputcsv($out, ['Total Photos', $data['total_photos'] ?? 0]);
            fputcsv($out, ['Total Galleries', $data['total_galleries'] ?? 0]);
            fputcsv($out, ['Total Categories', $data['total_categories'] ?? 0]);
            fputcsv($out, ['Total Users', $data['total_users'] ?? 0]);
            fputcsv($out, ['Total Views', $data['total_views'] ?? 0]);
            fputcsv($out, []);

            // Views section
            fputcsv($out, ['[Views]']);
            fputcsv($out, ['#', 'Gallery', 'Views']);
            $i = 1;
            foreach ($data['top_viewed_galleries'] ?? [] as $gallery) {
                fputcsv($out, [
                    $i++,
                    $gallery->nama ?? 'Unknown',
                    $gallery->views ?? 0,
                ]);
            }
            fputcsv($out, []);

            // Engagement per month
            fputcsv($out, ['[Engagement]']);
            fputcsv($out, ['Month', 'Likes', 'Comments', 'Shares', 'Bookmarks', 'Total']);
            foreach ($data['engagement_monthly'] ?? [] as $row) {
                fputcsv($out, [
                    $row['month'],
                    $row['likes'] ?? 0,
                    $row['comments'] ?? 0,
                    $row['shares'] ?? 0,
                    $row['bookmarks'] ?? 0,
                    $row['total'] ?? 0,
                ]);
            }
            fputcsv($out, []);

            // Categories
            fputcsv($out, ['[Categories]']);
            fputcsv($out, ['Category', 'Uploads', 'Views', 'Likes', 'Comments', 'Shares', 'Bookmarks', 'Engagement Score']);
            foreach ($data['category_engagement'] ?? [] as $category) {
                fputcsv($out, [
                    $category->nama ?? 'Unknown',
                    $category->uploads_count ?? 0,
                    $category->views_count ?? 0,
                    $category->likes_count ?? 0,
                    $category->comments_count ?? 0,
                    $category->shares_count ?? 0,
                    $category->bookmarks_count ?? 0,
                    $category->engagement_score ?? 0,
                ]);
            }
            fputcsv($out, []);

            // Active users
            fputcsv($out, ['[Active Users]']);
            fputcsv($out, ['#', 'User', 'Total Interactions']);
            $i = 1;
            foreach ($data['top_active_users'] ?? [] as $user) {
                fputcsv($out, [
                    $i++,
                    $user->nama ?? $user->username ?? 'Unknown',
                    $user->total_interactions ?? 0,
                ]);
            }
            fputcsv($out, []);

            // Device stats
            fputcsv($out, ['[Device Stats]']);
            fputcsv($out, ['Device Type', 'Sessions']);
            foreach ($data['device_stats'] ?? [] as $type => $count) {
                fputcsv($out, [ucfirst($type), $count]);
            }
            fputcsv($out, []);

            // Heatmap
            fputcsv($out, ['[Heatmap]']);
            fputcsv($out, ['Metric', 'Value']);
            $heatmap = $data['heatmap'] ?? [];
            fputcsv($out, ['Peak Hour', $heatmap['peak_hour'] ?? 'No data']);
            fputcsv($out, ['Peak Weekday', $heatmap['peak_weekday'] ?? 'No data']);

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function buildReportData(): array
    {
        // Basic Content Stats (mirror index logic)
        $totalPhotos = Foto::count();
        $totalGalleries = Gallery::count();
        $totalCategories = Kategori::count();
        $totalAdmins = Petugas::count();
        $totalUsers = User::count();
        $totalComments = Komentar::count();

        // Interaction Stats (mirror index logic)
        $totalLikes = Like::where('likeable_type', Gallery::class)->count();
        $totalShares = Share::where('shareable_type', Gallery::class)->count();
        $totalBookmarks = Bookmark::where('bookmarkable_type', Gallery::class)->count();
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

        // Monthly uploads for last 12 months
        $monthlyUploads = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Gallery::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $monthlyUploads[] = [
                'month' => $date->format('M Y'),
                'count' => $count,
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

        // Gallery Popularity Score
        $topGalleriesByScore = Gallery::all()->map(function ($gallery) {
            $gallery->calculated_score = $gallery->popularity_score;
            return $gallery;
        })->sortByDesc('calculated_score')->take(10);

        $lowestPerformingGallery = Gallery::all()->map(function ($gallery) {
            $gallery->calculated_score = $gallery->popularity_score;
            return $gallery;
        })->sortBy('calculated_score')->first();

        // Category Analytics with interactions summary
        $categoryEngagement = Kategori::with(['galleries.likes', 'galleries.komentar', 'galleries.shares', 'galleries.bookmarks'])
            ->get()
            ->map(function ($category) {
                $totalLikesCat = $category->galleries->sum(function ($gallery) {
                    return $gallery->likes->count();
                });
                $totalCommentsCat = $category->galleries->sum(function ($gallery) {
                    return $gallery->komentar->count();
                });
                $totalSharesCat = $category->galleries->sum(function ($gallery) {
                    return $gallery->shares->count();
                });
                $totalBookmarksCat = $category->galleries->sum(function ($gallery) {
                    return $gallery->bookmarks->count();
                });

                $category->engagement_score = $totalLikesCat + $totalCommentsCat + $totalSharesCat + $totalBookmarksCat;
                $category->uploads_count = $category->galleries->count();
                $category->views_count = $category->galleries->sum('views');
                $category->likes_count = $totalLikesCat;
                $category->comments_count = $totalCommentsCat;
                $category->shares_count = $totalSharesCat;
                $category->bookmarks_count = $totalBookmarksCat;

                return $category;
            })
            ->sortByDesc('engagement_score');

        $topCategoryByGalleries = $categoryEngagement->sortByDesc('uploads_count')->first();
        $topCategoryByViews = $categoryEngagement->sortByDesc('views_count')->first();

        // Top 10 engagement galleries (by total interactions)
        $topEngagementGalleries = Gallery::with(['likes', 'komentar', 'bookmarks', 'shares'])
            ->get()
            ->map(function ($gallery) {
                $gallery->engagement_total =
                    $gallery->likes->count() +
                    $gallery->komentar->count() +
                    $gallery->bookmarks->count() +
                    $gallery->shares->count();
                return $gallery;
            })
            ->sortByDesc('engagement_total')
            ->take(10);

        // Top 10 most active users (by total interactions)
        $topActiveUsers = User::with(['likes', 'komentars', 'bookmarks', 'shares'])
            ->get()
            ->map(function ($user) {
                $user->total_interactions =
                    $user->likes->where('likeable_type', Gallery::class)->count() +
                    $user->komentars->count() +
                    $user->bookmarks->where('bookmarkable_type', Gallery::class)->count() +
                    $user->shares->where('shareable_type', Gallery::class)->count();
                return $user;
            })
            ->sortByDesc('total_interactions')
            ->take(10);

        // Engagement per month (last 12 months)
        $monthlyEngagement = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();

            $likesCountMonth = Like::where('likeable_type', Gallery::class)
                ->whereBetween('created_at', [$start, $end])
                ->count();
            $commentsCountMonth = Komentar::whereBetween('created_at', [$start, $end])->count();
            $sharesCountMonth = Share::where('shareable_type', Gallery::class)
                ->whereBetween('created_at', [$start, $end])
                ->count();
            $bookmarksCountMonth = Bookmark::where('bookmarkable_type', Gallery::class)
                ->whereBetween('created_at', [$start, $end])
                ->count();

            $monthlyEngagement[] = [
                'month' => $start->format('M Y'),
                'likes' => $likesCountMonth,
                'comments' => $commentsCountMonth,
                'shares' => $sharesCountMonth,
                'bookmarks' => $bookmarksCountMonth,
                'total' => $likesCountMonth + $commentsCountMonth + $sharesCountMonth + $bookmarksCountMonth,
            ];
        }

        // Device usage and heatmap summary
        $deviceStats = $this->buildDeviceStats();
        $heatmap = $this->buildHeatmapSummary();

        return [
            // Gallery overview
            'total_photos' => $totalPhotos,
            'total_galleries' => $totalGalleries,
            'total_categories' => $totalCategories,
            'total_admins' => $totalAdmins,
            'total_users' => $totalUsers,
            'total_comments' => $totalComments,

            // Interaction totals
            'total_likes' => $totalLikes,
            'total_shares' => $totalShares,
            'total_bookmarks' => $totalBookmarks,
            'total_views' => $totalViews,
            'total_engagement' => $totalEngagement,

            // Upload metrics
            'uploads_this_month' => $uploadsThisMonth,
            'uploads_last_month' => $uploadsLastMonth,
            'avg_uploads_per_week' => round($avgUploadsPerWeek, 1),
            'monthly_uploads' => $monthlyUploads,
            'most_active_uploader' => $mostActiveUploader,

            // Viewer statistics
            'top_viewed_gallery' => $topViewedGallery,
            'top_viewed_galleries' => $topViewedGalleries,

            // Popularity scores
            'top_galleries_by_score' => $topGalleriesByScore,
            'lowest_performing_gallery' => $lowestPerformingGallery,

            // Category performance
            'category_engagement' => $categoryEngagement->take(10),
            'top_category_by_galleries' => $topCategoryByGalleries,
            'top_category_by_views' => $topCategoryByViews,

            // User activity
            'top_active_users' => $topActiveUsers,

            // Engagement per month and top engagement galleries
            'engagement_monthly' => $monthlyEngagement,
            'top_engagement_galleries' => $topEngagementGalleries,

            // Device and heatmap analytics
            'device_stats' => $deviceStats,
            'heatmap' => $heatmap,
        ];
    }

    protected function buildDeviceStats(): array
    {
        $deviceStats = [
            'desktop' => 0,
            'mobile' => 0,
            'tablet' => 0,
            'unknown' => 0,
        ];

        $userAgents = DB::table('sessions')->pluck('user_agent');

        foreach ($userAgents as $agent) {
            if (!$agent) {
                $deviceStats['unknown']++;
                continue;
            }

            $ua = strtolower($agent);
            if (str_contains($ua, 'mobile') || str_contains($ua, 'iphone') || str_contains($ua, 'android')) {
                $deviceStats['mobile']++;
            } elseif (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
                $deviceStats['tablet']++;
            } else {
                $deviceStats['desktop']++;
            }
        }

        return $deviceStats;
    }

    protected function buildHeatmapSummary(): array
    {
        $interactions = DB::table('user_likes')
            ->select('created_at')
            ->unionAll(DB::table('user_bookmarks')->select('created_at'))
            ->unionAll(DB::table('user_shares')->select('created_at'))
            ->get();

        if ($interactions->isEmpty()) {
            return [
                'peak_hour' => null,
                'peak_weekday' => null,
            ];
        }

        $byHour = [];
        $byWeekday = [];

        foreach ($interactions as $row) {
            $time = Carbon::parse($row->created_at);
            $hour = (int) $time->format('H');
            $weekday = (int) $time->format('w');

            $byHour[$hour] = ($byHour[$hour] ?? 0) + 1;
            $byWeekday[$weekday] = ($byWeekday[$weekday] ?? 0) + 1;
        }

        $peakHour = array_keys($byHour, max($byHour))[0];
        $peakWeekdayIndex = array_keys($byWeekday, max($byWeekday))[0];

        $weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return [
            'peak_hour' => sprintf('%02d:00', $peakHour),
            'peak_weekday' => $weekdayNames[$peakWeekdayIndex] ?? null,
        ];
    }

    protected function addDocxGalleryOverview($section, array $data): void
    {
        $section->addTitle('Gallery Overview', 2);

        // High-level metrics
        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('Metric');
        $table->addCell()->addText('Value');
        $table->addRow();
        $table->addCell()->addText('Total Photos');
        $table->addCell()->addText((string)($data['total_photos'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Total Galleries');
        $table->addCell()->addText((string)($data['total_galleries'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Total Categories');
        $table->addCell()->addText((string)($data['total_categories'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Total Users');
        $table->addCell()->addText((string)($data['total_users'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Total Views');
        $table->addCell()->addText((string)($data['total_views'] ?? 0));

        $section->addText(' ');

        // Monthly uploads table
        $section->addText('Uploads per month (last 12 months):');
        $uploadsTable = $section->addTable();
        $uploadsTable->addRow();
        $uploadsTable->addCell()->addText('Month');
        $uploadsTable->addCell()->addText('Uploads');

        foreach ($data['monthly_uploads'] ?? [] as $row) {
            $uploadsTable->addRow();
            $uploadsTable->addCell()->addText($row['month']);
            $uploadsTable->addCell()->addText((string)($row['count'] ?? 0));
        }

        $section->addText(' ');
    }

    protected function addDocxInteractionMetrics($section, array $data): void
    {
        $section->addTitle('Interaction Metrics', 2);
        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('Type');
        $table->addCell()->addText('Total');
        $table->addRow();
        $table->addCell()->addText('Likes');
        $table->addCell()->addText((string)($data['total_likes'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Comments');
        $table->addCell()->addText((string)($data['total_comments'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Bookmarks');
        $table->addCell()->addText((string)($data['total_bookmarks'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Shares');
        $table->addCell()->addText((string)($data['total_shares'] ?? 0));
        $table->addRow();
        $table->addCell()->addText('Total Engagement');
        $table->addCell()->addText((string)($data['total_engagement'] ?? 0));
        $section->addText(' ');
    }

    protected function addDocxViewerStatistics($section, array $data): void
    {
        $section->addTitle('Viewer Statistics', 2);

        $section->addText('Engagement per month (last 12 months):');
        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('Month');
        $table->addCell()->addText('Likes');
        $table->addCell()->addText('Comments');
        $table->addCell()->addText('Shares');
        $table->addCell()->addText('Bookmarks');
        $table->addCell()->addText('Total');

        foreach ($data['engagement_monthly'] as $row) {
            $table->addRow();
            $table->addCell()->addText($row['month']);
            $table->addCell()->addText((string)($row['likes'] ?? 0));
            $table->addCell()->addText((string)($row['comments'] ?? 0));
            $table->addCell()->addText((string)($row['shares'] ?? 0));
            $table->addCell()->addText((string)($row['bookmarks'] ?? 0));
            $table->addCell()->addText((string)($row['total'] ?? 0));
        }

        $section->addText(' ');
    }

    protected function addDocxPopularityRanking($section, array $data): void
    {
        $section->addTitle('Popularity Ranking', 2);

        // Top galleries by views
        $section->addText('Top 10 most viewed galleries:');
        $viewsTable = $section->addTable();
        $viewsTable->addRow();
        $viewsTable->addCell()->addText('#');
        $viewsTable->addCell()->addText('Gallery');
        $viewsTable->addCell()->addText('Views');

        $index = 1;
        foreach ($data['top_viewed_galleries'] as $gallery) {
            $viewsTable->addRow();
            $viewsTable->addCell()->addText((string)$index++);
            $viewsTable->addCell()->addText($gallery->nama ?? 'Unknown');
            $viewsTable->addCell()->addText((string)($gallery->views ?? 0));
        }

        $section->addText(' ');

        // Top galleries by popularity score
        $section->addText('Top 10 galleries by popularity score:');
        $scoreTable = $section->addTable();
        $scoreTable->addRow();
        $scoreTable->addCell()->addText('#');
        $scoreTable->addCell()->addText('Gallery');
        $scoreTable->addCell()->addText('Score');
        $scoreTable->addCell()->addText('Views');

        $index = 1;
        foreach ($data['top_galleries_by_score'] as $gallery) {
            $scoreTable->addRow();
            $scoreTable->addCell()->addText((string)$index++);
            $scoreTable->addCell()->addText($gallery->nama ?? 'Unknown');
            $scoreTable->addCell()->addText((string)($gallery->calculated_score ?? 0));
            $scoreTable->addCell()->addText((string)($gallery->views ?? 0));
        }

        $section->addText(' ');
    }

    protected function addDocxCategoryPerformance($section, array $data): void
    {
        $section->addTitle('Category Performance', 2);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('Category');
        $table->addCell()->addText('Uploads');
        $table->addCell()->addText('Views');
        $table->addCell()->addText('Likes');
        $table->addCell()->addText('Comments');
        $table->addCell()->addText('Shares');
        $table->addCell()->addText('Bookmarks');
        $table->addCell()->addText('Engagement Score');

        foreach ($data['category_engagement'] as $category) {
            $table->addRow();
            $table->addCell()->addText($category->nama ?? 'Unknown');
            $table->addCell()->addText((string)($category->uploads_count ?? 0));
            $table->addCell()->addText((string)($category->views_count ?? 0));
            $table->addCell()->addText((string)($category->likes_count ?? 0));
            $table->addCell()->addText((string)($category->comments_count ?? 0));
            $table->addCell()->addText((string)($category->shares_count ?? 0));
            $table->addCell()->addText((string)($category->bookmarks_count ?? 0));
            $table->addCell()->addText((string)($category->engagement_score ?? 0));
        }

        $section->addText(' ');
    }

    protected function addDocxUserActivity($section, array $data): void
    {
        $section->addTitle('User Activity', 2);

        $section->addText('Top 10 active users by total interactions:');
        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('#');
        $table->addCell()->addText('User');
        $table->addCell()->addText('Total Interactions');

        $index = 1;
        foreach ($data['top_active_users'] as $user) {
            $table->addRow();
            $table->addCell()->addText((string)$index++);
            $table->addCell()->addText($user->nama ?? $user->username ?? 'Unknown');
            $table->addCell()->addText((string)($user->total_interactions ?? 0));
        }

        $section->addText(' ');
    }

    protected function addDocxDeviceAnalytics($section, array $data): void
    {
        $section->addTitle('Device Analytics', 2);
        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('Device Type');
        $table->addCell()->addText('Sessions');
        foreach ($data['device_stats'] as $type => $count) {
            $table->addRow();
            $table->addCell()->addText(ucfirst($type));
            $table->addCell()->addText((string)$count);
        }
        $section->addText(' ');
    }

    protected function addDocxHeatmapSummary($section, array $data): void
    {
        $section->addTitle('Heatmap Summary', 2);
        $peakHour = $data['heatmap']['peak_hour'] ?? null;
        $peakWeekday = $data['heatmap']['peak_weekday'] ?? null;

        $section->addText('Peak interaction hour: ' . ($peakHour ?: 'No data'));
        $section->addText('Peak interaction weekday: ' . ($peakWeekday ?: 'No data'));
        $section->addText(' ');
    }
}
