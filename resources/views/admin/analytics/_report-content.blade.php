    <div class="section">
        <h2>Gallery Overview</h2>
        <table>
            <tbody>
            <tr><th>Total Photos</th><td>{{ $analytics['total_photos'] ?? 0 }}</td></tr>
            <tr><th>Total Galleries</th><td>{{ $analytics['total_galleries'] ?? 0 }}</td></tr>
            <tr><th>Total Categories</th><td>{{ $analytics['total_categories'] ?? 0 }}</td></tr>
            <tr><th>Total Users</th><td>{{ $analytics['total_users'] ?? 0 }}</td></tr>
            <tr><th>Total Views</th><td>{{ $analytics['total_views'] ?? 0 }}</td></tr>
            </tbody>
        </table>

        <h3>Uploads per Month</h3>
        <table>
            <thead>
                <tr><th>Month</th><th>Uploads</th></tr>
            </thead>
            <tbody>
            @foreach($analytics['monthly_uploads'] ?? [] as $row)
                <tr>
                    <td>{{ $row['month'] }}</td>
                    <td>{{ $row['count'] ?? 0 }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Interaction Metrics</h2>
        <table>
            <thead>
                <tr><th>Type</th><th>Total</th></tr>
            </thead>
            <tbody>
                <tr><td>Likes</td><td>{{ $analytics['total_likes'] ?? 0 }}</td></tr>
                <tr><td>Comments</td><td>{{ $analytics['total_comments'] ?? 0 }}</td></tr>
                <tr><td>Bookmarks</td><td>{{ $analytics['total_bookmarks'] ?? 0 }}</td></tr>
                <tr><td>Shares</td><td>{{ $analytics['total_shares'] ?? 0 }}</td></tr>
                <tr><td>Total Engagement</td><td>{{ $analytics['total_engagement'] ?? 0 }}</td></tr>
            </tbody>
        </table>

        <h3>Engagement per Month</h3>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Likes</th>
                    <th>Comments</th>
                    <th>Shares</th>
                    <th>Bookmarks</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
            @foreach($analytics['engagement_monthly'] ?? [] as $row)
                <tr>
                    <td>{{ $row['month'] }}</td>
                    <td>{{ $row['likes'] ?? 0 }}</td>
                    <td>{{ $row['comments'] ?? 0 }}</td>
                    <td>{{ $row['shares'] ?? 0 }}</td>
                    <td>{{ $row['bookmarks'] ?? 0 }}</td>
                    <td>{{ $row['total'] ?? 0 }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Viewer Statistics</h2>
        <h3>Most Viewed Gallery</h3>
        <table>
            <thead>
                <tr><th>Gallery</th><th>Views</th></tr>
            </thead>
            <tbody>
                @if(!empty($analytics['top_viewed_gallery']))
                    <tr>
                        <td>{{ $analytics['top_viewed_gallery']->nama ?? 'Unknown' }}</td>
                        <td>{{ $analytics['top_viewed_gallery']->views ?? 0 }}</td>
                    </tr>
                @else
                    <tr><td colspan="2">No data</td></tr>
                @endif
            </tbody>
        </table>

        <h3>Top 10 Most Viewed Galleries</h3>
        <table>
            <thead>
                <tr><th>#</th><th>Gallery</th><th>Views</th></tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($analytics['top_viewed_galleries'] ?? [] as $gallery)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $gallery->nama ?? 'Unknown' }}</td>
                        <td>{{ $gallery->views ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Popularity Ranking</h2>
        <table>
            <thead>
                <tr><th>#</th><th>Gallery</th><th>Popularity Score</th><th>Views</th></tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($analytics['top_galleries_by_score'] ?? [] as $gallery)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $gallery->nama ?? 'Unknown' }}</td>
                        <td>{{ $gallery->calculated_score ?? 0 }}</td>
                        <td>{{ $gallery->views ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Top 10 Engagement Galleries</h3>
        <table>
            <thead>
                <tr><th>#</th><th>Gallery</th><th>Total Engagement</th></tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($analytics['top_engagement_galleries'] ?? [] as $gallery)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $gallery->nama ?? 'Unknown' }}</td>
                        <td>{{ $gallery->engagement_total ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Category Performance</h2>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Uploads</th>
                    <th>Views</th>
                    <th>Likes</th>
                    <th>Comments</th>
                    <th>Shares</th>
                    <th>Bookmarks</th>
                    <th>Engagement Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analytics['category_engagement'] ?? [] as $category)
                    <tr>
                        <td>{{ $category->nama ?? 'Unknown' }}</td>
                        <td>{{ $category->uploads_count ?? 0 }}</td>
                        <td>{{ $category->views_count ?? 0 }}</td>
                        <td>{{ $category->likes_count ?? 0 }}</td>
                        <td>{{ $category->comments_count ?? 0 }}</td>
                        <td>{{ $category->shares_count ?? 0 }}</td>
                        <td>{{ $category->bookmarks_count ?? 0 }}</td>
                        <td>{{ $category->engagement_score ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>User Activity</h2>
        <table>
            <thead>
                <tr><th>#</th><th>User</th><th>Total Interactions</th></tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($analytics['top_active_users'] ?? [] as $user)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $user->nama ?? $user->username ?? 'Unknown' }}</td>
                        <td>{{ $user->total_interactions ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Device Analytics</h2>
        <table>
            <thead>
                <tr><th>Device Type</th><th>Sessions</th></tr>
            </thead>
            <tbody>
                @foreach($analytics['device_stats'] ?? [] as $type => $count)
                    <tr>
                        <td>{{ ucfirst($type) }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Heatmap Summary</h2>
        <table>
            <tbody>
                <tr>
                    <th>Peak Interaction Hour</th>
                    <td>{{ $analytics['heatmap']['peak_hour'] ?? 'No data' }}</td>
                </tr>
                <tr>
                    <th>Peak Interaction Weekday</th>
                    <td>{{ $analytics['heatmap']['peak_weekday'] ?? 'No data' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
