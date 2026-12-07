<?php
namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\HasilAnalisis;

class TopsisService
{
    public function hitung(bool $simpan = true): array
    {
        // ✅ HANYA kriteria AKTIF
        $kriterias   = Kriteria::active()->orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians.subKriteria')->get();

        $X = [];
        foreach ($alternatifs as $a) {
            $map = $a->nilaiMap();
            foreach ($kriterias as $k) $X[$a->id][$k->id] = $map[$k->id] ?? 0;
        }

        // Normalisasi vektor
        $pembagi = [];
        foreach ($kriterias as $k) {
            $sumSq = 0;
            foreach ($X as $row) $sumSq += $row[$k->id] ** 2;
            $pembagi[$k->id] = sqrt($sumSq);
        }

        $R = [];
        foreach ($X as $aid => $row) {
            foreach ($kriterias as $k) {
                $R[$aid][$k->id] = $pembagi[$k->id] > 0 ? $row[$k->id] / $pembagi[$k->id] : 0;
            }
        }

        // Matriks terbobot Y = w × r
        $Y = [];
        foreach ($R as $aid => $row) {
            foreach ($kriterias as $k) {
                $Y[$aid][$k->id] = $k->bobot * $row[$k->id];
            }
        }

        // Solusi ideal A+ & A-
        $Aplus = []; $Aminus = [];
        foreach ($kriterias as $k) {
            $col = array_map(fn($row) => $row[$k->id], $Y);
            if ($k->kategori === 'benefit') {
                $Aplus[$k->id]  = max($col ?: [0]);
                $Aminus[$k->id] = min($col ?: [0]);
            } else {
                $Aplus[$k->id]  = min($col ?: [0]);
                $Aminus[$k->id] = max($col ?: [0]);
            }
        }

        // Jarak Euclidean
        $Dplus = []; $Dminus = []; $Ci = [];
        foreach ($Y as $aid => $row) {
            $sp = 0; $sm = 0;
            foreach ($kriterias as $k) {
                $sp += ($row[$k->id] - $Aplus[$k->id]) ** 2;
                $sm += ($row[$k->id] - $Aminus[$k->id]) ** 2;
            }
            $Dplus[$aid]  = sqrt($sp);
            $Dminus[$aid] = sqrt($sm);
            $denom = $Dplus[$aid] + $Dminus[$aid];
            $Ci[$aid] = $denom > 0 ? $Dminus[$aid] / $denom : 0;
        }

        arsort($Ci);
        $rank  = 1;
        $hasil = [];
        foreach ($Ci as $aid => $val) {
            $hasil[] = ['alternatif_id'=>$aid, 'nilai'=>$val, 'ranking'=>$rank++];
        }

        if ($simpan) {
            HasilAnalisis::where('metode','TOPSIS')->delete();
            $now = now();
            foreach ($hasil as $h) {
                HasilAnalisis::create([
                    'metode'        => 'TOPSIS',
                    'alternatif_id' => $h['alternatif_id'],
                    'nilai_akhir'   => $h['nilai'],
                    'ranking'       => $h['ranking'],
                    'detail'        => [
                        'normalisasi' => $R[$h['alternatif_id']] ?? [],
                        'terbobot'    => $Y[$h['alternatif_id']] ?? [],
                        'D+'          => $Dplus[$h['alternatif_id']],
                        'D-'          => $Dminus[$h['alternatif_id']],
                    ],
                    'run_at'        => $now,
                ]);
            }
        }

        return compact('kriterias','alternatifs','X','R','Y','Aplus','Aminus','Dplus','Dminus','Ci','hasil');
    }
}