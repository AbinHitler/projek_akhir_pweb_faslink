@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('heading', 'Detail Pengajuan')

@section('content')
<a class="back-link" href="{{ route('admin.loans') }}">
    <i class="bi bi-arrow-left"></i> Kembali ke daftar pengajuan
</a>

<div class="page-intro mt-3">
    <div>
        <h1>Pengajuan {{ $loan->code }}</h1>
        <p class="muted">
            Dibuat pada {{ $loan->created_at->format('d M Y H:i') }}
        </p>
    </div>

    <span class="status {{ $loan->status }}">
        {{ [
            'pending' => 'Menunggu',
            'pending_admin' => 'Menunggu Admin',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'revision_requested' => 'Perlu Revisi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan'
        ][$loan->status] ?? ucfirst($loan->status) }}
    </span>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <h3>Informasi Pengajuan</h3>

            <dl class="detail-list">
                <dt>Kode pengajuan</dt>
                <dd>{{ $loan->code }}</dd>

                <dt>Nama pemohon</dt>
                <dd>{{ $loan->user->name ?? $loan->responsible_name }}</dd>

                <dt>Penanggung jawab</dt>
                <dd>{{ $loan->responsible_name }}</dd>

                <dt>Kontak</dt>
                <dd>{{ $loan->responsible_contact }}</dd>

                <dt>Organisasi</dt>
                <dd>{{ $loan->organization ?: '-' }}</dd>

                <dt>Nama kegiatan</dt>
                <dd>{{ $loan->activity_name }}</dd>

                <dt>Deskripsi</dt>
                <dd>{{ $loan->description }}</dd>

                <dt>Jumlah peserta</dt>
                <dd>{{ $loan->participant_count }} orang</dd>

                <dt>Fasilitas</dt>
                <dd>{{ $loan->facility_name }} ({{ $loan->quantity }})</dd>

                <dt>Mulai</dt>
                <dd>{{ $loan->start_at->format('d M Y H:i') }}</dd>

                <dt>Selesai</dt>
                <dd>{{ $loan->end_at->format('d M Y H:i') }}</dd>

                <dt>Catatan pemohon</dt>
                <dd>{{ $loan->additional_notes ?: '-' }}</dd>
            </dl>

            @if($loan->rejection_note)
                <div class="alert alert-warning mt-3">
                    <strong>Catatan admin</strong>
                    <p class="mb-0 mt-1">{{ $loan->rejection_note }}</p>
                </div>
            @endif
        </div>

        <div class="panel mt-3">
            <h3>Riwayat Keputusan</h3>

            @forelse($loan->approvalHistories as $history)
                <div class="border-bottom py-3">
                    <strong>
                        @switch($history->action)
                            @case('approved')
                                Pengajuan disetujui
                                @break
                            @case('rejected')
                                Pengajuan ditolak
                                @break
                            @case('revision')
                                Admin meminta revisi
                                @break
                            @default
                                {{ ucfirst($history->action) }}
                        @endswitch
                    </strong>

                    <div class="muted small">
                        Oleh: {{ $history->admin->name ?? 'Admin' }}
                        · {{ $history->created_at->format('d/m/Y H:i') }}
                    </div>

                    @if($history->notes)
                        <p class="mb-0 mt-2">{{ $history->notes }}</p>
                    @endif
                </div>
            @empty
                <p class="muted mb-0">Belum ada riwayat keputusan.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <h3>Dokumen Pendukung</h3>

            @forelse($loan->documents as $document)
                <div class="document-row">
                    <i class="bi bi-file-earmark"></i>

                    <div class="flex-grow-1">
                        <div>{{ $document->original_name }}</div>
                        <span class="text-muted">
                            {{ number_format(($document->file_size ?? 0) / 1024, 0) }} KB
                        </span>
                    </div>

                    <a href="{{ route('admin.loan.document', [$loan->id, $document->id]) }}"
                       style="display:inline-flex;align-items:center;gap:6px;padding:8px 12px;background:#24558a;color:white;border-radius:6px;text-decoration:none;white-space:nowrap;"
                       target="_blank">
                        <i class="bi bi-download"></i>
                        Unduh
                    </a>
                </div>
            @empty
                <p class="muted">Tidak ada dokumen yang diunggah.</p>
            @endforelse
        </div>

        @if(in_array($loan->status, ['pending_admin', 'pending']))
            <div class="panel mt-3">
                <h3>Keputusan Verifikasi</h3>

                <p class="muted">
                    Periksa informasi dan dokumen sebelum menentukan keputusan.
                </p>

                <form method="POST"
                      action="{{ route('admin.loan.decision', $loan->id) }}">
                    @csrf

                    <label for="notes" class="form-label">
                        Catatan Admin
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        rows="4"
                        maxlength="2000"
                        placeholder="Wajib diisi jika menolak atau meminta revisi..."
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @error('decision')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button
                            type="submit"
                            name="decision"
                            value="rejected"
                            class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                            <i class="bi bi-x-lg me-1"></i>
                            Tolak
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="revision"
                            class="btn btn-outline-warning btn-sm"
                            onclick="return confirm('Yakin ingin meminta revisi?')">
                            <i class="bi bi-pencil-square me-1"></i>
                            Minta Revisi
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="approved"
                            class="btn btn-primary btn-sm"
                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                            <i class="bi bi-check-lg me-1"></i>
                            Setujui
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="panel mt-3">
                <h3>Keputusan Verifikasi</h3>
                <p class="muted mb-0">
                    Pengajuan ini sudah diproses dan tidak dapat diputuskan ulang.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
