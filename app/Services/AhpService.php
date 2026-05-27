<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Pairwise;
use App\Models\BobotKriteria;
use App\Models\HasilAhp;
use Illuminate\Support\Collection;

class AhpService
{
    /**
     * Tabel Random Index (RI) dari Saaty (1980)
     * Index ke-n = RI untuk n kriteria (index 0 & 1 = 0 karena tidak relevan)
     */
    private array $riTable = [
        0 => 0.00,
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    // =========================================================
    // LANGKAH 1: BANGUN MATRIKS PAIRWISE
    // =========================================================

    /**
     * Ambil semua nilai pairwise dari database dan susun menjadi matriks n x n.
     *
     * Diagonal = 1 (kriteria dibanding dirinya sendiri)
     * Jika A vs B = 3, maka B vs A = 1/3 (otomatis)
     *
     * @return array ['matrix' => array[][], 'kriteria' => Collection]
     */
    public function buildMatrix(): array
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $n        = $kriteria->count();

        // Inisialisasi matriks n x n dengan 1 (default diagonal)
        $matrix = array_fill(0, $n, array_fill(0, $n, 1.0));

        // Ambil semua data pairwise dari DB
        $pairwiseData = Pairwise::with(['kriteriaBaris', 'kriteriaKolom'])->get();

        // Buat index kriteria: id => posisi (0, 1, 2, ...)
        $indexMap = [];
        foreach ($kriteria as $idx => $k) {
            $indexMap[$k->id] = $idx;
        }

        // Isi matriks dari data pairwise
        foreach ($pairwiseData as $pw) {
            $i = $indexMap[$pw->kriteria_baris_id] ?? null;
            $j = $indexMap[$pw->kriteria_kolom_id] ?? null;

            if ($i !== null && $j !== null) {
                $matrix[$i][$j] = (float) $pw->nilai;
                $matrix[$j][$i] = 1 / (float) $pw->nilai; // Nilai kebalikan otomatis
            }
        }

        return [
            'matrix'   => $matrix,
            'kriteria' => $kriteria,
            'n'        => $n,
        ];
    }

    // =========================================================
    // LANGKAH 2: NORMALISASI MATRIKS
    // =========================================================

