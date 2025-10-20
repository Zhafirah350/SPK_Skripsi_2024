<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sub_kriteria', function (Blueprint $table) {
        $table->id('id_sub_kriteria');
        $table->unsignedBigInteger('id_kriteria');
        $table->string('nama_sub_kriteria');
        $table->integer('skor'); // misalnya skor atau bobot dari sub kriteria
        $table->string('keterangan')->nullable();
        $table->timestamps();

        // Foreign key constraint
        $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kriteria');
    }
};
