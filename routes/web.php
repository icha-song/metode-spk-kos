<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;

// Home
Route::get('/', fn() => redirect()->route('ahp.pairwise'));

// Kriteria
Route::resource('kriteria', KriteriaController::class);

// Alternatif (Kos)
Route::resource('alternatif', AlternatifController::class);

// AHP
Route::get('/pairwise',         [AhpController::class, 'pairwise'])->name('ahp.pairwise');
Route::post('/pairwise',        [AhpController::class, 'savePairwise'])->name('ahp.savePairwise');
Route::get('/hasil',            [AhpController::class, 'hasil'])->name('ahp.hasil');