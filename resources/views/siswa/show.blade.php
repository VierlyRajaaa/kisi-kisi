<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="mb-3">Detail Siswa</h1>
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nomor Induk</dt><dd class="col-sm-9">{{ $siswa->nomor_induk }}</dd>
                <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $siswa->nama_lengkap }}</dd>
                <dt class="col-sm-3">Jenis Kelamin</dt><dd class="col-sm-9">{{ $siswa->jenis_kelamin }}</dd>
                <dt class="col-sm-3">Tempat Lahir</dt><dd class="col-sm-9">{{ $siswa->tempat_lahir }}</dd>
                <dt class="col-sm-3">Tanggal Lahir</dt><dd class="col-sm-9">{{ $siswa->tanggal_lahir }}</dd>
                <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $siswa->alamat }}</dd>
                <dt class="col-sm-3">Nomor Telepon</dt><dd class="col-sm-9">{{ $siswa->nomor_telepon }}</dd>
                <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $siswa->email }}</dd>
            </dl>
        </div>
    </div>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
</body>
</html>
