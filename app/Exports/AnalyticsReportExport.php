<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AnalyticsReportExport implements WithMultipleSheets
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new Sheets\OverviewSheet($this->data),
            new Sheets\ViewsSheet($this->data),
            new Sheets\EngagementSheet($this->data),
            new Sheets\PopularityScoresSheet($this->data),
            new Sheets\CategoriesSheet($this->data),
            new Sheets\ActiveUsersSheet($this->data),
            new Sheets\DeviceStatsSheet($this->data),
            new Sheets\HeatmapSheet($this->data),
        ];
    }
}
