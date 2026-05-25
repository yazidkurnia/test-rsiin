{{--
    Shared asesmen form fields.
    $model = Asesmen instance (edit) or null (create)
    $inputCls, $labelCls, $errCls must be defined in the parent view.
--}}

<div class="space-y-6">

    {{-- ===== SECTION 1: KELUHAN ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-500 px-6 py-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3v-3z"/></svg>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm">Keluhan Pasien</h3>
                <p class="text-primary-100 text-xs">Anamnesis awal</p>
            </div>
        </div>
        <div class="p-6">
            <label class="{{ $labelCls }}" for="keluhan_utama">
                Keluhan Utama <span class="text-red-500">*</span>
            </label>
            <textarea id="keluhan_utama" name="keluhan_utama" rows="4"
                      class="{{ $inputCls }} resize-none {{ $errors->has('keluhan_utama') ? 'border-red-400 focus:ring-red-300' : '' }}"
                      placeholder="Deskripsikan keluhan yang dirasakan pasien…">{{ old('keluhan_utama', $model?->keluhan_utama) }}</textarea>
            @error('keluhan_utama')
            <p class="{{ $errCls }}">
                <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
            @enderror
        </div>
    </div>

    {{-- ===== SECTION 2: TANDA-TANDA VITAL ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-teal-500 px-6 py-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm">Tanda-Tanda Vital</h3>
                <p class="text-teal-100 text-xs">Semua field opsional</p>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                {{-- Tekanan Darah --}}
                <div class="sm:col-span-1">
                    <label class="{{ $labelCls }}">Tekanan Darah</label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <input type="number" name="tekanan_darah_sistolik"
                                   value="{{ old('tekanan_darah_sistolik', $model?->tekanan_darah_sistolik) }}"
                                   min="50" max="300" placeholder="Sistol"
                                   class="{{ $inputCls }} {{ $errors->has('tekanan_darah_sistolik') ? 'border-red-400 focus:ring-red-300' : '' }} pr-2 text-center">
                        </div>
                        <span class="text-gray-400 font-bold text-lg flex-shrink-0">/</span>
                        <div class="relative flex-1">
                            <input type="number" name="tekanan_darah_diastolik"
                                   value="{{ old('tekanan_darah_diastolik', $model?->tekanan_darah_diastolik) }}"
                                   min="30" max="200" placeholder="Diastol"
                                   class="{{ $inputCls }} {{ $errors->has('tekanan_darah_diastolik') ? 'border-red-400 focus:ring-red-300' : '' }} text-center">
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">mmHg</p>
                    @error('tekanan_darah_sistolik')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                    @error('tekanan_darah_diastolik')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Suhu Tubuh --}}
                <div>
                    <label class="{{ $labelCls }}" for="suhu">Suhu Tubuh</label>
                    <div class="relative">
                        <input type="number" id="suhu" name="suhu" step="0.1"
                               value="{{ old('suhu', $model?->suhu) }}"
                               min="30" max="45" placeholder="36.5"
                               class="{{ $inputCls }} pr-14 {{ $errors->has('suhu') ? 'border-red-400 focus:ring-red-300' : '' }}">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-sm text-gray-400 pointer-events-none font-medium">°C</span>
                    </div>
                    @error('suhu')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

                {{-- Berat Badan --}}
                <div>
                    <label class="{{ $labelCls }}" for="berat_badan">Berat Badan</label>
                    <div class="relative">
                        <input type="number" id="berat_badan" name="berat_badan" step="0.1"
                               value="{{ old('berat_badan', $model?->berat_badan) }}"
                               min="1" max="300" placeholder="60"
                               class="{{ $inputCls }} pr-10 {{ $errors->has('berat_badan') ? 'border-red-400 focus:ring-red-300' : '' }}">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-sm text-gray-400 pointer-events-none font-medium">kg</span>
                    </div>
                    @error('berat_badan')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
                </div>

            </div>
        </div>
    </div>

    {{-- ===== SECTION 3: PEMERIKSAAN & TINDAKAN ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 px-6 py-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm">Pemeriksaan & Tindakan</h3>
                <p class="text-indigo-100 text-xs">Diagnosis, terapi, dan catatan dokter</p>
            </div>
        </div>
        <div class="p-6 space-y-5">

            {{-- Diagnosis Awal --}}
            <div>
                <label class="{{ $labelCls }}" for="diagnosis_awal">Diagnosis Awal</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </span>
                    <input type="text" id="diagnosis_awal" name="diagnosis_awal"
                           value="{{ old('diagnosis_awal', $model?->diagnosis_awal) }}"
                           class="{{ $inputCls }} pl-10 {{ $errors->has('diagnosis_awal') ? 'border-red-400 focus:ring-red-300' : '' }}"
                           placeholder="Contoh: Hipertensi Esensial, ISPA, dll.">
                </div>
                @error('diagnosis_awal')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
            </div>

            {{-- Tindakan / Terapi --}}
            <div>
                <label class="{{ $labelCls }}" for="tindakan">Tindakan / Terapi</label>
                <textarea id="tindakan" name="tindakan" rows="3"
                          class="{{ $inputCls }} resize-none {{ $errors->has('tindakan') ? 'border-red-400 focus:ring-red-300' : '' }}"
                          placeholder="Deskripsikan tindakan medis atau terapi yang diberikan…">{{ old('tindakan', $model?->tindakan) }}</textarea>
                @error('tindakan')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
            </div>

            {{-- Catatan Dokter --}}
            <div>
                <label class="{{ $labelCls }}" for="catatan_dokter">Catatan Dokter</label>
                <textarea id="catatan_dokter" name="catatan_dokter" rows="3"
                          class="{{ $inputCls }} resize-none {{ $errors->has('catatan_dokter') ? 'border-red-400 focus:ring-red-300' : '' }}"
                          placeholder="Catatan tambahan dari dokter…">{{ old('catatan_dokter', $model?->catatan_dokter) }}</textarea>
                @error('catatan_dokter')<p class="{{ $errCls }}"><svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p>@enderror
            </div>

        </div>
    </div>

</div>
