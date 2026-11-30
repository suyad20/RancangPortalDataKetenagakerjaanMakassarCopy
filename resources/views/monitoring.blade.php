@extends('layouts.sksu')

@section('title', 'Monitoring & Evaluasi — SKSU Disnaker Kota Makassar')

@section('content')
@php
    $verified = $allReports->where('status', 'verified')->count();
    $totalVacancies = $allReports->sum('vacancy_count');
    $totalPlacement = $allReports->sum('placement_count');
    $totalDisability = $allReports->sum('disabled_workers') + $allReports->sum('disability_placed');

    $categories = [
        ['label' => 'Perusahaan', 'value' => $allReports->where('organization_type', 'company')->count(), 'color' => '#0d5594'],
        ['label' => 'Pendidikan', 'value' => $allReports->whereIn('organization_type', ['university', 'school'])->count(), 'color' => '#f5a20a'],
        ['label' => 'UMKM / Kop', 'value' => $allReports->where('organization_type', 'umkm')->count(), 'color' => '#16a06d'],
        ['label' => 'OpDis / Lain', 'value' => $allReports->whereNotIn('organization_type', ['company', 'university', 'school', 'umkm'])->count(), 'color' => '#7c4bd4'],
    ];

    $placementPaths = [
        ['label' => 'AKL (Lokal)', 'value' => $allReports->where('placement_type', 'AKL')->sum('placement_count'), 'color' => '#0d5594'],
        ['label' => 'AKAD (Daerah)', 'value' => $allReports->where('placement_type', 'AKAD')->sum('placement_count'), 'color' => '#0284c7'],
        ['label' => 'AKAN (PMI)', 'value' => $allReports->where('placement_type', 'AKAN')->sum('placement_count'), 'color' => '#f5a20a'],
        ['label' => 'AKSUS (Disabilitas)', 'value' => $allReports->where('placement_type', 'AKSUS')->sum('placement_count'), 'color' => '#16a06d'],
    ];

    $channelStats = collect([
        ['label' => 'Visit Perusahaan', 'key' => 'Visit Perusahaan'],
        ['label' => 'Job Fair', 'key' => 'Job Fair'],
        ['label' => 'Walk-in Interview', 'key' => 'Walk-in Interview'],
        ['label' => 'BKK', 'key' => 'BKK'],
        ['label' => 'CPMI / P3MI', 'key' => 'CPMI / P3MI'],
        ['label' => 'SiapKerja', 'key' => 'SiapKerja'],
        ['label' => 'Koperasi / UMKM', 'key' => 'Koperasi / UMKM'],
    ])->map(fn ($ch) => [
        'label' => $ch['label'],
        'value' => $allReports->where('placement_channel', $ch['key'])->sum('placement_count'),
    ]);

    $barCompare = [
        ['label' => 'Pekerja lokal', 'value' => $allReports->sum('local_workers'), 'color' => '#0d5594'],
        ['label' => 'Lowongan dibuka', 'value' => $totalVacancies, 'color' => '#f5a20a'],
        ['label' => 'Penempatan', 'value' => $totalPlacement, 'color' => '#16a06d'],
        ['label' => 'Disabilitas', 'value' => $totalDisability, 'color' => '#7c4bd4'],
    ];

    $sectorStats = $allReports
        ->groupBy(fn ($item) => trim($item->sector ?: 'Sektor Lainnya'))
        ->map(function ($items, $sectorName) {
            return [
                'sector' => $sectorName,
                'placement' => $items->sum('placement_count'),
                'vacancies' => $items->sum('vacancy_count'),
                'workers' => $items->sum('local_workers'),
            ];
        })
        ->sortByDesc(fn ($s) => $s['placement'] > 0 ? $s['placement'] : $s['workers'])
        ->take(6)
        ->values();

    $currentYear = (int) date('Y');
    $yearly = collect(range($currentYear - 5, $currentYear))->map(fn ($year) => [
        'year' => $year,
        'value' => $allReports->where('period_year', $year)->sum('placement_count'),
    ])->values();
@endphp

