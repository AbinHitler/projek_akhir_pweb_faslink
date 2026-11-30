<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $facilities = Facility::with(['parent', 'category'])
            ->where('status', 'aktif')
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->string('search')->toString() . '%'))
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%' . $request->string('q')->toString() . '%'))
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('user.catalog', compact('facilities'));
    }

    public function show(Facility $facility): View
    {
        abort_unless($facility->status === 'aktif', 404);

        return view('user.facility-detail', [
            'facility' => $facility->load(['parent', 'category']),
        ]);
    }
}
