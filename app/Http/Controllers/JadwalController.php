<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalRequest;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with(['matakuliah','dosen'])
            ->when(request('hari'), fn($q, $h) => $q->where('hari', $h))
            ->paginate(10);

        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $matakuliahs = MataKuliah::orderBy('nama_matakuliah')->get();
        $dosens = Dosen::orderBy('nama')->get();

        return view('jadwal.create', compact('matakuliahs','dosens'));
    }

    public function store(JadwalRequest $request)
    {
        Jadwal::create($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success','Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        return redirect()->route('admin.jadwal.index');
    }

    public function edit(Jadwal $jadwal)
    {
        $matakuliahs = MataKuliah::orderBy('nama_matakuliah')->get();
        $dosens = Dosen::orderBy('nama')->get();

        return view('jadwal.edit', compact('jadwal','matakuliahs','dosens'));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal)
    {
        $jadwal->update($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success','Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success','Jadwal berhasil dihapus.');
    }

    public function mahasiswaIndex()
    {
        $jadwals = Jadwal::with(['matakuliah','dosen'])
            ->when(request('hari'), fn($q,$h) => $q->where('hari',$h))
            ->orderBy('hari')->orderBy('jam')
            ->get();

        return view('jadwal.mahasiswa-index', compact('jadwals'));
    }
}
