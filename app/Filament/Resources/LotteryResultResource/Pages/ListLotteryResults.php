<?php

namespace App\Filament\Resources\LotteryResultResource\Pages;

use App\Filament\Resources\LotteryResultResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLotteryResults extends ListRecords
{
    protected static string $resource = LotteryResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
