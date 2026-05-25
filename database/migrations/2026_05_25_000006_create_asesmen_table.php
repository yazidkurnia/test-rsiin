<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asesmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kunjungan_id')->unique()->constrained('kunjungan')->cascadeOnDelete();
            $table->foreignId('perawat_id')->nullable()->constrained('users')->nullOnDelete()->comment('User perawat yang mengisi');

            // Tanda-tanda vital
            $table->unsignedSmallInteger('tekanan_darah_sistolik')->nullable()->comment('mmHg');
            $table->unsignedSmallInteger('tekanan_darah_diastolik')->nullable()->comment('mmHg');
            $table->unsignedTinyInteger('nadi')->nullable()->comment('kali/menit');
            $table->decimal('suhu', 4, 1)->nullable()->comment('Celsius');
            $table->unsignedTinyInteger('respirasi')->nullable()->comment('kali/menit');
            $table->unsignedTinyInteger('saturasi_oksigen')->nullable()->comment('%');
            $table->decimal('berat_badan', 5, 1)->nullable()->comment('kg');
            $table->decimal('tinggi_badan', 5, 1)->nullable()->comment('cm');

            // Anamnesis
            $table->text('keluhan_utama')->nullable();
            $table->text('riwayat_penyakit_sekarang')->nullable();
            $table->text('riwayat_penyakit_dahulu')->nullable();
            $table->text('riwayat_alergi')->nullable();
            $table->text('riwayat_pengobatan')->nullable();

            // Catatan dokter
            $table->text('pemeriksaan_fisik')->nullable();
            $table->text('catatan_dokter')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asesmen');
    }
};
