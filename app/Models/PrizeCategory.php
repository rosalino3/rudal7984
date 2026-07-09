<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrizeCategory extends Model
{
    protected $fillable = [
        'lottery_type_id',
        'name',
        'prize_amount',
        'description',
        'match_count',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(LotteryType::class, 'lottery_type_id');
    }
}
