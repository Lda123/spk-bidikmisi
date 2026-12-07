<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpPerbandingan extends Model
{
    protected $table = 'ahp_perbandingans';
    protected $fillable = ['kriteria_1_id','kriteria_2_id','nilai'];
    protected $casts = ['nilai' => 'float'];
}