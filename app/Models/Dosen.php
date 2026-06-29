<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    public function jadwal() { return $this->hasMany(Jadwal::class, 'nidn', 'nidn'); }
    public function mahasiswas() { return $this->hasMany(Mahasiswa::class, 'nidn', 'nidn'); }
}
