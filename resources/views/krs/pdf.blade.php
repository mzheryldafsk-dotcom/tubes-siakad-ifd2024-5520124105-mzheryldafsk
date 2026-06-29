<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KRS Mahasiswa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 2px 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #333; padding: 6px; }
        .table th { background: #f3f3f3; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kartu Rencana Studi (KRS)</h1>
        <p>{{ $mahasiswa->nama }} | NPM: {{ $mahasiswa->npm }}</p>
        <p>Dosen Pembimbing Akademik: {{ $mahasiswa->dosen->nama ?? '-' }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krsList as $index => $krs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $krs->kode_matakuliah }}</td>
                    <td>{{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
                    <td>{{ $krs->matakuliah->sks ?? 0 }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-right"><strong>Total SKS</strong></td>
                <td><strong>{{ $totalSks }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
