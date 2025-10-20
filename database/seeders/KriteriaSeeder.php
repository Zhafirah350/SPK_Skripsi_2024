<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
/**
     * Run the database seeds.
     */
public function run(): void
{
    $data = [
        ['kode_kriteria' => 'K1', 'nama_kriteria' => 'Jumlah anggota tim', 'kategori' => 'Benefit', 'bobot' => 0.521, 'keterangan' => 'Semakin besar jumlah anggota tim yang ikut serta, semakin tinggi dampak positif bagi perusahaan'],
        ['kode_kriteria' => 'K2', 'nama_kriteria' => 'Kategori Peserta', 'kategori' => 'Benefit', 'bobot' => 0.271, 'keterangan' => 'Yang diutamakan adalah peserta umum karena membayar dengan harga penuh'],
        ['kode_kriteria' => 'K3', 'nama_kriteria' => 'Prosentase Kehadiran', 'kategori' => 'Benefit', 'bobot' => 0.146, 'keterangan' => 'Kehadiran yang tinggi menunjukkan komitmen dan keseriusan terhadap program pelatihan.'],
        ['kode_kriteria' => 'K4', 'nama_kriteria' => 'Jumlah kelas yang pernah diikuti', 'kategori' => 'Benefit', 'bobot' => 0.063, 'keterangan' => 'Memprioritaskan peserta yang mengikuti kelas lebih banyak yang menunjukkan loyalitas dan kepercayaan terhadap program.'],
    ];

    foreach ($data as $item) {
        \App\Models\Kriteria::updateOrCreate(
            ['kode_kriteria' => $item['kode_kriteria']],
            $item
        );
    }
}}