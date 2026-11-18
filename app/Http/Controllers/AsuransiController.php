<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsuransiController extends Controller
{
    // Ubah nama fungsi dari 'klaim' menjadi 'verifikasiKlaim'
    public function verifikasiKlaim()
    {
        $pasiens = DB::table('pasiens')->get();

        return view('asuransi.klaim', compact('pasiens'));
    }

    public function updateKlaim(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Status klaim asuransi berhasil diperbarui!');
    }
}