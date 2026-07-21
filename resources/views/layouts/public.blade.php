<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Umum')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        medical: {
                            navy: '#0c2e56',
                            teal: '#008b9c',
                            tealHover: '#007280',
                            lightBg: '#eaf4f6'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans bg-white text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- ================= NAVBAR (HEADER) ================= -->
<nav class="bg-white border-b border-slate-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between">
        
        <!-- 1. Logo & Brand -->
        <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-medical-teal flex items-center justify-center text-xl border border-teal-100 shadow-sm transition-transform group-hover:scale-105">
                <i class="fa-solid fa-hospital"></i>
            </div>
            <div>
                <span class="block text-base font-black text-medical-navy tracking-tight uppercase leading-none">Klinik Umum</span>
                <span class="text-[10px] font-medium text-slate-400">Sehat Bersama, Hidup Berkualitas</span>
            </div>
        </a>

        <!-- 2. Menu Navigasi (Tengah) -->
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('landing') }}" 
               class="text-xs font-bold {{ request()->routeIs('landing') ? 'text-medical-teal border-b-2 border-medical-teal py-1' : 'text-slate-600 hover:text-medical-teal transition-colors' }}">
               Beranda
            </a>
            
            <a href="{{ route('layanan') }}" 
               class="text-xs font-bold {{ request()->routeIs('layanan') ? 'text-medical-teal border-b-2 border-medical-teal py-1' : 'text-slate-600 hover:text-medical-teal transition-colors' }}">
               Layanan
            </a>
            
            <a href="{{ route('tentang') }}" 
               class="text-xs font-bold {{ request()->routeIs('tentang') ? 'text-medical-teal border-b-2 border-medical-teal py-1' : 'text-slate-600 hover:text-medical-teal transition-colors' }}">
               Tentang Kami
            </a>
            
            <a href="{{ route('kontak') }}" 
               class="text-xs font-bold {{ request()->routeIs('kontak') ? 'text-medical-teal border-b-2 border-medical-teal py-1' : 'text-slate-600 hover:text-medical-teal transition-colors' }}">
               Kontak
            </a>
        </div>

        <!-- 3. Tombol Aksi (Kanan) -->
        <div class="hidden sm:flex items-center gap-3">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm">
                <i class="fa-regular fa-user text-[13px]"></i> Masuk
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-[#008b9c] hover:bg-[#007280] text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow-md">
                <i class="fa-solid fa-user-plus text-[11px]"></i> Daftar
            </a>
        </div>

    </div>
</nav>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-[#0b1b33] text-white pt-16 pb-6 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 mb-12">
            
            <!-- Kolom 1: Brand Info -->
            <div class="lg:col-span-3 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white text-[#0b1b33] flex items-center justify-center text-lg font-bold">
                        <i class="fa-solid fa-hospital"></i>
                    </div>
                    <div>
                        <span class="block text-sm font-black tracking-tight uppercase leading-none">Klinik Umum</span>
                        <span class="text-[9px] font-medium text-slate-400">Sehat Bersama, Hidup Berkualitas</span>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 leading-relaxed">
                    Klinik kami berkomitmen memberikan pelayanan kesehatan terbaik dengan teknologi modern dan tim profesional untuk kesehatan Anda dan keluarga.
                </p>
                <div class="flex items-center gap-2.5 pt-2">
                    <a href="#" class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-xs hover:opacity-90"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-7 h-7 rounded-full bg-gradient-to-tr from-amber-500 via-red-500 to-purple-600 flex items-center justify-center text-xs hover:opacity-90"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-7 h-7 rounded-full bg-emerald-500 flex items-center justify-center text-xs hover:opacity-90"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="w-7 h-7 rounded-full bg-red-600 flex items-center justify-center text-xs hover:opacity-90"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <!-- Kolom 2: Menu Singkat -->
            <div class="lg:col-span-2 lg:pl-4 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-200">Menu</h4>
                <ul class="space-y-2 text-[11px] text-slate-400">
                    <li><a href="#" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Layanan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Informasi Kebijakan -->
            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-200">Informasi</h4>
                <ul class="space-y-2 text-[11px] text-slate-400">
                    <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak Informasi -->
            <div class="lg:col-span-3 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-200">Kontak Kami</h4>
                <ul class="space-y-3 text-[11px] text-slate-400">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot mt-0.5 text-medical-teal"></i>
                        <span>Jl. Kesehatan No. 123<br>Setiabudi, Bandung 40162</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-medical-teal"></i>
                        <span>(021) 1234 5678</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-medical-teal"></i>
                        <span>info@klinikumum.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-regular fa-clock mt-0.5 text-medical-teal"></i>
                        <span>Senin - Sabtu: 08.00 - 17.00<br>Minggu & Libur: Tutup</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 5: Unduh Aplikasi -->
            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-200">Download Aplikasi</h4>
                <p class="text-[10px] text-slate-400 leading-normal">Akses layanan lebih mudah melalui aplikasi mobile.</p>
                <div class="space-y-2 pt-1">
                    <a href="#" class="block w-32">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="w-full h-auto">
                    </a>
                    <a href="#" class="block w-32">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" class="w-full h-auto">
                    </a>
                </div>
            </div>

        </div>

        <!-- Garis pembatas & Hak cipta -->
        <div class="max-w-7xl mx-auto px-6 lg:px-8 border-t border-slate-800/60 pt-6 flex flex-col sm:flex-row items-center justify-center text-[10px] text-slate-500">
            <p>&copy; 2026 Klinik Umum. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>