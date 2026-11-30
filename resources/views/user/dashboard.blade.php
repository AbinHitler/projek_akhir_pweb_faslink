@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('heading', 'Halo, ' . $user->name . '! 👋')
@section('subheading', 'Selamat datang di FASLINK. Yuk, pinjam fasilitas kampus dengan mudah.')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon blue">
                <i class="bi bi-bank"></i>
            </span>
            <div>
                <strong>{{ $totalBuildings }}</strong>
                <small>Gedung</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon cream">
                <i class="bi bi-door-open"></i>
            </span>
            <div>
                <strong>{{ $totalRooms }}</strong>
                <small>Ruangan</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon blue">
                <i class="bi bi-box-seam"></i>
            </span>
            <div>
                <strong>{{ $totalItems }}</strong>
                <small>Barang</small>
            </div>
        </div>
    </div>
</div>

<div class="hero-panel mb-4">
    <div>
        <h2>
            Pinjam Fasilitas Kampus
            <br>
            Lebih Mudah dengan FASLINK!
        </h2>

        <p>
            Cari, ajukan, dan pantau peminjaman fasilitas kampus
            dalam satu sistem.
        </p>

        <a href="{{ route('user.catalog') }}" class="btn btn-primary">
            Cari Fasilitas
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<div class="card-soft p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h3 class="mb-1">Pengajuan Terbaru</h3>
            <small class="text-muted">
                Daftar peminjaman fasilitas yang kamu ajukan.
            </small>
        </div>

        <a href="{{ route('user.loans') }}" class="btn btn-primary btn-sm px-3">
            Lihat Semua
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @forelse($recentLoans as $loan)
        <div class="list-row">
            <span class="ico">
                <i class="bi bi-calendar-check"></i>
            </span>

            <div class="grow">
                <b>{{ $loan->activity_name }}</b>
                <small>
                    {{ $loan->facility_name ?? 'Fasilitas belum ditentukan' }}
                    ·
                    {{ $loan->created_at?->format('d/m/Y') ?? '-' }}
                </small>
            </div>

            <span class="status {{ $loan->status }}">
                {{ $label[$loan->status] ?? ucfirst($loan->status) }}
            </span>

            <a
                class="text-link"
                href="{{ route('user.loan.detail', $loan->code) }}"
                aria-label="Lihat detail pengajuan"
            >
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    @empty
        <div class="text-center py-4">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <p class="mb-2 mt-2">Belum ada pengajuan peminjaman.</p>
            <a href="{{ route('user.catalog') }}" class="btn btn-outline-primary btn-sm">
                Cari Fasilitas
            </a>
        </div>
    @endforelse
</div>

@endsection