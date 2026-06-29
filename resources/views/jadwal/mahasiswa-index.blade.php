@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h1>Jadwal Perkuliahan</h1>
</div>

<form method="GET" class="mb-3">
    <div class="d-flex gap-2 align-items-center">
        <select name="hari" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">-- Semua Hari --</option>
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                <option value="{{ $h }}" {{ request('hari')==$h ? 'selected' : '' }}>{{ $h }}</option>
            @endforeach
        </select>
    </div>
</form>

@if($jadwals->isEmpty())
    <div class="alert alert-info">Belum ada jadwal tersedia.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Dosen Pengajar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwals as $jadwal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $jadwal->matakuliah->nama_matakuliah }}</td>
                        <td>{{ $jadwal->matakuliah->sks }}</td>
                        <td>{{ $jadwal->kelas }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->jam }}</td>
                        <td>{{ $jadwal->dosen->nama }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
