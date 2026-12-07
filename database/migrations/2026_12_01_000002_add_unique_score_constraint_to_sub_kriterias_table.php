<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $hasDuplicateScores = DB::table('sub_kriterias')
            ->select('kriteria_id', 'nilai')
            ->groupBy('kriteria_id', 'nilai')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicateScores) {
            throw new RuntimeException(
                'Tidak dapat menerapkan keunikan nilai sub-kriteria: perbaiki nilai duplikat dalam kriteria yang sama terlebih dahulu.'
            );
        }

        Schema::table('sub_kriterias', function (Blueprint $table) {
            $table->unique(['kriteria_id', 'nilai'], 'sub_kriterias_kriteria_nilai_unique');
        });
    }

    public function down(): void
    {
        Schema::table('sub_kriterias', function (Blueprint $table) {
            $table->dropUnique('sub_kriterias_kriteria_nilai_unique');
        });
    }
};
