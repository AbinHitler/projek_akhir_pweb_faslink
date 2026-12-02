@extends('layouts.app')

@section('title', 'Kerusakan dan Kehilangan')
@section('heading', 'Kerusakan / Kehilangan')

@section('content')
<div class="page-intro">
    <div>
        <h1>Laporan Kerusakan / Kehilangan</h1>
        <p class="muted">Catat fasilitas yang rusak atau hilang agar ketersediaannya diperbarui.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#damageModal">
        <i class="bi bi-plus-lg me-1"></i>Buat Laporan
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div><strong>{{ $counts['open'] }}</strong><small>Belum Ditangani</small></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div><strong>{{ $counts['rusak'] }}</strong><small>Kerusakan</small></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div><strong>{{ $counts['hilang'] }}</strong><small>Kehilangan</small></div>
        </div>
    </div>
</div>

<div class="panel mb-3">
    <form method="GET" action="{{ route('admin.damage') }}">
        <div class="row g-2 align-items-end">
            <div class="col-lg-5">
                <label class="form-label">Cari fasilitas</label>
                <input type="search" name="search" class="form-control"
                    value="{{ request('search') }}" placeholder="Nama fasilitas">
            </div>
            <div class="col-lg-3">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select">
                    <option value="">Semua jenis</option>
                    <option value="rusak" @selected(request('type') === 'rusak')>Kerusakan</option>
                    <option value="hilang" @selected(request('type') === 'hilang')>Kehilangan</option>
                </select>
            </div>
            <div class="col-lg-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="open" @selected(request('status') === 'open')>Belum Ditangani</option>
                    <option value="resolved" @selected(request('status') === 'resolved')>Selesai</option>
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
                <a href="{{ route('admin.damage') }}" class="btn btn-light">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="panel table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Fasilitas</th>
                <th>Jumlah</th>
                <th>Jenis</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Dilaporkan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>
                        @if ($report->loan)
                            <a href="{{ route('admin.loan.detail', $report->loan->id) }}">{{ $report->loan->code }}</a>
                        @else
                            #DG-{{ str_pad((string) $report->id, 3, '0', STR_PAD_LEFT) }}
                        @endif
                    </td>
                    <td>{{ $report->facility_name }}</td>
                    <td>{{ $report->quantity }}</td>
                    <td>
                        @if ($report->damage_type === 'rusak')
                            <i class="bi bi-tools me-1"></i>Kerusakan
                        @else
                            <i class="bi bi-question-circle me-1"></i>Kehilangan
                        @endif
                    </td>
                    <td>{{ $report->description ?: '-' }}</td>
                    <td>
                        @if ($report->status === 'open')
                            <span class="status pending">Dalam pemeriksaan</span>
                        @else
                            <span class="status approved">Selesai</span>
                        @endif
                    </td>
                    <td>
                        {{ $report->created_at->format('d M Y') }}
                        <small class="text-muted d-block">{{ $report->reporter->name ?? '-' }}</small>
                    </td>
                    <td>
                        @if ($report->status === 'open')
                            <button type="button" class="btn btn-sm btn-primary"
                                data-bs-toggle="modal" data-bs-target="#resolveModal{{ $report->id }}">
                                Tandai Selesai
                            </button>
                        @else
                            <small class="text-muted">
                                {{ $report->resolution_note ?: '-' }}
                                @if ($report->resolver)
                                    <span class="d-block">oleh {{ $report->resolver->name }}</span>
                                @endif
                            </small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Belum ada laporan kerusakan / kehilangan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($reports->hasPages())
        <div class="p-3">{{ $reports->links() }}</div>
    @endif
</div>

{{-- Modal buat laporan --}}
<div class="modal fade" id="damageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.damage.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Kerusakan / Kehilangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Fasilitas terdampak *</label>
                    <select name="facility_name" class="form-select mb-3" required>
                        <option value="">Pilih fasilitas</option>
                        @foreach ($facilities->groupBy('type') as $type => $group)
                            <optgroup label="{{ ucfirst($type) }}">
                                @foreach ($group as $facility)
                                    <option value="{{ $facility->name }}" @selected(old('facility_name') === $facility->name)>
                                        {{ $facility->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>

                    <label class="form-label">Jumlah terdampak *</label>
                    <input type="number" name="quantity" min="1" class="form-control mb-3" required
                        value="{{ old('quantity', 1) }}">

                    <label class="form-label">Jenis masalah *</label>
                    <select name="damage_type" class="form-select mb-3" required>
                        <option value="rusak" @selected(old('damage_type') === 'rusak')>Kerusakan</option>
                        <option value="hilang" @selected(old('damage_type') === 'hilang')>Kehilangan</option>
                    </select>

                    <label class="form-label">Deskripsi masalah *</label>
                    <textarea name="description" class="form-control" rows="3" required
                        placeholder="Jelaskan kerusakan atau kehilangan...">{{ old('description') }}</textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal tandai selesai --}}
@foreach ($reports as $report)
    @if ($report->status === 'open')
        <div class="modal fade" id="resolveModal{{ $report->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.damage.resolve', $report) }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Tandai Selesai · {{ $report->facility_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Catatan penanganan *</label>
                            <textarea name="resolution_note" class="form-control" rows="3" required
                                placeholder="Tindakan yang sudah dilakukan...">{{ old('resolution_note') }}</textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Tandai Selesai</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
