<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotteryResult extends Model
{
    protected $fillable = [
        'lottery_type_id',
        'draw_date',
        'period_number',
        'draw_time',
        'status',
    ];

    protected $casts = [
        'draw_date' => 'date',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(LotteryType::class, 'lottery_type_id');
    }

    public function numbers(): HasMany
    {
        return $this->hasMany(LotteryNumber::class, 'result_id');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest('draw_date')->latest('draw_time');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS - Grouped Numbers
    |--------------------------------------------------------------------------
    */

    public function getBolaToluNumbersAttribute()
    {
        return $this->numbers->filter(function($number) {
            return in_array($number->category, ['bola_merah', 'bola_kuning', 'bola_hijau']);
        })->take(10)->values();
    }

    public function getMainBallsAttribute()
{
    return $this->numbers->filter(function($number) {
        return in_array($number->category, ['bola_1', 'bola_2', 'bola_3', 'bola_4', 'bola_5']);
    })
    ->sortByDesc('position') // ⭐ Angka terakhir input muncul pertama
    ->take(5)
    ->values();
}

public function getHiburanOneAttribute()
{
    return $this->numbers->where('category', 'hiburan_1')
        ->sortByDesc('position') // ⭐ Angka terakhir input muncul pertama
        ->take(10)
        ->values();
}

public function getHiburanTwoAttribute()
{
    return $this->numbers->where('category', 'hiburan_2')
        ->sortByDesc('position') // ⭐ Angka terakhir input muncul pertama
        ->take(10)
        ->values();
}

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS - Formatted Data
    |--------------------------------------------------------------------------
    */

    public function getFormattedDrawDateAttribute(): string
    {
        return $this->draw_date?->format('d M Y') ?? '-';
    }

    public function getFormattedDrawTimeAttribute(): string
    {
        return $this->draw_time ?? '-';
    }

    public function getIsBolaToluAttribute(): bool
    {
        return $this->type?->is_bola_tolu ?? false;
    }

    public function getIsBolaLimaAttribute(): bool
    {
        return $this->type?->is_bola_lima ?? false;
    }

    // ⭐ TAMBAHKAN INI: Tentukan jumlah digit berdasarkan jenis undian
    public function getDigitLengthAttribute(): int
    {
        if ($this->is_bola_lima) {
            return 5; // Bola Lima = 5 digit
        }
        return 4; // Bola Tolu & Bedford = 4 digit
    }

    public function getNumberByCategory(string $category): ?LotteryNumber
    {
        return $this->numbers->firstWhere('category', $category);
    }

    public function getFormattedNumber(string $category, int $padding = 4): string
    {
        $number = $this->getNumberByCategory($category);
        
        if (!$number) {
            return str_repeat('-', $padding);
        }

        return str_pad($number->number_value, $padding, '0', STR_PAD_LEFT);
    }
}