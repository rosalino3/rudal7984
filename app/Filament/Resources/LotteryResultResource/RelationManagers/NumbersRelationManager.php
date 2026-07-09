<?php

namespace App\Filament\Resources\LotteryResultResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;

class NumbersRelationManager extends RelationManager
{
    protected static string $relationship = 'numbers';

    protected static ?string $recordTitleAttribute = 'number_value';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Section::make('Number Details')
                ->schema([
                    Forms\Components\Select::make('category')
                        ->options([
                            'bola_merah' => 'Bola Merah',
                            'bola_kuning' => 'Bola Kuning',
                            'bola_hijau' => 'Bola Hijau',
                            'bola_1' => 'Bola I',
                            'bola_2' => 'Bola II',
                            'bola_3' => 'Bola III',
                            'hiburan_1' => 'Hiburan I',
                            'hiburan_2' => 'Hiburan II',
                        ])
                        ->required()
                        ->searchable()
                        ->label('Category')
                        ->helperText('Select the category for this number'),

                    Forms\Components\TextInput::make('number_value')
                        ->required()
                        ->label('Number Value')
                        ->placeholder('e.g. 0941 or 86275')
                        ->helperText('Enter 4 digits for Bola Tolu, 5 digits for Bola Lima'),

                    Forms\Components\TextInput::make('position')
                        ->numeric()
                        ->required()
                        ->label('Position')
                        ->helperText('Order number (1, 2, 3, etc.)'),

                    Forms\Components\TextInput::make('color')
                        ->maxLength(50)
                        ->label('Color')
                        ->placeholder('e.g. red, yellow, green')
                        ->helperText('Optional: color identifier'),
                ]),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position')
                    ->label('#')
                    ->sortable()
                    ->width('60px'),

                Tables\Columns\TextColumn::make('number_value')
                    ->label('Number')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'bola_merah' => 'danger',
                        'bola_kuning' => 'warning',
                        'bola_hijau' => 'success',
                        'bola_1', 'bola_2', 'bola_3' => 'primary',
                        'hiburan_1' => 'info',
                        'hiburan_2' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'bola_merah' => 'Bola Merah',
                        'bola_kuning' => 'Bola Kuning',
                        'bola_hijau' => 'Bola Hijau',
                        'bola_1' => 'Bola I',
                        'bola_2' => 'Bola II',
                        'bola_3' => 'Bola III',
                        'hiburan_1' => 'Hiburan I',
                        'hiburan_2' => 'Hiburan II',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('color')
                    ->label('Color')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('position', 'asc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add Number'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}