<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NilaiPeserta;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\DB;

class IsiIdKelasNilaiPeserta extends Command
{
    protected $signature = 'nilai:isi-idkelas';
    protected $description = 'Mengisi kolom id_kelas di tabel nilai_peserta berdasarkan relasi perusahaan dan kelas terbaru';

    public function handle()
    {
        $this->info("Memulai pengisian id_kelas...");

        DB::beginTransaction();

        try {
            $nilaiList = NilaiPeserta::whereNull('id_kelas')->get();

            foreach ($nilaiList as $nilai) {
                $perusahaan = Perusahaan::with(['kelas' => function ($q) {
                    $q->orderByDesc('kelas_perusahaan.created_at');
                }])->find($nilai->id_perusahaan);

                if ($perusahaan && $perusahaan->kelas->isNotEmpty()) {
                    $kelasTerbaru = $perusahaan->kelas->first();
                    $nilai->id_kelas = $kelasTerbaru->id_kelas;
                    $nilai->save();

                    $this->line("Berhasil update nilai_peserta ID {$nilai->id}: id_kelas = {$kelasTerbaru->id_kelas}");
                } else {
                    $this->warn("Perusahaan ID {$nilai->id_perusahaan} tidak punya kelas.");
                }
            }

            DB::commit();
            $this->info("Pengisian selesai.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Terjadi kesalahan: " . $e->getMessage());
        }
    }
}
