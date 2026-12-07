<?php
namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\HasilAnalisis;

class SawService
{
    public function hitung(bool $simpan = true): array
    {
        // ✅ HANYA kriteria AKTIF
        $kriterias   = Kriteria::active()->orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians.subKriteria')->get();

        // Matriks X[alt_id][kriteria_id]
        $X = [];
        foreach ($alternatifs as $a) {
            $map = $a->nilaiMap();
            foreach ($kriterias as $k) $X[$a->id][$k->id] = $map[$k->id] ?? 0;
        }

        // Max & Min per kriteria
        $max = []; $min = [];
        foreach ($kriterias as $k) {
            $col = array_map(fn($row) => $row[$k->id], $X);
            $max[$k->id] = max($col ?: [0]);
            $min[$k->id] = min($col ?: [0]);
        }

        // Normalisasi R
        $R = [];
        foreach ($X as $aid => $row) {
            foreach ($kriterias as $k) {
                $v = $row[$k->id];
                if ($k->kategori === 'benefit') {
                    $R[$aid][$k->id] = $max[$k->id] > 0 ? $v / $max[$k->id] : 0;
                } else {
                    $R[$aid][$k->id] = $v > 0 ? $min[$k->id] / $v : 0;
                }
            }
        }

        // Nilai preferensi Vi = Σ(wj × rij)
        $Vi = [];
        foreach ($R as $aid => $row) {
            $s = 0;
            foreach ($kriterias as $k) $s += $k->bobot * $row[$k->id];
            $Vi[$aid] = $s;
        }

        // Ranking
        arsort($Vi);
        $rank  = 1;
        $hasil = [];
        foreach ($Vi as $aid => $val) {
            $hasil[] = ['alternatif_id'=>$aid, 'nilai'=>$val, 'ranking'=>$rank++];
        }

        if ($simpan) {
            HasilAnalisis::where('metode','SAW')->delete();
            $now = now();
            foreach ($hasil as $h) {
                HasilAnalisis::create([
                    'metode'        => 'SAW',
                    'alternatif_id' => $h['alternatif_id'],
                    'nilai_akhir'   => $h['nilai'],
                    'ranking'       => $h['ranking'],
                    'detail'        => [
                        'normalisasi' => $R[$h['alternatif_id']] ?? [],
                    ],
                    'run_at'        => $now,
                ]);
            }
        }

        return compact('kriterias','alternatifs','X','max','min','R','Vi','hasil');
    }
}