<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Pairwise;
use App\Models\BobotKriteria;
use App\Models\HasilAhp;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKriteria   = Kriteria::count();
        $jumlahAlternatif = Alternatif::count();
        $jumlahPairwise   = Pairwise::count();

        // Total pairwise yang harus diisi = n*(n-1)/2
        $n = $jumlahKriteria;
        $totalPairwise = $n > 1 ? $n * ($n - 1) / 2 : 0;
        $pairwiseLengkap = $jumlahPairwise >= ($totalPairwise * 2); // x2 karena kebalikan juga tersimpan

        $bobotKriteria = BobotKriteria::with('kriteria')->get();
        $ranking       = HasilAhp::with('alternatif')->orderBy('ranking')->get();
        $adaHasil      = $ranking->isNotEmpty();

        // CR dari bobot terbaru
        $cr = $bobotKriteria->first()?->cr;
        $crStatus = match(true) {
            $cr === null        => 'belum',
            $cr <= 0.1          => 'konsisten',
            default             => 'tidak_konsisten',
        };

        return view('dashboard.index', compact(
            'jumlahKriteria', 'jumlahAlternatif',
            'jumlahPairwise', 'totalPairwise', 'pairwiseLengkap',
            'bobotKriteria', 'ranking', 'adaHasil',
            'cr', 'crStatus'
        ));
    }
}