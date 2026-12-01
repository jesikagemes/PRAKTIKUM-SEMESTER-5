@extends('alat.layout')

@section('title', 'Edit Alat Medis')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0">Ubah Data Alat Medis</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('alat.update', $alat->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('alat._form', ['alat' => $alat, 'submitLabel' => 'Perbarui Data'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
