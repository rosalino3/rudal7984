<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LotteryType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
        'display_priority',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_priority' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function results(): HasMany
    {
        return $this->hasMany(LotteryResult::class);
    }

    public function prizeCategories(): HasMany
    {
        return $this->hasMany(PrizeCategory::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DrawSchedule::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_priority')->orderBy('name');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getIsBolaToluAttribute(): bool
    {
        return stripos($this->name, 'tolu') !== false;
    }

    public function getIsBolaLimaAttribute(): bool
    {
        return stripos($this->name, 'lima') !== false;
    }

    public function getIsBedfordAttribute(): bool
    {
        return stripos($this->name, 'bedford') !== false;
    }
}