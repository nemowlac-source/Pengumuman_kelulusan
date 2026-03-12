<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pengumuman Kelulusan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lora:wght@400;600&display=swap" rel="stylesheet">

    <style>
        .font-klasik {
            font-family: 'Playfair Display', serif;
        }

        .font-teks {
            font-family: 'Lora', serif;
        }

        /* Memaksa navigasi bawaan Laravel Breeze menjadi mode gelap */
        nav.bg-white {
            background-color: #1f2937 !important;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3) !important;
        }

        nav .text-gray-500 {
            color: #9ca3af !important;
        }

        nav .text-gray-700 {
            color: #e5e7eb !important;
        }

        nav .text-gray-800 {
            color: #D4AF37 !important;
        }

        /* Dropdown menu navigasi */
        .bg-white.ring-1.ring-black {
            background-color: #374151 !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
        }

    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-teks antialiased text-gray-200">

    <div class="min-h-screen bg-gray-900">

        @include('layouts.navigation')

        @isset($header)
        <header class="bg-gray-800 shadow-[0_4px_20px_rgba(0,0,0,0.4)] border-b border-[#D4AF37]/30 relative z-10">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
