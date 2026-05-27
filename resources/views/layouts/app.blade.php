<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK Pemilihan Kos')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #F7F6F2; --surface: #FFFFFF; --border: #E4E2DA; --border-2: #C8C5BB;
            --text-1: #1A1916; --text-2: #5C5A54; --text-3: #9C9A94;
            --accent: #2D6A4F; --accent-bg: #EAF4EE; --accent-bd: #A8D5B8;
            --warn: #92400E; --warn-bg: #FEF3C7; --warn-bd: #FCD34D;
            --danger: #991B1B; --danger-bg: #FEF2F2; --danger-bd: #FECACA;
            --mono: 'DM Mono', monospace; --sans: 'Plus Jakarta Sans', sans-serif;
            --radius: 10px; --radius-lg: 14px;
        }
        body { font-family: var(--sans); background: var(--bg); color: var(--text-1); min-height: 100vh; padding-bottom: 80px; }

        nav { background: var(--surface); border-bottom: 1px solid var(--border); padding: 0 32px; display: flex; align-items: center; gap: 32px; height: 56px; position: sticky; top: 0; z-index: 100; }
        .nav-brand { font-size: 15px; font-weight: 600; color: var(--text-1); text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .nav-brand svg { color: var(--accent); }
        .nav-links { display: flex; gap: 4px; margin-left: auto; }
        .nav-link { font-size: 13px; color: var(--text-2); text-decoration: none; padding: 5px 12px; border-radius: 6px; transition: background .15s, color .15s; }
        .nav-link:hover { background: var(--bg); color: var(--text-1); }
        .nav-link.active { background: var(--accent-bg); color: var(--accent); font-weight: 500; }

        .container { max-width: 1040px; margin: 0 auto; padding: 40px 24px 0; }

        .page-header { margin-bottom: 28px; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        .page-header h1 { font-size: 22px; font-weight: 600; margin-bottom: 4px; }
        .page-header p  { font-size: 14px; color: var(--text-2); }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); margin-bottom: 20px; }
        .card-header { padding: 16px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .card-title { font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .card-body { padding: 22px; }

        .alert { display: flex; gap: 10px; padding: 12px 16px; border-radius: var(--radius); font-size: 13px; line-height: 1.6; margin-bottom: 20px; border: 1px solid; }
        .alert-success { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .alert-danger   { background: var(--danger-bg); border-color: var(--danger-bd); color: var(--danger); }
        .alert svg { flex-shrink: 0; margin-top: 1px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: var(--radius); font-family: var(--sans); font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid; transition: all .15s; text-decoration: none; }
        .btn-primary { background: var(--accent); border-color: var(--accent); color: #fff; }
        .btn-primary:hover { background: #245A42; }
        .btn-outline { background: var(--surface); border-color: var(--border-2); color: var(--text-1); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger  { background: var(--danger-bg); border-color: var(--danger-bd); color: var(--danger); }
        .btn-danger:hover { background: #FEE2E2; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        label { font-size: 13px; color: var(--text-2); display: block; margin-bottom: 5px; font-weight: 500; }
        input[type=text], input[type=number], select, textarea {
            width: 100%; padding: 9px 12px; font-size: 14px; font-family: var(--sans);
            border: 1px solid var(--border-2); border-radius: var(--radius);
            background: var(--bg); color: var(--text-1); transition: border-color .15s;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); background: var(--surface); }
        .form-group { margin-bottom: 18px; }
        .form-row { display: grid; gap: 16px; }
        .form-row-2 { grid-template-columns: 1fr 1fr; }
        .form-row-3 { grid-template-columns: 1fr 1fr 1fr; }
        .field-error { font-size: 12px; color: var(--danger); margin-top: 4px; }
        .form-hint   { font-size: 12px; color: var(--text-3); margin-top: 4px; }

        .data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .data-table th { padding: 10px 14px; background: var(--bg); border: 1px solid var(--border); font-weight: 500; font-size: 12px; color: var(--text-2); text-align: left; white-space: nowrap; }
        .data-table td { padding: 10px 14px; border: 1px solid var(--border); vertical-align: middle; }
        .data-table tr:hover td { background: #FAFAF8; }

        .badge { font-size: 11px; font-weight: 500; padding: 3px 9px; border-radius: 99px; border: 1px solid; display: inline-block; }
        .badge-benefit { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .badge-cost    { background: var(--warn-bg);   border-color: var(--warn-bd);   color: var(--warn); }

        .steps { display: flex; margin-bottom: 32px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; }
        .step-item { flex: 1; display: flex; align-items: center; gap: 10px; padding: 12px 18px; font-size: 13px; color: var(--text-3); border-right: 1px solid var(--border); text-decoration: none; }
        .step-item:last-child { border-right: none; }
        .step-item.done   { color: var(--text-2); }
        .step-item.active { color: var(--text-1); background: var(--accent-bg); font-weight: 500; }
        .step-num { width: 22px; height: 22px; border-radius: 50%; background: var(--bg); border: 1px solid var(--border-2); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; flex-shrink: 0; }
        .step-item.done   .step-num { background: var(--accent-bg); border-color: var(--accent-bd); color: var(--accent); }
        .step-item.active .step-num { background: var(--accent); border-color: var(--accent); color: #fff; }

        @media (max-width: 640px) {
            nav { padding: 0 16px; }
            .container { padding: 20px 16px 0; }
            .form-row-2, .form-row-3 { grid-template-columns: 1fr; }
            .steps { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav>
    <a href="/" class="nav-brand">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        SPK Pemilihan Kos
    </a>
    <div class="nav-links">
        <a href="{{ route('kriteria.index') }}"   class="nav-link @if(request()->routeIs('kriteria.*')) active @endif">Kriteria</a>
        <a href="{{ route('alternatif.index') }}" class="nav-link @if(request()->routeIs('alternatif.*')) active @endif">Data Kos</a>
        <a href="{{ route('ahp.pairwise') }}"     class="nav-link @if(request()->routeIs('ahp.pairwise')) active @endif">Pairwise</a>
        <a href="{{ route('ahp.hasil') }}"        class="nav-link @if(request()->routeIs('ahp.hasil')) active @endif">Hasil</a>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>