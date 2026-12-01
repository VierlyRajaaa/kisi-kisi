@extends('siswa.app')

@section('title', 'Data Siswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">DATABASE SISWA</p>
            <h1>Data Siswa</h1>
            <p class="heading-description">Kelola informasi dan data siswa sekolah.</p>
        </div>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary app-btn">
            <i class="bi bi-plus-lg"></i> Tambah Siswa
        </a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-icon blue"><i class="bi bi-people-fill"></i></span>
            <div>
                <span>Total Siswa</span>
                <strong>{{ $siswas->total() }}</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon green"><i class="bi bi-list-check"></i></span>
            <div>
                <span>Ditampilkan</span>
                <strong>{{ $siswas->count() }} data</strong>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon amber"><i class="bi bi-search"></i></span>
            <div>
                <span>Status Pencarian</span>
                <strong>{{ $search ? 'Aktif' : 'Semua Data' }}</strong>
            </div>
        </div>
    </div>

    <section class="content-card">
        <form method="GET" action="{{ route('siswa.index') }}" class="search-row">
            <div class="search-input">
                <i class="bi bi-search"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau nomor induk...">
            </div>
            <button type="submit" class="btn btn-dark app-btn">Cari</button>
            @if ($search)
                <a href="{{ route('siswa.index') }}" class="btn btn-light app-btn">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table app-table align-middle">
                <thead>
                    <tr>
                        <th>Nomor Induk</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $siswa)
                        <tr>
                            <td><span class="student-id">{{ $siswa->nomor_induk }}</span></td>
                            <td>
                                <div class="student-name">{{ $siswa->nama_lengkap }}</div>
                            </td>
                            <td>
                                <span class="gender-badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'male' : 'female' }}">
                                    {{ $siswa->jenis_kelamin }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('siswa.show', $siswa) }}" class="icon-btn view" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('siswa.edit', $siswa) }}" class="icon-btn edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn delete" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-person-x"></i>
                                    <h3>Belum ada data siswa</h3>
                                    <p>Tambahkan data siswa pertama atau ubah kata pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-row">
            <span class="pagination-info">Menampilkan {{ $siswas->firstItem() ?? 0 }}-{{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} siswa</span>
            {{ $siswas->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection
