@extends('layouts.app')

@section('title', 'Riwayat Asesmen — ' . $pasien->nama)

@php $containerClass = 'max-w-4xl'; @endphp

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
    <a href="{{ route('pasien.index') }}" class="hover:text-primary-600 transition-colors">Data Pasien</a>
    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-900 font-medium">Riwayat Asesmen — {{ $pasien->nama }}</span>
</div>

{{-- Patient Header Card --}}
<div class="bg-gradient-to-r from-primary-600 to-primary-500 rounded-2xl shadow-sm px-6 py-5 mb-6">
    <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            </div>
            <div>
                <p class="text-primary-100 text-xs font-medium uppercase tracking-wide">Nama Pasien</p>
                <p class="text-white font-bold text-lg leading-tight mt-0.5">{{ $pasien->nama }}</p>
            </div>
        </div>
        <div class="w-px h-10 bg-white/20 hidden sm:block"></div>
        <div>
            <p class="text-primary-100 text-xs font-medium uppercase tracking-wide">No. Rekam Medis</p>
            <p class="text-white font-mono font-semibold mt-0.5">{{ $pasien->no_rm }}</p>
        </div>
        <div class="w-px h-10 bg-white/20 hidden sm:block"></div>
        <div>
            <p class="text-primary-100 text-xs font-medium uppercase tracking-wide">Tanggal Lahir</p>
            <p class="text-white font-semibold mt-0.5">{{ $pasien->tanggal_lahir->format('d M Y') }}</p>
        </div>
        <div class="w-px h-10 bg-white/20 hidden sm:block"></div>
        <div>
            <p class="text-primary-100 text-xs font-medium uppercase tracking-wide">Jenis Kelamin</p>
            <p class="text-white font-semibold mt-0.5">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
        </div>
        <div class="ml-auto">
            <span class="inline-flex items-center gap-1.5 bg-white/20 text-white text-sm font-medium px-3 py-1.5 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/></svg>
                {{ $riwayat->count() }} Asesmen
            </span>
        </div>
    </div>
</div>

{{-- Empty State --}}
@if($riwayat->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-8 py-16 text-center">
    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
    </div>
    <h3 class="text-gray-900 font-semibold text-base mb-1">Belum ada riwayat asesmen</h3>
    <p class="text-gray-500 text-sm">Asesmen akan muncul di sini setelah dokter mengisi form pemeriksaan.</p>
    <a href="{{ route('pasien.index') }}"
       class="mt-6 inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-800 font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Data Pasien
    </a>
</div>

{{-- Timeline --}}
@else
<div class="relative">
    {{-- Timeline line --}}
    <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-gray-200 hidden sm:block" style="margin-left: 1px"></div>

    <div class="space-y-5">
        @foreach($riwayat as $item)
        @php
            $k = $item->kunjungan;
            $tdText = ($item->tekanan_darah_sistolik && $item->tekanan_darah_diastolik)
                ? $item->tekanan_darah_sistolik . '/' . $item->tekanan_darah_diastolik . ' mmHg'
                : null;
        @endphp
        <div class="relative flex gap-5">
            {{-- Timeline dot --}}
            <div class="hidden sm:flex flex-col items-center flex-shrink-0">
                <div class="w-3 h-3 rounded-full bg-primary-500 border-2 border-white shadow-sm mt-5 z-10"></div>
            </div>

            {{-- Card --}}
            <div class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Card Header --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-gray-100">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-2 text-gray-900">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                            <span class="font-semibold text-sm">{{ $k->tanggal_kunjungan->format('d M Y') }}</span>
                        </div>
                        @if($k->poli)
                        <span class="inline-flex items-center gap-1 bg-teal-50 text-teal-700 text-xs font-medium px-2.5 py-1 rounded-full border border-teal-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            {{ $k->poli->nama }}
                        </span>
                        @endif
                        @if($k->dokter)
                        <span class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-700 text-xs font-medium px-2.5 py-1 rounded-full border border-indigo-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0"/></svg>
                            {{ $k->dokter->nama }}
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-gray-400">{{ $item->created_at->format('H:i') }} WIB</span>
                        <a href="{{ route('asesmen.edit', $item) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-medium text-primary-600 hover:text-primary-800 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors border border-primary-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            Edit
                        </a>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    {{-- Vital Signs Pills --}}
                    @if($tdText || $item->suhu || $item->berat_badan)
                    <div class="flex flex-wrap gap-2">
                        @if($tdText)
                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-medium px-3 py-1.5 rounded-full border border-red-100">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                            TD: {{ $tdText }}
                        </span>
                        @endif
                        @if($item->suhu)
                        <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 text-xs font-medium px-3 py-1.5 rounded-full border border-orange-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.76 4.5 4.98V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.981c0-1.22-.807-2.28-1.907-2.407A41.482 41.482 0 0012 2.25z"/></svg>
                            Suhu: {{ $item->suhu }} °C
                        </span>
                        @endif
                        @if($item->berat_badan)
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-3 py-1.5 rounded-full border border-blue-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971z"/></svg>
                            BB: {{ $item->berat_badan }} kg
                        </span>
                        @endif
                    </div>
                    @endif

                    {{-- Keluhan Utama --}}
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-1">Keluhan Utama</p>
                        <p class="text-sm text-gray-800 leading-relaxed">{{ $item->keluhan_utama }}</p>
                    </div>

                    {{-- Diagnosis & Tindakan --}}
                    @if($item->diagnosis_awal || $item->tindakan)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        @if($item->diagnosis_awal)
                        <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                            <p class="text-xs text-indigo-500 uppercase tracking-wide font-medium mb-1.5 flex items-center gap-1.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                Diagnosis Awal
                            </p>
                            <p class="text-sm text-indigo-900 font-medium">{{ $item->diagnosis_awal }}</p>
                        </div>
                        @endif
                        @if($item->tindakan)
                        <div class="bg-teal-50 rounded-xl p-4 border border-teal-100">
                            <p class="text-xs text-teal-500 uppercase tracking-wide font-medium mb-1.5 flex items-center gap-1.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.798-1.332 2.798H4.13c-1.36 0-2.333-1.799-1.332-2.798L4.2 15.3"/></svg>
                                Tindakan / Terapi
                            </p>
                            <p class="text-sm text-teal-900 leading-relaxed">{{ $item->tindakan }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Catatan Dokter --}}
                    @if($item->catatan_dokter)
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="text-xs text-gray-400 uppercase tracking-wide font-medium mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                            Catatan Dokter
                        </p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $item->catatan_dokter }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Back Button --}}
<div class="mt-6">
    <a href="{{ route('pasien.index') }}"
       class="inline-flex items-center gap-2 border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium px-6 py-3 rounded-xl transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Data Pasien
    </a>
</div>

@endsection
