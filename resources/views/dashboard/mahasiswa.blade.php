@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h3>Selamat datang, {{ $mahasiswa->nama }}</h3>
                <p class="mb-1">NPM: {{ $mahasiswa->npm }}</p>
                <p class="mb-3">Dosen PA: {{ $mahasiswa->dosen->nama ?? '-' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="p-3 bg-light rounded">
                        <strong>Jumlah MK diambil:</strong> {{ $krs->count() }}
                    </div>
                    <div class="p-3 bg-light rounded">
                        <strong>Total SKS:</strong> {{ $krs->sum(fn($k) => $k->matakuliah->sks ?? 0) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">KRS Saya</h5>
            <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-sm btn-primary">Kelola KRS →</a>
        </div>
        <div class="card-body">
            @if($krs->isEmpty())
                <div class="alert alert-info">Anda belum mengambil mata kuliah. Klik Kelola KRS untuk mulai.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Hari</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($krs->take(5) as $item)
                                <tr>
                                    <td>{{ $item->matakuliah->nama_matakuliah ?? '-' }}</td>
                                    <td>{{ $item->matakuliah->sks ?? '-' }}</td>
                                    <td>{{ optional($item->matakuliah->jadwals->first())->hari ?? '-' }}</td>
                                    <td>{{ optional($item->matakuliah->jadwals->first())->jam ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="d-flex gap-3 flex-wrap">
    <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary">Lihat KRS Lengkap</a>
    <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn btn-secondary">Lihat Jadwal</a>
</div>
@endsection
