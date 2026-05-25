<?php

use App\Http\Controllers\AsesmenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PendaftaranController::class, 'index'])->name('pendaftaran');
Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/kunjungan/{kunjungan}/edit', [PasienController::class, 'edit'])->name('kunjungan.edit');
Route::put('/kunjungan/{kunjungan}', [PasienController::class, 'update'])->name('kunjungan.update');
Route::patch('/kunjungan/{kunjungan}/batal', [PasienController::class, 'batal'])->name('kunjungan.batal');

Route::get('/kunjungan/{kunjungan}/asesmen', [AsesmenController::class, 'form'])->name('asesmen.form');
Route::post('/kunjungan/{kunjungan}/asesmen', [AsesmenController::class, 'store'])->name('asesmen.store');
Route::get('/asesmen/{asesmen}/edit', [AsesmenController::class, 'edit'])->name('asesmen.edit');
Route::put('/asesmen/{asesmen}', [AsesmenController::class, 'update'])->name('asesmen.update');
Route::get('/pasien/{pasien}/riwayat-asesmen', [AsesmenController::class, 'riwayat'])->name('asesmen.riwayat');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
