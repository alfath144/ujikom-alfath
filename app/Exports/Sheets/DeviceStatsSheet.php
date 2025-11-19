<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceStatsSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['Device Type', 'Sessions'];

        foreach ($this->data['device_stats'] ?? [] as $type => $count) {
            $rows[] = [ucfirst($type), $count];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Device Stats';
    }
}
