<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAkses extends Model
{
    use HasFactory;

    protected $fillable = ['siswa_id', 'ip_address', 'aktivitas'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
