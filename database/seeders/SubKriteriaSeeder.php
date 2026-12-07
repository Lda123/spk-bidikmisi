<?php
namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Database\Seeder;

class SubKriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // Sumber: Sari & Alliandaw (2022), Tabel 2 Sub Kriteria
        $data = [
            'K1' => [ // Nilai rata-rata Rapor (Benefit)
                ['<50',    1],
                ['50-60',  2],
                ['60-70',  3],
                ['70-80',  4],
                ['>80',    5],
            ],
            'K2' => [ // Usia (Cost)
                ['<19 tahun',   1],
                ['19 tahun',    2],
                ['20 tahun',    3],
                ['21 tahun',    4],
                ['>21 tahun',   5],
            ],
            'K3' => [ // Pendapatan Orang Tua (Cost)
                ['<300.000',                 1],
                ['300.000-800.000',          2],
                ['800.000-1.500.000',        3],
                ['1.500.000-3.000.000',      4],
                ['>3.000.000',               5],
            ],
            'K4' => [ // Status Kepemilikan Rumah (Benefit)
                ['Pribadi',        1],
                ['Warisan',        2],
                ['Sewa Tahunan',   3],
                ['Sewa Bulanan',   4],
                ['Menumpang',      5],
            ],
            'K5' => [ // Jumlah Tanggungan (Benefit)
                ['1 orang',     1],
                ['2 orang',     2],
                ['3 orang',     3],
                ['4-5 orang',   4],
                ['>5 orang',    5],
            ],
        ];

        $kriterias = Kriteria::all()->keyBy('kode');

        foreach ($data as $kode => $subs) {
            $k = $kriterias[$kode] ?? null;
            if (! $k) continue;
            foreach ($subs as $i => [$label, $nilai]) {
                SubKriteria::create([
                    'kriteria_id' => $k->id,
                    'label'       => $label,
                    'nilai'       => $nilai,
                    'urutan'      => $i + 1,
                    'is_active'   => true,
                ]);
            }
        }
    }
}