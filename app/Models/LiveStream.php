<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LiveStream extends Model
{
    protected $fillable = [
        'title',
        'youtube_url',
        'youtube_video_id',
        'description',
        'is_active',
        'scheduled_start',
        'scheduled_end',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'scheduled_start' => 'datetime',
        'scheduled_end' => 'datetime',
    ];

    /**
     * Extract YouTube Video ID dari URL
     */
    public static function extractVideoId(?string $url): ?string
{
    // Return null jika URL kosong atau null
    if (empty($url)) {
        return null;
    }

    // Format: https://www.youtube.com/watch?v=VIDEO_ID
    // Format: https://youtu.be/VIDEO_ID
    // Format: https://www.youtube.com/embed/VIDEO_ID
    // Format: https://www.youtube.com/live/VIDEO_ID
    
    $patterns = [
        '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/',
        '/youtu\.be\/([a-zA-Z0-9_-]+)/',
        '/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/',
        '/youtube\.com\/live\/([a-zA-Z0-9_-]+)/',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
    }

    return null;
}

    /**
     * Auto-extract video ID saat save
     */
    public function setYoutubeUrlAttribute($value)
    {
        $this->attributes['youtube_url'] = $value;
        $this->attributes['youtube_video_id'] = self::extractVideoId($value);
    }

    /**
     * Scope: Ambil yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Ambil yang sedang live sekarang
     */
    public function scopeCurrentlyLive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('scheduled_start')
                  ->orWhere('scheduled_start', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('scheduled_end')
                  ->orWhere('scheduled_end', '>=', now());
            });
    }

    /**
     * Get embed URL untuk iframe
     */
    public function getEmbedUrlAttribute(): string
    {
        if (!$this->youtube_video_id) {
            return '';
        }
        return "https://www.youtube.com/embed/{$this->youtube_video_id}?autoplay=1&rel=0";
    }

    /**
     * Cek apakah sedang live
     */
    public function getIsCurrentlyLiveAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->scheduled_start && $this->scheduled_start->isFuture()) {
            return false;
        }

        if ($this->scheduled_end && $this->scheduled_end->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Get status text
     */
    public function getStatusTextAttribute(): string
    {
        if (!$this->is_active) {
            return 'Nonaktif';
        }

        if ($this->scheduled_start && $this->scheduled_start->isFuture()) {
            return 'Akan Datang';
        }

        if ($this->scheduled_end && $this->scheduled_end->isPast()) {
            return 'Selesai';
        }

        return '🔴 LIVE';
    }
}