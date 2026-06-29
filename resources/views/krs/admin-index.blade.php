@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h1>Manajemen KRS</h1>
</div>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Mahasiswa</th>
                <th>Kode MK</th>
                <th>Nama MK</th>
                <th>SKS</th>
                <th>Tanggal Diambil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krsList as $krs)
                <tr>
                    <td>{{ $loop->iteration + ($krsList->currentPage() - 1) * $krsList->perPage() }}</td>
                    <td>{{ $krs->npm }}</td>
                    <td>{{ $krs->mahasiswa->nama ?? '-' }}</td>
                    <td>{{ $krs->kode_matakuliah }}</td>
                    <td>{{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
                    <td>{{ $krs->matakuliah->sks ?? '-' }}</td>
                    <td>{{ $krs->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $krsList->links() }}
@endsection
