<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranking_peserta', function (Blueprint $table) {
            $table->id(); // id ranking
            $table->unsignedBigInteger('id_perusahaan'); // ubah dari id_peserta
            $table->decimal('total_skor', 8, 3);
            $table->integer('peringkat')->nullable(); // optional
            $table->timestamps();

            // foreign key ke tabel perusahaan
            $table->foreign('id_perusahaan')->references('id_perusahaan')->on('perusahaan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranking_peserta');
    }
};
