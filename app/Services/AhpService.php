<?php
namespace App\Services;

use App\Models\AhpPerbandingan;
use App\Models\Kriteria;

class AhpService
{
    public function hitung(): array
    {
        // ✅ HANYA kriteria AKTIF
        $kriterias = Kriteria::active()->orderBy('id')->get();
        $n = $kriterias->count();

        // Matriks A[i][j]
        $A = [];
        foreach ($kriterias as $i => $ki) {
            foreach ($kriterias as $j => $kj) {
                $p = AhpPerbandingan::where('kriteria_1_id', $ki->id)
                                    ->where('kriteria_2_id', $kj->id)->first();
                $A[$i][$j] = $p ? (float) $p->nilai : ($i === $j ? 1.0 : 1.0);
            }
        }

        // Total kolom
        $colSum = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++)
            for ($i = 0; $i < $n; $i++) $colSum[$j] += $A[$i][$j];

        // Normalisasi
        $N = [];
        for ($i = 0; $i < $n; $i++)
            for ($j = 0; $j < $n; $j++)
                $N[$i][$j] = $colSum[$j] > 0 ? $A[$i][$j] / $colSum[$j] : 0;

        // Bobot prioritas = rata-rata baris
        $weights = [];
        for ($i = 0; $i < $n; $i++) $weights[$i] = array_sum($N[$i]) / max($n, 1);

        // Weighted sum = A * w
        $weightedSum = [];
        for ($i = 0; $i < $n; $i++) {
            $s = 0;
            for ($j = 0; $j < $n; $j++) $s += $A[$i][$j] * $weights[$j];
            $weightedSum[$i] = $s;
        }

        // Consistency vector
        $cv = [];
        for ($i = 0; $i < $n; $i++)
            $cv[$i] = $weights[$i] > 0 ? $weightedSum[$i] / $weights[$i] : 0;

        $lambda = $n > 0 ? array_sum($cv) / $n : 0;
        $CI     = $n > 1 ? ($lambda - $n) / ($n - 1) : 0;
        $RI     = $this->ri($n);
        $CR     = $RI > 0 ? $CI / $RI : 0;

        return [
            'kriterias'   => $kriterias,
            'A'           => $A,
            'colSum'      => $colSum,
            'N'           => $N,
            'weights'     => $weights,
            'weightedSum' => $weightedSum,
            'cv'          => $cv,
            'lambda'      => $lambda,
            'CI'          => $CI,
            'RI'          => $RI,
            'CR'          => $CR,
            'konsisten'   => $CR < 0.10,
        ];
    }

    /** Terapkan bobot hanya ke kriteria yang aktif */
    public function terapkanBobot(array $weights, $kriterias): void
    {
        foreach ($kriterias as $i => $k) {
            $k->update(['bobot' => $weights[$i]]);
        }
    }

    private function ri(int $n): float
    {
        return [1=>0, 2=>0, 3=>0.58, 4=>0.90, 5=>1.12, 6=>1.24, 7=>1.32, 8=>1.41,
                9=>1.45, 10=>1.49][$n] ?? 1.49;
    }
}