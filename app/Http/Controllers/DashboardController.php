<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $dosenCount = Dosen::count();
            $mahasiswaCount = Mahasiswa::count();
            $mkCount = MataKuliah::count();
            $jadwalCount = Jadwal::count();
            $krsCount = KRS::count();
            $recentKrs = KRS::with(['mahasiswa','matakuliah'])->latest()->take(5)->get();

            return view('dashboard.admin', compact('dosenCount', 'mahasiswaCount', 'mkCount', 'jadwalCount', 'krsCount', 'recentKrs'));
        }

        if (auth()->user()->role === 'mahasiswa') {
            $mahasiswa = Mahasiswa::where('npm', auth()->user()->npm)->first();
            $krs = $mahasiswa ? $mahasiswa->krs()->with('matakuliah.jadwals')->get() : collect([]);

            return view('dashboard.mahasiswa', compact('mahasiswa', 'krs'));
        }

        return redirect('/login');
    }
}
