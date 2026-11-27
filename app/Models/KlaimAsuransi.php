<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KlaimAsuransi extends Model
{
    protected $table = 'klaim_asuransis';

    protected $fillable = [
        'id_klaim',
        'pembayaran_id',
        'polis_asuransi_id',
        'tgl_pengajuan',
        'total_diajukan',
        'total_disetujui',
        'status_klaim',
        'catatan_verifikasi',
    ];

    protected $casts = [
        'tgl_pengajuan' => 'date',
    ];

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function polisAsuransi(): BelongsTo
    {
        return $this->belongsTo(PolisAsuransi::class, 'polis_asuransi_id');
    }

    public function detailKlaims(): HasMany
    {
        return $this->hasMany(DetailKlaim::class, 'klaim_asuransi_id');
    }
}
