<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LotteryTypeResource\Pages;
use App\Models\LotteryType;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class LotteryTypeResource extends Resource
{
    protected static ?string $model = LotteryType::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Jenis Undian';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Jenis Undian')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->label('Nama Jenis')
                        ->helperText('Gunakan "Bola Tolu", "Bola Lima", atau "Bedford"')
                        ->placeholder('Contoh: Bola Tolu'),

                    Textarea::make('description')
                        ->columnSpanFull()
                        ->label('Deskripsi')
                        ->placeholder('Deskripsi singkat jenis undian ini'),

                    TextInput::make('display_priority')
                        ->numeric()
                        ->default(99)
                        ->label('Urutan Tampilan')
                        ->helperText('Angka lebih kecil muncul lebih dulu di halaman depan')
                        ->minValue(1)
                        ->maxValue(999),

                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true)
                        ->helperText('Jenis non-aktif tidak akan muncul di hasil undian'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_priority')
                    ->label('Urutan')
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Jenis')
                    ->weight('bold'),

                TextColumn::make('description')
                    ->limit(50)
                    ->label('Deskripsi'),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),

                TextColumn::make('results_count')
                    ->counts('results')
                    ->label('Total Undian')
                    ->badge()
                    ->color('success'),

                TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Dibuat')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('display_priority')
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
            'index' => Pages\ListLotteryTypes::route('/'),
            'create' => Pages\CreateLotteryType::route('/create'),
            'edit' => Pages\EditLotteryType::route('/{record}/edit'),
        ];
    }
}