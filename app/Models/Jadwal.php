<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    public function matakuliah() { return $this->belongsTo(MataKuliah::class, 'kode_matakuliah', 'kode_matakuliah'); }
    public function dosen() { return $this->belongsTo(Dosen::class, 'nidn', 'nidn'); }
}
