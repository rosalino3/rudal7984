<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialActivityResource\Pages;
use App\Models\SocialActivity;

use Filament\Resources\Resource;
use Filament\Forms\Form;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class SocialActivityResource extends Resource
{
    protected static ?string $model = SocialActivity::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')
                ->required(),

            DatePicker::make('date')
                ->required(),

            Textarea::make('description')
                ->columnSpanFull(),

            FileUpload::make('images')
                ->multiple()
                ->image()
                ->directory('social-activities')
                ->reorderable()
                ->previewable(),

            TextInput::make('beneficiaries')
                ->numeric()
                ->default(0),

            Toggle::make('is_published')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),

                TextColumn::make('date')
                    ->date(),

                IconColumn::make('is_published')
                    ->boolean(),

                TextColumn::make('beneficiaries')
                    ->label('Beneficiaries'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSocialActivities::route('/'),
            'create' => Pages\CreateSocialActivity::route('/create'),
            'edit' => Pages\EditSocialActivity::route('/{record}/edit'),
        ];
    }
}