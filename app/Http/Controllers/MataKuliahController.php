<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataKuliahRequest;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = MataKuliah::when(request('search'), function ($q, $s) {
            return $q->where('nama_matakuliah', 'like', "%$s%")
                ->orWhere('kode_matakuliah', 'like', "%$s%");
        })->paginate(10);

        return view('matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(MataKuliahRequest $request)
    {
        MataKuliah::create($request->validated());

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function show(MataKuliah $matakuliah)
    {
        return redirect()->route('admin.matakuliah.index');
    }

    public function edit(MataKuliah $matakuliah)
    {
        return view('matakuliah.edit', compact('matakuliah'));
    }

    public function update(MataKuliahRequest $request, MataKuliah $matakuliah)
    {
        $matakuliah->update($request->validated());

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        if ($matakuliah->krs()->count() > 0) {
            return back()->with('error', 'Mata kuliah ini sudah diambil mahasiswa, tidak bisa dihapus.');
        }

        $matakuliah->delete();

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
