<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AhpService;

class AhpServiceTest extends TestCase
{
    private AhpService $ahp;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ahp = new AhpService();
    }

    /**
     * Test normalisasi matriks
     * Menggunakan contoh dari materi kuliah:
     * IPK vs Penghasilan = 3, IPK vs Prestasi = 5, Penghasilan vs Prestasi = 3
     */
    public function test_normalize_matrix(): void
    {
        $matrix = [
            [1,   3,   5  ],
            [1/3, 1,   3  ],
            [1/5, 1/3, 1  ],
        ];

        $result     = $this->ahp->normalizeMatrix($matrix);
        $normalized = $result['normalized'];
        $colSums    = $result['colSums'];

        // Jumlah kolom IPK harus ~1.533
        $this->assertEqualsWithDelta(1.533, $colSums[0], 0.01);

        // Jumlah setiap kolom pada matriks ternormalisasi harus = 1
        for ($j = 0; $j < 3; $j++) {
            $sum = 0;
            for ($i = 0; $i < 3; $i++) {
                $sum += $normalized[$i][$j];
            }
            $this->assertEqualsWithDelta(1.0, $sum, 0.001, "Kolom $j tidak berjumlah 1");
        }
    }

    /**
     * Test perhitungan bobot prioritas
     * Hasil dari materi kuliah: IPK=0.633, Penghasilan=0.260, Prestasi=0.106
     */
    public function test_calculate_weights(): void
    {
        $normalized = [
            [0.652, 0.692, 0.556],
            [0.217, 0.231, 0.333],
            [0.130, 0.077, 0.111],
        ];

        $weights = $this->ahp->calculateWeights($normalized);

        $this->assertEqualsWithDelta(0.633, $weights[0], 0.01);
        $this->assertEqualsWithDelta(0.260, $weights[1], 0.01);
        $this->assertEqualsWithDelta(0.106, $weights[2], 0.01);

        // Total bobot harus = 1
        $this->assertEqualsWithDelta(1.0, array_sum($weights), 0.001);
    }

    /**
     * Test uji konsistensi
     * CR dari materi kuliah harus ~0.032 (< 0.1 = konsisten)
     */
    public function test_check_consistency(): void
    {
        $matrix = [
            [1,   3,   5  ],
            [1/3, 1,   3  ],
            [1/5, 1/3, 1  ],
        ];

        $weights = [0.633, 0.260, 0.106];

        $result = $this->ahp->checkConsistency($matrix, $weights);

        // λmax harus ~3.037
        $this->assertEqualsWithDelta(3.037, $result['lambda_max'], 0.05);

        // CI harus ~0.0185
        $this->assertEqualsWithDelta(0.0185, $result['ci'], 0.01);

        // CR harus ~0.032 (< 0.1)
        $this->assertEqualsWithDelta(0.032, $result['cr'], 0.01);

        // Harus konsisten
        $this->assertTrue($result['is_consistent']);
    }

    /**
     * Test CR yang tidak konsisten (> 0.1)
     */
    public function test_inconsistent_matrix(): void
    {
        // Matriks yang sengaja tidak konsisten
        // A>B=9, B>C=9, tapi A>C=1 (seharusnya =81, kontradiksi)
        $matrix = [
            [1, 9, 1  ],
            [1/9, 1, 9],
            [1, 1/9, 1],
        ];

        $normData = $this->ahp->normalizeMatrix($matrix);
        $weights  = $this->ahp->calculateWeights($normData['normalized']);
        $result   = $this->ahp->checkConsistency($matrix, $weights);

        // CR harus > 0.1 (tidak konsisten)
        $this->assertGreaterThan(0.1, $result['cr']);
        $this->assertFalse($result['is_consistent']);
    }

    /**
     * Test normalisasi alternatif (benefit dan cost)
     */
    public function test_normalize_alternatif_benefit(): void
    {
        // Simulasi manual tanpa DB: IPK benefit, max = 3.95
        // Andi=3.85 → 3.85/3.95 = 0.975
        $nilai  = [3.85, 3.90, 3.95];
        $maxVal = max($nilai);

        $normalized = array_map(fn($v) => $v / $maxVal, $nilai);

        $this->assertEqualsWithDelta(0.975, $normalized[0], 0.001);
        $this->assertEqualsWithDelta(0.987, $normalized[1], 0.001);
        $this->assertEqualsWithDelta(1.000, $normalized[2], 0.001);
    }

    public function test_normalize_alternatif_cost(): void
    {
        // Penghasilan cost, min = 1.800.000
        // Andi = 1800000/2000000 = 0.9
        $nilai  = [2000000, 1800000, 3000000];
        $minVal = min($nilai);

        $normalized = array_map(fn($v) => $minVal / $v, $nilai);

        $this->assertEqualsWithDelta(0.9,  $normalized[0], 0.001);
        $this->assertEqualsWithDelta(1.0,  $normalized[1], 0.001);
        $this->assertEqualsWithDelta(0.6,  $normalized[2], 0.001);
    }

    /**
     * Test skor akhir alternatif
     * Dari materi: Citra=0.970, Andi=0.915, Gita=0.895
     */
    public function test_final_scores(): void
    {
        $weights = [0.633, 0.260, 0.106];

        // Nilai ternormalisasi dari materi kuliah
        $normAlt = [
            'Andi'  => [0.975, 0.9, 0.6],
            'Citra' => [0.987, 1.0, 0.8],
            'Gita'  => [1.000, 0.6, 1.0],
        ];

        foreach ($normAlt as $nama => $vals) {
            $skor = 0;
            foreach ($vals as $j => $v) {
                $skor += $v * $weights[$j];
            }
            $scores[$nama] = $skor;
        }

        $this->assertEqualsWithDelta(0.915, $scores['Andi'],  0.01);
        $this->assertEqualsWithDelta(0.970, $scores['Citra'], 0.01);
        $this->assertEqualsWithDelta(0.895, $scores['Gita'],  0.01);

        // Citra harus punya skor tertinggi
        $this->assertGreaterThan($scores['Andi'], $scores['Citra']);
        $this->assertGreaterThan($scores['Gita'], $scores['Citra']);
    }
}