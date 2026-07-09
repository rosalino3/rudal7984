<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LotteryResultResource\Pages;
use App\Models\LotteryResult;
use App\Models\LotteryType;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Components\{
    Select,
    TextInput,
    DatePicker,
    TimePicker,
    Section,
    Grid,
    Repeater,
    Placeholder
};
use Filament\Tables\Table;
use Filament\Tables\Columns\{TextColumn, BadgeColumn};
use Filament\Tables\Actions\{EditAction, DeleteAction, BulkActionGroup, DeleteBulkAction};
use Illuminate\Database\Eloquent\Builder;

class LotteryResultResource extends Resource
{
    protected static ?string $model = LotteryResult::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Hasil Undian';
    protected static ?string $modelLabel = 'Hasil Undian';
    protected static ?int $navigationSort = 1;

    /**
     * Daftar label kategori bola, dipusatkan di satu tempat
     * supaya Select, itemLabel, dan validasi selalu konsisten.
     */
    protected static function categoryLabels(): array
    {
        return [
            'bola_1'      => 'Bola I',
            'bola_2'      => 'Bola II',
            'bola_3'      => 'Bola III',
            'bola_4'      => 'Bola IV',
            'bola_5'      => 'Bola V',
            'bola_merah'  => '🔴 Bola Merah',
            'bola_kuning' => '🟡 Bola Kuning',
            'bola_hijau'  => '🟢 Bola Hijau',
            'hiburan_1'   => '🎁 Hiburan I',
            'hiburan_2'   => '🎁 Hiburan II',
        ];
    }

    /**
     * Kategori yang hanya boleh muncul tepat 1 kali per periode undian.
     */
    protected static function singleInstanceCategories(): array
    {
        return [
            'bola_1', 'bola_2', 'bola_3', 'bola_4', 'bola_5',
            'bola_merah', 'bola_kuning', 'bola_hijau',
        ];
    }

    /**
     * Mendapatkan jumlah digit yang diharapkan berdasarkan jenis undian.
     * - Bola Tolu & Bedford = 4 digit
     * - Bola Lima = 5 digit
     */
    protected static function getExpectedDigitLength(?int $typeId): int
    {
        if (!$typeId) {
            return 4; // default
        }

        return self::resolveDigitLength(LotteryType::find($typeId));
    }

