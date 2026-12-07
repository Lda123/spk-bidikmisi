<?php
namespace App\Http\Controllers;

use App\Models\HasilAnalisis;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function exportPdf(Request $request, $metode)
    {
        $metode = strtoupper($metode);
        if (!in_array($metode, ['SAW', 'TOPSIS'])) {
            abort(404, 'Metode tidak ditemukan');
        }

        // Perbaikan Logika Checkbox (karena ada hidden input value="0")
        $showKriteria   = $request->input('show_kriteria', '1') === '1';
        $showAlternatif = $request->input('show_alternatif', '1') === '1';
        $limit          = $request->input('limit', 'all');

        $kriterias = Kriteria::active()->orderBy('urutan')->get();
        
        $query = HasilAnalisis::with(['alternatif.penilaians.subKriteria'])
            ->where('metode', $metode)
            ->orderBy('ranking', 'asc');

        if ($limit !== 'all') {
            $query->take((int) $limit);
        }

        $hasil = $query->get();

        if ($hasil->isEmpty()) {
            return back()->with('error', "Belum ada data hasil untuk metode {$metode}.");
        }

        // ✅ PERBAIKAN TIMEZONE: Paksa ke Waktu Indonesia Barat (Pontianak)
        $waktuPerhitungan = $hasil->first()->run_at
            ->setTimezone('Asia/Pontianak')
            ->translatedFormat('d F Y, H:i');
            
        $tanggalCetak = now()
            ->setTimezone('Asia/Pontianak')
            ->translatedFormat('d F Y');

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'hasil', 'metode', 'kriterias', 'waktuPerhitungan', 
            'tanggalCetak', 'showKriteria', 'showAlternatif', 'limit'
        ))->setPaper('a4', 'landscape');

        $namaFile = "Laporan_{$metode}_" . date('Ymd_His') . ".pdf";
        return $pdf->download($namaFile);
    }
}