<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as FilamentDashboard;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\LotteryStatusChart;
use App\Filament\Widgets\PropertyStatsChart;

class Dashboard extends FilamentDashboard
{
    public function getHeaderWidgets(): array
    {
        return [
            StatsOverview::class,
        ];
    }

    public function getFooterWidgets(): array
    {
        return [
            LotteryStatusChart::class,
            PropertyStatsChart::class,
        ];
    }
}