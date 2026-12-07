<?php
namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // Bobot dibiarkan NULL — akan dihitung oleh AHP
        $data = [
            ['kode'=>'K1','nama'=>'Nilai rata-rata rapor', 'kategori'=>'benefit','bobot'=>null,'satuan'=>'skor'],
            ['kode'=>'K2','nama'=>'Usia',                  'kategori'=>'cost',   'bobot'=>null,'satuan'=>'skor'],
            ['kode'=>'K3','nama'=>'Pendapatan orang tua',  'kategori'=>'cost',   'bobot'=>null,'satuan'=>'skor'],
            ['kode'=>'K4','nama'=>'Status kepemilikan rumah','kategori'=>'benefit','bobot'=>null,'satuan'=>'skor'],
            ['kode'=>'K5','nama'=>'Jumlah tanggungan',     'kategori'=>'benefit','bobot'=>null,'satuan'=>'skor'],
        ];
        foreach ($data as $d) Kriteria::create($d + ['is_active' => true]);
    }
}