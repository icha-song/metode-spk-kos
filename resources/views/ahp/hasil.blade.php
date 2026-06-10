@extends('layouts.app')
@section('title', 'Hasil AHP — SPK Pemilihan Kos')
@section('page-title', 'Hasil Analisis AHP')
@section('page-subtitle', 'Ranking kos berdasarkan metode Analytic Hierarchy Process')

@section('topbar-actions')
<button onclick="window.print()"
    class="flex items-center gap-2 text-xs bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 px-3 py-2 rounded-lg transition-colors font-medium">
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <polyline points="6 9 6 2 18 2 18 9"/>
        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="8"/>
    </svg>
    Cetak
</button>
<a href="{{ route('ahp.pairwise') }}"
   class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
    Hitung Ulang
</a>
@endsection

@section('content')

{{-- STEP BAR --}}
<div class="flex items-center gap-2 mb-8">
    @php $steps = [
        ['num'=>1,'label'=>'Kriteria','route'=>'kriteria.index',  'active'=>false,'done'=>true],
        ['num'=>2,'label'=>'Data Kos','route'=>'alternatif.index','active'=>false,'done'=>true],
        ['num'=>3,'label'=>'Pairwise','route'=>'ahp.pairwise',    'active'=>false,'done'=>true],
        ['num'=>4,'label'=>'Hasil',   'route'=>'ahp.hasil',       'active'=>true, 'done'=>false],
    ]; @endphp
    @foreach($steps as $s)
        <a href="{{ route($s['route']) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                  {{ $s['active'] ? 'bg-primary-600 text-white' : ($s['done'] ? 'bg-primary-50 text-primary-700 border border-primary-200' : 'bg-white border border-gray-200 text-gray-500') }}">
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

{{-- KONSISTENSI ALERT --}}
@if($consistency['is_consistent'])
<div class="mb-5 flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-700 text-sm px-4 py-3 rounded-xl">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
    </svg>
    Penilaian <strong>konsisten</strong> — CR = {{ number_format($consistency['cr'], 4) }} ≤ 0.1. Hasil ranking dapat dipercaya.
</div>
@else
<div class="mb-5 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-700 text-sm px-4 py-3 rounded-xl">
    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    Penilaian <strong>tidak konsisten</strong> — CR = {{ number_format($consistency['cr'], 4) }} > 0.1.
    <a href="{{ route('ahp.pairwise') }}" class="font-semibold underline ml-1">Perbaiki pairwise →</a>
</div>
@endif

