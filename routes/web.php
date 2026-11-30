<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\FacilityCatalogController;
use App\Http\Controllers\LoanController;
use App\Models\Facility;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

Route::prefix('faslink')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $totalBuildings = Facility::where('type', 'gedung')->count();
        $totalRooms = Facility::where('type', 'ruangan')->count();
        $totalItems = Facility::where('type', 'barang')->count();

        $recentLoans = Loan::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        $label = config('faslink.status', []);

        return view('user.dashboard', compact(
            'user',
            'totalBuildings',
            'totalRooms',
            'totalItems',
            'recentLoans',
            'label'
        ));
    })->name('dashboard');

    Route::get('/katalog', [FacilityCatalogController::class, 'index'])->name('catalog');
    Route::get('/fasilitas/detail/{facility}', [FacilityCatalogController::class, 'show'])->name('facility.detail');

    Route::get('/kalender', [LoanController::class, 'calendar'])->name('calendar');
    Route::get('/kalender/data', [LoanController::class, 'calendarEvents'])->name('calendar.events');

    Route::get('/pengajuan/buat', [LoanController::class, 'create'])->name('loan.create');
    Route::post('/pengajuan', [LoanController::class, 'store'])->name('loan.store');
    Route::get('/pengajuan-saya', [LoanController::class, 'index'])->name('loans');
    Route::get('/pengajuan/{loan}/dokumen/{document}', [LoanController::class, 'downloadDocument'])->name('loan.document');
    Route::get('/pengajuan/{loan}/edit', [LoanController::class, 'edit'])->name('loan.edit');
    Route::put('/pengajuan/{loan}', [LoanController::class, 'update'])->name('loan.update');
    Route::delete('/pengajuan/{loan}', [LoanController::class, 'destroy'])->name('loan.destroy');
    Route::get('/pengajuan/{loan}', [LoanController::class, 'show'])->name('loan.detail');

    Route::view('/riwayat', 'user.history')->name('history');
    Route::view('/profil', 'user.profile')->name('profile');
});

Route::prefix('faslink/admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', function () {
        $totalLoans = Loan::count();
        $approvedLoans = Loan::where('status', 'approved')->count();
        $pendingLoans = Loan::whereIn('status', ['pending_admin', 'pending'])->count();

        $recentLoans = Loan::latest()->take(4)->get();

        $startMonth = now()->startOfMonth()->subMonths(11);

        $monthlyLoans = Loan::where('created_at', '>=', $startMonth)
            ->get(['created_at'])
            ->groupBy(fn ($loan) => $loan->created_at->format('Y-m'));

        $labels = [];
        $trend = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');

            $labels[] = $month->locale('id')->isoFormat('MMM');
            $trend[] = $monthlyLoans->get($key)?->count() ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalLoans',
            'approvedLoans',
            'pendingLoans',
            'recentLoans',
            'labels',
            'trend'
        ));
    })->name('dashboard');

    Route::resource('facilities', FacilityController::class)->names([
        'index' => 'facilities',
        'create' => 'facilities.create',
        'store' => 'facilities.store',
        'show' => 'facilities.show',
        'edit' => 'facilities.edit',
        'update' => 'facilities.update',
        'destroy' => 'facilities.destroy',
    ]);

    Route::get('/pengajuan', [LoanController::class, 'adminIndex'])->name('loans');
    Route::get('/pengajuan/{loan}/dokumen/{document}', [LoanController::class, 'adminDownloadDocument'])->name('loan.document');
    Route::get('/pengajuan/{loan}', [LoanController::class, 'adminShow'])->name('loan.detail');
    Route::get('/verifikasi', [LoanController::class, 'verificationIndex'])
    ->name('verification');
    Route::post('/pengajuan/{loan}/keputusan', [LoanController::class, 'processDecision'])
    ->name('loan.decision');
    Route::view('/riwayat-persetujuan', 'admin.approvals', ['role' => 'admin'])->name('approvals');
    Route::view('/serah-terima', 'admin.handover', ['role' => 'admin'])->name('handover');
    Route::view('/kerusakan', 'admin.damage', ['role' => 'admin'])->name('damage');
    Route::view('/laporan', 'admin.reports', ['role' => 'admin'])->name('reports');
    Route::view('/pengguna', 'admin.users', ['role' => 'admin'])->name('users');
    Route::view('/pengaturan', 'admin.profile', ['role' => 'admin'])->name('profile');
});
