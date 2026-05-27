@extends('layouts.app')
@section('title', ($kriteria ? 'Edit' : 'Tambah') . ' Kriteria — SPK Pemilihan Kos')

@section('content')

<div class="page-header">
    <div>
        <h1>{{ $kriteria ? 'Edit Kriteria' : 'Tambah Kriteria' }}</h1>
        <p>{{ $kriteria ? 'Perbarui data kriteria penilaian' : 'Tambahkan kriteria baru untuk proses AHP' }}</p>
    </div>
</div>

<div class="card" style="max-width: 560px;">
    <div class="card-header">
        <div class="card-title">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            {{ $kriteria ? 'Edit: ' . $kriteria->nama : 'Kriteria Baru' }}
        </div>
    </div>
    <div class="card-body">
        @if($kriteria)
            {{-- MODE EDIT: action ke /kriteria/{id} dengan method PUT --}}
            <form method="POST" action="/kriteria/{{ $kriteria->id }}">
                @csrf
                @method('PUT')
        @else
            {{-- MODE TAMBAH: action ke /kriteria dengan method POST --}}
            <form method="POST" action="/kriteria">
                @csrf
        @endif

            <div class="form-row form-row-2">
                <div class="form-group">
                    <label for="kode">Kode <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="kode" name="kode"
                        value="{{ old('kode', $kriteria?->kode) }}"
                        placeholder="C1, C2, ..."
                        style="font-family:var(--mono)"
                        maxlength="10">
                    <div class="form-hint">Kode unik singkat, contoh: C1</div>
                    @error('kode') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="tipe">Tipe <span style="color:var(--danger)">*</span></label>
                    <select id="tipe" name="tipe">
                        <option value="">-- Pilih tipe --</option>
                        <option value="benefit" {{ old('tipe', $kriteria?->tipe) === 'benefit' ? 'selected' : '' }}>
                            Benefit (↑ makin besar makin baik)
                        </option>
                        <option value="cost" {{ old('tipe', $kriteria?->tipe) === 'cost' ? 'selected' : '' }}>
                            Cost (↓ makin kecil makin baik)
                        </option>
                    </select>
                    @error('tipe') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="nama">Nama Kriteria <span style="color:var(--danger)">*</span></label>
                <input type="text" id="nama" name="nama"
                    value="{{ old('nama', $kriteria?->nama) }}"
                    placeholder="contoh: Harga Sewa, Jarak ke Kampus">
                @error('nama') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan"
                    value="{{ old('keterangan', $kriteria?->keterangan) }}"
                    placeholder="Deskripsi opsional, contoh: Harga sewa per bulan (Rp)">
                @error('keterangan') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px;">
                <a href="{{ route('kriteria.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                    </svg>
                    {{ $kriteria ? 'Simpan Perubahan' : 'Tambah Kriteria' }}
                </button>
            </div>

        </form>
    </div>
</div>

@endsection