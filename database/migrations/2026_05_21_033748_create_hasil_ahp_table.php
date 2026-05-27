<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menyimpan bobot tiap kriteria hasil perhitungan AHP
        Schema::create('bobot_kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')
                  ->constrained('kriteria')
                  ->onDelete('cascade');
            $table->decimal('bobot', 10, 6);    // Bobot prioritas (eigenvector), total = 1
            $table->decimal('lambda_max', 10, 6)->nullable();
            $table->decimal('ci', 10, 6)->nullable();  // Consistency Index
            $table->decimal('cr', 10, 6)->nullable();  // Consistency Ratio
            $table->timestamps();
        });

        // Menyimpan skor akhir dan ranking setiap kos
        Schema::create('hasil_ahp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')
                  ->constrained('alternatif')
                  ->onDelete('cascade');
            $table->decimal('skor', 10, 6);     // Skor akhir (0 - 1)
            $table->integer('ranking');          // Posisi ranking (1 = terbaik)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_ahp');
        Schema::dropIfExists('bobot_kriteria');
    }
};