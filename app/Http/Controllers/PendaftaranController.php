<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $poli   = Poli::where('aktif', true)->orderBy('nama')->get();
        $dokter = Dokter::where('aktif', true)->orderBy('nama')->get(['id', 'poli_id', 'nama', 'spesialisasi']);

        return view('pendaftaran', compact('poli', 'dokter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'               => 'required|string|max:255',
            'tanggal_lahir'      => 'required|date|before:today',
            'jenis_kelamin'      => 'required|in:L,P',
            'no_telepon'         => 'required|string|max:20',
            'alamat'             => 'required|string|max:500',
            'tanggal_kunjungan'  => 'required|date',
            'poli_id'            => 'required|exists:poli,id',
            'dokter_id'          => 'nullable|exists:dokter,id',
            'cara_bayar'         => 'required|in:umum,bpjs,asuransi,gratis',
        ], [
            'nama.required'              => 'Nama pasien wajib diisi.',
            'tanggal_lahir.required'     => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before'       => 'Tanggal lahir harus sebelum hari ini.',
            'jenis_kelamin.required'     => 'Jenis kelamin wajib dipilih.',
            'no_telepon.required'        => 'Nomor HP wajib diisi.',
            'alamat.required'            => 'Alamat wajib diisi.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'poli_id.required'           => 'Poli tujuan wajib dipilih.',
            'cara_bayar.required'        => 'Jenis pembayaran wajib dipilih.',
        ]);

        $pasien = Pasien::create([
            'no_rm'          => $this->generateNoRm(),
            'nama'           => $validated['nama'],
            'tanggal_lahir'  => $validated['tanggal_lahir'],
            'jenis_kelamin'  => $validated['jenis_kelamin'],
            'no_telepon'     => $validated['no_telepon'],
            'alamat'         => $validated['alamat'],
        ]);

        $kunjungan = Kunjungan::create([
            'no_kunjungan'       => $this->generateNoKunjungan($validated['tanggal_kunjungan']),
            'pasien_id'          => $pasien->id,
            'dokter_id'          => $validated['dokter_id'] ?? null,
            'poli_id'            => $validated['poli_id'],
            'tanggal_kunjungan'  => $validated['tanggal_kunjungan'],
            'tipe'               => 'rawat_jalan',
            'status'             => 'menunggu',
            'cara_bayar'         => $validated['cara_bayar'],
        ]);

        return redirect('/')->with('success', [
            'nama'          => $pasien->nama,
            'no_rm'         => $pasien->no_rm,
            'no_kunjungan'  => $kunjungan->no_kunjungan,
        ]);
    }

    private function generateNoRm(): string
    {
        $last = Pasien::withTrashed()->latest('id')->value('no_rm');
        $next = $last ? (intval(substr($last, 2)) + 1) : 1;
        return 'RM' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    private function generateNoKunjungan(string $tanggal): string
    {
        $prefix = 'KJG' . date('Ymd', strtotime($tanggal));
        $count  = Kunjungan::where('no_kunjungan', 'like', $prefix . '%')->count();
        return $prefix . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }
}
