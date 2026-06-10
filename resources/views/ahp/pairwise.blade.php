@extends('layouts.app')
@section('title', 'Pairwise Comparison — SPK Pemilihan Kos')
@section('page-title', 'Perbandingan Berpasangan')
@section('page-subtitle', 'Isi matriks pairwise menggunakan skala Saaty 1–9')

@section('topbar-actions')
<a href="{{ route('ahp.hasil') }}"
   class="flex items-center gap-2 text-xs bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition-colors font-medium">
    Lihat Hasil
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <polyline points="9 18 15 12 9 6"/>
    </svg>
</a>
@endsection

@section('content')

{{-- STEP BAR --}}
<div class="flex items-center gap-2 mb-8">
    @php $steps = [
        ['num'=>1,'label'=>'Kriteria','route'=>'kriteria.index',  'active'=>false,'done'=>true],
        ['num'=>2,'label'=>'Data Kos','route'=>'alternatif.index','active'=>false,'done'=>true],
        ['num'=>3,'label'=>'Pairwise','route'=>'ahp.pairwise',    'active'=>true, 'done'=>false],
        ['num'=>4,'label'=>'Hasil',   'route'=>'ahp.hasil',       'active'=>false,'done'=>false],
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

{{-- SESSION ALERTS --}}
@if(session('success'))
<div class="mb-5 flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-700 text-sm px-4 py-3 rounded-xl">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
    </svg>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-5 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl">
    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
    </svg>
    <div>
        <p class="font-semibold mb-1">Terdapat kesalahan:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
</div>
@endif

<div class="grid grid-cols-3 gap-5">

    {{-- KIRI: Skala + Form --}}
    <div class="col-span-2 space-y-5">

        {{-- Referensi Skala --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Referensi Skala Saaty</h3>
            <div class="grid grid-cols-5 gap-2">
                @foreach([['1','Sama penting'],['3','Sedikit lebih'],['5','Lebih penting'],['7','Sangat lebih'],['9','Mutlak lebih']] as [$num,$lbl])
                <div class="text-center bg-gray-50 rounded-xl p-3 border border-gray-100">
                    <div class="text-2xl font-bold font-mono text-primary-600 mb-1">{{ $num }}</div>
                    <div class="text-xs text-gray-500 leading-tight">{{ $lbl }}</div>
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-3">Nilai genap (2,4,6,8) = kompromi antar skala. Jika A vs B = 5 maka B vs A = 1/5 (otomatis).</p>
        </div>

        {{-- Matriks --}}
        <form method="POST" action="{{ route('ahp.savePairwise') }}" id="pairwiseForm">
            @csrf
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Matriks Perbandingan</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Isi sel putih (segitiga atas). Sel abu = diagonal/kebalikan otomatis.</p>
                    </div>
                    <button type="button" id="resetBtn"
                        class="text-xs font-medium text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors">
                        Reset ke 1
                    </button>
                </div>

                <div class="overflow-x-auto p-5">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-semibold text-gray-400 pb-3 pr-4 whitespace-nowrap">Kriteria</th>
                                @foreach($kriteria as $k)
                                <th class="text-center text-xs font-semibold text-gray-500 pb-3 px-2 whitespace-nowrap">{{ $k->nama }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $rowIdx => $row)
                            <tr>
                                <td class="text-xs font-semibold text-gray-700 pr-4 py-2 whitespace-nowrap">{{ $row['kriteria']->nama }}</td>
                                @foreach($row['cols'] as $col)
                                    @if($col['is_diag'])
                                        <td class="px-2 py-2 text-center">
                                            <div class="w-14 h-9 bg-gray-100 rounded-lg flex items-center justify-center font-mono text-sm text-gray-400 mx-auto">1</div>
                                        </td>
                                    @elseif($col['is_upper'])
                                        <td class="px-2 py-2 text-center">
                                            <div class="space-y-1">
                                                <input type="number"
                                                    name="matrix_{{ $col['i'] }}_{{ $col['j'] }}"
                                                    id="cell_{{ $col['i'] }}_{{ $col['j'] }}"
                                                    min="1" max="9" step="1"
                                                    value="{{ old('matrix_'.$col['i'].'_'.$col['j'], (int)$col['display'] ?: 1) }}"
                                                    data-i="{{ $col['i'] }}" data-j="{{ $col['j'] }}"
                                                    class="w-14 h-9 text-center font-mono text-sm border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition mx-auto block
                                                           [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                                <input type="range" min="1" max="9" step="1"
                                                    value="{{ old('matrix_'.$col['i'].'_'.$col['j'], 1) }}"
                                                    data-i="{{ $col['i'] }}" data-j="{{ $col['j'] }}"
                                                    class="w-14 accent-primary-600 cursor-pointer">
                                            </div>
                                        </td>
                                    @else
                                        <td class="px-2 py-2 text-center">
                                            <div class="w-14 h-9 bg-gray-50 border border-gray-100 rounded-lg flex items-center justify-center font-mono text-xs text-gray-400 mx-auto"
                                                 id="recip_{{ $col['i'] }}_{{ $col['j'] }}">{{ $col['display'] }}</div>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                    <span class="text-xs text-gray-400" id="validStatus">—</span>
                    <button type="submit"
                        class="flex items-center gap-2 text-sm font-medium bg-primary-600 text-white hover:bg-primary-700 px-5 py-2.5 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                        </svg>
                        Simpan & Hitung
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- KANAN: Live Preview --}}
    <div class="col-span-1 space-y-4">

        {{-- Metric CR --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Pratinjau Konsistensi</h3>
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <div class="text-xs text-gray-400 mb-1">λmax</div>
                    <div class="text-lg font-bold font-mono text-gray-900" id="prev-lambda">—</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <div class="text-xs text-gray-400 mb-1">CI</div>
                    <div class="text-lg font-bold font-mono text-gray-900" id="prev-ci">—</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <div class="text-xs text-gray-400 mb-1">RI (n={{ $n }})</div>
                    <div class="text-lg font-bold font-mono text-gray-900">{{ number_format($ri, 2) }}</div>
                </div>
                <div class="rounded-xl p-3 text-center" id="cr-box">
                    <div class="text-xs text-gray-400 mb-1">CR</div>
                    <div class="text-lg font-bold font-mono" id="prev-cr">—</div>
                    <div class="text-xs mt-1" id="prev-cr-status">—</div>
                </div>
            </div>
        </div>

        {{-- Bobot --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Bobot Sementara</h3>
            <div class="space-y-3" id="weightList">
                @foreach($kriteria as $k)
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-700 truncate max-w-[120px]">{{ $k->nama }}</span>
                        <span class="text-xs font-mono text-gray-500" id="wpct_{{ $loop->index }}">—</span>
                    </div>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-primary-500 rounded-full transition-all duration-300" id="wbar_{{ $loop->index }}" style="width:0%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
const n = {{ $n }};
const kriteriaNames = @json($kriteria->pluck('nama'));
const RI_TABLE = {1:0,2:0,3:0.58,4:0.90,5:1.12,6:1.24,7:1.32,8:1.41,9:1.45,10:1.49};
const scaleHints = {1:'Sama penting',2:'Kompromi',3:'Sedikit lebih penting',4:'Kompromi',5:'Lebih penting',6:'Kompromi',7:'Sangat lebih penting',8:'Kompromi',9:'Mutlak lebih penting'};

function getMatrix() {
    const m = Array.from({length:n},(_,i)=>Array.from({length:n},(_,j)=>i===j?1.0:0));
    for(let i=0;i<n;i++) for(let j=i+1;j<n;j++){
        const v=Math.min(9,Math.max(1,parseFloat(document.getElementById(`cell_${i}_${j}`)?.value)||1));
        m[i][j]=v; m[j][i]=1/v;
    }
    return m;
}

function calcAHP(matrix){
    const colSums=Array(n).fill(0);
    for(let j=0;j<n;j++) for(let i=0;i<n;i++) colSums[j]+=matrix[i][j];
    const norm=matrix.map(row=>row.map((v,j)=>colSums[j]?v/colSums[j]:0));
    const weights=norm.map(row=>row.reduce((a,b)=>a+b,0)/n);
    const wsv=Array(n).fill(0);
    for(let i=0;i<n;i++) for(let j=0;j<n;j++) wsv[i]+=matrix[i][j]*weights[j];
    const cv=wsv.map((v,i)=>weights[i]?v/weights[i]:0);
    const lambdaMax=cv.reduce((a,b)=>a+b,0)/n;
    const ci=n>1?(lambdaMax-n)/(n-1):0;
    const ri=RI_TABLE[n]||1.49;
    const cr=ri?ci/ri:0;
    return {weights,lambdaMax,ci,cr};
}

function updateReciprocals(){
    for(let i=0;i<n;i++) for(let j=i+1;j<n;j++){
        const v=Math.min(9,Math.max(1,Math.round(parseFloat(document.getElementById(`cell_${i}_${j}`)?.value)||1)));
        const el=document.getElementById(`recip_${j}_${i}`);
        if(el) el.textContent=v===1?'1':`1/${v}`;
    }
}

function updatePreview(){
    const matrix=getMatrix();
    const {weights,lambdaMax,ci,cr}=calcAHP(matrix);
    document.getElementById('prev-lambda').textContent=lambdaMax.toFixed(4);
    document.getElementById('prev-ci').textContent=ci.toFixed(4);
    const crEl=document.getElementById('prev-cr');
    const crStatus=document.getElementById('prev-cr-status');
    const crBox=document.getElementById('cr-box');
    crEl.textContent=cr.toFixed(4);
    if(cr<=0.1){
        crEl.className='text-lg font-bold font-mono text-primary-600';
        crStatus.textContent='✓ Konsisten';
        crStatus.className='text-xs mt-1 text-primary-500';
        crBox.className='rounded-xl p-3 text-center bg-primary-50';
    } else {
        crEl.className='text-lg font-bold font-mono text-red-500';
        crStatus.textContent='✗ Tidak konsisten';
        crStatus.className='text-xs mt-1 text-red-400';
        crBox.className='rounded-xl p-3 text-center bg-red-50';
    }
    weights.forEach((w,i)=>{
        const bar=document.getElementById(`wbar_${i}`);
        const pct=document.getElementById(`wpct_${i}`);
        if(bar) bar.style.width=(w*100).toFixed(1)+'%';
        if(pct) pct.textContent=(w*100).toFixed(1)+'%';
    });
    let allValid=true;
    for(let i=0;i<n;i++) for(let j=i+1;j<n;j++){
        const v=parseFloat(document.getElementById(`cell_${i}_${j}`)?.value);
        if(!v||v<1||v>9){allValid=false;break;}
    }
    const vs=document.getElementById('validStatus');
    vs.textContent=allValid?'✓ Semua input valid (1–9)':'⚠ Periksa nilai input — harus antara 1 dan 9';
    vs.className='text-xs '+(allValid?'text-primary-600':'text-amber-500');
}

function syncInput(i,j,val){
    const inp=document.getElementById(`cell_${i}_${j}`);
    const sl=document.querySelector(`input[type=range][data-i="${i}"][data-j="${j}"]`);
    if(inp) inp.value=val;
    if(sl) sl.value=val;
    updateReciprocals(); updatePreview();
}

document.querySelectorAll('.cell-input, input[type=number][data-i]').forEach(inp=>{
    inp.addEventListener('input',()=>{
        const v=Math.min(9,Math.max(1,Math.round(parseFloat(inp.value)||1)));
        syncInput(inp.dataset.i,inp.dataset.j,v);
    });
});

document.querySelectorAll('input[type=range][data-i]').forEach(sl=>{
    sl.addEventListener('input',()=>syncInput(sl.dataset.i,sl.dataset.j,sl.value));
});

document.getElementById('resetBtn').addEventListener('click',()=>{
    document.querySelectorAll('input[type=number][data-i]').forEach(i=>i.value=1);
    document.querySelectorAll('input[type=range][data-i]').forEach(s=>s.value=1);
    updateReciprocals(); updatePreview();
});

document.getElementById('pairwiseForm').addEventListener('submit',function(e){
    const {cr}=calcAHP(getMatrix());
    if(cr>0.1&&!confirm(`CR = ${cr.toFixed(4)} > 0.1\nPenilaian belum konsisten. Tetap simpan?`)) e.preventDefault();
});

updateReciprocals(); updatePreview();
</script>
@endpush