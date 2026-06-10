<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alternatif', function (Blueprint $table) {
            // Kolom untuk menyimpan deskripsi fasilitas teks bebas
            // Contoh: "Kamar mandi dalam, WiFi, AC, Lemari"
            $table->text('fasilitas_deskripsi')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('alternatif', function (Blueprint $table) {
            $table->dropColumn('fasilitas_deskripsi');
        });
    }
};