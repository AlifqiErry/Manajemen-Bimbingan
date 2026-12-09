<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ketersediaan_dosens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipe_jadwal')->default('rutin'); // rutin, tanggal
            $table->unsignedTinyInteger('hari_ke')->nullable(); // 1 (Senin) .. 7 (Minggu)
            $table->date('tanggal')->nullable();
            $table->string('jam_mulai', 5);
            $table->string('jam_selesai', 5);
            $table->string('untuk_kegiatan')->default('semua'); // semua, bimbingan, sidang
            $table->string('status')->default('tersedia'); // tersedia, tidak_tersedia
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ketersediaan_dosens');
    }
};
