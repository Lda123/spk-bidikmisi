<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriterias';
    protected $fillable = ['kode','nama','kategori','bobot','satuan','is_active'];
    protected $casts = ['bobot' => 'float', 'is_active' => 'boolean'];

    public function penilaians(): HasMany { return $this->hasMany(Penilaian::class); }
    public function subKriterias(): HasMany
    {
        return $this->hasMany(SubKriteria::class)->orderBy('urutan');
    }

    /** Scope: hanya kriteria aktif */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Cek apakah SEMUA kriteria aktif punya bobot valid & total ≈ 1 */
    public static function bobotValid(): bool
    {
        $kriterias = static::active()->get();
        if ($kriterias->isEmpty()) return false;
        if ($kriterias->contains(fn($k) => $k->bobot === null)) return false;
        return abs($kriterias->sum('bobot') - 1.0) < 0.0001;
    }

    /** Total bobot saat ini (null-safe) */
    public static function totalBobot(): float
    {
        return (float) static::active()->sum('bobot');
    }
}