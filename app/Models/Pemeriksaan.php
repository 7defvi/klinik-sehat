<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaans';

    protected $fillable = [
        'id_pemeriksaan',
        'kunjungan_id',
        'keluhan',
        'hasil_pemeriksaan',
        'catatan',
        'biaya_pemeriksaan',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function detailDiagnoses(): HasMany
    {
        return $this->hasMany(DetailDiagnosis::class, 'pemeriksaan_id');
    }

    public function activeDiagnoses(): HasMany
    {
        return $this->hasMany(DetailDiagnosis::class, 'pemeriksaan_id')->where('status_aktif', true);
    }

    public function detailTindakans(): HasMany
    {
        return $this->hasMany(DetailTindakan::class, 'pemeriksaan_id');
    }

    public function reseps(): HasMany
    {
        return $this->hasMany(Resep::class, 'pemeriksaan_id');
    }
}
