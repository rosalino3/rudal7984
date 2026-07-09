<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\LotteryType;
use App\Models\LotteryResult;
use App\Models\Property;
use App\Models\PropertyInquiry;
use App\Models\Contact;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Lottery Types', LotteryType::count())
                ->description('Total jenis lottery')
                ->color('success'),

            Stat::make('Lottery Results', LotteryResult::count())
                ->description('Hasil undian')
                ->color('primary'),

            Stat::make('Properties', Property::count())
                ->description('Total properti')
                ->color('warning'),

            Stat::make('Inquiries', PropertyInquiry::count())
                ->description('Permintaan properti')
                ->color('danger'),

            Stat::make('Contacts', Contact::count())
                ->description('Pesan masuk')
                ->color('gray'),
        ];
    }
}