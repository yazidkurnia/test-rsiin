<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = ['user_id', 'poli_id', 'nip', 'nama', 'spesialisasi', 'no_telepon', 'aktif'];

    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }
}
