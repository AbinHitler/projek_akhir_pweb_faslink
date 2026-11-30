@extends('layouts.app')

@php
    $facility = $facility ?? new \App\Models\Facility();
    $edit = $facility->exists;
    $currentType = old('type', $facility->type);
    $isEditingBarang = $edit && $facility->type === 'barang';
@endphp

@section('title', $edit ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('back')
    <a class="back-link" href="{{ route('admin.facilities') }}">
        <i class="bi bi-arrow-left"></i> Kembali ke Kelola Fasilitas
    </a>
@endsection

@section('content')

<form class="card-soft" method="POST"
    action="{{ $edit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}">

    @csrf

    @if($edit)
        @method('PUT')
    @endif

    <h3>{{ $edit ? 'Ubah Fasilitas: '.$facility->name : 'Tambah Fasilitas Baru' }}</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">

        {{-- Jenis Fasilitas --}}
        <div class="col-md-6">
            <label class="form-label" for="type">
                Jenis Fasilitas <span class="req">*</span>
            </label>
            <select class="form-select" id="type" name="type" required>
                <option value="">Pilih Jenis</option>
                @foreach([
                    'gedung' => 'Gedung',
                    'ruangan' => 'Ruangan',
                    'barang' => 'Barang'
                ] as $value => $label)
                    <option value="{{ $value }}" @selected($currentType === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Nama Fasilitas --}}
        <div class="col-md-6">
            <label class="form-label" for="name">
                Nama Fasilitas <span class="req">*</span>
            </label>
            <input type="text"
                class="form-control"
                id="name"
                name="name"
                maxlength="150"
                value="{{ old('name', $facility->name) }}"
                required>
        </div>

        {{-- Gedung Induk --}}
        <div class="col-md-6" id="parentField">
            <label class="form-label" for="parent_id">Gedung Induk</label>
            <select class="form-select" id="parent_id" name="parent_id">
                <option value="">Pilih Gedung</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}"
                        @selected((string)old('parent_id', $facility->parent_id) === (string)$building->id)>
                        {{ $building->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Kategori --}}
        <div class="col-md-6" id="categoryField">
            <label class="form-label" for="category_id">Kategori</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected((string)old('category_id', $facility->category_id) === (string)$category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Lokasi --}}
        <div class="col-md-6">
            <label class="form-label" for="location">Lokasi</label>
            <input type="text"
                class="form-control"
                id="location"
                name="location"
                maxlength="255"
                value="{{ old('location', $facility->location) }}">
        </div>

        {{-- Kapasitas Ruangan --}}
        <div class="col-md-6" id="capacityField">
            <label class="form-label" for="capacity">Kapasitas Ruangan</label>
            <input type="number"
                min="1"
                step="1"
                class="form-control"
                id="capacity"
                name="capacity"
                value="{{ old('capacity', $facility->capacity) }}">
        </div>

        {{-- Stok Barang --}}
<div class="col-md-6" id="stockField">

    @if($edit && $facility->type === 'barang')
        <label class="form-label" for="stock_current">
            Stok Saat Ini
        </label>
        <input type="number"
            class="form-control"
            id="stock_current"
            value="{{ $facility->stock_total ?? 0 }}"
            readonly>
    @endif

    <label class="form-label mt-2" for="stock_total">
        {{ $edit && $facility->type === 'barang' ? 'Tambahan Stok' : 'Jumlah Stok Awal' }}
    </label>

    <input type="number"
        min="0"
        step="1"
        class="form-control"
        id="stock_total"
        name="{{ $edit && $facility->type === 'barang' ? 'stock_addition' : 'stock_total' }}"
        value="{{ old($edit && $facility->type === 'barang' ? 'stock_addition' : 'stock_total', 0) }}">

    @if($edit && $facility->type === 'barang')
        <small class="text-muted">
            Masukkan jumlah stok yang ingin ditambahkan.
        </small>
    @endif

</div>
        {{-- Stok Rusak --}}
        <div class="col-md-6" id="damagedField">
            <label class="form-label" for="stock_damaged">Jumlah Stok Rusak</label>
            <input type="number"
                min="0"
                step="1"
                class="form-control"
                id="stock_damaged"
                name="stock_damaged"
                value="{{ old('stock_damaged', $facility->stock_damaged ?? 0) }}">
        </div>

        {{-- Kondisi --}}
        <div class="col-md-6">
            <label class="form-label" for="condition">
                Kondisi <span class="req">*</span>
            </label>
            <select class="form-select" id="condition" name="condition" required>
                @foreach([
                    'baik' => 'Baik',
                    'rusak' => 'Rusak',
                    'pemeliharaan' => 'Pemeliharaan'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('condition', $facility->condition ?? 'baik') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div class="col-md-6">
            <label class="form-label" for="status">
                Status <span class="req">*</span>
            </label>
            <select class="form-select" id="status" name="status" required>
                @foreach([
                    'aktif' => 'Aktif',
                    'tidak_aktif' => 'Tidak Aktif'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('status', $facility->status ?? 'aktif') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Penanggung Jawab --}}
        <div class="col-md-6">
            <label class="form-label" for="responsible">Penanggung Jawab</label>
            <input type="text"
                class="form-control"
                id="responsible"
                name="responsible"
                maxlength="150"
                value="{{ old('responsible', $facility->responsible) }}">
        </div>

        {{-- Deskripsi --}}
        <div class="col-12">
            <label class="form-label" for="description">Deskripsi</label>
            <textarea class="form-control"
                id="description"
                name="description"
                rows="3"
                maxlength="2000">{{ old('description', $facility->description) }}</textarea>
        </div>

    </div>
    <div class="d-flex justify-content-end gap-2 mt-4">
        <a class="btn btn-light" href="{{ route('admin.facilities') }}">
            Batal
        </a>

        <button class="btn btn-primary" type="submit">
            {{ $edit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
        </button>
    </div>

</form>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const type = document.getElementById('type');

    const parentField = document.getElementById('parentField');
    const capacityField = document.getElementById('capacityField');
    const stockField = document.getElementById('stockField');
    const damagedField = document.getElementById('damagedField');
    const categoryField = document.getElementById('categoryField');

    const parentInput = document.getElementById('parent_id');
    const capacityInput = document.getElementById('capacity');

    function updateFields() {
        const value = type.value;

        const isRoom = value === 'ruangan';
        const isItem = value === 'barang';
        const isBuilding = value === 'gedung';

        parentField.classList.toggle('d-none', !isRoom);
        capacityField.classList.toggle('d-none', !isRoom);

        stockField.classList.toggle('d-none', !isItem);
        damagedField.classList.toggle('d-none', !isItem);

        categoryField.classList.toggle('d-none', isBuilding);

        parentInput.required = isRoom;
        capacityInput.required = false;
    }

    type.addEventListener('change', updateFields);

    updateFields();
});
</script>

@endsection
