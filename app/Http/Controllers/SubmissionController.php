<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function create(): View
    {
        return view('form-sksu');
    }

    public function checkNib(string $nib): JsonResponse
    {
        $existing = Submission::where('official_id', trim($nib))->latest()->first();

        if (! $existing) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'organizationName' => $existing->organization_name,
            'sector' => $existing->sector,
            'district' => $existing->district,
            'subDistrict' => $existing->sub_district,
            'email' => $existing->email,
            'phone' => $existing->phone,
            'address' => $existing->address,
            'bkkRegistrationNumber' => $existing->bkk_registration_number,
            'bkkValidUntil' => $existing->bkk_valid_until,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organizationType' => ['required', 'string', 'max:50'],
            'reportType' => ['required', 'string', 'max:50'],
            'officialId' => ['required', 'string', 'min:5', 'max:30'],
            'organizationName' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:100'],
            'subDistrict' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'periodMonth' => ['required', 'string', 'size:2'],
            'periodYear' => ['required', 'integer', 'min:2020', 'max:2100'],
            'address' => ['required', 'string'],
            'localWorkers' => ['nullable', 'integer', 'min:0'],
            'foreignWorkers' => ['nullable', 'integer', 'min:0'],
            'disabledWorkers' => ['nullable', 'integer', 'min:0'],
            'vacancyRequirements' => ['nullable', 'string'],
            'placementType' => ['nullable', 'string', 'max:20'],
            'placementChannel' => ['nullable', 'string', 'max:50'],
            'employmentStatus' => ['nullable', 'string', 'max:60'],
            'malePlaced' => ['nullable', 'integer', 'min:0'],
            'femalePlaced' => ['nullable', 'integer', 'min:0'],
            'disabilityPlaced' => ['nullable', 'integer', 'min:0'],
            'placementEducation' => ['nullable', 'string', 'max:50'],
            'placementProvince' => ['nullable', 'string', 'max:100'],
            'placementRegency' => ['nullable', 'string', 'max:100'],
            'placementDistrict' => ['nullable', 'string', 'max:100'],
            'placementSubDistrict' => ['nullable', 'string', 'max:100'],
            'placementCountry' => ['nullable', 'string', 'max:100'],
            'pmiProgram' => ['nullable', 'string', 'max:80'],
            'p3miName' => ['nullable', 'string', 'max:255'],
            'pmiSectorCategory' => ['nullable', 'string', 'max:80'],
            'placementLocation' => ['nullable', 'string', 'max:255'],
            'studyProgram' => ['nullable', 'string', 'max:255'],
            'graduateCount' => ['nullable', 'integer', 'min:0'],
            'jobReadyCount' => ['nullable', 'integer', 'min:0'],
            'employedGraduateCount' => ['nullable', 'integer', 'min:0'],
            'bkkRegistrationNumber' => ['nullable', 'string', 'max:100'],
            'bkkValidUntil' => ['nullable', 'date'],
            'bkkChecklist' => ['nullable', 'array'],
            'bkkChecklist.*' => ['string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $vacancyItems = json_decode($request->input('vacancyItemsJson', '[]'), true) ?: [];
        $totalVacancies = collect($vacancyItems)->sum(fn ($item) => (int) ($item['vacancyCount'] ?? 0));
        $malePlaced = (int) ($validated['malePlaced'] ?? 0);
        $femalePlaced = (int) ($validated['femalePlaced'] ?? 0);
        $reference = 'SKSU-' . date('Ym') . '-' . strtoupper(Str::random(5));

        $formattedLocation = match ($validated['placementType'] ?? null) {
            'AKAN' => 'Luar Negeri — ' . ($validated['placementCountry'] ?? '-'),
            'AKAD' => implode(', ', array_filter([
                ! empty($validated['placementDistrict']) ? 'Kec. ' . $validated['placementDistrict'] : null,
                $validated['placementRegency'] ?? null,
                $validated['placementProvince'] ?? null,
            ])),
            default => implode(', ', array_filter([
                ! empty($validated['placementSubDistrict']) ? 'Kel. ' . $validated['placementSubDistrict'] : null,
                ! empty($validated['placementDistrict']) ? 'Kec. ' . $validated['placementDistrict'] : null,
                $validated['placementRegency'] ?? 'Kota Makassar',
                $validated['placementProvince'] ?? 'Sulawesi Selatan',
            ])),
        };

        $isPlacementReport = in_array($validated['reportType'], ['placement', 'disability']);
        $isAkan = $isPlacementReport && (($validated['placementType'] ?? null) === 'AKAN');
        $isBkkReport = $validated['reportType'] === 'bkk';

        DB::transaction(function () use ($validated, $vacancyItems, $totalVacancies, $malePlaced, $femalePlaced, $reference, $formattedLocation, $isPlacementReport, $isAkan, $isBkkReport, $request) {
            $submission = Submission::create([
                'reference_code' => $reference,
                'official_id' => $validated['officialId'],
                'organization_type' => $validated['organizationType'],
                'report_type' => $validated['reportType'],
                'organization_name' => $validated['organizationName'],
                'sector' => $validated['sector'],
                'district' => $validated['district'],
                'sub_district' => $validated['subDistrict'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'period_month' => $validated['periodMonth'],
                'period_year' => $validated['periodYear'],
                'local_workers' => (int) ($validated['localWorkers'] ?? 0),
                'foreign_workers' => (int) ($validated['foreignWorkers'] ?? 0),
                'disabled_workers' => (int) ($validated['disabledWorkers'] ?? 0),
                'vacancy_count' => $validated['reportType'] === 'vacancies' ? $totalVacancies : 0,
                'vacancy_requirements' => $validated['vacancyRequirements'] ?? null,
                'placement_type' => $isPlacementReport ? ($validated['placementType'] ?? null) : null,
                'placement_channel' => $isPlacementReport ? ($validated['placementChannel'] ?? null) : null,
                'employment_status' => $isPlacementReport ? ($validated['employmentStatus'] ?? null) : null,
                'male_placed' => $malePlaced,
                'female_placed' => $femalePlaced,
                'placement_count' => $malePlaced + $femalePlaced,
                'disability_placed' => (int) ($validated['disabilityPlaced'] ?? 0),
                'placement_education' => $isPlacementReport ? ($validated['placementEducation'] ?? null) : null,
                'placement_province' => $isPlacementReport && ! $isAkan ? ($validated['placementProvince'] ?? null) : null,
                'placement_regency' => $isPlacementReport && ! $isAkan ? ($validated['placementRegency'] ?? null) : null,
                'placement_district' => $isPlacementReport && ! $isAkan ? ($validated['placementDistrict'] ?? null) : null,
                'placement_sub_district' => $isPlacementReport && ! $isAkan ? ($validated['placementSubDistrict'] ?? null) : null,
                'placement_country' => $isAkan ? ($validated['placementCountry'] ?? null) : null,
                'pmi_program' => $isAkan ? ($validated['pmiProgram'] ?? null) : null,
                'p3mi_name' => $isAkan ? ($validated['p3miName'] ?? null) : null,
                'pmi_sector_category' => $isAkan ? ($validated['pmiSectorCategory'] ?? null) : null,
                'placement_location' => $isPlacementReport ? ($formattedLocation ?: ($validated['placementLocation'] ?? null)) : null,
                'study_program' => $isBkkReport ? ($validated['studyProgram'] ?? null) : null,
                'graduate_count' => $isBkkReport ? (int) ($validated['graduateCount'] ?? 0) : 0,
                'job_ready_count' => $isBkkReport ? (int) ($validated['jobReadyCount'] ?? 0) : 0,
                'employed_graduate_count' => $isBkkReport ? (int) ($validated['employedGraduateCount'] ?? 0) : 0,
                'bkk_partner' => $isBkkReport ? $request->boolean('bkkPartner') : false,
                'bkk_registration_number' => $isBkkReport ? ($validated['bkkRegistrationNumber'] ?? null) : null,
                'bkk_valid_until' => $isBkkReport ? ($validated['bkkValidUntil'] ?? null) : null,
                'bkk_monitoring_checklist' => $isBkkReport ? ($validated['bkkChecklist'] ?? []) : null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'submitted',
            ]);

            if ($validated['reportType'] === 'vacancies') {
                foreach ($vacancyItems as $row) {
                    if (! empty($row['positionTitle'])) {
                        $submission->vacancies()->create([
                            'position_title' => $row['positionTitle'],
                            'vacancy_count' => (int) ($row['vacancyCount'] ?? 1),
                            'male_count' => (int) ($row['maleCount'] ?? 0),
                            'female_count' => (int) ($row['femaleCount'] ?? 0),
                            'education_level' => $row['educationLevel'] ?? 'SMA/SMK',
                            'disability_inclusive' => (bool) ($row['disabilityInclusive'] ?? false),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('sksu.form')->with([
            'submitted_ok' => true,
            'submitted_reference' => $reference,
            'submitted_message' => 'Laporan Anda telah tercatat di pusat data Bidang Penta Disnaker Kota Makassar dan menunggu verifikasi admin.',
        ]);
    }

    public function monitoring(Request $request): View
    {
        $allReports = Submission::with('vacancies')->latest()->limit(500)->get();

        $query = Submission::with('vacancies')->latest();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('official_id', 'like', "%{$search}%")
                  ->orWhere('organization_name', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['submitted', 'verified', 'revision'])) {
            $query->where('status', $request->input('status'));
        }

        $reports = $query->limit(500)->get();

        $sektorJabatan = null;
        $jsonPath = database_path('seeders/data/sektor_jabatan_2026.json');
        if (File::exists($jsonPath)) {
            $sektorJabatan = json_decode(File::get($jsonPath), true);
        }

        return view('monitoring', compact('allReports', 'reports', 'sektorJabatan'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Submission::with('vacancies')->latest();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('official_id', 'like', "%{$search}%")
                  ->orWhere('organization_name', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['submitted', 'verified', 'revision'])) {
            $query->where('status', $request->input('status'));
        }

        $rows = $query->get();
        $filename = 'rekap-sksu-disnaker-makassar-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Referensi',
                'NIB',
                'Nama Lembaga / Perusahaan',
                'Kategori Lembaga',
                'Sektor Usaha',
                'Kecamatan',
                'Kelurahan',
                'Jenis Laporan',
                'Periode',
                'TK Lokal',
                'TKA',
                'TK Disabilitas',
                'Total Lowongan',
                'Rincian Posisi Lowongan',
                'Jalur Penempatan',
                'Saluran Sumber Penempatan',
                'Status Hubungan Kerja',
                'Penempatan Laki-laki',
                'Penempatan Perempuan',
                'Total Penempatan',
                'Lokasi Penempatan',
                'Program PMI',
                'Nama P3MI',
                'Kategori Sektor PMI',
                'No Tanda Daftar BKK',
                'Masa Berlaku BKK',
                'Kelengkapan Instrumen BKK',
                'Status',
                'Catatan',
            ]);

            foreach ($rows as $r) {
                $vacancySummary = $r->vacancies->map(fn ($v) => "{$v->position_title} ({$v->vacancy_count} org, {$v->education_level})")->implode('; ');
                $bkkChecklistSummary = is_array($r->bkk_monitoring_checklist) && count($r->bkk_monitoring_checklist) > 0
                    ? implode(', ', $r->bkk_monitoring_checklist)
                    : '-';

                fputcsv($handle, [
                    $r->reference_code,
                    $r->official_id,
                    $r->organization_name,
                    $r->organization_type,
                    $r->sector,
                    $r->district,
                    $r->sub_district,
                    $r->report_type,
                    "{$r->period_month}/{$r->period_year}",
                    $r->local_workers,
                    $r->foreign_workers,
                    $r->disabled_workers,
                    $r->vacancy_count,
                    $vacancySummary ?: '-',
                    $r->placement_type ?? '-',
                    $r->placement_channel ?? '-',
                    $r->employment_status ?? '-',
                    $r->male_placed,
                    $r->female_placed,
                    $r->placement_count,
                    $r->placement_location ?? '-',
                    $r->pmi_program ?? '-',
                    $r->p3mi_name ?? '-',
                    $r->pmi_sector_category ?? '-',
                    $r->bkk_registration_number ?? '-',
                    $r->bkk_valid_until ?? '-',
                    $bkkChecklistSummary,
                    $r->status,
                    $r->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function updateStatus(Request $request, Submission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,revision,submitted'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'status' => $validated['status'],
            'notes' => $validated['status'] === 'revision' && ! empty($validated['notes'])
                ? $validated['notes']
                : $submission->notes,
        ]);

        $label = $validated['status'] === 'verified' ? 'diverifikasi' : 'ditandai perlu revisi';

        return redirect()->route('sksu.monitoring')
            ->with('status_updated', "Laporan {$submission->organization_name} ({$submission->reference_code}) berhasil {$label}.");
    }
}