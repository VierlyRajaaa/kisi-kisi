@extends('siswa.app')

@section('title', 'Detail Siswa')

@section('content')
    <div class="page-heading compact">
        <div>
            <p class="eyebrow">DETAIL SISWA</p>
            <h1>{{ $siswa->nama_lengkap }}</h1>
        </div>
        <div class="heading-actions">
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-primary app-btn"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('siswa.index') }}" class="btn btn-light app-btn">Kembali</a>
        </div>
    </div>

    <section class="content-card detail-card">
        <div class="detail-grid">
            <div class="detail-item"><span>Nomor Induk</span><strong>{{ $siswa->nomor_induk }}</strong></div>
            <div class="detail-item"><span>Nama Lengkap</span><strong>{{ $siswa->nama_lengkap }}</strong></div>
            <div class="detail-item"><span>Jenis Kelamin</span><strong>{{ $siswa->jenis_kelamin }}</strong></div>
            <div class="detail-item"><span>Tempat Lahir</span><strong>{{ $siswa->tempat_lahir }}</strong></div>
            <div class="detail-item"><span>Tanggal Lahir</span><strong>{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') }}</strong></div>
            <div class="detail-item"><span>Nomor Telepon</span><strong>{{ $siswa->nomor_telepon }}</strong></div>
            <div class="detail-item detail-wide"><span>Alamat</span><strong>{{ $siswa->alamat }}</strong></div>
            <div class="detail-item detail-wide"><span>Email</span><strong>{{ $siswa->email }}</strong></div>
        </div>
    </section>
@endsection
