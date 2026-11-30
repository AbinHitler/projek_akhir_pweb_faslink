@extends('layouts.app')

@section('title', 'Daftar Pengajuan')
@section('heading', 'Daftar Pengajuan')
@section('subheading', 'Pantau seluruh pengajuan yang dikirim mahasiswa.')

@section('content')
@php
    $label = config('faslink.status', []);
@endphp

<div class="card-soft">
    <form action="{{ route('admin.loans') }}" method="GET" class="row g-3 mb-4 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Cari Pengajuan</label>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari kode, pemohon, atau kegiatan..."
                    value="{{ request('keyword') }}"
                >
            </div>
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach($label as $key => $value)
                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Tanggal Pinjam</label>
            <input
                type="date"
                name="date"
                class="form-control"
                value="{{ request('date') }}"
            >
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">
                Cari
            </button>
            <a href="{{ route('admin.loans') }}" class="btn btn-light">
                <i class="bi bi-arrow-clockwise"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemohon</th>
                    <th>Kegiatan</th>
                    <th>Fasilitas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td>#{{ $loan->code }}</td>

                        <td>
                            {{ $loan->user->name ?? $loan->responsible_name ?? '-' }}
                        </td>

                        <td>
                            {{ $loan->activity_name ?? '-' }}
                        </td>

                        <td>
                            {{ $loan->facility_name ?? '-' }}
                        </td>

                        <td>
                            {{ $loan->start_at ? \Carbon\Carbon::parse($loan->start_at)->format('d/m/Y') : '-' }}
                        </td>

                        <td>
                            <span class="status {{ $loan->status }}">
                                {{ $label[$loan->status] ?? ucfirst($loan->status) }}
                            </span>
                        </td>

                        <td>
                            <a
                                class="btn-view"
                                href="{{ route('admin.verification', $loan->code) }}"
                            >
                                {{ $loan->status === 'pending' ? 'Verifikasi' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            Belum ada pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $loans->links() }}
    </div>
</div>
@endsection