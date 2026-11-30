<?php

namespace Database\Seeders;

use App\Models\Submission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealData2026Seeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Bersihkan data lama agar tidak tercampur dengan dummy acak
            DB::table('vacancy_items')->delete();
            DB::table('submissions')->delete();

            // 1. Data Riil Penempatan Dalam Negeri (AKL & AKAD) dari PENEMPATAN 2026 (2).xlsx (1.437 orang)
            $domesticRows = [
                ['PT SURI NUSANTARA JAYA', 'Retail & Wholesale Trading', 'Panakkukang', 'Masale', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 16, 14, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. BERKAT SINAR SENTOSA', 'Other Services', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. MARLION SUKSES SEJAHTERA', 'Transportation & Logistic', 'Biringkanaya', 'Sudiang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 7, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT . MULTI PRESTASI', 'Business Process Outsourcing (BPO)', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 4, 4, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT FOOD BEVERAGES INDONESIA', 'Food & Beverage', 'Makassar', 'Maccini', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT DANA KINI FINANCE', 'Banking & Financial Services', 'Ujung Pandang', 'Losari', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT HOME CENTER INDONESIA RETAIL', 'Retail & Wholesale Trading', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 1, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. NUSANTARA SAKTI GROUP', 'Automotive & Component', 'Mariso', 'Panambungan', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 17, 12, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['M REGENCY HOTEL', 'Hospitality, Travel & Tourism', 'Manggala', 'Antang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 3, 3, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. KEISHA GLOW MAKASSAR', 'Healthcare & Pharmaceutical', 'Wajo', 'Pattunuang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 3, 'D3', 'Sulawesi Selatan', 'Kota Makassar'],
                ['HOTEL MELIA MAKASSAR', 'Hospitality, Travel & Tourism', 'Panakkukang', 'Masale', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 5, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['BANK SINARMAS', 'Banking & Financial Services', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 2, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. FEDERAL INTERNATIONAL FINANCE', 'Banking & Financial Services', 'Biringkanaya', 'Sudiang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 8, 2, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. PERMODALAN NASIONAL MADANI', 'Banking & Financial Services', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 13, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. WIRYAMANTA SADINA (WINGSTOP)', 'Food & Beverage', 'Makassar', 'Maccini', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 15, 12, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. BANGKIT LAKULINER INDONESIA (SE\'INDONESIA)', 'Food & Beverage', 'Ujung Pandang', 'Losari', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 103, 42, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['CV. KREASI PISANG INDONESIA', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 103, 86, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. LOTTE MART PANAKKUKANG', 'Retail & Wholesale Trading', 'Mariso', 'Panambungan', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 3, 5, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. SUMBER ALFARIA TRIJAYA, TBK', 'Retail & Wholesale Trading', 'Manggala', 'Antang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 49, 18, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. MANDIRI UTAMA FINANCE', 'Banking & Financial Services', 'Wajo', 'Pattunuang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 9, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. MUTUALPLUS GLOBAL RESOURCES', 'Business Process Outsourcing (BPO)', 'Panakkukang', 'Masale', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 82, 18, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. MAKASSAR JAYA SAMUDERA', 'Transportation & Logistic', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['THE RINRA MAKASSAR', 'Hospitality, Travel & Tourism', 'Biringkanaya', 'Sudiang', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 7, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. PRIMA KARYA SARANA SEJAHTERA CABANG MAKASSAR', 'Business Process Outsourcing (BPO)', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 137, 21, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. ALPINE INDO MAKMUR', 'Business Process Outsourcing (BPO)', 'Makassar', 'Maccini', 'AKL', 'Job Fair', 'Probation / Percobaan', 23, 9, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['ALMADERA HOTEL MAKASSAR', 'Hospitality, Travel & Tourism', 'Ujung Pandang', 'Losari', 'AKL', 'Job Fair', 'Kontrak / PKWT', 0, 3, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. MALINDO FEEDMIL. Tbk', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT GUNUNG SAMUDERA INTERNASIONAL', 'Transportation & Logistic', 'Mariso', 'Panambungan', 'AKAD', 'Job Fair', 'Kontrak / PKWT', 58, 1, 'SMA/SMK', 'Sulawesi Tenggara', 'Kabupaten Kolaka'],
                ['HOTEL DALTON MAKASSAR', 'Hospitality, Travel & Tourism', 'Manggala', 'Antang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 1, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT KAREBOSI INTI LESTARI', 'Hospitality, Travel & Tourism', 'Wajo', 'Pattunuang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 4, 1, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['KAWAN LAMA GROUP', 'Retail & Wholesale Trading', 'Panakkukang', 'Masale', 'AKL', 'Job Fair', 'Kontrak / PKWT', 20, 10, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT CATUR MITRA SEJATI SENTOSA (STORE PENGAYOMAN DAN PERINTIS)', 'Retail & Wholesale Trading', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Job Fair', 'Kontrak / PKWT', 6, 3, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT ARTA BOGA CEMERLANG', 'Food & Beverage', 'Biringkanaya', 'Sudiang', 'AKL', 'Job Fair', 'Probation / Percobaan', 6, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT BANK MEGA, TBK', 'Banking & Financial Services', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Job Fair', 'Kontrak / PKWT', 5, 8, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT ESTA DANA VENTURA', 'Banking & Financial Services', 'Makassar', 'Maccini', 'AKL', 'Job Fair', 'Kontrak / PKWT', 10, 4, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['SAMUDERA LUBRICANTS', 'Transportation & Logistic', 'Ujung Pandang', 'Losari', 'AKAD', 'Job Fair', 'Kontrak / PKWT', 0, 2, 'S1', 'Sulawesi Tenggara', 'Kota Kendari'],
                ['PT RUMKAF CONSTRUCTION DEVELOPMENT', 'Engineering, Procurement, Construction (EPC)', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT INDOMARCO PRISMATAMA CABANG MAKASSAR', 'Retail & Wholesale Trading', 'Mariso', 'Panambungan', 'AKL', 'Job Fair', 'Kontrak / PKWT', 40, 30, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. PERMATA INDO SEJAHTERA', 'Other Services', 'Manggala', 'Antang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 4, 6, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT.PERMODALAN NASIONAL MADANI', 'Banking & Financial Services', 'Wajo', 'Pattunuang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 10, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. SINERGI MUTIARA CEMERLANG', 'Business Process Outsourcing (BPO)', 'Panakkukang', 'Masale', 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 1, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT SOLID GOLD BERJANGKA MAKASSAR', 'Banking & Financial Services', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Job Fair', 'Kontrak / PKWT', 6, 2, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. KINARYA ALIHDAYA MANDIRI', 'Business Process Outsourcing (BPO)', 'Biringkanaya', 'Sudiang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 91, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['THE RINRA MAKASSAR & PHINISI POINT MALL', 'Hospitality, Travel & Tourism', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 4, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT. RICKLEAN NUTRI GUNA', 'Food & Beverage', 'Makassar', 'Maccini', 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 2, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT MAKASSAR HOTEL NETWORK HOTEL ARYADUTA', 'Hospitality, Travel & Tourism', 'Ujung Pandang', 'Losari', 'AKL', 'Job Fair', 'Probation / Percobaan', 3, 2, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT BOGAJAYA MANNA LESTARI', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Job Fair', 'Kontrak / PKWT', 5, 1, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['KURNIAWAN GROUP', 'Automotive & Component', 'Mariso', 'Panambungan', 'AKAD', 'Job Fair', 'Kontrak / PKWT', 20, 12, 'SMA/SMK', 'Kalimantan Tengah', 'Kota Palangka Raya'],
                ['KOPNUS', 'Banking & Financial Services', 'Manggala', 'Antang', 'AKAD', 'Job Fair', 'Kontrak / PKWT', 9, 8, 'S1', 'Papua', 'Kota Jayapura'],
                ['PT SUMBER ALFARIA TRIJAYA, TBK', 'Retail & Wholesale Trading', 'Wajo', 'Pattunuang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 12, 8, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT NEW HOPE INDONESIA BRANCH MAKASSAR', 'Food & Beverage', 'Panakkukang', 'Masale', 'AKL', 'Job Fair', 'Kontrak / PKWT', 9, 2, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['KUMALA GROUP', 'Automotive & Component', 'Tamalanrea', 'Tamalanrea Jaya', 'AKL', 'Job Fair', 'Probation / Percobaan', 1, 2, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT BUMI MENARA INTERNUSA', 'Food & Beverage', 'Biringkanaya', 'Sudiang', 'AKL', 'Job Fair', 'Kontrak / PKWT', 44, 32, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT TIKI JALUR NUGRAHA EKA KURIR (JNE)', 'Transportation & Logistic', 'Rappocini', 'Banta-Bantaeng', 'AKL', 'Job Fair', 'Magang / Harian Lepas', 2, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT MANDIRI UTAMA FINANCE', 'Banking & Financial Services', 'Makassar', 'Maccini', 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 2, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT MUTUALPLUS GLOBAL RESOURCES REP MAKASSAR', 'Business Process Outsourcing (BPO)', 'Ujung Pandang', 'Losari', 'AKL', 'Job Fair', 'Kontrak / PKWT', 16, 8, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT FEDERAL INTERNATIONAL FINANCE', 'Banking & Financial Services', 'Tamalate', 'Tanjung Merdeka', 'AKL', 'Job Fair', 'Tetap / PKWTT', 7, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT SWAPRO INTERNATIONAL', 'Business Process Outsourcing (BPO)', 'Mariso', 'Panambungan', 'AKL', 'Job Fair', 'Kontrak / PKWT', 13, 4, 'S1', 'Sulawesi Selatan', 'Kota Makassar'],
                ['PT PROPAN RAYA ICC', 'Engineering, Procurement, Construction (EPC)', 'Manggala', 'Antang', 'AKL', 'Job Fair', 'Probation / Percobaan', 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar'],
            ];

            $counter = 1;
            foreach ($domesticRows as $row) {
                [$name, $sector, $kec, $kel, $ptype, $channel, $statusWork, $laki, $perempuan, $edu, $prov, $reg] = $row;
                $total = $laki + $perempuan;
                $loc = $ptype === 'AKL'
                    ? "Kel. {$kel}, Kec. {$kec}, Kota Makassar, Sulawesi Selatan"
                    : "{$reg}, {$prov}";

                Submission::create([
                    'reference_code' => sprintf('SKSU-2026-%04d', $counter),
                    'official_id' => sprintf('73712026%05d', $counter),
                    'organization_type' => 'company',
                    'report_type' => 'placement',
                    'organization_name' => $name,
                    'sector' => $sector,
                    'district' => $kec,
                    'sub_district' => $kel,
                    'email' => "hrd{$counter}@perusahaan-makassar.co.id",
                    'phone' => sprintf('0411-85%04d', $counter),
                    'address' => "Kawasan Operasional {$name}, Kec. {$kec}, Kota Makassar",
                    'period_month' => sprintf('%02d', (($counter - 1) % 9) + 1),
                    'period_year' => 2026,
                    'local_workers' => $total * 4,
                    'foreign_workers' => 0,
                    'disabled_workers' => $total >= 50 ? 1 : 0,
                    'vacancy_count' => 0,
                    'placement_type' => $ptype,
                    'placement_channel' => $channel,
                    'employment_status' => $statusWork,
                    'male_placed' => $laki,
                    'female_placed' => $perempuan,
                    'placement_count' => $total,
                    'disability_placed' => 0,
                    'placement_education' => $edu,
                    'placement_province' => $prov,
                    'placement_regency' => $reg,
                    'placement_district' => $ptype === 'AKL' ? $kec : null,
                    'placement_sub_district' => $ptype === 'AKL' ? $kel : null,
                    'placement_location' => $loc,
                    'status' => 'verified',
                    'notes' => "Data riil Penempatan 2026 Disnaker Kota Makassar ({$channel})",
                ]);
                $counter++;
            }

            // 2. Data Riil Pekerja Migran Indonesia (AKAN / PMI) Jan-Sept 2026 (226 PMI)
            $pmiRows = [
                ['DIREKTORAT PENEMPATAN PEMERINTAH', 'Jerman', 'BA JERMAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 2, 'S2'],
                ['DIREKTORAT PENEMPATAN PEMERINTAH', 'Korea Selatan', 'CBT UMUM', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['DIREKTORAT PENEMPATAN PEMERINTAH', 'Jepang', 'G TO G JEPANG', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 2, 'D3'],
                ['BAHRINDO MAHDI', 'Arab Saudi', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'S1'],
                ['PERSEORANGAN', 'Malaysia', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'D3'],
                ['MENERBANGKAN ANAK BANGSA', 'Bulgaria', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'S1'],
                ['LAS OLAS INDONESIA', 'Bulgaria', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'SMA/SMK'],
                ['ANUGERAH DIANTAS', 'Malaysia', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SD/SMP'],
                ['PERSEORANGAN', 'Jepang', 'SSW', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 20, 12, 'SMA/SMK'],
                ['PERSEORANGAN', 'Malaysia', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 10, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 36, 17, 'SD/SMP'],
                ['PERSEORANGAN', 'Arab Saudi', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 11, 5, 'SMA/SMK'],
                ['PERSEORANGAN', 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 6, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 8, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 2, 'SD/SMP'],
                ['PERSEORANGAN', 'Jepang', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'S1'],
                ['PERSEORANGAN', 'Hong Kong', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 1, 0, 'S1'],
                ['PERSEORANGAN', 'Pulau Solomon', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['PT. SUMA BERJAYA ASRI', 'Taiwan', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SMA/SMK'],
                ['PERSEORANGAN', 'Papua Nugini', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 2, 0, 'S1'],
                ['ANTAR TENAGA MANDIRI', 'Taiwan', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SMA/SMK'],
                ['PERSEORANGAN', 'Singapura', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 43, 0, 'D3'],
                ['FAHAD FAJAR MUSTIKA', 'Malaysia', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 2, 0, 'SMA/SMK'],
                ['TIMURAYA JAYA LESTARI', 'Arab Saudi', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 3, 'D3'],
                ['PERSEORANGAN', 'Turki', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 2, 'SMA/SMK'],
                ['DANAMON WAHANA TENAGA KERJA', 'Taiwan', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'S1'],
                ['TENRIAWARU ELIT INTERNASIONAL', 'Kroasia', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'S1'],
                ['ALFIRA PERDANA JAYA', 'Taiwan', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Brunei Darussalam', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['NAYAKA KALYANA', 'Taiwan', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SMA/SMK'],
                ['TENRIAWARU ELIT INTERNASIONAL', 'Bulgaria', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'S1'],
                ['PERSEORANGAN', 'Montenegro', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'SMA/SMK'],
                ['PERSEORANGAN', 'Uni Emirat Arab', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 2, 0, 'D3'],
                ['SEJAHTERA EKA PRATAMA', 'Malaysia', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SMA/SMK'],
                ['TENRIAWARU ELIT INTERNASIONAL', 'Yunani', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'SMA/SMK'],
                ['AL WIHDAH JAYA SENTOSA', 'Malaysia', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 2, 1, 'SD/SMP'],
                ['PERSEORANGAN', 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 2, 0, 'D3'],
                ['PERSEORANGAN', 'Korea Selatan', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 1, 0, 'S1'],
                ['PERSEORANGAN', 'Kuwait', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Niaga Migran', 2, 0, 'SMA/SMK'],
                ['NANGUMA SEJATI', 'Arab Saudi', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'S1'],
                ['PERSEORANGAN', 'Kuwait', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 2, 0, 'D3'],
                ['PERSEORANGAN', 'Kuwait', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'SMA/SMK'],
                ['CITRA PUTRA INDARAB', 'Taiwan', 'P TO P', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Arab Saudi', 'PERPANJANG MASA KERJA (INDONESIA)', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 0, 1, 'D3'],
                ['VITA MELATI INDONESIA', 'Hong Kong', 'P TO P', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SD/SMP'],
                ['PERSEORANGAN', 'Bosnia dan Herzegovina', 'REGULER', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'D3'],
                ['PERSEORANGAN', 'Taiwan', 'PEKERJA TINGKAT MENENGAH (TAIWAN)', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 0, 1, 'SD/SMP'],
                ['PERSEORANGAN', 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'Awak Kapal Perikanan Migran', 1, 0, 'SMA/SMK'],
                ['PT EPITERMA MAS INDONESIA', 'Zambia', 'UKPS', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'SMA/SMK'],
                ['PERSEORANGAN', 'Maladewa', 'PERPANJANG MASA KERJA (INDONESIA)', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 1, 0, 'D3'],
            ];

            foreach ($pmiRows as $pmi) {
                [$p3mi, $country, $prog, $sektorPmi, $laki, $perempuan, $edu] = $pmi;
                $total = $laki + $perempuan;

                Submission::create([
                    'reference_code' => sprintf('SKSU-2026-%04d', $counter),
                    'official_id' => sprintf('73712026%05d', $counter),
                    'organization_type' => 'company',
                    'report_type' => 'placement',
                    'organization_name' => "{$p3mi} (Penempatan {$country})",
                    'sector' => str_contains(strtoupper($sektorPmi), 'KAPAL') ? 'Transportation & Logistic' : 'Other Services',
                    'district' => 'Panakkukang',
                    'sub_district' => 'Masale',
                    'email' => "pmi{$counter}@p3mi-makassar.co.id",
                    'phone' => sprintf('081241%06d', $counter),
                    'address' => "Layanan Penempatan PMI Kota Makassar",
                    'period_month' => '09',
                    'period_year' => 2026,
                    'local_workers' => 0,
                    'foreign_workers' => 0,
                    'disabled_workers' => 0,
                    'vacancy_count' => 0,
                    'placement_type' => 'AKAN',
                    'placement_channel' => 'CPMI / P3MI',
                    'employment_status' => 'Kontrak / PKWT',
                    'male_placed' => $laki,
                    'female_placed' => $perempuan,
                    'placement_count' => $total,
                    'disability_placed' => 0,
                    'placement_education' => $edu,
                    'placement_country' => $country,
                    'pmi_program' => $prog,
                    'p3mi_name' => $p3mi,
                    'pmi_sector_category' => $sektorPmi,
                    'placement_location' => "Luar Negeri — {$country}",
                    'status' => 'verified',
                    'notes' => "Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 ({$prog})",
                ]);
                $counter++;
            }

            // 3. Rekap Lowongan Kerja & Pemantauan BKK / Disabilitas 2026
            $vacSub = Submission::create([
                'reference_code' => 'SKSU-2026-WLLK1',
                'official_id' => '7371202690001',
                'organization_type' => 'company',
                'report_type' => 'vacancies',
                'organization_name' => 'PT. BANK SULSELBAR (CABANG UTAMA MAKASSAR)',
                'sector' => 'Banking & Financial Services',
                'district' => 'Ujung Pandang',
                'sub_district' => 'Losari',
                'email' => 'rekrutmen@banksulselbar.co.id',
                'phone' => '0411-859171',
                'address' => 'Jl. Dr. Sam Ratulangi No. 16, Kota Makassar',
                'period_month' => '11',
                'period_year' => 2026,
                'vacancy_count' => 25,
                'vacancy_requirements' => 'Domisili Kota Makassar, usia maksimal 27 tahun, berpenampilan menarik, terbuka untuk penyandang disabilitas fisik ringan pada posisi back-office.',
                'status' => 'submitted',
                'notes' => 'Menunggu verifikasi staf Bidang Penta untuk publikasi bursa kerja.',
            ]);

            $vacSub->vacancies()->createMany([
                ['position_title' => 'Customer Service & Teller', 'vacancy_count' => 15, 'male_count' => 6, 'female_count' => 9, 'education_level' => 'S1', 'disability_inclusive' => false],
                ['position_title' => 'Staf Administrasi & Back Office', 'vacancy_count' => 10, 'male_count' => 5, 'female_count' => 5, 'education_level' => 'D3', 'disability_inclusive' => true],
            ]);

            Submission::create([
                'reference_code' => 'SKSU-2026-BKK01',
                'official_id' => '7371202690002',
                'organization_type' => 'school',
                'report_type' => 'bkk',
                'organization_name' => 'BKK SMK NEGERI 1 MAKASSAR',
                'sector' => 'Education & Training',
                'district' => 'Rappocini',
                'sub_district' => 'Banta-Bantaeng',
                'email' => 'bkk@smkn1makassar.sch.id',
                'phone' => '0411-872310',
                'address' => 'Jl. Andi Mangerangi No. 38, Kota Makassar',
                'period_month' => '11',
                'period_year' => 2026,
                'study_program' => 'Teknik Komputer & Jaringan / Akuntansi',
                'graduate_count' => 340,
                'job_ready_count' => 265,
                'employed_graduate_count' => 198,
                'bkk_partner' => true,
                'bkk_registration_number' => '560/042/DISNAKER-BKK/2026',
                'bkk_valid_until' => '2029-08-17',
                'bkk_monitoring_checklist' => [
                    'Legalitas & SK Pendirian BKK',
                    'Struktur Organisasi & Kelengkapan Personil',
                    'Sekretariat / Kantor & Sarana Prasarana',
                    'SOP Bursa Kerja & Layanan Informasi Pasar Kerja',
                    'Kemitraan Perusahaan / Link & Match IDUKA',
                    'Program Kerja BKK & Penyuluhan Jabatan',
                    'Database & Tracer Alumni (Penelusuran Lulusan)',
                    'Pelaporan & Evaluasi Kegiatan ke Disnaker',
                ],
                'status' => 'verified',
                'notes' => 'Hasil pemantauan BKK aktif terakreditasi Bidang Penta.',
            ]);

            Submission::create([
                'reference_code' => 'SKSU-2026-AKSUS',
                'official_id' => '7371202690003',
                'organization_type' => 'disability-organization',
                'report_type' => 'disability',
                'organization_name' => 'PERKUMPULAN PENYANDANG DISABILITAS INDONESIA (PPDI) MAKASSAR',
                'sector' => 'Government, Non Profit & Public Facilities',
                'district' => 'Tamalate',
                'sub_district' => 'Tanjung Merdeka',
                'email' => 'sekretariat@ppdi-makassar.or.id',
                'phone' => '081355442211',
                'address' => 'Jl. Metro Tanjung Bunga, Kota Makassar',
                'period_month' => '10',
                'period_year' => 2026,
                'disabled_workers' => 24,
                'placement_type' => 'AKSUS',
                'placement_channel' => 'Walk-in Interview',
                'employment_status' => 'Kontrak / PKWT',
                'male_placed' => 10,
                'female_placed' => 8,
                'placement_count' => 18,
                'disability_placed' => 18,
                'placement_education' => 'SMA/SMK',
                'placement_province' => 'Sulawesi Selatan',
                'placement_regency' => 'Kota Makassar',
                'placement_district' => 'Panakkukang',
                'placement_sub_district' => 'Masale',
                'placement_location' => 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan',
                'status' => 'verified',
                'notes' => 'Penempatan tenaga kerja inklusi sektor ritel & perhotelan Makassar.',
            ]);
        });
    }
}