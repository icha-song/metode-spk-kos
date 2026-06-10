<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\RekomendasiController;
use App\Models\Kriteria;
use App\Models\Alternatif;


// ── Halaman Publik ────────────────────────────────────────────
Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi');

// ── Home → Dashboard ──────────────────────────────────────────
Route::get('/', fn() => redirect()->route('dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ── Kriteria (pakai URL eksplisit karena pluralize bug) ────────
Route::get('/kriteria',              [KriteriaController::class, 'index']  )->name('kriteria.index');
Route::get('/kriteria/create',       [KriteriaController::class, 'create'] )->name('kriteria.create');
Route::post('/kriteria',             [KriteriaController::class, 'store']  )->name('kriteria.store');
Route::get('/kriteria/{kriteria}/edit',   [KriteriaController::class, 'edit'])->name('kriteria.edit');
Route::put('/kriteria/{kriteria}',        [KriteriaController::class, 'update'])->name('kriteria.update');
Route::delete('/kriteria/{kriteria}',     [KriteriaController::class, 'destroy'])->name('kriteria.destroy');

// ── Alternatif Kos ────────────────────────────────────────────
Route::resource('alternatif', AlternatifController::class);

// ── AHP ───────────────────────────────────────────────────────
Route::get('/pairwise',  [AhpController::class, 'pairwise']    )->name('ahp.pairwise');
Route::post('/pairwise', [AhpController::class, 'savePairwise'])->name('ahp.savePairwise');
Route::get('/hasil',     [AhpController::class, 'hasil']       )->name('ahp.hasil');

// ── API: badge counts untuk sidebar ──────────────────────────
Route::get('/api/counts', function () {
    return response()->json([
        'kriteria'   => Kriteria::count(),
        'alternatif' => Alternatif::count(),
    ]);
})->name('api.counts');