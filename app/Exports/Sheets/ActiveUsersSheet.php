<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ActiveUsersSheet implements FromArray, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['#', 'User', 'Total Interactions'];

        $index = 1;
        foreach ($this->data['top_active_users'] ?? [] as $user) {
            $rows[] = [
                $index++,
                $user->nama ?? $user->username ?? 'Unknown',
                $user->total_interactions ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Active Users';
    }
}
