@extends('layouts.app')
@section('title','Pengajuan Saya')
@section('heading','Pengajuan Saya')
@section('subheading','Daftar pengajuan yang kamu buat.')
@section('content')
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="{{ route('user.loan.create') }}">Buat Pengajuan</a></div>
<div class="card-soft table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Kegiatan</th><th>Fasilitas</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($loans as $loan)<tr><td>{{ $loan->code }}</td><td>{{ $loan->activity_name }}</td><td>{{ $loan->facilities->pluck('name')->join(', ') ?: $loan->facility_name }}</td><td>{{ $loan->start_at->format('d/m/Y H:i') }} – {{ $loan->end_at->format('H:i') }}</td><td>{{ config('faslink.status')[$loan->status] ?? ucfirst(str_replace('_',' ',$loan->status)) }}</td><td><a href="{{ route('user.loan.detail',$loan) }}">Detail</a>@if($loan->status==='pending_admin') | <a href="{{ route('user.loan.edit',$loan) }}">Edit</a>@endif</td></tr>@empty<tr><td colspan="6" class="text-center text-muted">Belum ada pengajuan.</td></tr>@endforelse
</tbody></table>{{ $loans->links() }}</div>
@endsection
