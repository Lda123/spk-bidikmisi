<?php
namespace App\Services\Concerns;

use App\Models\Kriteria;

trait ValidatesBobot
{
    protected function ensureBobotValid(): void
    {
        $kriterias = Kriteria::where('is_active', true)->get();

        if ($kriterias->isEmpty()) {
            throw new \RuntimeException('Belum ada kriteria aktif. Tambahkan kriteria terlebih dahulu.');
        }
        if ($kriterias->contains(fn($k) => $k->bobot === null)) {
            throw new \RuntimeException('Masih ada kriteria tanpa bobot. Jalankan AHP terlebih dahulu.');
        }
        if (abs($kriterias->sum('bobot') - 1.0) > 0.0001) {
            throw new \RuntimeException(
                'Total bobot = ' . number_format($kriterias->sum('bobot'), 4) . '. Harus ≈ 1.0000. Jalankan AHP.'
            );
        }
    }
}