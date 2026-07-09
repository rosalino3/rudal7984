<?php

namespace App\Console\Commands;

use App\Models\DrawSchedule;
use App\Models\LotteryType;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateDrawSchedules extends Command
{
    protected $signature = 'draws:generate-schedules {--days=30 : Number of days to generate}';
    
    protected $description = 'Generate draw schedules for Bola Tolu and Bola Lima';

    public function handle(): int
    {
        // FIX: Cast ke integer agar Carbon tidak error
        $days = (int) $this->option('days');
        
        $startDate = Carbon::today();
        $endDate = $startDate->copy()->addDays($days);

        $bolaTolu = LotteryType::where('name', 'like', '%Tolu%')->first();
        $bolaLima = LotteryType::where('name', 'like', '%Lima%')->first();

        if (!$bolaTolu || !$bolaLima) {
            $this->error('Lottery types not found. Please create "Bola Tolu" and "Bola Lima" first.');
            return Command::FAILURE;
        }

        $generated = 0;

        // Loop dari hari ini sampai endDate
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            
            // Bola Tolu - 15:00 (3 PM)
            if ($this->createSchedule($bolaTolu, $date->copy(), '15:00:00')) {
                $generated++;
            }

            // Bola Lima - 23:00 (11 PM)
            if ($this->createSchedule($bolaLima, $date->copy(), '23:00:00')) {
                $generated++;
            }
        }

        $this->info("✓ Successfully generated {$generated} draw schedules for the next {$days} days.");

        return Command::SUCCESS;
    }

    private function createSchedule($lotteryType, $date, $time): bool
    {
        // Skip jika jadwal sudah ada
        if (DrawSchedule::where('lottery_type_id', $lotteryType->id)
            ->where('scheduled_date', $date->format('Y-m-d'))
            ->where('scheduled_time', $time)
            ->exists()) {
            return false;
        }

        DrawSchedule::create([
            'lottery_type_id' => $lotteryType->id,
            'scheduled_date' => $date->format('Y-m-d'),
            'scheduled_time' => $time,
            'status' => 'scheduled',
            'is_active' => true,
        ]);

        return true;
    }
}