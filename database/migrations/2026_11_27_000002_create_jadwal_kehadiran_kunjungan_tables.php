<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_praktiks', function (Blueprint $table) {
            $table->id();
            $table->string('id_jadwal', 20)->unique();
            $table->foreignId('dokter_id')->constrained('dokters')->cascadeOnDelete();
            $table->string('hari', 20);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();
        });

        Schema::create('kehadiran_dokters', function (Blueprint $table) {
            $table->id();
            $table->string('id_kehadiran', 30)->unique();
            $table->foreignId('dokter_id')->constrained('dokters')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status_kehadiran', 30)->default('Hadir / Praktek');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['dokter_id', 'tanggal']);
        });

        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->string('id_kunjungan', 30)->unique();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained('dokters')->cascadeOnDelete();
            $table->date('tgl_kunjungan');
            $table->string('status_kunjungan', 30)->default('Terdaftar');
            $table->decimal('biaya_pendaftaran', 12, 2)->default(25000);
            $table->integer('no_antrian')->default(1);
            $table->text('keluhan_awal')->nullable();
            $table->timestamps();
        });

        Schema::create('pemindahan_dokters', function (Blueprint $table) {
            $table->id();
            $table->string('id_pemindahan', 30)->unique();
            $table->foreignId('kunjungan_id')->constrained('kunjungans')->cascadeOnDelete();
            $table->foreignId('dokter_asal_id')->constrained('dokters')->cascadeOnDelete();
            $table->foreignId('dokter_tujuan_id')->constrained('dokters')->cascadeOnDelete();
            $table->dateTime('tgl_pindah');
            $table->text('alasan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemindahan_dokters');
        Schema::dropIfExists('kunjungans');
        Schema::dropIfExists('kehadiran_dokters');
        Schema::dropIfExists('jadwal_praktiks');
    }
};
