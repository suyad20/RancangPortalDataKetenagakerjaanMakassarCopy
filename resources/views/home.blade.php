@extends('layouts.sksu')

@section('title', 'SKSU — SiapKerja Service Unit Kota Makassar')

@section('content')
    @php
        $services = [
            ['icon' => 'building', 'title' => 'Profil & WLKP', 'copy' => 'Pendataan profil usaha dan wajib lapor ketenagakerjaan.', 'type' => 'company', 'tone' => 'blue'],
            ['icon' => 'briefcase', 'title' => 'Lowongan & Penempatan', 'copy' => 'Laporkan kebutuhan tenaga kerja dan realisasi penempatan.', 'type' => 'vacancies', 'tone' => 'green'],
            ['icon' => 'university', 'title' => 'Universitas & BKK', 'copy' => 'Data lulusan baru, BKK, atau lowongan tenaga pendukung.', 'type' => 'university', 'tone' => 'orange'],
            ['icon' => 'users', 'title' => 'Fresh Graduate', 'copy' => 'Rekap lulusan, kesiapan kerja, dan status penyerapan alumni.', 'type' => 'graduates', 'tone' => 'purple'],
            ['icon' => 'access', 'title' => 'Penempatan Disabilitas', 'copy' => 'Pendataan kuota dan penyerapan tenaga kerja disabilitas.', 'type' => 'disability', 'tone' => 'red'],
            ['icon' => 'chart', 'title' => 'Survei TKA', 'copy' => 'Pelaporan penggunaan dan pendampingan tenaga kerja asing.', 'type' => 'foreign-workers', 'tone' => 'cyan'],
        ];

        $steps = [
            ['01', 'Pilih kategori', 'Tentukan jenis lembaga dan tujuan pelaporan.'],
            ['02', 'Lengkapi data', 'Hanya bidang yang relevan yang akan ditampilkan.'],
            ['03', 'Diverifikasi', 'Admin Disnaker memeriksa laporan di ruang kerja aman.'],
        ];
    @endphp

    <main class="bg-white text-slate-900">
        <section class="hero-grid relative overflow-hidden bg-[#082c5c] text-white">
            <div class="absolute -right-24 -top-32 size-[480px] rounded-full bg-[#ff9d17]/15 blur-3xl"></div>
            <div
                class="mx-auto grid min-h-[500px] max-w-[1240px] items-center gap-10 px-5 py-16 lg:grid-cols-[1.15fr_.85fr]">
                <div class="relative z-10">
                    <div
                        class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold tracking-[.16em] text-[#ffd27b]">
                        <span class="size-2 rounded-full bg-[#ffad1b]"></span> PUSAT DATA KETENAGAKERJAAN TERPADU
                    </div>
                    <h1 class="max-w-3xl text-4xl font-black leading-[1.08] tracking-[-.035em] sm:text-6xl">
                        Data terhubung.<br><span class="text-[#ffb421]">Keputusan lebih cepat.</span>
                    </h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-blue-100 sm:text-lg">
                        SiapKerja Service Unit menyatukan pelaporan perusahaan, data lulusan, lowongan, penempatan, BKK,
                        TKA, dan tenaga kerja disabilitas di Kota Makassar.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('sksu.form') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#ffad1b] px-6 py-3.5 text-sm font-extrabold text-[#082c5c] shadow-xl shadow-black/15 transition hover:-translate-y-0.5 hover:bg-[#ffc047]">
                            Mulai pengisian data <x-icon name="arrow" class="size-4" />
                        </a>
                        @auth
                            @if (in_array(auth()->user()->role, ['super_admin', 'admin_penta']))
                                <a href="{{ route('sksu.monitoring') }}"
                                    class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-6 py-3.5 text-sm font-bold transition hover:bg-white/15">
                                    Lihat monitoring
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                <div class="relative hidden min-h-[330px] lg:block">
                    <div class="absolute inset-0 rotate-3 rounded-[36px] border border-white/10 bg-white/5"></div>
                    <div
                        class="absolute inset-5 -rotate-2 overflow-hidden rounded-[30px] border border-white/10 bg-[#061d3d] shadow-2xl">
                        <img src="{{ asset('sksu-logo.png') }}" alt="Logo SKSU SiapKerja Service Unit"
                            class="h-full w-full object-cover opacity-90">
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-[1240px] px-5 py-16">
            <div class="mb-9 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow">Direktori layanan</p>
                    <h2 class="mt-2 text-3xl font-black tracking-tight text-[#0c2b52]">Pilih data yang ingin Anda laporkan
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">Setiap jenis lembaga mendapatkan formulir
                        yang sesuai—tanpa bidang yang tidak relevan.</p>
                </div>
                <span class="text-sm font-semibold text-slate-400">6 kelompok layanan</span>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <a href="{{ route('sksu.form', ['type' => $service['type']]) }}" class="service-card group">
                        <span class="service-icon service-{{ $service['tone'] }}">
                            <x-icon name="{{ $service['icon'] }}" class="size-6" />
                        </span>
                        <h3 class="mt-6 text-lg font-extrabold text-[#112d51]">{{ $service['title'] }}</h3>
                        <p class="mt-2 min-h-12 text-sm leading-6 text-slate-500">{{ $service['copy'] }}</p>
                        <span class="mt-6 flex items-center gap-2 text-sm font-bold text-[#0d5594]">
                            Isi formulir <x-icon name="arrow" class="size-4 transition group-hover:translate-x-1" />
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="border-y border-slate-200 bg-white">
            <div class="mx-auto grid max-w-[1240px] gap-8 px-5 py-12 sm:grid-cols-3">
                @foreach ($steps as [$number, $title, $copy])
                    <div class="flex gap-4">
                        <span class="text-3xl font-black text-[#f6a313]">{{ $number }}</span>
                        <div>
                            <h3 class="font-extrabold text-[#0c2b52]">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-6 text-slate-500">{{ $copy }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <footer class="bg-[#061d3d] text-blue-100">
            <div class="mx-auto flex max-w-[1240px] flex-col justify-between gap-3 px-5 py-8 text-xs sm:flex-row">
                <span>© 2026 Dinas Ketenagakerjaan Kota Makassar · Bidang Penta</span>
                <span>SKSU · Satu data untuk kesempatan kerja yang lebih luas</span>
            </div>
        </footer>
    </main>
@endsection