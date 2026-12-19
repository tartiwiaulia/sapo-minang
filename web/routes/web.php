<?php

use Illuminate\Support\Facades\Route;

// Frontend Panggil Apo? (mode contoh: belum memanggil layanan AI)
Route::view('/', 'beranda')->name('beranda');
Route::view('/tanya', 'tanya')->name('tanya');
Route::view('/main', 'main')->name('main');
Route::view('/profil', 'profil')->name('profil');
Route::view('/sumber', 'sumber')->name('sumber');
Route::view('/kesehatan', 'kesehatan')->name('kesehatan');
