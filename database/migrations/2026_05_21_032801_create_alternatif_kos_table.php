<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatif', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                          // Nama kos, contoh: "Kos Mawar"
            $table->string('kode')->unique();                // Kode singkat, contoh: "A1", "A2"
            $table->string('alamat')->nullable();            // Alamat kos
            $table->string('pemilik')->nullable();           // Nama pemilik / kontak
            $table->string('no_telp')->nullable();           // Nomor telepon
            $table->text('keterangan')->nullable();          // Info tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatif');
    }
};