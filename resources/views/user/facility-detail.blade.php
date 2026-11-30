@extends('layouts.app')

@section('title', $facility->name)
@section('back')
<a class="back-link" href="{{ route('user.catalog') }}"><i class="bi bi-arrow-left"></i> Kembali ke Katalog</a>
@endsection

@section('content')
<div class="detail-hero">
    <div class="py-2 pe-2">
        <h1>{{ $facility->name }}</h1>
        <div class="info-line"><i class="bi bi-tag"></i> {{ ucfirst($facility->type) }}</div>
        @if($facility->location)
            <div class="info-line"><i class="bi bi-geo-alt"></i> {{ $facility->location }}</div>
        @endif
        @if($facility->type === 'ruangan' && $facility->capacity)
            <div class="info-line"><i class="bi bi-people"></i> Kapasitas {{ $facility->capacity }} orang</div>
        @endif
        @if($facility->type === 'barang')
            <div class="info-line"><i class="bi bi-box-seam"></i> Stok tersedia {{ $facility->available_stock }} unit</div>
        @endif
        @if($facility->category)
            <div class="info-line"><i class="bi bi-bookmark"></i> {{ $facility->category->name }}</div>
        @endif
        <p class="mt-3 mb-0 text-secondary">{{ $facility->description ?: 'Belum ada deskripsi fasilitas.' }}</p>
    </div>
</div>

<div class="card-soft mb-3">
    <h3>Informasi Fasilitas</h3>
    <dl class="info-table single mb-0">
        <dt><i class="bi bi-shield-check"></i> Kondisi</dt>
        <dd>{{ ucfirst($facility->condition) }}</dd>
        <dt><i class="bi bi-toggle-on"></i> Status</dt>
        <dd>{{ ucfirst(str_replace('_', ' ', $facility->status)) }}</dd>
        <dt><i class="bi bi-person-badge"></i> Penanggung Jawab</dt>
        <dd>{{ $facility->responsible ?: '-' }}</dd>
    </dl>
</div>

@if($facility->condition === 'baik' && $facility->status === 'aktif')
    <a class="btn btn-primary btn-block" href="{{ route('user.loan.create', ['facility' => $facility->id]) }}">
        Ajukan Peminjaman <i class="bi bi-arrow-right"></i>
    </a>
@else
    <button class="btn btn-primary btn-block" disabled>Fasilitas Tidak Tersedia</button>
@endif
@endsection
