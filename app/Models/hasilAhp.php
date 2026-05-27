<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilAhp extends Model
{
    protected $table = 'hasil_ahp';

    protected $fillable = [
        'alternatif_id',
        'skor',
        'ranking',
    ];

    protected $casts = [
        'skor'    => 'float',
        'ranking' => 'integer',
    ];

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}