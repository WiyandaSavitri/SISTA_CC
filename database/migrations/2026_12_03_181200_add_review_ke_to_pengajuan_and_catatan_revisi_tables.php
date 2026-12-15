<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_judul', function (Blueprint $table) {
            $table->unsignedInteger('review_ke')->default(1);
        });

        Schema::table('catatan_revisi', function (Blueprint $table) {
            $table->unsignedInteger('review_ke')->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('catatan_revisi', function (Blueprint $table) {
            $table->dropColumn('review_ke');
        });

        Schema::table('pengajuan_judul', function (Blueprint $table) {
            $table->dropColumn('review_ke');
        });
    }
};
