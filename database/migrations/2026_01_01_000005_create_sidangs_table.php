<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_akhir_id')->constrained('tugas_akhirs')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangans')->nullOnDelete();
            $table->foreignId('ketua_penguji_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('anggota_penguji_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_sidang')->nullable();
            $table->string('jam_mulai', 5)->nullable();
            $table->string('jam_selesai', 5)->nullable();
            $table->string('berkas_naskah')->nullable();
            $table->string('berkas_pendukung')->nullable();
            $table->string('status')->default('diajukan'); // diajukan, terjadwal, selesai, lulus, lulus_revisi, tidak_lulus, ditolak
            $table->text('catatan_penjadwalan')->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->string('nilai_huruf', 2)->nullable();
            $table->text('catatan_revisi')->nullable();
            $table->date('batas_revisi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sidangs');
    }
};
