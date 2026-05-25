<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'no_kunjungan', 'pasien_id', 'dokter_id', 'poli_id',
        'tanggal_kunjungan', 'tipe', 'status', 'keluhan_utama',
        'cara_bayar', 'no_asuransi',
    ];

    protected $casts = ['tanggal_kunjungan' => 'date'];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    public function asesmen()
    {
        return $this->hasOne(Asesmen::class);
    }
}
