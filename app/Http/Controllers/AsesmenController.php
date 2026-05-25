<?php

namespace App\Http\Controllers;

use App\Models\Asesmen;
use App\Models\Kunjungan;
use App\Models\Pasien;
use Illuminate\Http\Request;

class AsesmenController extends Controller
{
    public function form(Kunjungan $kunjungan)
    {
        if ($kunjungan->asesmen) {
            return redirect()->route('asesmen.edit', $kunjungan->asesmen);
        }
        $kunjungan->load(['pasien', 'poli', 'dokter']);
        return view('asesmen.create', compact('kunjungan'));
    }

    public function store(Request $request, Kunjungan $kunjungan)
    {
        if ($kunjungan->asesmen) {
            return redirect()->route('asesmen.edit', $kunjungan->asesmen)
                ->with('flash_error', 'Asesmen untuk kunjungan ini sudah ada. Silakan edit.');
        }

        $validated = $this->validate($request);

        Asesmen::create(array_merge($validated, ['kunjungan_id' => $kunjungan->id]));

        if ($kunjungan->status === 'menunggu') {
            $kunjungan->update(['status' => 'dalam_pemeriksaan']);
        }

        return redirect()->route('pasien.index')
            ->with('flash_success', "Asesmen untuk {$kunjungan->pasien->nama} berhasil disimpan.");
    }

    public function edit(Asesmen $asesmen)
    {
        $asesmen->load(['kunjungan.pasien', 'kunjungan.poli', 'kunjungan.dokter']);
        return view('asesmen.edit', compact('asesmen'));
    }

    public function update(Request $request, Asesmen $asesmen)
    {
        $validated = $this->validate($request);
        $asesmen->update($validated);

        return redirect()->route('pasien.index')
            ->with('flash_success', "Asesmen untuk {$asesmen->kunjungan->pasien->nama} berhasil diperbarui.");
    }

    public function riwayat(Pasien $pasien)
    {
        $riwayat = Asesmen::whereHas('kunjungan', fn($q) => $q->where('pasien_id', $pasien->id))
            ->with(['kunjungan.poli', 'kunjungan.dokter'])
            ->orderByDesc('created_at')
            ->get();

        return view('asesmen.riwayat', compact('pasien', 'riwayat'));
    }

    private function validate(Request $request): array
    {
        return $request->validate([
            'keluhan_utama'           => 'required|string|max:1000',
            'tekanan_darah_sistolik'  => 'nullable|integer|between:50,300',
            'tekanan_darah_diastolik' => 'nullable|integer|between:30,200',
            'suhu'                    => 'nullable|numeric|between:30,45',
            'berat_badan'             => 'nullable|numeric|between:1,300',
            'diagnosis_awal'          => 'nullable|string|max:500',
            'tindakan'                => 'nullable|string|max:2000',
            'catatan_dokter'          => 'nullable|string|max:2000',
        ], [
            'keluhan_utama.required'           => 'Keluhan utama wajib diisi.',
            'tekanan_darah_sistolik.between'   => 'Tekanan darah sistolik harus antara 50–300 mmHg.',
            'tekanan_darah_diastolik.between'  => 'Tekanan darah diastolik harus antara 30–200 mmHg.',
            'suhu.between'                     => 'Suhu tubuh harus antara 30–45 °C.',
            'berat_badan.between'              => 'Berat badan harus antara 1–300 kg.',
        ]);
    }
}
