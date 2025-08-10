<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kode transaksi unik
            $table->string('kode_transaksi')->unique();
            
            // Jenis transaksi (kursus / upgrade / bundling)
            $table->string('jenis')->nullable();
            
            // Relasi ke kursus (nullable, jika bukan transaksi kursus)
            $table->foreignId('kursus_id')->nullable()->constrained('kursus')->onDelete('set null');
            
            // Jumlah pembayaran
            $table->decimal('jumlah', 12, 2)->default(0);
            
            // Metode pembayaran
            $table->string('metode_pembayaran');
            
            // Status transaksi
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
