<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Services\SmartService;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subkriteria = SubKriteria::with('kriteria')
                    ->orderByRaw('(SELECT kode_kriteria FROM kriteria WHERE kriteria.id_kriteria = sub_kriteria.id_kriteria) ASC')
                    ->get();
        return view('sub_kriteria.index', compact('subkriteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kriteria = Kriteria::with('sub_kriteria')->get();
        return view('sub_kriteria.create', compact('kriteria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'nama_sub_kriteria' => 'required',
            'skor' => 'required|numeric|min:1|max:5',
            'keterangan' => 'nullable',
        ]);

        SubKriteria::create($request->all());
        return redirect()->route('sub-kriteria.index')->with('success', 'Sub Kriteria berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sub_kriteria = SubKriteria::findOrFail($id);
        $kriteria = Kriteria::all();

        return view('sub_kriteria.edit', compact('sub_kriteria', 'kriteria'));
    }


    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'nama_sub_kriteria' => 'required|string|max:255',
            'skor' => 'required|numeric|min:0|max:5',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $subkriteria = SubKriteria::findOrFail($id);
        $subkriteria->update($request->all());

        // Hitung ulang semua skor setelah skor sub-kriteria berubah
        app(SmartService::class)->hitungSemua();

        return redirect()->route('sub-kriteria.index')->with('success', 'Sub Kriteria berhasil diperbarui dan skor peserta telah diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $subkriteria = SubKriteria::findOrFail($id);
        $subkriteria->delete();

        return redirect()->route('sub-kriteria.index')->with('success', 'Sub Kriteria berhasil dihapus.');
    }
}
