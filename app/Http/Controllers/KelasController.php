<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Perusahaan;
use App\Models\Kriteria;
use App\Models\NilaiPeserta;
use App\Models\KelasPerusahaan;
use App\Models\SubKriteria;
use App\Models\RankingPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SmartService;
use App\Services\KelasDetailService;

class KelasController extends Controller
{
    // Tampilkan semua kelas
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kelasList = Kelas::when($search, function ($query) use ($search) {
            $query->where('kode_kelas', 'like', '%' . $search . '%')
                ->orWhere('nama_kelas', 'like', '%' . $search . '%');
        })
        ->orderBy('kode_kelas')
        ->paginate(10)
        ->appends(['search' => $search]); // menjaga query search saat berpindah halaman

        return view('kelas.index', compact('kelasList'));
    }

    // Form tambah kelas
    public function create()
    {
        $perusahaan = Perusahaan::all();
        return view('kelas.create', compact('perusahaan'));
    }

    // Simpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'perusahaan' => 'array',
        ]);

        $kelas = Kelas::create([
            'kode_kelas' => $request->kode_kelas,
            'nama_kelas' => $request->nama_kelas,
        ]);

        if ($request->has('perusahaan')) {
            $kelas->perusahaan()->attach($request->perusahaan);
        }

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Tampilkan detail kelas
    public function show($id)
    {
        $kelas = Kelas::with('perusahaan')->findOrFail($id);
        return view('kelas.show', compact('kelas'));
    }

    // Form edit
    public function edit($id)
    {
        $kelas = Kelas::with('perusahaan')->findOrFail($id);
        $perusahaan = Perusahaan::all();
        return view('kelas.edit', compact('kelas', 'perusahaan'));
    }

    // Update kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'perusahaan' => 'array',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update(['nama_kelas' => $request->nama_kelas]);

        // Sinkronisasi relasi
        $kelas->perusahaan()->sync($request->perusahaan ?? []);

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil diperbarui.');
    }

    // Hapus kelas
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->perusahaan()->detach();
        $kelas->delete();

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil dihapus.');
    }

    public function detail($id)
{
    $kelas = Kelas::findOrFail($id);
    $kelasPerusahaan = KelasPerusahaan::with('perusahaan')->where('id_kelas', $id)->get();
    $kriteria = Kriteria::all();
    $rankingPeserta = RankingPeserta::where('id_kelas', $id)
        ->orderBy('peringkat')
        ->get()
        ->keyBy('id_perusahaan');
    $data = KelasDetailService::getDataDetailKelas($id);
    $ranking=RankingPeserta::with('perusahaan', 'kelas')->get();

    $nilaiTersusun = $data['nilaiTersusun'] ?? [];
    $subKriteriaMap = $data['subKriteriaMap'] ?? [];

    return view('kelas.detail', [
        'kelas' => $kelas,
        'kriteria' => $kriteria,
        'kelasPerusahaan' => $kelasPerusahaan,
        'nilaiTersusun' => $nilaiTersusun, // ⬅️ penting
        'rankingPeserta' => $rankingPeserta, // ⬅️ penting
        'subKriteriaMap' => $subKriteriaMap,
        'ranking' => $ranking, // jika kamu pakai mapping sub
    ]);
}

public function detailSmart($idKelas, $idPerusahaan, SmartService $smartService)
{
    $kelas = Kelas::findOrFail($idKelas);
    $perusahaan = Perusahaan::findOrFail($idPerusahaan);

    // Ambil semua hasil dari SMART
    $hasilSmart = $smartService->hitungSemua();

    // Cek apakah hasil untuk kombinasi ini tersedia
    $data = $hasilSmart[$idPerusahaan][$idKelas] ?? null;

    if (!$data) {
        abort(404, 'Data perhitungan tidak ditemukan.');
    }

    $totalSkor = $data['total_skor'] ?? 0;
    $smartDetail = $data['detail'] ?? [];

    // Hitung diskon berdasarkan total skor
    $diskon = SmartService::hitungDiskon($totalSkor);

    return view('kelas.detail-smart', compact(
        'kelas', 'perusahaan', 'smartDetail', 'totalSkor', 'diskon'
    ));
}

}
