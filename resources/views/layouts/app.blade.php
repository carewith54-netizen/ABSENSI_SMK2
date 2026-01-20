<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #343a40;
            color: white;
            padding-top: 20px;
            overflow-y: auto;
        }

        .sidebar a {
            color: #ccc;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: white;
        }

        #page-content-wrapper {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .content {
            padding: 20px;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, .05);
        }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        <div class="sidebar">
            <h3 class="text-center mb-4 text-warning fw-bold">ABSENSI APP</h3>
            <ul class="nav flex-column">

                {{-- PERBAIKAN: Ganti 'role' menjadi 'level' agar filter menu admin bekerja --}}
                @if (Auth::check() && Auth::user()->level == 'admin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-home me-2"></i>
                            Dashboard</a>
                    </li>
                    <li class="nav-item mt-2">
                        <span class="nav-link text-white fw-bold small opacity-75">MASTER DATA</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('siswa.index') }}"><i class="fas fa-user-graduate me-2"></i>
                            Data Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('guru.index') }}"><i
                                class="fas fa-chalkboard-teacher me-2"></i> Data Guru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kelas.index') }}"><i class="fas fa-building me-2"></i> Data
                            Kelas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tahun-pelajaran.index') }}"><i
                                class="fas fa-calendar-alt me-2"></i> Tahun Pelajaran</a>
                    </li>
                @endif

                <li class="nav-item mt-2">
                    <span class="nav-link text-white fw-bold small opacity-75">FITUR UTAMA</span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('absensi.index') }}"><i class="fas fa-clipboard-list me-2"></i>
                        Absensi Harian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('rekap.index') }}"><i class="fas fa-file-invoice me-2"></i> Rekap
                        Absensi</a>
                </li>
            </ul>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1 fw-bold text-secondary">Sistem Informasi Absensi</span>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-muted small">
                            {{-- PERBAIKAN: Ganti 'name' menjadi 'nama' dan 'role' menjadi 'level' --}}
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->nama }}
                            ({{ strtoupper(Auth::user()->level) }})
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-3">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
