@extends('layouts.app')

@section('title', 'Serah Terima & Pengembalian')
@section('heading', 'Serah Terima & Pengembalian')

@php($activeTab = request('tab') === 'return' ? 'return' : 'handover')

@section('content')
<div class="page-intro">
    <div>
        <h1>Serah Terima & Pengembalian</h1>
        <p class="muted">Catat penyerahan fasilitas kepada peminjam dan pemeriksaan saat dikembalikan.</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<ul class="nav nav-tabs mb-3" id="handoverTab">
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'handover' ? 'active' : '' }}"
            data-bs-toggle="tab" data-bs-target="#tab-handover" type="button">
            <i class="bi bi-box-arrow-right me-1"></i>Serah Terima
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link {{ $activeTab === 'return' ? 'active' : '' }}"
            data-bs-toggle="tab" data-bs-target="#tab-return" type="button">
            <i class="bi bi-box-arrow-in-left me-1"></i>Pengembalian
        </button>
    </li>
</ul>

<div class="tab-content">

    {{-- Tab Serah Terima --}}
    <div class="tab-pane fade {{ $activeTab === 'handover' ? 'show active' : '' }}" id="tab-handover">
        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Peminjam</th>
                            <th>Fasilitas</th>
                            <th>Jadwal Mulai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($approvedLoans as $loan)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.loan.detail', $loan->id) }}">{{ $loan->code }}</a>
                                </td>
                                <td>{{ $loan->user->name ?? $loan->responsible_name }}</td>
                                <td>{{ $loan->facility_name }} ({{ $loan->quantity }})</td>
                                <td>{{ $loan->start_at->format('d M Y H:i') }}</td>
                                <td>@include('partials.loan-status', ['status' => $loan->status])</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal" data-bs-target="#handoverModal{{ $loan->id }}">
                                        Catat Serah Terima
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada pengajuan yang menunggu serah terima.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($recentHandovers->isNotEmpty())
            <div class="panel mt-3">
                <div class="section-heading mt-0">
                    <h3>Serah terima terbaru</h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Fasilitas</th>
                                <th>Diterima oleh</th>
                                <th>Kondisi</th>
                                <th>Waktu</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentHandovers as $handover)
                                <tr>
                                    <td>{{ $handover->loan?->code ?? '-' }}</td>
                                    <td>{{ $handover->loan?->facility_name ?? '-' }}</td>
                                    <td>{{ $handover->received_by }}</td>
                                    <td>{{ ucfirst($handover->item_condition) }}</td>
                                    <td>{{ $handover->handed_at->format('d M Y H:i') }}</td>
                                    <td>{{ $handover->admin->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Tab Pengembalian --}}
    <div class="tab-pane fade {{ $activeTab === 'return' ? 'show active' : '' }}" id="tab-return">
        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Peminjam</th>
                            <th>Fasilitas</th>
                            <th>Jadwal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inUseLoans as $loan)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.loan.detail', $loan->id) }}">{{ $loan->code }}</a>
                                </td>
                                <td>{{ $loan->user->name ?? $loan->responsible_name }}</td>
                                <td>{{ $loan->facility_name }} ({{ $loan->quantity }})</td>
                                <td>{{ $loan->end_at->format('d M Y H:i') }}</td>
                                <td>@include('partials.loan-status', ['status' => $loan->status])</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal" data-bs-target="#returnModal{{ $loan->id }}">
                                        Proses Pengembalian
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada fasilitas yang sedang dipinjam.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($recentReturns->isNotEmpty())
            <div class="panel mt-3">
                <div class="section-heading mt-0">
                    <h3>Pengembalian terbaru</h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Fasilitas</th>
                                <th>Dikembalikan oleh</th>
                                <th>Kondisi</th>
                                <th>Waktu</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentReturns as $return)
                                <tr>
                                    <td>{{ $return->loan?->code ?? '-' }}</td>
                                    <td>{{ $return->loan?->facility_name ?? '-' }}</td>
                                    <td>{{ $return->returned_by }}</td>
                                    <td>{{ ucfirst($return->item_condition) }}</td>
                                    <td>{{ $return->returned_at->format('d M Y H:i') }}</td>
                                    <td>{{ $return->admin->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

</div>

{{-- Modal Serah Terima --}}
@foreach ($approvedLoans as $loan)
    <div class="modal fade" id="handoverModal{{ $loan->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.handover.store', $loan) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Catat Serah Terima · {{ $loan->code }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="muted small">
                            Fasilitas: <strong>{{ $loan->facility_name }}</strong> ({{ $loan->quantity }})
                        </p>

                        <label class="form-label">Peminjam yang menerima *</label>
                        <input name="received_by" class="form-control mb-3" required maxlength="150"
                            value="{{ old('received_by', $loan->user->name ?? $loan->responsible_name) }}">

                        <label class="form-label">Tanggal & waktu serah terima *</label>
                        <input type="datetime-local" name="handed_at" class="form-control mb-3" required
                            value="{{ old('handed_at', now()->format('Y-m-d\TH:i')) }}">

                        <label class="form-label">Kondisi awal fasilitas *</label>
                        <select name="item_condition" class="form-select mb-3" required>
                            <option value="baik" @selected(old('item_condition') === 'baik')>Baik</option>
                            <option value="rusak" @selected(old('item_condition') === 'rusak')>Rusak</option>
                        </select>

                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Serah Terima</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- Modal Pengembalian --}}
@foreach ($inUseLoans as $loan)
    <div class="modal fade" id="returnModal{{ $loan->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.return.store', $loan) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Proses Pengembalian · {{ $loan->code }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="muted small">
                            Fasilitas: <strong>{{ $loan->facility_name }}</strong> ({{ $loan->quantity }})
                        </p>

                        <label class="form-label">Nama pengembali *</label>
                        <input name="returned_by" class="form-control mb-3" required maxlength="150"
                            value="{{ old('returned_by', $loan->user->name ?? $loan->responsible_name) }}">

                        <label class="form-label">Tanggal & waktu pengembalian *</label>
                        <input type="datetime-local" name="returned_at" class="form-control mb-3" required
                            value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}">

                        <label class="form-label">Kondisi akhir fasilitas *</label>
                        <select name="item_condition" class="form-select mb-3" required>
                            <option value="baik" @selected(old('item_condition') === 'baik')>Baik</option>
                            <option value="rusak" @selected(old('item_condition') === 'rusak')>Rusak</option>
                            <option value="hilang" @selected(old('item_condition') === 'hilang')>Hilang</option>
                        </select>

                        <label class="form-label">Catatan kerusakan / kehilangan</label>
                        <textarea name="damage_note" class="form-control mb-3" rows="2"
                            placeholder="Isi jika ada kerusakan atau kehilangan">{{ old('damage_note') }}</textarea>

                        <label class="form-label">Catatan pemeriksaan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