<main x-data="{ revisionModal: false, selectedId: null, selectedName: '', revisionNote: '', detailModal: false, detailItem: {} }" class="min-h-[calc(100vh-76px)] bg-[#f4f7fb]">
    <div class="mx-auto max-w-[1240px] px-5 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Ruang kerja admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-[#0c2b52]">Monitoring & evaluasi</h1>
                <p class="mt-2 text-sm text-slate-500">Rekapitulasi data Bidang Penta Disnaker Kota Makassar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 print:hidden">
                <a href="{{ route('sksu.export-csv', request()->query()) }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-bold text-emerald-800 shadow-sm hover:bg-emerald-100">
                    Export CSV
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-[#0c2b52] shadow-sm hover:bg-slate-50">
                    Cetak Laporan
                </button>
                <a href="{{ route('sksu.form') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#082c5c] px-5 py-3 text-sm font-bold text-white">
                    <x-icon name="form" class="size-4" /> Input laporan baru
                </a>
            </div>
        </div>

        @if (session('status_updated'))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-bold text-emerald-800 print:hidden">
                {{ session('status_updated') }}
            </div>
        @endif

        <!-- 4 Kartu Statistik -->
        <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Laporan masuk', 'value' => $reports->count(), 'note' => "{$verified} telah terverifikasi", 'color' => 'blue'],
                ['label' => 'Lowongan tersedia', 'value' => $totalVacancies, 'note' => 'Total posisi dilaporkan', 'color' => 'orange'],
                ['label' => 'Realisasi penempatan', 'value' => $totalPlacement, 'note' => 'Selisih belum terisi: ' . max(0, $totalVacancies - $totalPlacement), 'color' => 'green'],
                ['label' => 'Tenaga kerja disabilitas', 'value' => $totalDisability, 'note' => 'Pekerja & penempatan AKSUS', 'color' => 'purple'],
            ] as $stat)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4 h-1.5 w-10 rounded-full stat-{{ $stat['color'] }}"></div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $stat['label'] }}</p>
                    <strong class="mt-2 block text-3xl font-black text-[#0c2b52]">{{ number_format($stat['value'], 0, ',', '.') }}</strong>
                    <p class="mt-1 text-xs text-slate-500">{{ $stat['note'] }}</p>
                </div>
            @endforeach
        </section>

        <!-- Kartu Grafik (Grid 2 Kolom) -->
        <section class="mt-6 grid gap-6 lg:grid-cols-2">
            <!-- Grafik Batang 1 -->
            <div class="chart-card">
                <p class="chart-kicker">Grafik batang</p>
                <h2 class="chart-title">Perbandingan serapan & kebutuhan</h2>
                @php $maxCompare = max(collect($barCompare)->max('value'), 1); @endphp
                <div class="mt-8 flex h-64 items-end gap-4 border-b border-l border-slate-200 px-5">
                    @foreach ($barCompare as $item)
                        <div class="flex h-full flex-1 flex-col justify-end text-center">
                            <span class="mb-2 text-xs font-extrabold text-slate-600">{{ $item['value'] }}</span>
                            <div class="mx-auto w-full max-w-16 rounded-t-lg" style="height: {{ max(($item['value'] / $maxCompare) * 80, 3) }}%; background-color: {{ $item['color'] }};"></div>
                            <span class="mt-3 min-h-8 text-[10px] font-semibold text-slate-500">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Grafik Batang 2 -->
            <div class="chart-card">
                <p class="chart-kicker">Grafik batang</p>
                <h2 class="chart-title">Realisasi per jalur penempatan</h2>
                @php $maxPath = max(collect($placementPaths)->max('value'), 1); @endphp
                <div class="mt-8 flex h-64 items-end gap-4 border-b border-l border-slate-200 px-5">
                    @foreach ($placementPaths as $item)
                        <div class="flex h-full flex-1 flex-col justify-end text-center">
                            <span class="mb-2 text-xs font-extrabold text-slate-600">{{ $item['value'] }}</span>
                            <div class="mx-auto w-full max-w-16 rounded-t-lg" style="height: {{ max(($item['value'] / $maxPath) * 80, 3) }}%; background-color: {{ $item['color'] }};"></div>
                            <span class="mt-3 min-h-8 text-[10px] font-semibold text-slate-500">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Grafik Lingkaran (Donut) -->
            <div class="chart-card">
                <p class="chart-kicker">Grafik lingkaran</p>
                <h2 class="chart-title">Komposisi lembaga pelapor</h2>
                @php
                    $totalCat = collect($categories)->sum('value');
                    $offset = 0;
                    $segments = [];
                    foreach ($categories as $cat) {
                        $pct = $totalCat ? ($cat['value'] / $totalCat) * 100 : 0;
                        $segments[] = "{$cat['color']} {$offset}% " . ($offset + $pct) . "%";
                        $offset += $pct;
                    }
                    $donutBg = $totalCat ? 'conic-gradient(' . implode(',', $segments) . ')' : 'conic-gradient(#e7edf4 0 100%)';
                @endphp
                <div class="mt-8 flex flex-col items-center gap-8 sm:flex-row sm:justify-center">
                    <div class="relative size-48 shrink-0 rounded-full" style="background: {{ $donutBg }};">
                        <div class="absolute inset-10 grid place-items-center rounded-full bg-white text-center">
                            <span>
                                <strong class="block text-2xl text-[#0c2b52]">{{ $totalCat }}</strong>
                                <small class="text-slate-400">pelapor</small>
                            </span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @foreach ($categories as $cat)
                            <div class="flex items-center gap-3 text-sm">
                                <span class="size-3 rounded-full" style="background-color: {{ $cat['color'] }};"></span>
                                <span class="min-w-24 text-slate-500">{{ $cat['label'] }}</span>
                                <strong>{{ $cat['value'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Grafik Area SVG -->
            <div class="chart-card">
                <p class="chart-kicker">Grafik area</p>
                <h2 class="chart-title">Tren penempatan tenaga kerja</h2>
                @php
                    $w = 650; $h = 230;
                    $maxYear = max($yearly->max('value'), 1);
                    $pts = $yearly->map(function ($item, $idx) use ($yearly, $w, $h, $maxYear) {
                        $x = ($idx / max($yearly->count() - 1, 1)) * $w;
                        $y = $h - ($item['value'] / $maxYear) * 180 - 20;
                        return "{$x},{$y}";
                    })->implode(' ');
                    $areaPts = "0,{$h} {$pts} {$w},{$h}";
                @endphp
                <div class="mt-6 overflow-x-auto">
                    <div class="min-w-[480px]">
                        <svg viewBox="0 0 {{ $w }} {{ $h + 35 }}" class="w-full" role="img" aria-label="Tren penempatan per tahun">
                            <defs>
                                <linearGradient id="area" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#0d5594" stop-opacity=".35" />
                                    <stop offset="1" stop-color="#0d5594" stop-opacity=".02" />
                                </linearGradient>
                            </defs>
                            <line x1="0" x2="{{ $w }}" y1="{{ $h }}" y2="{{ $h }}" stroke="#dce5ef" />
                            <polygon points="{{ $areaPts }}" fill="url(#area)" />
                            <polyline points="{{ $pts }}" fill="none" stroke="#0d5594" stroke-width="5" stroke-linejoin="round" />
                            @foreach ($yearly as $idx => $item)
                                @php
                                    $x = ($idx / max($yearly->count() - 1, 1)) * $w;
                                    $y = $h - ($item['value'] / $maxYear) * 180 - 20;
                                @endphp
                                <g>
                                    <circle cx="{{ $x }}" cy="{{ $y }}" r="7" fill="#fff" stroke="#f5a20a" stroke-width="4" />
                                    <text x="{{ $x }}" y="{{ $h + 25 }}" text-anchor="middle" font-size="13" fill="#64748b">{{ $item['year'] }}</text>
                                    <text x="{{ $x }}" y="{{ $y - 14 }}" text-anchor="middle" font-size="12" font-weight="700" fill="#0c2b52">{{ $item['value'] }}</text>
                                </g>
                            @endforeach
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Rekap Saluran Sumber Penempatan (IPK 2026) -->
            <div class="chart-card lg:col-span-2">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <p class="chart-kicker">Sumber data IPK 2026</p>
                        <h2 class="chart-title">Realisasi penempatan per saluran layanan</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">Visit, Job Fair, Walk-in Interview, BKK, CPMI/P3MI, SiapKerja & UMKM</span>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-7">
                    @foreach ($channelStats as $ch)
                        <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3.5 text-center">
                            <span class="block text-[11px] font-bold text-slate-500">{{ $ch['label'] }}</span>
                            <strong class="mt-1.5 block text-xl font-black text-[#0d5594]">{{ number_format($ch['value'], 0, ',', '.') }}</strong>
                            <span class="text-[10px] text-slate-400">orang</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Grafik Serapan per Sektor Usaha (Laporan SKSU) -->
            <div class="chart-card lg:col-span-2">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <p class="chart-kicker">Sebaran lapangan usaha</p>
                        <h2 class="chart-title">Serapan tenaga kerja per sektor usaha (Laporan SKSU)</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">6 Sektor teratas berdasarkan realisasi penempatan & TK lokal</span>
                </div>

                @php
                    $maxSector = max($sectorStats->max('placement'), 1);
                @endphp

                <div class="mt-6 space-y-4">
                    @forelse ($sectorStats as $sec)
                        @php
                            $pct = min(100, max(($sec['placement'] / $maxSector) * 100, $sec['placement'] > 0 ? 6 : 2));
                        @endphp
                        <div>
                            <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-[#0c2b52]">{{ $sec['sector'] }}</span>
                                <span class="text-slate-500">
                                    Penempatan: <strong class="text-emerald-700">{{ number_format($sec['placement'], 0, ',', '.') }}</strong>
                                    · Lowongan: <strong class="text-amber-600">{{ number_format($sec['vacancies'], 0, ',', '.') }}</strong>
                                    · TK Lokal: <strong class="text-[#0d5594]">{{ number_format($sec['workers'], 0, ',', '.') }}</strong>
                                </span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#0d5594] to-[#16a06d]" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-slate-400">Belum ada data sektor usaha yang tercatat.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Data Rekapitulasi Sektor & Jabatan SIAPkerja (Jan - Sept 2026) -->
        @if (! empty($sektorJabatan))
            @php
                $sjSummary = $sektorJabatan['summary'] ?? [];
                $sjHighlights = $sektorJabatan['highlights'] ?? [];
                $allSectorsJson = $sektorJabatan['sector_stats'] ?? [];
                $allPositionsJson = $sektorJabatan['position_stats'] ?? [];
            @endphp
            <section
                x-data="{
                    sjTab: 'ringkasan',
                    sjSearch: '',
                    sectors: @js($allSectorsJson),
                    positions: @js($allPositionsJson),
                    get filteredSectors() {
                        const q = this.sjSearch.toLowerCase().trim();
                        if (!q) return this.sectors;
                        return this.sectors.filter(s => (s.sector || '').toLowerCase().includes(q));
                    },
                    get filteredPositions() {
                        const q = this.sjSearch.toLowerCase().trim();
                        if (!q) return this.positions;
                        return this.positions.filter(p => (p.position || '').toLowerCase().includes(q));
                    }
                }"
                class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 lg:flex-row lg:items-center">
                    <div>
                        <p class="chart-kicker">Data SIAPkerja · {{ $sektorJabatan['period_label'] ?? 'Januari – September 2026' }}</p>
                        <h2 class="chart-title">Statistik Lowongan, Lamaran & Penempatan per Sektor dan Jabatan</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ $sektorJabatan['source'] ?? 'Disnaker Kota Makassar' }}</p>
                    </div>

                    <!-- Navigasi Tab -->
                    <div class="flex flex-wrap items-center gap-2 print:hidden">
                        <button type="button" @click="sjTab = 'ringkasan'"
                                :class="sjTab === 'ringkasan' ? 'bg-[#082c5c] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold transition">
                            Ringkasan & Top 10
                        </button>
                        <button type="button" @click="sjTab = 'sektor'"
                                :class="sjTab === 'sektor' ? 'bg-[#082c5c] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold transition">
                            Semua Sektor ({{ $sjSummary['total_sectors'] ?? count($allSectorsJson) }})
                        </button>
                        <button type="button" @click="sjTab = 'jabatan'"
                                :class="sjTab === 'jabatan' ? 'bg-[#082c5c] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="rounded-xl px-4 py-2 text-xs font-extrabold transition">
                            Semua Jabatan ({{ $sjSummary['total_positions'] ?? count($allPositionsJson) }})
                        </button>
                    </div>
                </div>

                <!-- 4 Ringkasan Angka SIAPkerja -->
                <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                        <span class="text-[11px] font-bold uppercase text-slate-400">Perusahaan & Sektor</span>
                        <strong class="mt-1 block text-2xl font-black text-[#0c2b52]">{{ number_format($sjSummary['total_companies'] ?? 0, 0, ',', '.') }}</strong>
                        <span class="text-[11px] text-slate-500">Perusahaan di {{ $sjSummary['total_sectors'] ?? 0 }} sektor usaha</span>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                        <span class="text-[11px] font-bold uppercase text-slate-400">Lowongan Lintas Sektor</span>
                        <strong class="mt-1 block text-2xl font-black text-amber-600">{{ number_format($sjSummary['sector_vacancies_sum'] ?? 0, 0, ',', '.') }}</strong>
                        <span class="text-[11px] text-slate-500">Dari {{ number_format($sjSummary['total_positions'] ?? 0, 0, ',', '.') }} jenis jabatan</span>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                        <span class="text-[11px] font-bold uppercase text-slate-400">Total Lamaran Masuk</span>
                        <strong class="mt-1 block text-2xl font-black text-[#0d5594]">{{ number_format($sjSummary['sector_applications_sheet_total'] ?? ($sjSummary['sector_applications_sum'] ?? 0), 0, ',', '.') }}</strong>
                        <span class="text-[11px] text-slate-500">Rasio rata-rata ~13 pelamar / lowongan</span>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                        <span class="text-[11px] font-bold uppercase text-slate-400">Tercatat Ditempatkan</span>
                        <strong class="mt-1 block text-2xl font-black text-emerald-700">{{ number_format($sjSummary['position_placed_sum'] ?? 0, 0, ',', '.') }}</strong>
                        <span class="text-[11px] text-slate-500">Terkonfirmasi pada laporan jabatan</span>
                    </div>
                </div>

                <!-- TAB 1: RINGKASAN TOP 10 -->
                <div x-show="sjTab === 'ringkasan'" class="mt-6 grid gap-6 lg:grid-cols-2">
                    <!-- Top 10 Sektor Lowongan Terbanyak -->
                    <div class="rounded-xl border border-slate-200/80 p-4">
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#0c2b52]">Top 10 Sektor — Lowongan Terbanyak</h3>
                        <div class="mt-3 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-slate-100 text-[10px] font-bold uppercase text-slate-400">
                                    <tr>
                                        <th class="py-2 pr-2">Sektor Usaha</th>
                                        <th class="px-2 py-2 text-right">Perush.</th>
                                        <th class="px-2 py-2 text-right">Lowongan</th>
                                        <th class="px-2 py-2 text-right">Pelamar</th>
                                        <th class="py-2 pl-2 text-right">Rasio</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($sjHighlights['top_sectors_by_vacancies'] ?? [] as $row)
                                        <tr>
                                            <td class="py-2 pr-2 font-bold text-slate-700">{{ $row['sector'] }}</td>
                                            <td class="px-2 py-2 text-right text-slate-500">{{ number_format($row['companies'], 0, ',', '.') }}</td>
                                            <td class="px-2 py-2 text-right font-extrabold text-amber-600">{{ number_format($row['vacancies'], 0, ',', '.') }}</td>
                                            <td class="px-2 py-2 text-right text-slate-600">{{ number_format($row['applications'], 0, ',', '.') }}</td>
                                            <td class="py-2 pl-2 text-right font-mono text-[11px] text-slate-500">1:{{ $row['competition_ratio'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Top 10 Sektor Pelamar Terbanyak -->
                    <div class="rounded-xl border border-slate-200/80 p-4">
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#0c2b52]">Top 10 Sektor — Pelamar Terbanyak</h3>
                        <div class="mt-3 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-slate-100 text-[10px] font-bold uppercase text-slate-400">
                                    <tr>
                                        <th class="py-2 pr-2">Sektor Usaha</th>
                                        <th class="px-2 py-2 text-right">Lowongan</th>
                                        <th class="px-2 py-2 text-right">Pelamar</th>
                                        <th class="py-2 pl-2 text-right">Keketatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($sjHighlights['top_sectors_by_applications'] ?? [] as $row)
                                        <tr>
                                            <td class="py-2 pr-2 font-bold text-slate-700">{{ $row['sector'] }}</td>
                                            <td class="px-2 py-2 text-right text-slate-600">{{ number_format($row['vacancies'], 0, ',', '.') }}</td>
                                            <td class="px-2 py-2 text-right font-extrabold text-[#0d5594]">{{ number_format($row['applications'], 0, ',', '.') }}</td>
                                            <td class="py-2 pl-2 text-right font-mono text-[11px] font-bold text-rose-600">1:{{ $row['competition_ratio'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Top 10 Jabatan Lowongan Terbanyak -->
                    <div class="rounded-xl border border-slate-200/80 p-4">
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#0c2b52]">Top 10 Jabatan — Kebutuhan Lowongan</h3>
                        <div class="mt-3 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-slate-100 text-[10px] font-bold uppercase text-slate-400">
                                    <tr>
                                        <th class="py-2 pr-2">Nama Jabatan</th>
                                        <th class="px-2 py-2 text-right">Lowongan</th>
                                        <th class="px-2 py-2 text-right">Pelamar</th>
                                        <th class="py-2 pl-2 text-right">Terisi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($sjHighlights['top_positions_by_vacancies'] ?? [] as $row)
                                        <tr>
                                            <td class="py-2 pr-2 font-bold text-slate-700">{{ $row['position'] }}</td>
                                            <td class="px-2 py-2 text-right font-extrabold text-amber-600">{{ number_format($row['vacancies'], 0, ',', '.') }}</td>
                                            <td class="px-2 py-2 text-right text-slate-600">{{ number_format($row['applications'], 0, ',', '.') }}</td>
                                            <td class="py-2 pl-2 text-right font-bold text-emerald-700">{{ number_format($row['placed'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Top 10 Jabatan Realisasi Penempatan Tertinggi -->
                    <div class="rounded-xl border border-slate-200/80 p-4">
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#0c2b52]">Top 10 Jabatan — Penempatan Tertinggi</h3>
                        <div class="mt-3 overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-slate-100 text-[10px] font-bold uppercase text-slate-400">
                                    <tr>
                                        <th class="py-2 pr-2">Nama Jabatan</th>
                                        <th class="px-2 py-2 text-right">Lowongan</th>
                                        <th class="px-2 py-2 text-right">Ditempatkan</th>
                                        <th class="py-2 pl-2 text-right">Fill Rate</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($sjHighlights['top_positions_by_placed'] ?? [] as $row)
                                        <tr>
                                            <td class="py-2 pr-2 font-bold text-slate-700">{{ $row['position'] }}</td>
                                            <td class="px-2 py-2 text-right text-slate-600">{{ number_format($row['vacancies'], 0, ',', '.') }}</td>
                                            <td class="px-2 py-2 text-right font-extrabold text-emerald-700">{{ number_format($row['placed'], 0, ',', '.') }}</td>
                                            <td class="py-2 pl-2 text-right font-mono text-[11px] font-bold text-emerald-700">{{ $row['fill_rate_pct'] }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: SEMUA SEKTOR (58 SEKTOR) -->
                <div x-show="sjTab === 'sektor'" x-cloak class="mt-5">
                    <div class="mb-3 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <span class="text-xs font-semibold text-slate-500">Menampilkan <strong x-text="filteredSectors.length"></strong> sektor usaha</span>
                        <input type="text" x-model="sjSearch" placeholder="Cari nama sektor (mis. Banking, Mining, IT)..."
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:border-[#0d5594] focus:outline-none sm:w-72">
                    </div>
                    <div class="max-h-96 overflow-y-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="sticky top-0 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Sektor Usaha</th>
                                    <th class="px-4 py-3 text-right">Perusahaan</th>
                                    <th class="px-4 py-3 text-right">Lowongan</th>
                                    <th class="px-4 py-3 text-right">Pelamar</th>
                                    <th class="px-4 py-3 text-right">Rasio Persaingan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="s in filteredSectors" :key="s.sector">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-2.5 font-bold text-[#0c2b52]" x-text="s.sector"></td>
                                        <td class="px-4 py-2.5 text-right text-slate-600" x-text="Number(s.companies).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right font-extrabold text-amber-600" x-text="Number(s.vacancies).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right font-bold text-[#0d5594]" x-text="Number(s.applications).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right font-mono text-slate-500" x-text="s.competition_ratio !== null ? '1 : ' + s.competition_ratio : '-'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: SEMUA JABATAN (216 JABATAN) -->
                <div x-show="sjTab === 'jabatan'" x-cloak class="mt-5">
                    <div class="mb-3 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <span class="text-xs font-semibold text-slate-500">Menampilkan <strong x-text="filteredPositions.length"></strong> jenis jabatan</span>
                        <input type="text" x-model="sjSearch" placeholder="Cari nama jabatan (mis. Kasir, Pengajar, Admin)..."
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:border-[#0d5594] focus:outline-none sm:w-72">
                    </div>
                    <div class="max-h-96 overflow-y-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="sticky top-0 bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Nama Jabatan</th>
                                    <th class="px-4 py-3 text-right">Lowongan</th>
                                    <th class="px-4 py-3 text-right">Pelamar</th>
                                    <th class="px-4 py-3 text-right">Ditempatkan</th>
                                    <th class="px-4 py-3 text-right">Fill Rate</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="p in filteredPositions" :key="p.position">
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-2.5 font-bold text-[#0c2b52]" x-text="p.position"></td>
                                        <td class="px-4 py-2.5 text-right font-extrabold text-amber-600" x-text="Number(p.vacancies).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right text-slate-600" x-text="Number(p.applications).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right font-extrabold text-emerald-700" x-text="Number(p.placed).toLocaleString('id-ID')"></td>
                                        <td class="px-4 py-2.5 text-right font-mono text-slate-500" x-text="p.fill_rate_pct + '%'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        <!-- Tabel Rekapitulasi + Filter + Detail Posisi + Aksi Verifikasi -->
        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-4 lg:flex-row lg:items-center">
                <div>
                    <p class="chart-kicker">Rekapitulasi data</p>
                    <h2 class="chart-title">Daftar laporan bulanan masuk</h2>
                </div>

                <!-- Bilah Pencarian & Filter Status -->
                <form method="GET" action="{{ route('sksu.monitoring') }}" class="flex flex-wrap items-center gap-2 print:hidden">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIB, perusahaan, kecamatan..."
                           class="w-56 rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-700 focus:border-[#0d5594] focus:outline-none">
                    <select name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-700 focus:border-[#0d5594] focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="revision" {{ request('status') === 'revision' ? 'selected' : '' }}>Perlu Revisi</option>
                    </select>
                    <button type="submit" class="rounded-xl bg-[#0d5594] px-4 py-2 text-xs font-bold text-white hover:bg-[#082c5c]">
                        Filter
                    </button>
                    @if (request()->filled('q') || request()->filled('status'))
                        <a href="{{ route('sksu.monitoring') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">NIB</th>
                            <th class="px-5 py-3.5">Nama Lembaga / Perusahaan</th>
                            <th class="px-5 py-3.5">Jenis Laporan</th>
                            <th class="px-5 py-3.5">Periode</th>
                            <th class="px-5 py-3.5">Lowongan</th>
                            <th class="px-5 py-3.5">Penempatan</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right print:hidden">Aksi & Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($reports as $r)
                            @php
                                $badgeStyle = match ($r->status) {
                                    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'revision' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-blue-50 text-[#0d5594] border-blue-200',
                                };
                                $statusLabel = match ($r->status) {
                                    'verified' => 'Terverifikasi',
                                    'revision' => 'Perlu Revisi',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-600">{{ $r->official_id ?? '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="block font-bold text-[#0c2b52]">{{ $r->organization_name ?? '-' }}</span>
                                    <span class="block text-[11px] text-slate-400">{{ $r->sector ?? '-' }} · Kec. {{ $r->district ?? '-' }}</span>
                                    @if ($r->notes)
                                        <span class="mt-0.5 block text-[11px] text-amber-700">Catatan: {{ \Illuminate\Support\Str::limit($r->notes, 60) }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $r->report_type ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ ($r->period_month ?? '-') . '/' . ($r->period_year ?? '-') }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-700">
                                    {{ (int) ($r->vacancy_count ?? 0) }}
                                    @if ($r->vacancies->count() > 0)
                                        <span class="block text-[10px] font-normal text-slate-400">{{ $r->vacancies->count() }} posisi</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-bold text-emerald-700">
                                    {{ (int) ($r->placement_count ?? 0) }}
                                    @if ($r->placement_channel)
                                        <span class="block text-[10px] font-normal text-slate-400">{{ $r->placement_channel }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $badgeStyle }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right print:hidden">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                @click="detailModal = true; detailItem = @js($r)"
                                                class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-extrabold text-[#0c2b52] transition hover:bg-slate-50">
                                            Detail
                                        </button>

                                        @if ($r->status !== 'verified')
                                            <form method="POST" action="{{ route('sksu.update-status', $r->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-emerald-700">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button"
                                                @click="revisionModal = true; selectedId = {{ $r->id }}; selectedName = @js($r->organization_name); revisionNote = @js($r->notes ?? '')"
                                                class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-1.5 text-[11px] font-extrabold text-amber-800 transition hover:bg-amber-100">
                                            Revisi
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-slate-400">Belum ada data laporan yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Modal Detail Laporan & Rincian Posisi (vacancy_items) -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 print:hidden">
        <div @click.outside="detailModal = false" class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <p class="eyebrow">Rincian Laporan Masuk</p>
                    <h3 class="mt-1 text-xl font-black text-[#0c2b52]" x-text="detailItem.organization_name"></h3>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Ref: <span class="font-mono font-bold text-slate-700" x-text="detailItem.reference_code"></span>
                        · NIB: <span class="font-mono font-bold text-slate-700" x-text="detailItem.official_id"></span>
                    </p>
                </div>
                <button type="button" @click="detailModal = false" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-500 hover:bg-slate-50">
                    Tutup ✕
                </button>
            </div>

            <div class="mt-4 grid gap-3 text-xs sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Sektor & Alamat</span>
                    <strong class="mt-1 block text-slate-800" x-text="detailItem.sector"></strong>
                    <span class="mt-0.5 block text-slate-600" x-text="`${detailItem.address || '-'} (Kec. ${detailItem.district || '-'}, Kel. ${detailItem.sub_district || '-'})`"></span>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Kontak & Periode</span>
                    <strong class="mt-1 block text-slate-800" x-text="`${detailItem.email || '-'} · ${detailItem.phone || '-'}`"></strong>
                    <span class="mt-0.5 block text-slate-600" x-text="`Periode Laporan: ${detailItem.period_month}/${detailItem.period_year}`"></span>
                </div>
            </div>

            <!-- Rincian Realisasi Penempatan (termasuk detail khusus AKAN/PMI) -->
            <template x-if="detailItem.report_type === 'placement' || detailItem.report_type === 'disability' || detailItem.placement_count > 0">
                <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50/60 p-4 text-xs">
                    <span class="block text-[11px] font-black uppercase tracking-wider text-emerald-800">Detail Realisasi Penempatan</span>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        <div>Jalur: <strong x-text="detailItem.placement_type || '-'"></strong></div>
                        <div>Saluran IPK: <strong x-text="detailItem.placement_channel || '-'"></strong></div>
                        <div>Status Kerja: <strong x-text="detailItem.employment_status || '-'"></strong></div>
                        <div>Pendidikan: <strong x-text="detailItem.placement_education || '-'"></strong></div>
                        <div>Diterima: <strong x-text="`${detailItem.male_placed || 0} L · ${detailItem.female_placed || 0} P · ${detailItem.disability_placed || 0} Disabilitas`"></strong></div>
                        <div>Lokasi: <strong x-text="detailItem.placement_location || '-'"></strong></div>
                    </div>

                    <template x-if="detailItem.placement_type === 'AKAN'">
                        <div class="mt-3 grid gap-2 border-t border-emerald-200/70 pt-3 sm:grid-cols-2">
                            <div>Program PMI: <strong class="text-[#0d5594]" x-text="detailItem.pmi_program || '-'"></strong></div>
                            <div>Kategori Sektor: <strong x-text="detailItem.pmi_sector_category || '-'"></strong></div>
                            <div class="sm:col-span-2">Nama P3MI / Agensi: <strong x-text="detailItem.p3mi_name || '-'"></strong></div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Rincian Lulusan & Pemantauan BKK -->
            <template x-if="detailItem.report_type === 'bkk'">
                <div class="mt-4 rounded-xl border border-amber-200/80 bg-amber-50/60 p-4 text-xs">
                    <span class="block text-[11px] font-black uppercase tracking-wider text-amber-800">Data Lulusan & Instrumen Pemantauan BKK</span>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        <div>Program Studi / Jurusan: <strong x-text="detailItem.study_program || '-'"></strong></div>
                        <div>Mitra BKK Disnaker: <strong x-text="detailItem.bkk_partner ? 'Terdaftar Resmi' : 'Belum Terdaftar'"></strong></div>
                        <div>No. Tanda Daftar BKK: <strong class="font-mono" x-text="detailItem.bkk_registration_number || '-'"></strong></div>
                        <div>Masa Berlaku: <strong x-text="detailItem.bkk_valid_until || '-'"></strong></div>
                        <div class="sm:col-span-2">
                            Rekap Alumni:
                            <strong x-text="`${detailItem.graduate_count || 0} Lulusan · ${detailItem.job_ready_count || 0} Siap Kerja · ${detailItem.employed_graduate_count || 0} Sudah Bekerja`"></strong>
                        </div>
                    </div>

                    <template x-if="detailItem.bkk_monitoring_checklist && detailItem.bkk_monitoring_checklist.length > 0">
                        <div class="mt-3 border-t border-amber-200/70 pt-3">
                            <span class="block text-[11px] font-bold text-amber-900">Instrumen Pemantauan yang Terpenuhi:</span>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                <template x-for="chk in detailItem.bkk_monitoring_checklist" :key="chk">
                                    <span class="rounded-lg border border-amber-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-amber-900" x-text="'✓ ' + chk"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Tabel Multi-Posisi Lowongan (vacancy_items) -->
            <div class="mt-5">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-black uppercase tracking-wider text-[#0c2b52]">Rincian Posisi Lowongan Dilaporkan</h4>
                    <span class="text-xs font-bold text-[#0d5594]" x-text="`Total: ${detailItem.vacancy_count || 0} lowongan`"></span>
                </div>

                <template x-if="detailItem.vacancies && detailItem.vacancies.length > 0">
                    <div class="mt-2.5 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-3.5 py-2.5">Nama Jabatan</th>
                                    <th class="px-3.5 py-2.5">Jumlah</th>
                                    <th class="px-3.5 py-2.5">Kuota L / P</th>
                                    <th class="px-3.5 py-2.5">Pendidikan</th>
                                    <th class="px-3.5 py-2.5">Inklusi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="v in detailItem.vacancies" :key="v.id">
                                    <tr>
                                        <td class="px-3.5 py-2.5 font-bold text-[#0c2b52]" x-text="v.position_title"></td>
                                        <td class="px-3.5 py-2.5 font-extrabold text-slate-700" x-text="v.vacancy_count"></td>
                                        <td class="px-3.5 py-2.5 text-slate-600" x-text="`${v.male_count} L / ${v.female_count} P`"></td>
                                        <td class="px-3.5 py-2.5 text-slate-600" x-text="v.education_level"></td>
                                        <td class="px-3.5 py-2.5">
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                                  :class="v.disability_inclusive ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                                  x-text="v.disability_inclusive ? 'Ya (Inklusi)' : 'Umum'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>

                <template x-if="!detailItem.vacancies || detailItem.vacancies.length === 0">
                    <p class="mt-2 rounded-xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-400">
                        Tidak ada rincian posisi lowongan pada jenis laporan ini.
                    </p>
                </template>
            </div>

            <template x-if="detailItem.vacancy_requirements">
                <div class="mt-4 rounded-xl bg-slate-50 p-3.5 text-xs">
                    <span class="block text-[11px] font-bold uppercase text-slate-400">Persyaratan Ringkas</span>
                    <p class="mt-1 text-slate-700" x-text="detailItem.vacancy_requirements"></p>
                </div>
            </template>

            <template x-if="detailItem.notes">
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs">
                    <span class="block text-[11px] font-bold uppercase text-amber-800">Catatan Laporan / Verifikator</span>
                    <p class="mt-1 text-amber-900" x-text="detailItem.notes"></p>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal Input Catatan Revisi -->
    <div x-show="revisionModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 print:hidden">
        <div @click.outside="revisionModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <p class="eyebrow">Tindak lanjut verifikator</p>
            <h3 class="mt-1 text-lg font-black text-[#0c2b52]">Catatan Revisi Laporan</h3>
            <p class="mt-1 text-xs text-slate-500">Lembaga: <strong x-text="selectedName" class="text-slate-700"></strong></p>

            <form method="POST" :action="`/monitoring/${selectedId}/status`" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="revision">
                <label class="field">
                    <span>Alasan / Detail Perbaikan *</span>
                    <textarea name="notes" x-model="revisionNote" rows="3" required placeholder="Contoh: Mohon sesuaikan jumlah penempatan AKL dengan bukti tanda terima kerja."></textarea>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="revisionModal = false" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-extrabold text-[#082c5c] hover:bg-amber-400">
                        Simpan Status Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection