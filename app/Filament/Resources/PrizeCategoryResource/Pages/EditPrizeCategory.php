<?php

namespace App\Filament\Resources\PrizeCategoryResource\Pages;

use App\Filament\Resources\PrizeCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPrizeCategory extends EditRecord
{
    protected static string $resource = PrizeCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
