<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->onDelete('cascade');
            $table->string('invoice_number', 50)->unique();
            $table->decimal('nominal', 12, 2)->default(150000);
            $table->enum('metode_pembayaran', ['transfer_bank', 'qris_manual', 'tunai'])->default('transfer_bank');
            $table->string('bukti_transfer_path')->nullable();
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'terverifikasi', 'ditolak'])->default('belum_bayar');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
