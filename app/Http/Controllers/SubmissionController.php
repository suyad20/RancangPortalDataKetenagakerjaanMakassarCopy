<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
            'malePlaced' => ['nullable', 'integer', 'min:0'],
            'femalePlaced' => ['nullable', 'integer', 'min:0'],
            'disabilityPlaced' => ['nullable', 'integer', 'min:0'],
            'placementEducation' => ['nullable', 'string', 'max:50'],
            'placementLocation' => ['nullable', 'string', 'max:255'],
            'studyProgram' => ['nullable', 'string', 'max:255'],
            'graduateCount' => ['nullable', 'integer', 'min:0'],
            'jobReadyCount' => ['nullable', 'integer', 'min:0'],
            'employedGraduateCount' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $vacancyItems = json_decode($request->input('vacancyItemsJson', '[]'), true) ?: [];
        $totalVacancies = collect($vacancyItems)->sum(fn ($item) => (int) ($item['vacancyCount'] ?? 0));
        $malePlaced = (int) ($validated['malePlaced'] ?? 0);
        $femalePlaced = (int) ($validated['femalePlaced'] ?? 0);
        $reference = 'SKSU-' . date('Ym') . '-' . strtoupper(Str::random(5));

        DB::transaction(function () use ($validated, $vacancyItems, $totalVacancies, $malePlaced, $femalePlaced, $reference, $request) {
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
                'placement_type' => $validated['placementType'] ?? null,
                'male_placed' => $malePlaced,
                'female_placed' => $femalePlaced,
                'placement_count' => $malePlaced + $femalePlaced,
                'disability_placed' => (int) ($validated['disabilityPlaced'] ?? 0),
                'placement_education' => $validated['placementEducation'] ?? null,
                'placement_location' => $validated['placementLocation'] ?? null,
                'study_program' => $validated['studyProgram'] ?? null,
                'graduate_count' => (int) ($validated['graduateCount'] ?? 0),
                'job_ready_count' => (int) ($validated['jobReadyCount'] ?? 0),
                'employed_graduate_count' => (int) ($validated['employedGraduateCount'] ?? 0),
                'bkk_partner' => $request->boolean('bkkPartner'),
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
    $allReports = Submission::latest()->limit(500)->get();

    $query = Submission::query()->latest();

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

    return view('monitoring', compact('allReports', 'reports'));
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