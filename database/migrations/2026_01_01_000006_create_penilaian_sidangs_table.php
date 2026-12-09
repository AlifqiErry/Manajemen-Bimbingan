<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->constrained('sidangs')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->string('peran'); // pembimbing_1, pembimbing_2, penguji_1, penguji_2
            $table->decimal('nilai_presentasi', 5, 2)->default(0);
            $table->decimal('nilai_penguasaan', 5, 2)->default(0);
            $table->decimal('nilai_metodologi', 5, 2)->default(0);
            $table->decimal('nilai_penulisan', 5, 2)->default(0);
            $table->decimal('nilai_total', 5, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->string('rekomendasi')->default('lulus_revisi'); // lulus, lulus_revisi, tidak_lulus
            $table->timestamps();

            $table->unique(['sidang_id', 'dosen_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_sidangs');
    }
};
