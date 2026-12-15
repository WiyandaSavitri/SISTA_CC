<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengajuan_judul', 'dosen_pilihan_id')) {
            Schema::table('pengajuan_judul', function (Blueprint $table) {
                $table->foreignId('dosen_pilihan_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengajuan_judul', 'dosen_pilihan_id')) {
            Schema::table('pengajuan_judul', function (Blueprint $table) {
                $table->dropConstrainedForeignId('dosen_pilihan_id');
            });
        }
    }
};