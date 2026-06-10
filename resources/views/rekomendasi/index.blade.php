<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Kos — SPK Pemilihan Kos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"DM Mono"', 'monospace'],
                    },
                    colors: {
                        primary: {
                            50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0',
                            400: '#4ade80', 500: '#22c55e', 600: '#16a34a',
                            700: '#15803d',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .card-kos { transition: box-shadow 0.2s, transform 0.2s; }
        .card-kos:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); transform: translateY(-2px); }
        .modal-backdrop { backdrop-filter: blur(4px); }
        input[type=range] { accent-color: #16a34a; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

{{-- NAVBAR --}}
<nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-semibold text-gray-900">Cari Kos</div>
                <div class="text-xs text-gray-400">Temukan kos terbaik untukmu</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-400">{{ $ranking->count() }} kos tersedia</span>
        </div>
    </div>
</nav>

{{-- HERO --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 py-12 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-3 leading-tight">
            Temukan Kos Terbaik<br>Untuk Kamu
        </h1>
        <p class="text-gray-500 text-base max-w-md mx-auto leading-relaxed">
            Daftar Kos Pilihan yang Sudah diseleksi Berdasarkan Harga, Lokasi, dan Fasilitas Terbaik.
        </p>

        {{-- Stats --}}
        <div class="flex items-center justify-center gap-8 mt-8">
            <div class="text-center">
                <div class="text-2xl font-bold font-mono text-gray-900">{{ $ranking->count() }}</div>
                <div class="text-xs text-gray-400 mt-0.5">Pilihan Kos</div>
            </div>
            @php
                $hargaKriteria = $kriteria->first(fn($k) => str_contains(strtolower($k->nama), 'harga'));
                $nilaiHarga    = $hargaKriteria ? $nilaiKos->map(fn($v) => $v[$hargaKriteria->id] ?? 0)->filter()->values() : collect();
                $jarakKriteria = $kriteria->first(fn($k) => str_contains(strtolower($k->nama), 'jarak'));
            @endphp
            @if($nilaiHarga->isNotEmpty())
            <div class="w-px h-8 bg-gray-200"></div>
            <div class="text-center">
                <div class="text-2xl font-bold font-mono text-gray-900">
                    Rp {{ number_format($nilaiHarga->min(), 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400 mt-0.5">Harga Mulai</div>
            </div>
            @endif
            <div class="w-px h-8 bg-gray-200"></div>
            <div class="text-center">
                <div class="text-2xl font-bold font-mono text-primary-600">
                    {{ $ranking->first()?->alternatif->nama ?? '—' }}
                </div>
                <div class="text-xs text-gray-400 mt-0.5">Rekomendasi Terbaik</div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-6 py-8">

    @if($ranking->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-16 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Data Kos</h2>
            <p class="text-sm text-gray-400">Data kos belum tersedia. Silakan hubungi admin.</p>
        </div>

    @else

    <div class="flex gap-6">

        {{-- ── SIDEBAR FILTER ── --}}
        <div class="w-64 flex-shrink-0 space-y-4">

            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">Filter Kos</h3>
                <button onclick="resetFilter()" class="text-xs text-primary-600 hover:text-primary-700 font-medium">
                    Reset
                </button>
            </div>

            {{-- Filter Harga --}}
            @php
                $minHarga = $nilaiHarga->isNotEmpty() ? (int)$nilaiHarga->min() : 0;
                $maxHarga = $nilaiHarga->isNotEmpty() ? (int)$nilaiHarga->max() : 2000000;
            @endphp
            @if($hargaKriteria)
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <h4 class="text-xs font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                    Harga Sewa / Bulan
                </h4>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Rp <span id="labelMinHarga">{{ number_format($minHarga, 0, ',', '.') }}</span></span>
                        <span>Rp <span id="labelMaxHarga">{{ number_format($maxHarga, 0, ',', '.') }}</span></span>
                    </div>
                    <input type="range" id="filterMinHarga"
                        min="{{ $minHarga }}" max="{{ $maxHarga }}"
                        value="{{ $minHarga }}" step="50000"
                        class="w-full" onchange="applyFilter()">
                    <input type="range" id="filterMaxHarga"
                        min="{{ $minHarga }}" max="{{ $maxHarga }}"
                        value="{{ $maxHarga }}" step="50000"
                        class="w-full" onchange="applyFilter()">
                    <p class="text-xs text-gray-400">Geser untuk atur rentang harga</p>
                </div>
            </div>
            @endif

            {{-- Filter Jarak --}}
            @php
                $nilaiJarak = $jarakKriteria ? $nilaiKos->map(fn($v) => $v[$jarakKriteria->id] ?? 0)->filter()->values() : collect();
                $maxJarak   = $nilaiJarak->isNotEmpty() ? (float)$nilaiJarak->max() : 10;
            @endphp
            @if($jarakKriteria)
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <h4 class="text-xs font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Jarak ke Kampus
                </h4>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>0 km</span>
                        <span>Maks <span id="labelMaxJarak">{{ $maxJarak }}</span> km</span>
                    </div>
                    <input type="range" id="filterMaxJarak"
                        min="0" max="{{ $maxJarak }}"
                        value="{{ $maxJarak }}" step="0.1"
                        class="w-full" onchange="applyFilter()">
                    <p class="text-xs text-gray-400">Maks: <span id="labelJarakVal">{{ $maxJarak }}</span> km dari kampus</p>
                </div>
            </div>
            @endif

            {{-- Filter Fasilitas --}}
            @php
                $semuaFasilitas = collect();
                foreach($ranking as $item) {
                    foreach($item->alternatif->getFasilitasArray() as $f) {
                        $semuaFasilitas->push($f);
                    }
                }
                $semuaFasilitas = $semuaFasilitas->unique()->sort()->values();
            @endphp
            @if($semuaFasilitas->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <h4 class="text-xs font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <polyline points="9 11 12 14 22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    Fasilitas
                </h4>
                <div class="space-y-2 max-h-48 overflow-y-auto">
                    @foreach($semuaFasilitas as $f)
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" value="{{ $f }}"
                            class="filter-fasilitas w-4 h-4 accent-primary-600 rounded"
                            onchange="applyFilter()">
                        <span class="text-xs text-gray-600 group-hover:text-gray-900">{{ $f }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Counter --}}
            <div class="bg-gray-50 rounded-xl border border-gray-200 px-4 py-3 text-center">
                <div class="text-lg font-bold font-mono text-gray-900" id="filterCount">{{ $ranking->count() }}</div>
                <div class="text-xs text-gray-400">kos ditampilkan</div>
            </div>

        </div>

        {{-- ── DAFTAR KOS ── --}}
        <div class="flex-1 min-w-0">

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-semibold text-gray-900">Daftar Kos</h2>
                <span class="text-xs text-gray-400">Klik kos untuk lihat detail</span>
            </div>

            @php $medals = ['🥇','🥈','🥉']; @endphp

            <div class="space-y-4" id="kosList">
                @foreach($ranking as $item)
                @php
                    $rank        = $item->ranking;
                    $kos         = $item->alternatif;
                    $harga       = $hargaKriteria ? ($nilaiKos[$kos->id][$hargaKriteria->id] ?? null) : null;
                    $jarak       = $jarakKriteria ? ($nilaiKos[$kos->id][$jarakKriteria->id] ?? null) : null;
                    $fasilitasList = $kos->getFasilitasArray();
                @endphp

                <div class="card-kos bg-white rounded-2xl border {{ $rank === 1 ? 'border-amber-300' : 'border-gray-200' }} p-5 cursor-pointer"
                     data-harga="{{ $harga }}"
                     data-jarak="{{ $jarak }}"
                     data-fasilitas="{{ implode(',', $fasilitasList) }}"
                     onclick="bukaModal({{ $item->id }})">

                    <div class="flex items-start gap-4">
                        {{-- Medal --}}
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-xl flex-shrink-0
                            {{ $rank === 1 ? 'bg-amber-50' : ($rank === 2 ? 'bg-gray-100' : ($rank === 3 ? 'bg-orange-50' : 'bg-gray-50')) }}">
                            {{ $medals[$rank - 1] ?? '#'.$rank }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div>
                                    @if($rank === 1)
                                    <span class="inline-block text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full mb-1">
                                        ⭐ Pilihan Terbaik
                                    </span>
                                    @endif
                                    <h3 class="text-base font-bold text-gray-900 hover:text-primary-600 transition-colors">
                                        {{ $kos->nama }}
                                    </h3>
                                    @if($kos->alamat)
                                    <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        {{ $kos->alamat }}
                                    </p>
                                    @endif
                                </div>
                                @if($harga)
                                <div class="text-right flex-shrink-0">
                                    <div class="text-lg font-bold font-mono text-gray-900">
                                        Rp {{ number_format($harga, 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-400">per bulan</div>
                                </div>
                                @endif
                            </div>

                            {{-- Info badge --}}
                            <div class="flex flex-wrap gap-2 mb-2">
                                @if($harga)
                                <span class="inline-flex items-center gap-1 text-xs bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full">
                                    💰 Rp {{ number_format($harga, 0, ',', '.') }}/bln
                                </span>
                                @endif
                                @if($jarak)
                                <span class="inline-flex items-center gap-1 text-xs bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-full">
                                    📍 {{ $jarak }} km dari kampus
                                </span>
                                @endif
                                @if(count($fasilitasList) > 0)
                                <span class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
                                    ✓ {{ count($fasilitasList) }} fasilitas
                                </span>
                                @endif
                                @if($kos->pemilik)
                                <span class="inline-flex items-center gap-1 text-xs bg-gray-50 text-gray-600 border border-gray-200 px-2.5 py-1 rounded-full">
                                    👤 {{ $kos->pemilik }}
                                </span>
                                @endif
                            </div>

                            {{-- Fasilitas badge --}}
                            @if(count($fasilitasList) > 0)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(array_slice($fasilitasList, 0, 5) as $f)
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $f }}</span>
                                @endforeach
                                @if(count($fasilitasList) > 5)
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">+{{ count($fasilitasList) - 5 }} lainnya</span>
                                @endif
                            </div>
                            @endif

                            <p class="text-xs text-primary-600 mt-2 font-medium">Klik untuk lihat detail & kontak →</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Tidak ada hasil --}}
            <div id="noResult" class="hidden text-center py-16">
                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-400 mb-2">Tidak ada kos yang sesuai filter</p>
                <button onclick="resetFilter()" class="text-xs text-primary-600 font-medium hover:underline">Reset filter</button>
            </div>
        </div>

    </div>
    @endif
</div>

{{-- FOOTER --}}
<footer class="border-t border-gray-200 bg-white mt-10">
    <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <p class="text-xs text-gray-400">Cari Kos — Temukan kos terbaik untukmu</p>
        <p class="text-xs text-gray-400">{{ now()->format('Y') }}</p>
    </div>
</footer>

{{-- ═══════════════════ MODAL DETAIL ═══════════════════ --}}
<div id="modalOverlay"
     class="fixed inset-0 bg-black/50 modal-backdrop z-50 hidden items-center justify-center p-4"
     onclick="tutupModalOverlay(event)">

    <div class="bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl"
         onclick="event.stopPropagation()">

        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 sticky top-0 bg-white rounded-t-2xl z-10">
            <h3 class="text-base font-semibold text-gray-900" id="modalNama">Detail Kos</h3>
            <button onclick="tutupModal()"
                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-5">

            {{-- Badge pilihan --}}
            <div id="modalBadge"></div>

            {{-- Info grid --}}
            <div class="grid grid-cols-2 gap-3" id="modalInfo"></div>

            {{-- Fasilitas --}}
            <div id="modalFasilitasWrap" class="hidden">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Fasilitas</p>
                <div id="modalFasilitas" class="flex flex-wrap gap-1.5"></div>
            </div>

            {{-- Tombol hubungi --}}
            <div id="modalKontakWrap" class="hidden pt-2 border-t border-gray-100">
                <a id="modalTelp" href="#"
                   class="flex items-center justify-center gap-2 w-full bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-4 py-3 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <span id="modalTelpLabel">Hubungi Pemilik</span>
                </a>
            </div>

        </div>
    </div>
</div>

<script>
const kosData = @json($kosJson);
const medals  = ['🥇','🥈','🥉'];

// ── MODAL ──────────────────────────────────
function bukaModal(id) {
    const data = kosData.find(k => k.id === id);
    if (!data) return;

    document.getElementById('modalNama').textContent = data.nama;

    // Badge
    const isFirst = data.ranking === 1;
    const medal   = medals[data.ranking - 1] ?? '#' + data.ranking;
    document.getElementById('modalBadge').innerHTML = `
        <div class="flex items-center gap-2">
            <span class="text-2xl">${medal}</span>
            <span class="text-sm font-semibold px-3 py-1 rounded-full border ${isFirst ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-gray-600 bg-gray-100 border-gray-200'}">
                ${isFirst ? '⭐ Pilihan Terbaik' : 'Kos #' + data.ranking}
            </span>
        </div>`;

    // Info
    const infoItems = [
        data.alamat     ? { label: '📍 Alamat',    val: data.alamat }    : null,
        data.pemilik    ? { label: '👤 Pemilik',   val: data.pemilik }   : null,
        data.no_telp    ? { label: '📞 Telepon',   val: data.no_telp }   : null,
        data.keterangan ? { label: 'ℹ️ Info',      val: data.keterangan }: null,
    ].filter(Boolean);

    // Tambah harga & jarak dari kriteria
    data.kriteria?.forEach(k => {
        if (k.nama.toLowerCase().includes('harga')) {
            infoItems.unshift({ label: '💰 Harga Sewa', val: 'Rp ' + Number(k.nilai).toLocaleString('id-ID') + '/bulan' });
        }
        if (k.nama.toLowerCase().includes('jarak')) {
            infoItems.push({ label: '🚶 Jarak Kampus', val: k.nilai + ' km' });
        }
    });

    document.getElementById('modalInfo').innerHTML = infoItems.map(item => `
        <div class="bg-gray-50 rounded-xl px-3 py-2.5">
            <div class="text-xs text-gray-400 mb-0.5">${item.label}</div>
            <div class="text-sm font-semibold text-gray-700">${item.val}</div>
        </div>`).join('');

    // Fasilitas
    const fasWrap = document.getElementById('modalFasilitasWrap');
    const fasEl   = document.getElementById('modalFasilitas');
    if (data.fasilitas?.length > 0) {
        fasEl.innerHTML = data.fasilitas.map(f =>
            `<span class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                ${f}
            </span>`).join('');
        fasWrap.classList.remove('hidden');
    } else {
        fasWrap.classList.add('hidden');
    }

    // Kontak
    const kontakWrap = document.getElementById('modalKontakWrap');
    if (data.no_telp) {
        document.getElementById('modalTelp').href = 'tel:' + data.no_telp;
        document.getElementById('modalTelpLabel').textContent = 'Hubungi ' + (data.pemilik || 'Pemilik');
        kontakWrap.classList.remove('hidden');
    } else {
        kontakWrap.classList.add('hidden');
    }

    const overlay = document.getElementById('modalOverlay');
    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function tutupModal() {
    const overlay = document.getElementById('modalOverlay');
    overlay.classList.add('hidden');
    overlay.classList.remove('flex');
    document.body.style.overflow = '';
}

function tutupModalOverlay(e) {
    if (e.target === document.getElementById('modalOverlay')) tutupModal();
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupModal(); });

// ── FILTER ──────────────────────────────────
function applyFilter() {
    const minHarga  = parseFloat(document.getElementById('filterMinHarga')?.value ?? 0);
    const maxHarga  = parseFloat(document.getElementById('filterMaxHarga')?.value ?? 99999999);
    const maxJarak  = parseFloat(document.getElementById('filterMaxJarak')?.value ?? 99);
    const checkedFas = [...document.querySelectorAll('.filter-fasilitas:checked')].map(c => c.value.toLowerCase());

    const lMin  = document.getElementById('labelMinHarga');
    const lMax  = document.getElementById('labelMaxHarga');
    const lJarak= document.getElementById('labelJarakVal');
    if (lMin)   lMin.textContent  = Number(minHarga).toLocaleString('id-ID');
    if (lMax)   lMax.textContent  = Number(maxHarga).toLocaleString('id-ID');
    if (lJarak) lJarak.textContent = maxJarak;

    const cards = document.querySelectorAll('#kosList > div');
    let visible = 0;

    cards.forEach(card => {
        const harga   = parseFloat(card.dataset.harga ?? 0);
        const jarak   = parseFloat(card.dataset.jarak ?? 0);
        const fasList = card.dataset.fasilitas ? card.dataset.fasilitas.toLowerCase().split(',') : [];

        let show = true;
        if (card.dataset.harga && (harga < minHarga || harga > maxHarga)) show = false;
        if (card.dataset.jarak && jarak > maxJarak) show = false;
        if (checkedFas.length > 0) {
            const punya = checkedFas.every(f => fasList.some(kf => kf.trim() === f.trim()));
            if (!punya) show = false;
        }

        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('filterCount').textContent = visible;
    document.getElementById('noResult').classList.toggle('hidden', visible > 0);
}

function resetFilter() {
    document.querySelectorAll('.filter-fasilitas').forEach(c => c.checked = false);
    const minH = document.getElementById('filterMinHarga');
    const maxH = document.getElementById('filterMaxHarga');
    const maxJ = document.getElementById('filterMaxJarak');
    if (minH) minH.value = minH.min;
    if (maxH) maxH.value = maxH.max;
    if (maxJ) maxJ.value = maxJ.max;
    applyFilter();
}
</script>

</body>
</html>