@extends('layouts.sksu')

@section('title', 'Persetujuan Perubahan Profil — Super Admin SKSU')

@section('content')
<main x-data="{ editModal: false, rejectModal: false, item: {}, oldData: {} }" class="min-h-[calc(100vh-76px)] bg-[#f4f7fb]">
    <div class="mx-auto max-w-[1240px] px-5 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Otoritas Super Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-[#0c2b52]">Permohonan Perubahan Profil</h1>
                <p class="mt-2 text-sm text-slate-500">Verifikasi pembaruan nama, sektor, atau alamat master perusahaan berbasis NIB.</p>
            </div>
            <a href="{{ route('sksu.monitoring') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-[#0c2b52] shadow-sm hover:bg-slate-50">
                ← Kembali ke Monitoring
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-bold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-4">
                <p class="chart-kicker">Antrean Tiket Perubahan</p>
                <h2 class="chart-title">Daftar pengajuan pembaruan data perusahaan ({{ $requests->count() }})</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">NIB</th>
                            <th class="px-5 py-3.5">Profil Lama (Database)</th>
                            <th class="px-5 py-3.5">Pengajuan Profil Baru</th>
                            <th class="px-5 py-3.5">Alasan / Catatan Pemohon</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $req)
                            @php
                                $old = $existingProfiles->get($req->official_id);
                                $badgeStyle = match ($req->status) {
                                    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'revision' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-blue-50 text-[#0d5594] border-blue-200',
                                };
                                $statusLabel = match ($req->status) {
                                    'verified' => 'Disetujui',
                                    'revision' => 'Ditolak / Revisi',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 font-mono font-bold text-slate-700">{{ $req->official_id }}</td>
                                <td class="px-5 py-4 text-slate-500">
                                    @if ($old)
                                        <span class="block font-bold text-slate-700">{{ $old->organization_name }}</span>
                                        <span class="block text-[11px]">{{ $old->sector }} · Kec. {{ $old->district }}</span>
                                        <span class="block text-[11px]">{{ $old->address }}</span>
                                    @else
                                        <span class="italic text-slate-400">Belum ada riwayat sebelumnya</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="block font-bold text-[#0c2b52]">{{ $req->organization_name }}</span>
                                    <span class="block text-[11px] text-slate-600">{{ $req->sector }} · Kec. {{ $req->district }}, Kel. {{ $req->sub_district }}</span>
                                    <span class="block text-[11px] text-slate-500">{{ $req->address }}</span>
                                </td>
                                <td class="px-5 py-4 max-w-xs text-slate-600">{{ $req->notes ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $badgeStyle }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                @click="editModal = true; item = @js($req); oldData = @js($old)"
                                                class="rounded-lg bg-[#082c5c] px-3 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-[#0d5594]">
                                            Tinjau & Setujui
                                        </button>
                                        <button type="button"
                                                @click="rejectModal = true; item = @js($req)"
                                                class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-1.5 text-[11px] font-extrabold text-amber-800 transition hover:bg-amber-100">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada permohonan perubahan profil perusahaan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Modal Tinjau & Setujui Perubahan Master NIB -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
            <p class="eyebrow">Sinkronisasi Data Induk NIB</p>
            <h3 class="mt-1 text-lg font-black text-[#0c2b52]">Setujui Perubahan Profil Perusahaan</h3>
            <p class="mt-1 text-xs text-slate-500">NIB: <strong x-text="item.official_id" class="font-mono text-slate-700"></strong> — Anda dapat menyunting teks di bawah sebelum menyinkronkan ke seluruh database.</p>

            <form method="POST" :action="`/admin/perubahan-profil/${item.id}/approve`" class="mt-4 space-y-3">
                @csrf
                @method('PATCH')
                <label class="field">
                    <span>Nama Perusahaan / Lembaga Baru *</span>
                    <input type="text" name="organization_name" x-model="item.organization_name" required>
                </label>
                <label class="field">
                    <span>Sektor Usaha *</span>
                    <input type="text" name="sector" x-model="item.sector" required>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="field">
                        <span>Kecamatan *</span>
                        <input type="text" name="district" x-model="item.district" required>
                    </label>
                    <label class="field">
                        <span>Kelurahan *</span>
                        <input type="text" name="sub_district" x-model="item.sub_district" required>
                    </label>
                </div>
                <label class="field">
                    <span>Alamat Lengkap Baru *</span>
                    <textarea name="address" x-model="item.address" rows="2" required></textarea>
                </label>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="editModal = false" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white hover:bg-emerald-700">
                        Simpan & Perbarui Master NIB
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tolak Pengajuan -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.outside="rejectModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <p class="eyebrow">Tolak Pembaruan Profil</p>
            <h3 class="mt-1 text-lg font-black text-[#0c2b52]">Catatan Penolakan</h3>
            <form method="POST" :action="`/admin/perubahan-profil/${item.id}/reject`" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <label class="field">
                    <span>Alasan Penolakan *</span>
                    <textarea name="notes" rows="3" required placeholder="Contoh: Nama perusahaan belum sesuai dengan dokumen NIB OSS terbaru."></textarea>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="rejectModal = false" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-extrabold text-[#082c5c]">Kirim Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection