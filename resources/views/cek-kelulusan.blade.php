<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Kelulusan</title>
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
<body class="bg-gray-900 flex items-center justify-center min-h-screen font-teks text-gray-200">

    <div class="absolute w-96 h-96 bg-[#D4AF37] rounded-full blur-[120px] opacity-20 pointer-events-none"></div>

    <div class="bg-gray-800 p-10 rounded-sm border-2 border-[#D4AF37] shadow-[0_0_20px_rgba(212,175,55,0.15)] max-w-md w-full relative z-10">

        <div class="text-center mb-8 border-b border-[#D4AF37]/30 pb-6">
            <h1 class="text-3xl font-bold text-[#D4AF37] font-klasik tracking-wide uppercase">Cek Kelulusan</h1>
            <p class="text-gray-400 text-sm mt-2 italic">Masukkan kredensial akademik Anda</p>
        </div>

        @if (session('error'))
        <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('cek-kelulusan.cek') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="nisn" class="block text-[#D4AF37] font-semibold mb-2 text-sm tracking-wider">NOMOR INDUK (NISN)</label>
                <input type="text" id="nisn" name="nisn" value="{{ old('nisn') }}" required class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-none focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-white transition-colors" placeholder="Masukkan NISN">
            </div>

            <div class="mb-5">
                <label for="tanggal_lahir" class="block text-[#D4AF37] font-semibold mb-2 text-sm tracking-wider">TANGGAL LAHIR</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required style="color-scheme: dark;" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-none focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-white transition-colors">
            </div>

            <div class="mb-8 bg-gray-900/50 p-4 border border-[#D4AF37]/40">
                <label for="captcha" class="block text-gray-300 mb-2 text-sm">
                    Verifikasi Keamanan: <br>
                    <span class="text-lg text-[#D4AF37] font-klasik">Berapa hasil dari <strong>{{ $angka1 }} + {{ $angka2 }}</strong> ?</span>
                </label>
                <input type="number" id="captcha" name="captcha" required class="w-full px-4 py-2 bg-gray-800 border border-gray-600 rounded-none focus:outline-none focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-white" placeholder="Jawaban">
            </div>

            <button type="submit" class="w-full bg-[#D4AF37] hover:bg-[#b5952f] text-gray-900 font-bold py-3 px-4 rounded-none uppercase tracking-widest transition duration-300 shadow-[0_4px_14px_0_rgba(212,175,55,0.39)]">
                Lihat Hasil
            </button>
        </form>
    </div>

</body>
</html>
