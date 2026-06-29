<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@siakad.ac.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'npm' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
