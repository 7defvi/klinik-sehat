<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailDiagnosis extends Model
{
    protected $table = 'detail_diagnoses';

    protected $fillable = [
        'id_detail',
        'pemeriksaan_id',
        'diagnosis_id',
        'jenis',
        'tgl_diubah',
        'status_aktif',
        'catatan_perubahan',
    ];

    protected $casts = [
        'tgl_diubah' => 'datetime',
        'status_aktif' => 'boolean',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class, 'diagnosis_id');
    }
}
