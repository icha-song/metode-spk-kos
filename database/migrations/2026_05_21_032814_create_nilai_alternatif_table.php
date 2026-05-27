<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_alternatif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')
                  ->constrained('alternatif')
                  ->onDelete('cascade');
            $table->foreignId('kriteria_id')
                  ->constrained('kriteria')
                  ->onDelete('cascade');
            $table->decimal('nilai', 15, 4);                // Nilai aktual kos untuk kriteria ini
                                                             // contoh: harga = 500000, jarak = 1.5
            $table->timestamps();

            // Satu kos hanya boleh punya satu nilai per kriteria
            $table->unique(['alternatif_id', 'kriteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_alternatif');
    }
};