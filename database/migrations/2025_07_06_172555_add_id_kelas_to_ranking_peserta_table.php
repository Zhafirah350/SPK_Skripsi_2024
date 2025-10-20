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
        Schema::table('ranking_peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kelas')->after('id_perusahaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ranking_peserta', function (Blueprint $table) {
            $table->dropColumn('id_kelas');
        });
    }
};
