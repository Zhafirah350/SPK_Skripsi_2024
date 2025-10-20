<?php

namespace App\Services;

use App\Models\Perusahaan;
use App\Models\Kriteria;
use App\Models\NilaiPeserta;
use App\Models\RankingPeserta;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SmartService
{
    public function hitungSemua()
    {
        $kriteriaList = Kriteria::all();

        // Ambil nilai dan group berdasarkan perusahaan dan kelas
        $nilaiList = NilaiPeserta::with(['perusahaan', 'kriteria'])
            ->get()
            ->groupBy(fn($item) => $item->id_perusahaan . '-' . $item->id_kelas);

        // Hitung min dan max per kriteria per kelas
        $minMax = [];

        // Ambil semua nilai dan kelompokkan per kelas
        $nilaiPerKelas = NilaiPeserta::all()->groupBy('id_kelas');

        foreach ($nilaiPerKelas as $id_kelas => $nilaiKelas) {
            foreach ($kriteriaList as $kriteria) {
                $nilaiKriteria = $nilaiKelas->where('id_kriteria', $kriteria->id_kriteria)->pluck('nilai')->filter();

                $minMax[$id_kelas][$kriteria->id_kriteria] = [
                    'min' => $nilaiKriteria->min() ?? 0,
                    'max' => $nilaiKriteria->max() ?? 0,
                ];
            }
        }
        
        $hasil = [];

        foreach ($nilaiList as $key => $items) {
            [$id_perusahaan, $id_kelas] = explode('-', $key);

            $utilityBerbobot = [];
            $total = 0;
            $data = [];

            foreach ($kriteriaList as $kriteria) {
                $item = $items->firstWhere('id_kriteria', $kriteria->id_kriteria);
                $nilai = $item ? (float) $item->nilai : 0;

                $min = $minMax[$id_kelas][$kriteria->id_kriteria]['min'];
                $max = $minMax[$id_kelas][$kriteria->id_kriteria]['max'];

                if ($max != $min) {
                    if ($kriteria->kategori === 'Benefit') {
                        $utility = ($nilai - $min) / ($max - $min);
                    } elseif ($kriteria->kategori === 'Cost') {
                        $utility = ($max - $nilai) / ($max - $min);
                    } else {
                        $utility = 0;
                    }
                } else {
                    $utility = 0;
                }

                $utility_berbobot = $utility * $kriteria->bobot;

                $utilityBerbobot[$kriteria->id_kriteria] = round($utility_berbobot);

                $data[] = [
                    'kriteria' => $kriteria->nama_kriteria,
                    'nilai' => $nilai,
                    'normalisasi' => round($utility, 3),
                    'bobot' => $kriteria->bobot,
                    'bobot_normalisasi' => round($utility_berbobot, 3),
                ];

                $total += $utility_berbobot;
            }

            $hasil[$id_perusahaan][$id_kelas] = [
                'id_perusahaan' => $id_perusahaan,
                'id_kelas' => $id_kelas,
                'perusahaan' => $items->first()->perusahaan,
                'utility_berbobot' => $utilityBerbobot,
                'total_skor' => round($total, 3),
                'detail' => $data,
            ];
        }
        
        foreach ($hasil as $id_perusahaan => $kelasItems) {
            foreach ($kelasItems as $id_kelas => $item) {
                $totalSkor = $item['total_skor'];
                $diskon = self::hitungDiskon($totalSkor); // Panggil fungsi diskon

                RankingPeserta::updateOrCreate(
                    [
                        'id_perusahaan' => $id_perusahaan,
                        'id_kelas' => $id_kelas,
                    ],
                    [
                        'total_skor' => $totalSkor,
                        'diskon' => $diskon,
                    ]
                );
            }
        }

        return $hasil;
    }


    public static function hitungDiskon($totalSkor)
    {
        if ($totalSkor >= 0.9) {
            return 25;
        } elseif ($totalSkor >= 0.7) {
            return 15;
        } elseif ($totalSkor >= 0.5) {
            return 10;
        }
        return 0;
    }

    public function hitungPerusahaan($id_perusahaan)
    {
        $kriteriaList = Kriteria::all();

        $nilaiList = NilaiPeserta::with(['perusahaan'])
            ->where('id_perusahaan', $id_perusahaan)
            ->get()
            ->groupBy('id_kelas');

        $hasil = [];

        foreach ($nilaiList as $id_kelas => $items) {
            $minMax = [];
            foreach ($kriteriaList as $kriteria) {
                $nilaiKriteria = $items->where('id_kriteria', $kriteria->id_kriteria)->pluck('nilai')->filter();
                $minMax[$kriteria->id_kriteria] = [
                    'min' => $nilaiKriteria->min() ?? 0,
                    'max' => $nilaiKriteria->max() ?? 1,
                ];
            }

            $utilityBerbobot = [];
            $total = 0;
            foreach ($kriteriaList as $kriteria) {
                $nilaiObj = $items->firstWhere('id_kriteria', $kriteria->id_kriteria);
                $nilai = $nilaiObj ? (float) $nilaiObj->nilai : 0;
                $min = $minMax[$kriteria->id_kriteria]['min'];
                $max = $minMax[$kriteria->id_kriteria]['max'];

                $utility = ($max != $min) ? ($nilai - $min) / ($max - $min) : 0;
                $utility_berbobot = $utility * $kriteria->bobot;

                $utilityBerbobot[$kriteria->id_kriteria] = round($utility_berbobot, 3);
                $total += $utility_berbobot;
            }

            $hasil[$id_kelas] = [
                'perusahaan' => $items->first()->perusahaan,
                'utility_berbobot' => $utilityBerbobot,
                'total_skor' => round($total, 3),
            ];
        }

        return $hasil;
    }

    public function hitungPerusahaanDalamKelas($idKelas, $idPerusahaan)
{
    $kriteria = Kriteria::all();
    $nilaiPeserta = NilaiPeserta::with(['kriteria', 'subKriteria'])
        ->where('id_kelas', $idKelas)
        ->where('id_perusahaan', $idPerusahaan)
        ->get();

    $bobotKriteria = $kriteria->pluck('bobot', 'id_kriteria');
    $nilaiSemua = NilaiPeserta::where('id_kelas', $idKelas)->get()
        ->groupBy('id_kriteria');

    $smartDetail = [];
    $totalSkor = 0;

    foreach ($kriteria as $krit) {
        $idKrit = $krit->id_kriteria;
        $nilaiAsli = $nilaiPeserta->firstWhere('id_kriteria', $idKrit)?->nilai ?? 0;
        $nilaiKriteria = $nilaiSemua[$idKrit]->pluck('nilai')->toArray() ?? [0];

        $min = min($nilaiKriteria);
        $max = max($nilaiKriteria);
        $range = $max - $min;

        $normalisasi = $range == 0 ? 0 : ($nilaiAsli - $min) / $range;
        $bobot = $bobotKriteria[$idKrit] ?? 0;
        $skor = round($normalisasi * $bobot, 3);

        $smartDetail[] = [
            'id_kriteria' => $idKrit,
            'nama_kriteria' => $krit->nama_kriteria,
            'nilai' => $nilaiAsli,
            'normalisasi' => round($normalisasi, 3),
            'bobot' => $bobot,
            'skor' => $skor,
        ];

        $totalSkor += $skor;
    }

    return [
        'detail' => $smartDetail,
        'total_skor' => round($totalSkor, 3),
    ];
}

}
