<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    protected $table = 'reseps';

    protected $fillable = [
        'id_resep',
        'pemeriksaan_id',
        'tgl_resep',
        'status_tebus',
    ];

    protected $casts = [
        'tgl_resep' => 'date',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'resep_id');
    }
}
