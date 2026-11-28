<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/form', [SubmissionController::class, 'create'])->name('sksu.form');
Route::get('/api/cek-nib/{nib}', [SubmissionController::class, 'checkNib'])->name('sksu.cek-nib');
Route::post('/laporan-sksu', [SubmissionController::class, 'store'])->name('sksu.store');
Route::get('/monitoring', [SubmissionController::class, 'monitoring'])->middleware('auth')->name('sksu.monitoring');
Route::patch('/monitoring/{submission}/status', [SubmissionController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('sksu.update-status');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';