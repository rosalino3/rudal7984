<?php

namespace App\Filament\Resources\SocialActivityResource\Pages;

use App\Filament\Resources\SocialActivityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSocialActivity extends EditRecord
{
    protected static string $resource = SocialActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
