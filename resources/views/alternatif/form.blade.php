@extends('layouts.app')
@section('title', ($alternatif ? 'Edit' : 'Tambah') . ' Kos — SPK Pemilihan Kos')
@section('page-title', $alternatif ? 'Edit Data Kos' : 'Tambah Kos')
@section('page-subtitle', $alternatif ? 'Perbarui data kos dan nilainya' : 'Tambahkan alternatif kos baru')

@section('content')

@php
    // Deteksi kriteria fasilitas
    $fasilitasId = $kriteria->first(fn($k) => str_contains(strtolower($k->nama), 'fasilitas'))?->id;
@endphp

@if($alternatif)
    <form method="POST" action="/alternatif/{{ $alternatif->id }}">
        @csrf @method('PUT')
@else
    <form method="POST" action="/alternatif">
        @csrf
@endif

<div class="grid grid-cols-3 gap-5">

    {{-- KOLOM KIRI: Info Kos --}}
    <div class="col-span-1 space-y-5">

        {{-- Info Dasar --}}
        <div class="bg-white rounded-2xl border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Informasi Kos</h3>
            </div>
            <div class="p-5 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Kode <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="kode"
                            value="{{ old('kode', $alternatif?->kode) }}"
                            placeholder="A1"
                            maxlength="10"
                            class="w-full font-mono text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                                   {{ $errors->has('kode') ? 'border-red-300' : 'border-gray-200' }}">
                        @error('kode') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Nama Kos <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama"
                            value="{{ old('nama', $alternatif?->nama) }}"
                            placeholder="Kos Mawar"
                            class="w-full text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                                   {{ $errors->has('nama') ? 'border-red-300' : 'border-gray-200' }}">
                        @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat</label>
                    <input type="text" name="alamat"
                        value="{{ old('alamat', $alternatif?->alamat) }}"
                        placeholder="Jl. Contoh No. 1"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Pemilik</label>
                    <input type="text" name="pemilik"
                        value="{{ old('pemilik', $alternatif?->pemilik) }}"
                        placeholder="Bu Sari"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. Telepon</label>
                    <input type="text" name="no_telp"
                        value="{{ old('no_telp', $alternatif?->no_telp) }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan</label>
                    <input type="text" name="keterangan"
                        value="{{ old('keterangan', $alternatif?->keterangan) }}"
                        placeholder="Info tambahan"
                        class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
            </div>
        </div>

        {{-- Fasilitas --}}
        <div class="bg-white rounded-2xl border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900">Fasilitas Kos</h3>
                <p class="text-xs text-gray-400 mt-0.5">Tulis fasilitas, pisahkan dengan koma</p>
            </div>
            <div class="p-5">
                <textarea name="fasilitas_deskripsi" rows="4"
                    placeholder="Kamar mandi dalam, WiFi, AC, Lemari, Meja belajar, Parkir motor"
                    class="w-full text-sm px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none">{{ old('fasilitas_deskripsi', $alternatif?->fasilitas_deskripsi) }}</textarea>

                {{-- Preview badge fasilitas --}}
                <div id="fasilitasPreview" class="flex flex-wrap gap-1.5 mt-3 min-h-[24px]"></div>

                <div class="mt-3 flex items-center justify-between">
                    <p class="text-xs text-gray-400">
                        Nilai AHP dihitung otomatis dari jumlah fasilitas
                    </p>
                    <span class="text-xs font-mono font-semibold bg-primary-50 text-primary-700 border border-primary-200 px-2 py-0.5 rounded-full" id="fasilitasCount">
                        0 fasilitas
                    </span>
                </div>

                {{-- Contoh fasilitas --}}
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 mb-2">Contoh fasilitas umum:</p>
                    <div class="flex flex-wrap gap-1.5" id="fasilitasSuggestions">
                        @foreach(['Kamar mandi dalam','WiFi','AC','Kipas angin','Lemari','Meja belajar','Kasur','Parkir motor','Parkir mobil','Dapur bersama','Laundry','CCTV','Penjaga 24 jam','Listrik token','Air PDAM'] as $saran)
                        <button type="button"
                            onclick="tambahFasilitas('{{ $saran }}')"
                            class="text-xs bg-gray-100 hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 text-gray-600 border border-gray-200 px-2.5 py-1 rounded-full transition-colors">
                            + {{ $saran }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN: Nilai per Kriteria --}}
    <div class="col-span-2">
        <div class="bg-white rounded-2xl border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Nilai per Kriteria</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Isi nilai aktual sesuai satuan masing-masing kriteria</p>
                </div>
            </div>
            <div class="p-5">
                @if($kriteria->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-center text-gray-400">
                        <p class="text-sm mb-2">Belum ada kriteria</p>
                        <a href="{{ route('kriteria.create') }}" class="text-xs text-primary-600 hover:underline">Tambah kriteria dulu →</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($kriteria as $k)
                        @php $oldVal = old("nilai_{$k->id}", $alternatif?->getNilai($k->id)); @endphp

                        @if($fasilitasId && $k->id === $fasilitasId)
                            {{-- Kriteria fasilitas: tampil tapi disabled, dihitung otomatis --}}
                            <div class="col-span-2">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <label class="text-xs font-semibold text-gray-600">
                                        {{ $k->nama }}
                                        <span class="ml-1 text-xs font-medium text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded-full">benefit ↑</span>
                                    </label>
                                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">Dihitung otomatis dari jumlah fasilitas</span>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded-xl">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-xs text-gray-500 flex-1">
                                        Nilai akan dihitung otomatis berdasarkan jumlah fasilitas yang kamu isi di kolom kiri.
                                        Makin banyak fasilitas → nilai makin tinggi (maks. 10).
                                    </p>
                                    <span class="text-lg font-bold font-mono text-primary-700 flex-shrink-0" id="fasilitasNilaiPreview">
                                        {{ $alternatif ? $alternatif->hitungNilaiFasilitas() : 0 }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                    {{ $k->nama }}
                                    @if($k->tipe === 'benefit')
                                        <span class="ml-1 text-xs font-medium text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded-full">benefit ↑</span>
                                    @else
                                        <span class="ml-1 text-xs font-medium text-amber-600 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded-full">cost ↓</span>
                                    @endif
                                </label>
                                <input type="number" name="nilai_{{ $k->id }}"
                                    value="{{ $oldVal }}"
                                    step="any" min="0"
                                    placeholder="{{ $k->tipe === 'cost' ? 'contoh: 500000' : 'contoh: 4' }}"
                                    class="w-full font-mono text-sm px-3 py-2.5 bg-gray-50 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                                           {{ $errors->has("nilai_{$k->id}") ? 'border-red-300' : 'border-gray-200' }}">
                                @if($k->keterangan)
                                    <p class="text-xs text-gray-400 mt-1">{{ $k->keterangan }}</p>
                                @endif
                                @error("nilai_{$k->id}")
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 mt-4">
            <a href="{{ route('alternatif.index') }}"
               class="text-sm font-medium text-gray-600 hover:text-gray-900 bg-white border border-gray-200 hover:bg-gray-50 px-4 py-2.5 rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit"
                class="flex items-center gap-2 text-sm font-medium bg-primary-600 text-white hover:bg-primary-700 px-5 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                </svg>
                {{ $alternatif ? 'Simpan Perubahan' : 'Tambah Kos' }}
            </button>
        </div>
    </div>

</div>
</form>

@push('scripts')
<script>
const textarea = document.querySelector('textarea[name="fasilitas_deskripsi"]');
const preview  = document.getElementById('fasilitasPreview');
const counter  = document.getElementById('fasilitasCount');
const nilaiPrev= document.getElementById('fasilitasNilaiPreview');

function updatePreview() {
    const val  = textarea.value;
    const list = val.split(',').map(s => s.trim()).filter(s => s.length > 0);

    // Badge preview
    preview.innerHTML = list.map(f =>
        `<span class="inline-flex items-center text-xs bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">${f}</span>`
    ).join('');

    // Counter
    const n = Math.min(list.length, 10);
    counter.textContent  = `${list.length} fasilitas`;
    if (nilaiPrev) nilaiPrev.textContent = n;
}

function tambahFasilitas(nama) {
    const val  = textarea.value.trim();
    const list = val.split(',').map(s => s.trim()).filter(s => s.length > 0);

    // Cegah duplikat
    if (list.map(s => s.toLowerCase()).includes(nama.toLowerCase())) return;

    textarea.value = list.length > 0 ? list.join(', ') + ', ' + nama : nama;
    updatePreview();
    textarea.focus();
}

textarea.addEventListener('input', updatePreview);

// Init saat halaman load
updatePreview();
</script>
@endpush

@endsection