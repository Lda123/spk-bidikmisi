<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sub_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriterias')->cascadeOnDelete();
            $table->string('label');                // "70-80", "Sewa Tahunan", ">3.000.000"
            $table->decimal('nilai', 5, 2);         // 1..5 (skor)
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['kriteria_id', 'urutan']);
        });
    }
    public function down(): void { Schema::dropIfExists('sub_kriterias'); }
};