<?php

use App\Http\Controllers\ProfileChangeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/form', [SubmissionController::class, 'create'])->name('sksu.form');
Route::get('/api/cek-nib/{nib}', [SubmissionController::class, 'checkNib'])->name('sksu.cek-nib');
Route::post('/laporan-sksu', [SubmissionController::class, 'store'])->name('sksu.store');

Route::get('/monitoring', [SubmissionController::class, 'monitoring'])->middleware('auth')->name('sksu.monitoring');
Route::get('/monitoring/export-csv', [SubmissionController::class, 'exportCsv'])->middleware('auth')->name('sksu.export-csv');
Route::patch('/monitoring/{submission}/status', [SubmissionController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('sksu.update-status');

// Rute Khusus Super Admin (Persetujuan Perubahan Profil NIB)
Route::middleware(['auth', 'super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/perubahan-profil', [ProfileChangeController::class, 'index'])->name('profile-changes.index');
    Route::patch('/perubahan-profil/{submission}/approve', [ProfileChangeController::class, 'approve'])->name('profile-changes.approve');
    Route::patch('/perubahan-profil/{submission}/reject', [ProfileChangeController::class, 'reject'])->name('profile-changes.reject');
});

Route::get('/dashboard', function () {
    return redirect()->route('sksu.monitoring');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';