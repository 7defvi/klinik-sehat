<?php

namespace App\Http\Controllers;

use App\Models\DetailKlaim;
use App\Models\KlaimAsuransi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsuransiController extends Controller
{
    public function verifikasiKlaim(Request $request)
    {
        $statusFilter = $request->get('status', 'Semua');
        $q = trim((string) $request->get('q', ''));

        $klaims = KlaimAsuransi::with([
            'pembayaran.kunjungan.pasien',
            'pembayaran.kunjungan.dokter',
            'pembayaran.kunjungan.pemeriksaan.activeDiagnoses.diagnosis',
            'pembayaran.kunjungan.pemeriksaan.detailTindakans.tindakan',
            'polisAsuransi.asuransi',
            'detailKlaims',
        ])
            ->when($statusFilter !== 'Semua', fn ($query) => $query->where('status_klaim', $statusFilter))
            ->when($q !== '', function ($query) use ($q) {
                $query->where('id_klaim', 'like', "%{$q}%")
                    ->orWhereHas('polisAsuransi', fn ($pq) => $pq->where('no_polis', 'like', "%{$q}%"))
                    ->orWhereHas('pembayaran.kunjungan.pasien', fn ($pq) => $pq
                        ->where('nama', 'like', "%{$q}%")
                        ->orWhere('no_identitas', 'like', "%{$q}%"));
            })
            ->orderByRaw("CASE status_klaim WHEN 'Diajukan' THEN 1 WHEN 'Disetujui Sebagian' THEN 2 WHEN 'Disetujui' THEN 3 WHEN 'Ditolak' THEN 4 ELSE 5 END")
            ->latest()
            ->get();

        $ringkasan = [
            'total' => KlaimAsuransi::count(),
            'diajukan' => KlaimAsuransi::where('status_klaim', 'Diajukan')->count(),
            'disetujui' => KlaimAsuransi::whereIn('status_klaim', ['Disetujui', 'Disetujui Sebagian'])->count(),
            'ditolak' => KlaimAsuransi::where('status_klaim', 'Ditolak')->count(),
        ];

        return view('asuransi.klaim', compact('klaims', 'ringkasan', 'statusFilter', 'q'));
    }

    public function updateKlaim(Request $request, $id)
    {
        $request->validate([
            'aksi' => 'required|in:setujui,tolak',
            'nominal_disetujui' => 'nullable|array',
            'nominal_disetujui.*' => 'nullable|numeric|min:0',
            'catatan_verifikasi' => 'nullable|string|max:255',
        ]);

        $klaim = KlaimAsuransi::with(['detailKlaims', 'pembayaran'])->findOrFail($id);

        DB::transaction(function () use ($request, $klaim) {
            if ($request->aksi === 'tolak') {
                foreach ($klaim->detailKlaims as $detail) {
                    $detail->update(['nominal_disetujui' => 0]);
                }
                $klaim->update([
                    'total_disetujui' => 0,
                    'status_klaim' => 'Ditolak',
                    'catatan_verifikasi' => $request->catatan_verifikasi ?: 'Klaim ditolak oleh perusahaan asuransi.',
                ]);
            } else {
                $inputs = $request->input('nominal_disetujui', []);
                $totalDisetujui = 0.0;

                foreach ($klaim->detailKlaims as $detail) {
                    $nilaiInput = isset($inputs[$detail->id])
                        ? (float) $inputs[$detail->id]
                        : (float) $detail->nominal_diajukan;
                    $disetujui = max(0.0, min((float) $detail->nominal_diajukan, $nilaiInput));
                    $detail->update(['nominal_disetujui' => $disetujui]);
                    $totalDisetujui += $disetujui;
                }

                $totalDiajukan = (float) $klaim->total_diajukan;
                if ($totalDisetujui <= 0) {
                    $statusKlaim = 'Ditolak';
                } elseif ($totalDisetujui < $totalDiajukan) {
                    $statusKlaim = 'Disetujui Sebagian';
                } else {
                    $statusKlaim = 'Disetujui';
                }

                $klaim->update([
                    'total_disetujui' => $totalDisetujui,
                    'status_klaim' => $statusKlaim,
                    'catatan_verifikasi' => $request->catatan_verifikasi ?: "Klaim diproses ({$statusKlaim}).",
                ]);
            }

            $klaim->pembayaran->sinkronisasiStatusPembayaran();
        });

        return back()->with('success', "Verifikasi klaim {$klaim->id_klaim} berhasil disimpan dan tanggungan pembayaran pasien otomatis diperbarui.");
    }
}
