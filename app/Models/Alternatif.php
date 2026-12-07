<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    protected $table = 'alternatifs';
    protected $fillable = ['kode','nama'];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }

    /**
     * Map nilai: [kriteria_id => nilai_angka]
     * Digunakan oleh SawService & TopsisService
     */
    public function nilaiMap(): array
    {
        $this->loadMissing('penilaians.subKriteria');

        return $this->penilaians
            ->mapWithKeys(function (Penilaian $p) {
                $subKriteria = $p->subKriteria;
                $nilai = $subKriteria && $subKriteria->is_active
                    ? (float) $subKriteria->nilai
                    : 0.0;
                return [$p->kriteria_id => $nilai];
            })
            ->toArray();
    }

    /**
     * Ambil SubKriteria untuk kriteria tertentu (untuk tampilan)
     * ✅ pakai camelCase relation
     */
    public function subKriteriaFor(int $kriteriaId): ?SubKriteria
    {
        $subKriteria = $this->penilaians
            ->firstWhere('kriteria_id', $kriteriaId)
            ?->subKriteria;

        return $subKriteria && $subKriteria->is_active ? $subKriteria : null;
    }

    /**
     * Cek apakah alternatif punya penilaian lengkap
     */
    public function punyaPenilaianLengkap(): bool
    {
        return $this->penilaians()
            ->whereHas('kriteria', fn ($query) => $query->where('is_active', true))
            ->whereHas('subKriteria', fn ($query) => $query->where('is_active', true))
            ->count() >= Kriteria::active()->count();
    }
}