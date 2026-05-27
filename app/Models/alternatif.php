<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Alternatif extends Model
{
    protected $table = 'alternatif';

    protected $fillable = [
        'nama',
        'kode',
        'alamat',
        'pemilik',
        'no_telp',
        'keterangan',
    ];

    // Nilai kos ini untuk setiap kriteria
    public function nilaiAlternatif(): HasMany
    {
        return $this->hasMany(nilaiAlternatif::class, 'alternatif_id');
    }

    // Hasil AHP kos ini
    public function hasilAhp(): HasMany
    {
        return $this->hasMany(HasilAhp::class, 'alternatif_id');
    }

    // Helper: ambil nilai untuk kriteria tertentu
    public function getNilai(int $kriteriaId): ?float
    {
        $nilai = $this->nilaiAlternatif
            ->where('kriteria_id', $kriteriaId)
            ->first();

        return $nilai ? (float) $nilai->nilai : null;
    }
}