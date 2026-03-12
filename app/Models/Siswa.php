<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = ['nisn', 'nama_lengkap', 'tanggal_lahir', 'token'];

    // Relasi: Satu siswa punya satu data kelulusan (One to One)
    public function kelulusan()
    {
        return $this->hasOne(Kelulusan::class);
    }

    // Relasi: Satu siswa bisa punya banyak log akses (One to Many)
    public function logAkses()
    {
        return $this->hasMany(LogAkses::class);
    }
}