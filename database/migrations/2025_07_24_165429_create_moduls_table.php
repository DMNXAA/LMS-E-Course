<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hanya buat tabel jika belum ada
        if (!Schema::hasTable('moduls')) {

            // Pastikan tabel kursus sudah ada sebelum buat foreign key
            if (Schema::hasTable('kursus')) {
                Schema::create('moduls', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('kursus_id')->constrained('kursus')->onDelete('cascade');
                    $table->string('judul');
                    $table->enum('tipe', ['video', 'pdf']);
                    $table->string('url');
                    $table->timestamps();
                });
            } else {
                // Kalau tabel kursus belum ada, tampilkan pesan
                echo "Tabel 'kursus' belum ada. Jalankan migration kursus terlebih dahulu.\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moduls');
    }
};
