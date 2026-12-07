<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilAnalisis extends Model
{
    protected $table = 'hasil_analisiss';
    protected $fillable = ['metode','alternatif_id','nilai_akhir','ranking','detail','run_at'];
    protected $casts = ['detail' => 'array', 'run_at' => 'datetime', 'nilai_akhir' => 'float'];

    public function alternatif(): BelongsTo { return $this->belongsTo(Alternatif::class); }
}