<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Fungsi: Menambahkan kolom display_priority ke tabel lottery_types
     */
    public function up(): void
    {
        Schema::table('lottery_types', function (Blueprint $table) {
            // Tambahkan kolom display_priority
            $table->integer('display_priority')
                ->default(99)              // Default value jika tidak diisi
                ->after('is_active')       // Posisi kolom setelah 'is_active'
                ->comment('Urutan tampilan di halaman depan (angka kecil muncul dulu)');
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Fungsi: Menghapus kolom display_priority jika migration di-rollback
     */
    public function down(): void
    {
        Schema::table('lottery_types', function (Blueprint $table) {
            $table->dropColumn('display_priority');
        });
    }
};