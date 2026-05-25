<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pasien extends Model
{
    use SoftDeletes;

    protected $table = 'pasien';

    protected $fillable = [
        'no_rm', 'nik', 'nama', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'golongan_darah', 'alamat', 'no_telepon',
        'email', 'agama', 'status_pernikahan', 'pekerjaan',
        'nama_penjamin', 'no_telepon_penjamin', 'no_bpjs',
    ];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
