<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PolisAsuransi extends Model
{
    protected $table = 'polis_asuransis';

    protected $fillable = [
        'id_polis',
        'pasien_id',
        'asuransi_id',
        'no_polis',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function asuransi(): BelongsTo
    {
        return $this->belongsTo(Asuransi::class, 'asuransi_id');
    }

    public function klaimAsuransis(): HasMany
    {
        return $this->hasMany(KlaimAsuransi::class, 'polis_asuransi_id');
    }
}
