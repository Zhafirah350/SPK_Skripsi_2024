<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sub_kriteria')->insert([
            // K1 - Jumlah anggota tim
            ['id_kriteria' => 1, 'nama_sub_kriteria' => '1-4 Orang', 'skor' => 0.271],
            ['id_kriteria' => 1, 'nama_sub_kriteria' => '5+ Orang', 'skor' => 0.521],

            // K2 - Kategori Peserta
            ['id_kriteria' => 2, 'nama_sub_kriteria' => 'Undangan', 'skor' => 0.271],
            ['id_kriteria' => 2, 'nama_sub_kriteria' => 'Umum', 'skor' => 0.521],

            // K3 - Prosentase Kehadiran
            ['id_kriteria' => 3, 'nama_sub_kriteria' => '< 50%', 'skor' => 0.146],
            ['id_kriteria' => 3, 'nama_sub_kriteria' => '51% - 75%', 'skor' => 0.271],
            ['id_kriteria' => 3, 'nama_sub_kriteria' => '> 76%', 'skor' => 0.521],

            // K4 - Jumlah kelas yang pernah diikuti
            ['id_kriteria' => 4, 'nama_sub_kriteria' => '1 Kelas', 'skor' => 0.146],
            ['id_kriteria' => 4, 'nama_sub_kriteria' => '2 Kelas', 'skor' => 0.271],
            ['id_kriteria' => 4, 'nama_sub_kriteria' => '> 3 Kelas', 'skor' => 0.521],
        ]);
    }
}
