@extends('layouts.app')

@section('title', 'Data Pasien')

@php
$containerClass = 'max-w-7xl';

$statusCfg = [
    'menunggu'          => ['label' => 'Menunggu',        'cls' => 'bg-yellow-100 text-yellow-800 ring-yellow-200'],
    'dipanggil'         => ['label' => 'Dipanggil',       'cls' => 'bg-blue-100 text-blue-800 ring-blue-200'],
    'dalam_pemeriksaan' => ['label' => 'Pemeriksaan',     'cls' => 'bg-indigo-100 text-indigo-800 ring-indigo-200'],
    'selesai'           => ['label' => 'Selesai',          'cls' => 'bg-green-100 text-green-800 ring-green-200'],
    'batal'             => ['label' => 'Batal',            'cls' => 'bg-red-100 text-red-800 ring-red-200'],
];

$bayarCfg = [
    'umum'      => ['label' => 'Umum',      'cls' => 'bg-gray-100 text-gray-600'],
    'bpjs'      => ['label' => 'BPJS',      'cls' => 'bg-emerald-100 text-emerald-700'],
    'asuransi'  => ['label' => 'Asuransi',  'cls' => 'bg-sky-100 text-sky-700'],
    'gratis'    => ['label' => 'Gratis',    'cls' => 'bg-purple-100 text-purple-700'],
];
@endphp

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Data Pasien</h2>
        <p class="text-sm text-gray-500 mt-1">Daftar seluruh pasien dan riwayat kunjungan.</p>
    </div>
    <a href="{{ route('pendaftaran') }}"
       class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all active:scale-95">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Daftar Baru
    </a>
</div>

{{-- ===== STATS ===== --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label' => 'Total Kunjungan',  'val' => $stats->total,   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'text-primary-600 bg-primary-50'],
        ['label' => 'Menunggu',         'val' => $stats->menunggu,'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0',         'color' => 'text-yellow-600 bg-yellow-50'],
        ['label' => 'Pemeriksaan',      'val' => $stats->periksa, 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'color' => 'text-indigo-600 bg-indigo-50'],
        ['label' => 'Selesai',          'val' => $stats->selesai, 'icon' => 'M5 13l4 4L19 7',                                        'color' => 'text-green-600 bg-green-50'],
    ] as $s)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm px-4 py-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 {{ $s['color'] }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">{{ number_format($s['val']) }}</p>
            <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- ===== SEARCH & FILTER ===== --}}
<form method="GET" action="{{ route('pasien.index') }}"
      class="bg-white rounded-xl border border-gray-100 shadow-sm px-4 py-3 mb-4 flex flex-col sm:flex-row gap-3">
    <div class="relative flex-1">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </span>
        <input type="text" name="cari" value="{{ request('cari') }}"
               class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent"
               placeholder="Cari nama pasien, No. RM, atau No. Kunjungan…">
    </div>
    <div class="relative">
        <select name="status"
                class="pl-3 pr-8 py-2 rounded-lg border border-gray-200 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent appearance-none cursor-pointer bg-white w-full sm:w-auto">
            <option value="">Semua Status</option>
            @foreach($statusCfg as $val => $cfg)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $cfg['label'] }}</option>
            @endforeach
        </select>
        <span class="absolute inset-y-0 right-0 flex items-center pr-2 text-gray-400 pointer-events-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </span>
    </div>
    <div class="flex gap-2">
        <button type="submit"
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Cari
        </button>
        @if(request('cari') || request('status'))
        <a href="{{ route('pasien.index') }}"
           class="inline-flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium px-4 py-2 rounded-lg transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            Reset
        </a>
        @endif
    </div>
</form>

