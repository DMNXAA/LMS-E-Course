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
            $table->string('kode')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('kursus_id')->constrained()->onDelete('cascade');
            $table->string('metode');
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

   public function down(): void
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['kursus_id']);
    });

    Schema::dropIfExists('transactions');
}

};
