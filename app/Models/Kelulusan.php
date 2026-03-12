<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelulusan extends Model
{
    use HasFactory;

    protected $fillable = ['siswa_id', 'status', 'nilai_akhir', 'pesan_khusus'];

    // Relasi balik: Data kelulusan ini milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}