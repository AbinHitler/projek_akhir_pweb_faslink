<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Loan::query()
            ->with(['documents', 'user'])
            ->latest();

        if ($request->filled('keyword')) {
            $keyword = $request->string('keyword')->toString();

            $query->where(function ($query) use ($keyword) {
                $query->where('code', 'like', "%{$keyword}%")
                    ->orWhere('responsible_name', 'like', "%{$keyword}%")
                    ->orWhere('activity_name', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->string('date')->toString());
        }

        $loans = $query->paginate(10)->withQueryString();

        return view('admin.loans', compact('loans') + ['role' => 'admin']);
    }

    public function show(Loan $loan): View
    {
        $loan->load(['documents', 'user']);

        return view('admin.loan-detail', compact('loan') + ['role' => 'admin']);
    }

    public function downloadDocument(Loan $loan, int $document)
    {
        $documentData = $loan->documents()->findOrFail($document);
        $filePath = Storage::disk('local')->path($documentData->file_path);

        abort_unless(file_exists($filePath), 404, 'File dokumen tidak ditemukan.');

        return response()->download($filePath, $documentData->original_name);
    }
}
