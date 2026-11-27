<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemindahanDokter extends Model
{
    protected $table = 'pemindahan_dokters';

    protected $fillable = [
        'id_pemindahan',
        'kunjungan_id',
        'dokter_asal_id',
        'dokter_tujuan_id',
        'tgl_pindah',
        'alasan',
    ];

    protected $casts = [
        'tgl_pindah' => 'datetime',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function dokterAsal(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_asal_id');
    }

    public function dokterTujuan(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_tujuan_id');
    }
}
