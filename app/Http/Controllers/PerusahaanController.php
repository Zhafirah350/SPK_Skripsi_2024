<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perusahaan;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perusahaan = Perusahaan::when($search, function ($query, $search) {
            return $query->where('nama_perusahaan', 'like', '%' . $search . '%')
                        ->orWhere('kode_perusahaan', 'like', '%' . $search . '%');
        })->orderBy('nama_perusahaan')
        ->paginate(10)
        ->appends(['search' => $search]); // agar keyword tetap saat pindah halaman

        return view('perusahaan.index', compact('perusahaan'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('perusahaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nomor_wa' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // Generate kode perusahaan otomatis
        $last = Perusahaan::orderBy('id_perusahaan', 'desc')->first();
        $nextNumber = $last ? ((int)substr($last->kode_perusahaan, 3)) + 1 : 1;
        $kodeBaru = 'PR-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Perusahaan::create([
            'kode_perusahaan' => $kodeBaru,
            'nama_perusahaan' => $request->nama_perusahaan,
            'nomor_wa' => $request->nomor_wa,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        return view('perusahaan.show', compact('perusahaan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        return view('perusahaan.edit', compact('perusahaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_perusahaan' => 'required|string|max:50|unique:perusahaan,kode_perusahaan,' . $id . ',id_perusahaan',
            'nama_perusahaan' => 'required|string|max:255',
            'nomor_wa' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $perusahaan = Perusahaan::findOrFail($id);
        $perusahaan->update($request->all());

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        $perusahaan->delete();

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan berhasil dihapus.');
    }
}
