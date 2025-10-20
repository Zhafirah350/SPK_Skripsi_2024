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
        Schema::table('nilai_peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_sub_kriteria')->nullable()->after('id_kriteria');
    
            $table->foreign('id_sub_kriteria')
                ->references('id_sub_kriteria')
                ->on('sub_kriteria')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai_peserta', function (Blueprint $table) {
            //
        });
    }
};
