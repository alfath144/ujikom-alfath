<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class PopularityScoresSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['#', 'Gallery', 'Popularity Score', 'Views'];

        $index = 1;
        foreach ($this->data['top_galleries_by_score'] ?? [] as $gallery) {
            $rows[] = [
                $index++,
                $gallery->nama ?? 'Unknown',
                $gallery->calculated_score ?? 0,
                $gallery->views ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Popularity Scores';
    }
}
