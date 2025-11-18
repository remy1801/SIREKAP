<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AudienceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ======================================
    // CUSTOM MEETING ROUTES (HARUS DI ATAS)
    // ======================================
    Route::get('/meetings/{meeting}/preview', [MeetingController::class, 'preview'])
        ->name('meetings.preview');

    Route::get('/meetings/{meeting}/export-pdf', [MeetingController::class, 'exportPdf'])
        ->name('meetings.pdf');

    Route::get('/meetings/{meeting}/download-pdf', [MeetingController::class, 'downloadPdf'])
        ->name('meetings.pdf.download');

    Route::get('/meetings/{meeting}/export-word', [MeetingController::class, 'exportWord'])
        ->name('meetings.word');

    // ======================================
    // CRUD STANDARD (DILETAKKAN PALING BAWAH)
    // ======================================
    Route::resource('meetings', MeetingController::class)->middleware('auth');

    // Untuk Audience
    Route::get('/audiences', [AudienceController::class, 'index'])->name('audiences.index'); // returns JSON list
    Route::post('/audiences', [AudienceController::class, 'store'])->name('audiences.store'); // create suggestion
});

require __DIR__.'/auth.php';