    /**
     * Sama seperti getExpectedDigitLength(), tapi menerima model yang sudah
     * di-fetch supaya tidak query berkali-kali untuk hal yang sama.
     */
    protected static function resolveDigitLength(?LotteryType $type): int
    {
        if (!$type) {
            return 4;
        }

        return stripos($type->name, 'lima') !== false ? 5 : 4;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Utama Undian')
                ->description('Isi data dasar periode dan waktu undian')
                ->schema([
                    Grid::make(2)->schema([
                        Select::make('lottery_type_id')
                            ->relationship('type', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Jenis Undian')
                            ->live() // ⭐ Agar form angka bisa bereaksi ke jenis undian
                            ->helperText('Pilih jenis undian (Bola Tolu/Bedford = 4 digit, Bola Lima = 5 digit)'),

                        TextInput::make('period_number')
                            ->required()
                            ->numeric()
                            ->label('Periode / No. Sorteiu')
                            ->placeholder('Contoh: 125'),

                        DatePicker::make('draw_date')
                            ->required()
                            ->label('Tanggal Undian')
                            ->displayFormat('d-m-Y')
                            ->default(now()->toDateString()),

                        TimePicker::make('draw_time')
                            ->label('Waktu Undian')
                            ->seconds(false)
                            ->displayFormat('H:i'),
                    ]),

                    Select::make('status')
                        ->options([
                            'pending'   => 'Menunggu (Pending)',
                            'completed' => 'Selesai (Completed)',
                        ])
                        ->default('pending')
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Input Angka Hasil Undian')
                ->description('Masukkan semua angka yang keluar pada periode ini')
                ->schema([
                    Repeater::make('numbers')
    ->relationship('numbers')

    ->schema([

        Grid::make(3)
            ->schema([

                Select::make('category')
                    ->label('Kategori Bola')
                    ->options(self::categoryLabels())
                    ->required()
                    ->searchable()
                    ->live()
                    ->columnSpanFull(),


                TextInput::make('number_value')
                    ->label('Nilai Angka')
                    ->required()
                    ->placeholder('Contoh: 0123')
                    ->maxLength(5)
                    ->regex('/^[0-9]+$/')
                    ->live()
                    ->columnSpanFull(),


                TextInput::make('position')
                    ->label('Urutan')
                    ->numeric()
                    ->default(1)
                    ->disabled()
                    ->dehydrated(true),

            ]),

    ])

    ->columns(1)

    ->addActionLabel('➕ Tambah Angka Hasil')

    ->reorderable()

    ->collapsible()

    ->deletable()

    ->defaultItems(0)

    ->minItems(0)

    /**
     * Jangan membuat record kosong
     */
    ->mutateRelationshipDataBeforeCreateUsing(function(array $data){

        if(
            empty($data['category']) ||
            empty($data['number_value'])
        ){

            return [];

        }


        return $data;

    })


    /**
     * Jangan update record kosong
     */
    ->mutateRelationshipDataBeforeSaveUsing(function(array $data){

        if(
            empty($data['category']) ||
            empty($data['number_value'])
        ){

            return [];

        }


        return $data;

    })


    /**
     * Label item repeater
     */
    ->itemLabel(function(array $state): ?string {


        $category =
            $state['category'] ?? null;


        $number =
            $state['number_value'] ?? '----';


        $position =
            $state['position'] ?? '-';



        if(!$category){

            return "Urutan {$position} - Belum diisi";

        }



        $label =
            self::categoryLabels()[$category]
            ??
            $category;



        return "{$position}. {$label} : {$number}";


    })


    ->columnSpanFull()


    /**
     * Validasi data angka
     */
    ->rules([

        function(Get $get){

            return function(
                string $attribute,
                $value,
                \Closure $fail
            ) use ($get){


                if(!is_array($value)){

                    return;

                }


                $numbers = collect($value)
                    ->filter(function($item){

                        return
                            !empty($item['category'])
                            &&
                            !empty($item['number_value']);

                    });



                if($numbers->isEmpty()){

                    return;

                }



                /**
                 * Tentukan digit berdasarkan jenis undian
                 */

                $typeId =
                    $get('lottery_type_id');


                $type =
                    $typeId
                    ? LotteryType::find($typeId)
                    : null;



                $digitLength =
                    self::resolveDigitLength($type);



                $singleCategories =
                    self::singleInstanceCategories();



                $categoryCount=[];



                foreach($numbers as $item){


                    $category =
                        $item['category'];


                    $number =
                        $item['number_value'];



                    /**
                     * Validasi jumlah digit
                     */

                    if(
                        strlen($number)
                        !=
                        $digitLength
                    ){

                        $fail(
                            "Angka {$number} harus {$digitLength} digit."
                        );

                        return;

                    }



                    /**
                     * Kategori hanya satu kali
                     */

                    if(
                        in_array(
                            $category,
                            $singleCategories,
                            true
                        )
                    ){

                        $categoryCount[$category] =
                            ($categoryCount[$category] ?? 0)+1;

                    }


                }



                foreach($categoryCount as $category=>$count){


                    if($count > 1){


                        $label =
                            self::categoryLabels()[$category]
                            ??
                            $category;


                        $fail(
                            "{$label} hanya boleh satu angka."
                        );


                    }

                }



                /**
                 * Hiburan maksimal 10
                 */

                $hiburan1 =
                    $numbers
                    ->where(
                        'category',
                        'hiburan_1'
                    )
                    ->count();



                $hiburan2 =
                    $numbers
                    ->where(
                        'category',
                        'hiburan_2'
                    )
                    ->count();



                if($hiburan1 > 10){

                    $fail(
                        "Hiburan I maksimal 10 angka."
                    );

                }



                if($hiburan2 > 10){

                    $fail(
                        "Hiburan II maksimal 10 angka."
                    );

                }


            };

        },

    ])
    // ❌ HAPUS SEMUA mutateRelationshipData method
    // Mereka menyebabkan error tipe data
    ->rules([
        function (Get $get): \Closure {
            return function (string $attribute, $value, \Closure $fail) use ($get) {
                $numbers = is_array($value) ? $value : [];
                
                // Filter hanya item yang lengkap
                $validNumbers = collect($numbers)
                    ->filter(fn ($item) => !empty($item['category']) && !empty($item['number_value']))
                    ->toArray();

                // Skip validasi jika tidak ada data valid
                if (empty($validNumbers)) {
                    return;
                }

                $typeId = $get('lottery_type_id');
                $type = $typeId ? LotteryType::find($typeId) : null;
                $expectedDigits = self::resolveDigitLength($type);
                $typeName = $type?->name ?? '';

                $hiburan1Count = 0;
                $hiburan2Count = 0;
                $singleCounts  = [];
                $singleCategories = self::singleInstanceCategories();

                foreach ($validNumbers as $num) {
                    $cat = $num['category'];
                    $val = $num['number_value'];

                    if ($typeName) {
                        $len = strlen((string) $val);
                        if ($len !== $expectedDigits) {
                            $fail("Angka '{$val}' memiliki {$len} digit, seharusnya tepat {$expectedDigits} digit untuk {$typeName}.");
                            return;
                        }
                    }

                    if ($cat === 'hiburan_1') {
                        $hiburan1Count++;
                    } elseif ($cat === 'hiburan_2') {
                        $hiburan2Count++;
                    } elseif (in_array($cat, $singleCategories, true)) {
                        $singleCounts[$cat] = ($singleCounts[$cat] ?? 0) + 1;
                    }
                }

                if ($hiburan1Count > 10) {
                    $fail("Hiburan I maksimal 10 angka. Saat ini ada {$hiburan1Count} angka.");
                }

                if ($hiburan2Count > 10) {
                    $fail("Hiburan II maksimal 10 angka. Saat ini ada {$hiburan2Count} angka.");
                }

                foreach ($singleCounts as $cat => $count) {
                    if ($count > 1) {
                        $label = self::categoryLabels()[$cat] ?? $cat;
                        $fail("{$label} hanya boleh diisi 1 angka, saat ini ada {$count} angka.");
                    }
                }
            };
        },
    ]),

                    Section::make('📋 Aturan Jumlah Angka & Digit')
                        ->description('Pastikan jumlah angka dan digit sesuai dengan aturan berikut')
                        ->schema([
                            Placeholder::make('info')
                                ->content('
                                    <div class="space-y-2 text-sm">
                                        <div class="flex items-center gap-2">
                                            <span class="text-blue-500">🎯</span>
                                            <span><strong>Bola Tolu & Bedford:</strong> Tepat <strong>4 digit</strong> (contoh: 0123, 9876)</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-blue-500">🎯</span>
                                            <span><strong>Bola Lima:</strong> Tepat <strong>5 digit</strong> (contoh: 09876, 12345)</span>
                                        </div>
                                        <hr class="my-2 border-gray-300 dark:border-gray-600">
                                        <div class="flex items-center gap-2">
                                            <span class="text-green-500">✅</span>
                                            <span><strong>Bola I, II, III, IV, V:</strong> Masing-masing 1 angka</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-green-500">✅</span>
                                            <span><strong>Bola Merah, Kuning, Hijau:</strong> Masing-masing 1 angka</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-amber-500">⚠️</span>
                                            <span><strong>Hiburan I:</strong> Maksimal <strong>10 angka</strong></span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-amber-500">⚠️</span>
                                            <span><strong>Hiburan II:</strong> Maksimal <strong>10 angka</strong></span>
                                        </div>
                                    </div>
                                ')
                                ->columnSpanFull(),
                        ])
                        ->collapsible()
                        ->collapsed()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('type.name')
                ->label('Jenis')
                ->searchable()
                ->badge()
                ->color(fn (string $state): string => match (true) {
                    stripos($state, 'tolu') !== false    => 'warning',
                    stripos($state, 'lima') !== false    => 'success',
                    stripos($state, 'bedford') !== false => 'info',
                    default                              => 'gray',
                }),

            TextColumn::make('period_number')
                ->label('Periode')
                ->sortable()
                ->searchable()
                ->weight('bold'),

            TextColumn::make('draw_date')
                ->label('Tanggal')
                ->date('d-m-Y')
                ->sortable(),

            TextColumn::make('draw_time')
                ->label('Waktu')
                ->time('H:i'),

            BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'completed',
                ])
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'pending'   => 'Menunggu',
                    'completed' => 'Selesai',
                    default     => $state,
                }),

            TextColumn::make('numbers_count')
                ->label('Jml Angka')
                ->counts('numbers')
                ->badge()
                ->color('primary'),
        ])
        ->defaultSort('draw_date', 'desc')
        ->modifyQueryUsing(fn (Builder $query) => $query->orderByDesc('period_number'))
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
            'index'  => Pages\ListLotteryResults::route('/'),
            'create' => Pages\CreateLotteryResult::route('/create'),
            'edit'   => Pages\EditLotteryResult::route('/{record}/edit'),
        ];
    }
}