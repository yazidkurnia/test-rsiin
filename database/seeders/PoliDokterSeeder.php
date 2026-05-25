<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PoliDokterSeeder extends Seeder
{
    public function run(): void
    {
        $poliData = [
            ['kode' => 'UMUM',   'nama' => 'Poli Umum',        'deskripsi' => 'Pelayanan kesehatan umum'],
            ['kode' => 'GIGI',   'nama' => 'Poli Gigi',         'deskripsi' => 'Pelayanan kesehatan gigi dan mulut'],
            ['kode' => 'ANAK',   'nama' => 'Poli Anak',         'deskripsi' => 'Pelayanan kesehatan anak'],
            ['kode' => 'KANDUNG','nama' => 'Poli Kandungan',    'deskripsi' => 'Pelayanan kesehatan kandungan'],
            ['kode' => 'MATA',   'nama' => 'Poli Mata',         'deskripsi' => 'Pelayanan kesehatan mata'],
            ['kode' => 'THT',    'nama' => 'Poli THT',          'deskripsi' => 'Telinga, hidung, dan tenggorokan'],
        ];

        foreach ($poliData as $p) {
            Poli::firstOrCreate(['kode' => $p['kode']], $p);
        }

        $dokterData = [
            ['nama' => 'dr. Budi Santoso',       'spesialisasi' => 'Dokter Umum',              'poli_kode' => 'UMUM',    'nip' => 'NIP001'],
            ['nama' => 'dr. Ratna Wulandari',    'spesialisasi' => 'Dokter Umum',              'poli_kode' => 'UMUM',    'nip' => 'NIP002'],
            ['nama' => 'drg. Siti Rahayu',       'spesialisasi' => 'Dokter Gigi',              'poli_kode' => 'GIGI',    'nip' => 'NIP003'],
            ['nama' => 'drg. Hendra Kusuma',     'spesialisasi' => 'Dokter Gigi',              'poli_kode' => 'GIGI',    'nip' => 'NIP004'],
            ['nama' => 'dr. Ahmad Fauzi, Sp.A',  'spesialisasi' => 'Spesialis Anak',           'poli_kode' => 'ANAK',    'nip' => 'NIP005'],
            ['nama' => 'dr. Maria Dewi, Sp.OG',  'spesialisasi' => 'Spesialis Obstetri & Ginekologi', 'poli_kode' => 'KANDUNG', 'nip' => 'NIP006'],
            ['nama' => 'dr. Eko Prasetyo, Sp.M', 'spesialisasi' => 'Spesialis Mata',           'poli_kode' => 'MATA',    'nip' => 'NIP007'],
            ['nama' => 'dr. Dewi Lestari, Sp.THT','spesialisasi' => 'Spesialis THT',           'poli_kode' => 'THT',     'nip' => 'NIP008'],
        ];

        foreach ($dokterData as $d) {
            $poli = Poli::where('kode', $d['poli_kode'])->first();

            $user = User::firstOrCreate(
                ['email' => strtolower(str_replace([' ', '.', ','], ['_', '', ''], $d['nama'])) . '@klinik.com'],
                [
                    'name'     => $d['nama'],
                    'password' => Hash::make('password'),
                    'role'     => 'dokter',
                ]
            );

            Dokter::firstOrCreate(
                ['nip' => $d['nip']],
                [
                    'user_id'      => $user->id,
                    'poli_id'      => $poli?->id,
                    'nama'         => $d['nama'],
                    'spesialisasi' => $d['spesialisasi'],
                    'aktif'        => true,
                ]
            );
        }
    }
}
