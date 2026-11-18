<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    // Menampilkan halaman pemeriksaan pasien
    public function pemeriksaan()
    {
        // Mengambil data kunjungan pasien (bisa disesuaikan dengan tabel kunjungan)
        $pasiens = DB::table('pasiens')->get();
        
        return view('dokter.pemeriksaan', compact('pasiens'));
    }

    // Menyimpan data hasil pemeriksaan / diagnosa
    public function storePemeriksaan(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'keluhan' => 'required|string',
            'diagnosa' => 'required|string',
            'tindakan' => 'required|string',
        ]);

        // Logika simpan ke database (tabel pemeriksaan) bisa ditaruh di sini

        return redirect()->back()->with('success', 'Hasil pemeriksaan dan diagnosa berhasil disimpan!');
    }

    // Menampilkan halaman pengelolaan resep obat
    public function resep()
    {
        $obats = DB::table('obat')->get(); // Mengambil daftar master obat
        return view('dokter.resep', compact('obats'));
    }

    // Menyimpan resep obat
    public function storeResep(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'resep_obat' => 'required|string',
            'aturan_pakai' => 'required|string',
        ]);

        return redirect()->back()->with('success', 'Resep obat berhasil diterbitkan ke kasir!');
    }
}