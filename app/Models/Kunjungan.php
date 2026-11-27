<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kunjungan extends Model
{
    protected $table = 'kunjungans';

    protected $fillable = [
        'id_kunjungan',
        'pasien_id',
        'dokter_id',
        'tgl_kunjungan',
        'status_kunjungan',
        'biaya_pendaftaran',
        'no_antrian',
        'keluhan_awal',
    ];

    protected $casts = [
        'tgl_kunjungan' => 'date',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'kunjungan_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'kunjungan_id');
    }

    public function pemindahanDokters(): HasMany
    {
        return $this->hasMany(PemindahanDokter::class, 'kunjungan_id');
    }

    /**
     * Hitung rincian komponen biaya kunjungan (Pendaftaran, Pemeriksaan, Tindakan, Obat).
     */
    public function hitungRincianBiaya(): array
    {
        $biayaPendaftaran = (float) $this->biaya_pendaftaran;
        $pemeriksaan = $this->pemeriksaan;
        $biayaPemeriksaan = $pemeriksaan ? (float) $pemeriksaan->biaya_pemeriksaan : 0.0;
        $biayaTindakan = $pemeriksaan
            ? (float) $pemeriksaan->detailTindakans->sum('subtotal')
            : 0.0;

        $biayaObat = 0.0;
        if ($pemeriksaan) {
            foreach ($pemeriksaan->reseps as $resep) {
                if ($resep->status_tebus === 'Sudah Ditebus') {
                    $biayaObat += (float) $resep->detailReseps->sum('subtotal');
                }
            }
        }

        return [
            'Pendaftaran' => $biayaPendaftaran,
            'Pemeriksaan' => $biayaPemeriksaan,
            'Tindakan' => $biayaTindakan,
            'Obat' => $biayaObat,
            'Total' => $biayaPendaftaran + $biayaPemeriksaan + $biayaTindakan + $biayaObat,
        ];
    }
}
