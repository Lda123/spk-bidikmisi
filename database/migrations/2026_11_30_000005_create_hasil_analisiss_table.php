<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hasil_analisiss', function (Blueprint $table) {
            $table->id();
            $table->string('metode', 20);         // SAW / TOPSIS
            $table->foreignId('alternatif_id')->constrained('alternatifs')->cascadeOnDelete();
            $table->decimal('nilai_akhir', 14, 8);
            $table->integer('ranking');
            $table->json('detail')->nullable();   // matriks normalisasi, dll
            $table->timestamp('run_at');
            $table->timestamps();
            $table->index(['metode', 'run_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('hasil_analisiss'); }
};