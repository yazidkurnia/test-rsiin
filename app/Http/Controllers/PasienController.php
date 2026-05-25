<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Poli;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['pasien', 'poli', 'dokter', 'asesmen'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id');

        if ($cari = trim($request->input('cari', ''))) {
            $query->where(function ($q) use ($cari) {
                $q->whereHas('pasien', function ($p) use ($cari) {
                    $p->where('nama', 'like', "%{$cari}%")
                      ->orWhere('no_rm', 'like', "%{$cari}%");
                })->orWhere('no_kunjungan', 'like', "%{$cari}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $rows  = $query->paginate(15)->withQueryString();
        $stats = Kunjungan::selectRaw("
            COUNT(*) as total,
            SUM(status = 'menunggu') as menunggu,
            SUM(status = 'dalam_pemeriksaan') as periksa,
            SUM(status = 'selesai') as selesai,
            SUM(status = 'batal') as batal
        ")->first();

        return view('pasien.index', compact('rows', 'stats'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'poli', 'dokter']);
        $poli   = Poli::where('aktif', true)->orderBy('nama')->get();
        $dokter = Dokter::where('aktif', true)->orderBy('nama')->get(['id', 'poli_id', 'nama', 'spesialisasi']);

        return view('pasien.edit', compact('kunjungan', 'poli', 'dokter'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'tanggal_lahir'     => 'required|date|before:today',
            'jenis_kelamin'     => 'required|in:L,P',
            'no_telepon'        => 'required|string|max:20',
            'alamat'            => 'required|string|max:500',
            'tanggal_kunjungan' => 'required|date',
            'poli_id'           => 'required|exists:poli,id',
            'dokter_id'         => 'nullable|exists:dokter,id',
            'cara_bayar'        => 'required|in:umum,bpjs,asuransi,gratis',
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

        $kunjungan->pasien->update([
            'nama'          => $validated['nama'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'no_telepon'    => $validated['no_telepon'],
            'alamat'        => $validated['alamat'],
        ]);

        if (!in_array($kunjungan->status, ['selesai', 'batal'])) {
            $kunjungan->update([
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'poli_id'           => $validated['poli_id'],
                'dokter_id'         => $validated['dokter_id'],
                'cara_bayar'        => $validated['cara_bayar'],
            ]);
        }

        return redirect()->route('pasien.index')
            ->with('flash_success', "Data pasien {$kunjungan->pasien->nama} berhasil diperbarui.");
    }

    public function batal(Kunjungan $kunjungan)
    {
        if (in_array($kunjungan->status, ['selesai', 'batal'])) {
            return back()->with('flash_error', 'Kunjungan tidak dapat dibatalkan.');
        }

        $kunjungan->update(['status' => 'batal']);

        return back()->with('flash_success', "Kunjungan {$kunjungan->no_kunjungan} atas nama {$kunjungan->pasien->nama} berhasil dibatalkan.");
    }
}
