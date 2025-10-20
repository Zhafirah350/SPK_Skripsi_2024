<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\NilaiPeserta;
use App\Models\Perusahaan;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->paginate(10);
        // return view('dashboard', compact('kelasList'));
        return view('dashboard', [
            'jumlahPerusahaan' => Perusahaan::count(),
            'jumlahKriteria' => Kriteria::count(),
            'jumlahSubKriteria' => SubKriteria::count(),
            'jumlahNilai' => DB::table('nilai_peserta')
                ->select('id_perusahaan', 'id_kelas')
                ->groupBy('id_perusahaan', 'id_kelas')
                ->get()
                ->count(),
            'jumlahKelas' => Kelas::count(),
            'kriteria'          => Kriteria::all(),
            'subkriteria'      => SubKriteria::all(),
            'perusahaan'       => Perusahaan::all(),
            'nilai'             => NilaiPeserta::all(),
            'kelas'             => Kelas::all(),
            'kelasList'        => $kelasList,
        ]);
    }
}