    /**
     * Normalisasi matriks pairwise:
     * 1. Jumlahkan setiap kolom
     * 2. Bagi setiap nilai dengan jumlah kolomnya
     *
     * @param  array $matrix  Matriks pairwise n x n
     * @return array ['normalized' => array[][], 'colSums' => array[]]
     */
    public function normalizeMatrix(array $matrix): array
    {
        $n       = count($matrix);
        $colSums = array_fill(0, $n, 0.0);

        // Hitung jumlah tiap kolom
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Bagi setiap nilai dengan jumlah kolomnya
        $normalized = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $colSums[$j] != 0
                    ? $matrix[$i][$j] / $colSums[$j]
                    : 0;
            }
        }

        return [
            'normalized' => $normalized,
            'colSums'    => $colSums,
        ];
    }

    // =========================================================
    // LANGKAH 3: HITUNG BOBOT PRIORITAS (EIGEN VECTOR)
    // =========================================================

    /**
     * Hitung bobot prioritas setiap kriteria.
     * Caranya: rata-rata dari setiap baris pada matriks ternormalisasi.
     *
     * Rumus: bobot[i] = jumlah baris[i] / n
     *
     * @param  array $normalized  Matriks ternormalisasi n x n
     * @return array Bobot tiap kriteria [bobot_0, bobot_1, ...]
     */
    public function calculateWeights(array $normalized): array
    {
        $n       = count($normalized);
        $weights = [];

        for ($i = 0; $i < $n; $i++) {
            $rowSum      = array_sum($normalized[$i]);
            $weights[$i] = $rowSum / $n;
        }

        return $weights;
    }

    // =========================================================
    // LANGKAH 4: UJI KONSISTENSI (CONSISTENCY CHECK)
    // =========================================================

    /**
     * Hitung Consistency Ratio (CR) untuk memvalidasi pairwise comparison.
     *
     * Langkah:
     * 1. Hitung Weighted Sum Vector (WSV) = matriks awal x bobot
     * 2. Hitung Consistency Vector (CV)   = WSV / bobot
     * 3. Hitung λmax = rata-rata CV
     * 4. Hitung CI   = (λmax - n) / (n - 1)
     * 5. Hitung CR   = CI / RI
     *
     * CR < 0.1 → penilaian KONSISTEN dan dapat dipercaya
     *
     * @param  array $matrix   Matriks pairwise asli n x n
     * @param  array $weights  Bobot prioritas hasil normalisasi
     * @return array ['wsv' => [], 'cv' => [], 'lambda_max' => float, 'ci' => float, 'cr' => float, 'is_consistent' => bool]
     */
    public function checkConsistency(array $matrix, array $weights): array
    {
        $n = count($matrix);

        // 1. Weighted Sum Vector (WSV)
        // Setiap baris dari matriks awal dikalikan dengan bobot, lalu dijumlahkan
        $wsv = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $wsv[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // 2. Consistency Vector (CV) = WSV / bobot
        $cv = [];
        for ($i = 0; $i < $n; $i++) {
            $cv[$i] = $weights[$i] != 0 ? $wsv[$i] / $weights[$i] : 0;
        }

        // 3. λmax = rata-rata CV
        $lambdaMax = array_sum($cv) / $n;

        // 4. Consistency Index (CI)
        $ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0;

        // 5. Random Index (RI) dari tabel Saaty
        $ri = $this->riTable[$n] ?? 1.49;

        // 6. Consistency Ratio (CR)
        $cr = $ri != 0 ? $ci / $ri : 0;

        return [
            'wsv'           => $wsv,
            'cv'            => $cv,
            'lambda_max'    => $lambdaMax,
            'ci'            => $ci,
            'ri'            => $ri,
            'cr'            => $cr,
            'is_consistent' => $cr <= 0.1,
        ];
    }

    // =========================================================
    // LANGKAH 5: NORMALISASI NILAI ALTERNATIF
    // =========================================================

    /**
     * Normalisasi nilai tiap kos per kriteria.
     *
     * Benefit → nilai / max(nilai)       : semakin besar semakin baik
     * Cost    → min(nilai) / nilai       : semakin kecil semakin baik
     *
     * @param  Collection $kriteria    Koleksi model Kriteria
     * @param  Collection $alternatif  Koleksi model Alternatif (dengan relasi nilaiAlternatif)
     * @return array Matriks ternormalisasi [alternatif_id][kriteria_id] => nilai_norm
     */
    public function normalizeAlternatif(Collection $kriteria, Collection $alternatif): array
    {
        $normalized = [];

        foreach ($kriteria as $k) {
            // Kumpulkan semua nilai untuk kriteria ini
            $nilaiPerKos = [];
            foreach ($alternatif as $alt) {
                $nilaiPerKos[$alt->id] = (float) ($alt->nilaiAlternatif
                    ->where('kriteria_id', $k->id)
                    ->first()
                    ->nilai ?? 0);
            }

            $maxNilai = max($nilaiPerKos);
            $minNilai = min($nilaiPerKos);

            // Normalisasi berdasarkan tipe kriteria
            foreach ($alternatif as $alt) {
                $nilai = $nilaiPerKos[$alt->id];

                if ($k->tipe === 'benefit') {
                    $normalized[$alt->id][$k->id] = $maxNilai != 0 ? $nilai / $maxNilai : 0;
                } else {
                    // cost: gunakan min/nilai agar nilai terkecil = 1 (terbaik)
                    $normalized[$alt->id][$k->id] = $nilai != 0 ? $minNilai / $nilai : 0;
                }
            }
        }

        return $normalized;
    }

    // =========================================================
    // LANGKAH 6: HITUNG SKOR AKHIR DAN RANKING
    // =========================================================

    /**
     * Hitung skor akhir tiap kos dengan rumus:
     * Skor = Σ (nilai_ternormalisasi[i][j] × bobot[j])
     *
     * @param  array      $normalizedAlt  Nilai ternormalisasi [alt_id][kriteria_id]
     * @param  array      $weights        Bobot tiap kriteria [0..n-1]
     * @param  Collection $kriteria       Koleksi model Kriteria (urut sesuai weights)
     * @param  Collection $alternatif     Koleksi model Alternatif
     * @return array Hasil ranking: [['alternatif' => model, 'skor' => float, 'ranking' => int], ...]
     */
    public function calculateScores(
        array $normalizedAlt,
        array $weights,
        Collection $kriteria,
        Collection $alternatif
    ): array {
        $scores = [];

        foreach ($alternatif as $alt) {
            $skor = 0.0;

            foreach ($kriteria as $idx => $k) {
                $nilaiNorm = $normalizedAlt[$alt->id][$k->id] ?? 0;
                $bobot     = $weights[$idx] ?? 0;
                $skor     += $nilaiNorm * $bobot;
            }

            $scores[] = [
                'alternatif' => $alt,
                'skor'       => $skor,
            ];
        }

        // Urutkan dari skor tertinggi ke terendah
        usort($scores, fn($a, $b) => $b['skor'] <=> $a['skor']);

        // Tambahkan ranking
        foreach ($scores as $rank => &$item) {
            $item['ranking'] = $rank + 1;
        }

        return $scores;
    }

    // =========================================================
    // MAIN METHOD: JALANKAN SELURUH PROSES AHP
    // =========================================================

    /**
     * Jalankan seluruh proses AHP dari awal hingga ranking.
     * Method ini merangkum semua langkah di atas.
     *
     * @return array Semua hasil perhitungan AHP lengkap
     * @throws \Exception jika data tidak cukup
     */
    public function hitung(): array
    {
        // Ambil data dari DB
        $kriteria    = Kriteria::orderBy('kode')->get();
        $alternatif  = Alternatif::with('nilaiAlternatif')->get();

        if ($kriteria->count() < 2) {
            throw new \Exception('Minimal 2 kriteria diperlukan.');
        }
        if ($alternatif->count() < 2) {
            throw new \Exception('Minimal 2 alternatif kos diperlukan.');
        }

        // Langkah 1: Bangun matriks pairwise
        $matrixData  = $this->buildMatrix();
        $matrix      = $matrixData['matrix'];
        $n           = $matrixData['n'];

        // Langkah 2: Normalisasi matriks
        $normData    = $this->normalizeMatrix($matrix);
        $normalized  = $normData['normalized'];
        $colSums     = $normData['colSums'];

        // Langkah 3: Hitung bobot prioritas
        $weights     = $this->calculateWeights($normalized);

        // Langkah 4: Uji konsistensi
        $consistency = $this->checkConsistency($matrix, $weights);

        // Langkah 5: Normalisasi nilai alternatif
        $normalizedAlt = $this->normalizeAlternatif($kriteria, $alternatif);

        // Langkah 6: Hitung skor dan ranking
        $ranking     = $this->calculateScores($normalizedAlt, $weights, $kriteria, $alternatif);

        return [
            'kriteria'       => $kriteria,
            'alternatif'     => $alternatif,
            'matrix'         => $matrix,
            'col_sums'       => $colSums,
            'normalized'     => $normalized,
            'weights'        => $weights,
            'consistency'    => $consistency,
            'normalized_alt' => $normalizedAlt,
            'ranking'        => $ranking,
        ];
    }

    // =========================================================
    // SIMPAN HASIL KE DATABASE
    // =========================================================

    /**
     * Simpan hasil bobot dan ranking ke database.
     * Dipanggil setelah hitung() berhasil.
     *
     * @param  array      $weights      Bobot tiap kriteria
     * @param  Collection $kriteria     Koleksi model Kriteria
     * @param  array      $consistency  Hasil uji konsistensi
     * @param  array      $ranking      Hasil ranking alternatif
     */
    public function simpanHasil(
        array $weights,
        Collection $kriteria,
        array $consistency,
        array $ranking
    ): void {
        // Hapus data lama dulu
        BobotKriteria::truncate();
        HasilAhp::truncate();

        // Simpan bobot tiap kriteria
        foreach ($kriteria as $idx => $k) {
            BobotKriteria::create([
                'kriteria_id' => $k->id,
                'bobot'       => $weights[$idx],
                'lambda_max'  => $consistency['lambda_max'],
                'ci'          => $consistency['ci'],
                'cr'          => $consistency['cr'],
            ]);
        }

        // Simpan ranking tiap kos
        foreach ($ranking as $item) {
            HasilAhp::create([
                'alternatif_id' => $item['alternatif']->id,
                'skor'          => $item['skor'],
                'ranking'       => $item['ranking'],
            ]);
        }
    }

    // =========================================================
    // HELPER: FORMAT DATA UNTUK TAMPILAN VIEW
    // =========================================================

    /**
     * Siapkan data matriks pairwise untuk ditampilkan di view (blade).
     * Mengembalikan array yang mudah di-loop di template.
     */
    public function getMatrixForView(): array
    {
        $data      = $this->buildMatrix();
        $matrix    = $data['matrix'];
        $kriteria  = $data['kriteria'];
        $n         = $data['n'];

        $rows = [];
        foreach ($kriteria as $i => $ki) {
            $cols = [];
            foreach ($kriteria as $j => $kj) {
                $nilai = $matrix[$i][$j];
                $cols[] = [
                    'i'        => $i,
                    'j'        => $j,
                    'nilai'    => $nilai,
                    'display'  => $i === $j
                        ? '1'
                        : ($i < $j
                            ? number_format($nilai, 0)
                            : '1/' . number_format(1 / $nilai, 0)),
                    'is_diag'  => $i === $j,
                    'is_upper' => $i < $j,  // Sel yang bisa diisi user
                    'is_lower' => $i > $j,  // Nilai kebalikan (otomatis)
                ];
            }
            $rows[] = [
                'kriteria' => $ki,
                'cols'     => $cols,
            ];
        }

        return [
            'rows'     => $rows,
            'kriteria' => $kriteria,
            'n'        => $n,
        ];
    }

    /**
     * Ambil Random Index untuk n kriteria tertentu.
     */
    public function getRI(int $n): float
    {
        return $this->riTable[$n] ?? 1.49;
    }
}