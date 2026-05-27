<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    /**
     * Fix: Laravel salah pluralize "Kriteria" → "kriterium"
     * Dengan ini route model binding selalu pakai kolom "id"
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    protected $fillable = [
        'nama',
        'kode',
        'tipe',
        'keterangan',
    ];

    public function nilaiAlternatif(): HasMany
    {
        return $this->hasMany(NilaiAlternatif::class, 'kriteria_id');
    }

    public function pairwiseBaris(): HasMany
    {
        return $this->hasMany(Pairwise::class, 'kriteria_baris_id');
    }

    public function pairwiseKolom(): HasMany
    {
        return $this->hasMany(Pairwise::class, 'kriteria_kolom_id');
    }

    public function bobot(): HasMany
    {
        return $this->hasMany(BobotKriteria::class, 'kriteria_id');
    }

    public function isBenefit(): bool
    {
        return $this->tipe === 'benefit';
    }
}