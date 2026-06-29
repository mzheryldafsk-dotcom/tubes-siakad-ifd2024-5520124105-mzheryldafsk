@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3 class="card-title mb-4">Detail Mahasiswa</h3>

        <div class="mb-3">
            <p><strong>NPM:</strong> {{ $mahasiswa->npm }}</p>
            <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
            <p><strong>NIDN:</strong> {{ $mahasiswa->nidn }}</p>
        </div>

        <a href="{{ route('admin.mahasiswa.edit', $mahasiswa->npm) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
