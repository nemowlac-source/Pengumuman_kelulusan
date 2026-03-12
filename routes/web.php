<?php

use App\Http\Controllers\CekKelulusanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route untuk Siswa
Route::get('/', [CekKelulusanController::class, 'index'])->name('cek-kelulusan.index');
Route::post('/cek', [CekKelulusanController::class, 'cek'])->name('cek-kelulusan.cek');
Route::get('/cetak-skl/{id}', [CekKelulusanController::class, 'cetakPDF'])->name('cetak-skl');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/menunggu', function () {
    $pengaturan = \App\Models\Pengaturan::where('nama_pengaturan', 'jadwal_buka')->first();
    return view('menunggu', compact('pengaturan'));
})->name('menunggu');

// Route Siswa (Dibungkus middleware cek.waktu)
Route::middleware(['cek.waktu'])->group(function () {
    Route::get('/', [App\Http\Controllers\CekKelulusanController::class, 'index'])->name('cek-kelulusan.index');

    // Tambahkan pembatasan: Maksimal 3 request per 1 menit
    Route::post('/cek', [App\Http\Controllers\CekKelulusanController::class, 'cek'])
        ->name('cek-kelulusan.cek')
        ->middleware('throttle:3,1');

    Route::get('/cetak-skl/{id}', [App\Http\Controllers\CekKelulusanController::class, 'cetakPDF'])->name('cetak-skl');
});
// Route Admin (Dilindungi oleh middleware 'auth' agar hanya yang sudah login yang bisa akses)
Route::middleware(['auth', 'verified'])->group(function () {
    // Kita ubah route dashboard bawaan Breeze untuk menggunakan AdminController
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/import', [AdminController::class, 'importExcel'])->name('admin.import');
    Route::post('/dashboard/pengaturan/waktu', [App\Http\Controllers\AdminController::class, 'updateWaktuPengumuman'])->name('admin.pengaturan.waktu');
    Route::get('/dashboard/siswa/tambah', [App\Http\Controllers\AdminController::class, 'createSiswa'])->name('admin.siswa.create');
    Route::post('/dashboard/siswa', [App\Http\Controllers\AdminController::class, 'storeSiswa'])->name('admin.siswa.store');
    Route::get('/dashboard/siswa/{id}/edit', [App\Http\Controllers\AdminController::class, 'editSiswa'])->name('admin.siswa.edit');
    Route::put('/dashboard/siswa/{id}', [App\Http\Controllers\AdminController::class, 'updateSiswa'])->name('admin.siswa.update');
    Route::delete('/dashboard/siswa/{id}', [App\Http\Controllers\AdminController::class, 'destroySiswa'])->name('admin.siswa.destroy');
    // Route Log Aktivitas
    Route::get('/dashboard/log-akses', [App\Http\Controllers\AdminController::class, 'logAkses'])->name('admin.log');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
