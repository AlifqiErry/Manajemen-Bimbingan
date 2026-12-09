<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->after('email');
            $table->string('nim_nidn')->nullable()->unique()->after('role');
            $table->string('prodi')->nullable()->after('nim_nidn');
            $table->string('no_hp')->nullable()->after('prodi');
            $table->unsignedInteger('kuota_bimbingan')->default(10)->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nim_nidn', 'prodi', 'no_hp', 'kuota_bimbingan']);
        });
    }
};
