@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-2">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-person-badge fs-2"></i>
                    <div>
                        <h6>Total Dosen</h6>
                        <h3>{{ $dosenCount }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-people fs-2"></i>
                    <div>
                        <h6>Total Mahasiswa</h6>
                        <h3>{{ $mahasiswaCount }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-book fs-2"></i>
                    <div>
                        <h6>Mata Kuliah</h6>
                        <h3>{{ $mkCount }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-calendar3 fs-2"></i>
                    <div>
                        <h6>Jadwal</h6>
                        <h3>{{ $jadwalCount }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-card-list fs-2"></i>
                    <div>
                        <h6>Total KRS</h6>
                        <h3>{{ $krsCount }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">KRS Terbaru</h5>
        </div>
        <div class="card-body">
            @if($recentKrs->isEmpty())
                <div class="alert alert-info">Belum ada KRS terbaru.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentKrs as $krs)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $krs->mahasiswa->nama ?? '-' }}</td>
                                    <td>{{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
                                    <td>{{ $krs->matakuliah->sks ?? '-' }}</td>
                                    <td>{{ $krs->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <a href="{{ route('admin.dosen.index') }}" class="btn btn-outline-primary w-100">Kelola Dosen</a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-outline-success w-100">Kelola Mahasiswa</a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.matakuliah.index') }}" class="btn btn-outline-info w-100">Kelola Mata Kuliah</a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-warning w-100">Kelola Jadwal</a>
    </div>
</div>
@endsection
