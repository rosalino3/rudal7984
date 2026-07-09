<?php

namespace App\Filament\Resources\LotteryResultResource\Pages;

use App\Filament\Resources\LotteryResultResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cache; // ⬅️ Import Cache

class CreateLotteryResult extends CreateRecord
{
    protected static string $resource = LotteryResultResource::class;

    // ⬇️ Method ini akan berjalan otomatis setelah data berhasil disimpan
    protected function afterSave(): void
    {
        Cache::flush();
    }
}