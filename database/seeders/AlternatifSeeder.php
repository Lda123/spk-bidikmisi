<?php
namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\SubKriteria;
use Illuminate\Database\Seeder;

class AlternatifSeeder extends Seeder
{
    public function run(): void
    {
        // Sumber: Sari & Alliandaw (2022) Tabel 3 + nama dari Excel Anda
        // Format nilai: [K1, K2, K3, K4, K5]
        $data = [
            ['A1',  'Ahmad Fauzan Pratama',     [4,3,1,3,3]],
            ['A2',  'Nabila Putri Ramadhani',   [3,5,2,3,2]],
            ['A3',  'Rizky Dwi Saputra',        [2,1,1,5,2]],
            ['A4',  'Siti Nur Aisyah',          [4,1,1,1,4]],
            ['A5',  'Fajar Maulana',            [2,4,3,4,4]],
            ['A6',  'Intan Permata Sari',       [2,5,2,4,3]],
            ['A7',  'Muhammad Farhan Akbar',    [5,3,1,1,2]],
            ['A8',  'Dinda Ayu Lestari',        [2,1,4,1,5]],
            ['A9',  'Aditya Prakoso',           [1,3,1,3,5]],
            ['A10', 'Nurul Hidayah Putri',      [4,2,3,1,4]],
            ['A11', 'Bagas Pratama Wijaya',     [2,4,2,3,1]],
            ['A12', 'Citra Puspita Dewi',       [2,3,1,3,3]],
            ['A13', 'Arif Rahman Hakim',        [4,2,2,1,1]],
            ['A14', 'Melati Safitri',           [4,5,4,5,2]],
            ['A15', 'Reza Kurniawan',           [3,4,1,3,2]],
            ['A16', 'Vina Oktaviani',           [2,3,1,5,2]],
            ['A17', 'Ilham Maulana Putra',      [4,2,4,2,2]],
            ['A18', 'Rani Puspitasari',         [1,4,4,4,2]],
            ['A19', 'Dimas Saputra',            [3,4,3,5,1]],
            ['A20', 'Zahra Amalia Putri',       [3,1,2,3,2]],
            ['A21', 'Andi Setiawan',            [5,5,3,1,4]],
            ['A22', 'Putri Maharani',           [2,4,1,5,4]],
            ['A23', 'Bima Arya Pratama',        [4,5,3,4,5]],
            ['A24', 'Fitria Handayani',         [5,4,5,4,5]],
            ['A25', 'Yogi Firmansyah',          [5,1,3,1,5]],
            ['A26', 'Salma Nuraini',            [1,5,3,4,2]],
            ['A27', 'Gilang Ramadhan',          [5,3,3,3,2]],
            ['A28', 'Alya Safitri',             [4,3,5,2,2]],
            ['A29', 'Rafi Kurniawan',           [3,4,3,2,2]],
            ['A30', 'Nadia Oktavia',            [2,4,2,3,5]],
        ];

        $kriterias = Kriteria::orderBy('id')->get();
        // Peta sub-kriteria per kriteria: [kriteria_id => [nilai => sub_kriteria_id]]
        $subMap = [];
        foreach (SubKriteria::all() as $sk) {
            $subMap[$sk->kriteria_id][(int) $sk->nilai] = $sk->id;
        }

        foreach ($data as [$kode, $nama, $nilaiList]) {
            $alt = Alternatif::create(['kode' => $kode, 'nama' => $nama]);
            foreach ($kriterias as $i => $k) {
                $score = (int) $nilaiList[$i];
                Penilaian::create([
                    'alternatif_id'   => $alt->id,
                    'kriteria_id'     => $k->id,
                    'sub_kriteria_id' => $subMap[$k->id][$score] ?? null,
                ]);
            }
        }
    }
}