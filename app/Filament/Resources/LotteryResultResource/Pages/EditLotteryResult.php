<?php

namespace App\Filament\Resources\LotteryResultResource\Pages;

use App\Filament\Resources\LotteryResultResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache; // ⬅️ Import Cache

class EditLotteryResult extends EditRecord
{
    protected static string $resource = LotteryResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    // ️ Method ini akan berjalan otomatis setelah data berhasil diupdate
    protected function afterSave(): void
    {
        Cache::flush();
    }
}