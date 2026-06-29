<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->insert([
            ['kode_matakuliah' => 'IF001', 'nidn' => '0101010101', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '08:00:00'],
            ['kode_matakuliah' => 'IF001', 'nidn' => '0101010101', 'kelas' => 'B', 'hari' => 'Rabu', 'jam' => '10:00:00'],
            ['kode_matakuliah' => 'IF002', 'nidn' => '0202020202', 'kelas' => 'A', 'hari' => 'Selasa', 'jam' => '09:00:00'],
            ['kode_matakuliah' => 'IF003', 'nidn' => '0303030303', 'kelas' => 'A', 'hari' => 'Kamis', 'jam' => '13:00:00'],
            ['kode_matakuliah' => 'IF004', 'nidn' => '0404040404', 'kelas' => 'B', 'hari' => 'Jumat', 'jam' => '08:00:00'],
            ['kode_matakuliah' => 'IF005', 'nidn' => '0505050505', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '13:00:00'],
        ]);
    }
}
