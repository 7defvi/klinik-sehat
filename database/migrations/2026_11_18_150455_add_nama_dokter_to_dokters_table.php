<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            // Tambahkan kolom nama_dokter di sini
            $table->string('nama_dokter', 100)->after('id'); // diletakkan setelah kolom id
        });
    }

    public function down(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            $table->dropColumn('nama_dokter');
        });
    }
};
