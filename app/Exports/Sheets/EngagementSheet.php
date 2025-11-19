<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class EngagementSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['Month', 'Likes', 'Comments', 'Shares', 'Bookmarks', 'Total'];

        foreach ($this->data['engagement_monthly'] ?? [] as $row) {
            $rows[] = [
                $row['month'],
                $row['likes'] ?? 0,
                $row['comments'] ?? 0,
                $row['shares'] ?? 0,
                $row['bookmarks'] ?? 0,
                $row['total'] ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Engagement';
    }
}
