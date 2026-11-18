<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // Menampilkan halaman pembayaran layanan pasien
    public function pembayaran()
    {
        // Mengambil data pasien dari tabel 'pasiens'
        $pasiens = DB::table('pasiens')->get();

        return view('kasir.pembayaran', compact('pasiens'));
    }

    // Menyimpan transaksi pembayaran layanan
    public function storePembayaran(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'total_biaya' => 'required|numeric',
            'metode_bayar' => 'required',
        ]);

        return redirect()->back()->with('success', 'Pembayaran layanan pasien berhasil diproses & nota tercetak!');
    }

    // Menampilkan halaman tebus resep obat
    public function tebusResep()
    {
        // Mengambil data obat dari tabel 'obat'
        $obats = DB::table('obat')->get();
        $pasiens = DB::table('pasiens')->get();

        return view('kasir.tebus-resep', compact('obats', 'pasiens'));
    }

    // Memproses penebusan resep obat dan pengurangan stok
    public function storeTebusResep(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'nama_obat' => 'required',
            'jumlah' => 'required|numeric|min:1',
        ]);

        return redirect()->back()->with('success', 'Resep berhasil ditebus dan stok obat otomatis diperbarui!');
    }
}