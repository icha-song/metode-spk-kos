<?php

namespace App\Http\Controllers;

use App\Services\AhpService;
use App\Models\Pairwise;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class AhpController extends Controller
{
    public function __construct(private AhpService $ahpService) {}

    /**
     * Halaman form pairwise comparison
     */
    public function pairwise()
    {
        $matrixView = $this->ahpService->getMatrixForView();
        $matrixView['ri'] = $this->ahpService->getRI($matrixView['n']);
        return view('ahp.pairwise', $matrixView);
    }

    /**
     * Simpan nilai pairwise dari form
     */
    public function savePairwise(Request $request)
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $n        = $kriteria->count();

        // Validasi: semua sel upper triangle harus diisi angka 1-9
        $rules = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $rules["matrix_{$i}_{$j}"] = 'required|numeric|min:1|max:9';
            }
        }
        $request->validate($rules);

        // Simpan ke database
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $nilai         = (float) $request->input("matrix_{$i}_{$j}");
                $kriteriaI     = $kriteria[$i];
                $kriteriaJ     = $kriteria[$j];

                // Simpan A vs B
                Pairwise::updateOrCreate(
                    [
                        'kriteria_baris_id' => $kriteriaI->id,
                        'kriteria_kolom_id' => $kriteriaJ->id,
                    ],
                    ['nilai' => $nilai]
                );

                // Simpan B vs A (kebalikan)
                Pairwise::updateOrCreate(
                    [
                        'kriteria_baris_id' => $kriteriaJ->id,
                        'kriteria_kolom_id' => $kriteriaI->id,
                    ],
                    ['nilai' => 1 / $nilai]
                );
            }
        }

        return redirect()->route('ahp.hasil')
            ->with('success', 'Pairwise comparison berhasil disimpan.');
    }

    /**
     * Halaman hasil perhitungan AHP + ranking kos
     */
    public function hasil()
    {
        try {
            $hasil = $this->ahpService->hitung();

            // Simpan ke DB agar bisa diakses lagi nanti
            $this->ahpService->simpanHasil(
                $hasil['weights'],
                $hasil['kriteria'],
                $hasil['consistency'],
                $hasil['ranking'],
            );

            return view('ahp.hasil', $hasil);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}