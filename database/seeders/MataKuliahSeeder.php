<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            ['kode_matakuliah' => 'IF001', 'nama_matakuliah' => 'Pemrograman Web II', 'sks' => 3],
            ['kode_matakuliah' => 'IF002', 'nama_matakuliah' => 'Basis Data', 'sks' => 3],
            ['kode_matakuliah' => 'IF003', 'nama_matakuliah' => 'Struktur Data', 'sks' => 3],
            ['kode_matakuliah' => 'IF004', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 2],
            ['kode_matakuliah' => 'IF005', 'nama_matakuliah' => 'Kecerdasan Buatan', 'sks' => 3],
            ['kode_matakuliah' => 'IF006', 'nama_matakuliah' => 'Sistem Operasi', 'sks' => 2],
        ]);
    }
}
