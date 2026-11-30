@extends('layouts.app')

@section('title', 'Katalog Fasilitas')
@section('heading', 'Katalog Fasilitas')
@section('subheading', 'Cari fasilitas kampus yang kamu butuhkan.')

@section('content')
<div class="card-soft mb-3 p-3">
    <form method="GET" action="{{ route('user.catalog') }}" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label" for="search">Cari fasilitas</label>
            <input class="form-control" id="search" name="search" value="{{ request('search', request('q')) }}" placeholder="Nama fasilitas...">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="type">Jenis fasilitas</label>
            <select class="form-select" id="type" name="type">
                <option value="">Semua jenis</option>
                <option value="gedung" @selected(request('type') === 'gedung')>Gedung</option>
                <option value="ruangan" @selected(request('type') === 'ruangan')>Ruangan</option>
                <option value="barang" @selected(request('type') === 'barang')>Barang</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($facilities as $facility)
        <div class="col-sm-6 col-xl-4">
            <div class="facility-card h-100">
                <div class="body">
                    <div class="name">
                        <span>{{ $facility->name }}</span>
                        <span class="status {{ $facility->condition === 'baik' ? 'approved' : 'warn' }}">
                            {{ ucfirst($facility->condition) }}
                        </span>
                    </div>
                    <div class="meta">
                        <div class="mb-1">{{ ucfirst($facility->type) }}</div>
                        @if($facility->location)
                            <div class="mb-1"><i class="bi bi-geo-alt"></i> {{ $facility->location }}</div>
                        @endif
                        @if($facility->type === 'ruangan' && $facility->capacity)
                            <div class="mb-1"><i class="bi bi-people"></i> Kapasitas {{ $facility->capacity }} orang</div>
                        @endif
                        @if($facility->type === 'barang')
                            <div class="mb-1"><i class="bi bi-box-seam"></i> Stok tersedia {{ $facility->available_stock }} unit</div>
                        @endif
                        @if($facility->category)
                            <div><i class="bi bi-tag"></i> {{ $facility->category->name }}</div>
                        @endif
                    </div>
                    <div class="spacer"></div>
                    <a class="btn-detail" href="{{ route('user.facility.detail', $facility) }}">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-state">Belum ada fasilitas yang tersedia atau fasilitas tidak ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $facilities->links() }}</div>
@endsection
