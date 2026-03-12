<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Terkunci - Pengumuman Kelulusan</title>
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

    <div class="absolute w-[400px] h-[400px] bg-[#D4AF37] rounded-full blur-[150px] opacity-10 pointer-events-none"></div>

    <div class="bg-gray-800 p-10 rounded-sm border-2 border-[#D4AF37] shadow-[0_0_30px_rgba(212,175,55,0.1)] max-w-lg w-full text-center mx-4 relative z-10">

        <div class="flex justify-center mb-6 text-[#D4AF37]">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7z"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-[#D4AF37] font-klasik mb-6 uppercase tracking-widest">Akses Terkunci</h1>

        <p class="text-gray-400 mb-8 text-lg font-teks italic">
            Halaman pengumuman kelulusan saat ini belum dibuka. Silakan kembali pada waktu yang telah ditentukan:
        </p>

        <div class="bg-gray-900 border border-[#D4AF37] text-[#D4AF37] px-6 py-5 rounded-none text-xl font-klasik font-bold mb-10 shadow-inner tracking-wide">
            {{ \Carbon\Carbon::parse($pengaturan->waktu_pengumuman)->translatedFormat('l, d F Y - H:i') }} WIB
        </div>

        <p class="text-xs text-gray-500 uppercase tracking-widest italic">
            Hubungi panitia sekolah jika Anda memiliki pertanyaan.
        </p>

    </div>

</body>
</html>
