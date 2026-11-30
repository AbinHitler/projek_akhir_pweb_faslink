@extends('layouts.app')
@section('title', 'Form Pengajuan Peminjaman')
@section('heading', 'Form Pengajuan Peminjaman')
@section('subheading', 'Lengkapi data kegiatan, pilih satu atau beberapa fasilitas, dan unggah KTM.')
@section('content')
<div class="card-soft">
    <form method="POST" action="{{ route('user.loan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama kegiatan *</label><input class="form-control" name="activity_name" value="{{ old('activity_name') }}" maxlength="150" required>@error('activity_name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Nama organisasi / UKM</label><input class="form-control" name="organization" value="{{ old('organization') }}" maxlength="150" pattern="[A-Za-zÀ-ÿ .&()'-]+" title="Nama organisasi tidak boleh mengandung angka.">@error('organization')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label">Deskripsi / tujuan kegiatan *</label><textarea class="form-control" name="description" rows="3" maxlength="5000" required>{{ old('description') }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Nama penanggung jawab *</label><input class="form-control" name="responsible_name" value="{{ old('responsible_name', auth()->user()->name) }}" maxlength="150" pattern="[A-Za-zÀ-ÿ .'-]+" title="Nama hanya boleh berisi huruf." required>@error('responsible_name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Nomor HP penanggung jawab *</label><input class="form-control" name="responsible_contact" value="{{ old('responsible_contact') }}" inputmode="tel" pattern="[0-9+()\- ]{8,20}" maxlength="20" placeholder="08xxxxxxxxxx" required>@error('responsible_contact')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Jumlah peserta *</label><input type="number" class="form-control" name="participant_count" min="1" value="{{ old('participant_count',1) }}" required>@error('participant_count')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Kartu Tanda Mahasiswa (KTM) *</label><input type="file" class="form-control" name="ktm" accept=".jpg,.jpeg,.png,.pdf" required><div class="form-text">Wajib diunggah. JPG, JPEG, PNG, atau PDF; maksimal 5 MB.</div>@error('ktm')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Tanggal dan jam mulai *</label><input id="start_at" type="datetime-local" class="form-control" name="start_at" value="{{ old('start_at') }}" min="{{ now()->format('Y-m-d\\TH:i') }}" required>@error('start_at')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Tanggal dan jam selesai *</label><input id="end_at" type="datetime-local" class="form-control" name="end_at" value="{{ old('end_at') }}" required>@error('end_at')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        </div>
        <hr class="my-4"><h5>Fasilitas yang diajukan *</h5><p class="text-muted small">Pilih satu atau beberapa fasilitas. Untuk barang, masukkan jumlah unit. Jumlah peserta akan dibandingkan dengan kapasitas setiap ruangan.</p>
        <div class="row g-3">
        @foreach($facilities as $facility)
            <div class="col-md-6"><div class="border rounded p-3 h-100">
                <div class="form-check"><input class="form-check-input facility-check" type="checkbox" id="facility-{{ $facility->id }}" name="facilities[{{ $facility->id }}]" value="{{ old('facilities.'.$facility->id, 1) }}" data-facility-id="{{ $facility->id }}" data-facility-type="{{ $facility->type }}" @checked(old('facilities.'.$facility->id))>
                    <label class="form-check-label fw-semibold" for="facility-{{ $facility->id }}">{{ $facility->name }} <span class="text-muted">({{ ucfirst($facility->type) }})</span></label></div>
                @if($facility->type === 'ruangan')<div class="small text-muted mt-1">Kapasitas: {{ $facility->capacity ?? 'Belum ditentukan' }} orang</div>@elseif($facility->type === 'barang')<div class="small text-muted mt-1">Stok tersedia: {{ $facility->available_stock }} unit</div>@endif
                <div class="mt-2"><label class="small">Jumlah unit</label><input type="number" class="form-control form-control-sm facility-quantity" data-for="{{ $facility->id }}" min="1" max="{{ $facility->type === 'barang' ? max(1,$facility->available_stock) : 1 }}" value="{{ old('facilities.'.$facility->id,1) }}" {{ old('facilities.'.$facility->id) ? '' : 'disabled' }}></div>
                @error('facilities.'.$facility->id)<div class="text-danger small">{{ $message }}</div>@enderror
            </div></div>
        @endforeach
        </div>
        @error('facilities')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        <div class="mt-4"><label class="form-label">Dokumen pendukung (opsional)</label><input type="file" class="form-control" name="document" accept=".pdf,.doc,.docx"><div class="form-text">PDF, DOC, atau DOCX; maksimal 5 MB.</div>@error('document')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="mt-3"><label class="form-label">Catatan tambahan</label><textarea class="form-control" name="additional_notes" rows="2">{{ old('additional_notes') }}</textarea></div>
        @include('user.partials.availability-calendar')
        <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('user.catalog') }}" class="btn btn-light">Batal</a><button type="submit" class="btn btn-primary">Kirim Pengajuan</button></div>
    </form>
</div>
@endsection
