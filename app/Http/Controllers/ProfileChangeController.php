<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileChangeController extends Controller
{
    public function index(): View
    {
        $requests = Submission::where('report_type', 'profile-change')
            ->latest()
            ->get();

        // Ambil profil master lama (selain tiket profile-change) sebagai pembanding
        $existingProfiles = Submission::whereIn('official_id', $requests->pluck('official_id')->unique())
            ->where('report_type', '!=', 'profile-change')
            ->latest()
            ->get()
            ->keyBy('official_id');

        return view('admin.profile-changes', compact('requests', 'existingProfiles'));
    }

    public function approve(Request $request, Submission $submission): RedirectResponse
    {
        abort_unless($submission->report_type === 'profile-change', 404);

        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'sector' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:100'],
            'sub_district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($submission, $validated) {
            // Sinkronkan perubahan ke seluruh data perusahaan dengan NIB yang sama
            Submission::where('official_id', $submission->official_id)
                ->update([
                    'organization_name' => $validated['organization_name'],
                    'sector' => $validated['sector'],
                    'district' => $validated['district'],
                    'sub_district' => $validated['sub_district'],
                    'address' => $validated['address'],
                ]);

            $submission->update([
                'status' => 'verified',
            ]);
        });

        return redirect()->route('admin.profile-changes.index')
            ->with('success', "Profil master NIB {$submission->official_id} ({$validated['organization_name']}) berhasil diperbarui dan disetujui.");
    }

    public function reject(Request $request, Submission $submission): RedirectResponse
    {
        abort_unless($submission->report_type === 'profile-change', 404);

        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $submission->update([
            'status' => 'revision',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('admin.profile-changes.index')
            ->with('success', "Permohonan perubahan profil NIB {$submission->official_id} ditandai perlu revisi.");
    }
}