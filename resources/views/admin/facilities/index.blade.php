@extends('layouts.app')

@section('title', 'Kelola Fasilitas')
@section('heading', 'Kelola Fasilitas')
@section('subheading', 'Kelola data gedung, ruangan, barang, kategori, stok, dan kondisi.')

@section('content')

<style>
    .facility-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .facility-filter a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 95px;
        padding: 10px 20px;
        border: 1px solid #dce3eb;
        border-radius: 8px;
        background: #fff;
        color: #40536a;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .facility-filter a:hover {
        background: #edf4fa;
        border-color: #285477;
        color: #285477;
    }

    .facility-filter a.active {
        background: #285477;
        border-color: #285477;
        color: #fff;
    }

    .facility-search {
        display: flex;
        align-items: center;
        gap: 12px;
        height: 48px;
        padding: 0 15px;
        background: #fff;
        border: 1px solid #dce3eb;
        border-radius: 9px;
    }

    .facility-search:focus-within {
        border-color: #285477;
        box-shadow: 0 0 0 3px rgba(40, 84, 119, .1);
    }

    .facility-search i {
        color: #8291a2;
        font-size: 17px;
    }

    .facility-search input {
        width: 100%;
        height: 100%;
        border: none;
        outline: none;
        background: transparent;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
    }

    .facility-status {
        height: 48px;
        border-radius: 9px;
        border-color: #dce3eb;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
    }

    .facility-table th {
        white-space: nowrap;
        color: #8291a2;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .facility-table td {
        vertical-align: middle;
        font-size: 14px;
    }

    .facility-table .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .facility-filter a {
            min-width: 75px;
            padding: 9px 13px;
        }
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="facility-filter">
        <a href="{{ route('admin.facilities') }}"
           class="{{ !request('type') ? 'active' : '' }}">
            Semua
        </a>

        <a href="{{ route('admin.facilities', ['type' => 'gedung']) }}"
           class="{{ request('type') === 'gedung' ? 'active' : '' }}">
            Gedung
        </a>

        <a href="{{ route('admin.facilities', ['type' => 'ruangan']) }}"
           class="{{ request('type') === 'ruangan' ? 'active' : '' }}">
            Ruangan
        </a>

        <a href="{{ route('admin.facilities', ['type' => 'barang']) }}"
           class="{{ request('type') === 'barang' ? 'active' : '' }}">
            Barang
        </a>
    </div>

    <a class="btn btn-primary" href="{{ route('admin.facilities.create') }}">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Fasilitas
    </a>
</div>

<div class="card-soft">

    <div class="row g-3 mb-3">
        <div class="col-md-7">
            <form method="GET" action="{{ route('admin.facilities') }}">
                <input type="hidden" name="type" value="{{ request('type') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">

                <div class="facility-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama fasilitas..."
                    >
                </div>
            </form>
        </div>

        <div class="col-md-5">
            <form method="GET" action="{{ route('admin.facilities') }}">
                <input type="hidden" name="type" value="{{ request('type') }}">
                <input type="hidden" name="search" value="{{ request('search') }}">

                <select
                    class="form-select facility-status"
                    name="status"
                    onchange="this.form.submit()"
                >
                    <option value="">Semua status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>
                        Aktif
                    </option>
                    <option value="tidak_aktif" @selected(request('status') === 'tidak_aktif')>
                        Tidak Aktif
                    </option>
                </select>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle facility-table">
            <thead>
                <tr>
                    <th>Fasilitas</th>
                    <th>Jenis</th>
                    <th>Lokasi / Induk</th>
                    <th>Kapasitas / Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($facilities as $f)
                    @php
                        $conditionLabels = [
                            'baik' => 'Baik',
                            'rusak' => 'Rusak',
                            'pemeliharaan' => 'Pemeliharaan',
                        ];

                        $conditionClasses = [
                            'baik' => 'ok',
                            'rusak' => 'bad',
                            'pemeliharaan' => 'warn',
                        ];

                        $locked = $f->loans()
                            ->whereIn('status', ['pending', 'approved', 'in-use'])
                            ->exists();
                    @endphp

                    <tr>
                        <td>
                            <div>
                                <b>{{ $f->name }}</b>
                                <div class="muted small">
                                    {{ $f->category?->name ?? '-' }}
                                </div>
                            </div>
                        </td>

                        <td>{{ ucfirst($f->type) }}</td>

                        <td>
                            {{ $f->location ?? $f->parent?->name ?? '-' }}
                        </td>

                        <td>
                            @if($f->type === 'barang')
                                {{ $f->stock_total ?? 0 }} unit
                            @elseif($f->type === 'ruangan')
                                {{ $f->capacity ?? '-' }} orang
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="status {{ $conditionClasses[$f->condition] ?? 'ok' }}">
                                {{ $conditionLabels[$f->condition] ?? ucfirst($f->condition) }}
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $f->status === 'aktif' ? 'ok' : 'bad' }}">
                                {{ $f->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>

                        <td class="text-nowrap">
                            <a
                                class="btn-view"
                                href="{{ route('admin.facilities.edit', $f->id) }}"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.facilities.destroy', $f->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Hapus fasilitas {{ $f->name }}?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-danger-soft ms-1"
                                    @disabled($locked)
                                    @if($locked) title="Masih dipakai pengajuan aktif" @endif
                                >
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            <span class="text-secondary">
                                Belum ada data fasilitas.
                            </span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $facilities->links() }}
    </div>

    <p class="muted small mt-3 mb-0">
        <i class="bi bi-info-circle me-1"></i>
        Fasilitas yang masih digunakan dalam pengajuan aktif tidak dapat dihapus.
    </p>

</div>

@endsection
