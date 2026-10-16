<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seleksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->onDelete('cascade');
            $table->dateTime('jadwal_ujian')->nullable();
            $table->string('ruangan', 50)->nullable();
            $table->string('sesi', 50)->nullable();
            $table->enum('status_kehadiran', ['terjadwal', 'hadir', 'tidak_hadir'])->default('terjadwal');
            $table->decimal('nilai_akademik', 5, 2)->default(0);
            $table->decimal('nilai_wawancara', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->enum('hasil', ['menunggu', 'lulus', 'tidak_lulus', 'cadangan'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seleksi');
    }
};
