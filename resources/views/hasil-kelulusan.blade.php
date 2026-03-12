<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kelulusan - {{ $siswa->nama_lengkap }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lora:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-klasik {
            font-family: 'Playfair Display', serif;
        }

        .font-teks {
            font-family: 'Lora', serif;
        }

    </style>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen py-10 font-teks text-gray-200">

    <div class="absolute w-[500px] h-[500px] bg-[#D4AF37] rounded-full blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="bg-gray-800 p-10 rounded-sm border-2 border-[#D4AF37] shadow-[0_0_30px_rgba(212,175,55,0.1)] max-w-2xl w-full mx-4 relative z-10">

        <div class="text-center mb-10 border-b border-[#D4AF37]/30 pb-6">
            <h1 class="text-3xl md:text-4xl font-bold text-[#D4AF37] font-klasik uppercase tracking-widest">Pengumuman Kelulusan</h1>
            <p class="text-gray-400 mt-2 font-klasik italic">Tahun Akademik 2025/2026</p>
        </div>

        <div class="mb-8">
            <table class="w-full text-left text-lg">
                <tr>
                    <th class="py-3 text-[#D4AF37] font-normal w-1/3 border-b border-gray-700">Nomor Induk</th>
                    <td class="py-3 text-white border-b border-gray-700 font-semibold">: {{ $siswa->nisn }}</td>
                </tr>
                <tr>
                    <th class="py-3 text-[#D4AF37] font-normal w-1/3 border-b border-gray-700">Nama Lengkap</th>
                    <td class="py-3 text-white border-b border-gray-700 font-semibold">: {{ $siswa->nama_lengkap }}</td>
                </tr>
            </table>
        </div>

        @if ($siswa->kelulusan && $siswa->kelulusan->status === 'LULUS')

        <div class="bg-[#D4AF37]/10 border border-[#D4AF37] p-8 text-center mb-8">
            <h2 class="text-3xl font-bold text-[#D4AF37] font-klasik uppercase tracking-widest mb-4">Dinyatakan Lulus</h2>
            <div class="inline-block border-t border-b border-[#D4AF37]/50 py-2 px-6">
                <p class="text-gray-300 uppercase tracking-widest text-sm">Nilai Akhir : <span class="text-[#D4AF37] font-bold text-xl ml-2">{{ $siswa->kelulusan->nilai_akhir ?? '-' }}</span></p>
            </div>
        </div>

        <div class="mb-10 text-center">
            <p class="text-gray-400 italic text-lg font-klasik">"{{ $siswa->kelulusan->pesan_khusus }}"</p>
            <span class="block mt-4 text-[#D4AF37] text-sm uppercase tracking-widest">- Sir Plato Fabriquest -</span>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('cek-kelulusan.index') }}" class="border border-gray-500 text-gray-300 font-semibold py-3 px-8 hover:bg-gray-700 hover:text-white transition uppercase tracking-wider text-sm text-center">
                Kembali
            </a>
            <a href="{{ route('cetak-skl', $siswa->id) }}" target="_blank" class="bg-[#D4AF37] text-gray-900 font-bold py-3 px-8 hover:bg-[#b5952f] transition uppercase tracking-wider text-sm text-center flex items-center justify-center shadow-[0_4px_14px_0_rgba(212,175,55,0.39)]">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Surat Keterangan
            </a>
        </div>

        @elseif ($siswa->kelulusan && $siswa->kelulusan->status === 'TIDAK LULUS')

        <div class="bg-red-900/20 border border-red-800 p-8 text-center mb-8">
            <h2 class="text-3xl font-bold text-red-500 font-klasik uppercase tracking-widest mb-4">Tidak Lulus</h2>
            <div class="inline-block border-t border-b border-red-800/50 py-2 px-6">
                <p class="text-gray-300 uppercase tracking-widest text-sm">Nilai Akhir : <span class="text-red-400 font-bold text-xl ml-2">{{ $siswa->kelulusan->nilai_akhir ?? '-' }}</span></p>
            </div>
        </div>

        <div class="mb-10 text-center">
            <p class="text-gray-400 italic text-lg font-klasik">"{{ $siswa->kelulusan->pesan_khusus }}"</p>
            <span class="block mt-4 text-[#D4AF37] text-sm uppercase tracking-widest">- Kepala Sekolah -</span>
        </div>

        <div class="flex justify-center mt-6">
            <a href="{{ route('cek-kelulusan.index') }}" class="border border-gray-500 text-gray-300 font-semibold py-3 px-8 hover:bg-gray-700 hover:text-white transition uppercase tracking-wider text-sm text-center">
                Kembali
            </a>
        </div>

        @endif

    </div>

</body>
</html>
