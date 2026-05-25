<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::query();

        if ($nama = trim($request->input('nama', ''))) {
            $query->whereHas('pasien', function ($q) use ($nama) {
                $q->where('nama', 'like', "%{$nama}%");
            });
        }

        if ($dari = $request->input('tanggal_dari')) {
            $query->whereDate('tanggal_kunjungan', '>=', $dari);
        }

        if ($sampai = $request->input('tanggal_sampai')) {
            $query->whereDate('tanggal_kunjungan', '<=', $sampai);
        }

        if ($dokterId = $request->input('dokter_id')) {
            $query->where('dokter_id', $dokterId);
        }

        if ($diagnosa = trim($request->input('diagnosa', ''))) {
            $query->whereHas('asesmen', function ($q) use ($diagnosa) {
                $q->where('diagnosis_awal', 'like', "%{$diagnosa}%");
            });
        }

        $statusLaporan = $request->input('status_laporan');
        if ($statusLaporan === 'terdaftar') {
            $query->where('status', 'menunggu');
        } elseif ($statusLaporan === 'sudah_asesmen') {
            $query->whereIn('status', ['dalam_pemeriksaan', 'selesai']);
        } elseif ($statusLaporan === 'batal') {
            $query->where('status', 'batal');
        }

        // Aggregate stats on the filtered base query (before select/with/paginate)
        $stats = (clone $query)->selectRaw("
            COUNT(*) as total,
            SUM(status = 'menunggu') as terdaftar,
            SUM(status IN ('dalam_pemeriksaan', 'selesai')) as sudah_asesmen,
            SUM(status = 'batal') as batal
        ")->first();

        $rows = $query
            ->select(['id', 'no_kunjungan', 'tanggal_kunjungan', 'status', 'pasien_id', 'poli_id', 'dokter_id'])
            ->with([
                'pasien:id,nama,no_rm',
                'poli:id,nama',
                'dokter:id,nama',
                'asesmen:id,kunjungan_id,diagnosis_awal',
            ])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $dokterList = Dokter::where('aktif', true)->orderBy('nama')->get(['id', 'nama']);

        return view('laporan.index', compact('rows', 'stats', 'dokterList'));
    }
}
