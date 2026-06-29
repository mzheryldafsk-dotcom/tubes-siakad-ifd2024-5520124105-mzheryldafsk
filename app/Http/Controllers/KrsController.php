<?php

namespace App\Http\Controllers;

use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index()
    {
        $npm = Auth::user()->npm;
        $mahasiswa = Mahasiswa::with('dosen')->where('npm', $npm)->firstOrFail();
        $krsList = KRS::with(['matakuliah.jadwals.dosen'])
            ->where('npm', $npm)
            ->get();
        $totalSks = $krsList->sum(fn($k) => $k->matakuliah->sks ?? 0);
        $takenKodes = $krsList->pluck('kode_matakuliah');
        $availableMk = MataKuliah::whereNotIn('kode_matakuliah', $takenKodes)->get();

        return view('krs.index', compact('mahasiswa','krsList','totalSks','availableMk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ], [
            'kode_matakuliah.required' => 'Pilih mata kuliah terlebih dahulu.',
            'kode_matakuliah.exists' => 'Mata kuliah tidak ditemukan.',
        ]);

        $npm = Auth::user()->npm;
        $exists = KRS::where('npm', $npm)->where('kode_matakuliah', $request->kode_matakuliah)->exists();
        if ($exists) {
            return back()->with('error', 'Mata kuliah ini sudah ada di KRS Anda.');
        }

        KRS::create(['npm' => $npm, 'kode_matakuliah' => $request->kode_matakuliah]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function destroy($id)
    {
        $npm = Auth::user()->npm;
        $krs = KRS::where('id', $id)->where('npm', $npm)->firstOrFail();
        $krs->delete();

        return back()->with('success', 'Mata kuliah berhasil dilepas dari KRS.');
    }

    public function exportPdf()
    {
        $npm = Auth::user()->npm;
        $mahasiswa = Mahasiswa::with('dosen')->where('npm', $npm)->firstOrFail();
        $krsList = KRS::with('matakuliah')->where('npm', $npm)->get();
        $totalSks = $krsList->sum(fn($k) => $k->matakuliah->sks ?? 0);
        $pdf = Pdf::loadView('krs.pdf', compact('mahasiswa','krsList','totalSks'));

        return $pdf->download('KRS-'.$npm.'.pdf');
    }

    public function adminIndex()
    {
        $krsList = KRS::with(['mahasiswa','matakuliah'])->paginate(15);
        return view('krs.admin-index', compact('krsList'));
    }
}
