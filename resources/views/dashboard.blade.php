<x-app-layout>
    <x-slot name="header">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lora:wght@400;600&display=swap');

            .font-klasik {
                font-family: 'Playfair Display', serif;
            }

            .font-teks {
                font-family: 'Lora', serif;
            }

            body {
                background-color: #111827 !important;
                color: #e5e7eb !important;
            }

            /* bg-gray-900 override */
            /* Mengubah warna teks navigasi Breeze (opsional tapi membantu estetika) */
            nav {
                background-color: #1f2937 !important;
                border-bottom: 1px solid rgba(212, 175, 55, 0.3) !important;
            }

        </style>

        <h2 class="font-klasik font-bold text-2xl text-[#D4AF37] leading-tight uppercase tracking-widest">
            {{ __('Dashboard Admin - Data Kelulusan') }}
        </h2>
    </x-slot>

    <div class="py-12 font-teks">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gray-800 overflow-hidden shadow-[0_0_15px_rgba(212,175,55,0.15)] rounded-sm mb-8 border border-[#D4AF37]/40 relative">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#D4AF37]"></div>

                <div class="p-6 flex flex-col md:flex-row justify-between items-center gap-6 pl-8">
                    <div>
                        <h3 class="text-xl font-klasik font-bold text-[#D4AF37] uppercase tracking-wider mb-1">Atur Jadwal Pengumuman</h3>
                        <p class="text-sm text-gray-400 italic">Siswa hanya bisa mengakses form cek kelulusan setelah tanggal dan jam ini terlewati.</p>
                    </div>

                    <form action="{{ route('admin.pengaturan.waktu') }}" method="POST" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                        @csrf
                        <input type="datetime-local" name="waktu_pengumuman" value="{{ $pengaturan && $pengaturan->waktu_pengumuman ? \Carbon\Carbon::parse($pengaturan->waktu_pengumuman)->format('Y-m-d\TH:i') : '' }}" required style="color-scheme: dark;" class="bg-gray-900 text-gray-200 border border-gray-600 rounded-none p-2.5 focus:ring-1 focus:ring-[#D4AF37] focus:border-[#D4AF37] w-full sm:w-auto transition">

                        <button type="submit" class="bg-[#D4AF37] hover:bg-[#b5952f] text-gray-900 font-bold py-2.5 px-6 rounded-none uppercase tracking-widest text-sm transition duration-300 w-full sm:w-auto shadow-[0_4px_14px_0_rgba(212,175,55,0.2)]">
                            Simpan Jadwal
                        </button>
                    </form>
                </div>
            </div>

            @if (session('success'))
            <div class="bg-green-900/30 border border-green-600 text-green-400 px-4 py-3 rounded-sm relative mb-6 text-sm tracking-wide">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-gray-800 overflow-hidden shadow-[0_0_15px_rgba(212,175,55,0.15)] rounded-sm border border-[#D4AF37]/40">
                <div class="p-6">

                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-6 border-b border-gray-700 pb-6">

                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full lg:w-auto">
                            <h3 class="text-2xl font-klasik font-bold text-[#D4AF37] uppercase tracking-widest mr-4">Daftar Siswa</h3>
                            <a href="{{ route('admin.siswa.create') }}" class="border border-[#D4AF37] text-[#D4AF37] hover:bg-[#D4AF37] hover:text-gray-900 text-xs font-bold py-2 px-4 rounded-none uppercase tracking-wider transition duration-300 text-center">
                                + Tambah Manual
                            </a>
                            <a href="{{ route('admin.log') }}" class="border border-gray-500 text-gray-300 hover:bg-gray-600 hover:text-white text-xs font-bold py-2 px-4 rounded-none uppercase tracking-wider transition duration-300 text-center">
                                Log Aktivitas
                            </a>
                        </div>

                        <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full lg:w-auto">
                            @csrf
                            <input type="file" name="file_excel" accept=".xlsx, .xls, .csv" required class="block w-full text-sm text-gray-300 border border-gray-600 rounded-none cursor-pointer bg-gray-900 focus:outline-none p-1.5 file:bg-gray-700 file:text-gray-200 file:border-0 file:px-4 file:py-1 file:mr-3 file:hover:bg-gray-600 file:transition">
                            <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-2.5 px-5 rounded-none uppercase tracking-widest text-xs transition duration-300 whitespace-nowrap border border-gray-500">
                                Upload & Import
                            </button>
                        </form>

                        @if (session('error'))
                        <div class="bg-red-900/30 border border-red-600 text-red-400 px-4 py-3 rounded-sm absolute mt-16 text-xs">
                            {{ session('error') }}
                        </div>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-900 border-b-2 border-[#D4AF37]">
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">No</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">NISN</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Nama Lengkap</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Status</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Nilai Akhir</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($siswas as $index => $siswa)
                                <tr class="hover:bg-gray-700/40 border-b border-gray-700 transition duration-200">
                                    <td class="p-4 text-gray-300">{{ $index + 1 }}</td>
                                    <td class="p-4 text-gray-200 font-semibold tracking-wide">{{ $siswa->nisn }}</td>
                                    <td class="p-4 text-gray-200">{{ $siswa->nama_lengkap }}</td>
                                    <td class="p-4">
                                        @if($siswa->kelulusan && $siswa->kelulusan->status == 'LULUS')
                                        <span class="bg-green-900/40 text-green-400 border border-green-600 py-1 px-3 rounded-none text-xs font-bold uppercase tracking-wider">LULUS</span>
                                        @elseif($siswa->kelulusan && $siswa->kelulusan->status == 'TIDAK LULUS')
                                        <span class="bg-red-900/40 text-red-400 border border-red-600 py-1 px-3 rounded-none text-xs font-bold uppercase tracking-wider">TIDAK LULUS</span>
                                        @else
                                        <span class="bg-yellow-900/40 text-yellow-500 border border-yellow-600 py-1 px-3 rounded-none text-xs font-bold uppercase tracking-wider">BELUM ADA</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-gray-300 font-bold">{{ $siswa->kelulusan->nilai_akhir ?? '-' }}</td>
                                    <td class="p-4 flex gap-3">
                                        <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="text-yellow-500 hover:text-yellow-400 font-semibold text-xs uppercase tracking-wider border-b border-transparent hover:border-yellow-400 transition">Edit</a>

                                        <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Tindakan ini permanen. Yakin ingin menghapus data siswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-400 font-semibold text-xs uppercase tracking-wider border-b border-transparent hover:border-red-400 transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($siswas->isEmpty())
                        <div class="text-center py-8 text-gray-500 italic">
                            Belum ada data siswa. Silakan import atau tambah manual.
                        </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
