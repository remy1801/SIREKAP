<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AudienceController;
use App\Http\Controllers\MinuteController;
use App\Http\Controllers\MeetingPhotoController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\MeetingReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });

    // =======================
    // CUSTOM MEETING ROUTES 
    // =======================
    Route::get('/meetings/{meeting}/preview', [MeetingController::class, 'preview'])
        ->name('meetings.preview');

    Route::get('/meetings/{meeting}/export-pdf', [MeetingController::class, 'exportPdf'])
        ->name('meetings.pdf');

    Route::get('/meetings/{meeting}/download-pdf', [MeetingController::class, 'downloadPdf'])
        ->name('meetings.pdf.download');

    Route::get('/meetings/{meeting}/export-word', [MeetingController::class, 'exportWord'])
        ->name('meetings.word');

    // ==============
    // CRUD STANDARD 
    // ==============
    Route::resource('meetings', MeetingController::class)->middleware('auth');

    // Untuk Audience
    Route::get('/audiences', [AudienceController::class, 'index'])->name('audiences.index');
    Route::post('/audiences', [AudienceController::class, 'store'])->name('audiences.store');

    // Minutes (Notulen)
    Route::get('/meetings/{meeting}/minutes', [MinuteController::class, 'show'])->name('minutes.show');
    Route::get('/meetings/{meeting}/minutes/create', [MinuteController::class, 'create'])->name('minutes.create');
    Route::post('/meetings/{meeting}/minutes', [MinuteController::class, 'store'])->name('minutes.store');
    Route::get('/meetings/{meeting}/minutes/edit', [MinuteController::class, 'edit'])->name('minutes.edit');
    Route::put('/meetings/{meeting}/minutes', [MinuteController::class, 'update'])->name('minutes.update');

    // FOTO DOKUMENTASI
    Route::post('/meetings/{meeting}/photos', [MeetingPhotoController::class, 'store'])
        ->name('meetings.photos.store');

    Route::delete('/meetings/photos/{photo}', [MeetingPhotoController::class, 'destroy'])
        ->name('meetings.photos.destroy');
    
    // Link token → redirect login jika belum login
    Route::get('/absensi/{token}', [AttendanceController::class, 'handleToken'])
        ->name('attendance.token');

    // Halaman form absensi (setelah login)
    Route::get('/meetings/{meeting}/absensi', [AttendanceController::class, 'showForm'])
        ->middleware('auth')
        ->name('attendance.form');

    // Menyimpan absensi
    Route::post('/meetings/{meeting}/absensi', [AttendanceController::class, 'store'])
        ->middleware('auth')
        ->name('attendance.store');
    
    // Admin untuk Rekap Absensi
    Route::get('/meetings/{meeting}/attendance', [AdminAttendanceController::class, 'rekap'])
        ->name('admin.attendance.rekap')
        ->middleware(['auth']);
    
    // Download rekap laporan
    Route::get('/meetings/{meeting}/report', 
        [MeetingReportController::class, 'download']
    )->name('meetings.report');

    Route::get(
        '/meetings/{meeting}/notulensi/pdf',
        [MeetingController::class, 'notulensiPdf']
    )->name('meetings.notulensi.pdf');

    Route::post('/admin/users/import', [UserController::class, 'import'])
        ->middleware('role:admin')
        ->name('admin.users.import');

});

require __DIR__.'/auth.php';
