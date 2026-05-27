<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pairwise', function (Blueprint $table) {
            $table->id();

            // Kriteria baris (i) dibandingkan dengan kriteria kolom (j)
            $table->foreignId('kriteria_baris_id')
                  ->constrained('kriteria')
                  ->onDelete('cascade');
            $table->foreignId('kriteria_kolom_id')
                  ->constrained('kriteria')
                  ->onDelete('cascade');

            // Nilai perbandingan: skala Saaty 1/9 s.d. 9
            // Disimpan sebagai desimal, contoh: 3, 5, 0.333 (= 1/3)
            $table->decimal('nilai', 10, 6);

            $table->timestamps();

            // Setiap pasang kriteria hanya boleh ada satu nilai
            $table->unique(['kriteria_baris_id', 'kriteria_kolom_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pairwise');
    }
};