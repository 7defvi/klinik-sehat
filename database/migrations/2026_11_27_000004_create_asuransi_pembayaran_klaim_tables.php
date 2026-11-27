<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asuransis', function (Blueprint $table) {
            $table->id();
            $table->string('id_asuransi', 20)->unique();
            $table->string('nama_perusahaan');
            $table->string('kode_perusahaan', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('polis_asuransis', function (Blueprint $table) {
            $table->id();
            $table->string('id_polis', 30)->unique();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('asuransi_id')->constrained('asuransis')->cascadeOnDelete();
            $table->string('no_polis', 100);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('id_pembayaran', 30)->unique();
            $table->foreignId('kunjungan_id')->unique()->constrained('kunjungans')->cascadeOnDelete();
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->decimal('ditanggung_asuransi', 12, 2)->default(0);
            $table->decimal('ditanggung_pasien', 12, 2)->default(0);
            $table->decimal('jumlah_dibayar_pasien', 12, 2)->default(0);
            $table->string('status_pembayaran', 30)->default('Belum Lunas');
            $table->string('status_transaksi', 30)->default('Terbuka');
            $table->string('metode_bayar', 30)->default('Tunai');
            $table->dateTime('tgl_pembayaran')->nullable();
            $table->dateTime('tgl_tutup')->nullable();
            $table->text('catatan_tinjauan')->nullable();
            $table->timestamps();
        });

        Schema::create('klaim_asuransis', function (Blueprint $table) {
            $table->id();
            $table->string('id_klaim', 30)->unique();
            $table->foreignId('pembayaran_id')->constrained('pembayarans')->cascadeOnDelete();
            $table->foreignId('polis_asuransi_id')->constrained('polis_asuransis')->cascadeOnDelete();
            $table->date('tgl_pengajuan');
            $table->decimal('total_diajukan', 12, 2)->default(0);
            $table->decimal('total_disetujui', 12, 2)->default(0);
            $table->string('status_klaim', 30)->default('Diajukan');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_klaims', function (Blueprint $table) {
            $table->id();
            $table->string('id_detail_klaim', 30)->unique();
            $table->foreignId('klaim_asuransi_id')->constrained('klaim_asuransis')->cascadeOnDelete();
            $table->string('jenis_biaya', 50);
            $table->decimal('nominal_diajukan', 12, 2)->default(0);
            $table->decimal('nominal_disetujui', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_klaims');
        Schema::dropIfExists('klaim_asuransis');
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('polis_asuransis');
        Schema::dropIfExists('asuransis');
    }
};
