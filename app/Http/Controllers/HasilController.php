<?php
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilAnalisis;

class HasilController extends Controller
{
    public function index()
    {
        return view('hasil.index', [
            'saw'    => HasilAnalisis::with('alternatif')->where('metode','SAW')->orderBy('ranking')->get(),
            'topsis' => HasilAnalisis::with('alternatif')->where('metode','TOPSIS')->orderBy('ranking')->get(),
        ]);
    }

    public function bandingkan()
    {
        $saw    = HasilAnalisis::where('metode','SAW')->pluck('ranking','alternatif_id');
        $topsis = HasilAnalisis::where('metode','TOPSIS')->pluck('ranking','alternatif_id');

        $rows = Alternatif::orderBy('kode')->get()->map(function ($a) use ($saw, $topsis) {
            return [
                'kode'   => $a->kode,
                'nama'   => $a->nama,
                'saw'    => $saw[$a->id] ?? null,
                'topsis' => $topsis[$a->id] ?? null,
            ];
        });

        return view('hasil.bandingkan', compact('rows'));
    }
}