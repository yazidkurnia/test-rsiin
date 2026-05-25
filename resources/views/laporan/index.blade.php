@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@php
$containerClass = 'max-w-7xl';

$f = [
    'nama'           => request('nama', ''),
    'tanggal_dari'   => request('tanggal_dari', ''),
    'tanggal_sampai' => request('tanggal_sampai', ''),
    'dokter_id'      => request('dokter_id', ''),
    'diagnosa'       => request('diagnosa', ''),
    'status_laporan' => request('status_laporan', ''),
];

$hasFilter = collect($f)->contains(fn($v) => $v !== '');

$statusCfg = [
    'menunggu'          => ['label' => 'Menunggu',       'cls' => 'bg-amber-50 text-amber-700 border-amber-100'],
    'dipanggil'         => ['label' => 'Dipanggil',      'cls' => 'bg-sky-50 text-sky-700 border-sky-100'],
    'dalam_pemeriksaan' => ['label' => 'Pemeriksaan',    'cls' => 'bg-blue-50 text-blue-700 border-blue-100'],
    'selesai'           => ['label' => 'Selesai',        'cls' => 'bg-green-50 text-green-700 border-green-100'],
    'batal'             => ['label' => 'Batal',          'cls' => 'bg-red-50 text-red-700 border-red-100'],
];

$statusLaporanLabel = [
    'terdaftar'     => 'Terdaftar',
    'sudah_asesmen' => 'Sudah Asesmen',
    'batal'         => 'Batal',
];
@endphp

@section('content')

