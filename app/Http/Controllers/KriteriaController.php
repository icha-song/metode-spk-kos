<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.form', ['kriteria' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode'       => 'required|string|max:10|unique:kriteria,kode',
            'nama'       => 'required|string|max:100',
            'tipe'       => 'required|in:benefit,cost',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kriteria::create($request->only('kode', 'nama', 'tipe', 'keterangan'));

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode'       => 'required|string|max:10|unique:kriteria,kode,' . $kriteria->id,
            'nama'       => 'required|string|max:100',
            'tipe'       => 'required|in:benefit,cost',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $kriteria->update($request->only('kode', 'nama', 'tipe', 'keterangan'));

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}