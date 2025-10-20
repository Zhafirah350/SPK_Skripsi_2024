<?php
namespace App\Services;

use App\Models\Kriteria;
use App\Models\NilaiPeserta;
use App\Models\RankingPeserta;
use App\Models\SubKriteria;

class KelasDetailService
{
    public static function getDataDetailKelas($id_kelas)
    {
        $kriteria = Kriteria::all();
        $nilaiPeserta = NilaiPeserta::with(['kriteria', 'subKriteria', 'perusahaan'])
            ->where('id_kelas', $id_kelas)
            ->get()
            ->groupBy('id_perusahaan');

        $nilaiTersusun = [];
        foreach ($nilaiPeserta as $idPerusahaan => $listNilai) {
            foreach ($listNilai as $nilai) {
                $nilaiTersusun[$idPerusahaan][$nilai->id_kriteria] = $nilai->nilai;
            }
        }

        $subKriteriaMap = SubKriteria::all()
            ->groupBy('id_kriteria')
            ->map(function ($items) {
                return $items->keyBy(function ($item) {
                    return number_format($item->skor, 3);
                });
            });

        $rankingPeserta = RankingPeserta::where('id_kelas', $id_kelas)
            ->orderBy('peringkat')
            ->get()
            ->keyBy('id_perusahaan');

        return [
            'kriteria' => $kriteria,
            'nilaiTersusun' => $nilaiTersusun,
            'subKriteriaMap' => $subKriteriaMap,
            'rankingPeserta' => $rankingPeserta,
        ];
    }
}
