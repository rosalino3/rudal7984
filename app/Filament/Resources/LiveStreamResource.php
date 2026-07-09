<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LiveStreamResource\Pages;
use App\Models\LiveStream;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Forms\Components\{TextInput, TextArea, DateTimePicker, Toggle, Section, Grid};
use Filament\Tables\Table;
use Filament\Tables\Columns\{TextColumn, IconColumn, BadgeColumn};
use Filament\Tables\Actions\{EditAction, DeleteAction, BulkActionGroup, DeleteBulkAction};

class LiveStreamResource extends Resource
{
    protected static ?string $model = LiveStream::class;
    protected static ?string $navigationIcon = 'heroicon-o-video-camera';
    protected static ?string $navigationLabel = 'Live Streaming';
    protected static ?string $modelLabel = 'Live Stream';
    protected static ?string $navigationGroup = 'Konten';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Live Stream')
                ->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->label('Judul Live')
                        ->placeholder('Contoh: Live Undian Bola Tolu - Periode 125'),

                    TextInput::make('youtube_url')
                        ->required()
                        ->url()
                        ->label('URL YouTube')
                        ->placeholder('https://www.youtube.com/watch?v=...')
                        ->helperText('Paste URL YouTube live stream. Video ID akan otomatis terdeteksi.')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            $videoId = LiveStream::extractVideoId($state);
                            if ($videoId) {
                                $set('youtube_video_id', $videoId);
                            }
                        }),

                    TextInput::make('youtube_video_id')
                        ->readOnly()
                        ->label('Video ID (Otomatis)')
                        ->helperText('Otomatis terdeteksi dari URL'),

                    TextArea::make('description')
                        ->label('Deskripsi')
                        ->rows(3)
                        ->placeholder('Deskripsi singkat tentang live stream ini...'),
                ]),

            Section::make('Pengaturan Tayang')
                ->schema([
                    Toggle::make('is_active')
                        ->label('Aktifkan Live Stream')
                        ->default(false)
                        ->helperText('Aktifkan untuk menampilkan di halaman live'),

                    Grid::make(2)->schema([
                        DateTimePicker::make('scheduled_start')
                            ->label('Mulai Tayang')
                            ->nullable()
                            ->helperText('Kosongkan jika langsung tayang'),

                        DateTimePicker::make('scheduled_end')
                            ->label('Selesai Tayang')
                            ->nullable()
                            ->helperText('Kosongkan jika tidak ada batas waktu'),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
{
    return $table->columns([
        TextColumn::make('title')
            ->label('Judul')
            ->searchable()
            ->limit(40)
            ->weight('bold'),

        TextColumn::make('youtube_video_id')
            ->label('Video ID')
            ->copyable()
            ->limit(15),

        // ✅ PERBAIKAN DI SINI
        BadgeColumn::make('is_active')
            ->label('Status')
            ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Nonaktif')
            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),

        TextColumn::make('scheduled_start')
            ->label('Mulai')
            ->dateTime('d/m/Y H:i')
            ->sortable(),

        TextColumn::make('scheduled_end')
            ->label('Selesai')
            ->dateTime('d/m/Y H:i')
            ->sortable(),

        TextColumn::make('created_at')
            ->label('Dibuat')
            ->dateTime('d/m/Y')
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),
    ])
    ->defaultSort('created_at', 'desc')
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
            'index' => Pages\ListLiveStreams::route('/'),
            'create' => Pages\CreateLiveStream::route('/create'),
            'edit' => Pages\EditLiveStream::route('/{record}/edit'),
        ];
    }
}