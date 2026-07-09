<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DrawScheduleResource\Pages;
use App\Models\DrawSchedule;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Illuminate\Validation\Rule;

class DrawScheduleResource extends Resource
{
    protected static ?string $model = DrawSchedule::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Jadwal Undian';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Jadwal')
                ->description('Atur jadwal undian lottery')
                ->schema([
                    // Grid 1: Jenis & Status
                    Grid::make(2)->schema([
                        Select::make('lottery_type_id')
                            ->relationship('type', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Jenis Undian')
                            ->helperText('Pilih jenis undian yang akan dijadwalkan')
                            ->live()
                            ->afterStateUpdated(function (Get $get, callable $set) {
                                // Auto-set waktu berdasarkan jenis
                                $typeId = $get('lottery_type_id');
                                if ($typeId) {
                                    $type = \App\Models\LotteryType::find($typeId);
                                    if ($type) {
                                        if (stripos($type->name, 'tolu') !== false) {
                                            $set('scheduled_time', '15:00');
                                        } elseif (stripos($type->name, 'lima') !== false) {
                                            $set('scheduled_time', '23:00');
                                        } elseif (stripos($type->name, 'bedford') !== false) {
                                            $set('scheduled_time', '18:00');
                                        }
                                    }
                                }
                            }),

                        Select::make('status')
                            ->options([
                                'scheduled' => '📅 Terjadwal',
                                'cancelled' => '❌ Dibatalkan',
                                'postponed' => '⏸️ Ditunda',
                            ])
                            ->default('scheduled')
                            ->required()
                            ->label('Status')
                            ->helperText('Status "Selesai" otomatis diatur saat hasil diinput'),
                    ]),

                    // Grid 2: Tanggal & Waktu
                    Grid::make(2)->schema([
                        DatePicker::make('scheduled_date')
                            ->required()
                            ->label('Tanggal Undian')
                            ->native(false)
                            ->displayFormat('d-m-Y')
                            ->minDate(now()->toDateString())
                            ->default(now()->toDateString()),

                        TimePicker::make('scheduled_time')
                            ->required()
                            ->seconds(false)
                            ->label('Waktu Undian')
                            ->native(false)
                            ->displayFormat('H:i')
                            ->default('15:00'),
                    ]),

                    // Catatan
                    Textarea::make('notes')
                        ->label('Catatan / Pengumuman')
                        ->placeholder('Contoh: "Tidak ada undian karena hari libur nasional"')
                        ->rows(3)
                        ->columnSpanFull()
                        ->helperText('Akan ditampilkan ke pengguna jika status dibatalkan atau ditunda'),

                    // Toggle Aktif
                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true)
                        ->helperText('Jadwal non-aktif tidak akan ditampilkan di countdown timer'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scheduled_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('scheduled_time')
                    ->label('Waktu')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('type.name')
                    ->label('Jenis Undian')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        stripos($state, 'tolu') !== false => 'warning',
                        stripos($state, 'lima') !== false => 'success',
                        stripos($state, 'bedford') !== false => 'info',
                        default => 'gray',
                    })
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'primary' => 'scheduled',
                        'danger' => 'cancelled',
                        'warning' => 'postponed',
                    ])
                    ->icons([
                        'heroicon-o-calendar' => 'scheduled',
                        'heroicon-o-x-circle' => 'cancelled',
                        'heroicon-o-pause-circle' => 'postponed',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'scheduled' => 'Terjadwal',
                        'cancelled' => 'Dibatalkan',
                        'postponed' => 'Ditunda',
                        default => $state,
                    }),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),

                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('lottery_type_id')
                    ->relationship('type', 'name')
                    ->label('Jenis Undian'),

                SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Terjadwal',
                        'cancelled' => 'Dibatalkan',
                        'postponed' => 'Ditunda',
                    ])
                    ->label('Status'),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->nullable(),

                Filter::make('scheduled_date')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal')->native(false),
                        DatePicker::make('until')->label('Sampai Tanggal')->native(false),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('scheduled_date', '>=', $date))
                            ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('scheduled_date', '<=', $date));
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('scheduled_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrawSchedules::route('/'),
            'create' => Pages\CreateDrawSchedule::route('/create'),
            'edit' => Pages\EditDrawSchedule::route('/{record}/edit'),
        ];
    }
}