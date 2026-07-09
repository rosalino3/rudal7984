<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prize_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lottery_type_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('prize_amount', 15, 2)->nullable();
            $table->text('description')->nullable();
            $table->integer('match_count')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prize_categories');
    }
};
