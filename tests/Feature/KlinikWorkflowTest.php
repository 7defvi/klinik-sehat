<?php

namespace Tests\Feature;

use App\Models\Asuransi;
use App\Models\DetailDiagnosis;
use App\Models\Diagnosis;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\KlaimAsuransi;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\PemindahanDokter;
use App\Models\PolisAsuransi;
use App\Models\Resep;
use App\Models\Tindakan;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\KlinikSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlinikWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KlinikSeeder::class);
    }

    public function test_all_four_role_dashboards_and_pages_render(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter = User::where('role', 'dokter')->first();
        $kasir = User::where('role', 'kasir')->first();
        $asuransi = User::where('role', 'asuransi')->first();

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/pendaftaran')->assertOk();
        $this->actingAs($admin)->get('/admin/pasien')->assertOk();
        $this->actingAs($admin)->get('/admin/dokter')->assertOk();
        $this->actingAs($admin)->get('/admin/kehadiran')->assertOk();
        $this->actingAs($admin)->get('/admin/master')->assertOk();
        $this->actingAs($admin)->get('/rekam-medis')->assertOk();

        // Admin cannot access dokter route
        $this->actingAs($admin)->get('/dokter/pemeriksaan')->assertForbidden();

        $this->actingAs($dokter)->get('/dashboard')->assertOk();
        $this->actingAs($dokter)->get('/dokter/pemeriksaan')->assertOk();
        $this->actingAs($dokter)->get('/dokter/resep')->assertOk();
        $this->actingAs($dokter)->get('/rekam-medis')->assertOk();

        $pasienPertama = Pasien::first();
        if ($pasienPertama) {
            $this->actingAs($dokter)->get('/rekam-medis?pasien_id=' . $pasienPertama->id)->assertOk();
            $this->actingAs($dokter)->get('/rekam-medis/' . $pasienPertama->id . '/cetak')->assertOk();
        }

        $this->actingAs($kasir)->get('/dashboard')->assertOk();
        $this->actingAs($kasir)->get('/kasir/tebus-resep')->assertOk();
        $this->actingAs($kasir)->get('/kasir/pembayaran')->assertOk();
        $this->actingAs($kasir)->get('/rekam-medis')->assertForbidden();

        $this->actingAs($asuransi)->get('/dashboard')->assertOk();
        $this->actingAs($asuransi)->get('/asuransi/klaim')->assertOk();
        $this->actingAs($asuransi)->get('/rekam-medis')->assertForbidden();
    }

    public function test_end_to_end_clinic_workflow_including_doctor_transfer_insurance_split_and_diagnosis_change(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokterUser = User::where('role', 'dokter')->first();
        $kasir = User::where('role', 'kasir')->first();
        $asuransiUser = User::where('role', 'asuransi')->first();

        $today = Carbon::today()->toDateString();
        $dokterList = Dokter::where('status_kehadiran', 'Hadir / Praktek')->take(2)->get();
        $this->assertCount(2, $dokterList);
        [$dokterA, $dokterB] = [$dokterList[0], $dokterList[1]];

        $asuransi = Asuransi::first();

        // 1. Admin registers new patient + insurance policy + visit (Activity 1)
        $this->actingAs($admin)->post('/admin/pendaftaran', [
            'no_identitas' => '3571099988877766',
            'nama' => 'Rina Permata',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Diponegoro No. 12, Kediri',
            'no_telp' => '081299887766',
            'tgl_lahir' => '1997-04-10',
            'dokter_id' => $dokterA->id,
            'tgl_kunjungan' => $today,
            'biaya_pendaftaran' => 25000,
            'keluhan_awal' => 'Demam dan nyeri tenggorokan',
            'asuransi_id' => $asuransi->id,
            'no_polis' => 'POL-RINA-001',
        ])->assertRedirect();

        $pasien = Pasien::where('no_identitas', '3571099988877766')->firstOrFail();
        $kunjungan = Kunjungan::where('pasien_id', $pasien->id)->latest('id')->firstOrFail();
        $this->assertEquals('Terdaftar', $kunjungan->status_kunjungan);
        $this->assertEquals($dokterA->id, $kunjungan->dokter_id);

        // 2. Admin marks Dokter A absent & transfers patient to Dokter B (Activity 2)
        $this->actingAs($admin)->patch('/admin/kehadiran/' . $dokterA->id, [
            'status_kehadiran' => 'Tidak Hadir',
            'tanggal' => $today,
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/pemindahan', [
            'kunjungan_id' => $kunjungan->id,
            'dokter_tujuan_id' => $dokterB->id,
            'alasan' => 'Dokter asal berhalangan mendadak',
        ])->assertRedirect();

        $kunjungan->refresh();
        $this->assertEquals($dokterB->id, $kunjungan->dokter_id);
        $this->assertDatabaseHas('pemindahan_dokters', [
            'kunjungan_id' => $kunjungan->id,
            'dokter_asal_id' => $dokterA->id,
            'dokter_tujuan_id' => $dokterB->id,
        ]);

        // 3. Dokter calls patient, saves examination with 2 diagnoses & 1 tindakan, and creates Resep (Activity 3)
        $this->actingAs($dokterUser)->patch('/dokter/kunjungan/' . $kunjungan->id . '/panggil')->assertRedirect();
        $this->assertEquals('Sedang Diperiksa', $kunjungan->fresh()->status_kunjungan);

        $diag1 = Diagnosis::first();
        $diag2 = Diagnosis::skip(1)->first();
        $tindakan = Tindakan::first();

        $this->actingAs($dokterUser)->post('/dokter/pemeriksaan', [
            'kunjungan_id' => $kunjungan->id,
            'keluhan' => 'Demam 38.5C dan sakit menelan',
            'hasil_pemeriksaan' => 'Faring hiperemis, suhu 38.5C',
            'catatan' => 'Perbanyak minum air putih',
            'biaya_pemeriksaan' => 50000,
            'diagnosis_ids' => [$diag1->id, $diag2->id],
            'diagnosis_jenis' => ['Utama', 'Sekunder'],
            'tindakan_ids' => [$tindakan->id],
            'tindakan_jumlah' => [1],
        ])->assertRedirect();

        $kunjungan->refresh();
        $this->assertEquals('Selesai Diperiksa', $kunjungan->status_kunjungan);
        $pemeriksaan = $kunjungan->pemeriksaan;
        $this->assertNotNull($pemeriksaan);
        $this->assertCount(2, $pemeriksaan->activeDiagnoses);

        // Dokter creates prescription including an out-of-stock drug -> still saved as Belum Ditebus with warning!
        $obatStokAda = Obat::where('stok', '>', 5)->first();
        $obatHabis = Obat::where('stok', 0)->first();

        $this->actingAs($dokterUser)->post('/dokter/resep', [
            'pemeriksaan_id' => $pemeriksaan->id,
            'obat_ids' => [$obatHabis->id],
            'jumlah' => [1],
            'aturan_pakai' => ['3x1 sendok makan'],
        ])->assertSessionHas('warning');

        // Create second prescription with available stock & test Tebus Resep (Activity 4)
        $stokAwal = $obatStokAda->stok;
        $this->actingAs($dokterUser)->post('/dokter/resep', [
            'pemeriksaan_id' => $pemeriksaan->id,
            'obat_ids' => [$obatStokAda->id],
            'jumlah' => [2],
            'aturan_pakai' => ['3x1 tablet sesudah makan'],
        ])->assertSessionHas('success');

        $resepTersedia = Resep::where('pemeriksaan_id', $pemeriksaan->id)->latest('id')->first();
        $this->actingAs($kasir)->post('/kasir/tebus-resep', [
            'resep_id' => $resepTersedia->id,
            'aksi' => 'tebus',
        ])->assertSessionHas('success');

        $this->assertEquals('Sudah Ditebus', $resepTersedia->fresh()->status_tebus);
        $this->assertEquals($stokAwal - 2, $obatStokAda->fresh()->stok);

        // 4. Kasir submits Insurance Claim -> Insurance approves partial -> Kasir collects remainder -> Closes (Activity 5)
        $polis = PolisAsuransi::where('pasien_id', $pasien->id)->firstOrFail();
        $this->actingAs($kasir)->post('/kasir/pembayaran', [
            'kunjungan_id' => $kunjungan->id,
            'metode_bayar' => 'Asuransi',
            'polis_ids' => [$polis->id],
        ])->assertRedirect();

        $pembayaran = Pembayaran::where('kunjungan_id', $kunjungan->id)->firstOrFail();
        $this->assertEquals('Menunggu Klaim', $pembayaran->status_pembayaran);

        $klaim = KlaimAsuransi::where('pembayaran_id', $pembayaran->id)->with('detailKlaims')->firstOrFail();
        $approvedInputs = [];
        foreach ($klaim->detailKlaims as $dk) {
            // Approve Pendaftaran & Pemeriksaan only, reject Tindakan & Obat (partial coverage)
            $approvedInputs[$dk->id] = in_array($dk->jenis_biaya, ['Pendaftaran', 'Pemeriksaan'])
                ? (float) $dk->nominal_diajukan
                : 0;
        }

        $this->actingAs($asuransiUser)->post('/asuransi/klaim/' . $klaim->id, [
            'aksi' => 'setujui',
            'nominal_disetujui' => $approvedInputs,
            'catatan_verifikasi' => 'Ditanggung sebagian sesuai plafon polis',
        ])->assertSessionHas('success');

        $klaim->refresh();
        $pembayaran->refresh();
        $this->assertEquals('Disetujui Sebagian', $klaim->status_klaim);
        $this->assertEquals(75000.0, (float) $pembayaran->ditanggung_asuransi);
        $this->assertGreaterThan(0, (float) $pembayaran->ditanggung_pasien);
        $this->assertEquals('Belum Lunas', $pembayaran->status_pembayaran);

        // 5. Doctor changes diagnosis AFTER transaction created (Activity 6)
        $diag3 = Diagnosis::skip(2)->first();
        $this->actingAs($dokterUser)->post('/dokter/pemeriksaan/' . $pemeriksaan->id . '/ubah-diagnosis', [
            'diagnosis_ids' => [$diag3->id],
            'diagnosis_jenis' => ['Utama'],
            'catatan_perubahan' => 'Evaluasi ulang keluhan lambung',
        ])->assertSessionHas('success');

        $this->assertEquals(2, DetailDiagnosis::where('pemeriksaan_id', $pemeriksaan->id)->where('status_aktif', false)->count());
        $this->assertEquals(1, DetailDiagnosis::where('pemeriksaan_id', $pemeriksaan->id)->where('status_aktif', true)->count());
        $this->assertEquals('Perlu Ditinjau', $pembayaran->fresh()->status_transaksi);

        // Kasir reviews transaction, collects remaining patient balance, closes transaction, and prints receipt
        $this->actingAs($kasir)->post('/kasir/pembayaran/' . $pembayaran->id . '/tinjau')->assertRedirect();
        $this->assertEquals('Terbuka', $pembayaran->fresh()->status_transaksi);

        $sisa = (float) $pembayaran->fresh()->ditanggung_pasien;
        $this->actingAs($kasir)->post('/kasir/pembayaran/' . $pembayaran->id . '/terima-sisa', [
            'nominal_bayar' => $sisa,
        ])->assertRedirect();

        $this->assertEquals('Lunas', $pembayaran->fresh()->status_pembayaran);

        $this->actingAs($kasir)->post('/kasir/pembayaran/' . $pembayaran->id . '/tutup')->assertRedirect();
        $this->assertEquals('Ditutup', $pembayaran->fresh()->status_transaksi);

        $this->actingAs($kasir)->get('/kasir/pembayaran/' . $pembayaran->id . '/nota')->assertOk();
    }
}
