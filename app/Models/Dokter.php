<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $table = 'dokters';

    protected $fillable = [
        'id_dokter',
        'nama_dokter',
        'spesialis',
        'tarif_konsultasi',
        'status_kehadiran',
    ];

    public function jadwalPraktiks(): HasMany
    {
        return $this->hasMany(JadwalPraktik::class, 'dokter_id');
    }

    public function kehadiranDokters(): HasMany
    {
        return $this->hasMany(KehadiranDokter::class, 'dokter_id');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'dokter_id');
    }
}
