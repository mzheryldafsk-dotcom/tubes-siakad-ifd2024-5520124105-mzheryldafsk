@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Data Mata Kuliah</h1>
    <a href="{{ route('admin.matakuliah.create') }}" class="btn btn-primary">Tambah Mata Kuliah</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari kode atau nama..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </form>
    </div>
</div>

@if($matakuliahs->isEmpty())
    <div class="alert alert-info">Belum ada data mata kuliah.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matakuliahs as $mk)
                    <tr>
                        <td>{{ $loop->iteration + ($matakuliahs->currentPage() - 1) * $matakuliahs->perPage() }}</td>
                        <td>{{ $mk->kode_matakuliah }}</td>
                        <td>{{ $mk->nama_matakuliah }}</td>
                        <td>{{ $mk->sks }}</td>
                        <td>
                            <a href="{{ route('admin.matakuliah.edit', $mk->kode_matakuliah) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.matakuliah.destroy', $mk->kode_matakuliah) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $matakuliahs->appends(request()->query())->links() }}
@endif
@endsection
