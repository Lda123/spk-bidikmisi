<?php
namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Services\SawService;

class SawController extends Controller
{
    public function index(SawService $svc)
    {
        // Cek bobot sebelum hitung
        if (! Kriteria::bobotValid()) {
            return view('saw.blocked', [
                'alasan'    => 'bobot_invalid',
                'totalBobot'=> Kriteria::totalBobot(),
                'adaNull'   => Kriteria::where('is_active', true)->whereNull('bobot')->exists(),
            ]);
        }
        return view('saw.index', $svc->hitung(simpan: false));
    }

    public function hitung(SawService $svc)
    {
        if (! Kriteria::bobotValid()) {
            return back()->withErrors([
                'saw' => 'Bobot belum valid. Jalankan AHP terlebih dahulu.',
            ]);
        }
        $svc->hitung(simpan: true);
        return redirect()->route('saw.index')->with('ok', 'Perhitungan SAW disimpan.');
    }
}