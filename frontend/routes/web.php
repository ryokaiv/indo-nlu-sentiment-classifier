<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SentimenController;

// Route untuk menampilkan halaman dashboard dan tabel riwayat
Route::get('/', [SentimenController::class, 'index'])->name('dashboard');

// Route untuk memproses form (submit teks ke FastAPI)
Route::post('/analisis', [SentimenController::class, 'analisis'])->name('analisis.store');