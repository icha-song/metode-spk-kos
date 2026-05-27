<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BobotKriteria extends Model
{
    protected $table = 'bobot_kriteria';

    protected $fillable = [
        'kriteria_id',
        'bobot',
        'lambda_max',
        'ci',
        'cr',
    ];

    protected $casts = [
        'bobot'      => 'float',
        'lambda_max' => 'float',
        'ci'         => 'float',
        'cr'         => 'float',
    ];

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}