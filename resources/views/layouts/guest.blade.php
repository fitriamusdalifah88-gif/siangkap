<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PT. Lintang Ocean Nusantara</title>

    <link rel="icon" href="{{ asset('images/logo_pt.lintang.png') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    
    <div class="min-h-screen flex bg-white">
        
        <div class="hidden lg:flex lg:w-1/2 relative bg-gray-900 justify-center items-center overflow-hidden">
            
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/landing-bg.jpg') }}" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1548286979-99a385208f88?q=80&w=2070&auto=format&fit=crop';"
                     class="w-full h-full object-cover opacity-60" 
                     alt="Pelabuhan">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 to-black/60 mix-blend-multiply"></div>
            </div>

            <div class="relative z-10 text-center px-10">
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl inline-block mb-6 border border-white/20 shadow-2xl">
                    <svg class="w-16 h-16 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h2 class="text-4xl font-extrabold text-white mb-2 tracking-wide">PT. LINTANG</h2>
                <h3 class="text-xl font-bold text-blue-300 tracking-[0.3em] mb-8">OCEAN NUSANTARA</h3>
                
                <div class="w-24 h-1 bg-red-600 mx-auto rounded-full mb-8"></div>

                <p class="text-gray-200 text-lg leading-relaxed font-light">
                    "Sistem Informasi Terintegrasi untuk Efisiensi Administrasi Keagenan dan Pelaporan Operasional Kapal."
                </p>
            </div>

            <div class="absolute bottom-6 text-gray-400 text-xs">
                &copy; {{ date('Y') }} PT. Lintang Ocean Nusantara.
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 bg-gray-50 relative">
            
            <div class="absolute top-6 left-6 lg:hidden">
                <a href="/" class="text-gray-500 hover:text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>

            <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Selamat Datang</h2>
                    <p class="text-sm text-gray-500 mt-2">Silakan masuk untuk mengakses portal.</p>
                </div>

                {{ $slot }}

            </div>

            <div class="mt-8 text-center text-sm text-gray-500">
                Butuh bantuan? <a href="#" class="text-blue-600 hover:underline font-medium">Hubungi Admin</a>
            </div>
        </div>
        
    </div>
</body>
</html>