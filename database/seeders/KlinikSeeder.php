<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KlinikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seeder untuk Akun Login (Tabel users) dengan berbagai Role
        DB::table('users')->insert([
            [
                'name' => 'Petugas Administrasi',
                'email' => 'admin@klinik.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Dokter Klinik',
                'email' => 'dokter@klinik.com',
                'password' => Hash::make('123456'),
                'role' => 'dokter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Petugas Kasir',
                'email' => 'kasir@klinik.com',
                'password' => Hash::make('123456'),
                'role' => 'kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Perusahaan Asuransi',
                'email' => 'asuransi@klinik.com',
                'password' => Hash::make('123456'),
                'role' => 'asuransi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Seeder Contoh Data Master Dokter
        DB::table('dokters')->insert([
            'id_dokter' => 'D001',
            'nama_dokter' => 'Dr. Andi Pratama, Sp.PD',
            'spesialis' => 'Penyakit Dalam',
        ]);

        // 3. Seeder Contoh Data Master Pasien
        DB::table('pasien')->insert([
            'id_pasien' => 'P001',
            'no_identitas' => '3571012345670001',
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Mayor Bismo No. 10, Kediri',
            'no_telp' => '081234567890',
            'tgl_lahir' => '1995-05-12',
        ]);

        // 4. Seeder Contoh Data Master Obat
        DB::table('obat')->insert([
            [
                'id_obat' => 'O001',
                'nama_obat' => 'Paracetamol 500mg',
                'harga' => 5000.00,
                'stok' => 100,
            ],
            [
                'id_obat' => 'O002',
                'nama_obat' => 'Amoxicillin 500mg',
                'harga' => 12000.00,
                'stok' => 50,
            ],
        ]);
    }
}