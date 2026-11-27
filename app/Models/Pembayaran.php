<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = [
        'id_pembayaran',
        'kunjungan_id',
        'total_biaya',
        'ditanggung_asuransi',
        'ditanggung_pasien',
        'jumlah_dibayar_pasien',
        'status_pembayaran',
        'status_transaksi',
        'metode_bayar',
        'tgl_pembayaran',
        'tgl_tutup',
        'catatan_tinjauan',
    ];

    protected $casts = [
        'tgl_pembayaran' => 'datetime',
        'tgl_tutup' => 'datetime',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function klaimAsuransis(): HasMany
    {
        return $this->hasMany(KlaimAsuransi::class, 'pembayaran_id');
    }

    /**
     * Sinkronisasi ulang tanggungan asuransi, tanggungan pasien, dan status pembayaran
     * berdasarkan seluruh klaim terkait dan total biaya aktual.
     */
    public function sinkronisasiStatusPembayaran(): void
    {
        $this->load('klaimAsuransis', 'kunjungan.pemeriksaan.detailTindakans', 'kunjungan.pemeriksaan.reseps.detailReseps');

        $rincian = $this->kunjungan->hitungRincianBiaya();
        $totalBiaya = (float) $rincian['Total'];
        $totalDisetujuiAsuransi = (float) $this->klaimAsuransis
            ->whereIn('status_klaim', ['Disetujui', 'Disetujui Sebagian'])
            ->sum('total_disetujui');

        $ditanggungAsuransi = min($totalBiaya, $totalDisetujuiAsuransi);
        $ditanggungPasien = max(0.0, $totalBiaya - $ditanggungAsuransi);
        $dibayarPasien = (float) $this->jumlah_dibayar_pasien;

        $masihMenungguKlaim = $this->klaimAsuransis->where('status_klaim', 'Diajukan')->isNotEmpty();

        if ($masihMenungguKlaim) {
            $statusPembayaran = 'Menunggu Klaim';
        } elseif ($ditanggungPasien <= $dibayarPasien) {
            $statusPembayaran = 'Lunas';
        } else {
            $statusPembayaran = 'Belum Lunas';
        }

        $this->update([
            'total_biaya' => $totalBiaya,
            'ditanggung_asuransi' => $ditanggungAsuransi,
            'ditanggung_pasien' => $ditanggungPasien,
            'status_pembayaran' => $statusPembayaran,
            'tgl_pembayaran' => $statusPembayaran === 'Lunas' && !$this->tgl_pembayaran ? now() : $this->tgl_pembayaran,
        ]);
    }
}
