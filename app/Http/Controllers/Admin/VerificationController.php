<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApprovalHistory;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with(['documents', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.verification', [
            'loans' => $loans,
            'role' => 'admin',
        ]);
    }

    public function approve(Loan $loan): RedirectResponse
    {
        $this->ensurePending($loan);

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status' => 'approved',
                'rejection_note' => null,
            ]);

            ApprovalHistory::create([
                'loan_id' => $loan->id,
                'admin_id' => Auth::id(),
                'action' => 'approved',
                'notes' => null,
            ]);
        });

        return back()->with('success', 'Pengajuan ' . $loan->code . ' berhasil disetujui.');
    }

    public function reject(Request $request, Loan $loan): RedirectResponse
    {
        $this->ensurePending($loan);

        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
            'notes.min' => 'Alasan penolakan minimal 3 karakter.',
            'notes.max' => 'Alasan penolakan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($loan, $validated) {
            $loan->update([
                'status' => 'rejected',
                'rejection_note' => $validated['notes'],
            ]);

            ApprovalHistory::create([
                'loan_id' => $loan->id,
                'admin_id' => Auth::id(),
                'action' => 'rejected',
                'notes' => $validated['notes'],
            ]);
        });

        return back()->with('success', 'Pengajuan ' . $loan->code . ' ditolak.');
    }

    public function history(): View
    {
        $histories = ApprovalHistory::query()
            ->with(['loan', 'admin'])
            ->latest()
            ->paginate(15);

        return view('admin.approvals', [
            'histories' => $histories,
            'role' => 'admin',
        ]);
    }

    private function ensurePending(Loan $loan): void
    {
        abort_unless(
            $loan->status === 'pending',
            403,
            'Hanya pengajuan berstatus Menunggu yang bisa diproses.'
        );
    }
}
