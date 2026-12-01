@extends('alat.layout')

@section('title', 'Detail Alat Medis')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Detail Alat Medis</h1>
                    <a href="{{ route('alat.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 180px;" class="table-light">Nama Alat</th>
                                <td>{{ $alat->nama_alat }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Tahun</th>
                                <td>{{ $alat->tahun }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Merek</th>
                                <td>{{ $alat->merek }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Lokasi</th>
                                <td><span class="badge text-bg-info">{{ $alat->lokasi }}</span></td>
                            </tr>
                            <tr>
                                <th class="table-light">Dibuat Pada</th>
                                <td>{{ $alat->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="table-light">Diperbarui Pada</th>
                                <td>{{ $alat->updated_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('alat.edit', $alat->id) }}" class="btn btn-warning">Edit Data</a>
                        <form
                            action="{{ route('alat.destroy', $alat->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data alat {{ addslashes($alat->nama_alat) }}?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
