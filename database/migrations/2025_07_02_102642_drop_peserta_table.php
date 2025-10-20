<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('peserta');

        Schema::enableForeignKeyConstraints();
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('peserta', function ($table) {
            $table->id('id_peserta');
            $table->string('nama_peserta');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }
};
