<?php
namespace App\Http\Controllers;

use App\Models\AhpPerbandingan;
use App\Models\Kriteria;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AhpController extends Controller
{
    public function index(AhpService $svc)
    {
        return view('ahp.index', $svc->hitung());
    }

    public function update(Request $request, AhpService $svc)
    {
        $request->validate([
            'nilai'     => 'required|array',
            'nilai.*'   => 'required|array',
            'nilai.*.*' => 'required|numeric|min:0.01',
        ]);

        $kriterias = Kriteria::active()->orderBy('id')->get();

        // 1. Simpan Matriks
        DB::transaction(function () use ($request, $kriterias) {
            foreach ($kriterias as $i => $ki) {
                foreach ($kriterias as $j => $kj) {
                    if ($i >= $j) continue; // hanya upper triangle

                    $val = $request->input("nilai.{$ki->id}.{$kj->id}");
                    if ($val === null) continue;

                    AhpPerbandingan::updateOrCreate(
                        ['kriteria_1_id' => $ki->id, 'kriteria_2_id' => $kj->id],
                        ['nilai' => (float) $val]
                    );
                    AhpPerbandingan::updateOrCreate(
                        ['kriteria_1_id' => $kj->id, 'kriteria_2_id' => $ki->id],
                        ['nilai' => 1 / (float) $val]
                    );
                }
            }
        });

        // 2. Hitung Bobot dari Matriks yang Baru Disimpan
        $hasil = $svc->hitung();

        if (! $hasil['konsisten']) {
            return back()->withErrors([
                'ahp' => sprintf(
                    'Matriks disimpan, namun CR = %.4f ≥ 0.10. Matriks tidak konsisten, bobot TIDAK diterapkan ke kriteria.',
                    $hasil['CR']
                ),
            ])->withInput();
        }

        // 3. Terapkan Bobot ke Tabel Kriteria
        $svc->terapkanBobot($hasil['weights'], $hasil['kriterias']);

        return redirect()->route('ahp.index')->with(
            'ok',
            sprintf('Matriks berhasil disimpan dan bobot diperbarui. CR = %.4f (Konsisten).', $hasil['CR'])
        );
    }

    // Fungsi hitung() dihapus karena sudah digabung ke update()
}