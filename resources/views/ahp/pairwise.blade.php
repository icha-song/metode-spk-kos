<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pairwise Comparison — SPK Pemilihan Kos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #F7F6F2;
            --surface:   #FFFFFF;
            --border:    #E4E2DA;
            --border-2:  #C8C5BB;
            --text-1:    #1A1916;
            --text-2:    #5C5A54;
            --text-3:    #9C9A94;
            --accent:    #2D6A4F;
            --accent-bg: #EAF4EE;
            --accent-bd: #A8D5B8;
            --warn:      #92400E;
            --warn-bg:   #FEF3C7;
            --warn-bd:   #FCD34D;
            --danger:    #991B1B;
            --danger-bg: #FEF2F2;
            --danger-bd: #FECACA;
            --mono:      'DM Mono', monospace;
            --sans:      'Plus Jakarta Sans', sans-serif;
            --radius:    10px;
            --radius-lg: 14px;
        }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text-1);
            min-height: 100vh;
            padding: 0 0 80px;
        }

        /* ── NAV ── */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            gap: 32px;
            height: 56px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-1);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-brand svg { color: var(--accent); }
        .nav-links { display: flex; gap: 4px; }
        .nav-link {
            font-size: 13px;
            color: var(--text-2);
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 6px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link:hover { background: var(--bg); color: var(--text-1); }
        .nav-link.active { background: var(--accent-bg); color: var(--accent); font-weight: 500; }

        /* ── LAYOUT ── */
        .container { max-width: 960px; margin: 0 auto; padding: 40px 24px 0; }

        .page-header { margin-bottom: 32px; }
        .page-header h1 { font-size: 24px; font-weight: 600; margin-bottom: 6px; }
        .page-header p  { font-size: 14px; color: var(--text-2); line-height: 1.6; }

        /* ── STEPS INDICATOR ── */
        .steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 36px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .step-item {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            font-size: 13px;
            color: var(--text-3);
            border-right: 1px solid var(--border);
            text-decoration: none;
        }
        .step-item:last-child { border-right: none; }
        .step-item.done { color: var(--text-2); }
        .step-item.active { color: var(--text-1); background: var(--accent-bg); font-weight: 500; }
        .step-num {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: var(--bg);
            border: 1px solid var(--border-2);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 600;
            flex-shrink: 0;
        }
        .step-item.done  .step-num { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .step-item.active .step-num { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* ── ALERTS ── */
        .alert {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
            border: 1px solid;
        }
        .alert-info    { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .alert-warning { background: var(--warn-bg);   border-color: var(--warn-bd);   color: var(--warn); }
        .alert-danger  { background: var(--danger-bg); border-color: var(--danger-bd); color: var(--danger); }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            margin-bottom: 20px;
        }
        .card-header {
            padding: 18px 24px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .card-title {
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-body { padding: 24px; }

        /* ── SKALA REFERENSI ── */
        .scale-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            margin-bottom: 0;
        }
        .scale-item {
            text-align: center;
            padding: 10px 8px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--bg);
        }
        .scale-num {
            font-family: var(--mono);
            font-size: 18px;
            font-weight: 500;
            color: var(--accent);
            display: block;
            margin-bottom: 4px;
        }
        .scale-label {
            font-size: 11px;
            color: var(--text-2);
            line-height: 1.4;
        }

        /* ── MATRIKS TABLE ── */
        .matrix-wrapper { overflow-x: auto; }
        .matrix-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 13px;
        }
        .matrix-table th {
            padding: 10px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            font-weight: 500;
            font-size: 12px;
            color: var(--text-2);
            white-space: nowrap;
        }
        .matrix-table th.corner {
            background: var(--bg);
            color: var(--text-3);
            font-size: 11px;
        }
        .matrix-table td {
            padding: 8px 10px;
            border: 1px solid var(--border);
            text-align: center;
            vertical-align: middle;
        }
        /* Diagonal */
        .matrix-table td.cell-diag {
            background: var(--bg);
            color: var(--text-3);
            font-family: var(--mono);
            font-size: 13px;
        }
        /* Sel bawah (nilai kebalikan, read-only) */
        .matrix-table td.cell-lower {
            background: #FAFAF8;
            color: var(--text-2);
            font-family: var(--mono);
            font-size: 12px;
        }
        /* Sel atas (input user) */
        .matrix-table td.cell-upper {
            background: var(--surface);
        }

        /* Input di dalam sel */
        .cell-input-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }
        .cell-input {
            width: 52px;
            height: 34px;
            text-align: center;
            font-family: var(--mono);
            font-size: 14px;
            font-weight: 500;
            border: 1px solid var(--border-2);
            border-radius: 6px;
            background: var(--bg);
            color: var(--text-1);
            transition: border-color 0.15s, background 0.15s;
            -moz-appearance: textfield;
        }
        .cell-input::-webkit-outer-spin-button,
        .cell-input::-webkit-inner-spin-button { -webkit-appearance: none; }
        .cell-input:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--accent-bg);
        }
        .cell-input.invalid {
            border-color: var(--danger);
            background: var(--danger-bg);
        }

        /* Slider di bawah input */
        .cell-slider {
            display: block;
            width: 100%;
            margin-top: 4px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        /* Label perbandingan antar baris */
        .row-label {
            font-weight: 500;
            font-size: 13px;
            text-align: left !important;
            padding-left: 16px !important;
            white-space: nowrap;
            background: var(--bg);
        }

        /* ── COMPARISON HELPER ── */
        .compare-hint {
            font-size: 11px;
            color: var(--text-3);
            margin-top: 6px;
            text-align: center;
        }

        /* ── TOMBOL ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius);
            font-family: var(--sans);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid;
            transition: all 0.15s;
            text-decoration: none;
        }
        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .btn-primary:hover { background: #245A42; border-color: #245A42; }
        .btn-outline {
            background: var(--surface);
            border-color: var(--border-2);
            color: var(--text-1);
        }
        .btn-outline:hover { background: var(--bg); }
        .btn-reset {
            background: none;
            border-color: var(--border);
            color: var(--text-2);
            font-size: 13px;
            padding: 7px 14px;
        }
        .btn-reset:hover { border-color: var(--border-2); color: var(--text-1); }

        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            margin-top: 8px;
        }
        .action-left  { display: flex; gap: 8px; align-items: center; }
        .action-right { display: flex; gap: 10px; align-items: center; }

        /* ── LIVE PREVIEW ── */
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 10px;
        }
        .preview-item {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 14px;
        }
        .preview-label { font-size: 11px; color: var(--text-3); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
        .preview-val   { font-size: 18px; font-weight: 600; font-family: var(--mono); color: var(--text-1); }
        .preview-sub   { font-size: 12px; color: var(--text-2); margin-top: 2px; }
        .text-green { color: var(--accent); }
        .text-red   { color: var(--danger); }

        /* ── BOBOT PREVIEW ── */
        .weight-list { display: flex; flex-direction: column; gap: 10px; }
        .weight-row  { display: flex; align-items: center; gap: 12px; }
        .weight-name { font-size: 13px; font-weight: 500; flex: 0 0 130px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .weight-bar-wrap { flex: 1; height: 8px; background: var(--bg); border-radius: 99px; overflow: hidden; border: 1px solid var(--border); }
        .weight-bar  { height: 100%; background: var(--accent); border-radius: 99px; transition: width 0.3s; }
        .weight-pct  { font-size: 13px; font-family: var(--mono); color: var(--text-2); min-width: 44px; text-align: right; }

        /* ── RECIPROCAL LABEL ── */
        .recip-val {
            font-family: var(--mono);
            font-size: 13px;
            color: var(--text-2);
        }

        /* ── ERROR MSG ── */
        .field-error { font-size: 11px; color: var(--danger); margin-top: 4px; }

        @media (max-width: 640px) {
            .scale-grid { grid-template-columns: repeat(3, 1fr); }
            .steps { display: none; }
            nav { padding: 0 16px; }
            .container { padding: 24px 16px 0; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav>
    <a href="/" class="nav-brand">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        SPK Pemilihan Kos
    </a>
    <div class="nav-links">
        <a href="{{ route('kriteria.index') }}"    class="nav-link">Kriteria</a>
        <a href="{{ route('alternatif.index') }}"  class="nav-link">Data Kos</a>
        <a href="{{ route('ahp.pairwise') }}"      class="nav-link active">Pairwise</a>
        <a href="{{ route('ahp.hasil') }}"         class="nav-link">Hasil</a>
    </div>
</nav>

<div class="container">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h1>Perbandingan Berpasangan</h1>
        <p>Bandingkan setiap pasang kriteria menggunakan skala Saaty (1–9). Nilai kebalikan otomatis dihitung.</p>
    </div>

    {{-- STEP INDICATOR --}}
    <div class="steps">
        <a href="{{ route('kriteria.index') }}" class="step-item done">
            <span class="step-num">✓</span> Kriteria
        </a>
        <a href="{{ route('alternatif.index') }}" class="step-item done">
            <span class="step-num">✓</span> Data Kos
        </a>
        <span class="step-item active">
            <span class="step-num">3</span> Pairwise
        </span>
        <a href="{{ route('ahp.hasil') }}" class="step-item">
            <span class="step-num">4</span> Hasil
        </a>
    </div>

    {{-- SESSION ALERT --}}
    @if(session('success'))
        <div class="alert alert-info">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <strong>Terdapat kesalahan input:</strong>
                <ul style="margin-top:6px; padding-left:16px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- INFO --}}
    <div class="alert alert-info">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
        </svg>
        <div>
            Isi nilai pada sel <strong>berwarna putih</strong> (segitiga atas). Sel abu-abu adalah diagonal (nilai = 1) dan nilai kebalikan otomatis dihitung. Setelah selesai, klik <strong>Simpan & Hitung</strong>.
        </div>
    </div>

    {{-- SKALA REFERENSI --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                Referensi Skala Saaty
            </div>
        </div>
        <div class="card-body">
            <div class="scale-grid">
                @foreach([
                    ['1', 'Sama penting'],
                    ['3', 'Sedikit lebih penting'],
                    ['5', 'Lebih penting'],
                    ['7', 'Sangat lebih penting'],
                    ['9', 'Mutlak lebih penting'],
                ] as [$num, $label])
                <div class="scale-item">
                    <span class="scale-num">{{ $num }}</span>
                    <span class="scale-label">{{ $label }}</span>
                </div>
                @endforeach
            </div>
            <p style="font-size:12px; color:var(--text-3); margin-top:12px;">
                Nilai genap (2, 4, 6, 8) adalah kompromi antara dua skala di atas.
                Jika A lebih penting dari B = 5, maka B terhadap A = 1/5 (otomatis).
            </p>
        </div>
    </div>

    {{-- FORM MATRIKS --}}
    <form method="POST" action="{{ route('ahp.savePairwise') }}" id="pairwiseForm">
        @csrf

        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/>
                    </svg>
                    Matriks Perbandingan Berpasangan
                    <span style="font-size:12px; font-weight:400; color:var(--text-3);">({{ $n }} × {{ $n }})</span>
                </div>
                <button type="button" class="btn btn-reset" id="resetBtn">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.7"/>
                    </svg>
                    Reset ke 1
                </button>
            </div>
            <div class="card-body">
                <div class="matrix-wrapper">
                    <table class="matrix-table" id="matrixTable">
                        <thead>
                            <tr>
                                <th class="corner">Kriteria</th>
                                @foreach($kriteria as $k)
                                    <th>{{ $k->nama }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $rowIdx => $row)
                            <tr>
                                <td class="row-label">{{ $row['kriteria']->nama }}</td>

                                @foreach($row['cols'] as $col)
                                    @if($col['is_diag'])
                                        {{-- Diagonal --}}
                                        <td class="cell-diag">1</td>

                                    @elseif($col['is_upper'])
                                        {{-- Sel input (segitiga atas) --}}
                                        <td class="cell-upper">
                                            <div class="cell-input-wrap">
                                                <input
                                                    type="number"
                                                    name="matrix_{{ $col['i'] }}_{{ $col['j'] }}"
                                                    id="cell_{{ $col['i'] }}_{{ $col['j'] }}"
                                                    class="cell-input @error('matrix_'.$col['i'].'_'.$col['j']) invalid @enderror"
                                                    min="1" max="9" step="1"
                                                    value="{{ old('matrix_'.$col['i'].'_'.$col['j'], $col['display'] === '1' ? 1 : $col['display']) }}"
                                                    data-i="{{ $col['i'] }}"
                                                    data-j="{{ $col['j'] }}"
                                                >
                                            </div>
                                            <input
                                                type="range"
                                                class="cell-slider"
                                                min="1" max="9" step="1"
                                                value="{{ old('matrix_'.$col['i'].'_'.$col['j'], 1) }}"
                                                data-i="{{ $col['i'] }}"
                                                data-j="{{ $col['j'] }}"
                                            >
                                            <div class="compare-hint" id="hint_{{ $col['i'] }}_{{ $col['j'] }}">—</div>
                                        </td>

                                    @else
                                        {{-- Nilai kebalikan (read-only) --}}
                                        <td class="cell-lower">
                                            <span class="recip-val" id="recip_{{ $col['i'] }}_{{ $col['j'] }}">
                                                {{ $col['display'] }}
                                            </span>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- LIVE PREVIEW: BOBOT SEMENTARA --}}
        <div class="card" id="previewCard">
            <div class="card-header">
                <div class="card-title">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                    Pratinjau Bobot Sementara
                    <span style="font-size:12px; font-weight:400; color:var(--text-3);">diperbarui otomatis</span>
                </div>
            </div>
            <div class="card-body">
                <div class="preview-grid" style="margin-bottom:20px;">
                    <div class="preview-item">
                        <div class="preview-label">λmax</div>
                        <div class="preview-val" id="prev-lambda">—</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">CI</div>
                        <div class="preview-val" id="prev-ci">—</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">RI (n={{ $n }})</div>
                        <div class="preview-val">{{ number_format($ri, 2) }}</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">CR</div>
                        <div class="preview-val" id="prev-cr">—</div>
                        <div class="preview-sub" id="prev-cr-status">—</div>
                    </div>
                </div>
                <div class="weight-list" id="weightList">
                    @foreach($kriteria as $k)
                    <div class="weight-row">
                        <span class="weight-name">{{ $k->nama }}</span>
                        <div class="weight-bar-wrap">
                            <div class="weight-bar" id="wbar_{{ $loop->index }}" style="width:0%"></div>
                        </div>
                        <span class="weight-pct" id="wpct_{{ $loop->index }}">—</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ACTION BAR --}}
        <div class="action-bar">
            <div class="action-left">
                <a href="{{ route('alternatif.index') }}" class="btn btn-outline">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                    </svg>
                    Kembali
                </a>
                <span style="font-size:13px; color:var(--text-3);" id="validStatus">Semua input valid</span>
            </div>
            <div class="action-right">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Simpan & Hitung
                </button>
            </div>
        </div>

    </form>

</div>

<script>
// Data kriteria dari blade
const kriteriaNames = @json($kriteria->pluck('nama'));
const n = {{ $n }};
const RI_TABLE = {1:0,2:0,3:0.58,4:0.90,5:1.12,6:1.24,7:1.32,8:1.41,9:1.45,10:1.49};

const scaleHints = {
    1: 'Sama penting',
    2: 'Kompromi (sama – sedikit)',
    3: 'Sedikit lebih penting',
    4: 'Kompromi (sedikit – lebih)',
    5: 'Lebih penting',
    6: 'Kompromi (lebih – sangat)',
    7: 'Sangat lebih penting',
    8: 'Kompromi (sangat – mutlak)',
    9: 'Mutlak lebih penting',
};

// Bangun matriks dari input
function getMatrix() {
    const m = Array.from({length: n}, (_, i) =>
        Array.from({length: n}, (_, j) => i === j ? 1.0 : 0)
    );
    for (let i = 0; i < n; i++) {
        for (let j = i + 1; j < n; j++) {
            const el = document.getElementById(`cell_${i}_${j}`);
            const v = parseFloat(el?.value) || 1;
            const val = Math.min(9, Math.max(1, v));
            m[i][j] = val;
            m[j][i] = 1 / val;
        }
    }
    return m;
}

// Hitung bobot AHP
function calcAHP(matrix) {
    // Normalisasi
    const colSums = Array(n).fill(0);
    for (let j = 0; j < n; j++)
        for (let i = 0; i < n; i++)
            colSums[j] += matrix[i][j];

    const norm = matrix.map(row => row.map((v, j) => colSums[j] ? v / colSums[j] : 0));
    const weights = norm.map(row => row.reduce((a, b) => a + b, 0) / n);

    // Consistency
    const wsv = Array(n).fill(0);
    for (let i = 0; i < n; i++)
        for (let j = 0; j < n; j++)
            wsv[i] += matrix[i][j] * weights[j];

    const cv = wsv.map((v, i) => weights[i] ? v / weights[i] : 0);
    const lambdaMax = cv.reduce((a, b) => a + b, 0) / n;
    const ci = n > 1 ? (lambdaMax - n) / (n - 1) : 0;
    const ri = RI_TABLE[n] || 1.49;
    const cr = ri ? ci / ri : 0;

    return { weights, lambdaMax, ci, ri, cr };
}

// Update reciprocal cells
function updateReciprocals() {
    for (let i = 0; i < n; i++) {
        for (let j = i + 1; j < n; j++) {
            const inp = document.getElementById(`cell_${i}_${j}`);
            const v = parseFloat(inp?.value) || 1;
            const val = Math.min(9, Math.max(1, v));
            const recipEl = document.getElementById(`recip_${j}_${i}`);
            if (recipEl) {
                if (val === 1) {
                    recipEl.textContent = '1';
                } else {
                    recipEl.textContent = `1/${val}`;
                }
            }
        }
    }
}

// Update hints
function updateHints() {
    for (let i = 0; i < n; i++) {
        for (let j = i + 1; j < n; j++) {
            const inp = document.getElementById(`cell_${i}_${j}`);
            const v = Math.round(parseFloat(inp?.value) || 1);
            const hintEl = document.getElementById(`hint_${i}_${j}`);
            if (hintEl) {
                if (v === 1) {
                    hintEl.textContent = `${kriteriaNames[i]} = ${kriteriaNames[j]}`;
                } else {
                    hintEl.textContent = `${kriteriaNames[i]} → ${kriteriaNames[j]}: ${scaleHints[v] || ''}`;
                }
            }
        }
    }
}

// Update preview panel
function updatePreview() {
    const matrix = getMatrix();
    const { weights, lambdaMax, ci, cr } = calcAHP(matrix);

    document.getElementById('prev-lambda').textContent = lambdaMax.toFixed(4);
    document.getElementById('prev-ci').textContent     = ci.toFixed(4);

    const crEl     = document.getElementById('prev-cr');
    const crStatus = document.getElementById('prev-cr-status');
    crEl.textContent = cr.toFixed(4);

    if (cr <= 0.1) {
        crEl.className     = 'preview-val text-green';
        crStatus.textContent  = '✓ Konsisten (CR ≤ 0.1)';
        crStatus.style.color  = 'var(--accent)';
    } else {
        crEl.className     = 'preview-val text-red';
        crStatus.textContent  = '✗ Tidak konsisten (CR > 0.1)';
        crStatus.style.color  = 'var(--danger)';
    }

    // Bobot bars
    weights.forEach((w, i) => {
        const bar = document.getElementById(`wbar_${i}`);
        const pct = document.getElementById(`wpct_${i}`);
        if (bar) bar.style.width = (w * 100).toFixed(1) + '%';
        if (pct) pct.textContent = (w * 100).toFixed(1) + '%';
    });

    // Status valid
    const validEl = document.getElementById('validStatus');
    let allValid = true;
    for (let i = 0; i < n; i++) {
        for (let j = i + 1; j < n; j++) {
            const v = parseFloat(document.getElementById(`cell_${i}_${j}`)?.value);
            if (!v || v < 1 || v > 9) { allValid = false; break; }
        }
    }
    validEl.textContent = allValid ? '✓ Semua input valid' : '⚠ Periksa nilai input (harus 1–9)';
    validEl.style.color = allValid ? 'var(--accent)' : 'var(--warn)';
}

// Sync slider ↔ input
function syncInput(i, j, val) {
    const input  = document.getElementById(`cell_${i}_${j}`);
    const slider = document.querySelector(`input[type=range][data-i="${i}"][data-j="${j}"]`);
    if (input)  input.value  = val;
    if (slider) slider.value = val;
    updateReciprocals();
    updateHints();
    updatePreview();
}

// Event listeners
document.querySelectorAll('.cell-input').forEach(inp => {
    inp.addEventListener('input', () => {
        const i = inp.dataset.i, j = inp.dataset.j;
        const v = Math.min(9, Math.max(1, Math.round(parseFloat(inp.value) || 1)));
        syncInput(i, j, v);
        inp.classList.toggle('invalid', v < 1 || v > 9 || isNaN(v));
    });
});

document.querySelectorAll('.cell-slider').forEach(sl => {
    sl.addEventListener('input', () => {
        syncInput(sl.dataset.i, sl.dataset.j, sl.value);
    });
});

// Reset button
document.getElementById('resetBtn').addEventListener('click', () => {
    document.querySelectorAll('.cell-input').forEach(inp => inp.value = 1);
    document.querySelectorAll('.cell-slider').forEach(sl => sl.value = 1);
    updateReciprocals();
    updateHints();
    updatePreview();
});

// Form submit: validasi CR
document.getElementById('pairwiseForm').addEventListener('submit', function(e) {
    const matrix = getMatrix();
    const { cr }  = calcAHP(matrix);

    if (cr > 0.1) {
        const proceed = confirm(
            `CR = ${cr.toFixed(4)} > 0.1\n\nPenilaian belum konsisten. ` +
            `Hasil AHP mungkin tidak akurat.\n\nTetap simpan?`
        );
        if (!proceed) e.preventDefault();
    }
});

// Init saat halaman load
updateReciprocals();
updateHints();
updatePreview();
</script>

</body>
</html>