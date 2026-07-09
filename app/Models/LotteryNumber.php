<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class LotteryNumber extends Model
{
    protected $fillable = [
        'result_id',
        'category',
        'number_value',
        'position',
        'color',
    ];

    protected $casts = [
        'number_value' => 'string',
        'position' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */
    public function result(): BelongsTo
    {
        return $this->belongsTo(LotteryResult::class, 'result_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getFormattedValueAttribute(): string
    {
        return str_pad($this->number_value, 4, '0', STR_PAD_LEFT);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'bola_merah' => 'Bola Merah',
            'bola_kuning' => 'Bola Kuning',
            'bola_hijau' => 'Bola Hijau',
            'bola_1' => 'Bola I',
            'bola_2' => 'Bola II',
            'bola_3' => 'Bola III',
            'bola_4' => 'Bola IV',
            'bola_5' => 'Bola V',
            'hiburan_1' => 'Hiburan I',
            'hiburan_2' => 'Hiburan II',
            default => ucfirst(str_replace('_', ' ', $this->category ?? '')),
        };
    }

    public function getCategoryColorAttribute(): string
    {
        if ($this->color) {
            return $this->color;
        }

        return match($this->category) {
            'bola_merah' => 'red',
            'bola_kuning' => 'yellow',
            'bola_hijau' => 'green',
            'bola_1', 'bola_2', 'bola_3', 'bola_4', 'bola_5' => 'gold',
            'hiburan_1', 'hiburan_2' => 'gray',
            default => 'gray',
        };
    }

    public function getTextColorClassAttribute(): string
    {
        return match($this->category_color) {
            'red' => 'text-red-500',
            'yellow' => 'text-yellow-400',
            'green' => 'text-green-500',
            'gold' => 'text-[#d4af37]',
            'gray' => 'text-gray-400',
            default => 'text-[#d4af37]',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | MODEL EVENTS - SIMPLE & SAFE
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        // ⭐ 1. Auto-set position sebelum create
        static::creating(function ($number) {
            if (empty($number->position)) {
                $count = static::where('result_id', $number->result_id)->count();
                $number->position = $count + 1;
            }
        });

        // ⭐ 2. Auto-update position sebelum update
        static::updating(function ($number) {
            if (empty($number->position)) {
                $count = static::where('result_id', $number->result_id)
                    ->where('id', '!=', $number->id)
                    ->count();
                $number->position = $count + 1;
            }
        });

        // ⭐ 3. Clear cache setelah save/delete
        static::saved(function () {
            Cache::flush();
        });

        static::deleted(function () {
            Cache::flush();
        });

        // ⭐ 4. Cleanup row kosong setelah save
        static::saved(function () {
            self::cleanupEmptyRows();
        });
    }

    /**
     * Hapus semua row kosong dari database
     */
    private static function cleanupEmptyRows(): void
    {
        self::where(function ($query) {
            $query->whereNull('category')
                  ->orWhere('category', '')
                  ->orWhere('category', 'bola_1') // Default value
                  ->where(function ($q) {
                      $q->whereNull('number_value')
                        ->orWhere('number_value', '')
                        ->orWhere('number_value', '0000'); // Default value
                  });
        })->delete();
    }
}