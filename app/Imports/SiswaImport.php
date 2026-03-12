<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelulusan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date; // Tambahkan library ini
use Carbon\Carbon; // Tambahkan library ini

class SiswaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Lewati baris jika NISN kosong
            if (!isset($row['nisn'])) {
                continue;
            }

            // --- LOGIKA MENGATASI ERROR TANGGAL EXCEL ---
            $tanggalLahir = $row['tanggal_lahir'];

            // Cek apakah tanggal terbaca sebagai angka seri Excel
            if (is_numeric($tanggalLahir)) {
                // Ubah angka seri Excel menjadi objek DateTime, lalu format ke YYYY-MM-DD
                $tanggalLahir = Date::excelToDateTimeObject($tanggalLahir)->format('Y-m-d');
            } else {
                // Jika sudah berupa teks (misal user mengetik manual '2005-10-12')
                $tanggalLahir = Carbon::parse($tanggalLahir)->format('Y-m-d');
            }
            // --------------------------------------------

            // 1. Simpan atau Update Data Siswa
            $siswa = Siswa::updateOrCreate(
                ['nisn' => $row['nisn']],
                [
                    'nama_lengkap' => $row['nama_lengkap'],
                    'tanggal_lahir' => $tanggalLahir, // Gunakan variabel yang sudah diformat
                    'token' => $row['token'] ?? null,
                ]
            );

            // 2. Simpan atau Update Data Kelulusan (Relasi)
            Kelulusan::updateOrCreate(
                ['siswa_id' => $siswa->id],
                [
                    'status' => strtoupper($row['status']),
                    'nilai_akhir' => $row['nilai_akhir'] ?? null,
                    'pesan_khusus' => $row['pesan_khusus'] ?? null,
                ]
            );
        }
    }
}
