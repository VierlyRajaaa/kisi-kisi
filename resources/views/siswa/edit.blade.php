@extends('siswa.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="page-heading compact">
        <div>
            <p class="eyebrow">DATA SISWA</p>
            <h1>Edit Siswa</h1>
        </div>
        <a href="{{ route('siswa.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    @include('siswa._form', ['action' => route('siswa.update', $siswa), 'method' => 'PUT', 'siswa' => $siswa])
@endsection
