<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ViewsSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['#', 'Gallery', 'Views'];

        $index = 1;
        foreach ($this->data['top_viewed_galleries'] ?? [] as $gallery) {
            $rows[] = [
                $index++,
                $gallery->nama ?? 'Unknown',
                $gallery->views ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Views';
    }
}
