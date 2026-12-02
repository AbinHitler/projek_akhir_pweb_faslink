<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'role' => 'admin',
            'stats' => [
                'total' => Loan::query()->count(),
                'pending' => Loan::query()->where('status', 'pending')->count(),
            ],
            'recentLoans' => Loan::query()
                ->with('user')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
