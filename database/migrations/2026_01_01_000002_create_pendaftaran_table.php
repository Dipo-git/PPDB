<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusan')->nullOnDelete();
            $table->string('no_pendaftaran', 50)->unique();
            $table->enum('jalur', ['reguler', 'prestasi', 'zonasi', 'afirmasi'])->default('reguler');
            $table->string('nik', 16)->nullable();
            $table->string('nisn', 10)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('asal_sekolah', 150)->nullable();
            $table->decimal('nilai_rata_rapor', 5, 2)->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_wali', 150)->nullable();
            $table->string('no_wali', 20)->nullable();
            $table->date('tanggal_daftar')->nullable();
            $table->enum('status_pendaftaran', ['draft', 'diajukan', 'terverifikasi', 'ditolak', 'selesai'])->default('draft');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
