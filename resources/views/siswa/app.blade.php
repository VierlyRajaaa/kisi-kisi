<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Siswa') - E-Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="app-body">
    <header class="topbar">
        <nav class="container app-navbar">
            <a class="brand" href="{{ route('siswa.index') }}">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                <span>E-Siswa</span>
            </a>
            <div class="nav-user">
                <span class="nav-user-icon"><i class="bi bi-person-fill"></i></span>
                <span>Admin Sekolah</span>
            </div>
        </nav>
    </header>

    <main class="container app-main">
        @if (session('success'))
            <div class="alert alert-success app-alert alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="app-footer">
        <div class="container">
            <span>&copy; {{ date('Y') }} E-Siswa</span>
            <span>Sistem Pengelolaan Data Siswa</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>