@extends('layouts.app')

@section('title', 'Pendaftaran Pasien')

@php
$inputCls = 'w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all duration-200 bg-white placeholder-gray-400';
$labelCls = 'block text-sm font-medium text-gray-700 mb-1.5';
$errCls   = 'text-xs text-red-500 mt-1 flex items-center gap-1.5';
@endphp

@section('content')

{{-- Page Title --}}
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Pendaftaran Pasien Baru</h2>
    <p class="text-sm text-gray-500 mt-1">Isi formulir di bawah untuk mendaftarkan pasien dan membuat kunjungan.</p>
</div>

{{-- Success Banner --}}
@if(session('success'))
@php $s = session('success'); @endphp
<div x-data="{ show: true }" x-show="show" x-transition class="mb-6 bg-primary-50 border border-primary-200 rounded-xl p-5 flex items-start gap-4">
    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <div class="flex-1">
        <p class="font-semibold text-primary-800">Pendaftaran Berhasil!</p>
        <p class="text-sm text-primary-700 mt-0.5">Pasien <strong>{{ $s['nama'] }}</strong> telah terdaftar.</p>
        <div class="mt-3 flex flex-wrap gap-3">
            <span class="inline-flex items-center gap-1.5 bg-white border border-primary-200 text-primary-700 text-xs font-medium px-3 py-1.5 rounded-lg">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                No. RM: <strong>{{ $s['no_rm'] }}</strong>
            </span>
            <span class="inline-flex items-center gap-1.5 bg-white border border-primary-200 text-primary-700 text-xs font-medium px-3 py-1.5 rounded-lg">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                No. Kunjungan: <strong>{{ $s['no_kunjungan'] }}</strong>
            </span>
        </div>
    </div>
    <button @click="show = false" class="text-primary-400 hover:text-primary-600 flex-shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>
@endif

