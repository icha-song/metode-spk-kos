@extends('layouts.app')
@section('title', 'Data Kos — SPK Pemilihan Kos')
@section('page-title', 'Data Kos')
@section('page-subtitle', 'Kelola alternatif kos beserta nilai setiap kriteria')

@section('topbar-actions')
<a href="{{ route('ahp.pairwise') }}"
   class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
    Lanjut ke Pairwise
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
</a>
@endsection

@section('content')

{{-- STEP BAR --}}
<div class="flex items-center gap-2 mb-8">
    @php $steps = [
        ['num'=>1,'label'=>'Kriteria', 'route'=>'kriteria.index',  'active'=>false,'done'=>true],
        ['num'=>2,'label'=>'Data Kos', 'route'=>'alternatif.index','active'=>true, 'done'=>false],
        ['num'=>3,'label'=>'Pairwise', 'route'=>'ahp.pairwise',    'active'=>false,'done'=>false],
        ['num'=>4,'label'=>'Hasil',    'route'=>'ahp.hasil',       'active'=>false,'done'=>false],
    ]; @endphp
    @foreach($steps as $s)
        <a href="{{ route($s['route']) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                  {{ $s['active'] ? 'bg-primary-600 text-white' : ($s['done'] ? 'bg-primary-50 text-primary-700 border border-primary-200' : 'bg-white border border-gray-200 text-gray-500 hover:text-gray-700') }}">
            <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold
                         {{ $s['active'] ? 'bg-white/20 text-white' : ($s['done'] ? 'bg-primary-200 text-primary-700' : 'bg-gray-100 text-gray-400') }}">
                {{ $s['done'] ? '✓' : $s['num'] }}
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

@if($kriteria->isEmpty())
<div class="mb-5 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-700 text-sm px-4 py-3 rounded-xl">
    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    Belum ada kriteria. <a href="{{ route('kriteria.create') }}" class="font-semibold underline ml-1">Tambah kriteria</a> terlebih dahulu.
</div>
@endif

<div class="bg-white rounded-2xl border border-gray-200">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <div>
            <h3 class="text-sm font-semibold text-gray-900">Daftar Alternatif Kos</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $alternatif->count() }} kos terdaftar</p>
        </div>
        <a href="{{ route('alternatif.create') }}"
           class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Kos
        </a>
    </div>

    @if($alternatif->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </div>
            <p class="text-sm text-gray-500 mb-1">Belum ada data kos</p>
            <p class="text-xs text-gray-400 mb-4">Tambahkan minimal 2 alternatif kos</p>
            <a href="{{ route('alternatif.create') }}" class="text-xs bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
                Tambah sekarang
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Kode</th>
                        <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Nama Kos</th>
                        <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Alamat</th>
                        @foreach($kriteria as $k)
                            <th class="text-center text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-3 whitespace-nowrap">
                                <div>{{ $k->kode }}</div>
                                <span class="normal-case font-normal text-gray-300">{{ $k->tipe }}</span>
                            </th>
                        @endforeach
                        <th class="text-right text-xs font-semibold text-gray-400 uppercase tracking-wider px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($alternatif as $alt)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-semibold bg-gray-100 text-gray-600 px-2 py-1 rounded">{{ $alt->kode }}</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 whitespace-nowrap">{{ $alt->nama }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs max-w-[160px] truncate">{{ $alt->alamat ?? '—' }}</td>
                        @foreach($kriteria as $k)
                            <td class="px-4 py-4 text-center font-mono text-xs text-gray-600">
                                {{ number_format($alt->getNilai($k->id) ?? 0, 2) }}
                            </td>
                        @endforeach
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/alternatif/{{ $alt->id }}/edit"
                                   class="text-xs font-medium text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="/alternatif/{{ $alt->id }}"
                                      onsubmit="return confirm('Hapus kos {{ $alt->nama }}?')">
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
        </div>
    @endif
</div>
@endsection