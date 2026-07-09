<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DrawSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'lottery_type_id',
        'scheduled_date',
        'scheduled_time',
        'status',
        'notes',
        'completed_at',
        'is_active',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'scheduled_time' => 'string',
        'completed_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function type(): BelongsTo
    {
        return $this->belongsTo(LotteryType::class, 'lottery_type_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeUpcoming($query)
    {
        $now = Carbon::now();
        
        return $query->where('is_active', true)
            ->where('status', 'scheduled')
            ->where(function($q) use ($now) {
                $q->where('scheduled_date', '>', $now->toDateString())
                  ->orWhere(function($subQ) use ($now) {
                      $subQ->whereDate('scheduled_date', $now->toDateString())
                           ->whereTime('scheduled_time', '>', $now->format('H:i'));
                  });
            });
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_date', now()->toDateString());
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getDatetimeAttribute(): Carbon
    {
        return Carbon::parse($this->scheduled_date)
            ->setTimeFromTimeString($this->scheduled_time);
    }

    public function getFormattedDateTimeAttribute(): string
    {
        return $this->scheduled_date->format('d M Y') . ' ' . 
               Carbon::parse($this->scheduled_time)->format('H:i');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isScheduled(): bool
    {
        return $this->status === 'scheduled';
    }

    public function isUpcoming(): bool
    {
        return $this->datetime->isFuture() && $this->is_active && $this->isScheduled();
    }
    // app/Models/DrawSchedule.php

public function result()
{
    return $this->hasOne(LotteryResult::class, 'lottery_type_id', 'lottery_type_id')
        ->whereDate('draw_date', $this->scheduled_date);
}

public function hasResult(): bool
{
    return $this->result()->exists();
}

public function isPast(): bool
{
    $now = Carbon::now();
    $scheduleTime = Carbon::parse($this->scheduled_date)
        ->setTimeFromTimeString($this->scheduled_time);
    
    return $scheduleTime->isPast();
}

public function getStatusDisplayAttribute(): string
{
    if ($this->hasResult()) {
        return 'Selesai';
    } elseif ($this->isPast()) {
        return 'Belum Ada Hasil';
    } else {
        return 'Akan Datang';
    }
}
}