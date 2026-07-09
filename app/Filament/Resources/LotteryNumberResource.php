<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LotteryNumberResource\Pages;
use App\Models\LotteryNumber;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Forms\Components\{Select, TextInput, Section, Grid};
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\{EditAction, DeleteAction, BulkActionGroup, DeleteBulkAction};

class LotteryNumberResource extends Resource
{
    protected static ?string $model = LotteryNumber::class;
    
    // SEMBUNYIKAN dari sidebar navigasi utama untuk mencegah input data yang berantakan
    protected static bool $shouldRegisterNavigation = false; 

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Detail Angka')
                ->schema([
                    Grid::make(2)->schema([
                        Select::make('result_id')
                            ->relationship('result', 'period_number')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Hasil Undian (Periode)'),

                        Select::make('category')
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
                            ->label('Kategori'),

                        TextInput::make('number_value')
                            ->required()
                            ->numeric()
                            ->maxLength(5)
                            ->label('Nilai Angka'),

                        TextInput::make('position')
                            ->numeric()
                            ->required()
                            ->label('Urutan'),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('result.period_number')
                    ->label('Periode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('number_value')
                    ->label('Angka')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'bola_merah' => 'danger',
                        'bola_kuning' => 'warning',
                        'bola_hijau' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => str_replace('_', ' ', ucwords($state))),
            ])
            ->defaultSort('result_id', 'desc')
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLotteryNumbers::route('/'),
            'edit' => Pages\EditLotteryNumber::route('/{record}/edit'),
        ];
    }
}