<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    protected $table = 'alternatif';

    protected $fillable = [
        'nama', 'kode', 'alamat', 'pemilik',
        'no_telp', 'keterangan', 'fasilitas_deskripsi',
    ];

    public function nilaiAlternatif(): HasMany
    {
        return $this->hasMany(NilaiAlternatif::class, 'alternatif_id');
    }

    public function hasilAhp(): HasMany
    {
        return $this->hasMany(HasilAhp::class, 'alternatif_id');
    }

    public function getNilai(int $kriteriaId): ?float
    {
        $nilai = $this->nilaiAlternatif
            ->where('kriteria_id', $kriteriaId)
            ->first();
        return $nilai ? (float) $nilai->nilai : null;
    }

    /**
     * Hitung nilai fasilitas otomatis dari jumlah item (dipisah koma).
     * Contoh: "Kamar mandi dalam, WiFi, AC" → 3
     * Maksimal 10.
     */
    public function hitungNilaiFasilitas(): int
    {
        if (empty($this->fasilitas_deskripsi)) return 0;
        $list = array_filter(array_map('trim', explode(',', $this->fasilitas_deskripsi)));
        return min(count($list), 10);
    }

    /**
     * Ambil daftar fasilitas sebagai array.
     */
    public function getFasilitasArray(): array
    {
        if (empty($this->fasilitas_deskripsi)) return [];
        return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas_deskripsi))));
    }
}