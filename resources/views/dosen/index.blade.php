@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Data Dosen</h1>
    <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary">Tambah Dosen</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari dosen..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

@if($dosen->isEmpty())
    <div class="alert alert-info">Tidak ada data dosen.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dosen as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($dosen->currentPage() - 1) * $dosen->perPage() }}</td>
                        <td>{{ $item->nidn }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            <a href="{{ route('admin.dosen.edit', $item->nidn) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.dosen.destroy', $item->nidn) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $dosen->links() }}
@endif
@endsection
