<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lottery_numbers', function (Blueprint $table) {
            $table->string('number_value', 10)->nullable()->change();
            $table->string('category', 50)->nullable()->change();
            $table->integer('position')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('lottery_numbers', function (Blueprint $table) {
            $table->string('number_value', 10)->nullable(false)->change();
            $table->string('category', 50)->nullable(false)->change();
            $table->integer('position')->nullable(false)->change();
        });
    }
};