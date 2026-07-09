<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LotteryResult;
use App\Models\LotteryType;
use App\Models\DrawSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Display the home page with lottery results
     */
    public function index(Request $request)
    {
        // 1. Validate input
        $validated = $request->validate([
            'draw_date' => 'nullable|date',
            'lottery_type_id' => 'nullable|integer|exists:lottery_types,id',
        ]);

        // 2. Get cached data
        $data = $this->getCachedData($validated);

        // 3. Return view dengan data
        return view('pages.home', $data);
    }

    /**
     * Get cached data atau fetch dari database
     */
    private function getCachedData(array $validated): array
    {
        $cacheKey = 'home_data_' . md5(json_encode($validated));
        $cacheDuration = config('lottery.cache.home_results', 300);

        return Cache::remember($cacheKey, $cacheDuration, function() use ($validated) {
            return $this->buildDataArray($validated);
        });
    }

    /**
     * Build data array
     * 
     * LOGIC BARU:
     * - Jika TIDAK ada filter → Tampilkan HANYA hasil HARI INI
     * - Jika ADA filter → Tampilkan sesuai filter (tanggal/tipe)
     */
    private function buildDataArray(array $validated): array
    {
        $hasFilter = !empty($validated['draw_date']) || !empty($validated['lottery_type_id']);

        // 1. Build query dasar
        $query = LotteryResult::where('status', 'completed');

        if ($hasFilter) {
            // MODE FILTER: Tampilkan sesuai pilihan user
            if (!empty($validated['draw_date'])) {
                $query->whereDate('draw_date', $validated['draw_date']);
            }
            if (!empty($validated['lottery_type_id'])) {
                $query->where('lottery_type_id', $validated['lottery_type_id']);
            }

            // Ambil semua hasil (bukan per type)
            $latestResults = $query->with([
                    'type',
                    'numbers' => fn($q) => $q->orderBy('position')
                ])
                ->latest('draw_date')
                ->latest('period_number')
                ->get()
                ->filter(fn($result) => $result->type !== null)
                ->values();
            } else {
                // MODE DEFAULT: HANYA HARI INI
                $today = now()->toDateString();
    
                // Ambil hasil terbaru per type untuk HARI INI
                $latestIds = LotteryResult::selectRaw('MAX(id) as id')
                    ->where('status', 'completed')
                    ->whereDate('draw_date', $today)
                    ->groupBy('lottery_type_id')
                    ->pluck('id');
    
                $latestResults = LotteryResult::with([
                        'type',
                        'numbers' => fn($q) => $q->orderBy('position')
                    ])
                    ->whereIn('id', $latestIds)
                    ->get()
                    ->filter(fn($result) => $result->type !== null)
                    // ⭐ UBAH DI SINI: Urutkan berdasarkan Waktu Undian (Jam paling malam/terbaru di atas)
                    ->sortByDesc(fn($r) => $r->draw_time ?? '00:00') 
                    ->values();
            }

        // 2. Get available dates for filter
        $availableDates = $this->getAvailableDates();

        // 3. Get available types for filter
        $availableTypes = $this->getAvailableTypes();

        // 4. Get next draw schedules
        $nextDraws = $this->getNextDrawSchedules();

        // 5. Return ARRAY
        return [
            'latestResults' => $latestResults,
            'availableDates' => $availableDates,
            'availableTypes' => $availableTypes,
            'nextDraws' => $nextDraws,
            'hasFilter' => $hasFilter,
            'filterDate' => $validated['draw_date'] ?? null,
            'filterTypeId' => $validated['lottery_type_id'] ?? null,
        ];
    }

    /**
     * Get available lottery types for filter dropdown
     */
    private function getAvailableTypes()
    {
        $cacheDuration = config('lottery.cache.available_dates', 3600);

        return Cache::remember('available_lottery_types', $cacheDuration, function() {
            return LotteryType::where('is_active', true)
                ->orderBy('display_priority')
                ->orderBy('name')
                ->get(['id', 'name', 'display_priority']);
        });
    }

    /**
     * Get available dates for filter dropdown
     */
    private function getAvailableDates()
    {
        $cacheDuration = config('lottery.cache.available_dates', 3600);
        $limit = config('lottery.available_dates_limit', 30);

        return Cache::remember('available_draw_dates', $cacheDuration, function() use ($limit) {
            return LotteryResult::where('status', 'completed')
                ->select('draw_date')
                ->distinct()
                ->orderBy('draw_date', 'desc')
                ->limit($limit)
                ->pluck('draw_date');
        });
    }

    /**
     * Get next draw schedules
     */
    private function getNextDrawSchedules(): array
    {
        $cacheDuration = config('lottery.cache.next_draws', 60);

        return Cache::remember('next_draws', $cacheDuration, function() {
            $now = Carbon::now();

            $schedules = DrawSchedule::with('type')
                ->where('is_active', true)
                ->where('status', 'scheduled')
                ->where(function($q) use ($now) {
                    $q->where('scheduled_date', '>', $now->toDateString())
                      ->orWhere(function($subQ) use ($now) {
                          $subQ->whereDate('scheduled_date', $now->toDateString())
                               ->whereTime('scheduled_time', '>', $now->format('H:i'));
                      });
                })
                ->orderBy('scheduled_date', 'asc')
                ->orderBy('scheduled_time', 'asc')
                ->limit(3)
                ->get();

            return $schedules->map(function($schedule) {
                $scheduleDateTime = Carbon::parse($schedule->scheduled_date)
                    ->setTimeFromTimeString($schedule->scheduled_time);
                
                $countdown = $this->calculateCountdown($scheduleDateTime);

                return [
                    'type' => $schedule->type,
                    'scheduled_date' => $schedule->scheduled_date->format('Y-m-d'),
                    'scheduled_time' => $schedule->scheduled_time,
                    'datetime' => $scheduleDateTime,
                    'notes' => $schedule->notes,
                    'countdown' => $countdown,
                ];
            })->toArray();
        });
    }

    /**
     * Calculate countdown to target date
     */
    private function calculateCountdown(Carbon $targetDate): array
    {
        $now = Carbon::now();
        $totalSeconds = $targetDate->timestamp - $now->timestamp;

        if ($totalSeconds <= 0) {
            return [
                'days' => 0,
                'hours' => 0,
                'minutes' => 0,
                'seconds' => 0,
                'total_seconds' => 0,
                'is_past' => true,
            ];
        }

        return [
            'days' => (int) floor($totalSeconds / 86400),
            'hours' => (int) floor(($totalSeconds % 86400) / 3600),
            'minutes' => (int) floor(($totalSeconds % 3600) / 60),
            'seconds' => (int) ($totalSeconds % 60),
            'total_seconds' => $totalSeconds,
            'is_past' => false,
        ];
    }
}