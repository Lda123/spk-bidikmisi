<?php
namespace Database\Seeders;

use App\Models\AhpPerbandingan;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class AhpSeeder extends Seeder
{
    /**
     * Matriks pairwise dari rasio bobot Table 1 paper:
     * w = (0.15, 0.30, 0.20, 0.15, 0.20)
     *
     * a(i,j) = w_i / w_j
     *   K1/K2 = 0.15/0.30 = 0.5
     *   K1/K3 = 0.15/0.20 = 0.75
     *   K2/K3 = 0.30/0.20 = 1.5
     *   K3/K4 = 0.20/0.15 = 1.3333
     * dst.
     *
     * Karena rasio eksak → CR ≈ 0. Bobot hasil = target paper.
     * User bebas adjust lewat form AHP (mis. pakai integer Saaty 1/2/3/9).
     */
    public function run(): void
    {
        $k = Kriteria::orderBy('id')->get()->keyBy('kode');

        $a = [
            'K1' => ['K1'=>1.0,      'K2'=>0.5,      'K3'=>0.75,     'K4'=>1.0,      'K5'=>0.75],
            'K2' => ['K1'=>2.0,      'K2'=>1.0,      'K3'=>1.5,      'K4'=>2.0,      'K5'=>1.5],
            'K3' => ['K1'=>1.333333, 'K2'=>0.666667, 'K3'=>1.0,      'K4'=>1.333333, 'K5'=>1.0],
            'K4' => ['K1'=>1.0,      'K2'=>0.5,      'K3'=>0.75,     'K4'=>1.0,      'K5'=>0.75],
            'K5' => ['K1'=>1.333333, 'K2'=>0.666667, 'K3'=>1.0,      'K4'=>1.333333, 'K5'=>1.0],
        ];

        foreach ($a as $kodeI => $row) {
            foreach ($row as $kodeJ => $val) {
                AhpPerbandingan::create([
                    'kriteria_1_id' => $k[$kodeI]->id,
                    'kriteria_2_id' => $k[$kodeJ]->id,
                    'nilai'         => $val,
                ]);
            }
        }
    }
}