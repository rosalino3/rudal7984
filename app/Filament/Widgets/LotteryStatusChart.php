<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\LotteryResult;

class LotteryStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Lottery Status Overview';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Lottery Results',
                    'data' => [
                        LotteryResult::where('status', 'pending')->count(),
                        LotteryResult::where('status', 'completed')->count(),
                    ],
                ],
            ],
            'labels' => ['Pending', 'Completed'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}