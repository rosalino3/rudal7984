<?php

namespace App\Filament\Resources\LotteryTypeResource\Pages;

use App\Filament\Resources\LotteryTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLotteryTypes extends ListRecords
{
    protected static string $resource = LotteryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
