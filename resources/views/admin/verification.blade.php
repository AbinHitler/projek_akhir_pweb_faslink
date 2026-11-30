@extends('layouts.app')

@section('title', 'Verifikasi & Persetujuan')
@section('heading', 'Verifikasi & Persetujuan')
@section('subheading', 'Periksa dan proses pengajuan fasilitas.')

@section('content')
<div class="card-soft">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="fs-5 fw-bold mb-1">Antrean Verifikasi</h2>
            <p class="muted mb-0">Daftar pengajuan yang menunggu pemeriksaan admin.</p>
        </div>
        <span class="badge bg-warning text-dark">
            {{ $loans->total() }} Pengajuan Menunggu
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($loans->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-clipboard-check fs-1 text-secondary"></i>
            <h3 class="fs-5 mt-3">Tidak Ada Pengajuan</h3>
            <p class="muted mb-0">Belum ada pengajuan yang menunggu verifikasi.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Kode Pengajuan</th>
                        <th>Pemohon</th>
                        <th>Kegiatan</th>
                        <th>Fasilitas</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $loan)
                        <tr>
                            <td class="fw-semibold">
                                {{ $loan->code }}
                            </td>

                            <td>
                                {{ $loan->user?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $loan->activity_name }}
                            </td>

                            <td>
                                {{ $loan->facilities->pluck('name')->implode(', ') ?: '-' }}
                            </td>

                            <td>
                                {{ $loan->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    Menunggu Admin
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.loan.detail', $loan->id) }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $loans->links() }}
        </div>
    @endif
</div>
@endsection
