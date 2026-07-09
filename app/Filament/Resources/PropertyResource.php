<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyResource\Pages;
use App\Filament\Resources\PropertyResource\RelationManagers\PropertyImagesRelationManager;
use App\Filament\Resources\PropertyResource\RelationManagers\PropertyInquiriesRelationManager;

use App\Models\Property;

use Filament\Resources\Resource;
use Filament\Forms\Form;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('type')
                ->required(),

            Textarea::make('description')
                ->columnSpanFull(),

            TextInput::make('location'),

            TextInput::make('price')
                ->numeric(),

            TextInput::make('area'),

            TextInput::make('bedrooms')
                ->numeric(),

            TextInput::make('bathrooms')
                ->numeric(),

            Textarea::make('facilities'),

            Select::make('status')
                ->options([
                    'available' => 'Available',
                    'sold' => 'Sold',
                    'rented' => 'Rented',
                ])
                ->default('available'),

            Toggle::make('is_featured')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('type'),
                TextColumn::make('location'),

                TextColumn::make('price')
                    ->money('USD', true),

                IconColumn::make('is_featured')->boolean(),

                TextColumn::make('status'),
                TextColumn::make('created_at')->dateTime(),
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
        return [
            PropertyImagesRelationManager::class,
            PropertyInquiriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProperties::route('/'),
            'create' => Pages\CreateProperty::route('/create'),
            'edit' => Pages\EditProperty::route('/{record}/edit'),
        ];
    }
}