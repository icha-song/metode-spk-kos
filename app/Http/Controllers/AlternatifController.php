<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatif = Alternatif::with('nilaiAlternatif')->orderBy('kode')->get();
        $kriteria   = Kriteria::orderBy('kode')->get();
        return view('alternatif.index', compact('alternatif', 'kriteria'));
    }

    public function create()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        return view('alternatif.form', ['alternatif' => null, 'kriteria' => $kriteria]);
    }

    public function store(Request $request)
    {
        $kriteria      = Kriteria::orderBy('kode')->get();
        $fasilitasKode = $this->getFasilitasKriteria($kriteria);

        // Buat rules validasi — kriteria fasilitas tidak wajib (dihitung otomatis)
        $rules = [
            'kode'                 => 'required|string|max:10|unique:alternatif,kode',
            'nama'                 => 'required|string|max:100',
            'alamat'               => 'nullable|string|max:255',
            'pemilik'              => 'nullable|string|max:100',
            'no_telp'              => 'nullable|string|max:20',
            'fasilitas_deskripsi'  => 'nullable|string|max:500',
        ];
        foreach ($kriteria as $k) {
            // Kriteria fasilitas tidak perlu diisi manual
            if ($k->id === $fasilitasKode) continue;
            $rules["nilai_{$k->id}"] = 'required|numeric|min:0';
        }
        $request->validate($rules);

        $alt = Alternatif::create($request->only(
            'kode','nama','alamat','pemilik','no_telp','keterangan','fasilitas_deskripsi'
        ));

        // Simpan nilai per kriteria
        foreach ($kriteria as $k) {
            // Nilai fasilitas dihitung otomatis
            if ($k->id === $fasilitasKode) {
                $nilai = $alt->hitungNilaiFasilitas();
            } else {
                $nilai = $request->input("nilai_{$k->id}", 0);
            }
            NilaiAlternatif::create([
                'alternatif_id' => $alt->id,
                'kriteria_id'   => $k->id,
                'nilai'         => $nilai,
            ]);
        }

        return redirect()->route('alternatif.index')
            ->with('success', 'Data kos berhasil ditambahkan.');
    }

    public function edit(Alternatif $alternatif)
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $alternatif->load('nilaiAlternatif');
        return view('alternatif.form', compact('alternatif', 'kriteria'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $kriteria      = Kriteria::orderBy('kode')->get();
        $fasilitasKode = $this->getFasilitasKriteria($kriteria);

        $rules = [
            'kode'                => 'required|string|max:10|unique:alternatif,kode,' . $alternatif->id,
            'nama'                => 'required|string|max:100',
            'alamat'              => 'nullable|string|max:255',
            'pemilik'             => 'nullable|string|max:100',
            'no_telp'             => 'nullable|string|max:20',
            'fasilitas_deskripsi' => 'nullable|string|max:500',
        ];
        foreach ($kriteria as $k) {
            if ($k->id === $fasilitasKode) continue;
            $rules["nilai_{$k->id}"] = 'required|numeric|min:0';
        }
        $request->validate($rules);

        $alternatif->update($request->only(
            'kode','nama','alamat','pemilik','no_telp','keterangan','fasilitas_deskripsi'
        ));

        // Reload supaya hitungNilaiFasilitas pakai data terbaru
        $alternatif->refresh();

        foreach ($kriteria as $k) {
            if ($k->id === $fasilitasKode) {
                $nilai = $alternatif->hitungNilaiFasilitas();
            } else {
                $nilai = $request->input("nilai_{$k->id}", 0);
            }
            NilaiAlternatif::updateOrCreate(
                ['alternatif_id' => $alternatif->id, 'kriteria_id' => $k->id],
                ['nilai' => $nilai]
            );
        }

        return redirect()->route('alternatif.index')
            ->with('success', 'Data kos berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();
        return redirect()->route('alternatif.index')
            ->with('success', 'Data kos berhasil dihapus.');
    }

    /**
     * Cari ID kriteria yang namanya mengandung kata "fasilitas".
     * Return null jika tidak ditemukan.
     */
    private function getFasilitasKriteria($kriteria): ?int
    {
        $found = $kriteria->first(fn($k) =>
            str_contains(strtolower($k->nama), 'fasilitas')
        );
        return $found?->id;
    }
}