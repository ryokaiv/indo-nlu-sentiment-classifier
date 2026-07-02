<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SentimenController;

Route::get('/', [SentimenController::class, 'index']);
Route::post('/analisa', [SentimenController::class, 'analisa'])->name('sentimen.analisa');