<?php
namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\TopsisService;

class TopsisController extends Controller
{
    public function index(TopsisService $svc)
    {
        // Guard: bobot harus valid sebelum hitung
        if (! Kriteria::bobotValid()) {
            return view('topsis.blocked', [
                'alasan'     => 'bobot_invalid',
                'totalBobot' => Kriteria::totalBobot(),
                'adaNull'    => Kriteria::where('is_active', true)->whereNull('bobot')->exists(),
            ]);
        }

        return view('topsis.index', $svc->hitung(simpan: false));
    }

    public function hitung(TopsisService $svc)
    {
        if (! Kriteria::bobotValid()) {
            return back()->withErrors([
                'topsis' => 'Bobot belum valid. Jalankan AHP terlebih dahulu.',
            ]);
        }

        $svc->hitung(simpan: true);

        return redirect()->route('topsis.index')->with('ok', 'Perhitungan TOPSIS disimpan.');
    }
}