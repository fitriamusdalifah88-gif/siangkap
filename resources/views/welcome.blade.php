<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. Lintang Ocean Nusantara</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans text-gray-900 bg-gray-900">

    <nav class="fixed w-full z-50 transition-all duration-300 bg-gradient-to-b from-black/80 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 backdrop-blur-md p-2 rounded-lg border border-white/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-extrabold text-lg tracking-wide leading-none drop-shadow-md">PT. LINTANG</span>
                        <span class="text-blue-300 text-xs font-bold tracking-[0.2em] leading-none mt-1 drop-shadow-md">OCEAN NUSANTARA</span>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-white font-semibold border border-white/30 bg-white/10 rounded-full hover:bg-white/20 transition backdrop-blur-sm">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-white font-semibold hover:text-blue-300 transition px-4 drop-shadow-md">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-full transition shadow-lg shadow-red-900/30 border border-transparent">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
        
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/landing-bg.jpg') }}" 
                 onerror="this.onerror=null; this.src='https://images.pexels.com/photos/3058913/pexels-photo-3058913.jpeg?auto=compress&cs=tinysrgb&w=1600';"
                 class="w-full h-full object-cover" 
                 alt="Pelabuhan">
            
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-black/40"></div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto mt-10">
            
            <div class="inline-flex items-center px-4 py-2 rounded-full border border-white/20 bg-white/10 backdrop-blur-md text-blue-200 text-sm font-bold mb-8 tracking-wider shadow-lg">
                <span class="w-2 h-2 bg-blue-400 rounded-full mr-2 animate-pulse"></span>
                SISTEM INFORMASI KEAGENAN KAPAL
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-2xl">
                Administrasi & <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-white">Pelaporan Operasional</span>
            </h1>
            
            <p class="text-lg md:text-xl text-gray-100 mb-10 max-w-3xl mx-auto font-medium leading-relaxed drop-shadow-md">
                Platform digital terintegrasi PT. Lintang Ocean Nusantara untuk pengelolaan Notice of Readiness (NOR), Clearance In/Out, dan Statement of Facts (SOF).
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-5">
                <a href="{{ route('login') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-xl shadow-blue-900/50 transition transform hover:-translate-y-1 text-lg border border-transparent">
                    Masuk ke Sistem
                </a>
                <a href="#layanan" class="px-8 py-4 bg-white/5 hover:bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-xl transition text-lg flex items-center justify-center gap-2">
                    <span>Lihat Layanan</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
            </div>
        </div>
    </div>

    <div id="layanan" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Layanan Keagenan</h2>
                <div class="w-20 h-1.5 bg-red-600 mx-auto mt-4 rounded-full"></div>
                <p class="mt-4 text-gray-600">Solusi digital untuk mempercepat proses sandar dan keberangkatan kapal.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-2xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-700 transition">Administrasi Digital</h3>
                    <p class="text-gray-600 leading-relaxed">Upload NOR, Crew List, dan Manifest secara online. Verifikasi dokumen Clearance In & Out lebih cepat dan transparan.</p>
                </div>

                <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-2xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-red-100 text-red-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-red-600 transition">Monitoring Real-time</h3>
                    <p class="text-gray-600 leading-relaxed">Pencatatan Statement of Facts (SOF) untuk kegiatan sandar, bongkar muat, hingga keberangkatan kapal (Clearance Out).</p>
                </div>

                <div class="group p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-2xl transition duration-300 border border-gray-100">
                    <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-700 transition">Laporan Terpadu</h3>
                    <p class="text-gray-600 leading-relaxed">Generasi otomatis laporan operasional harian, mingguan, dan bulanan yang akurat dan siap cetak (PDF/Excel).</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 text-white py-10 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="bg-white p-1.5 rounded">
                    <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-bold text-lg">PT. LINTANG <span class="text-blue-400">OCEAN NUSANTARA</span></span>
            </div>
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} Sistem Informasi Keagenan Kapal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>