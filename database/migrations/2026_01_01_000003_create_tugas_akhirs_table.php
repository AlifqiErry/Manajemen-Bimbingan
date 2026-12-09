<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_akhirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pembimbing1_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('pembimbing2_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul');
            $table->string('bidang_minat');
            $table->text('abstrak');
            $table->string('berkas_proposal')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, revisi, disetujui, ditolak
            $table->text('catatan_admin')->nullable();
            $table->unsignedInteger('minimal_bimbingan')->default(8);
            $table->boolean('acc_sidang_p1')->default(false);
            $table->boolean('acc_sidang_p2')->default(false);
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_akhirs');
    }
};
