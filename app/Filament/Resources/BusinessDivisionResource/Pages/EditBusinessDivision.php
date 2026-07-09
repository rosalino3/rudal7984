<?php

namespace App\Filament\Resources\BusinessDivisionResource\Pages;

use App\Filament\Resources\BusinessDivisionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBusinessDivision extends EditRecord
{
    protected static string $resource = BusinessDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
