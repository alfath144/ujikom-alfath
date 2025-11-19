<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategoriesSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['Category', 'Uploads', 'Views', 'Likes', 'Comments', 'Shares', 'Bookmarks', 'Engagement Score'];

        foreach ($this->data['category_engagement'] ?? [] as $category) {
            $rows[] = [
                $category->nama ?? 'Unknown',
                $category->uploads_count ?? 0,
                $category->views_count ?? 0,
                $category->likes_count ?? 0,
                $category->comments_count ?? 0,
                $category->shares_count ?? 0,
                $category->bookmarks_count ?? 0,
                $category->engagement_score ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Categories';
    }
}
