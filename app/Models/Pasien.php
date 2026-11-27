<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'id_pasien',
        'no_identitas',
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_telp',
        'tgl_lahir',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'pasien_id');
    }

    public function polisAsuransis(): HasMany
    {
        return $this->hasMany(PolisAsuransi::class, 'pasien_id');
    }
}
