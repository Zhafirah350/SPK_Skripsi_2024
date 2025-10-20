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
            $table->unsignedInteger('peringkat')->nullable()->after('total_skor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ranking_peserta', function (Blueprint $table) {
            $table->dropColumn('peringkat');
        });
    }
};
