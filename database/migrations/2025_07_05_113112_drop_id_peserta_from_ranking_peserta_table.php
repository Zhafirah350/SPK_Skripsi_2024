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
            $table->dropForeign(['id_peserta']); // hapus foreign key dulu (jika ada)
            $table->dropColumn('id_peserta');    // hapus kolomnya
        });
    }

    public function down(): void
    {
        Schema::table('ranking_peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_peserta');
            $table->foreign('id_peserta')->references('id_peserta')->on('peserta')->onDelete('cascade');
        });
    }
};
