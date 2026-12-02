<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;
use App\Models\Handover;
use App\Models\Loan;
use App\Models\LoanReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HandoverController extends Controller
{
    public function index(): View
    {
        $approvedLoans = Loan::query()
            ->with('user')
            ->where('status', 'approved')
            ->orderBy('start_at')
            ->get();

        $inUseLoans = Loan::query()
            ->with(['user', 'handover'])
            ->where('status', 'in-use')
            ->orderBy('start_at')
            ->get();

        $recentHandovers = Handover::query()
            ->with(['loan', 'admin'])
            ->latest('handed_at')
            ->take(5)
            ->get();

        $recentReturns = LoanReturn::query()
            ->with(['loan', 'admin'])
            ->latest('returned_at')
            ->take(5)
            ->get();

        return view('admin.handover', [
            'approvedLoans' => $approvedLoans,
            'inUseLoans' => $inUseLoans,
            'recentHandovers' => $recentHandovers,
            'recentReturns' => $recentReturns,
            'role' => 'admin',
        ]);
    }

    public function storeHandover(Request $request, Loan $loan): RedirectResponse
    {
        abort_unless(
            $loan->status === 'approved',
            403,
            'Serah terima hanya bisa dicatat untuk pengajuan yang sudah disetujui.'
        );

        $validated = $request->validate([
            'received_by' => ['required', 'string', 'max:150'],
            'handed_at' => ['required', 'date'],
            'item_condition' => ['required', 'in:baik,rusak'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'received_by.required' => 'Nama penerima wajib diisi.',
            'handed_at.required' => 'Tanggal serah terima wajib diisi.',
        ]);

        DB::transaction(function () use ($loan, $validated) {
            Handover::create([
                'loan_id' => $loan->id,
                'admin_id' => Auth::id(),
                'received_by' => $validated['received_by'],
                'handed_at' => $validated['handed_at'],
                'item_condition' => $validated['item_condition'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $loan->update(['status' => 'in-use']);
        });

        return redirect()
            ->route('admin.handover', ['tab' => 'handover'])
            ->with('success', 'Serah terima pengajuan ' . $loan->code . ' berhasil dicatat.');
    }

    public function storeReturn(Request $request, Loan $loan): RedirectResponse
    {
        abort_unless(
            $loan->status === 'in-use',
            403,
            'Pengembalian hanya bisa diproses untuk fasilitas yang sedang digunakan.'
        );

        $validated = $request->validate([
            'returned_by' => ['required', 'string', 'max:150'],
            'returned_at' => ['required', 'date'],
            'item_condition' => ['required', 'in:baik,rusak,hilang'],
            'damage_note' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'returned_by.required' => 'Nama pengembali wajib diisi.',
            'returned_at.required' => 'Tanggal pengembalian wajib diisi.',
        ]);

        DB::transaction(function () use ($loan, $validated) {
            LoanReturn::create([
                'loan_id' => $loan->id,
                'admin_id' => Auth::id(),
                'returned_by' => $validated['returned_by'],
                'returned_at' => $validated['returned_at'],
                'item_condition' => $validated['item_condition'],
                'damage_note' => $validated['damage_note'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $loan->update(['status' => 'completed']);

            if (in_array($validated['item_condition'], ['rusak', 'hilang'], true)) {
                DamageReport::create([
                    'loan_id' => $loan->id,
                    'facility_name' => $loan->facility_name,
                    'quantity' => $loan->quantity,
                    'damage_type' => $validated['item_condition'],
                    'description' => $validated['damage_note']
                        ?: ('Pengembalian ' . $loan->code . ' dengan kondisi ' . $validated['item_condition'] . '.'),
                    'status' => 'open',
                    'reported_by' => Auth::id(),
                ])->applyStockImpact();
            }
        });

        return redirect()
            ->route('admin.handover', ['tab' => 'return'])
            ->with('success', 'Pengembalian pengajuan ' . $loan->code . ' berhasil dicatat.');
    }
}
