<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaptchaController;
use Illuminate\Support\Facades\Route;

// Frontend SapoMinang (mode contoh: belum memanggil layanan AI)
Route::view('/', 'beranda')->name('beranda');
Route::view('/tanya', 'tanya')->name('tanya');
Route::view('/main', 'main')->name('main');
Route::view('/kamus', 'kamus')->name('kamus');
Route::view('/sumber', 'sumber')->name('sumber');
Route::view('/kesehatan', 'kesehatan')->name('kesehatan');

// Akun
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:20,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:10,1');
});
Route::get('/captcha', [CaptchaController::class, 'gambar'])->middleware('throttle:40,1')->name('captcha');
Route::post('/keluar', [AuthController::class, 'keluar'])->middleware('auth')->name('keluar');
Route::view('/profil', 'profil')->middleware('auth')->name('profil');
