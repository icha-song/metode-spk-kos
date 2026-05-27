@extends('layouts.app')
@section('title', 'Data Kos — SPK Pemilihan Kos')

@section('content')

<div class="page-header">
    <div>
        <h1>Data Kos</h1>
        <p>Kelola alternatif kos beserta nilai setiap kriteria</p>
    </div>
    <a href="{{ route('alternatif.create') }}" class="btn btn-primary">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Kos
    </a>
</div>

<div class="steps">
    <a href="{{ route('kriteria.index') }}" class="step-item done"><span class="step-num">✓</span> Kriteria</a>
    <span class="step-item active"><span class="step-num">2</span> Data Kos</span>
    <a href="{{ route('ahp.pairwise') }}"   class="step-item"><span class="step-num">3</span> Pairwise</a>
    <a href="{{ route('ahp.hasil') }}"      class="step-item"><span class="step-num">4</span> Hasil</a>
</div>

@if($kriteria->isEmpty())
    <div class="alert" style="background:var(--warn-bg); border-color:var(--warn-bd); color:var(--warn);">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
        Belum ada kriteria. <a href="{{ route('kriteria.create') }}" style="color:inherit; font-weight:600;">Tambah kriteria</a> terlebih dahulu.
    </div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            Daftar Alternatif Kos
        </div>
        <span style="font-size:12px; color:var(--text-3);">{{ $alternatif->count() }} kos terdaftar</span>
    </div>

    @if($alternatif->isEmpty())
        <div class="card-body" style="text-align:center; padding: 48px 24px; color:var(--text-3);">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 12px; display:block; color:var(--border-2)">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            </svg>
            <p style="font-size:14px; margin-bottom:12px;">Belum ada data kos.</p>
            <a href="{{ route('alternatif.create') }}" class="btn btn-primary">Tambah sekarang</a>
        </div>
    @else
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kos</th>
                        <th>Alamat</th>
                        <th>Pemilik</th>
                        @foreach($kriteria as $k)
                            <th style="text-align:center">
                                {{ $k->nama }}
                                <span class="badge badge-{{ $k->tipe }}" style="display:block; margin-top:3px;">{{ $k->tipe }}</span>
                            </th>
                        @endforeach
                        <th style="text-align:center; width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatif as $alt)
                    <tr>
                        <td><span style="font-family:var(--mono); font-size:13px; font-weight:500;">{{ $alt->kode }}</span></td>
                        <td style="font-weight:500; white-space:nowrap;">{{ $alt->nama }}</td>
                        <td style="color:var(--text-2); font-size:13px;">{{ $alt->alamat ?? '—' }}</td>
                        <td style="color:var(--text-2); font-size:13px;">{{ $alt->pemilik ?? '—' }}</td>
                        @foreach($kriteria as $k)
                            <td style="text-align:center; font-family:var(--mono); font-size:13px;">
                                {{ number_format($alt->getNilai($k->id) ?? 0, 2) }}
                            </td>
                        @endforeach
                        <td>
                            <div style="display:flex; gap:6px; justify-content:center;">
                                <a href="{{ route('alternatif.edit', $alt) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('alternatif.destroy', $alt) }}" onsubmit="return confirm('Hapus kos {{ $alt->nama }}?')">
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
    <a href="{{ route('ahp.pairwise') }}" class="btn btn-primary">
        Lanjut ke Pairwise
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
        </svg>
    </a>
</div>

@endsection