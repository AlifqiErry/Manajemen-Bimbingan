<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bimbingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_akhir_id')->constrained('tugas_akhirs')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('pertemuan_ke')->nullable();
            $table->date('tanggal_bimbingan');
            $table->string('jam_mulai', 5);
            $table->string('jam_selesai', 5)->nullable();
            $table->string('metode')->default('offline'); // offline, online
            $table->string('lokasi_atau_link')->nullable();
            $table->string('topik');
            $table->text('deskripsi_mahasiswa')->nullable();
            $table->string('berkas_mahasiswa')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, disetujui, revisi, selesai, ditolak
            $table->text('catatan_dosen')->nullable();
            $table->string('berkas_dosen')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bimbingans');
    }
};
