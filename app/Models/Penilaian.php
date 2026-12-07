<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaians';
    protected $fillable = ['alternatif_id','kriteria_id','sub_kriteria_id'];

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class);
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class);
    }

    /**
     * Relasi ke SubKriteria (camelCase)
     */
    public function subKriteria(): BelongsTo
    {
        return $this->belongsTo(SubKriteria::class);
    }

    /**
     * Accessor nilai — ✅ pakai camelCase relation
     */
    public function getNilaiAttribute(): float
    {
        $subKriteria = $this->subKriteria;

        return $subKriteria && $subKriteria->is_active
            ? (float) $subKriteria->nilai
            : 0;
    }

    /**
     * Accessor label — untuk tampilan
     */
    public function getLabelAttribute(): ?string
    {
        $subKriteria = $this->subKriteria;

        return $subKriteria && $subKriteria->is_active
            ? $subKriteria->label
            : null;
    }
}