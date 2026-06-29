<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'matakuliah';

    public function jadwals() { return $this->hasMany(Jadwal::class, 'kode_matakuliah', 'kode_matakuliah'); }
    public function krs() { return $this->hasMany(KRS::class, 'kode_matakuliah', 'kode_matakuliah'); }
    public function mahasiswas() { return $this->belongsToMany(Mahasiswa::class, 'krs', 'kode_matakuliah', 'npm'); }
}
