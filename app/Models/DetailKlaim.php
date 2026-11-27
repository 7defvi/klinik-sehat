<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailKlaim extends Model
{
    protected $table = 'detail_klaims';

    protected $fillable = [
        'id_detail_klaim',
        'klaim_asuransi_id',
        'jenis_biaya',
        'nominal_diajukan',
        'nominal_disetujui',
    ];

    public function klaimAsuransi(): BelongsTo
    {
        return $this->belongsTo(KlaimAsuransi::class, 'klaim_asuransi_id');
    }
}
