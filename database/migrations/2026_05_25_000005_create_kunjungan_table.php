<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->string('no_kunjungan', 30)->unique()->comment('Nomor antrian / registrasi');
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('dokter_id')->nullable()->constrained('dokter')->nullOnDelete();
            $table->foreignId('poli_id')->nullable()->constrained('poli')->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->enum('tipe', ['rawat_jalan', 'rawat_inap', 'ugd'])->default('rawat_jalan');
            $table->enum('status', ['menunggu', 'dipanggil', 'dalam_pemeriksaan', 'selesai', 'batal'])->default('menunggu');
            $table->text('keluhan_utama')->nullable();
            $table->enum('cara_bayar', ['umum', 'bpjs', 'asuransi', 'gratis'])->default('umum');
            $table->string('no_asuransi', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
