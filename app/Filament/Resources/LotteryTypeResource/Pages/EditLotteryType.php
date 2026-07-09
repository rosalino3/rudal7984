<?php

namespace App\Filament\Resources\LotteryTypeResource\Pages;

use App\Filament\Resources\LotteryTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLotteryType extends EditRecord
{
    protected static string $resource = LotteryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
