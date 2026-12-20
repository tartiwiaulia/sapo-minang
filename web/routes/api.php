<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\PohonController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

// API untuk frontend (resources/js/tanya.js).
// Tanpa middleware session: endpoint ini publik, dipanggil dari halaman /tanya.
Route::post('/tanya', [AiController::class, 'tanya']);
Route::post('/nada', [AiController::class, 'nada']);
Route::post('/suara', [AiController::class, 'suara'])->middleware('throttle:60,1');
Route::get('/kesehatan', [AiController::class, 'kesehatan']);

// Pohon keluarga user yang login (tamu memakai localStorage).
// Pakai middleware 'web' supaya sesi login Laravel terbaca; tanpa itu API stateless -> selalu 401.
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/pohon', [PohonController::class, 'index']);
    Route::post('/pohon', [PohonController::class, 'store']);
    Route::delete('/pohon/{kode}', [PohonController::class, 'destroy']);

    // riwayat chat Batanyo (daftar obrolan + obrolan baru)
    Route::get('/riwayat', [RiwayatController::class, 'index']);
    Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->whereNumber('id');
    Route::put('/riwayat', [RiwayatController::class, 'simpan'])->middleware('throttle:120,1');
    Route::delete('/riwayat/{id}', [RiwayatController::class, 'hapus'])->whereNumber('id');
});
