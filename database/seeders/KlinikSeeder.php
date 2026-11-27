<?php

namespace Database\Seeders;

use App\Models\Asuransi;
use App\Models\DetailDiagnosis;
use App\Models\DetailKlaim;
use App\Models\DetailResep;
use App\Models\DetailTindakan;
use App\Models\Diagnosis;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\KehadiranDokter;
use App\Models\KlaimAsuransi;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\PolisAsuransi;
use App\Models\Resep;
use App\Models\Tindakan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KlinikSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login untuk 4 Aktor Studi Kasus
        $users = [
            ['name' => 'Petugas Administrasi', 'email' => 'admin@klinik.com', 'role' => 'admin'],
            ['name' => 'Dr. Dokter Klinik', 'email' => 'dokter@klinik.com', 'role' => 'dokter'],
            ['name' => 'Petugas Kasir', 'email' => 'kasir@klinik.com', 'role' => 'kasir'],
            ['name' => 'Perusahaan Asuransi', 'email' => 'asuransi@klinik.com', 'role' => 'asuransi'],
        ];

        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('123456'),
                    'role' => $u['role'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Sinkronisasi / Tambah Data Master Dokter (tetap pertahankan dokter yang sudah ada)
        $existingDokters = Dokter::all();
        foreach ($existingDokters as $index => $dok) {
            if (!$dok->id_dokter) {
                $dok->update([
                    'id_dokter' => 'DOK-' . str_pad((string) $dok->id, 3, '0', STR_PAD_LEFT),
                    'tarif_konsultasi' => $dok->tarif_konsultasi > 0 ? $dok->tarif_konsultasi : 75000,
                ]);
            }
        }

        $seedDokters = [
            [
                'nama_dokter' => 'dr. Andi Pratama, Sp.PD',
                'spesialis' => 'Spesialis Penyakit Dalam',
                'tarif_konsultasi' => 85000,
                'status_kehadiran' => 'Hadir / Praktek',
            ],
            [
                'nama_dokter' => 'dr. Sinta Wulandari, M.Kes',
                'spesialis' => 'Dokter Umum',
                'tarif_konsultasi' => 50000,
                'status_kehadiran' => 'Hadir / Praktek',
            ],
            [
                'nama_dokter' => 'dr. Raka Mahendra, Sp.A',
                'spesialis' => 'Spesialis Anak',
                'tarif_konsultasi' => 80000,
                'status_kehadiran' => 'Hadir / Praktek',
            ],
        ];

        foreach ($seedDokters as $d) {
            $dokter = Dokter::firstOrCreate(
                ['nama_dokter' => $d['nama_dokter']],
                [
                    'spesialis' => $d['spesialis'],
                    'tarif_konsultasi' => $d['tarif_konsultasi'],
                    'status_kehadiran' => $d['status_kehadiran'],
                ]
            );
            if (!$dokter->id_dokter) {
                $dokter->update([
                    'id_dokter' => 'DOK-' . str_pad((string) $dokter->id, 3, '0', STR_PAD_LEFT),
                ]);
            }
        }

        // 3. Jadwal Praktik & Kehadiran Hari Ini untuk semua Dokter
        $allDokters = Dokter::all();
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $today = Carbon::today()->toDateString();

        foreach ($allDokters as $dokter) {
            // Pastikan setiap dokter punya jadwal di hari ini + beberapa hari kerja
            foreach ($days as $dayIndex => $hari) {
                if ($dokter->id % 2 === 0 && $hari === 'Minggu') {
                    continue;
                }
                $kode = 'JDW-' . $dokter->id . '-' . ($dayIndex + 1);
                JadwalPraktik::firstOrCreate(
                    ['dokter_id' => $dokter->id, 'hari' => $hari],
                    [
                        'id_jadwal' => $kode,
                        'jam_mulai' => '08:00:00',
                        'jam_selesai' => '16:00:00',
                    ]
                );
            }

            KehadiranDokter::firstOrCreate(
                ['dokter_id' => $dokter->id, 'tanggal' => $today],
                [
                    'id_kehadiran' => 'KHD-' . $dokter->id . '-' . date('Ymd'),
                    'status_kehadiran' => $dokter->status_kehadiran ?: 'Hadir / Praktek',
                    'keterangan' => $dokter->status_kehadiran === 'Hadir / Praktek' ? 'Praktek sesuai jadwal' : $dokter->status_kehadiran,
                ]
            );
        }

        // 4. Master Perusahaan Asuransi
        $asuransis = [
            ['id_asuransi' => 'ASR-001', 'nama_perusahaan' => 'BPJS Kesehatan', 'kode_perusahaan' => 'BPJS'],
            ['id_asuransi' => 'ASR-002', 'nama_perusahaan' => 'Prudential Indonesia', 'kode_perusahaan' => 'PRU'],
            ['id_asuransi' => 'ASR-003', 'nama_perusahaan' => 'Allianz Life', 'kode_perusahaan' => 'ALZ'],
            ['id_asuransi' => 'ASR-004', 'nama_perusahaan' => 'AXA Mandiri', 'kode_perusahaan' => 'AXA'],
        ];
        foreach ($asuransis as $a) {
            Asuransi::firstOrCreate(['id_asuransi' => $a['id_asuransi']], $a);
        }

        // 5. Master Pasien + Multi Polis Asuransi
        $pasiensData = [
            [
                'id_pasien' => 'PSN-001',
                'no_identitas' => '3571012345670001',
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Mayor Bismo No. 10, Kota Kediri',
                'no_telp' => '081234567890',
                'tgl_lahir' => '1995-05-12',
            ],
            [
                'id_pasien' => 'PSN-002',
                'no_identitas' => '3571024567890002',
                'nama' => 'Siti Aminah',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Dhoho No. 45, Kota Kediri',
                'no_telp' => '085678901234',
                'tgl_lahir' => '1988-11-23',
            ],
            [
                'id_pasien' => 'PSN-003',
                'no_identitas' => '3571039876540003',
                'nama' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Ahmad Yani No. 18, Mojoroto, Kediri',
                'no_telp' => '082198765432',
                'tgl_lahir' => '2001-02-14',
            ],
            [
                'id_pasien' => 'PSN-004',
                'no_identitas' => '3571041122330004',
                'nama' => 'Dewi Kartika',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Brawijaya No. 72, Kota Kediri',
                'no_telp' => '081355667788',
                'tgl_lahir' => '1992-08-30',
            ],
        ];
        foreach ($pasiensData as $p) {
            Pasien::firstOrCreate(['no_identitas' => $p['no_identitas']], $p);
        }

        $pasien1 = Pasien::where('no_identitas', '3571012345670001')->first();
        $pasien2 = Pasien::where('no_identitas', '3571024567890002')->first();
        $pasien4 = Pasien::where('no_identitas', '3571041122330004')->first();
        $bpjs = Asuransi::where('id_asuransi', 'ASR-001')->first();
        $pru = Asuransi::where('id_asuransi', 'ASR-002')->first();
        $allianz = Asuransi::where('id_asuransi', 'ASR-003')->first();

        // Budi punya 2 polis asuransi (BPJS + Prudential) sesuai studi kasus
        PolisAsuransi::firstOrCreate(
            ['no_polis' => 'BPJS-0001928374'],
            ['id_polis' => 'POL-001', 'pasien_id' => $pasien1->id, 'asuransi_id' => $bpjs->id, 'status_aktif' => true]
        );
        PolisAsuransi::firstOrCreate(
            ['no_polis' => 'PRU-88392011'],
            ['id_polis' => 'POL-002', 'pasien_id' => $pasien1->id, 'asuransi_id' => $pru->id, 'status_aktif' => true]
        );
        PolisAsuransi::firstOrCreate(
            ['no_polis' => 'ALZ-77210099'],
            ['id_polis' => 'POL-003', 'pasien_id' => $pasien2->id, 'asuransi_id' => $allianz->id, 'status_aktif' => true]
        );
        PolisAsuransi::firstOrCreate(
            ['no_polis' => 'BPJS-0009911223'],
            ['id_polis' => 'POL-004', 'pasien_id' => $pasien4->id, 'asuransi_id' => $bpjs->id, 'status_aktif' => true]
        );

        // 6. Master Diagnosis (ICD-10)
        $diagnoses = [
            ['id_diagnosis' => 'DGN-001', 'kode_icd' => 'J06.9', 'nama_diagnosis' => 'Infeksi Saluran Pernapasan Akut (ISPA)'],
            ['id_diagnosis' => 'DGN-002', 'kode_icd' => 'I10', 'nama_diagnosis' => 'Hipertensi Esensial (Primer)'],
            ['id_diagnosis' => 'DGN-003', 'kode_icd' => 'K29.7', 'nama_diagnosis' => 'Gastritis / Dispepsia Akut'],
            ['id_diagnosis' => 'DGN-004', 'kode_icd' => 'A09', 'nama_diagnosis' => 'Gastroenteritis / Diare Akut'],
            ['id_diagnosis' => 'DGN-005', 'kode_icd' => 'E11.9', 'nama_diagnosis' => 'Diabetes Melitus Tipe 2 Tanpa Komplikasi'],
            ['id_diagnosis' => 'DGN-006', 'kode_icd' => 'K02.9', 'nama_diagnosis' => 'Karies Gigi'],
            ['id_diagnosis' => 'DGN-007', 'kode_icd' => 'R50.9', 'nama_diagnosis' => 'Demam (Febris) Tidak Spesifik'],
        ];
        foreach ($diagnoses as $dg) {
            Diagnosis::firstOrCreate(['id_diagnosis' => $dg['id_diagnosis']], $dg);
        }

        // 7. Master Tindakan
        $tindakans = [
            ['id_tindakan' => 'TDK-001', 'nama_tindakan' => 'Pemeriksaan Tanda Vital & Fisik Lengkap', 'tarif' => 30000],
            ['id_tindakan' => 'TDK-002', 'nama_tindakan' => 'Nebulizer / Terapi Uap Pernapasan', 'tarif' => 65000],
            ['id_tindakan' => 'TDK-003', 'nama_tindakan' => 'Cek Gula Darah & Kolesterol Cepat', 'tarif' => 45000],
            ['id_tindakan' => 'TDK-004', 'nama_tindakan' => 'Perawatan Luka & Ganti Perban', 'tarif' => 55000],
            ['id_tindakan' => 'TDK-005', 'nama_tindakan' => 'Pembersihan Karang Gigi (Scaling)', 'tarif' => 150000],
            ['id_tindakan' => 'TDK-006', 'nama_tindakan' => 'Injeksi Vitamin / Analgesik', 'tarif' => 40000],
        ];
        foreach ($tindakans as $td) {
            Tindakan::firstOrCreate(['id_tindakan' => $td['id_tindakan']], $td);
        }

        // 8. Master Obat (termasuk satu obat stok habis untuk demonstrasi peringatan stok habis)
        $obats = [
            ['id_obat' => 'OBT-001', 'nama_obat' => 'Paracetamol 500mg', 'satuan' => 'Strip', 'harga' => 8000, 'stok' => 120],
            ['id_obat' => 'OBT-002', 'nama_obat' => 'Amoxicillin 500mg', 'satuan' => 'Strip', 'harga' => 15000, 'stok' => 60],
            ['id_obat' => 'OBT-003', 'nama_obat' => 'Omeprazole 20mg', 'satuan' => 'Strip', 'harga' => 22000, 'stok' => 45],
            ['id_obat' => 'OBT-004', 'nama_obat' => 'Amlodipine 5mg', 'satuan' => 'Strip', 'harga' => 18000, 'stok' => 35],
            ['id_obat' => 'OBT-005', 'nama_obat' => 'Cetirizine 10mg', 'satuan' => 'Strip', 'harga' => 12000, 'stok' => 80],
            ['id_obat' => 'OBT-006', 'nama_obat' => 'OBH Combi Batuk Sirup 100ml', 'satuan' => 'Botol', 'harga' => 25000, 'stok' => 0],
        ];
        foreach ($obats as $ob) {
            Obat::firstOrCreate(['id_obat' => $ob['id_obat']], $ob);
        }

        // 9. Sample Kunjungan & Alur End-to-End (hanya jika belum ada kunjungan)
        if (Kunjungan::count() === 0) {
            $dokterHadir = Dokter::where('status_kehadiran', 'Hadir / Praktek')->first() ?? Dokter::first();
            $dokterIzin = Dokter::where('status_kehadiran', '!=', 'Hadir / Praktek')->first() ?? $dokterHadir;

            // Kunjungan 1: Terdaftar (siap diperiksa dokter / contoh untuk demo pindah dokter)
            Kunjungan::create([
                'id_kunjungan' => 'KNJ-' . date('Ymd') . '-001',
                'pasien_id' => $pasien1->id,
                'dokter_id' => $dokterHadir->id,
                'tgl_kunjungan' => $today,
                'status_kunjungan' => 'Terdaftar',
                'biaya_pendaftaran' => 25000,
                'no_antrian' => 1,
                'keluhan_awal' => 'Demam tinggi dan batuk berdahak sejak 3 hari lalu',
            ]);

            // Kunjungan 2: Selesai Diperiksa + Resep Belum Ditebus (siap tebus di kasir & bayar)
            $k2 = Kunjungan::create([
                'id_kunjungan' => 'KNJ-' . date('Ymd') . '-002',
                'pasien_id' => $pasien2->id,
                'dokter_id' => $dokterHadir->id,
                'tgl_kunjungan' => $today,
                'status_kunjungan' => 'Selesai Diperiksa',
                'biaya_pendaftaran' => 25000,
                'no_antrian' => 2,
                'keluhan_awal' => 'Nyeri ulu hati dan pusing berputar',
            ]);

            $p2 = Pemeriksaan::create([
                'id_pemeriksaan' => 'PMR-' . date('Ymd') . '-001',
                'kunjungan_id' => $k2->id,
                'keluhan' => 'Nyeri ulu hati, mual sejak kemarin malam, tekanan darah 145/90 mmHg',
                'hasil_pemeriksaan' => 'Nyeri tekan epigastrium positif, TD 145/90 mmHg, Nadi 84x/mnt',
                'catatan' => 'Hindari makanan pedas dan asam, kontrol ulang 5 hari',
                'biaya_pemeriksaan' => $dokterHadir->tarif_konsultasi ?? 50000,
            ]);

            $dgGastritis = Diagnosis::where('kode_icd', 'K29.7')->first();
            $dgHipertensi = Diagnosis::where('kode_icd', 'I10')->first();

            DetailDiagnosis::create([
                'id_detail' => 'DDG-' . date('Ymd') . '-001',
                'pemeriksaan_id' => $p2->id,
                'diagnosis_id' => $dgGastritis->id,
                'jenis' => 'Utama',
                'status_aktif' => true,
            ]);
            DetailDiagnosis::create([
                'id_detail' => 'DDG-' . date('Ymd') . '-002',
                'pemeriksaan_id' => $p2->id,
                'diagnosis_id' => $dgHipertensi->id,
                'jenis' => 'Sekunder',
                'status_aktif' => true,
            ]);

            $tdFisik = Tindakan::where('id_tindakan', 'TDK-001')->first();
            DetailTindakan::create([
                'pemeriksaan_id' => $p2->id,
                'tindakan_id' => $tdFisik->id,
                'jumlah' => 1,
                'subtotal' => $tdFisik->tarif,
            ]);

            $resep2 = Resep::create([
                'id_resep' => 'RSP-' . date('Ymd') . '-001',
                'pemeriksaan_id' => $p2->id,
                'tgl_resep' => $today,
                'status_tebus' => 'Belum Ditebus',
            ]);

            $obOmeprazole = Obat::where('id_obat', 'OBT-003')->first();
            $obAmlodipine = Obat::where('id_obat', 'OBT-004')->first();

            DetailResep::create([
                'resep_id' => $resep2->id,
                'obat_id' => $obOmeprazole->id,
                'jumlah' => 1,
                'aturan_pakai' => '2x1 sebelum makan',
                'subtotal' => $obOmeprazole->harga,
            ]);
            DetailResep::create([
                'resep_id' => $resep2->id,
                'obat_id' => $obAmlodipine->id,
                'jumlah' => 1,
                'aturan_pakai' => '1x1 pagi hari sesudah makan',
                'subtotal' => $obAmlodipine->harga,
            ]);

            // Kunjungan 3: Selesai Diperiksa + Resep Sudah Ditebus + Klaim Asuransi Diajukan (untuk menu Asuransi!)
            $k3 = Kunjungan::create([
                'id_kunjungan' => 'KNJ-' . date('Ymd') . '-003',
                'pasien_id' => $pasien4->id,
                'dokter_id' => $dokterHadir->id,
                'tgl_kunjungan' => $today,
                'status_kunjungan' => 'Selesai Diperiksa',
                'biaya_pendaftaran' => 25000,
                'no_antrian' => 3,
                'keluhan_awal' => 'Sesak napas ringan dan batuk kering',
            ]);

            $p3 = Pemeriksaan::create([
                'id_pemeriksaan' => 'PMR-' . date('Ymd') . '-002',
                'kunjungan_id' => $k3->id,
                'keluhan' => 'Batuk kering 4 hari, napas berbunyi saat malam',
                'hasil_pemeriksaan' => 'Wheezing ringan pada auskultasi paru, suhu 37.6 C',
                'catatan' => 'Terapi uap dilakukan di klinik',
                'biaya_pemeriksaan' => $dokterHadir->tarif_konsultasi ?? 50000,
            ]);

            $dgIspa = Diagnosis::where('kode_icd', 'J06.9')->first();
            DetailDiagnosis::create([
                'id_detail' => 'DDG-' . date('Ymd') . '-003',
                'pemeriksaan_id' => $p3->id,
                'diagnosis_id' => $dgIspa->id,
                'jenis' => 'Utama',
                'status_aktif' => true,
            ]);

            $tdNebulizer = Tindakan::where('id_tindakan', 'TDK-002')->first();
            DetailTindakan::create([
                'pemeriksaan_id' => $p3->id,
                'tindakan_id' => $tdNebulizer->id,
                'jumlah' => 1,
                'subtotal' => $tdNebulizer->tarif,
            ]);

            $resep3 = Resep::create([
                'id_resep' => 'RSP-' . date('Ymd') . '-002',
                'pemeriksaan_id' => $p3->id,
                'tgl_resep' => $today,
                'status_tebus' => 'Sudah Ditebus',
            ]);

            $obCetirizine = Obat::where('id_obat', 'OBT-005')->first();
            DetailResep::create([
                'resep_id' => $resep3->id,
                'obat_id' => $obCetirizine->id,
                'jumlah' => 1,
                'aturan_pakai' => '1x1 malam hari',
                'subtotal' => $obCetirizine->harga,
            ]);

            $rincian3 = $k3->fresh(['pemeriksaan.detailTindakans', 'pemeriksaan.reseps.detailReseps'])->hitungRincianBiaya();

            $pembayaran3 = Pembayaran::create([
                'id_pembayaran' => 'BYR-' . date('Ymd') . '-001',
                'kunjungan_id' => $k3->id,
                'total_biaya' => $rincian3['Total'],
                'ditanggung_asuransi' => 0,
                'ditanggung_pasien' => $rincian3['Total'],
                'jumlah_dibayar_pasien' => 0,
                'status_pembayaran' => 'Menunggu Klaim',
                'status_transaksi' => 'Terbuka',
                'metode_bayar' => 'Asuransi',
            ]);

            $polisPasien4 = PolisAsuransi::where('pasien_id', $pasien4->id)->first();
            $klaim3 = KlaimAsuransi::create([
                'id_klaim' => 'KLM-' . date('Ymd') . '-001',
                'pembayaran_id' => $pembayaran3->id,
                'polis_asuransi_id' => $polisPasien4->id,
                'tgl_pengajuan' => $today,
                'total_diajukan' => $rincian3['Total'],
                'total_disetujui' => 0,
                'status_klaim' => 'Diajukan',
            ]);

            foreach (['Pendaftaran', 'Pemeriksaan', 'Tindakan', 'Obat'] as $idx => $jenis) {
                DetailKlaim::create([
                    'id_detail_klaim' => 'DKL-' . date('Ymd') . '-' . ($idx + 1),
                    'klaim_asuransi_id' => $klaim3->id,
                    'jenis_biaya' => $jenis,
                    'nominal_diajukan' => $rincian3[$jenis],
                    'nominal_disetujui' => 0,
                ]);
            }

            // Kunjungan 4: Terdaftar pada dokter yang statusnya Tidak Hadir/Izin agar Admin bisa langsung demo Pemindahan Dokter!
            if ($dokterIzin && $dokterIzin->id !== $dokterHadir->id) {
                $pasien3 = Pasien::where('no_identitas', '3571039876540003')->first();
                Kunjungan::create([
                    'id_kunjungan' => 'KNJ-' . date('Ymd') . '-004',
                    'pasien_id' => $pasien3->id,
                    'dokter_id' => $dokterIzin->id,
                    'tgl_kunjungan' => $today,
                    'status_kunjungan' => 'Terdaftar',
                    'biaya_pendaftaran' => 25000,
                    'no_antrian' => 1,
                    'keluhan_awal' => 'Kontrol kesehatan rutin',
                ]);
            }
        }
    }
}
