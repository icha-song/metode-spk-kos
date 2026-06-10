<?php

namespace App\Http\Controllers;

use App\Models\HasilAhp;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\NilaiAlternatif;

class RekomendasiController extends Controller
{
    public function index()
    {
        $ranking       = HasilAhp::with('alternatif')->orderBy('ranking')->get();
        $kriteria      = Kriteria::orderBy('kode')->get();
        $bobotKriteria = BobotKriteria::with('kriteria')->get();

        // Nilai aktual [alternatif_id][kriteria_id] => nilai
        $map = [];
        foreach (NilaiAlternatif::all() as $n) {
            $map[$n->alternatif_id][$n->kriteria_id] = $n->nilai;
        }
        $nilaiKos = collect($map);

        $cr          = $bobotKriteria->first()?->cr;
        $isKonsisten = $cr !== null && $cr <= 0.1;

        // Siapkan data JSON untuk JavaScript — diproses di controller bukan di blade
        $kosJson = $ranking->map(function ($item) use ($kriteria, $nilaiKos, $bobotKriteria) {
            $kos       = $item->alternatif;
            $nilaiList = [];

            foreach ($kriteria as $k) {
                $bobot       = $bobotKriteria->where('kriteria_id', $k->id)->first();
                $nilaiList[] = [
                    'nama'  => $k->nama,
                    'tipe'  => $k->tipe,
                    'nilai' => $nilaiKos[$kos->id][$k->id] ?? 0,
                    'bobot' => $bobot ? round($bobot->bobot * 100, 1) : 0,
                ];
            }

            return [
                'id'         => $item->id,
                'ranking'    => $item->ranking,
                'skor'       => $item->skor,
                'nama'       => $kos->nama,
                'alamat'     => $kos->alamat,
                'pemilik'    => $kos->pemilik,
                'no_telp'    => $kos->no_telp,
                'keterangan' => $kos->keterangan,
                'fasilitas'  => $kos->getFasilitasArray(),
                'kriteria'   => $nilaiList,
            ];
        });

        return view('rekomendasi.index', compact(
            'ranking', 'kriteria', 'bobotKriteria',
            'nilaiKos', 'cr', 'isKonsisten', 'kosJson'
        ));
    }
}