<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelulusan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Admin (Menggunakan tabel users bawaan Laravel)
        User::create([
            'name' => 'Administrator Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('admin123'), // Password admin: admin123
        ]);

        // 2. Membuat Data Siswa 1 (Skenario LULUS)
        $siswa1 = Siswa::create([
            'nisn' => '1234567890',
            'nama_lengkap' => 'Budi Santoso',
            'tanggal_lahir' => '2005-05-15', // Format: Tahun-Bulan-Tanggal
            'token' => 'TOKEN-BUDI-001'
        ]);

        Kelulusan::create([
            'siswa_id' => $siswa1->id,
            'status' => 'LULUS',
            'nilai_akhir' => 88.50,
            'pesan_khusus' => 'Selamat! Pertahankan prestasimu di jenjang selanjutnya.',
        ]);

        // 3. Membuat Data Siswa 2 (Skenario TIDAK LULUS)
        $siswa2 = Siswa::create([
            'nisn' => '0987654321',
            'nama_lengkap' => 'Siti Aminah',
            'tanggal_lahir' => '2005-08-20',
            'token' => 'TOKEN-SITI-002'
        ]);

        Kelulusan::create([
            'siswa_id' => $siswa2->id,
            'status' => 'TIDAK LULUS',
            'nilai_akhir' => 55.00,
            'pesan_khusus' => 'Jangan patah semangat. Silakan hubungi wali kelas untuk informasi perbaikan.',
        ]);
    }
}
