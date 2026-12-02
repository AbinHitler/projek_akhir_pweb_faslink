@extends('layouts.app')

@section('title', 'Riwayat Persetujuan')
@section('heading', 'Riwayat Persetujuan')

@section('content')
<div class="page-intro">
    <div>
        <h1>Riwayat Persetujuan</h1>
        <p class="muted">Catatan keputusan verifikasi yang sudah diproses admin.</p>
    </div>
</div>

<div class="panel table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pemohon</th>
                <th>Kegiatan</th>
                <th>Keputusan</th>
                <th>Petugas</th>
                <th>Waktu</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($histories as $history)
                <tr>
                    <td>
                        @if ($history->loan)
                            <a href="{{ route('admin.loan.detail', $history->loan->id) }}">
                                {{ $history->loan->code }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        {{ $history->loan?->user?->name ?? $history->loan?->responsible_name ?? '-' }}
                    </td>
                    <td>{{ $history->loan?->activity_name ?? '-' }}</td>
                    <td>
                        <span class="status {{ $history->action }}">
                            {{ $history->actionLabel() }}
                        </span>
                    </td>
                    <td>{{ $history->admin->name ?? '-' }}</td>
                    <td>{{ $history->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $history->notes ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada riwayat persetujuan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($histories->hasPages())
        <div class="p-3">{{ $histories->links() }}</div>
    @endif
</div>
@endsection
