<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peserta = Peserta::all();
        return view('peserta.index', compact('peserta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Peserta::create($request->all());
        return redirect()->route('peserta.index')->with('success', 'Peserta ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peserta $peserta)
    {
        return view('peserta.show', compact('peserta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('peserta.edit', [
            'peserta'=> Peserta::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->update($request->only('nama_peserta', 'keterangan'));

        return redirect()->route('peserta.index', $peserta)
                        ->with('success', 'Data peserta berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        if ($peserta->nilai()->count() > 0) {
            return redirect()->route('peserta.index')->with('error', 'Peserta tidak dapat dihapus karena memiliki nilai.');
        }
        $peserta->delete();
        return redirect()->route('peserta.index')->with('success', 'Peserta dihapus.');
    }
}
