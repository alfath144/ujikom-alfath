<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class HeatmapSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $heatmap = $this->data['heatmap'] ?? [];

        return [
            ['Metric', 'Value'],
            ['Peak Hour', $heatmap['peak_hour'] ?? 'No data'],
            ['Peak Weekday', $heatmap['peak_weekday'] ?? 'No data'],
        ];
    }

    public function title(): string
    {
        return 'Heatmap';
    }
}
