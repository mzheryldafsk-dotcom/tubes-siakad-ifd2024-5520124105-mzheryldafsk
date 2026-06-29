<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">SIAKAD</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-light vh-100 p-3">
                <h5 class="mb-4">Menu</h5>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="d-block mb-2">Dashboard</a>
                        <a href="{{ route('admin.dosen.index') }}" class="d-block mb-2">Dosen</a>
                        <a href="{{ route('admin.mahasiswa.index') }}" class="d-block mb-2">Mahasiswa</a>
                        <a href="{{ route('admin.matakuliah.index') }}" class="d-block mb-2">Mata Kuliah</a>
                        <a href="{{ route('admin.jadwal.index') }}" class="d-block mb-2">Jadwal</a>
                        <a href="{{ route('admin.krs.index') }}" class="d-block mb-2">KRS</a>
                    @elseif(auth()->user()->role === 'mahasiswa')
                        <a href="{{ route('dashboard') }}" class="d-block mb-2">Dashboard</a>
                        <a href="{{ route('mahasiswa.krs.index') }}" class="d-block mb-2">KRS Saya</a>
                        <a href="{{ route('mahasiswa.jadwal.index') }}" class="d-block mb-2">Jadwal</a>
                    @endif
                @endauth
            </div>

            <div class="col-md-10 p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
