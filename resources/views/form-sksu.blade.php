@extends('layouts.sksu')

@section('title', 'Formulir Terpadu SKSU — Disnaker Kota Makassar')

@section('content')
<main class="form-page-grid min-h-[calc(100vh-76px)] px-5 py-12">
    <div class="mx-auto mb-9 max-w-[1040px]">
        <p class="eyebrow">Formulir terpadu SKSU</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-[#0c2b52]">Pelaporan data ketenagakerjaan</h1>
        <p class="mt-2 text-sm text-slate-500">Satu alur yang menyesuaikan kebutuhan perusahaan, sekolah, universitas, dan lembaga.</p>
    </div>

    @if (session('submitted_ok'))
        <div class="mx-auto max-w-2xl rounded-[28px] border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-slate-200/60 sm:p-12">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                <x-icon name="check" class="size-8" />
            </span>
            <p class="eyebrow mt-6">Pengiriman berhasil</p>
            <h1 class="mt-2 text-3xl font-black text-[#0c2b52]">Terima kasih atas laporan Anda</h1>
            <p class="mx-auto mt-4 max-w-lg text-sm leading-7 text-slate-500">{{ session('submitted_message') }}</p>
            <div class="mx-auto mt-6 max-w-sm rounded-xl bg-[#f3f7fb] px-5 py-4">
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nomor referensi</span>
                <strong class="mt-1 block text-lg text-[#0d5594]">{{ session('submitted_reference') }}</strong>
            </div>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600">← Kembali ke Portal SKSU</a>
                <a href="{{ route('sksu.form') }}" class="rounded-xl bg-[#082c5c] px-5 py-3 text-sm font-bold text-white">Kirim laporan lain</a>
            </div>
        </div>
    @else
        <div class="mx-auto max-w-[1040px]" x-data="sksuFormWizard()">
            <!-- Top Navigation & Stepper -->
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 shadow-sm hover:bg-slate-50">
                    ← Kembali ke Beranda SKSU
                </a>
                <div class="flex items-center gap-2">
                    <template x-for="item in [1, 2, 3]" :key="item">
                        <div class="flex items-center gap-2">
                            <span class="grid size-8 place-items-center rounded-full text-xs font-black"
                                  :class="step >= item ? 'bg-[#0d5594] text-white' : 'bg-slate-200 text-slate-500'">
                                <template x-if="step > item"><x-icon name="check" class="size-4" /></template>
                                <template x-if="step <= item"><span x-text="item"></span></template>
                            </span>
                            <span x-show="item < 3" class="h-1 w-8 rounded-full sm:w-16"
                                  :class="step > item ? 'bg-[#0d5594]' : 'bg-slate-200'"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- STEP 1: PILIH LEMBAGA -->
            <section x-show="step === 1" class="form-panel">
                <p class="eyebrow">Langkah 1 dari 3</p>
                <h1 class="form-title">Anda mewakili lembaga apa?</h1>
                <p class="form-copy">Pilihan ini menentukan formulir yang paling relevan untuk Anda.</p>
                <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="org in organizations" :key="org.value">
                        <button type="button" @click="organizationType = org.value; reportType = ''; step = 2" class="choice-card text-left">
                            <span class="grid size-11 place-items-center rounded-xl bg-blue-50 text-[#0d5594]">
                                <x-icon name="building" class="size-5" />
                            </span>
                            <strong class="mt-4 block text-base text-[#112d51]" x-text="org.title"></strong>
                            <span class="mt-1 block text-sm leading-5 text-slate-500" x-text="org.copy"></span>
                        </button>
                    </template>
                </div>
            </section>

            <!-- STEP 2: PILIH JENIS LAPORAN -->
            <section x-show="step === 2" x-cloak class="form-panel">
                <button type="button" @click="step = 1" class="mb-5 text-sm font-bold text-[#0d5594]">← Ganti jenis lembaga</button>
                <p class="eyebrow">Langkah 2 dari 3</p>
                <h1 class="form-title">Data apa yang ingin dilaporkan?</h1>
                <p class="form-copy">Pilih jenis pelaporan bulanan atau ajukan pembaruan profil.</p>
                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <template x-for="option in currentOptions" :key="option.value">
                        <button type="button"
                                @click="reportType = option.value; if (option.value === 'disability') { placementType = 'AKSUS'; } else if (placementType === 'AKSUS') { placementType = 'AKL'; onPlacementTypeChange(); } step = 3"
                                class="choice-card flex items-start gap-4 text-left">
                            <span class="mt-1 grid size-9 shrink-0 place-items-center rounded-full border-2 border-blue-100 text-[#0d5594]">
                                <x-icon name="arrow" class="size-4" />
                            </span>
                            <span>
                                <strong class="block text-base text-[#112d51]" x-text="option.title"></strong>
                                <span class="mt-1 block text-sm text-slate-500" x-text="option.copy"></span>
                            </span>
                        </button>
                    </template>
                </div>
            </section>

            <!-- STEP 3: FORMULIR LENGKAP -->
            <form x-show="step === 3" x-cloak action="{{ route('sksu.store') }}" method="POST" class="form-panel">
                @csrf
                <input type="hidden" name="organizationType" :value="organizationType">
                <input type="hidden" name="reportType" :value="reportType">
                <input type="hidden" name="vacancyItemsJson" :value="JSON.stringify(vacancyItems)">

                <!-- Datalist Saran 215 Jabatan Baku Disnaker 2026 -->
                <datalist id="jabatanBakuList">
                    <template x-for="pos in sektorJabatanData.positions" :key="pos">
                        <option :value="pos"></option>
                    </template>
                </datalist>

                <div class="mb-5 flex flex-wrap items-center gap-4">
                    <button type="button" @click="step = 2" class="text-sm font-bold text-[#0d5594]">← Ganti jenis laporan</button>
                    <span class="text-slate-300">|</span>
                    <button type="button" @click="step = 1" class="text-xs font-semibold text-slate-500 hover:text-[#0d5594]">Ganti jenis lembaga</button>
                </div>

                <div class="flex items-start gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-emerald-700">
                        <x-icon name="form" class="size-6" />
                    </span>
                    <div>
                        <p class="eyebrow">Langkah 3 dari 3</p>
                        <h1 class="form-title mt-1" x-text="reportType === 'profile-change' ? 'Permohonan Perubahan Data Profil' : 'Lengkapi Laporan Bulanan'"></h1>
                        <p class="form-copy">Masukkan NIB lalu klik Cek NIB untuk mengisi otomatis data perusahaan yang sudah terdaftar.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <fieldset class="form-section">
                    <legend>Identitas Lembaga & Periode Laporan</legend>
                    <div class="form-grid">
                        <div class="field sm:col-span-2">
                            <span>NIB / Nomor Identitas Resmi *</span>
                            <div class="flex gap-2">
                                <input name="officialId" x-model="nib" @input="nibStatus = 'idle'" placeholder="Contoh: 1234567890123" required>
                                <button type="button" @click="handleCheckNib()" :disabled="nibStatus === 'loading'"
                                        class="shrink-0 rounded-xl bg-[#0d5594] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#082c5c]">
                                    <span x-text="nibStatus === 'loading' ? 'Mencari...' : 'Cek NIB'"></span>
                                </button>
                            </div>
                            <p x-show="nibStatus === 'found'" class="mt-1 text-xs font-semibold text-emerald-700">
                                ✓ NIB ditemukan! Data profil otomatis diisi. Jika ada perubahan nama/alamat, pilih menu "Permohonan Perubahan Profil".
                            </p>
                            <p x-show="nibStatus === 'new'" class="mt-1 text-xs font-semibold text-amber-700">
                                • NIB belum terdaftar di database SKSU. Silakan lengkapi profil perusahaan di bawah ini.
                            </p>
                        </div>

                        <label class="field">
                            <span>Nama Lembaga / Perusahaan *</span>
                            <input name="organizationName" x-model="orgName" :readonly="isLockedExisting" required>
                        </label>

                        <label class="field">
                            <span>Sektor / Bidang Usaha *</span>
                            <select name="sector" x-model="sector" :disabled="isLockedExisting"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744] disabled:bg-slate-100" required>
                                <option value="">-- Pilih Sektor / Bidang Usaha --</option>
                                <template x-if="sector && !sektorJabatanData.sectors.includes(sector)">
                                    <option :value="sector" x-text="sector"></option>
                                </template>
                                <template x-for="sec in sektorJabatanData.sectors" :key="sec">
                                    <option :value="sec" x-text="sec"></option>
                                </template>
                            </select>
                            <template x-if="isLockedExisting">
                                <input type="hidden" name="sector" :value="sector">
                            </template>
                        </label>

                        <label class="field">
                            <span>Kecamatan (Kota Makassar) *</span>
                            <select name="district" x-model="district" @change="subDistrict = ''" :disabled="isLockedExisting"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744] disabled:bg-slate-100" required>
                                <option value="">-- Pilih Kecamatan --</option>
                                <template x-for="kec in Object.keys(wilayahData.makassar)" :key="kec">
                                    <option :value="kec" x-text="kec"></option>
                                </template>
                            </select>
                            <template x-if="isLockedExisting">
                                <input type="hidden" name="district" :value="district">
                            </template>
                        </label>

                        <label class="field">
                            <span>Kelurahan *</span>
                            <select name="subDistrict" x-model="subDistrict" :disabled="isLockedExisting || !district"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744] disabled:bg-slate-100" required>
                                <option value="">-- Pilih Kelurahan --</option>
                                <template x-for="kel in availableOrgSubDistricts" :key="kel">
                                    <option :value="kel" x-text="kel"></option>
                                </template>
                            </select>
                            <template x-if="isLockedExisting">
                                <input type="hidden" name="subDistrict" :value="subDistrict">
                            </template>
                        </label>

                        <label class="field">
                            <span>Email Resmi / HRD *</span>
                            <input name="email" type="email" x-model="email" required>
                        </label>

                        <label class="field">
                            <span>Nomor Telepon / WhatsApp *</span>
                            <input name="phone" type="tel" x-model="phone" required>
                        </label>

                        <label class="field">
                            <span>Bulan Pelaporan *</span>
                            <select name="periodMonth" class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]" required>
                                @foreach (['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ date('m') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="field">
                            <span>Tahun Pelaporan *</span>
                            <input name="periodYear" type="number" value="{{ date('Y') }}" required>
                        </label>

                        <label class="field sm:col-span-2">
                            <span>Alamat Operasional di Makassar *</span>
                            <textarea name="address" rows="2" x-model="address" :readonly="isLockedExisting" placeholder="Jalan, nomor gedung, RT/RW" required></textarea>
                        </label>
                    </div>
                </fieldset>

                <!-- Rekapitulasi Tenaga Kerja -->
                <fieldset x-show="['profile', 'foreign-workers', 'disability'].includes(reportType)" class="form-section">
                    <legend>Rekapitulasi Tenaga Kerja</legend>
                    <div class="form-grid">
                        <label class="field">
                            <span>Total Tenaga Kerja Lokal</span>
                            <input name="localWorkers" type="number" min="0" value="0">
                        </label>
                        <label x-show="reportType === 'foreign-workers'" class="field">
                            <span>Total Tenaga Kerja Asing (TKA)</span>
                            <input name="foreignWorkers" type="number" min="0" value="0">
                        </label>
                        <label x-show="['profile', 'disability'].includes(reportType)" class="field">
                            <span>Total Pekerja Disabilitas</span>
                            <input name="disabledWorkers" type="number" min="0" value="0">
                        </label>
                    </div>
                </fieldset>

                <!-- Info Lowongan Kerja (Multi-Posisi + Datalist Jabatan Baku) -->
                <fieldset x-show="reportType === 'vacancies'" class="form-section">
                    <div class="mb-4 flex items-center justify-between">
                        <legend class="!mb-0">Daftar Posisi Lowongan Dibuka</legend>
                        <button type="button" @click="addVacancyRow()" class="rounded-xl bg-[#0d5594] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#082c5c]">
                            + Tambah Posisi Jabatan
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(row, idx) in vacancyItems" :key="idx">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <span class="text-xs font-black uppercase tracking-wider text-[#0d5594]" x-text="'Posisi #' + (idx + 1)"></span>
                                    <button type="button" x-show="vacancyItems.length > 1" @click="removeVacancyRow(idx)" class="text-xs font-bold text-red-600 hover:underline">
                                        Hapus posisi
                                    </button>
                                </div>
                                <div class="form-grid">
                                    <label class="field">
                                        <span>Nama Jabatan / Posisi *</span>
                                        <input list="jabatanBakuList" x-model="row.positionTitle" placeholder="Ketik atau pilih jabatan (misal: Staf Administrasi, Barista)" :required="reportType === 'vacancies'">
                                    </label>
                                    <label class="field">
                                        <span>Jumlah Lowongan Dibuka *</span>
                                        <input type="number" min="1" x-model.number="row.vacancyCount" :required="reportType === 'vacancies'">
                                    </label>
                                    <label class="field">
                                        <span>Kuota Laki-laki</span>
                                        <input type="number" min="0" x-model.number="row.maleCount">
                                    </label>
                                    <label class="field">
                                        <span>Kuota Perempuan</span>
                                        <input type="number" min="0" x-model.number="row.femaleCount">
                                    </label>
                                    <label class="field">
                                        <span>Kualifikasi Pendidikan</span>
                                        <select x-model="row.educationLevel" class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="SD/SMP">SD / SMP</option>
                                            <option value="SMA/SMK">SMA / SMK Sederajat</option>
                                            <option value="D3">Diploma (D1 - D3)</option>
                                            <option value="S1">Sarjana (S1 / D4)</option>
                                            <option value="S2">Pascasarjana (S2 / S3)</option>
                                            <option value="Semua Jenjang">Semua Jenjang</option>
                                        </select>
                                    </label>
                                    <label class="flex items-center gap-3 self-end rounded-xl border border-slate-200 bg-white p-3 text-xs font-bold text-[#173352]">
                                        <input type="checkbox" x-model="row.disabilityInclusive" class="size-4 accent-[#0d5594]">
                                        Terbuka untuk Disabilitas (Inklusi)
                                    </label>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4">
                        <label class="field">
                            <span>Persyaratan Ringkas / Uraian Umum</span>
                            <textarea name="vacancyRequirements" rows="3" placeholder="Tuliskan syarat umum seperti pengalaman kerja, sertifikasi, atau dokumen lamaran"></textarea>
                        </label>
                    </div>
                </fieldset>

                <!-- Realisasi Penempatan (Wilayah Berjenjang + Detail Khusus AKAN/PMI) -->
                <fieldset x-show="reportType === 'placement' || reportType === 'disability'" class="form-section">
                    <legend>Realisasi Penempatan Tenaga Kerja</legend>
                    <div class="form-grid">
                        <label class="field sm:col-span-2">
                            <span>Jalur / Kategori Penempatan *</span>
                            <select name="placementType" x-model="placementType" @change="onPlacementTypeChange()"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                <option value="AKL">AKL — Antar Kerja Lokal (Dalam Kota Makassar)</option>
                                <option value="AKAD">AKAD — Antar Kerja Antar Daerah (Luar Makassar)</option>
                                <option value="AKAN">AKAN — Antar Kerja Antar Negara (Pekerja Migran Indonesia / PMI)</option>
                                <option value="AKSUS">AKSUS — Penempatan Khusus / Penyandang Disabilitas</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Sumber / Saluran Penempatan (IPK) *</span>
                            <select name="placementChannel" x-model="placementChannel"
                                    :required="['placement', 'disability'].includes(reportType)"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                <option value="Visit Perusahaan">Visit Perusahaan / Rekrutmen Mandiri</option>
                                <option value="Job Fair">Job Fair Disnaker Makassar</option>
                                <option value="Walk-in Interview">Walk-in Interview</option>
                                <option value="BKK">Bursa Kerja Khusus (BKK Sekolah/Kampus)</option>
                                <option value="CPMI / P3MI">CPMI / P3MI (Penempatan Luar Negeri)</option>
                                <option value="SiapKerja">Portal SIAPkerja Kemnaker</option>
                                <option value="Koperasi / UMKM">Koperasi & UMKM</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Status Hubungan Kerja *</span>
                            <select name="employmentStatus" x-model="employmentStatus"
                                    :required="['placement', 'disability'].includes(reportType)"
                                    class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                <option value="Kontrak / PKWT">Kontrak (PKWT)</option>
                                <option value="Probation / Percobaan">Masa Percobaan (Probation)</option>
                                <option value="Tetap / PKWTT">Karyawan Tetap (PKWTT)</option>
                                <option value="Magang / Harian Lepas">Pemagangan / Harian Lepas</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Jumlah Diterima Laki-laki</span>
                            <input name="malePlaced" type="number" min="0" value="0">
                        </label>
                        <label class="field">
                            <span>Jumlah Diterima Perempuan</span>
                            <input name="femalePlaced" type="number" min="0" value="0">
                        </label>
                        <label class="field">
                            <span>Jumlah Diterima Penyandang Disabilitas</span>
                            <input name="disabilityPlaced" type="number" min="0" value="0">
                        </label>
                        <label class="field">
                            <span>Mayoritas Jenjang Pendidikan Diterima</span>
                            <select name="placementEducation" class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                <option value="SD/SMP">SD / SMP</option>
                                <option value="SMA/SMK" selected>SMA / SMK Sederajat</option>
                                <option value="D3">Diploma (D1 - D3)</option>
                                <option value="S1">Sarjana (S1 / D4)</option>
                                <option value="S2">Pascasarjana (S2 / S3)</option>
                            </select>
                        </label>

                        <!-- Jika Jalur AKAN (Luar Negeri / PMI) -->
                        <template x-if="placementType === 'AKAN'">
                            <div class="sm:col-span-2 rounded-2xl border border-sky-200 bg-sky-50/70 p-4">
                                <p class="mb-3 text-xs font-black uppercase tracking-wider text-[#0d5594]">
                                    Rincian Penempatan Pekerja Migran Indonesia (PMI)
                                </p>
                                <div class="form-grid !mt-0">
                                    <label class="field">
                                        <span>Negara Tujuan Penempatan (PMI) *</span>
                                        <select name="placementCountry" x-model="placementCountry" :required="['placement', 'disability'].includes(reportType) && placementType === 'AKAN'"
                                                class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="">-- Pilih Negara Penempatan --</option>
                                            <template x-for="country in wilayahData.countries" :key="country">
                                                <option :value="country" x-text="country"></option>
                                            </template>
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span>Program Penempatan PMI *</span>
                                        <select name="pmiProgram" x-model="pmiProgram" :required="['placement', 'disability'].includes(reportType) && placementType === 'AKAN'"
                                                class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="G to G Jepang">G to G Jepang (JICWELS / Perawat & Care Worker)</option>
                                            <option value="BA Jerman">G to G Jerman (BA Jerman / Triple Win)</option>
                                            <option value="CBT Umum">G to G Korea Selatan (CBT Umum / HRDK)</option>
                                            <option value="SSW">SSW (Specified Skilled Worker — Jepang)</option>
                                            <option value="P to P">P to P (Private to Private / Melalui P3MI)</option>
                                            <option value="Reguler">Reguler / Mandiri</option>
                                            <option value="Awak Kapal Niaga Migran">Perseorangan / Awak Kapal Niaga Migran (Pelaut)</option>
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span>Kategori Sektor Pekerjaan PMI *</span>
                                        <select name="pmiSectorCategory" x-model="pmiSectorCategory" :required="['placement', 'disability'].includes(reportType) && placementType === 'AKAN'"
                                                class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="Formal (Pemberi Kerja Berbadan Hukum)">Formal (Pemberi Kerja Berbadan Hukum)</option>
                                            <option value="Informal (Perseorangan / Rumah Tangga)">Informal (Perseorangan / Rumah Tangga)</option>
                                            <option value="Awak Kapal Niaga Migran">Awak Kapal Niaga Migran</option>
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span>Nama P3MI / Agensi Penempatan *</span>
                                        <input name="p3miName" x-model="p3miName"
                                               placeholder="Contoh: PT Bahrindo Mahdi / Direktorat Penempatan Pemerintah / Perseorangan"
                                               :required="['placement', 'disability'].includes(reportType) && placementType === 'AKAN'">
                                    </label>
                                </div>
                            </div>
                        </template>

                        <!-- Jika Jalur AKL, AKAD, atau AKSUS (Dalam Negeri) -->
                        <template x-if="placementType !== 'AKAN'">
                            <div class="form-grid sm:col-span-2 !mt-0">
                                <label class="field">
                                    <span>Provinsi Penempatan *</span>
                                    <select name="placementProvince" x-model="placementProvince"
                                            @change="placementRegency = ''; placementDistrict = ''; placementSubDistrict = ''"
                                            :disabled="placementType === 'AKL'"
                                            class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744] disabled:bg-slate-100">
                                        <option value="">-- Pilih Provinsi --</option>
                                        <template x-for="prov in Object.keys(wilayahData.provinces)" :key="prov">
                                            <option :value="prov" x-text="prov"></option>
                                        </template>
                                    </select>
                                    <template x-if="placementType === 'AKL'">
                                        <input type="hidden" name="placementProvince" value="Sulawesi Selatan">
                                    </template>
                                </label>

                                <label class="field">
                                    <span>Kabupaten / Kota Penempatan *</span>
                                    <select name="placementRegency" x-model="placementRegency"
                                            @change="placementDistrict = ''; placementSubDistrict = ''"
                                            :disabled="placementType === 'AKL' || !placementProvince"
                                            class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744] disabled:bg-slate-100">
                                        <option value="">-- Pilih Kabupaten / Kota --</option>
                                        <template x-for="reg in availableRegencies" :key="reg">
                                            <option :value="reg" x-text="reg"></option>
                                        </template>
                                    </select>
                                    <template x-if="placementType === 'AKL'">
                                        <input type="hidden" name="placementRegency" value="Kota Makassar">
                                    </template>
                                </label>

                                <label class="field">
                                    <span>Kecamatan Penempatan *</span>
                                    <template x-if="placementRegency === 'Kota Makassar'">
                                        <select name="placementDistrict" x-model="placementDistrict" @change="placementSubDistrict = ''"
                                                class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="">-- Pilih Kecamatan Makassar --</option>
                                            <template x-for="kec in Object.keys(wilayahData.makassar)" :key="kec">
                                                <option :value="kec" x-text="kec"></option>
                                            </template>
                                        </select>
                                    </template>
                                    <template x-if="placementRegency !== 'Kota Makassar'">
                                        <input type="text" name="placementDistrict" x-model="placementDistrict" placeholder="Nama Kecamatan">
                                    </template>
                                </label>

                                <label class="field">
                                    <span>Kelurahan / Desa Penempatan</span>
                                    <template x-if="placementRegency === 'Kota Makassar' && placementDistrict">
                                        <select name="placementSubDistrict" x-model="placementSubDistrict"
                                                class="w-full rounded-[.8rem] border border-[#dbe3ec] bg-white px-4 py-[.85rem] text-sm text-[#0f2744]">
                                            <option value="">-- Pilih Kelurahan --</option>
                                            <template x-for="kel in availableSubDistricts" :key="kel">
                                                <option :value="kel" x-text="kel"></option>
                                            </template>
                                        </select>
                                    </template>
                                    <template x-if="placementRegency !== 'Kota Makassar' || !placementDistrict">
                                        <input type="text" name="placementSubDistrict" x-model="placementSubDistrict" placeholder="Nama Kelurahan / Desa">
                                    </template>
                                </label>
                            </div>
                        </template>
                    </div>
                </fieldset>

                <!-- Data Lulusan & Pemantauan BKK (Universitas / SMK) -->
                <fieldset x-show="reportType === 'bkk'" class="form-section">
                    <legend>Data Lulusan & Pemantauan Bursa Kerja Khusus (BKK)</legend>
                    <div class="form-grid">
                        <label class="field">
                            <span>Program Studi / Kompetensi Keahlian *</span>
                            <input name="studyProgram" placeholder="Contoh: Teknik Informatika / Teknik Komputer & Jaringan" :required="reportType === 'bkk'">
                        </label>
                        <label class="field">
                            <span>Jumlah Fresh Graduate</span>
                            <input name="graduateCount" type="number" min="0" value="0">
                        </label>
                        <label class="field">
                            <span>Lulusan Siap Kerja</span>
                            <input name="jobReadyCount" type="number" min="0" value="0">
                        </label>
                        <label class="field">
                            <span>Lulusan Sudah Bekerja</span>
                            <input name="employedGraduateCount" type="number" min="0" value="0">
                        </label>

                        <label class="field">
                            <span>Nomor Izin LPTKS / Tanda Daftar BKK</span>
                            <input name="bkkRegistrationNumber" x-model="bkkRegistrationNumber" placeholder="Contoh: 560/124/DISNAKER-BKK/2026">
                        </label>
                        <label class="field">
                            <span>Masa Berlaku Tanda Daftar BKK</span>
                            <input type="date" name="bkkValidUntil" x-model="bkkValidUntil">
                        </label>

                        <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm font-bold text-[#173352] sm:col-span-2">
                            <input type="checkbox" name="bkkPartner" value="1" class="size-5 accent-[#0d5594]"> Terdaftar resmi sebagai mitra BKK Disnaker Kota Makassar
                        </label>

                        <!-- Checklist Instrumen Pemantauan BKK 2026 -->
                        <div class="sm:col-span-2 rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                            <span class="block text-xs font-black uppercase tracking-wider text-[#0c2b52]">
                                Kelengkapan Instrumen Pemantauan BKK (Centang yang Sudah Ada)
                            </span>
                            <p class="mt-1 text-xs text-slate-500">Sesuai lembar Pemantauan LPTKS/BKK Bidang Penta Disnaker Kota Makassar.</p>
                            <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                @foreach ([
                                    'Legalitas & SK Pendirian BKK',
                                    'Struktur Organisasi & Kelengkapan Personil',
                                    'Sekretariat / Kantor & Sarana Prasarana',
                                    'SOP Bursa Kerja & Layanan Informasi Pasar Kerja',
                                    'Kemitraan Perusahaan / Link & Match IDUKA',
                                    'Program Kerja BKK & Penyuluhan Jabatan',
                                    'Database & Tracer Alumni (Penelusuran Lulusan)',
                                    'Pelaporan & Evaluasi Kegiatan ke Disnaker',
                                ] as $instrument)
                                    <label class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:border-[#0d5594]">
                                        <input type="checkbox" name="bkkChecklist[]" value="{{ $instrument }}" class="size-4 accent-[#0d5594]">
                                        <span>{{ $instrument }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <legend x-text="reportType === 'profile-change' ? 'Detail Data yang Ingin Diubah *' : 'Catatan Tambahan'"></legend>
                    <label class="field">
                        <textarea name="notes" rows="3"
                                  :placeholder="reportType === 'profile-change' ? 'Jelaskan perubahan data profil (misal: Perubahan nama PT atau pindah alamat kantor baru)' : 'Informasi tambahan yang perlu diketahui staf Bidang Penta Disnaker'"
                                  :required="reportType === 'profile-change'"></textarea>
                    </label>
                </fieldset>

                <div class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-slate-100 pt-7 sm:flex-row">
                    <p class="flex items-center gap-2 text-xs leading-5 text-slate-500">
                        <x-icon name="shield" class="size-5 shrink-0 text-emerald-600" /> Data tersimpan terpusat berdasarkan NIB perusahaan.
                    </p>
                    <button type="submit" class="inline-flex min-w-48 items-center justify-center gap-2 rounded-xl bg-[#f59f0b] px-6 py-3.5 text-sm font-black text-[#082c5c] shadow-lg shadow-orange-200">
                        Kirim Laporan <x-icon name="arrow" class="size-4" />
                    </button>
                </div>
            </form>
        </div>
    @endif
</main>

<script>
function sksuFormWizard() {
    const params = new URLSearchParams(window.location.search);
    const preset = params.get('type') || '';

    const presetMap = {
        'company': { org: 'company', report: 'profile' },
        'vacancies': { org: 'company', report: 'vacancies' },
        'placement': { org: 'company', report: 'placement' },
        'university': { org: 'university', report: 'bkk' },
        'school': { org: 'school', report: 'bkk' },
        'graduates': { org: 'university', report: 'bkk' },
        'bkk': { org: 'university', report: 'bkk' },
        'disability': { org: 'disability-organization', report: 'disability' },
        'disability-organization': { org: 'disability-organization', report: 'disability' },
        'foreign-workers': { org: 'company', report: 'foreign-workers' },
    };

    const mapped = presetMap[preset] || { org: '', report: '' };

    return {
        organizationType: mapped.org,
        reportType: mapped.report,
        step: mapped.org && mapped.report ? 3 : mapped.org ? 2 : 1,
        nib: '',
        nibStatus: 'idle',
        orgName: '',
        sector: '',
        district: '',
        subDistrict: '',
        email: '',
        phone: '',
        address: '',
        placementType: mapped.report === 'disability' ? 'AKSUS' : 'AKL',
        placementChannel: 'Visit Perusahaan',
        employmentStatus: 'Kontrak / PKWT',
        placementProvince: 'Sulawesi Selatan',
        placementRegency: 'Kota Makassar',
        placementDistrict: '',
        placementSubDistrict: '',
        placementCountry: '',
        pmiProgram: 'P to P',
        p3miName: '',
        pmiSectorCategory: 'Formal (Pemberi Kerja Berbadan Hukum)',
        bkkRegistrationNumber: '',
        bkkValidUntil: '',
        wilayahData: { makassar: {}, provinces: {}, countries: [] },
        sektorJabatanData: { sectors: [], positions: [] },
        vacancyItems: [
            { positionTitle: '', vacancyCount: 1, maleCount: 0, femaleCount: 0, educationLevel: 'SMA/SMK', disabilityInclusive: false }
        ],
        organizations: [
            { value: 'company', title: 'Perusahaan', copy: 'Swasta, industri, atau pemberi kerja' },
            { value: 'umkm', title: 'UMKM / Koperasi', copy: 'Usaha mikro, kecil, menengah, koperasi' },
            { value: 'university', title: 'Universitas', copy: 'Perguruan tinggi dan institusi pendidikan' },
            { value: 'school', title: 'SMK / Sekolah', copy: 'Sekolah dengan BKK atau data alumni' },
            { value: 'disability-organization', title: 'Organisasi Disabilitas', copy: 'Lembaga pendamping dan penempatan' },
            { value: 'other', title: 'Lembaga Lainnya', copy: 'Instansi atau organisasi ketenagakerjaan' },
        ],
        reportOptions: {
            company: [
                { value: 'profile', title: 'Profil & WLKP', copy: 'Profil usaha dan rekap jumlah tenaga kerja' },
                { value: 'vacancies', title: 'Info Lowongan Kerja (WLLKP)', copy: 'Input multi-posisi lowongan yang dibuka' },
                { value: 'placement', title: 'Realisasi Penempatan', copy: 'Laporan pekerja yang diterima (AKL/AKAD/AKAN/AKSUS)' },
                { value: 'foreign-workers', title: 'Tenaga Kerja Asing (TKA)', copy: 'Data penggunaan TKA di perusahaan' },
                { value: 'disability', title: 'Penyerapan Disabilitas', copy: 'Rekap pekerja penyandang disabilitas' },
                { value: 'profile-change', title: 'Permohonan Perubahan Profil', copy: 'Ajukan ubah nama/alamat perusahaan ke Super Admin' },
            ],
            university: [
                { value: 'bkk', title: 'Data Fresh Graduate & BKK', copy: 'Lulusan, siap kerja, dan penyaluran alumni' },
                { value: 'vacancies', title: 'Lowongan Internal', copy: 'OB, satpam, administrasi, dan posisi lain' },
                { value: 'placement', title: 'Realisasi Penempatan', copy: 'Alumni/tenaga kerja yang sudah ditempatkan' },
            ],
            school: [
                { value: 'bkk', title: 'Bursa Kerja Khusus (BKK)', copy: 'Data alumni dan mitra penempatan' },
                { value: 'vacancies', title: 'Lowongan Internal', copy: 'Tenaga pendukung sekolah' },
                { value: 'placement', title: 'Realisasi Penempatan', copy: 'Penempatan alumni SMK' },
            ],
            'disability-organization': [
                { value: 'disability', title: 'Penempatan Disabilitas (AKSUS)', copy: 'Peserta, pendampingan, dan penempatan' },
                { value: 'placement', title: 'Realisasi Penempatan', copy: 'Laporan penyaluran kerja disabilitas' },
            ],
        },
        async init() {
            try {
                const [resWilayah, resSektor] = await Promise.all([
                    fetch('/data/wilayah-sksu.json'),
                    fetch('/data/sektor-jabatan-sksu.json')
                ]);
                this.wilayahData = await resWilayah.json();
                this.sektorJabatanData = await resSektor.json();
            } catch (e) {
                console.error('Gagal memuat data referensi SKSU', e);
            }
        },
        onPlacementTypeChange() {
            if (this.placementType === 'AKAN') {
                this.placementChannel = 'CPMI / P3MI';
            } else if (this.placementChannel === 'CPMI / P3MI') {
                this.placementChannel = 'Visit Perusahaan';
            }

            if (this.placementType === 'AKL') {
                this.placementProvince = 'Sulawesi Selatan';
                this.placementRegency = 'Kota Makassar';
                this.placementDistrict = '';
                this.placementSubDistrict = '';
            } else if (this.placementType === 'AKAD') {
                this.placementProvince = '';
                this.placementRegency = '';
                this.placementDistrict = '';
                this.placementSubDistrict = '';
            }
        },
        get availableOrgSubDistricts() {
            return this.wilayahData.makassar[this.district] || [];
        },
        get availableRegencies() {
            return this.wilayahData.provinces[this.placementProvince] || [];
        },
        get availableSubDistricts() {
            return this.wilayahData.makassar[this.placementDistrict] || [];
        },
        get currentOptions() {
            return this.reportOptions[this.organizationType] || [
                { value: 'profile', title: 'Profil & WLKP', copy: 'Profil lembaga dan ketenagakerjaan' },
                { value: 'vacancies', title: 'Info Lowongan Kerja', copy: 'Kebutuhan tenaga kerja dibuka' },
                { value: 'placement', title: 'Realisasi Penempatan', copy: 'Data penempatan tenaga kerja' },
                { value: 'profile-change', title: 'Permohonan Perubahan Profil', copy: 'Ajukan perubahan data lembaga' },
            ];
        },
        get isLockedExisting() {
            return this.nibStatus === 'found' && this.reportType !== 'profile-change';
        },
        async handleCheckNib() {
            if (this.nib.trim().length < 5) return;
            this.nibStatus = 'loading';
            try {
                const res = await fetch(`/api/cek-nib/${encodeURIComponent(this.nib.trim())}`);
                const data = await res.json();
                if (data.found) {
                    this.nibStatus = 'found';
                    if (data.organizationName) this.orgName = data.organizationName;
                    if (data.sector) {
                        const matchedSec = this.sektorJabatanData.sectors.find(
                            s => s.toLowerCase() === data.sector.trim().toLowerCase()
                        );
                        this.sector = matchedSec || data.sector;
                    }
                    if (data.district) {
                        const matchedKec = Object.keys(this.wilayahData.makassar).find(
                            k => k.toLowerCase() === data.district.trim().toLowerCase()
                        );
                        this.district = matchedKec || data.district;
                    }
                    if (data.subDistrict) {
                        const kelList = this.wilayahData.makassar[this.district] || [];
                        const matchedKel = kelList.find(
                            k => k.toLowerCase() === data.subDistrict.trim().toLowerCase()
                        );
                        this.subDistrict = matchedKel || data.subDistrict;
                    }
                    if (data.email) this.email = data.email;
                    if (data.phone) this.phone = data.phone;
                    if (data.address) this.address = data.address;
                    if (data.bkkRegistrationNumber) this.bkkRegistrationNumber = data.bkkRegistrationNumber;
                    if (data.bkkValidUntil) this.bkkValidUntil = data.bkkValidUntil;
                } else {
                    this.nibStatus = 'new';
                }
            } catch (e) {
                this.nibStatus = 'new';
            }
        },
        addVacancyRow() {
            this.vacancyItems.push({ positionTitle: '', vacancyCount: 1, maleCount: 0, femaleCount: 0, educationLevel: 'SMA/SMK', disabilityInclusive: false });
        },
        removeVacancyRow(idx) {
            if (this.vacancyItems.length <= 1) return;
            this.vacancyItems = this.vacancyItems.filter((_, i) => i !== idx);
        }
    };
}
</script>
@endsection