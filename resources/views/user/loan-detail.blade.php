@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('heading', 'Detail Pengajuan')
@section('content')
@php($statusLabel = config('faslink.status')[$loan->status] ?? ucfirst(str_replace('_',' ',$loan->status)))
<div class="card-soft mb-3"><div class="d-flex justify-content-between flex-wrap gap-2"><h4>{{ $loan->code }}</h4><span class="status {{ $loan->status }}">{{ $statusLabel }}</span></div>
<dl class="row mt-3"><dt class="col-sm-4">Nama kegiatan</dt><dd class="col-sm-8">{{ $loan->activity_name }}</dd><dt class="col-sm-4">Organisasi</dt><dd class="col-sm-8">{{ $loan->organization ?: '-' }}</dd><dt class="col-sm-4">Penanggung jawab</dt><dd class="col-sm-8">{{ $loan->responsible_name }} ({{ $loan->responsible_contact }})</dd><dt class="col-sm-4">Jumlah peserta</dt><dd class="col-sm-8">{{ $loan->participant_count }} orang</dd><dt class="col-sm-4">Waktu</dt><dd class="col-sm-8">{{ $loan->start_at->format('d/m/Y H:i') }} – {{ $loan->end_at->format('d/m/Y H:i') }}</dd><dt class="col-sm-4">Fasilitas</dt><dd class="col-sm-8">@foreach($loan->facilities as $facility)<div>{{ $facility->name }} ({{ $facility->pivot->quantity }} unit)</div>@endforeach</dd><dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8">{{ $loan->description }}</dd></dl>
<h5>Dokumen</h5>@forelse($loan->documents as $document)<div class="d-flex justify-content-between border rounded p-2 mb-2"><span>{{ $document->document_type === 'ktm' ? 'Kartu Tanda Mahasiswa' : 'Dokumen pendukung' }}: {{ $document->original_name }}</span><a href="{{ route('user.loan.document',[$loan->id,$document->id]) }}">Unduh</a></div>@empty<p class="text-muted">Belum ada dokumen.</p>@endforelse
</div>
<div class="card-soft d-flex flex-wrap gap-2">
<a class="btn btn-primary" href="{{ route('user.loan.edit',$loan) }}">Ubah Pengajuan</a>
<form method="POST" action="{{ route('user.loan.destroy',$loan) }}" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger" type="submit">Hapus Pengajuan</button></form>
</div>
@endsection
