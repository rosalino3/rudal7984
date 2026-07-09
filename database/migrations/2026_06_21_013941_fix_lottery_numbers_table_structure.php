<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lottery_numbers', function (Blueprint $table) {
            // Ubah category: NOT NULL dengan default
            $table->string('category', 50)->default('bola_1')->change();
            
            // Ubah number_value: NOT NULL dengan default
            $table->string('number_value', 10)->default('0000')->change();
            
            // Ubah position: NOT NULL dengan default
            $table->integer('position')->default(1)->change();
        });
    }

    public function down(): void
    {
        Schema::table('lottery_numbers', function (Blueprint $table) {
            $table->string('category', 50)->nullable()->default(null)->change();
            $table->string('number_value', 10)->nullable()->default(null)->change();
            $table->integer('position')->nullable()->default(null)->change();
        });
    }
};