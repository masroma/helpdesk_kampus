<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nomor_induk', 30)->nullable()->unique()->comment('NIM untuk mahasiswa, NIP untuk pegawai dan petugas');
            $table->string('role', 20)->default('mahasiswa')->index();
            $table->string('unit')->nullable()->comment('Program studi atau unit kerja');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nomor_induk']);
            $table->dropIndex(['role']);
            $table->dropColumn(['nomor_induk', 'role', 'unit', 'is_active']);
        });
    }
};
