<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->string('id_pemeriksaan', 30)->unique();
            $table->foreignId('kunjungan_id')->unique()->constrained('kunjungans')->cascadeOnDelete();
            $table->text('keluhan');
            $table->text('hasil_pemeriksaan');
            $table->text('catatan')->nullable();
            $table->decimal('biaya_pemeriksaan', 12, 2)->default(50000);
            $table->timestamps();
        });

        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->string('id_diagnosis', 20)->unique();
            $table->string('kode_icd', 20);
            $table->string('nama_diagnosis');
            $table->timestamps();
        });

        Schema::create('detail_diagnoses', function (Blueprint $table) {
            $table->id();
            $table->string('id_detail', 30)->unique();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->foreignId('diagnosis_id')->constrained('diagnoses')->cascadeOnDelete();
            $table->string('jenis', 20)->default('Utama');
            $table->dateTime('tgl_diubah')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->text('catatan_perubahan')->nullable();
            $table->timestamps();
        });

        Schema::create('tindakans', function (Blueprint $table) {
            $table->id();
            $table->string('id_tindakan', 20)->unique();
            $table->string('nama_tindakan');
            $table->decimal('tarif', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('detail_tindakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->foreignId('tindakan_id')->constrained('tindakans')->cascadeOnDelete();
            $table->integer('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->string('id_resep', 30)->unique();
            $table->foreignId('pemeriksaan_id')->constrained('pemeriksaans')->cascadeOnDelete();
            $table->date('tgl_resep');
            $table->string('status_tebus', 30)->default('Belum Ditebus');
            $table->timestamps();
        });

        Schema::create('detail_reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_id')->constrained('reseps')->cascadeOnDelete();
            $table->foreignId('obat_id')->constrained('obat')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('aturan_pakai');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_reseps');
        Schema::dropIfExists('reseps');
        Schema::dropIfExists('detail_tindakans');
        Schema::dropIfExists('tindakans');
        Schema::dropIfExists('detail_diagnoses');
        Schema::dropIfExists('diagnoses');
        Schema::dropIfExists('pemeriksaans');
    }
};
