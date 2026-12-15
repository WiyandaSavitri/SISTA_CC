<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_judul', function (Blueprint $table) {
            $table->unsignedBigInteger('dospem_1_id')->nullable()->change();
            $table->unsignedBigInteger('dospem_2_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak mengubah kembali kolom menjadi NOT NULL.
    }
};
