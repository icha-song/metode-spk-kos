<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                          // Nama kriteria, contoh: "Harga Sewa"
            $table->string('kode')->unique();                // Kode singkat, contoh: "C1", "C2"
            $table->enum('tipe', ['benefit', 'cost']);       // benefit = makin besar makin baik
                                                             // cost    = makin kecil makin baik
            $table->text('keterangan')->nullable();          // Deskripsi opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};