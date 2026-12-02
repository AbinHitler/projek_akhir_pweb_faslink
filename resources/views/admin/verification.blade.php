@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan')
@section('heading', 'Verifikasi & Persetujuan')

@section('content')
<div class="page-intro">
    <div>
        <h1>Verifikasi Pengajuan</h1>
        <p class="muted">Periksa pengajuan yang menunggu, lalu setujui atau tolak.</p>
    </div>
    <span class="status pending">{{ $loans->total() }} menunggu verifikasi</span>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

@forelse ($loans as $loan)
    <div class="panel mb-3">
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="eyebrow">{{ $loan->code }}</span>
                        <h3 class="mt-1 mb-1">{{ $loan->activity_name }}</h3>
                        <p class="muted mb-0">
                            Diajukan oleh {{ $loan->user->name ?? $loan->responsible_name }}
                            · {{ $loan->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    @include('partials.loan-status', ['status' => 'pending'])
                </div>

                <dl class="detail-list mt-3">
                    <dt>Fasilitas</dt>
                    <dd>{{ $loan->facility_name }} ({{ $loan->quantity }})</dd>

                    <dt>Jadwal</dt>
                    <dd>
                        {{ $loan->start_at->format('d M Y H:i') }}
                        – {{ $loan->end_at->format('H:i') }}
                    </dd>

                    <dt>Jumlah peserta</dt>
                    <dd>{{ $loan->participant_count }} orang</dd>

                    <dt>Penanggung jawab</dt>
                    <dd>{{ $loan->responsible_name }} · {{ $loan->responsible_contact }}</dd>

                    <dt>Organisasi</dt>
                    <dd>{{ $loan->organization ?: '-' }}</dd>
                </dl>

                <a href="{{ route('admin.loan.detail', $loan->id) }}">
                    Lihat detail lengkap & dokumen
                </a>
            </div>

            <div class="col-lg-5">
                <form method="POST" action="{{ route('admin.verification.approve', $loan) }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100"
                        onclick="return confirm('Setujui pengajuan ini?')">
                        <i class="bi bi-check-lg me-1"></i>Setujui Pengajuan
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.verification.reject', $loan) }}">
                    @csrf
                    <label class="form-label">Alasan penolakan / catatan revisi *</label>
                    <textarea name="notes" class="form-control mb-2" rows="3" required
                        placeholder="Tuliskan alasan penolakan..."></textarea>
                    <button type="submit" class="btn btn-outline-danger w-100"
                        onclick="return confirm('Tolak pengajuan ini?')">
                        <i class="bi bi-x-lg me-1"></i>Tolak Pengajuan
                    </button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="panel text-center text-muted py-5">
        Tidak ada pengajuan yang menunggu verifikasi.
    </div>
@endforelse

@if ($loans->hasPages())
    <div class="p-3">{{ $loans->links() }}</div>
@endif
@endsection
