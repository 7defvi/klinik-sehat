<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asuransi extends Model
{
    protected $table = 'asuransis';

    protected $fillable = [
        'id_asuransi',
        'nama_perusahaan',
        'kode_perusahaan',
    ];

    public function polisAsuransis(): HasMany
    {
        return $this->hasMany(PolisAsuransi::class, 'asuransi_id');
    }
}
