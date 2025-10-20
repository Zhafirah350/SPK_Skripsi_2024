<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Kelas, NilaiPeserta, Kriteria, Perusahaan, RankingPeserta, SubKriteria, KelasPerusahaan};
use Illuminate\Support\Facades\DB;
use App\Services\SmartService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class NilaiPesertaController extends Controller
{
    protected $smartService;

    public function __construct(SmartService $smartService)
    {
        $this->smartService = $smartService;
    }

    public function index(Request $request, SmartService $smartService)
    {
        $search = $request->input('search');
        $filterKelas = $request->input('kelas');

        $kriteriaList = Kriteria::all();
        $semuaHasil = $smartService->hitungSemua();
        $semuaKelas = Kelas::all();

        $search = $request->input('search'); // Ensure $search is defined
        $query = Perusahaan::with('nilai')
            ->when($search, fn($q) => $q->where('nama_perusahaan', 'like', "%$search%"))
            ->orderBy('nama_perusahaan')
            ->get();

        $data = $query->flatMap(function($perusahaan) use ($semuaHasil, $filterKelas) {
            return $this->formatDataPeserta($perusahaan, $semuaHasil, $filterKelas);
        })->values();

        // Manual pagination
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $data->forPage($currentPage, $perPage)->values();

        $paginated = new LengthAwarePaginator(
            $currentItems,
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('nilai_peserta.index', [
            'data' => $paginated,
            'kriteria' => $kriteriaList,
            'filterKelas' => $filterKelas,
            'semuaKelas' => $semuaKelas,
        ]);
    }

    public function hasil(Request $request)
    {
        $search = $request->input('search');
        $filterKelas = $request->input('kelas');

        $rankingQuery = RankingPeserta::with(['perusahaan', 'kelas'])
            ->when($search, fn($q) => $q->whereHas('perusahaan', fn($qq) => $qq->where('nama_perusahaan', 'like', "%$search%")))
            ->when($filterKelas, fn($q) => $q->where('id_kelas', $filterKelas))
            ->orderBy('id_kelas')
            ->orderBy('peringkat');

        // Gunakan paginate
        $rankingPaginated = $rankingQuery->paginate(10)->withQueryString();

        // Ubah hasil paginated menjadi koleksi untuk map custom
        $mapped = $rankingPaginated->getCollection()->map(function ($row) {
            $idPerusahaan = $row->id_perusahaan;
            $idKelas = $row->id_kelas;

            $nilaiAnggota = NilaiPeserta::where('id_perusahaan', $idPerusahaan)
                ->where('id_kriteria', 1)
                ->where('id_kelas', $idKelas)
                ->first();

            $nilaiKelas = NilaiPeserta::where('id_perusahaan', $idPerusahaan)
                ->where('id_kriteria', 3)
                ->where('id_kelas', $idKelas)
                ->first();

            $namaAnggota = SubKriteria::where('id_kriteria', 1)
                ->where('skor', round($nilaiAnggota?->nilai, 3))
                ->value('nama_sub_kriteria');

            $namaKelas = SubKriteria::where('id_kriteria', 3)
                ->where('skor', round($nilaiKelas?->nilai, 3))
                ->value('nama_sub_kriteria');

            $lebihDari3Anggota = str_contains($namaAnggota, '3+ Orang');
            $lebihDari1Kelas = str_contains($namaKelas, '1+ Kelas');
            $kurangDari3Anggota = str_contains($namaAnggota, '1-2 Orang');
            $kurangDari1Kelas = str_contains($namaKelas, '0 Kelas');

            $diskon = 0;
            $penjelasan = '-';
            if ($lebihDari3Anggota && $lebihDari1Kelas) {
                $diskon = 25;
                $penjelasan = 'Anggota > 3 dan ikut > 1 kelas';
            } elseif ($kurangDari3Anggota && $lebihDari1Kelas) {
                $diskon = 15;
                $penjelasan = 'Anggota < 3 dan ikut > 1 kelas';
            } elseif ($lebihDari3Anggota && $kurangDari1Kelas) {
                $diskon = 15;
                $penjelasan = 'Anggota > 3 dan ikut < 1 kelas';
            }

            return [
                'kelas' => $row->kelas->nama_kelas ?? '-',
                'perusahaan' => $row->perusahaan->nama_perusahaan ?? '-',
                'nomor_wa' => $row->perusahaan->nomor_wa ?? '-',
                'total_skor' => $row->total_skor,
                'peringkat' => $row->peringkat,
                'diskon' => $diskon,
                'penjelasan_diskon' => $penjelasan,
            ];
        });

        // Set ulang hasil map ke paginated object
        $ranking = new LengthAwarePaginator(
            $mapped,
            $rankingPaginated->total(),
            $rankingPaginated->perPage(),
            $rankingPaginated->currentPage(),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $daftarKelas = Kelas::all();

        return view('nilai_peserta.hasil', compact('ranking', 'daftarKelas', 'filterKelas'))->with('success', 'Perhitungan SMART berhasil dilakukan.');
    }

    public function hitungSmart()
    {
        $hasil = $this->smartService->hitungSemua();
        // dd($hasil);

        // Pastikan $hasil adalah array agar bisa di-foreach
        $hasil = is_array($hasil) ? $hasil : [];

        // Kosongkan tabel ranking_peserta
        DB::table('ranking_peserta')->truncate();

        // Simpan hasil baru
        foreach ($hasil as $id_perusahaan => $kelasData) {
            foreach ($kelasData as $id_kelas => $data) {
                if (!isset($data['total_skor'])) continue;

                RankingPeserta::create([
                    'id_perusahaan' => $id_perusahaan,
                    'id_kelas' => (int) $id_kelas,
                    'total_skor' => $data['total_skor'],
                    'peringkat' => 0, // sementara, nanti akan diperbarui
                ]);
            }
        }

        // Hitung ulang peringkat berdasarkan total_skor, per kelas
        $semuaKelas = Kelas::all();
        foreach ($semuaKelas as $kelas) {
            $ranking = RankingPeserta::where('id_kelas', $kelas->id_kelas)
                ->orderByDesc('total_skor')
                ->get();

            foreach ($ranking as $index => $row) {
                $row->update(['peringkat' => $index + 1]);
            }
        }

        return redirect()->route('nilai-peserta.hasil')->with('success', 'Perhitungan SMART berhasil dilakukan.');
    }

    public function create($id_kelas)
    {
        $perusahaan = Perusahaan::all();
        $kriteria = Kriteria::with('sub_kriteria')->get();
        $kelas = Kelas::findOrFail($id_kelas);

        return view('nilai_peserta.create', compact('id_kelas', 'perusahaan', 'kriteria', 'kelas'));
    }

    public function store(Request $request)
{
    // Validasi request
    $request->validate([
        'id_perusahaan' => 'required|exists:perusahaan,id_perusahaan',
        'id_kelas' => 'required|exists:kelas,id_kelas',
        'nilai' => 'required|array',
    ]);

    // Simpan relasi perusahaan-kelas jika belum ada
    KelasPerusahaan::updateOrCreate(
        [
            'id_perusahaan' => $request->id_perusahaan,
            'id_kelas' => $request->id_kelas,
        ],
        [
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    // Loop nilai tiap kriteria
    foreach ($request->nilai as $id_kriteria => $value) {
        $kriteria = Kriteria::find($id_kriteria);
        if (!$kriteria) continue;

        $finalNilai = null;
        $idSubKriteria = null;

        // Jika tipe string, ambil skor dari sub_kriteria
        if (strtolower($kriteria->tipe) === 'string') {
            $sub = SubKriteria::find($value);
            if (!$sub) continue;

            $finalNilai = round($sub->skor, 3);
            $idSubKriteria = $sub->id_sub_kriteria;
        } else {
            // Tipe numeric
            $finalNilai = round($value, 3);
        }

        // Simpan nilai ke tabel nilai_peserta
        DB::table('nilai_peserta')->updateOrInsert(
            [
                'id_perusahaan' => $request->id_perusahaan,
                'id_kriteria' => $id_kriteria,
                'id_kelas' => $request->id_kelas,
            ],
            [
                'id_sub_kriteria' => $idSubKriteria,
                'nilai' => $finalNilai,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }

    // Jalankan perhitungan SMART
    $this->hitungSmart();

    return redirect()->route('kelas.detail', ['id' => $request->id_kelas])
        ->with('success', 'Nilai peserta berhasil disimpan.');
}

    public function show($id_perusahaan, $id_kelas, SmartService $smartService)
    {
        $perusahaan = Perusahaan::with('nilai')->findOrFail($id_perusahaan);
        $kriteriaList = Kriteria::all();

        $semuaHasil = $smartService->hitungSemua();

        if (!isset($semuaHasil[$id_perusahaan][$id_kelas])) {
            return redirect()->route('nilai-peserta.index')->withErrors('Data perhitungan tidak ditemukan untuk perusahaan dan kelas ini.');
        }

        $data = $semuaHasil[$id_perusahaan][$id_kelas];

        $tahapan = [
            'nilai_asli' => [],
            'utility' => [],
            'utility_berbobot' => [],
            'total_skor' => $data['total_skor'],
        ];

        foreach ($kriteriaList as $k) {
            $nilai = $perusahaan->nilai
            ->where('id_kriteria', $k->id_kriteria)
            ->filter(function($item) use ($id_kelas) {
                return $item->id_kelas == $id_kelas;
            })
            ->first()
            ->nilai ?? 0;

            $tahapan['nilai_asli'][$k->id_kriteria] = round($nilai, 3);
            $tahapan['utility_berbobot'][$k->id_kriteria] = $data['utility_berbobot'][$k->id_kriteria] ?? 0;

            $tahapan['utility'][$k->id_kriteria] = $k->bobot != 0
                ? round($tahapan['utility_berbobot'][$k->id_kriteria] / $k->bobot, 3)
                : 0;
        }

        return view('nilai_peserta.show', [
            'perusahaan' => $perusahaan,
            'kriteria' => $kriteriaList,
            'tahapan' => $tahapan,
            'kelas' => Kelas::find($id_kelas), // agar bisa ditampilkan juga
        ]);
    }

    public function edit($id_perusahaan, $id_kelas)
    {
        $kelas = Kelas::findOrFail($id_kelas);
        $perusahaan = Perusahaan::with('nilai')->findOrFail($id_perusahaan);
        $kriteria = Kriteria::with('sub_kriteria')->get();
        $subKriteriaByKriteria = SubKriteria::all()->groupBy('id_kriteria');

        // Ambil semua nilai_peserta berdasarkan perusahaan dan kelas yang dipilih
        $nilaiPeserta = NilaiPeserta::where('id_kelas', $id_kelas)
            ->where('id_perusahaan', $id_perusahaan)
            ->get()
            ->keyBy('id_kriteria'); // Supaya mudah diakses di view

        $subKriteriaByKriteria = SubKriteria::all()->groupBy('id_kriteria');

        return view('nilai_peserta.edit', compact(
            'kelas', 'perusahaan', 'kriteria', 'nilaiPeserta', 'id_kelas', 'subKriteriaByKriteria'
        ));
    }

    public function update(Request $request, $id_perusahaan, $id_kelas)
{
    Log::info('Nilai dikirim:', $request->nilai);
    $perusahaan = Perusahaan::findOrFail($id_perusahaan);

    // Pastikan perusahaan sudah ikut kelas ini
    $perusahaan->kelas()->syncWithoutDetaching($id_kelas);

    // Update nilai-nilai per kriteria
    foreach ($request->nilai as $id_kriteria => $id_sub_kriteria) {
        // Ambil skor dari sub_kriteria
        $sub = SubKriteria::find($id_sub_kriteria);
        if (!$sub) continue;

        $perusahaan->nilai()->updateOrCreate(
            [
                'id_kriteria' => $id_kriteria,
                'id_kelas' => $id_kelas,
            ],
            [
                'id_sub_kriteria' => $id_sub_kriteria,
                'nilai' => round((float) $sub->skor, 3),
                'updated_at' => now(),
            ]
        );
    }
    $this->hitungSmart(); // karena $smartService sudah dimasukkan lewat __construct
    return redirect()->route('kelas.detail', ['id' => $id_kelas])
        ->with('success', 'Data nilai berhasil diperbarui.');
}


    protected function getSkorDariSubKriteria($id_sub_kriteria)
    {
        $sub = \App\Models\SubKriteria::find($id_sub_kriteria);
        return $sub ? $sub->skor : 0;
    }

    public function destroy($id_perusahaan, $id_kelas)
    {
        // Hapus nilai hanya untuk perusahaan dan kelas tertentu
        DB::table('nilai_peserta')
            ->where('id_perusahaan', $id_perusahaan)
            ->where('id_kelas', $id_kelas)
            ->delete();

        // Hapus ranking juga
        RankingPeserta::where('id_perusahaan', $id_perusahaan)
            ->where('id_kelas', $id_kelas)
            ->delete();

        // Hapus relasi many-to-many
        DB::table('kelas_perusahaan')
            ->where('id_perusahaan', $id_perusahaan)
            ->where('id_kelas', $id_kelas)
            ->delete();

        return redirect()->route('kelas.detail', ['id' => $id_kelas])
        ->with('success', 'Data nilai berhasil dihapus.');
    }

    private function formatDataPeserta($perusahaan, $semuaHasil, $filterKelas = null)
    {
        $grouped = $perusahaan->nilai->groupBy('id_kelas');
        $result = [];

        foreach ($grouped as $id_kelas => $nilaiGroup) {
            if ($filterKelas && $filterKelas != $id_kelas) {
                continue;
            }

            if (!isset($semuaHasil[$perusahaan->id_perusahaan][$id_kelas])) {
                continue;
            }

            $result[] = [
                'id_perusahaan' => $perusahaan->id_perusahaan,
                'nama_perusahaan' => $perusahaan->nama_perusahaan,
                'id_kelas' => $id_kelas,
                'nama_kelas' => Kelas::find($id_kelas)?->nama_kelas ?? '-',
                'nilai' => $nilaiGroup,
                'total_skor' => $semuaHasil[$perusahaan->id_perusahaan][$id_kelas]['total_skor'],
            ];
        }

        return $result;
    }

    public function hitungUlang($id_kelas, SmartService $smartService)
{
    $smartService->hitungSemua(); // atau hitung khusus untuk kelas ini, kalau logikanya sudah ada
    return redirect()->route('kelas.detail', ['id' => $id_kelas])
                     ->with('success', 'Perhitungan SMART berhasil diperbarui.');
}

public function hitungUlangKelas($id_kelas)
{
    $this->smartService->hitungSemua($id_kelas); // panggil service kamu
    return redirect()->route('kelas.detail', $id_kelas)->with('success', 'Perhitungan ulang berhasil.');
}


}
