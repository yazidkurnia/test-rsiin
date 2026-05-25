@extends('layouts.app')

@section('title', 'Edit Asesmen — ' . $asesmen->kunjungan->pasien->nama)

@php
$kunjungan = $asesmen->kunjungan;
$pasien    = $kunjungan->pasien;
$inputCls  = 'w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all duration-200 bg-white placeholder-gray-400';
$labelCls  = 'block text-sm font-medium text-gray-700 mb-1.5';
$errCls    = 'text-xs text-red-500 mt-1 flex items-center gap-1.5';
@endphp

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('pasien.index') }}" class="hover:text-primary-600 transition-colors">Data Pasien</a>
    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('asesmen.riwayat', $pasien) }}" class="hover:text-primary-600 transition-colors">Riwayat — {{ $pasien->nama }}</a>
    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Edit Asesmen</span>
</div>

{{-- Patient Info Bar --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4 mb-6">
    <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">Pasien</p>
            <p class="font-semibold text-gray-900 mt-0.5">{{ $pasien->nama }}</p>
        </div>
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">No. RM</p>
            <p class="font-mono font-semibold text-gray-900 mt-0.5">{{ $pasien->no_rm }}</p>
        </div>
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">No. Kunjungan</p>
            <p class="font-mono font-semibold text-gray-900 mt-0.5">{{ $kunjungan->no_kunjungan }}</p>
        </div>
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">Tanggal</p>
            <p class="font-semibold text-gray-900 mt-0.5">{{ $kunjungan->tanggal_kunjungan->format('d M Y') }}</p>
        </div>
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">Poli</p>
            <p class="font-semibold text-gray-900 mt-0.5">{{ $kunjungan->poli?->nama ?? '—' }}</p>
        </div>
        @if($kunjungan->dokter)
        <div class="w-px h-8 bg-gray-200 hidden sm:block"></div>
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide font-medium">Dokter</p>
            <p class="font-semibold text-gray-900 mt-0.5">{{ $kunjungan->dokter->nama }}</p>
        </div>
        @endif
        <div class="ml-auto">
            <a href="{{ route('asesmen.riwayat', $pasien) }}"
               class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Lihat Riwayat
            </a>
        </div>
    </div>
</div>

{{-- Form --}}
<form method="POST" action="{{ route('asesmen.update', $asesmen) }}">
    @csrf
    @method('PUT')
    @include('asesmen._form', ['model' => $asesmen])

    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
        <a href="{{ route('asesmen.riwayat', $pasien) }}"
           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium px-6 py-3 rounded-xl transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <button type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-8 py-3 rounded-xl shadow-sm transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection
