<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            if (!Schema::hasColumn('dokters', 'id_dokter')) {
                $table->string('id_dokter', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('dokters', 'tarif_konsultasi')) {
                $table->decimal('tarif_konsultasi', 12, 2)->default(50000)->after('spesialis');
            }
        });

        Schema::table('pasiens', function (Blueprint $table) {
            if (!Schema::hasColumn('pasiens', 'id_pasien')) {
                $table->string('id_pasien', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('pasiens', 'no_identitas')) {
                $table->string('no_identitas')->unique()->after('id_pasien');
            }
            if (!Schema::hasColumn('pasiens', 'nama')) {
                $table->string('nama')->after('no_identitas');
            }
            if (!Schema::hasColumn('pasiens', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 20)->nullable()->after('nama');
            }
            if (!Schema::hasColumn('pasiens', 'alamat')) {
                $table->text('alamat')->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('pasiens', 'no_telp')) {
                $table->string('no_telp', 20)->after('alamat');
            }
            if (!Schema::hasColumn('pasiens', 'tgl_lahir')) {
                $table->date('tgl_lahir')->after('no_telp');
            }
        });

        Schema::table('obat', function (Blueprint $table) {
            if (!Schema::hasColumn('obat', 'id_obat')) {
                $table->string('id_obat', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('obat', 'nama_obat')) {
                $table->string('nama_obat')->after('id_obat');
            }
            if (!Schema::hasColumn('obat', 'satuan')) {
                $table->string('satuan', 30)->default('Tablet')->after('nama_obat');
            }
            if (!Schema::hasColumn('obat', 'stok')) {
                $table->integer('stok')->default(0)->after('satuan');
            }
            if (!Schema::hasColumn('obat', 'harga')) {
                $table->decimal('harga', 12, 2)->default(0)->after('stok');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            foreach (['id_dokter', 'tarif_konsultasi'] as $col) {
                if (Schema::hasColumn('dokters', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::table('pasiens', function (Blueprint $table) {
            foreach (['id_pasien', 'no_identitas', 'nama', 'jenis_kelamin', 'alamat', 'no_telp', 'tgl_lahir'] as $col) {
                if (Schema::hasColumn('pasiens', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::table('obat', function (Blueprint $table) {
            foreach (['id_obat', 'nama_obat', 'satuan', 'stok', 'harga'] as $col) {
                if (Schema::hasColumn('obat', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