{{-- METRIC CARDS --}}
<div class="grid grid-cols-4 gap-4 mb-5">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Kriteria</div>
        <div class="text-3xl font-bold font-mono text-gray-900">{{ $kriteria->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Alternatif</div>
        <div class="text-3xl font-bold font-mono text-gray-900">{{ $alternatif->count() }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">λmax</div>
        <div class="text-3xl font-bold font-mono text-gray-900">{{ number_format($consistency['lambda_max'], 3) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center {{ $consistency['is_consistent'] ? 'bg-primary-50 border-primary-200' : 'bg-red-50 border-red-200' }}">
        <div class="text-xs font-semibold {{ $consistency['is_consistent'] ? 'text-primary-500' : 'text-red-400' }} uppercase tracking-widest mb-2">CR</div>
        <div class="text-3xl font-bold font-mono {{ $consistency['is_consistent'] ? 'text-primary-600' : 'text-red-500' }}">{{ number_format($consistency['cr'], 4) }}</div>
        <div class="text-xs mt-1 {{ $consistency['is_consistent'] ? 'text-primary-500' : 'text-red-400' }}">
            {{ $consistency['is_consistent'] ? '✓ Konsisten' : '✗ Tidak konsisten' }}
        </div>
    </div>
</div>

<div class="grid grid-cols-3 gap-5 mb-5">

    {{-- RANKING --}}
    <div class="col-span-2 bg-white rounded-2xl border border-gray-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">🏆 Ranking Kos Terbaik</h3>
            <span class="text-xs text-gray-400">Skor = Σ (nilai ternormalisasi × bobot)</span>
        </div>
        <div class="p-5 space-y-3">
            @php $medals=['🥇','🥈','🥉']; $maxSkor=$ranking[0]['skor']; @endphp
            @foreach($ranking as $item)
            @php
                $rank=$item['ranking'];
                $pct=$maxSkor>0?($item['skor']/$maxSkor*100):0;
                $isFirst=$rank===1;
            @endphp
            <div class="flex items-center gap-4 p-4 rounded-xl {{ $isFirst ? 'bg-amber-50 border border-amber-200' : 'bg-gray-50' }}">
                <span class="text-2xl w-8 flex-shrink-0 text-center">{{ $medals[$rank-1] ?? '#'.$rank }}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <span class="text-sm font-semibold text-gray-900">{{ $item['alternatif']->nama }}</span>
                            @if($item['alternatif']->alamat)
                                <span class="text-xs text-gray-400 ml-2">{{ $item['alternatif']->alamat }}</span>
                            @endif
                        </div>
                        <span class="text-base font-bold font-mono {{ $isFirst ? 'text-amber-700' : 'text-gray-600' }} ml-3 flex-shrink-0">
                            {{ number_format($item['skor'], 4) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 bg-white rounded-full overflow-hidden border border-gray-200">
                            <div class="h-full rounded-full {{ $isFirst ? 'bg-amber-400' : 'bg-gray-300' }}" style="width:{{ number_format($pct,1) }}%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-mono w-10 text-right">{{ number_format($pct,1) }}%</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- BOBOT KRITERIA --}}
    <div class="col-span-1 bg-white rounded-2xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Bobot Prioritas</h3>
            <p class="text-xs text-gray-400 mt-0.5">Total = {{ number_format(array_sum($weights), 4) }}</p>
        </div>
        <div class="p-5 space-y-4">
            @foreach($kriteria as $idx => $k)
            @php $w=$weights[$idx]??0; @endphp
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="text-xs font-medium text-gray-700 truncate">{{ $k->nama }}</span>
                        <span class="text-xs {{ $k->tipe==='benefit' ? 'text-primary-600 bg-primary-50' : 'text-amber-600 bg-amber-50' }} px-1.5 py-0.5 rounded-full flex-shrink-0">
                            {{ $k->tipe }}
                        </span>
                    </div>
                    <span class="text-xs font-mono font-semibold text-gray-600 flex-shrink-0 ml-2">{{ number_format($w*100, 1) }}%</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-primary-500 rounded-full" style="width:{{ number_format($w*100,1) }}%"></div>
                </div>
                <div class="text-xs text-gray-400 font-mono mt-0.5">{{ number_format($w, 4) }}</div>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- TABEL NORMALISASI KRITERIA --}}
<div class="bg-white rounded-2xl border border-gray-200 mb-5">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-900">Matriks Ternormalisasi & Bobot</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">Kriteria</th>
                    @foreach($kriteria as $k)
                        <th class="text-center text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-3">{{ $k->kode }}</th>
                    @endforeach
                    <th class="text-center text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-3">Jumlah Baris</th>
                    <th class="text-center text-xs font-semibold text-primary-600 uppercase tracking-wider px-4 py-3 bg-primary-50">Bobot</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($kriteria as $i => $ki)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-3 font-medium text-gray-700">
                        {{ $ki->nama }}
                        <span class="text-gray-400 font-normal">({{ $ki->kode }})</span>
                    </td>
                    @foreach($kriteria as $j => $kj)
                        <td class="px-4 py-3 text-center font-mono text-gray-600">{{ number_format($normalized[$i][$j], 4) }}</td>
                    @endforeach
                    <td class="px-4 py-3 text-center font-mono text-gray-600">{{ number_format(array_sum($normalized[$i]), 4) }}</td>
                    <td class="px-4 py-3 text-center font-mono font-bold text-primary-700 bg-primary-50">{{ number_format($weights[$i], 4) }}</td>
                </tr>
                @endforeach
                <tr class="bg-gray-50">
                    <td class="px-5 py-3 font-semibold text-gray-500 text-xs">Jumlah Kolom</td>
                    @foreach($kriteria as $j => $kj)
                        <td class="px-4 py-3 text-center font-mono font-semibold text-gray-500">
                            {{ number_format(array_sum(array_column($normalized, $j)), 4) }}
                        </td>
                    @endforeach
                    <td colspan="2" class="px-4 py-3 text-center text-xs text-gray-400">
                        Total bobot = {{ number_format(array_sum($weights), 4) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- TABEL NILAI TERNORMALISASI ALTERNATIF --}}
<div class="bg-white rounded-2xl border border-gray-200 mb-5">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-900">Nilai Ternormalisasi Alternatif</h3>
        <span class="text-xs text-gray-400">Benefit: v/max · Cost: min/v</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">Kos</th>
                    @foreach($kriteria as $idx => $k)
                        <th class="text-center text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-3 whitespace-nowrap">
                            {{ $k->nama }}
                            <div class="normal-case font-normal text-gray-300">w={{ number_format($weights[$idx], 3) }}</div>
                        </th>
                    @endforeach
                    <th class="text-center text-xs font-semibold text-primary-600 uppercase tracking-wider px-4 py-3 bg-primary-50">Skor</th>
                    <th class="text-center text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 py-3">Rank</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @php $medals=['🥇','🥈','🥉']; @endphp
                @foreach($ranking as $item)
                @php $kos=$item['alternatif']; $rank=$item['ranking']; @endphp
                <tr class="hover:bg-gray-50/50 transition-colors {{ $rank===1 ? 'bg-amber-50/30' : '' }}">
                    <td class="px-5 py-3 font-semibold text-gray-900">{{ $kos->nama }}</td>
                    @foreach($kriteria as $idx => $k)
                        <td class="px-4 py-3 text-center font-mono text-gray-600">
                            {{ number_format($normalized_alt[$kos->id][$k->id] ?? 0, 4) }}
                        </td>
                    @endforeach
                    <td class="px-4 py-3 text-center font-mono font-bold text-primary-700 bg-primary-50/50">{{ number_format($item['skor'], 4) }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-base">{{ $medals[$rank-1] ?? '' }}</span>
                        <span class="text-xs font-bold text-gray-500">#{{ $rank }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- UJI KONSISTENSI DETAIL --}}
<div class="grid grid-cols-2 gap-5 mb-5">

    <div class="bg-white rounded-2xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">WSV & Consistency Vector</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-400 px-5 py-3">Kriteria</th>
                        <th class="text-center text-xs font-semibold text-gray-400 px-4 py-3">Bobot (w)</th>
                        <th class="text-center text-xs font-semibold text-gray-400 px-4 py-3">WSV</th>
                        <th class="text-center text-xs font-semibold text-gray-400 px-4 py-3">CV = WSV/w</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($kriteria as $idx => $k)
                    <tr>
                        <td class="px-5 py-3 font-medium text-gray-700">{{ $k->nama }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-600">{{ number_format($weights[$idx], 4) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-600">{{ number_format($consistency['wsv'][$idx], 4) }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-600">{{ number_format($consistency['cv'][$idx], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900">Ringkasan Uji Konsistensi</h3>
        </div>
        <div class="p-5 space-y-0 divide-y divide-gray-50">
            @foreach([
                ['Jumlah Kriteria (n)', $kriteria->count(), false],
                ['λmax (rata-rata CV)', number_format($consistency['lambda_max'], 4), false],
                ['CI = (λmax − n) / (n − 1)', number_format($consistency['ci'], 4), false],
                ['RI (Saaty, n='.$kriteria->count().')', number_format($consistency['ri'], 2), false],
                ['CR = CI / RI', number_format($consistency['cr'], 4), true],
            ] as [$key, $val, $highlight])
            <div class="flex items-center justify-between py-3">
                <span class="text-xs text-gray-500">{{ $key }}</span>
                <span class="text-xs font-mono font-semibold
                    {{ $highlight ? ($consistency['is_consistent'] ? 'text-primary-600' : 'text-red-500') : 'text-gray-900' }}">
                    {{ $val }}
                    @if($highlight) {{ $consistency['is_consistent'] ? '✓' : '✗' }} @endif
                </span>
            </div>
            @endforeach
            <div class="flex items-center justify-between py-3">
                <span class="text-xs text-gray-500">Kesimpulan</span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                    {{ $consistency['is_consistent'] ? 'bg-primary-50 text-primary-700' : 'bg-red-50 text-red-600' }}">
                    {{ $consistency['is_consistent'] ? 'Konsisten (CR ≤ 0.1)' : 'Tidak Konsisten (CR > 0.1)' }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- REKOMENDASI --}}
<div class="bg-primary-600 rounded-2xl p-6 text-white">
    <div class="flex items-start gap-4">
        <div class="text-4xl flex-shrink-0">🏆</div>
        <div>
            <p class="text-xs font-semibold text-primary-200 uppercase tracking-widest mb-1">Rekomendasi Sistem</p>
            <p class="text-xl font-bold mb-2">{{ $ranking[0]['alternatif']->nama }}</p>
            <p class="text-sm text-primary-100 leading-relaxed">
                Berdasarkan analisis AHP dengan <strong>{{ $kriteria->count() }} kriteria</strong> dan
                <strong>{{ $alternatif->count() }} alternatif kos</strong>,
                <strong>{{ $ranking[0]['alternatif']->nama }}</strong> memperoleh skor tertinggi
                <strong class="font-mono">{{ number_format($ranking[0]['skor'], 4) }}</strong>
                dan direkomendasikan sebagai pilihan terbaik.
                @if($ranking[0]['alternatif']->alamat)
                    Beralamat di {{ $ranking[0]['alternatif']->alamat }}.
                @endif
            </p>
        </div>
    </div>
</div>

@endsection