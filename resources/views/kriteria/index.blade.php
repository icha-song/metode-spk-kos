@extends('layouts.app')
@section('title', 'Kriteria — SPK Pemilihan Kos')

@section('content')

<div class="page-header">
    <div>
        <h1>Kriteria Penilaian</h1>
        <p>Kelola kriteria yang digunakan dalam proses AHP</p>
    </div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Kriteria
    </a>
</div>

<div class="steps">
    <span class="step-item active"><span class="step-num">1</span> Kriteria</span>
    <a href="{{ route('alternatif.index') }}" class="step-item"><span class="step-num">2</span> Data Kos</a>
    <a href="{{ route('ahp.pairwise') }}"     class="step-item"><span class="step-num">3</span> Pairwise</a>
    <a href="{{ route('ahp.hasil') }}"        class="step-item"><span class="step-num">4</span> Hasil</a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
            Daftar Kriteria
        </div>
        <span style="font-size:12px; color:var(--text-3);">{{ $kriteria->count() }} kriteria terdaftar</span>
    </div>

    @if($kriteria->isEmpty())
        <div class="card-body" style="text-align:center; padding: 48px 24px; color:var(--text-3);">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 12px; display:block; color:var(--border-2)">
                <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
            <p style="font-size:14px; margin-bottom:12px;">Belum ada kriteria.</p>
            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">Tambah sekarang</a>
        </div>
    @else
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:60px">Kode</th>
                        <th>Nama Kriteria</th>
                        <th style="width:100px">Tipe</th>
                        <th>Keterangan</th>
                        <th style="width:120px; text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriteria as $k)
                    <tr>
                        <td><span style="font-family:var(--mono); font-size:13px; font-weight:500;">{{ $k->kode }}</span></td>
                        <td style="font-weight:500;">{{ $k->nama }}</td>
                        <td><span class="badge badge-{{ $k->tipe }}">{{ $k->tipe }}</span></td>
                        <td style="color:var(--text-2); font-size:13px;">{{ $k->keterangan ?? '—' }}</td>
                        <td>
                            <div style="display:flex; gap:6px; justify-content:center;">
                                {{-- FIX: pakai url() eksplisit karena route() gagal akibat pluralize "kriterium" --}}
                                <a href="{{ url('kriteria/' . $k->id . '/edit') }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ url('kriteria/' . $k->id) }}" onsubmit="return confirm('Hapus kriteria {{ $k->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div style="display:flex; justify-content:flex-end; margin-top:8px;">
    <a href="{{ route('alternatif.index') }}" class="btn btn-primary">
        Lanjut ke Data Kos
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
        </svg>
    </a>
</div>

@endsection