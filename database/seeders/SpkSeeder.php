<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\NilaiAlternatif;

class SpkSeeder extends Seeder
{
    public function run(): void
    {
        // --- Kriteria ---
        $kriteriaData = [
            ['kode' => 'C1', 'nama' => 'Harga Sewa',       'tipe' => 'cost',    'keterangan' => 'Harga sewa per bulan (Rp)'],
            ['kode' => 'C2', 'nama' => 'Jarak ke Kampus',  'tipe' => 'cost',    'keterangan' => 'Jarak dari kos ke kampus (km)'],
            ['kode' => 'C3', 'nama' => 'Fasilitas',        'tipe' => 'benefit', 'keterangan' => 'Kelengkapan fasilitas (skala 1-5)'],
            ['kode' => 'C4', 'nama' => 'Keamanan',         'tipe' => 'benefit', 'keterangan' => 'Tingkat keamanan lingkungan (skala 1-5)'],
            ['kode' => 'C5', 'nama' => 'Kebersihan',       'tipe' => 'benefit', 'keterangan' => 'Kebersihan kos dan lingkungan (skala 1-5)'],
        ];

        foreach ($kriteriaData as $k) {
            Kriteria::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // --- Alternatif Kos ---
        $kosData = [
            ['kode' => 'A1', 'nama' => 'Kos Mawar',   'alamat' => 'Jl. Mawar No. 5',   'pemilik' => 'Bu Sari',  'no_telp' => '08111111111'],
            ['kode' => 'A2', 'nama' => 'Kos Melati',  'alamat' => 'Jl. Melati No. 12',  'pemilik' => 'Pak Budi', 'no_telp' => '08222222222'],
            ['kode' => 'A3', 'nama' => 'Kos Kenanga', 'alamat' => 'Jl. Kenanga No. 8',  'pemilik' => 'Bu Dewi',  'no_telp' => '08333333333'],
        ];

        foreach ($kosData as $k) {
            Alternatif::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // --- Nilai Alternatif ---
        // Format: [kode_kos, kode_kriteria, nilai]
        $nilaiData = [
            // Kos Mawar:   harga=500000, jarak=0.5km, fasilitas=4, keamanan=4, kebersihan=4
            ['A1', 'C1', 500000], ['A1', 'C2', 0.5], ['A1', 'C3', 4], ['A1', 'C4', 4], ['A1', 'C5', 4],
            // Kos Melati:  harga=750000, jarak=1.2km, fasilitas=5, keamanan=3, kebersihan=4
            ['A2', 'C1', 750000], ['A2', 'C2', 1.2], ['A2', 'C3', 5], ['A2', 'C4', 3], ['A2', 'C5', 4],
            // Kos Kenanga: harga=450000, jarak=2.0km, fasilitas=3, keamanan=5, kebersihan=3
            ['A3', 'C1', 450000], ['A3', 'C2', 2.0], ['A3', 'C3', 3], ['A3', 'C4', 5], ['A3', 'C5', 3],
        ];

        foreach ($nilaiData as [$kodeKos, $kodeKriteria, $nilai]) {
            $kos      = Alternatif::where('kode', $kodeKos)->first();
            $kriteria = Kriteria::where('kode', $kodeKriteria)->first();

            if ($kos && $kriteria) {
                NilaiAlternatif::updateOrCreate(
                    ['alternatif_id' => $kos->id, 'kriteria_id' => $kriteria->id],
                    ['nilai' => $nilai]
                );
            }
        }
    }
}