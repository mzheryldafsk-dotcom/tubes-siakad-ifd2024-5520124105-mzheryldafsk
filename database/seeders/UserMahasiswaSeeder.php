<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserMahasiswaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswa = [
            ['npm' => '1234567890', 'nidn' => '0101010101', 'nama' => 'Andi Firmansyah'],
            ['npm' => '1234567891', 'nidn' => '0101010101', 'nama' => 'Budi Wijaya'],
            ['npm' => '1234567892', 'nidn' => '0202020202', 'nama' => 'Citra Lestari'],
            ['npm' => '1234567893', 'nidn' => '0202020202', 'nama' => 'Dewi Anggraini'],
            ['npm' => '1234567894', 'nidn' => '0303030303', 'nama' => 'Eko Prasetyo'],
            ['npm' => '1234567895', 'nidn' => '0303030303', 'nama' => 'Fitri Amelia'],
            ['npm' => '1234567896', 'nidn' => '0404040404', 'nama' => 'Galih Nugroho'],
            ['npm' => '1234567897', 'nidn' => '0404040404', 'nama' => 'Hana Sari'],
            ['npm' => '1234567898', 'nidn' => '0505050505', 'nama' => 'Intan Permata'],
            ['npm' => '1234567899', 'nidn' => '0505050505', 'nama' => 'Joko Santoso'],
        ];

        foreach ($mahasiswa as $item) {
            DB::table('mahasiswa')->insert([
                'npm' => $item['npm'],
                'nidn' => $item['nidn'],
                'nama' => $item['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')->insert([
                'name' => $item['nama'],
                'email' => $item['npm'] . '@student.ac.id',
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
                'npm' => $item['npm'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
