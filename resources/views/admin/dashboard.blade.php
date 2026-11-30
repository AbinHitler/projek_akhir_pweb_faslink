
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Selamat Datang, Admin!')
@section('subheading', 'Kelola peminjaman fasilitas kampus dengan mudah.')

@section('content')

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon blue">
                <i class="bi bi-file-earmark-text"></i>
            </span>
            <div>
                <strong>{{ $totalLoans }}</strong>
                <small>Total Pengajuan</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon green">
                <i class="bi bi-check2-square"></i>
            </span>
            <div>
                <strong>{{ $approvedLoans }}</strong>
                <small>Disetujui</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-tile">
            <span class="stat-icon amber">
                <i class="bi bi-hourglass-split"></i>
            </span>
            <div>
                <strong>{{ $pendingLoans }}</strong>
                <small>Menunggu</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="card-soft h-100">
            <div class="section-head">
                <h3>Statistik Peminjaman</h3>

                <select class="form-select form-select-sm w-auto"
                        id="rangeSel"
                        aria-label="Rentang bulan">
                    <option value="3">3 Bulan</option>
                    <option value="6" selected>6 Bulan</option>
                    <option value="12">12 Bulan</option>
                </select>
            </div>

            <div class="chart-wrap"
                 data-chart
                 data-range="#rangeSel"
                 data-count="6"
                 data-values="{{ json_encode($trend) }}"
                 data-labels="{{ json_encode($labels) }}">
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card-soft h-100">
            <div class="section-head">
                <h3>Pengajuan Terbaru</h3>
                <a href="{{ route('admin.loans') }}">
                    Lihat Semua <i class="bi bi-chevron-right"></i>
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
                            {{ $loan->created_at?->format('d M Y') }}
                        </small>
                    </div>

                    <span class="status">
                        {{ ucfirst($loan->status) }}
                    </span>
                </div>
            @empty
                <p class="text-muted text-center py-4 mb-0">
                    Belum ada pengajuan.
                </p>
            @endforelse
        </div>
    </div>
</div>

@endsection