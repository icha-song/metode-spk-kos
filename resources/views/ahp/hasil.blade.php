<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil AHP — SPK Pemilihan Kos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #F7F6F2;
            --surface:    #FFFFFF;
            --border:     #E4E2DA;
            --border-2:   #C8C5BB;
            --text-1:     #1A1916;
            --text-2:     #5C5A54;
            --text-3:     #9C9A94;
            --accent:     #2D6A4F;
            --accent-bg:  #EAF4EE;
            --accent-bd:  #A8D5B8;
            --warn:       #92400E;
            --warn-bg:    #FEF3C7;
            --warn-bd:    #FCD34D;
            --danger:     #991B1B;
            --danger-bg:  #FEF2F2;
            --danger-bd:  #FECACA;
            --gold:       #B45309;
            --gold-bg:    #FFFBEB;
            --gold-bd:    #FDE68A;
            --silver:     #4B5563;
            --silver-bg:  #F3F4F6;
            --bronze:     #7C4E1E;
            --bronze-bg:  #FDF4EC;
            --mono:       'DM Mono', monospace;
            --sans:       'Plus Jakarta Sans', sans-serif;
            --radius:     10px;
            --radius-lg:  14px;
        }

        body { font-family: var(--sans); background: var(--bg); color: var(--text-1); min-height: 100vh; padding-bottom: 80px; }

        /* ── NAV ── */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex; align-items: center; gap: 32px;
            height: 56px; position: sticky; top: 0; z-index: 100;
        }
        .nav-brand { font-size: 15px; font-weight: 600; color: var(--text-1); text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .nav-brand svg { color: var(--accent); }
        .nav-links { display: flex; gap: 4px; margin-left: auto; }
        .nav-link { font-size: 13px; color: var(--text-2); text-decoration: none; padding: 5px 12px; border-radius: 6px; transition: background .15s, color .15s; }
        .nav-link:hover { background: var(--bg); color: var(--text-1); }
        .nav-link.active { background: var(--accent-bg); color: var(--accent); font-weight: 500; }

        /* ── LAYOUT ── */
        .container { max-width: 1040px; margin: 0 auto; padding: 40px 24px 0; }
        .page-header { margin-bottom: 32px; display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; }
        .page-header h1 { font-size: 24px; font-weight: 600; margin-bottom: 6px; }
        .page-header p  { font-size: 14px; color: var(--text-2); line-height: 1.6; }
        .header-actions { display: flex; gap: 8px; flex-shrink: 0; }

        /* ── STEPS ── */
        .steps { display: flex; margin-bottom: 36px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; }
        .step-item { flex: 1; display: flex; align-items: center; gap: 10px; padding: 14px 20px; font-size: 13px; color: var(--text-3); border-right: 1px solid var(--border); text-decoration: none; }
        .step-item:last-child { border-right: none; }
        .step-item.done   { color: var(--text-2); }
        .step-item.active { color: var(--text-1); background: var(--accent-bg); font-weight: 500; }
        .step-num { width: 24px; height: 24px; border-radius: 50%; background: var(--bg); border: 1px solid var(--border-2); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; flex-shrink: 0; }
        .step-item.done   .step-num { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .step-item.active .step-num { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* ── ALERTS ── */
        .alert { display: flex; gap: 12px; padding: 14px 16px; border-radius: var(--radius); font-size: 13px; line-height: 1.6; margin-bottom: 20px; border: 1px solid; }
        .alert-info    { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .alert-warning { background: var(--warn-bg);   border-color: var(--warn-bd);   color: var(--warn); }
        .alert-danger  { background: var(--danger-bg); border-color: var(--danger-bd); color: var(--danger); }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        /* ── CARD ── */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); margin-bottom: 20px; }
        .card-header { padding: 18px 24px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .card-title { font-size: 15px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .card-body { padding: 24px; }

        /* ── METRIC CARDS ── */
        .metric-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
        .metric { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 18px 20px; }
        .metric-label { font-size: 11px; color: var(--text-3); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px; }
        .metric-val   { font-size: 26px; font-weight: 600; font-family: var(--mono); line-height: 1; margin-bottom: 6px; }
        .metric-sub   { font-size: 12px; color: var(--text-2); }
        .metric.cr-ok   .metric-val { color: var(--accent); }
        .metric.cr-ok   .metric-sub { color: var(--accent); }
        .metric.cr-bad  .metric-val { color: var(--danger); }
        .metric.cr-bad  .metric-sub { color: var(--danger); }

        /* ── RANKING CARDS ── */
        .rank-list { display: flex; flex-direction: column; gap: 12px; }

        .rank-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            display: grid;
            grid-template-columns: 48px 1fr auto;
            gap: 20px;
            align-items: center;
            background: var(--surface);
            transition: box-shadow .15s;
        }
        .rank-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .rank-card.rank-1 { border-color: var(--gold-bd); background: var(--gold-bg); }
        .rank-card.rank-2 { border-color: #D1D5DB; background: var(--silver-bg); }
        .rank-card.rank-3 { border-color: #D6B58B; background: var(--bronze-bg); }

        .rank-medal {
            width: 48px; height: 48px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .rank-1 .rank-medal { background: #FEF3C7; }
        .rank-2 .rank-medal { background: #F3F4F6; }
        .rank-3 .rank-medal { background: #FDF4EC; }

        .rank-info { min-width: 0; }
        .rank-badge-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
        .rank-badge {
            font-size: 11px; font-weight: 600; padding: 3px 10px;
            border-radius: 99px; border: 1px solid;
        }
        .rank-badge-1 { background: var(--gold-bg);   border-color: var(--gold-bd);   color: var(--gold);   }
        .rank-badge-2 { background: var(--silver-bg); border-color: #D1D5DB;          color: var(--silver); }
        .rank-badge-3 { background: var(--bronze-bg); border-color: #D6B58B;          color: var(--bronze); }
        .rank-badge-n { background: var(--bg);        border-color: var(--border-2);  color: var(--text-2); }

        .rank-name { font-size: 18px; font-weight: 600; margin-bottom: 4px; }
        .rank-alamat { font-size: 13px; color: var(--text-2); }

        .rank-score-wrap { text-align: right; flex-shrink: 0; }
        .rank-score { font-size: 28px; font-weight: 600; font-family: var(--mono); color: var(--text-1); line-height: 1; }
        .rank-score-label { font-size: 11px; color: var(--text-3); margin-top: 4px; }
        .rank-bar-wrap { margin-top: 10px; height: 6px; background: var(--border); border-radius: 99px; overflow: hidden; }
        .rank-bar { height: 100%; border-radius: 99px; transition: width .6s ease; }
        .rank-1 .rank-bar { background: var(--gold); }
        .rank-2 .rank-bar { background: var(--silver); }
        .rank-3 .rank-bar { background: var(--bronze); }
        .rank-n .rank-bar { background: var(--text-3); }

        /* ── BOBOT KRITERIA ── */
        .weight-list { display: flex; flex-direction: column; gap: 10px; }
        .weight-row  { display: flex; align-items: center; gap: 12px; }
        .weight-name { font-size: 13px; font-weight: 500; flex: 0 0 160px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .weight-type { font-size: 10px; padding: 2px 7px; border-radius: 99px; border: 1px solid; margin-left: 4px; }
        .type-benefit { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .type-cost    { background: var(--warn-bg);   border-color: var(--warn-bd);   color: var(--warn);   }
        .weight-bar-wrap { flex: 1; height: 8px; background: var(--bg); border-radius: 99px; overflow: hidden; border: 1px solid var(--border); }
        .weight-bar  { height: 100%; background: var(--accent); border-radius: 99px; transition: width .6s; }
        .weight-pct  { font-size: 13px; font-family: var(--mono); color: var(--text-2); min-width: 44px; text-align: right; }
        .weight-val  { font-size: 12px; color: var(--text-3); min-width: 52px; text-align: right; }

        /* ── TABEL NORMALISASI ── */
        .data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .data-table th { padding: 10px 14px; background: var(--bg); border: 1px solid var(--border); font-weight: 500; font-size: 12px; color: var(--text-2); white-space: nowrap; text-align: center; }
        .data-table th.left { text-align: left; }
        .data-table td { padding: 10px 14px; border: 1px solid var(--border); text-align: center; font-family: var(--mono); font-size: 13px; }
        .data-table td.left { text-align: left; font-family: var(--sans); font-weight: 500; }
        .data-table td.highlight { background: var(--accent-bg); color: var(--accent); font-weight: 600; }
        .data-table tr:hover td { background: #FAFAF8; }
        .data-table tr:hover td.highlight { background: #D9EDDF; }

        /* ── CONSISTENCY TABLE ── */
        .consist-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .kv-list { display: flex; flex-direction: column; gap: 0; }
        .kv-row  { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
        .kv-row:last-child { border-bottom: none; }
        .kv-key { color: var(--text-2); }
        .kv-val { font-family: var(--mono); font-weight: 500; }
        .kv-val.ok  { color: var(--accent); }
        .kv-val.bad { color: var(--danger); }

        /* ── BUTTONS ── */
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: var(--radius); font-family: var(--sans); font-size: 14px; font-weight: 500; cursor: pointer; border: 1px solid; transition: all .15s; text-decoration: none; }
        .btn-primary  { background: var(--accent); border-color: var(--accent); color: #fff; }
        .btn-primary:hover { background: #245A42; }
        .btn-outline  { background: var(--surface); border-color: var(--border-2); color: var(--text-1); }
        .btn-outline:hover { background: var(--bg); }
        .btn-ghost    { background: none; border-color: var(--border); color: var(--text-2); font-size: 13px; padding: 7px 14px; }
        .btn-ghost:hover { border-color: var(--border-2); color: var(--text-1); }

        /* ── PRINT ── */
        @media print {
            nav, .steps, .header-actions, .no-print { display: none !important; }
            body { background: white; }
            .card { break-inside: avoid; }
        }

        @media (max-width: 768px) {
            .metric-grid { grid-template-columns: 1fr 1fr; }
            .rank-card { grid-template-columns: 40px 1fr; }
            .rank-score-wrap { display: none; }
            .consist-grid { grid-template-columns: 1fr; }
            .steps { display: none; }
            nav { padding: 0 16px; }
            .container { padding: 24px 16px 0; }
            .page-header { flex-direction: column; gap: 12px; }
        }
    </style>
</head>
<body>

{{-- NAV --}}
<nav>
    <a href="/" class="nav-brand">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        SPK Pemilihan Kos
    </a>
    <div class="nav-links">
        <a href="{{ route('kriteria.index') }}"   class="nav-link">Kriteria</a>
        <a href="{{ route('alternatif.index') }}" class="nav-link">Data Kos</a>
        <a href="{{ route('ahp.pairwise') }}"     class="nav-link">Pairwise</a>
        <a href="{{ route('ahp.hasil') }}"        class="nav-link active">Hasil</a>
    </div>
</nav>

<div class="container">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Hasil Analisis AHP</h1>
            <p>Ranking kos berdasarkan metode Analytic Hierarchy Process — dihitung {{ now()->format('d M Y, H:i') }}</p>
        </div>
        <div class="header-actions no-print">
            <a href="{{ route('ahp.pairwise') }}" class="btn btn-outline">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.7"/>
                </svg>
                Hitung Ulang
            </a>
            <button class="btn btn-ghost" onclick="window.print()">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak
            </button>
        </div>
    </div>

    {{-- STEP INDICATOR --}}
    <div class="steps no-print">
        <a href="{{ route('kriteria.index') }}"   class="step-item done"><span class="step-num">✓</span> Kriteria</a>
        <a href="{{ route('alternatif.index') }}" class="step-item done"><span class="step-num">✓</span> Data Kos</a>
        <a href="{{ route('ahp.pairwise') }}"     class="step-item done"><span class="step-num">✓</span> Pairwise</a>
        <span class="step-item active"><span class="step-num">4</span> Hasil</span>
    </div>

    {{-- ALERT KONSISTENSI --}}
    @if($consistency['is_consistent'])
        <div class="alert alert-info">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <div>Penilaian <strong>konsisten</strong> — CR = {{ number_format($consistency['cr'], 4) }} ≤ 0.1. Hasil ranking dapat dipercaya.</div>
        </div>
    @else
        <div class="alert alert-warning">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>Penilaian <strong>tidak konsisten</strong> — CR = {{ number_format($consistency['cr'], 4) }} > 0.1. Disarankan kembali ke <a href="{{ route('ahp.pairwise') }}" style="color:inherit;font-weight:600;">halaman pairwise</a> dan perbaiki perbandingan.</div>
        </div>
    @endif

    {{-- METRIC SUMMARY --}}
    <div class="metric-grid">
        <div class="metric">
            <div class="metric-label">Jumlah Kriteria</div>
            <div class="metric-val">{{ $kriteria->count() }}</div>
            <div class="metric-sub">kriteria penilaian</div>
        </div>
        <div class="metric">
            <div class="metric-label">Jumlah Kos</div>
            <div class="metric-val">{{ $alternatif->count() }}</div>
            <div class="metric-sub">alternatif dinilai</div>
        </div>
        <div class="metric">
            <div class="metric-label">λmax</div>
            <div class="metric-val">{{ number_format($consistency['lambda_max'], 4) }}</div>
            <div class="metric-sub">nilai eigen maks</div>
        </div>
        <div class="metric {{ $consistency['is_consistent'] ? 'cr-ok' : 'cr-bad' }}">
            <div class="metric-label">Consistency Ratio</div>
            <div class="metric-val">{{ number_format($consistency['cr'], 4) }}</div>
            <div class="metric-sub">{{ $consistency['is_consistent'] ? '✓ Konsisten (< 0.1)' : '✗ Tidak konsisten' }}</div>
        </div>
    </div>

    {{-- RANKING --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/>
                </svg>
                Ranking Kos Terbaik
            </div>
            <span style="font-size:12px; color:var(--text-3);">
                Skor = Σ (nilai ternormalisasi × bobot kriteria)
            </span>
        </div>
        <div class="card-body">
            <div class="rank-list">
                @php $maxSkor = $ranking[0]['skor']; @endphp
                @foreach($ranking as $item)
                @php
                    $rank  = $item['ranking'];
                    $kos   = $item['alternatif'];
                    $skor  = $item['skor'];
                    $pct   = $maxSkor > 0 ? ($skor / $maxSkor * 100) : 0;
                    $medals = ['🥇','🥈','🥉'];
                    $medal  = $medals[$rank - 1] ?? '#' . $rank;
                    $rankClass = $rank <= 3 ? "rank-$rank" : 'rank-n';
                    $badgeClass = $rank <= 3 ? "rank-badge-$rank" : 'rank-badge-n';
                @endphp
                <div class="rank-card {{ $rankClass }}">
                    <div class="rank-medal">{{ $rank <= 3 ? $medals[$rank-1] : '#'.$rank }}</div>
                    <div class="rank-info">
                        <div class="rank-badge-row">
                            <span class="rank-badge {{ $badgeClass }}">
                                {{ $rank === 1 ? 'Rekomendasi Terbaik' : 'Peringkat #'.$rank }}
                            </span>
                        </div>
                        <div class="rank-name">{{ $kos->nama }}</div>
                        @if($kos->alamat)
                        <div class="rank-alamat">{{ $kos->alamat }}</div>
                        @endif
                        <div class="rank-bar-wrap">
                            <div class="rank-bar" style="width: {{ number_format($pct, 1) }}%"></div>
                        </div>
                    </div>
                    <div class="rank-score-wrap">
                        <div class="rank-score">{{ number_format($skor, 4) }}</div>
                        <div class="rank-score-label">skor akhir</div>
                        <div style="font-size:12px; color:var(--text-3); margin-top:4px;">
                            {{ number_format($pct, 1) }}% dari terbaik
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- BOBOT KRITERIA --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                Bobot Prioritas Kriteria
            </div>
            <span style="font-size:12px; color:var(--text-3);">Total bobot = {{ number_format(array_sum($weights), 4) }}</span>
        </div>
        <div class="card-body">
            <div class="weight-list">
                @foreach($kriteria as $idx => $k)
                @php $w = $weights[$idx] ?? 0; @endphp
                <div class="weight-row">
                    <span class="weight-name">
                        {{ $k->nama }}
                        <span class="weight-type {{ $k->tipe === 'benefit' ? 'type-benefit' : 'type-cost' }}">
                            {{ $k->tipe }}
                        </span>
                    </span>
                    <div class="weight-bar-wrap">
                        <div class="weight-bar" style="width: {{ number_format($w * 100, 2) }}%"></div>
                    </div>
                    <span class="weight-pct">{{ number_format($w * 100, 2) }}%</span>
                    <span class="weight-val">{{ number_format($w, 4) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- MATRIKS NORMALISASI KRITERIA --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/>
                </svg>
                Matriks Ternormalisasi & Bobot
            </div>
        </div>
        <div class="card-body" style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="left">Kriteria</th>
                        @foreach($kriteria as $k)
                            <th>{{ $k->kode }}</th>
                        @endforeach
                        <th>Jumlah Baris</th>
                        <th style="background:var(--accent-bg); color:var(--accent);">Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriteria as $i => $ki)
                    <tr>
                        <td class="left">{{ $ki->nama }} <span style="font-size:11px;color:var(--text-3);">({{ $ki->kode }})</span></td>
                        @foreach($kriteria as $j => $kj)
                            <td>{{ number_format($normalized[$i][$j], 4) }}</td>
                        @endforeach
                        <td>{{ number_format(array_sum($normalized[$i]), 4) }}</td>
                        <td class="highlight">{{ number_format($weights[$i], 4) }}</td>
                    </tr>
                    @endforeach
                    <tr style="background:var(--bg);">
                        <td class="left" style="font-weight:600; color:var(--text-2);">Jumlah Kolom</td>
                        @foreach($kriteria as $j => $kj)
                            <td style="font-weight:500; color:var(--text-2);">
                                {{ number_format(array_sum(array_column($normalized, $j)), 4) }}
                            </td>
                        @endforeach
                        <td colspan="2" style="color:var(--text-3); font-size:12px;">Total = {{ number_format(array_sum($weights), 4) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- DETAIL PERHITUNGAN: NILAI TERNORMALISASI ALTERNATIF --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
                Nilai Ternormalisasi Alternatif
            </div>
            <span style="font-size:12px; color:var(--text-3);">Benefit: v/max · Cost: min/v</span>
        </div>
        <div class="card-body" style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="left">Kos</th>
                        @foreach($kriteria as $k)
                            <th>
                                {{ $k->nama }}
                                <div style="font-size:10px; font-weight:400; color:var(--text-3);">({{ $k->tipe }}, w={{ number_format($weights[$loop->index], 3) }})</div>
                            </th>
                        @endforeach
                        <th style="background:var(--accent-bg); color:var(--accent);">Skor Akhir</th>
                        <th>Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranking as $item)
                    @php
                        $kos      = $item['alternatif'];
                        $rank     = $item['ranking'];
                        $medals   = ['🥇','🥈','🥉'];
                    @endphp
                    <tr>
                        <td class="left">{{ $kos->nama }}</td>
                        @foreach($kriteria as $idx => $k)
                            <td>{{ number_format($normalized_alt[$kos->id][$k->id] ?? 0, 4) }}</td>
                        @endforeach
                        <td class="highlight">{{ number_format($item['skor'], 4) }}</td>
                        <td style="font-weight:600;">
                            {{ $rank <= 3 ? $medals[$rank-1] : '' }} #{{ $rank }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- UJI KONSISTENSI DETAIL --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="9 11 12 14 22 4"/>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                Detail Uji Konsistensi
            </div>
        </div>
        <div class="card-body">
            <div class="consist-grid">
                {{-- WSV & CV --}}
                <div>
                    <p style="font-size:12px; font-weight:600; color:var(--text-2); margin-bottom:12px; text-transform:uppercase; letter-spacing:.05em;">Weighted Sum Vector & Consistency Vector</p>
                    <table class="data-table" style="font-size:12px;">
                        <thead>
                            <tr>
                                <th class="left">Kriteria</th>
                                <th>Bobot (w)</th>
                                <th>WSV</th>
                                <th>CV = WSV/w</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriteria as $idx => $k)
                            <tr>
                                <td class="left">{{ $k->nama }}</td>
                                <td>{{ number_format($weights[$idx], 4) }}</td>
                                <td>{{ number_format($consistency['wsv'][$idx], 4) }}</td>
                                <td>{{ number_format($consistency['cv'][$idx], 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- RINGKASAN NILAI --}}
                <div>
                    <p style="font-size:12px; font-weight:600; color:var(--text-2); margin-bottom:12px; text-transform:uppercase; letter-spacing:.05em;">Ringkasan Perhitungan</p>
                    <div class="kv-list">
                        <div class="kv-row">
                            <span class="kv-key">Jumlah Kriteria (n)</span>
                            <span class="kv-val">{{ $kriteria->count() }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-key">λmax (rata-rata CV)</span>
                            <span class="kv-val">{{ number_format($consistency['lambda_max'], 4) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-key">CI = (λmax − n) / (n − 1)</span>
                            <span class="kv-val">{{ number_format($consistency['ci'], 4) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-key">RI (Saaty, n={{ $kriteria->count() }})</span>
                            <span class="kv-val">{{ number_format($consistency['ri'], 2) }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-key">CR = CI / RI</span>
                            <span class="kv-val {{ $consistency['is_consistent'] ? 'ok' : 'bad' }}">
                                {{ number_format($consistency['cr'], 4) }}
                                {{ $consistency['is_consistent'] ? '✓' : '✗' }}
                            </span>
                        </div>
                        <div class="kv-row">
                            <span class="kv-key">Kesimpulan</span>
                            <span class="kv-val {{ $consistency['is_consistent'] ? 'ok' : 'bad' }}">
                                {{ $consistency['is_consistent'] ? 'Konsisten (CR ≤ 0.1)' : 'Tidak Konsisten (CR > 0.1)' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KESIMPULAN --}}
    <div class="card" style="border-color: var(--accent-bd); background: var(--accent-bg);">
        <div class="card-body">
            <div style="display:flex; gap:16px; align-items:flex-start;">
                <div style="font-size:32px; flex-shrink:0;">🏆</div>
                <div>
                    <p style="font-size:13px; font-weight:600; color:var(--accent); margin-bottom:4px; text-transform:uppercase; letter-spacing:.05em;">Rekomendasi Sistem</p>
                    <p style="font-size:18px; font-weight:600; color:var(--text-1); margin-bottom:8px;">
                        {{ $ranking[0]['alternatif']->nama }}
                    </p>
                    <p style="font-size:13px; color:var(--text-2); line-height:1.7;">
                        Berdasarkan analisis AHP dengan {{ $kriteria->count() }} kriteria dan {{ $alternatif->count() }} alternatif kos,
                        <strong>{{ $ranking[0]['alternatif']->nama }}</strong> memperoleh skor tertinggi
                        <strong>{{ number_format($ranking[0]['skor'], 4) }}</strong> dan direkomendasikan sebagai pilihan terbaik.
                        @if($ranking[0]['alternatif']->alamat)
                            Beralamat di {{ $ranking[0]['alternatif']->alamat }}.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER ACTION --}}
    <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px;" class="no-print">
        <a href="{{ route('ahp.pairwise') }}" class="btn btn-outline">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.7"/>
            </svg>
            Ubah Pairwise
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Cetak Laporan
        </button>
    </div>

</div>
</body>
</html>