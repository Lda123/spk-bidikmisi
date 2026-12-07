<?php
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\HasilAnalisis;
use App\Models\SubKriteria;

class DashboardController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::active()->orderBy('id')->get();
        $kriteriaIds = $kriterias->modelKeys();

        return view('dashboard', [
            'jumlahAlternatif' => Alternatif::count(),
            'jumlahKriteria'   => $kriterias->count(),
            'jumlahSubKriteria'=> SubKriteria::where('is_active', true)
                ->whereIn('kriteria_id', $kriteriaIds)
                ->count(),
            'totalBobot'       => $kriterias->sum(fn ($kriteria) => $kriteria->bobot ?? 0),
            'bobotValid'       => Kriteria::bobotValid(),
            'kriterias'        => $kriterias,
            'sawTeratas'       => HasilAnalisis::with('alternatif')
                ->where('metode', 'SAW')
                ->orderByDesc('run_at')
                ->orderBy('ranking')
                ->first(),
            'topsisTeratas'    => HasilAnalisis::with('alternatif')
                ->where('metode', 'TOPSIS')
                ->orderByDesc('run_at')
                ->orderBy('ranking')
                ->first(),
        ]);
    }
}