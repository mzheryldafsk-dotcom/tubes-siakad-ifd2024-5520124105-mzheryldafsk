<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dosen')->insert([
            ['nidn' => '0101010101', 'nama' => 'Dr. Budi Santoso, M.T.'],
            ['nidn' => '0202020202', 'nama' => 'Siti Rahayu, S.Kom., M.Cs.'],
            ['nidn' => '0303030303', 'nama' => 'Ahmad Fauzi, M.T.'],
            ['nidn' => '0404040404', 'nama' => 'Rina Wulandari, M.Kom.'],
            ['nidn' => '0505050505', 'nama' => 'Drs. Hendra Kusuma, M.M.'],
        ]);
    }
}