{{-- Page Header --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Laporan Kunjungan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Rekap dan pencarian data kunjungan pasien</p>
    </div>
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Data per {{ now()->format('d M Y') }}
    </div>
</div>

{{-- ===== FILTER PANEL ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-5">
    <div class="bg-gradient-to-r from-gray-700 to-gray-600 px-6 py-4 flex items-center gap-3">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        </div>
        <div class="flex-1">
            <h3 class="text-white font-semibold text-sm">Filter Laporan</h3>
            <p class="text-gray-300 text-xs">Kosongkan semua field untuk menampilkan semua data</p>
        </div>
        @if($hasFilter)
        <span class="inline-flex items-center gap-1 bg-white/20 text-white text-xs font-medium px-2.5 py-1 rounded-full">
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.553.894l-4 2A1 1 0 016 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"/></svg>
            Filter Aktif
        </span>
        @endif
    </div>

    <form method="GET" action="{{ route('laporan.index') }}" class="p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-5">

            {{-- Nama Pasien --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Nama Pasien</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="nama" value="{{ $f['nama'] }}"
                           placeholder="Cari nama pasien…"
                           class="w-full pl-9 pr-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white placeholder-gray-400 transition-all">
                </div>
            </div>

            {{-- Tanggal Dari --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Tanggal Dari</label>
                <input type="date" name="tanggal_dari" value="{{ $f['tanggal_dari'] }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white transition-all">
            </div>

            {{-- Tanggal Sampai --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Tanggal Sampai</label>
                <input type="date" name="tanggal_sampai" value="{{ $f['tanggal_sampai'] }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white transition-all">
            </div>

            {{-- Dokter --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Dokter</label>
                <select name="dokter_id"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white transition-all">
                    <option value="">Semua Dokter</option>
                    @foreach($dokterList as $dok)
                    <option value="{{ $dok->id }}" {{ $f['dokter_id'] == $dok->id ? 'selected' : '' }}>
                        {{ $dok->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Diagnosa --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Diagnosa</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </span>
                    <input type="text" name="diagnosa" value="{{ $f['diagnosa'] }}"
                           placeholder="Cari diagnosa…"
                           class="w-full pl-9 pr-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white placeholder-gray-400 transition-all">
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Status</label>
                <select name="status_laporan"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent bg-white transition-all">
                    <option value="">Semua Status</option>
                    <option value="terdaftar"     {{ $f['status_laporan'] === 'terdaftar'     ? 'selected' : '' }}>Terdaftar (Belum Asesmen)</option>
                    <option value="sudah_asesmen" {{ $f['status_laporan'] === 'sudah_asesmen' ? 'selected' : '' }}>Sudah Asesmen</option>
                    <option value="batal"         {{ $f['status_laporan'] === 'batal'         ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 pt-1 border-t border-gray-100">
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-sm transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Terapkan Filter
            </button>
            @if($hasFilter)
            <a href="{{ route('laporan.index') }}"
               class="inline-flex items-center gap-2 border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium px-5 py-2.5 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                Reset Filter
            </a>
            @endif
        </div>
    </form>
</div>

{{-- ===== ACTIVE FILTER CHIPS ===== --}}
@if($hasFilter)
<div class="flex flex-wrap items-center gap-2 mb-5">
    <span class="text-xs text-gray-400 font-medium">Filter aktif:</span>
    @if($f['nama'])
    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full">
        Pasien: <strong>{{ $f['nama'] }}</strong>
    </span>
    @endif
    @if($f['tanggal_dari'] || $f['tanggal_sampai'])
    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full">
        Tanggal:
        @if($f['tanggal_dari'] && $f['tanggal_sampai'])
            <strong>{{ \Carbon\Carbon::parse($f['tanggal_dari'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($f['tanggal_sampai'])->format('d M Y') }}</strong>
        @elseif($f['tanggal_dari'])
            <strong>≥ {{ \Carbon\Carbon::parse($f['tanggal_dari'])->format('d M Y') }}</strong>
        @else
            <strong>≤ {{ \Carbon\Carbon::parse($f['tanggal_sampai'])->format('d M Y') }}</strong>
        @endif
    </span>
    @endif
    @if($f['dokter_id'])
    @php $dokNama = $dokterList->firstWhere('id', $f['dokter_id'])?->nama ?? '—'; @endphp
    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full">
        Dokter: <strong>{{ $dokNama }}</strong>
    </span>
    @endif
    @if($f['diagnosa'])
    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full">
        Diagnosa: <strong>{{ $f['diagnosa'] }}</strong>
    </span>
    @endif
    @if($f['status_laporan'])
    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs font-medium px-2.5 py-1 rounded-full">
        Status: <strong>{{ $statusLaporanLabel[$f['status_laporan']] ?? $f['status_laporan'] }}</strong>
    </span>
    @endif
</div>
@endif

{{-- ===== SUMMARY STATS ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">

    {{-- Total --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-2xl font-bold text-gray-900 tabular-nums">{{ number_format($stats->total) }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Total Kunjungan</p>
        </div>
    </div>

    {{-- Terdaftar --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-2xl font-bold text-gray-900 tabular-nums">{{ number_format($stats->terdaftar) }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Terdaftar</p>
        </div>
    </div>

    {{-- Sudah Asesmen --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
        <div class="w-10 h-10 bg-teal-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-2xl font-bold text-gray-900 tabular-nums">{{ number_format($stats->sudah_asesmen) }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Sudah Asesmen</p>
        </div>
    </div>

    {{-- Batal --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
        <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-2xl font-bold text-gray-900 tabular-nums">{{ number_format($stats->batal) }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Batal</p>
        </div>
    </div>

</div>

{{-- ===== DATA TABLE ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- Table Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-gray-100">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            <span class="text-sm font-semibold text-gray-700">Daftar Kunjungan</span>
        </div>
        @if($rows->total() > 0)
        <p class="text-xs text-gray-400">
            Menampilkan <span class="font-semibold text-gray-600">{{ $rows->firstItem() }}–{{ $rows->lastItem() }}</span>
            dari <span class="font-semibold text-gray-600">{{ number_format($rows->total()) }}</span> data
        </p>
        @endif
    </div>

    @if($rows->isEmpty())
    {{-- Empty State --}}
    <div class="px-8 py-16 text-center">
        <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9zm3.75 11.625a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        </div>
        <h3 class="text-gray-900 font-semibold text-base mb-1">Tidak ada data</h3>
        <p class="text-gray-500 text-sm">
            @if($hasFilter)
            Tidak ada kunjungan yang sesuai dengan filter yang diterapkan.
            @else
            Belum ada data kunjungan yang tersimpan.
            @endif
        </p>
        @if($hasFilter)
        <a href="{{ route('laporan.index') }}"
           class="mt-4 inline-flex items-center gap-1.5 text-sm text-primary-600 hover:text-primary-800 font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            Hapus semua filter
        </a>
        @endif
    </div>

    @else
    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-10">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden md:table-cell">No. Kunjungan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pasien</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Poli</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden sm:table-cell">Dokter</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide hidden xl:table-cell">Diagnosa Awal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($rows as $k)
                @php $rowNum = ($rows->currentPage() - 1) * $rows->perPage() + $loop->iteration; @endphp
                <tr class="hover:bg-gray-50/60 transition-colors group">

                    {{-- No --}}
                    <td class="px-4 py-3 text-gray-400 text-xs font-mono">{{ $rowNum }}</td>

                    {{-- Tanggal --}}
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-800 text-xs whitespace-nowrap">
                            {{ $k->tanggal_kunjungan->format('d M Y') }}
                        </div>
                    </td>

                    {{-- No. Kunjungan --}}
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="font-mono text-xs text-gray-500 bg-gray-50 px-2 py-0.5 rounded">{{ $k->no_kunjungan }}</span>
                    </td>

                    {{-- Pasien --}}
                    <td class="px-4 py-3">
                        <div class="font-semibold text-gray-900 leading-tight">{{ $k->pasien?->nama ?? '—' }}</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $k->pasien?->no_rm ?? '' }}</div>
                    </td>

                    {{-- Poli --}}
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="text-sm text-gray-700">{{ $k->poli?->nama ?? '—' }}</span>
                    </td>

                    {{-- Dokter --}}
                    <td class="px-4 py-3 hidden sm:table-cell">
                        @if($k->dokter?->nama)
                        <span class="text-sm text-gray-700">{{ $k->dokter->nama }}</span>
                        @else
                        <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>

                    {{-- Diagnosa --}}
                    <td class="px-4 py-3 hidden xl:table-cell max-w-xs">
                        @if($k->asesmen?->diagnosis_awal)
                        <span class="text-sm text-gray-700 line-clamp-1">{{ $k->asesmen->diagnosis_awal }}</span>
                        @else
                        <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3">
                        @php $cfg = $statusCfg[$k->status] ?? ['label' => $k->status, 'cls' => 'bg-gray-50 text-gray-600 border-gray-100']; @endphp
                        <span class="inline-flex items-center text-xs font-medium px-2.5 py-1 rounded-full border {{ $cfg['cls'] }}">
                            {{ $cfg['label'] }}
                        </span>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($rows->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs text-gray-400">
            Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}
        </p>
        {{ $rows->links() }}
    </div>
    @endif
    @endif

</div>

@endsection
