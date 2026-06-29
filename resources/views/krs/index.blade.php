@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Data Mahasiswa</h5>
                <p class="mb-1"><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
                <p class="mb-1"><strong>NPM:</strong> {{ $mahasiswa->npm }}</p>
                <p class="mb-1"><strong>Dosen PA:</strong> {{ $mahasiswa->dosen->nama ?? '-' }}</p>
                <p class="mb-0"><strong>Total SKS:</strong> {{ $totalSks }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tambah KRS</h5>
                <form method="POST" action="{{ route('mahasiswa.krs.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Mata Kuliah</label>
                        <select name="kode_matakuliah" class="form-select @error('kode_matakuliah') is-invalid @enderror">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach($availableMk as $mk)
                                <option value="{{ $mk->kode_matakuliah }}" {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}>
                                    {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                                </option>
                            @endforeach
                        </select>
                        @error('kode_matakuliah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah KRS</button>
                </form>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="mb-3">
    <a href="{{ route('mahasiswa.krs.export-pdf') }}" class="btn btn-outline-secondary">Export PDF</a>
</div>

@if($krsList->isEmpty())
    <div class="alert alert-info">Anda belum mengambil mata kuliah apapun.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Dosen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($krsList as $krs)
                    @php $jadwal = $krs->matakuliah->jadwals->first(); @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $krs->kode_matakuliah }}</td>
                        <td>{{ $krs->matakuliah->nama_matakuliah }}</td>
                        <td>{{ $krs->matakuliah->sks }}</td>
                        <td>{{ $jadwal->kelas ?? '-' }}</td>
                        <td>{{ $jadwal->hari ?? '-' }}</td>
                        <td>{{ $jadwal->jam ?? '-' }}</td>
                        <td>{{ $jadwal->dosen->nama ?? '-' }}</td>
                        <td>
                            <form action="{{ route('mahasiswa.krs.destroy', $krs->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end"><strong>Total SKS:</strong></td>
                    <td><strong>{{ $totalSks }}</strong></td>
                    <td colspan="5"></td>
                </tr>
            </tbody>
        </table>
    </div>
@endif
@endsection
