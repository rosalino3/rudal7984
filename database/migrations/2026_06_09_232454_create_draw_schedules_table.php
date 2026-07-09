<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draw_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lottery_type_id')->constrained('lottery_types')->cascadeOnDelete();
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->enum('status', [
                'scheduled',
                'cancelled',
                'postponed',
                'completed',
            ])->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Index biasa (bukan unique) - nama lebih pendek
            $table->index(['scheduled_date', 'status'], 'draw_schedules_date_status_idx');
            
            // Unique constraint dengan nama pendek (max 64 karakter)
            $table->unique(
                ['lottery_type_id', 'scheduled_date', 'scheduled_time'],
                'draw_schedule_unique' // Nama pendek: 20 karakter ✓
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draw_schedules');
    }
};