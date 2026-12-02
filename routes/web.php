
<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DamageReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HandoverController;
use App\Http\Controllers\Admin\LoanController as AdminLoanController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\FacilityCatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung membuka dashboard mahasiswa (tanpa login)
Route::get('/', fn () => redirect()->route('user.dashboard'));

// Login khusus admin
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

// Halaman Mahasiswa
Route::prefix('faslink')->name('user.')->group(function () {

    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');

    // Katalog fasilitas
    Route::get('/katalog', [FacilityCatalogController::class, 'index'])
        ->name('catalog');

    // Detail fasilitas
    Route::get('/fasilitas/detail/{facility}', [FacilityCatalogController::class, 'show'])
        ->name('facility.detail');

    // Kalender ketersediaan (data untuk form pengajuan)
    Route::get('/kalender/data', [LoanController::class, 'calendarEvents'])
        ->name('calendar.events');

    // Pengajuan peminjaman
    Route::get('/pengajuan/buat', [LoanController::class, 'create'])
        ->name('loan.create');

    Route::post('/pengajuan', [LoanController::class, 'store'])
        ->name('loan.store');

    Route::get('/pengajuan-saya', [LoanController::class, 'index'])
        ->name('loans');

    Route::get('/pengajuan/{loan}/dokumen/{document}', [LoanController::class, 'downloadDocument'])
        ->name('loan.document');

    Route::get('/pengajuan/{loan}/edit', [LoanController::class, 'edit'])
        ->name('loan.edit');

    Route::put('/pengajuan/{loan}', [LoanController::class, 'update'])
        ->name('loan.update');

    Route::delete('/pengajuan/{loan}', [LoanController::class, 'destroy'])
        ->name('loan.destroy');

    Route::get('/pengajuan/{loan}', [LoanController::class, 'show'])
        ->name('loan.detail');
});

// Halaman Admin (wajib login admin)
Route::prefix('faslink/admin')->name('admin.')->middleware('admin')->group(function () {

    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Manajemen fasilitas
    Route::resource('facilities', FacilityController::class)
        ->except(['show'])
        ->names([
            'index' => 'facilities',
            'create' => 'facilities.create',
            'store' => 'facilities.store',
            'edit' => 'facilities.edit',
            'update' => 'facilities.update',
            'destroy' => 'facilities.destroy',
        ]);

    // Pengajuan peminjaman Admin
    Route::get('/pengajuan', [AdminLoanController::class, 'index'])
        ->name('loans');

    Route::get('/pengajuan/{loan}/dokumen/{document}', [AdminLoanController::class, 'downloadDocument'])
        ->name('loan.document');

    Route::get('/pengajuan/{loan}', [AdminLoanController::class, 'show'])
        ->name('loan.detail');

    // Menu Admin lainnya
    Route::get('/verifikasi', [VerificationController::class, 'index'])
        ->name('verification');

    Route::post('/verifikasi/{loan}/approve', [VerificationController::class, 'approve'])
        ->name('verification.approve');

    Route::post('/verifikasi/{loan}/reject', [VerificationController::class, 'reject'])
        ->name('verification.reject');

    Route::get('/riwayat-persetujuan', [VerificationController::class, 'history'])
        ->name('approvals');

    Route::get('/serah-terima', [HandoverController::class, 'index'])
        ->name('handover');

    Route::post('/serah-terima/{loan}', [HandoverController::class, 'storeHandover'])
        ->name('handover.store');

    Route::post('/pengembalian/{loan}', [HandoverController::class, 'storeReturn'])
        ->name('return.store');

    Route::get('/kerusakan', [DamageReportController::class, 'index'])
        ->name('damage');

    Route::post('/kerusakan', [DamageReportController::class, 'store'])
        ->name('damage.store');

    Route::post('/kerusakan/{damageReport}/resolve', [DamageReportController::class, 'resolve'])
        ->name('damage.resolve');
});
