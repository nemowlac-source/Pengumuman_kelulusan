<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Pengaturan;
use App\Imports\SiswaImport;
use App\Models\LogAkses;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    // --- FITUR LOG AKTIVITAS ---
    public function logAkses()
    {
        // Mengambil data log dari yang paling baru. 
        // Kita gunakan paginate(20) agar jika datanya ribuan, halaman tidak lemot (dibagi 20 baris per halaman)
        $logs = LogAkses::with('siswa')->latest()->paginate(20);

        return view('admin.log-akses', compact('logs'));
    }
    // Menampilkan halaman dashboard admin
    public function index()
    {
        $siswas = Siswa::with('kelulusan')->latest()->get();

        // Ambil data pengaturan waktu dari database untuk ditampilkan di form
        $pengaturan = Pengaturan::where('nama_pengaturan', 'jadwal_buka')->first();

        return view('dashboard', compact('siswas', 'pengaturan'));
    }

    public function createSiswa()
    {
        return view('admin.siswa.create');
    }

    // 2. Menyimpan Data Siswa Baru
    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required|numeric|unique:siswas,nisn',
            'nama_lengkap' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'status' => 'required|in:LULUS,TIDAK LULUS',
            'nilai_akhir' => 'nullable|numeric',
        ]);

        // Simpan ke tabel siswas
        $siswa = Siswa::create($request->only(['nisn', 'nama_lengkap', 'tanggal_lahir', 'token']));

        // Simpan ke tabel kelulusans (Relasi)
        $siswa->kelulusan()->create([
            'status' => $request->status,
            'nilai_akhir' => $request->nilai_akhir,
            'pesan_khusus' => $request->pesan_khusus,
        ]);

        return redirect()->route('dashboard')->with('success', 'Data siswa berhasil ditambahkan secara manual.');
    }

    // 3. Menampilkan Form Edit Siswa
    public function editSiswa($id)
    {
        $siswa = Siswa::with('kelulusan')->findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    // 4. Menyimpan Perubahan Data Siswa (Update)
    public function updateSiswa(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nisn' => 'required|numeric|unique:siswas,nisn,' . $siswa->id, // Abaikan NISN milik siswa ini sendiri
            'nama_lengkap' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'status' => 'required|in:LULUS,TIDAK LULUS',
            'nilai_akhir' => 'nullable|numeric',
        ]);

        // Update tabel siswas
        $siswa->update($request->only(['nisn', 'nama_lengkap', 'tanggal_lahir', 'token']));

        // Update atau Create tabel kelulusans
        $siswa->kelulusan()->updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'status' => $request->status,
                'nilai_akhir' => $request->nilai_akhir,
                'pesan_khusus' => $request->pesan_khusus,
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // 5. Menghapus Data Siswa
    public function destroySiswa($id)
    {
        $siswa = Siswa::findOrFail($id);
        // Karena di migration kita menggunakan onDelete('cascade'), 
        // maka data di tabel kelulusans dan log_akses milik siswa ini akan otomatis terhapus!
        $siswa->delete();

        return redirect()->route('dashboard')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function importExcel(Request $request)
    {
        // Validasi agar file yang diupload wajib berupa excel/csv
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            // Jalankan proses import
            Excel::import(new SiswaImport, $request->file('file_excel'));

            return back()->with('success', 'Data siswa berhasil diimport secara massal!');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function updateWaktuPengumuman(Request $request)
    {
        $request->validate([
            'waktu_pengumuman' => 'required|date'
        ]);

        // updateOrCreate: Jika setting 'jadwal_buka' sudah ada, maka diupdate jamnya. 
        // Jika belum ada sama sekali, akan dibuatkan baris baru.
        Pengaturan::updateOrCreate(
            ['nama_pengaturan' => 'jadwal_buka'],
            ['waktu_pengumuman' => $request->waktu_pengumuman]
        );

        return back()->with('success', 'Jadwal pengumuman berhasil diperbarui!');
    }
}
