<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrizeCategoryResource\Pages;
use App\Models\PrizeCategory;

use Filament\Resources\Resource;
use Filament\Forms\Form;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class PrizeCategoryResource extends Resource
{
    protected static ?string $model = PrizeCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required(),

            Select::make('lottery_type_id')
                ->relationship('Type', 'name')
                ->required(),

            TextInput::make('prize_amount')
                ->numeric(),

            TextInput::make('match_count')
                ->numeric()
                ->default(1),

            Textarea::make('description'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),

                TextColumn::make('type.name')
                    ->label('Lottery Type'),

                TextColumn::make('prize_amount'),

                TextColumn::make('match_count'),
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
            'index' => Pages\ListPrizeCategories::route('/'),
            'create' => Pages\CreatePrizeCategory::route('/create'),
            'edit' => Pages\EditPrizeCategory::route('/{record}/edit'),
        ];
    }
}