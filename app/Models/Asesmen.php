<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asesmen extends Model
{
    protected $table = 'asesmen';

    protected $fillable = [
        'kunjungan_id', 'perawat_id',
        'tekanan_darah_sistolik', 'tekanan_darah_diastolik',
        'nadi', 'suhu', 'respirasi', 'saturasi_oksigen',
        'berat_badan', 'tinggi_badan',
        'keluhan_utama', 'riwayat_penyakit_sekarang', 'riwayat_penyakit_dahulu',
        'riwayat_alergi', 'riwayat_pengobatan',
        'pemeriksaan_fisik', 'diagnosis_awal', 'tindakan', 'catatan_dokter',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function perawat()
    {
        return $this->belongsTo(User::class, 'perawat_id');
    }

    public function getTekananDarahAttribute(): string
    {
        if ($this->tekanan_darah_sistolik && $this->tekanan_darah_diastolik) {
            return "{$this->tekanan_darah_sistolik}/{$this->tekanan_darah_diastolik} mmHg";
        }
        return '—';
    }
}
