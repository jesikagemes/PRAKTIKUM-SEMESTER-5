@extends('alat.layout')

@section('title', 'Daftar Inventaris Alat Medis')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Inventaris Alat Medis</h1>
            <p class="text-muted mb-0">Kelola daftar peralatan medis beserta tahun, merek, dan kode lokasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                Kembali ke Dashboard
            </a>
            <a href="{{ route('alat.create') }}" class="btn btn-primary">
                + Tambah Data
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;" class="text-center">No</th>
                            <th>Nama Alat</th>
                            <th style="width: 110px;" class="text-center">Tahun</th>
                            <th>Merek</th>
                            <th style="width: 140px;" class="text-center">Lokasi</th>
                            <th style="width: 230px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alats as $index => $alat)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-medium">{{ $alat->nama_alat }}</td>
                                <td class="text-center">{{ $alat->tahun }}</td>
                                <td>{{ $alat->merek }}</td>
                                <td class="text-center">
                                    <span class="badge text-bg-info">{{ $alat->lokasi }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('alat.show', $alat->id) }}" class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>
                                        <a href="{{ route('alat.edit', $alat->id) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('alat.destroy', $alat->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data alat {{ addslashes($alat->nama_alat) }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data alat medis. Klik tombol <strong>+ Tambah Data</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
