@extends('layouts.app')
@section('title', ($alternatif ? 'Edit' : 'Tambah') . ' Kos — SPK Pemilihan Kos')

@section('content')

<div class="page-header">
    <div>
        <h1>{{ $alternatif ? 'Edit Data Kos' : 'Tambah Kos' }}</h1>
        <p>{{ $alternatif ? 'Perbarui data kos dan nilainya' : 'Tambahkan alternatif kos baru beserta nilai setiap kriteria' }}</p>
    </div>
</div>

@if($alternatif)
    <form method="POST" action="/alternatif/{{ $alternatif->id }}">
        @csrf
        @method('PUT')
@else
    <form method="POST" action="/alternatif">
        @csrf
@endif

    {{-- INFO KOS --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Informasi Kos
            </div>
        </div>
        <div class="card-body">
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label for="kode">Kode <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="kode" name="kode"
                        value="{{ old('kode', $alternatif?->kode) }}"
                        placeholder="A1, A2, ..."
                        style="font-family:var(--mono)"
                        maxlength="10">
                    <div class="form-hint">Kode unik, contoh: A1</div>
                    @error('kode') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="nama">Nama Kos <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama', $alternatif?->nama) }}"
                        placeholder="contoh: Kos Mawar">
                    @error('nama') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" id="alamat" name="alamat"
                    value="{{ old('alamat', $alternatif?->alamat) }}"
                    placeholder="Jl. Contoh No. 1">
                @error('alamat') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label for="pemilik">Nama Pemilik</label>
                    <input type="text" id="pemilik" name="pemilik"
                        value="{{ old('pemilik', $alternatif?->pemilik) }}"
                        placeholder="contoh: Bu Sari">
                    @error('pemilik') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <input type="text" id="no_telp" name="no_telp"
                        value="{{ old('no_telp', $alternatif?->no_telp) }}"
                        placeholder="08xxxxxxxxxx">
                    @error('no_telp') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan"
                    value="{{ old('keterangan', $alternatif?->keterangan) }}"
                    placeholder="Informasi tambahan">
                @error('keterangan') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- NILAI PER KRITERIA --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/>
                </svg>
                Nilai per Kriteria
            </div>
            <span style="font-size:12px; color:var(--text-3);">Isi nilai aktual sesuai satuan masing-masing kriteria</span>
        </div>
        <div class="card-body">
            @if($kriteria->isEmpty())
                <div style="text-align:center; color:var(--text-3); padding: 24px 0;">
                    Belum ada kriteria. <a href="{{ route('kriteria.create') }}" style="color:var(--accent)">Tambah kriteria</a> dulu.
                </div>
            @else
                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:16px;">
                    @foreach($kriteria as $k)
                    @php $oldVal = old("nilai_{$k->id}", $alternatif?->getNilai($k->id)); @endphp
                    <div class="form-group" style="margin-bottom:0">
                        <label for="nilai_{{ $k->id }}">
                            {{ $k->nama }}
                            <span class="badge badge-{{ $k->tipe }}" style="margin-left:4px">{{ $k->tipe }}</span>
                        </label>
                        <input type="number" id="nilai_{{ $k->id }}" name="nilai_{{ $k->id }}"
                            value="{{ $oldVal }}"
                            step="any" min="0"
                            placeholder="{{ $k->tipe === 'cost' ? 'contoh: 500000' : 'contoh: 4' }}">
                        @if($k->keterangan)
                            <div class="form-hint">{{ $k->keterangan }}</div>
                        @endif
                        @error("nilai_{$k->id}") <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a href="{{ route('alternatif.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
            </svg>
            {{ $alternatif ? 'Simpan Perubahan' : 'Tambah Kos' }}
        </button>
    </div>

</form>

@endsection