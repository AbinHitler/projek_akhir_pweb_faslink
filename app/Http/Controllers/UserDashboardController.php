<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => $this->availableFacilities()->count(),
            'gedung' => $this->availableFacilities()->where('type', 'gedung')->count(),
            'ruangan' => $this->availableFacilities()->where('type', 'ruangan')->count(),
            'barang' => $this->availableFacilities()->where('type', 'barang')->count(),
        ];

        $facilities = $this->availableFacilities()
            ->with('parent')
            ->orderBy('type')
            ->orderBy('name')
            ->take(6)
            ->get();

        $recentLoans = Loan::query()
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', [
            'role' => 'user',
            'stats' => $stats,
            'facilities' => $facilities,
            'recentLoans' => $recentLoans,
        ]);
    }

    private function availableFacilities(): Builder
    {
        return Facility::query()
            ->where('status', 'aktif')
            ->where('condition', 'baik');
    }
}
