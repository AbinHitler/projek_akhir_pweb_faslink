@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')

@section('content')
<div class="welcome-row simple-welcome">
  <div>
    <h1>Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h1>
    <p class="muted">Berikut ringkasan aktivitas peminjaman fasilitas kampus.</p>
  </div>
  <a href="{{ route('admin.verification') }}" class="btn btn-primary">Periksa Pengajuan</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-sm-6">
    <div class="stat-card simple-stat">
      <div><strong>{{ $stats['total'] }}</strong><small>Total Pengajuan</small></div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="stat-card simple-stat">
      <div><strong>{{ $stats['pending'] }}</strong><small>Menunggu Verifikasi</small></div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="section-heading mt-0">
    <h3>Pengajuan terbaru</h3>
    <a href="{{ route('admin.loans') }}">Lihat semua</a>
  </div>

  @forelse ($recentLoans as $loan)
    <div class="list-row">
      <div>
        <b>{{ $loan->code }} · {{ $loan->activity_name }}</b>
        <small>
          {{ $loan->user->name ?? $loan->responsible_name }}
          · {{ $loan->start_at->format('d M Y') }}
        </small>
      </div>
      @include('partials.loan-status', ['status' => $loan->status])
    </div>
  @empty
    <p class="text-muted mb-0">Belum ada pengajuan.</p>
  @endforelse
</div>
@endsection
