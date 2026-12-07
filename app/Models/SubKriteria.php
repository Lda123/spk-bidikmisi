<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubKriteria extends Model
{
    protected $table = 'sub_kriterias';
    protected $fillable = ['kriteria_id','label','nilai','urutan','is_active'];
    protected $casts = ['nilai' => 'float', 'is_active' => 'boolean'];

    public function kriteria(): BelongsTo { return $this->belongsTo(Kriteria::class); }
}