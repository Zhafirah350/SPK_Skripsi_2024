<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteria = Kriteria::all();
        $totalBobot = $kriteria->sum('bobot');

        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $totalBobot = Kriteria::sum('bobot');

        // if ($totalBobot >= 1) {
        //     return redirect()->route('kriteria.index');
        // }

        return view('kriteria.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'rank' => 'required|integer|min:1',
            'kategori' => 'required|string|max:50',
        ]);

        // Cari kode terakhir berdasarkan angka setelah 'K'
        $last = Kriteria::select('kode_kriteria')
            ->orderByRaw('CAST(SUBSTRING(kode_kriteria, 2) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = $last ? ((int)substr($last->kode_kriteria, 1)) + 1 : 1;
        $kodeBaru = 'K' . $nextNumber;

        // Simpan data
        Kriteria::create([
            'kode_kriteria' => $kodeBaru,
            'nama_kriteria' => $request->nama_kriteria,
            'rank' => $request->rank,
            'kategori' => $request->kategori,
            // kolom bobot akan diisi otomatis lewat hitungBobotROC
        ]);

        // Hitung bobot ulang
        $this->hitungBobotROC();

        return redirect()->route('sub-kriteria.create')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kriteria $kriteria)
    {
        return view('kriteria.show', compact('kriteria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $this->hitungBobotROC();
        return view('kriteria.edit', compact('kriteria'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::where('id_kriteria', $id)->firstOrFail();
        $kriteria->update($request->all());
        $this->hitungBobotROC();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::where('id_kriteria', $id)->firstOrFail();
        $kriteria->delete();
        $this->hitungBobotROC();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria dihapus.');
    }

    private function hitungBobotROC()
    {
        $kriteria = Kriteria::orderBy('rank')->get();
        $n = $kriteria->count();

        if ($n === 0) return;

        $rocBobots = [];

        // 1. Hitung bobot awal ROC
        foreach ($kriteria as $i => $item) {
            $rank = $i + 1;
            $sum = 0;

            for ($j = $rank; $j <= $n; $j++) {
                $sum += 1 / $j;
            }

            $rocBobots[$item->id_kriteria] = $sum / $n;
        }

        // 2. Normalisasi agar total bobot = 1
        $totalROC = array_sum($rocBobots);

        foreach ($kriteria as $item) {
            $normalized = $rocBobots[$item->id_kriteria] / $totalROC;
            $item->bobot = round($normalized, 3);
            $item->save();
        }
    }
}
