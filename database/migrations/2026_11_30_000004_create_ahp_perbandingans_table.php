<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_perbandingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_1_id')->constrained('kriterias')->cascadeOnDelete();
            $table->foreignId('kriteria_2_id')->constrained('kriterias')->cascadeOnDelete();
            $table->decimal('nilai', 12, 6); // nilai a(i,j)
            $table->timestamps();
            $table->unique(['kriteria_1_id', 'kriteria_2_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('ahp_perbandingans'); }
};