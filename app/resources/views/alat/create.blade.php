@extends('alat.layout')

@section('title', 'Tambah Alat Medis')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h1 class="h4 mb-0">Tambah Alat Medis</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('alat.store') }}" method="POST">
                        @csrf
                        @include('alat._form', ['submitLabel' => 'Simpan Data'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
