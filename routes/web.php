<?php

use App\Http\Controllers\PasienController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PendaftaranController::class, 'index'])->name('pendaftaran');
Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/kunjungan/{kunjungan}/edit', [PasienController::class, 'edit'])->name('kunjungan.edit');
Route::put('/kunjungan/{kunjungan}', [PasienController::class, 'update'])->name('kunjungan.update');
Route::patch('/kunjungan/{kunjungan}/batal', [PasienController::class, 'batal'])->name('kunjungan.batal');
