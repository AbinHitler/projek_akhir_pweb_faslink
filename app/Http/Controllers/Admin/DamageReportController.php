<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = DamageReport::query()
            ->with(['loan', 'reporter', 'resolver'])
            ->when($request->filled('type'), fn ($q) => $q->where('damage_type', (string) $request->input('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', (string) $request->input('status')))
            ->when($request->filled('search'), fn ($q) => $q->where('facility_name', 'like', '%' . (string) $request->input('search') . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $facilities = Facility::query()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $counts = [
            'open' => DamageReport::where('status', 'open')->count(),
            'rusak' => DamageReport::where('damage_type', 'rusak')->count(),
            'hilang' => DamageReport::where('damage_type', 'hilang')->count(),
        ];

        return view('admin.damage', [
            'reports' => $reports,
            'facilities' => $facilities,
            'counts' => $counts,
            'role' => 'admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facility_name' => [
                'required',
                'string',
                'max:150',
                Rule::exists('facilities', 'name')->whereNull('deleted_at'),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'damage_type' => ['required', 'in:rusak,hilang'],
            'description' => ['required', 'string', 'max:2000'],
        ], [
            'facility_name.required' => 'Fasilitas wajib dipilih.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            DamageReport::create([
                'loan_id' => null,
                'facility_name' => $validated['facility_name'],
                'quantity' => $validated['quantity'],
                'damage_type' => $validated['damage_type'],
                'description' => $validated['description'],
                'status' => 'open',
                'reported_by' => Auth::id(),
            ])->applyStockImpact();
        });

        return back()->with('success', 'Laporan kerusakan / kehilangan berhasil dibuat.');
    }

    public function resolve(Request $request, DamageReport $damageReport): RedirectResponse
    {
        abort_unless(
            $damageReport->status === 'open',
            403,
            'Laporan ini sudah ditandai selesai.'
        );

        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'max:2000'],
        ], [
            'resolution_note.required' => 'Catatan penanganan wajib diisi.',
        ]);

        $damageReport->update([
            'status' => 'resolved',
            'resolution_note' => $validated['resolution_note'],
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Laporan berhasil ditandai selesai.');
    }
}
