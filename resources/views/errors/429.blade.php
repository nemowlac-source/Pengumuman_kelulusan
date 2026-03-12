<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terlalu Banyak Permintaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-xl shadow-lg max-w-md w-full text-center mx-4 border-t-4 border-red-500">

        <div class="flex justify-center mb-6 text-red-500">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>

        <h1 class="text-4xl font-bold text-gray-800 mb-2">Tunggu Sebentar!</h1>
        <h2 class="text-xl font-semibold text-gray-600 mb-6">Sistem Mendeteksi Aktivitas Berlebih</h2>

        <p class="text-gray-600 mb-6">
            Anda telah melakukan terlalu banyak percobaan cek kelulusan dalam waktu yang sangat singkat. Untuk menjaga kestabilan server sekolah, akses Anda dikunci sementara.
        </p>

        <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg font-bold mb-8">
            Silakan tunggu 1 menit sebelum mencoba lagi.
        </div>

        <a href="{{ url('/') }}" class="inline-block bg-gray-500 text-white font-bold py-2 px-8 rounded-lg hover:bg-gray-600 transition duration-300">
            Kembali ke Beranda
        </a>

    </div>

</body>
</html>
