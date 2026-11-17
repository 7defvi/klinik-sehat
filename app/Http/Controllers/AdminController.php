<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Menampilkan halaman pendaftaran kunjungan pasien
    public function pendaftaran()
    {
        // Mengambil data pasien dan dokter dari database untuk pilihan di form
        $pasien = DB::table('pasien')->get();
        $dokter = DB::table('dokter')->get();
        
        return view('admin.pendaftaran', compact('pasien', 'dokter'));
    }

    // Menyimpan data kunjungan baru (Pendaftaran)
    public function storePendaftaran(Request $request)
    {
        // Logika simpan kunjungan ke tabel 'kunjungan'
        // Sesuai modul: Cek nomor identitas, jika pasien lama tampilkan data, jika baru input data.
        
        return redirect()->back()->with('success', 'Pendaftaran kunjungan berhasil disimpan!');
    }

    // Menampilkan halaman pengelolaan kehadiran dokter & pemindahan pasien jika tidak hadir
    public function kehadiran()
    {
        // Mengambil data kehadiran dokter
        $kehadiran = DB::table('kehadiran_dokter')
            ->join('dokter', 'kehadiran_dokter.id_dokter', '=', 'dokter.id_dokter')
            ->get();

        return view('admin.kehadiran', compact('kehadiran'));
    }
}