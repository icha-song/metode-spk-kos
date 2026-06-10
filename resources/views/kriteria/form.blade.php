@extends('layouts.app')
@section('title', ($kriteria ? 'Edit' : 'Tambah') . ' Kriteria — SPK Pemilihan Kos')
@section('page-title', $kriteria ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('page-subtitle', $kriteria ? 'Perbarui data kriteria penilaian' : 'Tambahkan kriteria baru untuk proses AHP')

@section('content')

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">
                {{ $kriteria ? 'Edit: ' . $kriteria->nama : 'Kriteria Baru' }}
            </h3>
        </div>
        <div class="p-6">

            @if($kriteria)
                <form method="POST" action="/kriteria/{{ $kriteria->id }}">
                    @csrf @method('PUT')
            @else
                <form method="POST" action="/kriteria">
                    @csrf
            @endif

                {{-- Kode & Tipe --}}
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Kode <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode"
                            value="{{ old('kode', $kriteria?->kode) }}"
                            placeholder="C1, C2, ..."
                            maxlength="10"
                            class="w-full font-mono text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                                   {{ $errors->has('kode') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                        <p class="text-xs text-gray-400 mt-1">Kode unik, contoh: C1</p>
                        @error('kode')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Tipe <span class="text-red-500">*</span>
                        </label>
                        <select name="tipe"
                            class="w-full text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                                   {{ $errors->has('tipe') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                            <option value="">-- Pilih --</option>
                            <option value="benefit" {{ old('tipe', $kriteria?->tipe) === 'benefit' ? 'selected' : '' }}>
                                Benefit ↑ (makin besar makin baik)
                            </option>
                            <option value="cost" {{ old('tipe', $kriteria?->tipe) === 'cost' ? 'selected' : '' }}>
                                Cost ↓ (makin kecil makin baik)
                            </option>
                        </select>
                        @error('tipe')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                        Nama Kriteria <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama"
                        value="{{ old('nama', $kriteria?->nama) }}"
                        placeholder="contoh: Harga Sewa, Jarak ke Kampus"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                               {{ $errors->has('nama') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                    @error('nama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="mb-6">
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                    <input type="text" name="keterangan"
                        value="{{ old('keterangan', $kriteria?->keterangan) }}"
                        placeholder="Deskripsi opsional, contoh: Harga sewa per bulan (Rp)"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    @error('keterangan')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('kriteria.index') }}"
                       class="text-sm font-medium text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="flex items-center gap-2 text-sm font-medium bg-primary-600 text-white hover:bg-primary-700 px-4 py-2.5 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ $kriteria ? 'Simpan Perubahan' : 'Tambah Kriteria' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection