@extends('layouts.app')
@section('title', 'Kriteria — SPK Pemilihan Kos')
@section('page-title', 'Kriteria Penilaian')
@section('page-subtitle', 'Kelola kriteria yang digunakan dalam proses AHP')

@section('topbar-actions')
<a href="{{ route('alternatif.index') }}"
   class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
    Lanjut ke Data Kos
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
</a>
@endsection

@section('content')

{{-- STEP BAR --}}
<div class="flex items-center gap-2 mb-8">
    @php $steps = [
        ['num'=>1,'label'=>'Kriteria',  'route'=>'kriteria.index',   'active'=>true,  'done'=>false],
        ['num'=>2,'label'=>'Data Kos',  'route'=>'alternatif.index', 'active'=>false, 'done'=>false],
        ['num'=>3,'label'=>'Pairwise',  'route'=>'ahp.pairwise',     'active'=>false, 'done'=>false],
        ['num'=>4,'label'=>'Hasil',     'route'=>'ahp.hasil',        'active'=>false, 'done'=>false],
    ]; @endphp
    @foreach($steps as $s)
        <a href="{{ route($s['route']) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                  {{ $s['active'] ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-gray-500 hover:text-gray-700' }}">
            <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold
                         {{ $s['active'] ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-400' }}">
                {{ $s['num'] }}
            </span>
            {{ $s['label'] }}
        </a>
        @if(!$loop->last)
        <svg class="w-4 h-4 text-gray-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
        @endif
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-gray-200">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <div>
            <h3 class="text-sm font-semibold text-gray-900">Daftar Kriteria</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $kriteria->count() }} kriteria terdaftar</p>
        </div>
        <a href="{{ route('kriteria.create') }}"
           class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Kriteria
        </a>
    </div>

    @if($kriteria->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 11l3 3L22 4"/>
                </svg>
            </div>
            <p class="text-sm text-gray-500 mb-1">Belum ada kriteria</p>
            <p class="text-xs text-gray-400 mb-4">Tambahkan minimal 2 kriteria untuk memulai AHP</p>
            <a href="{{ route('kriteria.create') }}" class="text-xs bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
                Tambah sekarang
            </a>
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Kode</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Nama Kriteria</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Tipe</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Keterangan</th>
                    <th class="text-right text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($kriteria as $k)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-mono text-xs font-semibold bg-gray-100 text-gray-600 px-2 py-1 rounded">{{ $k->kode }}</span>
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $k->nama }}</td>
                    <td class="px-6 py-4">
                        @if($k->tipe === 'benefit')
                            <span class="inline-flex items-center gap-1 text-xs font-medium bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-primary-500 rounded-full"></span> benefit ↑
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> cost ↓
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-xs">{{ $k->keterangan ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/kriteria/{{ $k->id }}/edit"
                               class="text-xs font-medium text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="/kriteria/{{ $k->id }}"
                                  onsubmit="return confirm('Hapus kriteria {{ $k->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-xs font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection