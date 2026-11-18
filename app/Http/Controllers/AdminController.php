<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // ==========================================
    // 1. MANAJEMEN PENDAFTARAN PASIEN
    // ==========================================

    public function pendaftaran()
    {
        $pasiens = DB::table('pasiens')->get();
        $dokters = DB::table('dokters')->get();
        
        return view('admin.pendaftaran', compact('pasiens', 'dokters'));
    }

    public function storePendaftaran(Request $request)
    {
        $request->validate([
            'no_identitas' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:15',
            'tgl_lahir' => 'required|date',
            'id_dokter' => 'required',
        ]);

        DB::table('pasiens')->updateOrInsert(
            ['no_identitas' => $request->no_identitas],
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_telp' => $request->no_telp,
                'tgl_lahir' => $request->tgl_lahir,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return redirect()->back()->with('success', 'Pendaftaran pasien berhasil disimpan ke database!');
    }


    // ==========================================
    // 2. MANAJEMEN KELOLA DATA DOKTER (CRUD)
    // ==========================================

    public function indexDokter()
    {
        $dokters = DB::table('dokters')->get();
        return view('admin.dokter', compact('dokters'));
    }

    public function storeDokter(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:100',
            'spesialis' => 'required|string|max:50',
        ]);

        DB::table('dokters')->insert([
            'nama_dokter' => $request->nama_dokter,
            'spesialis' => $request->spesialis,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data dokter baru berhasil ditambahkan!');
    }

    // Menampilkan data dokter yang mau di-edit ke form
    public function editDokter($id)
    {
        $dokter = DB::table('dokters')->where('id', $id)->first();
        $dokters = DB::table('dokters')->get();
        
        if (!$dokter) {
            return redirect('/admin/dokter')->with('error', 'Data dokter tidak ditemukan.');
        }

        return view('admin.dokter', compact('dokter', 'dokters'));
    }

    // Memperbarui data dokter ke database
    public function updateDokter(Request $request, $id)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:100',
            'spesialis' => 'required|string|max:50',
        ]);

        DB::table('dokters')->where('id', $id)->update([
            'nama_dokter' => $request->nama_dokter,
            'spesialis' => $request->spesialis,
            'updated_at' => now(),
        ]);

        return redirect('/admin/dokter')->with('success', 'Data dokter berhasil diperbarui!');
    }

    public function destroyDokter($id)
    {
        DB::table('dokters')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data dokter berhasil dihapus dari sistem.');
    }


    // ==========================================
    // 3. MANAJEMEN KEHADIRAN DOKTER
    // ==========================================

    public function kehadiran()
    {
        $dokters = DB::table('dokters')->get();

        return view('admin.kehadiran', compact('dokters'));
    }

    // Memperbarui status kehadiran dokter
    public function updateKehadiran(Request $request, $id)
    {
        $request->validate([
            'status_kehadiran' => 'required|string|max:30',
        ]);

        DB::table('dokters')->where('id', $id)->update([
            'status_kehadiran' => $request->status_kehadiran,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Status kehadiran dokter berhasil diperbarui!');
    }
}