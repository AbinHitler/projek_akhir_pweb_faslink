@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('heading', 'Dashboard')

@section('content')
<div class="welcome-row simple-welcome">
  <div>
    <h1>Halo, Mahasiswa</h1>
    <p class="muted">Cari fasilitas kampus dan ajukan peminjaman untuk kegiatanmu.</p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-primary" href="{{ route('user.catalog') }}">
      <i class="bi bi-grid me-1"></i>Lihat Fasilitas
    </a>
    <a class="btn btn-outline-primary" href="{{ route('user.loan.create') }}">
      <i class="bi bi-plus-lg me-1"></i>Buat Pengajuan
    </a>
  </div>
</div>

<div class="row g-3 mb-4">
  @foreach ([
      ['label' => 'Fasilitas Tersedia', 'value' => $stats['total']],
      ['label' => 'Gedung', 'value' => $stats['gedung']],
      ['label' => 'Ruangan', 'value' => $stats['ruangan']],
      ['label' => 'Barang', 'value' => $stats['barang']],
  ] as $stat)
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div>
          <strong>{{ $stat['value'] }}</strong>
          <small>{{ $stat['label'] }}</small>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="panel mb-4">
  <div class="section-heading mt-0">
    <h3>Fasilitas tersedia</h3>
    <a href="{{ route('user.catalog') }}">Lihat semua</a>
  </div>

  @if ($facilities->isEmpty())
    <p class="text-muted mb-0">Belum ada fasilitas yang tersedia.</p>
  @else
    <div class="row g-3">
      @foreach ($facilities as $facility)
        <div class="col-md-6 col-xl-4">
          <div class="facility-card h-100">
            <div class="facility-placeholder">
              <i class="bi {{ ['gedung' => 'bi-buildings', 'ruangan' => 'bi-door-open', 'barang' => 'bi-box-seam'][$facility->type] ?? 'bi-building' }}"></i>
            </div>

            <div class="p-3">
              <div>
                <span class="badge text-bg-light">{{ ucfirst($facility->type) }}</span>
              </div>

              <h5 class="mb-0">{{ $facility->name }}</h5>

              <small class="text-muted">
                @if ($facility->type === 'ruangan')
                  {{ $facility->parent?->name ?? 'Lokasi belum diisi' }}
                @else
                  {{ $facility->location ?: 'Lokasi belum diisi' }}
                @endif
              </small>

              @if ($facility->type === 'ruangan')
                <small>Kapasitas: {{ $facility->capacity ?? '-' }} orang</small>
              @elseif ($facility->type === 'barang')
                <small>Stok tersedia: {{ $facility->available_stock }} unit</small>
              @endif

              <a href="{{ route('user.facility.detail', $facility) }}" class="btn btn-outline-primary btn-sm mt-2">
                Lihat Detail
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>

<div class="panel">
  <div class="section-heading mt-0">
    <h3>Pengajuan terbaru</h3>
    <a href="{{ route('user.loans') }}">Lihat semua</a>
  </div>

  @if ($recentLoans->isEmpty())
    <p class="text-muted mb-0">Belum ada pengajuan.</p>
  @else
    @foreach ($recentLoans as $loan)
      <div class="list-row">
        <div>
          <b>{{ $loan->code }} · {{ $loan->activity_name }}</b>
          <small>{{ $loan->facility_name }} · {{ $loan->start_at->format('d M Y') }}</small>
        </div>
        @include('partials.loan-status', ['status' => $loan->status])
      </div>
    @endforeach
  @endif
</div>
@endsection
