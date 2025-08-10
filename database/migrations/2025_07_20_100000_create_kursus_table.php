<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('kursus_id')->constrained('kursus')->onDelete('cascade');
                $table->string('metode');
                $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
