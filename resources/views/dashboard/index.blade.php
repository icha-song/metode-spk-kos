@extends('layouts.app')
@section('title', 'Dashboard — SPK Pemilihan Kos')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem pendukung keputusan pemilihan kos')

@section('content')

{{-- STAT CARDS --}}
<div class="grid grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Kriteria</span>
            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-gray-900 font-mono mb-1">{{ $jumlahKriteria }}</div>
        <div class="text-xs text-gray-400">kriteria terdaftar</div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Kos</span>
            <div class="w-8 h-8 bg-violet-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-gray-900 font-mono mb-1">{{ $jumlahAlternatif }}</div>
        <div class="text-xs text-gray-400">alternatif kos</div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Pairwise</span>
            <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 3v18"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-gray-900 font-mono mb-1">{{ $jumlahPairwise }}</div>
        <div class="text-xs text-gray-400">dari {{ $totalPairwise }} perbandingan</div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Konsistensi</span>
            <div class="w-8 h-8 {{ $crStatus === 'konsisten' ? 'bg-primary-50' : ($crStatus === 'tidak_konsisten' ? 'bg-red-50' : 'bg-gray-50') }} rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 {{ $crStatus === 'konsisten' ? 'text-primary-500' : ($crStatus === 'tidak_konsisten' ? 'text-red-500' : 'text-gray-300') }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="9 11 12 14 22 4"/>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold font-mono mb-1 {{ $crStatus === 'konsisten' ? 'text-primary-600' : ($crStatus === 'tidak_konsisten' ? 'text-red-500' : 'text-gray-300') }}">
            {{ $cr !== null ? number_format($cr, 3) : '—' }}
        </div>
        <div class="text-xs {{ $crStatus === 'konsisten' ? 'text-primary-500' : ($crStatus === 'tidak_konsisten' ? 'text-red-400' : 'text-gray-400') }}">
            {{ $crStatus === 'konsisten' ? '✓ Konsisten (CR ≤ 0.1)' : ($crStatus === 'tidak_konsisten' ? '✗ Tidak konsisten' : 'Belum dihitung') }}
        </div>
    </div>

</div>

<div class="grid grid-cols-3 gap-5">

    {{-- ALUR PENGERJAAN --}}
    <div class="col-span-1 bg-white rounded-2xl border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-5">Alur Pengerjaan</h3>
        <div class="space-y-1">
            @php
                $steps = [
                    ['label' => 'Tambah Kriteria',    'route' => 'kriteria.index',    'done' => $jumlahKriteria > 0,  'num' => 1],
                    ['label' => 'Tambah Data Kos',    'route' => 'alternatif.index',  'done' => $jumlahAlternatif > 0,'num' => 2],
                    ['label' => 'Isi Pairwise',       'route' => 'ahp.pairwise',      'done' => $pairwiseLengkap,     'num' => 3],
                    ['label' => 'Lihat Hasil Ranking','route' => 'ahp.hasil',         'done' => $adaHasil,            'num' => 4],
                ];
            @endphp
            @foreach($steps as $i => $step)
            <a href="{{ route($step['route']) }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                    {{ $step['done'] ? 'bg-primary-100 text-primary-700' : 'bg-gray-100 text-gray-400' }}">
                    {{ $step['done'] ? '✓' : $step['num'] }}
                </div>
                <span class="text-sm {{ $step['done'] ? 'text-gray-900 font-medium' : 'text-gray-500' }}">
                    {{ $step['label'] }}
                </span>
                <svg class="w-3.5 h-3.5 text-gray-300 ml-auto group-hover:text-gray-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>

    {{-- RANKING TERKINI --}}
    <div class="col-span-2 bg-white rounded-2xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-semibold text-gray-900">Ranking Terkini</h3>
            <a href="{{ route('ahp.hasil') }}" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Lihat detail →</a>
        </div>

        @if($ranking->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-400 mb-3">Belum ada hasil perhitungan AHP</p>
                <a href="{{ route('ahp.pairwise') }}" class="text-xs bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                    Mulai Pairwise
                </a>
            </div>
        @else
            <div class="space-y-3">
                @php $medals = ['🥇','🥈','🥉']; $maxSkor = $ranking->first()->skor; @endphp
                @foreach($ranking as $item)
                @php $pct = $maxSkor > 0 ? ($item->skor / $maxSkor * 100) : 0; @endphp
                <div class="flex items-center gap-4 p-3 rounded-xl {{ $loop->first ? 'bg-primary-50 border border-primary-100' : 'hover:bg-gray-50' }} transition-colors">
                    <span class="text-xl w-8 text-center flex-shrink-0">{{ $medals[$loop->index] ?? '#'.($loop->index+1) }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-sm font-semibold text-gray-900 truncate">{{ $item->alternatif->nama }}</span>
                            <span class="text-sm font-bold font-mono text-gray-700 ml-3">{{ number_format($item->skor, 4) }}</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $loop->first ? 'bg-primary-500' : 'bg-gray-300' }} transition-all"
                                 style="width: {{ number_format($pct, 1) }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

{{-- BOBOT KRITERIA --}}
@if($bobotKriteria->isNotEmpty())
<div class="mt-5 bg-white rounded-2xl border border-gray-200 p-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-sm font-semibold text-gray-900">Bobot Prioritas Kriteria</h3>
        <span class="text-xs text-gray-400">Hasil pairwise comparison</span>
    </div>
    <div class="grid grid-cols-2 gap-4">
        @foreach($bobotKriteria as $bk)
        <div class="flex items-center gap-3">
            <span class="text-sm font-medium text-gray-700 w-36 flex-shrink-0 truncate">{{ $bk->kriteria->nama }}</span>
            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-primary-400 rounded-full" style="width: {{ number_format($bk->bobot * 100, 1) }}%"></div>
            </div>
            <span class="text-xs font-mono text-gray-500 w-10 text-right">{{ number_format($bk->bobot * 100, 1) }}%</span>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection