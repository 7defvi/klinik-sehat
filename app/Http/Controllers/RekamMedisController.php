<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $pasiens = Pasien::withCount([
            'kunjungans',
            'kunjungans as pemeriksaans_count' => fn ($query) => $query->has('pemeriksaan'),
        ])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('no_identitas', 'like', "%{$q}%")
                        ->orWhere('id_pasien', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('pemeriksaans_count')
            ->orderBy('nama')
            ->get();

        $selectedPasienId = $request->get('pasien_id');
        $selectedPasien = null;

        if ($selectedPasienId) {
            $selectedPasien = $this->loadRekamMedisPasien((int) $selectedPasienId);
        } elseif ($pasiens->isNotEmpty()) {
            $selectedPasien = $this->loadRekamMedisPasien($pasiens->first()->id);
        }

        return view('rekam-medis.index', compact('pasiens', 'selectedPasien', 'q'));
    }

    public function cetak($pasienId)
    {
        $pasien = $this->loadRekamMedisPasien((int) $pasienId);
        abort_if(!$pasien, 404);

        return view('rekam-medis.cetak', compact('pasien'));
    }

    private function loadRekamMedisPasien(int $pasienId): ?Pasien
    {
        return Pasien::with([
            'polisAsuransis.asuransi',
            'kunjungans' => fn ($q) => $q->orderByDesc('tgl_kunjungan')->orderByDesc('id'),
            'kunjungans.dokter',
            'kunjungans.pemindahanDokters.dokterAsal',
            'kunjungans.pemindahanDokters.dokterTujuan',
            'kunjungans.pemeriksaan.detailDiagnoses.diagnosis',
            'kunjungans.pemeriksaan.detailTindakans.tindakan',
            'kunjungans.pemeriksaan.reseps.detailReseps.obat',
            'kunjungans.pembayaran',
        ])->find($pasienId);
    }
}
