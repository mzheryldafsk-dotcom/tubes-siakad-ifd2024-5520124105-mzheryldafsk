@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary">Tambah Mahasiswa</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>NIDN</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa as $index => $m)
                <tr>
                    <td>{{ ($mahasiswa->currentPage()-1)*15 + $loop->iteration }}</td>
                    <td>{{ $m->npm }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->nidn }}</td>
                    <td>
                        <a href="{{ route('admin.mahasiswa.show', $m->npm) }}" class="btn btn-sm btn-info">Lihat</a>
                        <a href="{{ route('admin.mahasiswa.edit', $m->npm) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.mahasiswa.destroy', $m->npm) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Data kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $mahasiswa->links() }}
@endsection