{{-- Form --}}
<form method="POST" action="{{ route('pendaftaran.store') }}"
      x-data="{
          selectedPoli: '{{ old('poli_id', '') }}',
          selectedDokter: '{{ old('dokter_id', '') }}',
          dokterByPoli: {{ json_encode($dokter->groupBy('poli_id')->map(fn($d) => $d->values())) }},
          get filteredDokter() { return this.selectedPoli ? (this.dokterByPoli[this.selectedPoli] ?? []) : []; },
          onPoliChange() { if (!this.filteredDokter.find(d => d.id == this.selectedDokter)) this.selectedDokter = ''; }
      }">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ===== DATA PASIEN ===== --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-primary-600 to-primary-500 px-6 py-4 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h3 class="text-white font-semibold text-sm">Data Pasien</h3>
                    <p class="text-primary-100 text-xs">Informasi identitas pasien</p>
                </div>
            </div>
            <div class="p-6 space-y-4">

                {{-- Nama --}}
                <div>
                    <label class="{{ $labelCls }}" for="nama">Nama Lengkap <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                               class="{{ $inputCls }} pl-10 {{ $errors->has('nama') ? 'border-red-400 focus:ring-red-300' : '' }}"
                               placeholder="Masukkan nama lengkap">
                    </div>
                    @error('nama')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label class="{{ $labelCls }}" for="tanggal_lahir">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                               max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                               class="{{ $inputCls }} pl-10 {{ $errors->has('tanggal_lahir') ? 'border-red-400 focus:ring-red-300' : '' }}">
                    </div>
                    @error('tanggal_lahir')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div>
                    <label class="{{ $labelCls }}">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach([['L','Laki-laki','text-primary-700','peer-checked:border-primary-500 peer-checked:bg-primary-50'],['P','Perempuan','text-pink-700','peer-checked:border-pink-400 peer-checked:bg-pink-50']] as [$val,$lbl,$color,$checked])
                        <label class="relative cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="{{ $val }}" {{ old('jenis_kelamin') === $val ? 'checked' : '' }} class="sr-only peer">
                            <div class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border-2 border-gray-200 text-sm font-medium text-gray-600 {{ $checked }} hover:border-gray-300 transition-all">
                                {{ $lbl }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('jenis_kelamin')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- No HP --}}
                <div>
                    <label class="{{ $labelCls }}" for="no_telepon">Nomor HP <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <input type="tel" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                               class="{{ $inputCls }} pl-10 {{ $errors->has('no_telepon') ? 'border-red-400 focus:ring-red-300' : '' }}"
                               placeholder="Contoh: 08123456789">
                    </div>
                    @error('no_telepon')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="{{ $labelCls }}" for="alamat">Alamat <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute top-3 left-0 flex items-start pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="{{ $inputCls }} pl-10 resize-none {{ $errors->has('alamat') ? 'border-red-400 focus:ring-red-300' : '' }}"
                                  placeholder="Jalan, kelurahan, kecamatan, kota">{{ old('alamat') }}</textarea>
                    </div>
                    @error('alamat')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        {{-- ===== DATA KUNJUNGAN ===== --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-teal-600 to-teal-500 px-6 py-4 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <h3 class="text-white font-semibold text-sm">Data Kunjungan</h3>
                    <p class="text-teal-100 text-xs">Jadwal dan tujuan kunjungan</p>
                </div>
            </div>
            <div class="p-6 space-y-4">

                {{-- Tanggal Kunjungan --}}
                <div>
                    <label class="{{ $labelCls }}" for="tanggal_kunjungan">Tanggal Kunjungan <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </span>
                        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan"
                               value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}"
                               class="{{ $inputCls }} pl-10 {{ $errors->has('tanggal_kunjungan') ? 'border-red-400 focus:ring-red-300' : '' }}">
                    </div>
                    @error('tanggal_kunjungan')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Poli --}}
                <div>
                    <label class="{{ $labelCls }}" for="poli_id">Poli Tujuan <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </span>
                        <select id="poli_id" name="poli_id" x-model="selectedPoli" @change="onPoliChange()"
                                class="{{ $inputCls }} pl-10 pr-10 appearance-none cursor-pointer {{ $errors->has('poli_id') ? 'border-red-400 focus:ring-red-300' : '' }}">
                            <option value="">— Pilih Poli —</option>
                            @foreach($poli as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 pointer-events-none"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></span>
                    </div>
                    @error('poli_id')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Dokter --}}
                <div>
                    <label class="{{ $labelCls }}" for="dokter_id">Dokter <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none" :class="filteredDokter.length ? 'text-gray-400' : 'text-gray-300'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <select id="dokter_id" name="dokter_id" x-model="selectedDokter" :disabled="!filteredDokter.length"
                                class="{{ $inputCls }} pl-10 pr-10 appearance-none cursor-pointer disabled:bg-gray-50 disabled:text-gray-400 disabled:cursor-not-allowed">
                            <template x-if="!filteredDokter.length"><option value="">— Pilih poli terlebih dahulu —</option></template>
                            <template x-if="filteredDokter.length"><option value="">— Pilih Dokter —</option></template>
                            <template x-for="d in filteredDokter" :key="d.id">
                                <option :value="d.id" x-text="d.nama + (d.spesialisasi ? ' · ' + d.spesialisasi : '')" :selected="selectedDokter == d.id"></option>
                            </template>
                        </select>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 pointer-events-none"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></span>
                    </div>
                </div>

                {{-- Jenis Pembayaran --}}
                <div>
                    <label class="{{ $labelCls }}">Jenis Pembayaran <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach([['umum','💳','Umum'],['bpjs','🏥','BPJS'],['asuransi','📋','Asuransi'],['gratis','🎁','Gratis']] as [$val,$icon,$lbl])
                        <label class="relative cursor-pointer">
                            <input type="radio" name="cara_bayar" value="{{ $val }}" {{ old('cara_bayar','umum') === $val ? 'checked' : '' }} class="sr-only peer">
                            <div class="flex items-center gap-2 px-3 py-2.5 rounded-lg border-2 border-gray-200 text-sm font-medium text-gray-600 peer-checked:border-primary-500 peer-checked:bg-primary-50 peer-checked:text-primary-700 hover:border-gray-300 transition-all">
                                <span>{{ $icon }}</span><span>{{ $lbl }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('cara_bayar')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

    </div>

    {{-- Submit Bar --}}
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4">
        <p class="text-sm text-gray-500 flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
            Pastikan semua data sudah benar sebelum mendaftar.
        </p>
        <button type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-8 py-3 rounded-xl shadow-sm transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Daftarkan Pasien
        </button>
    </div>

</form>
@endsection
