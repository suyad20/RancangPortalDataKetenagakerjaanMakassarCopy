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

    $barCompare = [
        ['label' => 'Pekerja lokal', 'value' => $allReports->sum('local_workers'), 'color' => '#0d5594'],
        ['label' => 'Lowongan dibuka', 'value' => $totalVacancies, 'color' => '#f5a20a'],
        ['label' => 'Penempatan', 'value' => $totalPlacement, 'color' => '#16a06d'],
        ['label' => 'Disabilitas', 'value' => $totalDisability, 'color' => '#7c4bd4'],
    ];

    $currentYear = (int) date('Y');
    $yearly = collect(range($currentYear - 5, $currentYear))->map(fn ($year) => [
        'year' => $year,
        'value' => $allReports->where('period_year', $year)->sum('placement_count'),
    ])->values();
@endphp

<!-- 1. DITAMBAH x-data UNTUK MODAL REVISI -->
<main x-data="{ revisionModal: false, selectedId: null, selectedName: '', revisionNote: '' }" class="min-h-[calc(100vh-76px)] bg-[#f4f7fb]">
    <div class="mx-auto max-w-[1240px] px-5 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Ruang kerja admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-[#0c2b52]">Monitoring & evaluasi</h1>
                <p class="mt-2 text-sm text-slate-500">Rekapitulasi data Bidang Penta Disnaker Kota Makassar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 print:hidden">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-[#0c2b52] shadow-sm hover:bg-slate-50">
                    Cetak Laporan
                </button>
                <a href="{{ route('sksu.form') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#082c5c] px-5 py-3 text-sm font-bold text-white">
                    <x-icon name="form" class="size-4" /> Input laporan baru
                </a>
            </div>
        </div>

        <!-- 2. DITAMBAH NOTIFIKASI SUKSES VERIFIKASI / REVISI -->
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

        <!-- 4 Kartu Grafik -->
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
        </section>

        <!-- 3. TABEL REKAPITULASI + TOMBOL VERIFIKASI & REVISI -->
        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-4">
                <p class="chart-kicker">Rekapitulasi data</p>
                <h2 class="chart-title">Daftar laporan bulanan masuk</h2>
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
                            <th class="px-5 py-3.5 text-right print:hidden">Aksi Verifikasi</th>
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
                                    @if ($r->notes)
                                        <span class="mt-0.5 block text-[11px] text-slate-400">Catatan: {{ \Illuminate\Support\Str::limit($r->notes, 60) }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $r->report_type ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ ($r->period_month ?? '-') . '/' . ($r->period_year ?? '-') }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-700">{{ (int) ($r->vacancy_count ?? 0) }}</td>
                                <td class="px-5 py-3.5 font-bold text-emerald-700">{{ (int) ($r->placement_count ?? 0) }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $badgeStyle }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right print:hidden">
                                    <div class="inline-flex items-center justify-end gap-1.5">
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