{{-- ===== TABLE ===== --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    @if($rows->isEmpty())
    <div class="flex flex-col items-center justify-center py-16 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <p class="text-gray-500 font-medium">Tidak ada data ditemukan</p>
        <p class="text-gray-400 text-sm mt-1">
            @if(request('cari') || request('status'))
                Coba ubah filter pencarian Anda.
            @else
                Belum ada pasien yang terdaftar.
            @endif
        </p>
    </div>
    @else

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap">No. RM</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap">Nama Pasien</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap hidden md:table-cell">Tgl Lahir</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap hidden lg:table-cell">No HP</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap hidden sm:table-cell">Poli</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap hidden lg:table-cell">Dokter</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap hidden md:table-cell">Tgl Kunjungan</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap">Pembayaran</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 whitespace-nowrap">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600 whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($rows as $k)
                @php
                    $st       = $statusCfg[$k->status] ?? ['label' => $k->status, 'cls' => 'bg-gray-100 text-gray-600 ring-gray-200'];
                    $bp       = $bayarCfg[$k->cara_bayar] ?? ['label' => $k->cara_bayar, 'cls' => 'bg-gray-100 text-gray-600'];
                    $canBatal = !in_array($k->status, ['selesai', 'batal']);
                    $hasAsesm = (bool) $k->asesmen;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="font-mono text-xs font-medium text-gray-700 bg-gray-100 px-2 py-1 rounded">{{ $k->pasien->no_rm }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-gray-900">{{ $k->pasien->nama }}</div>
                        <div class="text-xs text-gray-400">{{ $k->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600 hidden md:table-cell">
                        {{ $k->pasien->tanggal_lahir?->format('d M Y') ?? '—' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600 hidden lg:table-cell">
                        {{ $k->pasien->no_telepon ?? '—' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap hidden sm:table-cell">
                        <span class="text-gray-700">{{ $k->poli?->nama ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="text-gray-700">{{ $k->dokter?->nama ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-600 hidden md:table-cell">
                        {{ $k->tanggal_kunjungan->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center text-xs font-medium px-2 py-0.5 rounded-full {{ $bp['cls'] }}">
                            {{ $bp['label'] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center text-xs font-medium px-2.5 py-1 rounded-full ring-1 {{ $st['cls'] }}">
                            {{ $st['label'] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center justify-end gap-1">

                            {{-- Asesmen --}}
                            <a href="{{ route('asesmen.form', $k) }}"
                               title="{{ $hasAsesm ? 'Edit asesmen' : 'Isi asesmen' }}"
                               class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1.5 rounded-lg transition-colors
                                      {{ $hasAsesm ? 'text-teal-700 bg-teal-50 hover:bg-teal-100' : 'text-gray-600 hover:text-teal-700 hover:bg-teal-50' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                {{ $hasAsesm ? 'Asesmen ✓' : 'Asesmen' }}
                            </a>

                            {{-- Riwayat --}}
                            <a href="{{ route('asesmen.riwayat', $k->pasien) }}"
                               title="Riwayat asesmen"
                               class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-indigo-700 hover:bg-indigo-50 px-2.5 py-1.5 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Riwayat
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('kunjungan.edit', $k) }}"
                               title="Edit data"
                               class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-primary-700 hover:bg-primary-50 px-2.5 py-1.5 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>

                            {{-- Batal --}}
                            @if($canBatal)
                            <div x-data="{ confirm: false }">
                                <button type="button" @click="confirm = true"
                                        title="Batalkan kunjungan"
                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-red-700 hover:bg-red-50 px-2.5 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Batal
                                </button>

                                {{-- Confirmation overlay --}}
                                <div x-show="confirm" x-cloak @click.outside="confirm = false"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/30 backdrop-blur-sm">
                                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 max-w-sm w-full">
                                        <div class="flex items-start gap-4 mb-5">
                                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900 text-sm">Batalkan Kunjungan?</h4>
                                                <p class="text-sm text-gray-500 mt-1">
                                                    Kunjungan <strong>{{ $k->no_kunjungan }}</strong> atas nama <strong>{{ $k->pasien->nama }}</strong> akan dibatalkan. Tindakan ini tidak dapat diurungkan.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex gap-3">
                                            <button @click="confirm = false"
                                                    class="flex-1 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                                                Kembali
                                            </button>
                                            <form method="POST" action="{{ route('kunjungan.batal', $k) }}" class="flex-1">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                        class="w-full px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                                                    Ya, Batalkan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="text-xs text-gray-300 px-2.5 py-1.5">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($rows->hasPages())
    <div class="px-4 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-500">
            Menampilkan <strong>{{ $rows->firstItem() }}–{{ $rows->lastItem() }}</strong>
            dari <strong>{{ $rows->total() }}</strong> data
        </p>
        {{ $rows->links() }}
    </div>
    @else
    <div class="px-4 py-3 border-t border-gray-100">
        <p class="text-sm text-gray-500">Total <strong>{{ $rows->total() }}</strong> data</p>
    </div>
    @endif

    @endif
</div>

@endsection
