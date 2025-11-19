<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class OverviewSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return [
            ['Metric', 'Value'],
            ['Total Photos', $this->data['total_photos'] ?? 0],
            ['Total Galleries', $this->data['total_galleries'] ?? 0],
            ['Total Categories', $this->data['total_categories'] ?? 0],
            ['Total Users', $this->data['total_users'] ?? 0],
            ['Total Views', $this->data['total_views'] ?? 0],
            ['Total Likes', $this->data['total_likes'] ?? 0],
            ['Total Comments', $this->data['total_comments'] ?? 0],
            ['Total Bookmarks', $this->data['total_bookmarks'] ?? 0],
            ['Total Shares', $this->data['total_shares'] ?? 0],
            ['Total Engagement', $this->data['total_engagement'] ?? 0],
            ['Uploads This Month', $this->data['uploads_this_month'] ?? 0],
            ['Uploads Last Month', $this->data['uploads_last_month'] ?? 0],
            ['Avg Uploads Per Week', $this->data['avg_uploads_per_week'] ?? 0],
        ];
    }

    public function title(): string
    {
        return 'Overview';
    }
}
