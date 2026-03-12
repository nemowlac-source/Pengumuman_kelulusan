<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\LogAkses;

class CekKelulusanController extends Controller
{
    // Menampilkan halaman form pencarian
    public function index()
    {
        // 1. Generate dua angka acak antara 1 sampai 10
        $angka1 = rand(1, 10);
        $angka2 = rand(1, 10);

        // 2. Simpan hasil penjumlahannya ke dalam Session agar tidak bisa diakali via Inspect Element
        session(['captcha_hasil' => $angka1 + $angka2]);

        // 3. Kirim kedua angka tersebut ke tampilan (view)
        return view('cek-kelulusan', compact('angka1', 'angka2'));
    }

    // Method sementara untuk cetak PDF
    public function cetakPDF($id)
    {
        // Cari data siswa berdasarkan ID
        $siswa = Siswa::with('kelulusan')->findOrFail($id);

        // Keamanan tambahan: Pastikan hanya yang "LULUS" yang bisa cetak SKL
        if (!$siswa->kelulusan || $siswa->kelulusan->status !== 'LULUS') {
            abort(403, 'Maaf, hanya siswa yang dinyatakan LULUS yang dapat mencetak SKL.');
        }

        // Load view khusus PDF dan kirim data siswa
        $pdf = Pdf::loadView('pdf.skl', compact('siswa'));

        // Atur ukuran kertas (A4, portrait)
        $pdf->setPaper('A4', 'portrait');

        // Gunakan stream() agar PDF terbuka di tab baru, 
        // atau ganti jadi download() jika ingin langsung terunduh.
        return $pdf->stream('SKL_' . $siswa->nisn . '_' . $siswa->nama_lengkap . '.pdf');
    }

    // Memproses form pencarian
    public function cek(Request $request)
    {
        // 1. Validasi Input (Tambahkan validasi untuk field captcha)
        $request->validate([
            'nisn' => 'required|numeric',
            'tanggal_lahir' => 'required|date',
            'captcha' => 'required|numeric', // Captcha wajib diisi angka
        ], [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.numeric' => 'NISN harus berupa angka.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'captcha.required' => 'Jawaban keamanan wajib diisi.',
            'captcha.numeric' => 'Jawaban keamanan harus berupa angka.',
        ]);

        // 2. Pengecekan Captcha
        // Jika jawaban siswa TIDAK SAMA dengan hasil yang disimpan di Session
        if ($request->captcha != session('captcha_hasil')) {
            // Kembalikan ke halaman sebelumnya dengan pesan error dan bawa kembali data inputan lama (withInput)
            return back()->withInput()->with('error', 'Jawaban keamanan (Captcha) salah. Silakan coba lagi.');
        }

        // 3. Mencari data siswa di database beserta data kelulusannya
        $siswa = Siswa::with('kelulusan')
            ->where('nisn', $request->nisn)
            ->where('tanggal_lahir', $request->tanggal_lahir)
            ->first();

        // 4. Menyimpan Log Aktivitas
        LogAkses::create([
            'siswa_id' => $siswa ? $siswa->id : null,
            'ip_address' => $request->ip(),
            'aktivitas' => $siswa ? 'Cek kelulusan berhasil' : 'Cek kelulusan gagal (NISN/Tgl Lahir salah)',
        ]);

        // 5. Mengembalikan hasil
        if ($siswa) {
            return view('hasil-kelulusan', compact('siswa'));
        } else {
            return back()->with('error', 'Data tidak ditemukan. Pastikan NISN dan Tanggal Lahir sudah benar.');
        }
    }
}
