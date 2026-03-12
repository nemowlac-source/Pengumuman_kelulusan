<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Login Admin') }}</title>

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

        /* Override Input Form (Email & Password) */
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            background-color: #111827 !important;
            /* bg-gray-900 */
            border: 1px solid #4b5563 !important;
            /* border-gray-600 */
            color: #e5e7eb !important;
            border-radius: 2px !important;
        }

        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: #D4AF37 !important;
            box-shadow: 0 0 0 1px #D4AF37 !important;
        }

        /* Override Tombol Login Bawaan Breeze */
        button.bg-gray-800 {
            background-color: #D4AF37 !important;
            color: #111827 !important;
            border-radius: 2px !important;
            font-family: 'Playfair Display', serif;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        button.bg-gray-800:hover {
            background-color: #b5952f !important;
            box-shadow: 0 4px 14px 0 rgba(212, 175, 55, 0.39) !important;
        }

        /* Override Teks Label Form */
        label {
            color: #D4AF37 !important;
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.05em;
        }

        /* Override Teks "Remember me" dan "Forgot password" */
        .text-gray-600 {
            color: #9ca3af !important;
        }

        .text-gray-600:hover {
            color: #D4AF37 !important;
        }

    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-teks text-gray-200 antialiased bg-gray-900 relative">

    <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0">
        <div class="w-[500px] h-[500px] bg-[#D4AF37] rounded-full blur-[150px] opacity-10"></div>
    </div>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
        <div>
            <a href="/" class="flex flex-col items-center gap-2 group">
                <x-application-logo class="w-20 h-20 fill-current text-[#D4AF37] group-hover:scale-110 transition duration-300" />
                <span class="font-klasik text-[#D4AF37] text-2xl font-bold uppercase tracking-widest mt-2">
                    Portal Admin
                </span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-gray-800 border-2 border-[#D4AF37] shadow-[0_0_25px_rgba(212,175,55,0.15)] overflow-hidden rounded-sm">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
