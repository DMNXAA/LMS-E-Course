<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom joined_at di tabel enrollments
     */
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->timestamp('joined_at')
                  ->nullable()
                  ->after('kursus_id');
        });
    }

    /**
     * Hapus kolom joined_at jika rollback
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn('joined_at');
        });
    }
};
