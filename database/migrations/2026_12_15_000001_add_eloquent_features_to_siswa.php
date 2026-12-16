<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->timestamps();
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('id')->constrained('kelas')->nullOnDelete();
            $table->softDeletes();
        });

        Schema::create('kartu_pelajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswas')->cascadeOnDelete();
            $table->string('nomor_kartu')->unique();
            $table->timestamps();
        });

        Schema::create('ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ekskul');
            $table->timestamps();
        });

        Schema::create('ekstrakurikuler_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikulers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler_siswa');
        Schema::dropIfExists('ekstrakurikulers');
        Schema::dropIfExists('kartu_pelajars');
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('kelas_id');
        });
        Schema::dropIfExists('kelas');
    }
};
