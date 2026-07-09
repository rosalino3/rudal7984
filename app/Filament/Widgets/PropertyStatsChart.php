<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Property;

class PropertyStatsChart extends ChartWidget
{
    protected static ?string $heading = 'Property Overview';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Properties',
                    'data' => [
                        Property::where('is_featured', true)->count(),
                        Property::where('is_featured', false)->count(),
                    ],
                ],
            ],
            'labels' => ['Featured', 'Normal'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}