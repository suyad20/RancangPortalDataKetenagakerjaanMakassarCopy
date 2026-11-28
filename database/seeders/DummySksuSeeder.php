<?php

namespace Database\Seeders;

use App\Models\Submission;
use App\Models\User;
use App\Models\VacancyItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummySksuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Disnaker Kota Makassar
        User::updateOrCreate(
            ['email' => 'superadmin@disnaker.makassarkota.go.id'],
            [
                'name' => 'Super Admin Penta',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'verifikator@disnaker.makassarkota.go.id'],
            [
                'name' => 'Staf Bidang Penta',
                'password' => Hash::make('penta123'),
                'role' => 'admin_penta',
            ]
        );

        // 2. Master Data Wilayah & Kategori SKSU Makassar
        $kecamatanList = [
            'Tamalanrea', 'Biringkanaya', 'Panakkukang', 'Rappocini',
            'Manggala', 'Tamalate', 'Makassar', 'Ujung Pandang',
            'Mariso', 'Mamajang', 'Wajo', 'Tallo', 'Ujung Tanah', 'Kepulauan Sangkarrang',
        ];

        $kelurahanMap = [
            'Tamalanrea' => 'Tamalanrea Indah',
            'Biringkanaya' => 'Sudiang Raya',
            'Panakkukang' => 'Masale',
            'Rappocini' => 'Banta-Bantaeng',
            'Manggala' => 'Antang',
            'Tamalate' => 'Mannuruki',
            'Makassar' => 'Maccini',
            'Ujung Pandang' => 'Losari',
            'Mariso' => 'Panambungan',
            'Mamajang' => 'Labuang Baji',
            'Wajo' => 'Melayu',
            'Tallo' => 'Wala-Walaya',
            'Ujung Tanah' => 'Pattingalloang',
            'Kepulauan Sangkarrang' => 'Barrang Lompo',
        ];

        $sektorList = [
            'Perdagangan Besar dan Eceran',
            'Konstruksi dan Properti',
            'Industri Pengolahan & Manufaktur',
            'Transportasi dan Pergudangan (KIMA)',
            'Penyediaan Akomodasi & Makan Minum',
            'Informasi dan Komunikasi',
            'Jasa Keuangan dan Asuransi',
            'Aktivitas Kesehatan dan Sosial',
        ];

        $orgTypes = ['company', 'company', 'umkm', 'university', 'school', 'disability-organization', 'other'];
        $reportTypes = ['profile', 'vacancies', 'placement', 'foreign-workers', 'disability', 'bkk'];
        $placementTypes = ['AKL', 'AKL', 'AKAD', 'AKAN', 'AKSUS'];
        $statusList = ['verified', 'verified', 'submitted', 'revision'];

        $jabatanList = [
            'Staf Administrasi', 'Operator Gudang', 'Sales Executive', 'Teknisi Listrik',
            'Kasir & Pramuniaga', 'Driver Logistik', 'Customer Service', 'Analis Data',
            'Welder / Juru Las', 'Perawat Klinik', 'Barista & Kru Outlet', 'Quality Control',
        ];
        $eduList = ['SD/SMP', 'SMA/SMK', 'D3', 'S1'];

        $namaInti = [
            'Celebes Logistik', 'Anging Mammiri', 'Phinisi Nusantara', 'Losari Sejahtera',
            'Makassar Raya', 'Sulawesi Energi', 'Biringkanaya Karya', 'Panakkukang Niaga',
            'Tamalanrea Industri', 'Somba Opu Mandiri', 'Paotere Bahari', 'Karebosi Utama',
            'Lompobattang Konstruksi', 'Bawakaraeng Jaya', 'Tallo Sentosa', 'Mariso Prima',
            'Rappocini Digital', 'Manggala Agro', 'Antang Pangan', 'Sudiang Mitra',
        ];

        $currentYear = (int) date('Y');

        // 3. Generate 50 Laporan Simulasi
        for ($i = 1; $i <= 50; $i++) {
            $nib = '9120' . str_pad((string) (100000000 + $i * 7919), 9, '0', STR_PAD_LEFT);
            $orgType = $orgTypes[array_rand($orgTypes)];

            $reportType = match ($orgType) {
                'university', 'school' => 'bkk',
                'disability-organization' => 'disability',
                default => $reportTypes[array_rand(['profile', 'vacancies', 'placement', 'foreign-workers', 'disability'])],
            };

            $prefix = match ($orgType) {
                'university' => 'Universitas',
                'school' => 'SMK Negeri',
                'disability-organization' => 'Yayasan Inklusi',
                'umkm' => 'CV',
                default => 'PT',
            };

            $orgName = $prefix . ' ' . $namaInti[$i % count($namaInti)] . ' ' . $i;
            $district = $kecamatanList[array_rand($kecamatanList)];
            $subDistrict = $kelurahanMap[$district] ?? 'Pusat Kota';
            $status = $statusList[array_rand($statusList)];
            $year = rand($currentYear - 4, $currentYear);
            $month = str_pad((string) rand(1, 12), 2, '0', STR_PAD_LEFT);

            $malePlaced = in_array($reportType, ['placement', 'disability']) ? rand(1, 15) : rand(0, 5);
            $femalePlaced = in_array($reportType, ['placement', 'disability']) ? rand(1, 12) : rand(0, 4);
            $disabilityPlaced = $reportType === 'disability' ? rand(1, 6) : 0;

            $submission = Submission::create([
                'reference_code' => 'SKSU-' . $year . $month . '-' . strtoupper(Str::random(5)),
                'official_id' => $nib,
                'organization_type' => $orgType,
                'report_type' => $reportType,
                'organization_name' => $orgName,
                'sector' => $sektorList[array_rand($sektorList)],
                'district' => $district,
                'sub_district' => $subDistrict,
                'email' => 'hrd' . $i . '@perusahaan-makassar.co.id',
                'phone' => '0812' . rand(10000000, 99999999),
                'address' => 'Jl. Perintis Kemerdekaan KM ' . rand(7, 18) . ' No. ' . rand(10, 250) . ', Kec. ' . $district . ', Makassar',
                'period_month' => $month,
                'period_year' => $year,
                'local_workers' => rand(15, 250),
                'foreign_workers' => $reportType === 'foreign-workers' ? rand(1, 8) : 0,
                'disabled_workers' => $reportType === 'disability' ? rand(1, 10) : rand(0, 2),
                'vacancy_count' => 0,
                'vacancy_requirements' => 'Sehat jasmani dan rohani, melampirkan KTP Makassar dan ijazah terakhir.',
                'placement_type' => $reportType === 'disability' ? 'AKSUS' : $placementTypes[array_rand($placementTypes)],
                'male_placed' => $malePlaced,
                'female_placed' => $femalePlaced,
                'placement_count' => $malePlaced + $femalePlaced,
                'disability_placed' => $disabilityPlaced,
                'placement_education' => $eduList[array_rand($eduList)],
                'placement_location' => 'Kec. ' . $district . ', Kota Makassar',
                'study_program' => $reportType === 'bkk' ? 'Teknik Informatika / Administrasi Perkantoran' : null,
                'graduate_count' => $reportType === 'bkk' ? rand(40, 200) : 0,
                'job_ready_count' => $reportType === 'bkk' ? rand(30, 150) : 0,
                'employed_graduate_count' => $reportType === 'bkk' ? rand(15, 100) : 0,
                'bkk_partner' => $reportType === 'bkk',
                'notes' => $status === 'revision' ? 'Mohon lampirkan bukti wajib lapor ketenagakerjaan terbaru.' : null,
                'status' => $status,
            ]);

            // Tambahkan 1 sampai 3 posisi lowongan untuk tiap laporan
            $jumlahPosisi = rand(1, 3);
            $totalLowongan = 0;

            for ($p = 0; $p < $jumlahPosisi; $p++) {
                $mCount = rand(1, 8);
                $fCount = rand(1, 8);
                $vCount = $mCount + $fCount;
                $totalLowongan += $vCount;

                VacancyItem::create([
                    'submission_id' => $submission->id,
                    'position_title' => $jabatanList[array_rand($jabatanList)],
                    'vacancy_count' => $vCount,
                    'male_count' => $mCount,
                    'female_count' => $fCount,
                    'education_level' => $eduList[array_rand($eduList)],
                    'disability_inclusive' => ($p === 0 && $reportType === 'disability'),
                ]);
            }

            $submission->update(['vacancy_count' => $totalLowongan]);
        }
    }
}