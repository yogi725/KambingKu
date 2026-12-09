<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $metaTitle = trim($__env->yieldContent('title', 'KambingKu - Kelola Peternakan Kambing Anda dengan Mudah'));
        $ogTitle = trim($__env->yieldContent('og_title', $metaTitle));
        $metaDescription = trim($__env->yieldContent('meta_description', 'Sistem informasi manajemen peternakan kambing: data ternak, pakan, kesehatan, hingga penjualan dalam satu platform.'));
        $defaultOgImage = rtrim((string) config('app.url'), '/') . '/images/og-kambingku.png';
        $metaImage = trim($__env->yieldContent('og_image', $defaultOgImage));
        $metaUrl = url()->current();
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $metaUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    <!-- Open Graph (WhatsApp, Facebook, Telegram, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="KambingKu">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="{{ $metaUrl }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:secure_url" content="{{ $metaImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="KambingKu - Kelola peternakan kambing dengan mudah">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="{{ asset('css/scroll-effects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui-motion.css') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#1e6642',
                            850: '#1b5a3b',
                            900: '#113c27',
                            950: '#0a2719',
                        },
                        forest: {
                            50: '#f4f8f5',
                            100: '#e5efe8',
                            200: '#c7decb',
                            500: '#2e7d56',
                            800: '#144630',
                            900: '#0d3527',
                            950: '#08251b',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1a3325;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        /* Nav active underline indicator */
        .nav-link.active {
            color: #1e6642;
            font-weight: 700;
            position: relative;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 24px;
            height: 3px;
            background-color: #1e6642;
            border-radius: 9999px;
        }

        /* Decorative Leaf shapes */
        .leaf-bg-pattern {
            background-image: radial-gradient(#206f45 0.75px, transparent 0.75px);
            background-size: 24px 24px;
            opacity: 0.05;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f2;
        }
        ::-webkit-scrollbar-thumb {
            background: #9abfa7;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1e6642;
        }

        /* ===== VIEW TRANSITIONS & SMOOTH PAGE NAVIGATION ===== */
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root) {
            animation: 140ms cubic-bezier(0.4, 0, 1, 1) both fade-out;
        }
        ::view-transition-new(root) {
            animation: 200ms cubic-bezier(0, 0, 0.2, 1) both fade-in;
        }
        @keyframes fade-out {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Top Progress Bar Indicator */
        #page-progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #10b981, #22c55e, #86efac);
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.7);
            z-index: 999999;
            pointer-events: none;
            opacity: 0;
            transition: width 0.22s ease-out, opacity 0.22s ease;
        }

        /* Smooth page fade-in fallback (tanpa transform agar modal fixed tetap terpusat di viewport) */
        .page-transition {
            animation: pageFadeSlide 0.2s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }
        @keyframes pageFadeSlide {
            from {
                opacity: 0.85;
            }
            to {
                opacity: 1;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation: none !important;
            }
            .page-transition {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased text-gray-800" data-motion="public">

    <!-- Top Loading Progress Bar -->
    <div id="page-progress-bar"></div>

    <!-- Toast Notification (Success / Info) -->
    @if(session('success'))
    <div id="flash-alert" class="fixed top-20 right-5 z-[9999] bg-[#1e6642] text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3.5 border border-emerald-400/30 transition-all duration-300 transform translate-y-0 opacity-100 max-w-md">
        <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-check text-white text-sm"></i>
        </div>
        <div class="flex-1 pr-2">
            <p class="font-medium text-sm leading-snug">{{ session('success') }}</p>
        </div>
        <button type="button" onclick="dismissFlashAlert()" class="text-white/70 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors" title="Tutup">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>
    <script>
        function dismissFlashAlert() {
            var el = document.getElementById('flash-alert');
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                setTimeout(function() { el.remove(); }, 300);
            }
        }
        setTimeout(dismissFlashAlert, 4000);
    </script>
    @endif

    <!-- ================= NAVBAR ================= -->
    <header class="bg-white/95 backdrop-blur-sm sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group flex-shrink-0">
                    <div class="w-9 h-9 rounded-full overflow-hidden flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="KambingKu Logo" class="w-full h-full object-cover">
                    </div>
                    <span class="text-xl font-bold tracking-tight text-[#113523] group-hover:text-emerald-700 transition-colors">
                        KambingKu
                    </span>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : 'text-gray-600 hover:text-[#1e6642]' }} transition-colors">
                        Beranda
                    </a>
                    <a href="{{ route('tentang') }}"
                       class="nav-link {{ request()->routeIs('tentang') ? 'active' : 'text-gray-600 hover:text-[#1e6642]' }} transition-colors">
                        Tentang Kami
                    </a>
                    <a href="{{ route('layanan') }}"
                       class="nav-link {{ request()->routeIs('layanan') ? 'active' : 'text-gray-600 hover:text-[#1e6642]' }} transition-colors">
                        Layanan
                    </a>
                    <a href="{{ route('panduan') }}"
                       class="nav-link {{ request()->routeIs('panduan') ? 'active' : 'text-gray-600 hover:text-[#1e6642]' }} transition-colors">
                        Panduan
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="nav-link {{ request()->routeIs('kontak') ? 'active' : 'text-gray-600 hover:text-[#1e6642]' }} transition-colors">
                        Kontak
                    </a>
                </nav>

                <!-- Auth Buttons (Desktop) -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-[#0f3b2c] hover:bg-[#165034] shadow-sm flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-shield-halved text-emerald-400 text-xs"></i>
                                Panel Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-[#1e6642] hover:bg-[#165034] shadow-sm flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-gauge-high text-emerald-300 text-xs"></i>
                                Dashboard Saya
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold text-gray-500 hover:text-red-600 hover:bg-red-50 border border-gray-200 hover:border-red-200 transition-all">
                                <i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" onclick="if(document.getElementById('loginModal')){openModal('loginModal');return false;}"
                           class="px-5 py-2 rounded-lg text-sm font-semibold text-[#1e6642] border border-[#1e6642] hover:bg-emerald-50 transition-all">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" onclick="if(document.getElementById('registerModal')){openModal('registerModal');return false;}"
                           class="px-5 py-2 rounded-lg text-sm font-semibold text-white bg-[#1e6642] hover:bg-[#165034] shadow-sm transition-all">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger -->
                <button type="button" onclick="toggleMobileMenu()" class="flex md:hidden items-center justify-center w-9 h-9 rounded-lg text-gray-600 hover:text-[#1e6642] hover:bg-emerald-50 transition-all">
                    <i id="menuIcon" class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>

            <!-- Mobile Dropdown -->
            <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 py-3 space-y-1">
                <a href="{{ route('home') }}"    class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('home')    ? 'bg-emerald-50 text-[#1e6642] font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Beranda</a>
                <a href="{{ route('tentang') }}" class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('tentang') ? 'bg-emerald-50 text-[#1e6642] font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Tentang Kami</a>
                <a href="{{ route('layanan') }}" class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('layanan') ? 'bg-emerald-50 text-[#1e6642] font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Layanan</a>
                <a href="{{ route('panduan') }}" class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('panduan') ? 'bg-emerald-50 text-[#1e6642] font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Panduan</a>
                <a href="{{ route('kontak') }}"  class="block px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('kontak')  ? 'bg-emerald-50 text-[#1e6642] font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Kontak</a>
                <div class="pt-3 border-t border-gray-100 flex flex-col gap-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-bold text-white bg-[#0f3b2c]">Panel Admin</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-bold text-white bg-[#1e6642]">Dashboard Saya</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-center px-4 py-2.5 rounded-lg text-sm font-semibold text-red-600 bg-red-50 border border-red-100">Keluar dari Akun</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" onclick="if(document.getElementById('loginModal')){openModal('loginModal');toggleMobileMenu();return false;}" class="w-full text-center block px-4 py-2.5 rounded-lg text-sm font-semibold text-[#1e6642] border border-[#1e6642]/40">Masuk</a>
                        <a href="{{ route('register') }}" onclick="if(document.getElementById('registerModal')){openModal('registerModal');toggleMobileMenu();return false;}" class="w-full text-center block px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-[#1e6642]">Daftar Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-grow page-transition">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <!-- Matches Screenshot exactly with deep forest green background and 5 columns -->
    <footer class="bg-[#0b3223] text-gray-300 pt-16 pb-8 border-t border-emerald-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 pb-12 border-b border-emerald-900/60">
                
                <!-- Col 1: Logo, Description & Socials (Width: 4 cols) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden flex items-center justify-center bg-white/10 p-0.5">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="KambingKu Logo" class="w-full h-full object-cover">
                        </div>
                        <span class="text-2xl font-bold tracking-tight text-white">
                            KambingKu
                        </span>
                    </div>
                    <p class="text-sm text-gray-300/80 leading-relaxed pr-4">
                        KambingKu adalah sistem informasi pengelolaan peternakan kambing yang membantu peternak dalam mengelola data secara digital, mudah, dan efisien.
                    </p>
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="https://facebook.com" target="_blank" rel="noreferrer" aria-label="Facebook"
                           class="w-8 h-8 rounded-full border border-gray-400/40 hover:border-emerald-400 text-gray-300 hover:text-white hover:bg-emerald-800/40 flex items-center justify-center text-xs transition-colors">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noreferrer" aria-label="Instagram"
                           class="w-8 h-8 rounded-full border border-gray-400/40 hover:border-emerald-400 text-gray-300 hover:text-white hover:bg-emerald-800/40 flex items-center justify-center text-xs transition-colors">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/6289606925384" target="_blank" rel="noreferrer" aria-label="WhatsApp"
                           class="w-8 h-8 rounded-full border border-gray-400/40 hover:border-emerald-400 text-gray-300 hover:text-white hover:bg-emerald-800/40 flex items-center justify-center text-xs transition-colors">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noreferrer" aria-label="YouTube"
                           class="w-8 h-8 rounded-full border border-gray-400/40 hover:border-emerald-400 text-gray-300 hover:text-white hover:bg-emerald-800/40 flex items-center justify-center text-xs transition-colors">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Navigasi (Width: 2 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-white font-semibold text-base mb-4 tracking-wide">Navigasi</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-emerald-400 font-semibold' : 'text-gray-300/80 hover:text-white' }} transition-colors">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'text-emerald-400 font-semibold' : 'text-gray-300/80 hover:text-white' }} transition-colors">
                                Tentang Kami
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'text-emerald-400 font-semibold' : 'text-gray-300/80 hover:text-white' }} transition-colors">
                                Layanan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('panduan') }}" class="{{ request()->routeIs('panduan') ? 'text-emerald-400 font-semibold' : 'text-gray-300/80 hover:text-white' }} transition-colors">
                                Cara Kerja
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'text-emerald-400 font-semibold' : 'text-gray-300/80 hover:text-white' }} transition-colors">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Kami (Width: 2.5 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-white font-semibold text-base mb-4 tracking-wide">Layanan Kami</h3>
                    <ul class="space-y-2.5 text-sm text-gray-300/80">
                        <li><a href="{{ route('layanan') }}#data-kambing" class="hover:text-white transition-colors">Pengelolaan Data Kambing</a></li>
                        <li><a href="{{ route('layanan') }}#monitoring-kesehatan" class="hover:text-white transition-colors">Monitoring Kesehatan</a></li>
                        <li><a href="{{ route('layanan') }}#manajemen-pakan" class="hover:text-white transition-colors">Manajemen Pakan</a></li>
                        <li><a href="{{ route('layanan') }}#riwayat-perawatan" class="hover:text-white transition-colors">Riwayat Perawatan</a></li>
                        <li><a href="{{ route('layanan') }}#penjualan-kambing" class="hover:text-white transition-colors">Penjualan Kambing</a></li>
                    </ul>
                </div>

                <!-- Col 4: Bantuan (Width: 1.5 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-white font-semibold text-base mb-4 tracking-wide">Bantuan</h3>
                    <ul class="space-y-2.5 text-sm text-gray-300/80">
                        <li><a href="{{ route('panduan') }}" class="hover:text-white transition-colors">Panduan Penggunaan</a></li>
                        <li><a href="{{ route('panduan') }}#faq" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="{{ route('tentang') }}#privasi" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('tentang') }}#syarat" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                <!-- Col 5: Kontak Kami (Width: 2.5 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-white font-semibold text-base mb-4 tracking-wide">Kontak Kami</h3>
                    <ul class="space-y-3 text-sm text-gray-300/80">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-emerald-400 mt-1 shrink-0"></i>
                            <span>Jl. Pramuka, Bengkalis, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-emerald-400 shrink-0"></i>
                            <a href="tel:+6289606925384" class="hover:text-white transition-colors">+62 896 0692 5384</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-emerald-400 shrink-0"></i>
                            <a href="mailto:infokambingku@gmail.com" class="hover:text-white transition-colors">infokambingku@gmail.com</a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 text-center text-xs text-gray-400/80">
                <p>&copy; 2026 KambingKu. Sistem Informasi Peternakan Kambing.</p>
            </div>
        </div>
    </footer>

    <!-- ================= FLOATING WHATSAPP BUTTON ================= -->
    <a href="https://wa.me/6289606925384?text=Halo%20Admin%20KambingKu,%20saya%20tertarik%20dengan%20sistem%20manajemen%20peternakan%20kambing." 
       target="_blank" 
       rel="noreferrer"
       class="fixed bottom-6 right-6 z-40 bg-emerald-500 hover:bg-emerald-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:shadow-2xl hover:scale-110 transition-all duration-300 group"
       title="Hubungi Kami via WhatsApp">
        <i class="fa-brands fa-whatsapp text-3xl"></i>
        <span class="absolute right-16 bg-gray-900 text-white text-xs px-3 py-1.5 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-md">
            Konsultasi WhatsApp Gratis
        </span>
    </a>

    <!-- ================= MODAL: MASUK (LOGIN) ================= -->
    <div id="loginModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-md w-full m-auto p-6 sm:p-8 shadow-2xl relative transform transition-all animate-in fade-in max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('loginModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <div class="text-center mb-6">
                <div class="w-12 h-12 mx-auto mb-3 bg-emerald-50 rounded-2xl p-2 border border-emerald-100 flex items-center justify-center shadow-2xs">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <h3 class="text-2xl font-bold text-[#113523]">Masuk ke KambingKu</h3>
                <p class="text-xs text-gray-500 mt-1">Kelola data peternakan kambing Anda sekarang</p>
            </div>

            {{-- Success Alert (misal setelah reset password berhasil) --}}
            @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-emerald-600 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-emerald-900">Berhasil</h4>
                    <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            {{-- Error Banner Alert --}}
            @if($errors->any() && (!old('_modal') || old('_modal') === 'login'))
            <div id="modalAuthErrorAlert" class="mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div id="modalAuthErrorIcon" class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 id="modalAuthErrorHeading" class="text-xs font-bold text-red-800">
                        {{ session('throttle_seconds') ? 'Percobaan Login Terbatas' : 'Gagal masuk' }}
                    </h4>
                    <p id="modalAuthErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">
                        @if($errors->has('auth_failed'))
                            {{ $errors->first('auth_failed') }}
                        @elseif($errors->has('email') || $errors->has('password'))
                            Email/username atau password yang Anda masukkan salah.
                        @else
                            {{ $errors->first() }}
                        @endif
                    </p>
                </div>
            </div>
            @endif

            {{-- Client-side error banner for modal --}}
            <div id="modalClientErrorBanner" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Gagal masuk</h4>
                    <p id="modalClientErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">
                        Email/username atau password yang Anda masukkan salah.
                    </p>
                </div>
            </div>

            <form id="modalLoginForm" action="{{ route('login.post') }}" method="POST" class="space-y-3.5">
                @csrf
                <input type="hidden" name="_modal" value="login">
                <div>
                    <label for="modal_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" id="modal_email" name="email" required value="{{ old('email') }}" placeholder="Masukkan email atau username" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->any() ? 'border-red-400 bg-red-50/15 focus:border-red-500 focus:ring-red-100 ring-1 ring-red-400/40' : 'border-slate-200 focus:border-[#1e6642] focus:ring-emerald-100' }} focus:ring-2 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                    </div>
                </div>

                <div>
                    <label for="modal_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="modal_password" name="password" required placeholder="Masukkan password" 
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border {{ $errors->any() ? 'border-red-400 bg-red-50/15 focus:border-red-500 focus:ring-red-100 ring-1 ring-red-400/40' : 'border-slate-200 focus:border-[#1e6642] focus:ring-emerald-100' }} focus:ring-2 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility('modal_password', 'eyeIconModal')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="eyeIconModal" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="flex items-center text-slate-700 cursor-pointer select-none">
                        <input id="remember-me" name="remember" type="checkbox" checked class="w-4 h-4 text-[#1e6642] focus:ring-emerald-500 rounded border-slate-300">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" onclick="switchToForgotPassword(event)" class="text-emerald-700 hover:text-emerald-800 font-semibold transition-colors">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" id="modalLoginSubmitBtn" class="w-full py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="modalLoginSubmitBtnText">Masuk</span>
                    <i id="modalLoginSubmitBtnIcon" class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </form>

            {{-- Divider --}}
            <div class="relative my-4 text-center">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <span class="relative bg-white px-3 text-xs text-slate-400 font-medium">atau masuk dengan</span>
            </div>

            {{-- Social Login Buttons --}}
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('auth.google') }}" onclick="openOAuthPopup(this.href); return false;"
                   class="flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.17 0 9.99 0 12s.45 3.83 1.25 5.42l4.03-3.15z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                    </svg>
                    <span>Google</span>
                </a>
                <a href="{{ route('auth.facebook') }}" onclick="openOAuthPopup(this.href); return false;"
                   class="flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4 text-[#1877F2] fill-current shrink-0" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span>Facebook</span>
                </a>
            </div>

            <div class="text-center text-xs text-gray-500 pt-3 border-t border-gray-100 mt-4">
                Belum punya akun? <a href="{{ route('register') }}" onclick="switchToRegister(event)" class="text-emerald-700 font-bold hover:underline">Daftar di sini</a>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: DAFTAR (REGISTER) ================= -->
    <div id="registerModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div id="registerModalCard" class="bg-white rounded-3xl max-w-lg w-full m-auto p-6 sm:p-8 shadow-2xl relative transform transition-all max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('registerModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <!-- TAHAP 1: FORM DATA DIRI (TANPA PASSWORD) -->
            <div id="cardRegisterStep1">
                <div class="text-center mb-5">
                    <div class="w-12 h-12 mx-auto mb-2.5 bg-emerald-50 rounded-2xl p-2 border border-emerald-100 flex items-center justify-center shadow-2xs">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-2xl font-bold text-[#113523]">Daftar Akun Peternak</h3>
                    <p class="text-xs text-gray-500 mt-1">Gabung bersama 500+ peternak modern di Indonesia</p>
                </div>

                {{-- Alert Error Step 1 --}}
                <div id="regStep1ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                    <div class="text-red-500 mt-0.5 text-sm shrink-0">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xs font-bold text-red-800">Pendaftaran Gagal</h4>
                        <p id="regStep1ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                    </div>
                </div>

                <form id="formRegisterStep1" action="{{ route('register.otp.send') }}" method="POST" onsubmit="handleRegisterSendOtp(event)" class="space-y-3">
                    @csrf
                    <input type="hidden" name="_modal" value="register">

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="modal_reg_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" id="modal_reg_name" name="name" required value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" 
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="modal_reg_email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" id="modal_reg_email" name="email" required value="{{ old('email') }}" placeholder="nama@gmail.com" 
                                       class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                            </div>
                        </div>
                        <div>
                            <label for="modal_reg_no_hp" class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <input type="tel" id="modal_reg_no_hp" name="no_hp" required value="{{ old('no_hp') }}" placeholder="081234567890" 
                                       class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="modal_reg_alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lokasi Kandang <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <input type="text" id="modal_reg_alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Kecamatan, Kabupaten / Kota" 
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitRegStep1" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                        <span id="btnSubmitRegStep1Text">Lanjutkan & Kirim OTP</span>
                        <i id="btnSubmitRegStep1Icon" class="fa-solid fa-paper-plane text-xs"></i>
                        <i id="btnSubmitRegStep1Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-4 text-center">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <span class="relative bg-white px-3 text-xs text-slate-400 font-medium">atau daftar dengan</span>
                </div>

                {{-- Social Register Buttons --}}
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('auth.google') }}" onclick="openOAuthPopup(this.href); return false;"
                       class="flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.17 0 9.99 0 12s.45 3.83 1.25 5.42l4.03-3.15z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                        </svg>
                        <span>Google</span>
                    </a>
                    <a href="{{ route('auth.facebook') }}" onclick="openOAuthPopup(this.href); return false;"
                       class="flex items-center justify-center gap-2 py-2 px-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 text-[#1877F2] fill-current shrink-0" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span>Facebook</span>
                    </a>
                </div>

                <div class="text-center text-xs text-gray-500 pt-3 border-t border-gray-100 mt-4">
                    Sudah memiliki akun? <a href="{{ route('login') }}" onclick="switchToLogin(event)" class="text-emerald-700 font-bold hover:underline">Masuk di sini</a>
                </div>
            </div>

            <!-- TAHAP 2: MASUKKAN KODE OTP REGISTRASI (CARD 2) -->
            <div id="cardRegisterStep2" class="hidden">
                <div class="text-center mb-5">
                    <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                        <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                        </div>
                        <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                    </div>
                    <h3 class="text-2xl font-bold text-[#113523]">Masukkan Kode OTP</h3>
                    <p class="text-xs text-gray-500 mt-1">Kami telah mengirimkan kode OTP ke email Anda</p>
                    <p class="text-xs font-bold text-slate-800 mt-0.5 break-all" id="regOtpDisplayEmail">nama@email.com</p>
                </div>

                {{-- Alert Error Step 2 --}}
                <div id="regStep2ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                    <div class="text-red-500 mt-0.5 text-sm shrink-0">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xs font-bold text-red-800">Verifikasi Gagal</h4>
                        <p id="regStep2ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                    </div>
                </div>

                <form id="formRegisterStep2" action="{{ route('register.otp.verify') }}" method="POST" onsubmit="handleRegisterVerifyOtp(event)" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="register">
                    <input type="hidden" id="reg_otp_email_hidden" name="email" value="{{ old('email', session('reg_email', session('reg_draft_email'))) }}">
                    <input type="hidden" id="reg_otp_code_hidden" name="otp" value="">

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Kode OTP</label>
                        <div class="grid grid-cols-6 gap-2 sm:gap-2.5" id="regOtpBoxContainer">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="0" autocomplete="off">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="1" autocomplete="off">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="2" autocomplete="off">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="3" autocomplete="off">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="4" autocomplete="off">
                            <input type="text" maxlength="1" inputmode="numeric" class="reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="5" autocomplete="off">
                        </div>
                    </div>

                    {{-- Timer Countdown --}}
                    <div class="flex items-center justify-center gap-1.5 text-xs text-[#1e6642] font-semibold my-2">
                        <i class="fa-regular fa-clock text-sm"></i>
                        <span>Kode OTP akan kadaluarsa dalam <span id="regOtpTimerDisplay" class="font-bold">02:59</span></span>
                    </div>

                    <button type="submit" id="btnSubmitRegStep2" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                        <span id="btnSubmitRegStep2Text">Verifikasi</span>
                        <i id="btnSubmitRegStep2Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                    </button>
                </form>

                {{-- Resend Footer & Back Link --}}
                <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4 space-y-2">
                    <div>
                        Tidak menerima kode? 
                        <button type="button" onclick="handleRegisterResendOtp()" id="btnRegResendOtpText" class="text-emerald-700 font-bold hover:underline cursor-pointer ml-1">
                            Kirim ulang kode
                        </button>
                    </div>
                    <div>
                        <button type="button" onclick="switchRegisterStep(1)" class="text-slate-500 hover:text-slate-800 hover:underline cursor-pointer inline-flex items-center gap-1 text-[11px]">
                            <i class="fa-solid fa-arrow-left text-[10px]"></i> Ubah data diri / email
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAHAP 3: BUAT SANDI BARU & SELESAIKAN PENDAFTARAN (CARD 3) -->
            <div id="cardRegisterStep3" class="hidden">
                <div class="text-center mb-5">
                    <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                        <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                        </div>
                        <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                    </div>
                    <h3 class="text-2xl font-bold text-[#113523]">Buat Sandi Baru</h3>
                    <p class="text-xs text-gray-500 mt-1">Tentukan sandi baru Anda untuk melanjutkan akun</p>
                </div>

                {{-- Alert Error Step 3 --}}
                <div id="regStep3ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                    <div class="text-red-500 mt-0.5 text-sm shrink-0">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xs font-bold text-red-800">Pendaftaran Gagal</h4>
                        <p id="regStep3ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                    </div>
                </div>

                <form id="formRegisterStep3" action="{{ route('register.post') }}" method="POST" onsubmit="handleRegisterSubmit(event)" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="register">
                    <input type="hidden" id="reg_final_email" name="email" value="{{ old('email', session('reg_email', session('reg_draft_email'))) }}">
                    <input type="hidden" id="reg_final_otp" name="otp" value="{{ old('otp', session('verified_otp')) }}">

                    {{-- Sandi Baru --}}
                    <div>
                        <label for="modal_reg_final_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Sandi Baru</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" id="modal_reg_final_password" name="password" required minlength="8" placeholder="Masukkan sandi baru"
                                   oninput="checkRegPasswordStrength(this.value)"
                                   class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                            <button type="button" onclick="togglePasswordVisibility('modal_reg_final_password', 'eyeIconModalRegFinal1')" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                                <i id="eyeIconModalRegFinal1" class="fa-solid fa-eye-slash text-sm"></i>
                            </button>
                        </div>

                        {{-- 4-Bar Password Strength Indicator --}}
                        <div class="mt-2.5 space-y-1.5">
                            <div class="grid grid-cols-4 gap-1.5" id="regPasswordStrengthBars">
                                <div id="regBarStrength1" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="regBarStrength2" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="regBarStrength3" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="regBarStrength4" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                            </div>
                            <p class="text-[11px] text-gray-400">Minimal 8 karakter, kombinasi huruf dan angka</p>
                        </div>
                    </div>

                    {{-- Konfirmasi Sandi Baru --}}
                    <div>
                        <label for="modal_reg_final_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-shield-halved"></i>
                            </span>
                            <input type="password" id="modal_reg_final_password_confirmation" name="password_confirmation" required minlength="8" placeholder="Konfirmasi sandi baru"
                                   class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                            <button type="button" onclick="togglePasswordVisibility('modal_reg_final_password_confirmation', 'eyeIconModalRegFinal2')" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                                <i id="eyeIconModalRegFinal2" class="fa-solid fa-eye-slash text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitRegStep3" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                        <span id="btnSubmitRegStep3Text">Simpan Sandi Baru & Buat Akun</span>
                        <i id="btnSubmitRegStep3Icon" class="fa-solid fa-user-check text-xs"></i>
                        <i id="btnSubmitRegStep3Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                    </button>
                </form>

                <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4">
                    Sudah memiliki akun? <a href="{{ route('login') }}" onclick="switchToLogin(event)" class="text-emerald-700 font-bold hover:underline">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: LUPA PASSWORD (CARD 1) ================= -->
    <div id="forgotPasswordModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-md w-full m-auto p-6 sm:p-8 shadow-2xl relative transform transition-all animate-in fade-in max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('forgotPasswordModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <div class="text-center mb-6">
                <div class="w-12 h-12 mx-auto mb-3 bg-emerald-50 rounded-2xl p-2 border border-emerald-100 flex items-center justify-center shadow-2xs">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <h3 class="text-2xl font-bold text-[#113523]">Lupa Kata Sandi?</h3>
                <p class="text-xs text-gray-500 mt-1">Masukkan email terdaftar untuk menerima kode OTP 6 digit</p>
            </div>

            {{-- Error Banner Alert --}}
            <div id="forgotPasswordErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Permintaan Gagal</h4>
                    <p id="forgotPasswordErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="forgotPasswordForm" action="{{ route('password.email') }}" method="POST" onsubmit="handleSendOtpSubmit(event)" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="forgot_password">

                <div>
                    <label for="modal_forgot_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Terdaftar</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" id="modal_forgot_email" name="email" required value="{{ old('email') }}" placeholder="nama@email.com" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                    </div>
                </div>

                <button type="submit" id="btnSubmitForgot" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="btnSubmitForgotText">Kirim Kode OTP</span>
                    <i id="btnSubmitForgotIcon" class="fa-solid fa-paper-plane text-xs"></i>
                    <i id="btnSubmitForgotSpinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-5 space-y-2">
                <div>
                    Ingat kata sandi Anda? <a href="{{ route('login') }}" onclick="switchToLogin(event)" class="text-emerald-700 font-bold hover:underline">Masuk di sini</a>
                </div>
                <div class="flex items-center justify-between text-[11px] text-gray-400 pt-1">
                    <a href="{{ route('register') }}" onclick="switchToRegister(event)" class="text-emerald-700 hover:underline">Daftar akun baru</a>
                    <a href="#" onclick="switchToOtpVerify(event)" class="text-emerald-700 hover:underline">Sudah punya kode OTP?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: MASUKKAN KODE OTP (CARD 2) ================= -->
    <div id="otpVerifyModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-md w-full m-auto p-6 sm:p-8 shadow-2xl relative transform transition-all animate-in fade-in max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('otpVerifyModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            
            {{-- Header Badge dengan Ikon Kunci Hijau & Sparkle --}}
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h3 class="text-2xl font-bold text-[#113523]">Masukkan Kode OTP</h3>
                <p class="text-xs text-gray-500 mt-1">Kami telah mengirimkan kode OTP ke email Anda</p>
                <p class="text-xs font-bold text-slate-800 mt-0.5 break-all" id="otpDisplayEmail">nama@email.com</p>
            </div>

            {{-- Error Banner Alert --}}
            <div id="otpVerifyErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Verifikasi Gagal</h4>
                    <p id="otpVerifyErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">Kode OTP yang Anda masukkan salah.</p>
                </div>
            </div>

            <form id="otpVerifyForm" action="{{ route('password.otp.verify') }}" method="POST" onsubmit="handleVerifyOtpSubmit(event)" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="verify_otp">
                <input type="hidden" id="otp_target_email" name="email" value="{{ old('email', session('reset_email', session('otp_reset_email'))) }}">
                <input type="hidden" id="otp_full_code" name="otp" value="">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Kode OTP</label>
                    <div class="grid grid-cols-6 gap-2 sm:gap-2.5" id="otpBoxContainer">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="0" autofocus autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="1" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="2" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="3" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="4" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="5" autocomplete="off">
                    </div>
                </div>

                {{-- Timer Countdown --}}
                <div class="flex items-center justify-center gap-1.5 text-xs text-[#1e6642] font-semibold my-2">
                    <i class="fa-regular fa-clock text-sm"></i>
                    <span>Kode OTP akan kadaluarsa dalam <span id="otpTimerDisplay" class="font-bold">02:59</span></span>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="btnSubmitOtpVerify" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="btnSubmitOtpVerifyText">Verifikasi</span>
                    <i id="btnSubmitOtpVerifySpinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            {{-- Resend Footer --}}
            <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4">
                Tidak menerima kode? 
                <button type="button" onclick="handleResendOtp()" id="btnResendOtpText" class="text-emerald-700 font-bold hover:underline cursor-pointer ml-1">
                    Kirim ulang kode
                </button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: BUAT SANDI BARU (CARD 3) ================= -->
    <div id="newPasswordModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-md w-full m-auto p-6 sm:p-8 shadow-2xl relative transform transition-all animate-in fade-in max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('newPasswordModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            
            {{-- Header Badge dengan Ikon Kunci Hijau & Sparkle --}}
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h3 class="text-2xl font-bold text-[#113523]">Buat Sandi Baru</h3>
                <p class="text-xs text-gray-500 mt-1">Masukkan sandi baru Anda untuk melanjutkan akun</p>
            </div>

            {{-- Error Alert --}}
            <div id="newPasswordErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Gagal Menyimpan Sandi</h4>
                    <p id="newPasswordErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="newPasswordForm" action="{{ route('password.update') }}" method="POST" onsubmit="handleNewPasswordSubmit(event)" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="new_password">
                <input type="hidden" id="new_password_target_email" name="email" value="{{ old('email', session('reset_email', session('otp_reset_email'))) }}">
                <input type="hidden" id="new_password_otp" name="otp" value="{{ old('otp', session('verified_otp')) }}">

                {{-- Sandi Baru --}}
                <div>
                    <label for="input_new_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="input_new_password" name="password" required minlength="8" placeholder="Masukkan sandi baru"
                               oninput="checkPasswordStrength(this.value)"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility('input_new_password', 'eyeIconNewPwd')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="eyeIconNewPwd" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>

                    {{-- 4-Bar Password Strength Indicator --}}
                    <div class="grid grid-cols-4 gap-1.5 mt-2.5 mb-1.5">
                        <div id="barStrength1" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="barStrength2" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="barStrength3" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="barStrength4" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                    </div>
                    <p class="text-[11px] text-slate-500">Minimal 8 karakter, kombinasi huruf dan angka</p>
                </div>

                {{-- Konfirmasi Sandi Baru --}}
                <div>
                    <label for="input_new_password_confirm" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="input_new_password_confirm" name="password_confirmation" required minlength="8" placeholder="Konfirmasi sandi baru"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility('input_new_password_confirm', 'eyeIconNewPwdConfirm')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="eyeIconNewPwdConfirm" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="btnSubmitNewPassword" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span id="btnSubmitNewPasswordText">Simpan Sandi Baru</span>
                    <i id="btnSubmitNewPasswordSpinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Fallback container for test compatibility --}}
    <div id="resetPasswordModal" class="hidden"></div>

    @php
        $autoOpenModal = '';
        $autoRegStep = 1;
        if (session('open_login_modal')) {
            $autoOpenModal = 'loginModal';
        } elseif (session('open_reg_otp_modal')) {
            $autoOpenModal = 'registerModal';
            $autoRegStep = 2;
        } elseif (session('open_reg_password_modal')) {
            $autoOpenModal = 'registerModal';
            $autoRegStep = 3;
        } elseif (session('open_new_password_modal')) {
            $autoOpenModal = 'newPasswordModal';
        } elseif (session('open_otp_verify_modal') || (old('_modal') === 'verify_otp' && $errors->any())) {
            $autoOpenModal = 'otpVerifyModal';
        } elseif (session('open_reset_modal') || (old('_modal') === 'reset_password' && $errors->any())) {
            $autoOpenModal = 'otpVerifyModal';
        } elseif (session('status') && old('_modal') === 'forgot_password') {
            $autoOpenModal = 'otpVerifyModal';
        } elseif ($errors->any()) {
            if (old('_modal') === 'forgot_password') {
                $autoOpenModal = 'forgotPasswordModal';
            } elseif (old('_modal') === 'verify_otp') {
                $autoOpenModal = 'otpVerifyModal';
            } elseif (old('_modal') === 'new_password') {
                $autoOpenModal = 'newPasswordModal';
            } elseif (old('_modal') === 'register' || $errors->has('name') || $errors->has('no_hp')) {
                $autoOpenModal = 'registerModal';
                $autoRegStep = 1;
            } elseif (!request()->routeIs('login') && !request()->routeIs('register') && !request()->routeIs('password.request') && !request()->routeIs('password.reset')) {
                $autoOpenModal = 'loginModal';
            }
        }
    @endphp
    @if($autoOpenModal)
        <div id="auto-open-modal-trigger" data-target="{{ $autoOpenModal }}" data-step="{{ $autoRegStep }}" class="hidden" style="display:none;"></div>
    @endif

    <!-- Interactive Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        function openModal(id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function closeAllAuthModals() {
            ['loginModal', 'registerModal', 'forgotPasswordModal', 'otpVerifyModal', 'newPasswordModal', 'resetPasswordModal'].forEach(function(mId) {
                var el = document.getElementById(mId);
                if (el) el.classList.add('hidden');
            });
            document.body.style.overflow = 'auto';
        }

        function switchToRegister(e) {
            if (e) e.preventDefault();
            closeAllAuthModals();
            openModal('registerModal');
            switchRegisterStep(1);
        }

        function switchToLogin(e) {
            if (e) e.preventDefault();
            closeAllAuthModals();
            openModal('loginModal');
        }

        function switchToForgotPassword(e) {
            if (e) e.preventDefault();
            closeAllAuthModals();
            openModal('forgotPasswordModal');
        }

        function switchToOtpVerify(e, email) {
            if (e) e.preventDefault();
            closeAllAuthModals();
            var targetEmail = email || document.getElementById('modal_forgot_email')?.value || '{{ session("reset_email", session("otp_reset_email")) }}';
            if (targetEmail) {
                var displayEl = document.getElementById('otpDisplayEmail');
                if (displayEl) displayEl.textContent = targetEmail;
                var targetEmailInput = document.getElementById('otp_target_email');
                if (targetEmailInput) targetEmailInput.value = targetEmail;
            }
            openModal('otpVerifyModal');
            startOtpCountdownTimer(179); // 02:59
            focusFirstOtpBox();
        }

        function switchToNewPassword(e, email, otp) {
            if (e) e.preventDefault();
            closeAllAuthModals();
            if (email) {
                var emailInput = document.getElementById('new_password_target_email');
                if (emailInput) emailInput.value = email;
            }
            if (otp) {
                var otpInput = document.getElementById('new_password_otp');
                if (otpInput) otpInput.value = otp;
            }
            openModal('newPasswordModal');
        }

        function switchToResetPassword(e, email) {
            switchToOtpVerify(e, email);
        }

        // ================= OTP TIMER LOGIC =================
        var otpTimerInterval = null;
        function startOtpCountdownTimer(durationSeconds) {
            if (otpTimerInterval) clearInterval(otpTimerInterval);
            var timerDisplay = document.getElementById('otpTimerDisplay');
            if (!timerDisplay) return;

            var remaining = durationSeconds || 179;
            function updateDisplay() {
                var m = Math.floor(remaining / 60);
                var s = remaining % 60;
                var mStr = m < 10 ? '0' + m : m;
                var sStr = s < 10 ? '0' + s : s;
                timerDisplay.textContent = mStr + ':' + sStr;

                if (remaining <= 0) {
                    clearInterval(otpTimerInterval);
                    timerDisplay.textContent = '00:00 (Kedaluwarsa)';
                }
                remaining--;
            }
            updateDisplay();
            otpTimerInterval = setInterval(updateDisplay, 1000);
        }

        // ================= OTP 6-BOX INTERACTION =================
        function initOtpBoxes() {
            var container = document.getElementById('otpBoxContainer');
            if (!container) return;
            var boxes = container.querySelectorAll('.otp-box-digit');

            boxes.forEach(function(box, index) {
                box.addEventListener('input', function(e) {
                    var val = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = val ? val.charAt(val.length - 1) : '';

                    updateFullOtpCode();

                    if (val && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        boxes[index - 1].focus();
                    } else if (e.key === 'ArrowLeft' && index > 0) {
                        boxes[index - 1].focus();
                    } else if (e.key === 'ArrowRight' && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('paste', function(e) {
                    e.preventDefault();
                    var pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    if (!pasteData) return;

                    for (var i = 0; i < boxes.length; i++) {
                        boxes[i].value = pasteData.charAt(i) || '';
                    }
                    updateFullOtpCode();
                    var focusIdx = Math.min(pasteData.length, boxes.length - 1);
                    boxes[focusIdx].focus();
                });
            });
        }

        function updateFullOtpCode() {
            var container = document.getElementById('otpBoxContainer');
            if (!container) return;
            var boxes = container.querySelectorAll('.otp-box-digit');
            var full = '';
            boxes.forEach(function(b) { full += b.value || ''; });
            var codeInput = document.getElementById('otp_full_code');
            if (codeInput) codeInput.value = full;
        }

        function focusFirstOtpBox() {
            setTimeout(function() {
                var firstBox = document.querySelector('#otpBoxContainer .otp-box-digit');
                if (firstBox) firstBox.focus();
            }, 100);
        }

        // ================= AJAX / FETCH HANDLERS =================
        function handleSendOtpSubmit(e) {
            e.preventDefault();
            var form = document.getElementById('forgotPasswordForm');
            var email = document.getElementById('modal_forgot_email').value.trim();
            var btnText = document.getElementById('btnSubmitForgotText');
            var btnIcon = document.getElementById('btnSubmitForgotIcon');
            var btnSpinner = document.getElementById('btnSubmitForgotSpinner');
            var errorAlert = document.getElementById('forgotPasswordErrorAlert');
            var errorMsg = document.getElementById('forgotPasswordErrorMessage');

            if (!email) return;

            if (btnText) btnText.textContent = 'Mengirim...';
            if (btnIcon) btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("password.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email, _modal: 'forgot_password' })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Kirim Kode OTP';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    switchToOtpVerify(null, email);
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    if (errorMsg) errorMsg.textContent = result.data.message || (result.data.errors && result.data.errors.email ? result.data.errors.email[0] : 'Permintaan gagal.');
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Kirim Kode OTP';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');
                form.submit(); // Fallback ke submit normal
            });
        }

        function handleVerifyOtpSubmit(e) {
            if (e) e.preventDefault();
            updateFullOtpCode();
            var otp = document.getElementById('otp_full_code').value.trim();
            var emailInput = document.getElementById('otp_target_email');
            var email = (emailInput ? emailInput.value : '').trim() || (document.getElementById('modal_forgot_email') ? document.getElementById('modal_forgot_email').value.trim() : '');
            var btnText = document.getElementById('btnSubmitOtpVerifyText');
            var btnSpinner = document.getElementById('btnSubmitOtpVerifySpinner');
            var errorAlert = document.getElementById('otpVerifyErrorAlert');
            var errorMsg = document.getElementById('otpVerifyErrorMessage');

            if (otp.length !== 6) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Harap masukkan 6 digit kode OTP secara lengkap.';
                return;
            }

            if (btnText) btnText.textContent = 'Memverifikasi...';
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("password.otp.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email, otp: otp, _modal: 'verify_otp' })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Verifikasi';
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    switchToNewPassword(null, email, otp);
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    if (errorMsg) errorMsg.textContent = result.data.message || (result.data.errors && result.data.errors.otp ? result.data.errors.otp[0] : 'Kode OTP salah.');

                    // Otomatis kosongkan kotak OTP dan fokus ke kotak pertama
                    var container = document.getElementById('otpBoxContainer');
                    if (container) {
                        var boxes = container.querySelectorAll('.otp-box-digit');
                        boxes.forEach(function(b) { b.value = ''; });
                        updateFullOtpCode();
                        if (boxes.length > 0) boxes[0].focus();
                    }
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Verifikasi';
                if (btnSpinner) btnSpinner.classList.add('hidden');
                var form = document.getElementById('otpVerifyForm');
                if (form) form.submit(); // fallback
            });
        }

        function handleResendOtp() {
            var email = document.getElementById('otp_target_email')?.value || document.getElementById('modal_forgot_email')?.value;
            var resendBtn = document.getElementById('btnResendOtpText');
            if (!email) return;

            if (resendBtn) resendBtn.textContent = 'Mengirim ulang...';

            fetch('{{ route("password.email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email, _modal: 'forgot_password' })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
                startOtpCountdownTimer(179);
                // Clear boxes
                var container = document.getElementById('otpBoxContainer');
                if (container) {
                    container.querySelectorAll('.otp-box-digit').forEach(function(b) { b.value = ''; });
                    focusFirstOtpBox();
                }
                alert('Kode OTP baru telah berhasil dikirimkan ke email Anda!');
            })
            .catch(function(err) {
                if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
            });
        }

        // ================= PASSWORD STRENGTH EVALUATOR =================
        function checkPasswordStrength(val) {
            var b1 = document.getElementById('barStrength1');
            var b2 = document.getElementById('barStrength2');
            var b3 = document.getElementById('barStrength3');
            var b4 = document.getElementById('barStrength4');
            if (!b1 || !b2 || !b3 || !b4) return;

            var score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^a-zA-Z0-9]/.test(val) || val.length >= 10) score++;

            var bars = [b1, b2, b3, b4];
            bars.forEach(function(bar, idx) {
                bar.className = 'h-1.5 rounded-full transition-all duration-300';
                if (idx < score) {
                    if (score <= 1) {
                        bar.classList.add('bg-rose-500');
                    } else if (score === 2) {
                        bar.classList.add('bg-amber-500');
                    } else if (score === 3) {
                        bar.classList.add('bg-emerald-500');
                    } else {
                        bar.classList.add('bg-[#1e6642]');
                    }
                } else {
                    bar.classList.add('bg-slate-200');
                }
            });
        }

        function handleNewPasswordSubmit(e) {
            e.preventDefault();
            var form = document.getElementById('newPasswordForm');
            var email = document.getElementById('new_password_target_email').value.trim();
            var otp = document.getElementById('new_password_otp').value.trim();
            var password = document.getElementById('input_new_password').value;
            var confirmPassword = document.getElementById('input_new_password_confirm').value;
            var btnText = document.getElementById('btnSubmitNewPasswordText');
            var btnSpinner = document.getElementById('btnSubmitNewPasswordSpinner');
            var errorAlert = document.getElementById('newPasswordErrorAlert');
            var errorMsg = document.getElementById('newPasswordErrorMessage');

            if (password !== confirmPassword) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Konfirmasi kata sandi baru tidak cocok.';
                return;
            }

            if (password.length < 8) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Kata sandi minimal harus terdiri dari 8 karakter.';
                return;
            }

            if (btnText) btnText.textContent = 'Menyimpan...';
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("password.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: email,
                    otp: otp,
                    password: password,
                    password_confirmation: confirmPassword,
                    _modal: 'new_password'
                })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Simpan Sandi Baru';
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    closeAllAuthModals();
                    openModal('loginModal');
                    // Tampilkan notifikasi berhasil
                    var flashSuccess = document.createElement('div');
                    flashSuccess.className = 'mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-2.5 text-left animate-in fade-in';
                    flashSuccess.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i><div><h4 class="text-xs font-bold text-emerald-900">Kata Sandi Diperbarui!</h4><p class="text-xs text-emerald-700 mt-0.5">' + (result.data.message || 'Silakan masuk menggunakan kata sandi baru Anda.') + '</p></div>';
                    var loginHeader = document.querySelector('#loginModal .text-center');
                    if (loginHeader && loginHeader.parentNode) {
                        loginHeader.parentNode.insertBefore(flashSuccess, loginHeader.nextSibling);
                    }
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    var msg = result.data.message || 'Gagal menyimpan kata sandi.';
                    if (result.data.errors) {
                        var firstKey = Object.keys(result.data.errors)[0];
                        msg = result.data.errors[firstKey][0];
                    }
                    if (errorMsg) errorMsg.textContent = msg;
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Simpan Sandi Baru';
                if (btnSpinner) btnSpinner.classList.add('hidden');
                form.submit(); // fallback
            });
        }

        // ================= MULTI-STEP REGISTRATION LOGIC =================
        var regOtpTimerInterval = null;

        function switchRegisterStep(step) {
            var s1 = document.getElementById('cardRegisterStep1');
            var s2 = document.getElementById('cardRegisterStep2');
            var s3 = document.getElementById('cardRegisterStep3');
            if (!s1 || !s2 || !s3) return;

            s1.classList.add('hidden');
            s2.classList.add('hidden');
            s3.classList.add('hidden');

            if (step === 1) {
                s1.classList.remove('hidden');
            } else if (step === 2) {
                s2.classList.remove('hidden');
                startRegOtpCountdownTimer(179);
                setTimeout(focusFirstRegOtpBox, 100);
            } else if (step === 3) {
                s3.classList.remove('hidden');
                setTimeout(function() {
                    var p = document.getElementById('modal_reg_final_password');
                    if (p) p.focus();
                }, 100);
            }
        }

        function startRegOtpCountdownTimer(durationSeconds) {
            if (regOtpTimerInterval) clearInterval(regOtpTimerInterval);
            var timerDisplay = document.getElementById('regOtpTimerDisplay');
            if (!timerDisplay) return;

            var remaining = durationSeconds || 179;
            function updateDisplay() {
                var m = Math.floor(remaining / 60);
                var s = remaining % 60;
                var mStr = m < 10 ? '0' + m : m;
                var sStr = s < 10 ? '0' + s : s;
                timerDisplay.textContent = mStr + ':' + sStr;

                if (remaining <= 0) {
                    clearInterval(regOtpTimerInterval);
                    timerDisplay.textContent = '00:00 (Kedaluwarsa)';
                }
                remaining--;
            }
            updateDisplay();
            regOtpTimerInterval = setInterval(updateDisplay, 1000);
        }

        function initRegOtpBoxes() {
            var container = document.getElementById('regOtpBoxContainer');
            if (!container) return;
            var boxes = container.querySelectorAll('.reg-otp-box-digit');

            boxes.forEach(function(box, index) {
                box.addEventListener('input', function(e) {
                    var val = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = val ? val.charAt(val.length - 1) : '';

                    updateFullRegOtpCode();

                    if (val && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        boxes[index - 1].focus();
                    } else if (e.key === 'ArrowLeft' && index > 0) {
                        boxes[index - 1].focus();
                    } else if (e.key === 'ArrowRight' && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('paste', function(e) {
                    e.preventDefault();
                    var pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    if (!pasteData) return;

                    for (var i = 0; i < boxes.length; i++) {
                        boxes[i].value = pasteData.charAt(i) || '';
                    }
                    updateFullRegOtpCode();
                    var focusIdx = Math.min(pasteData.length, boxes.length - 1);
                    boxes[focusIdx].focus();
                });
            });
        }

        function updateFullRegOtpCode() {
            var container = document.getElementById('regOtpBoxContainer');
            if (!container) return;
            var boxes = container.querySelectorAll('.reg-otp-box-digit');
            var full = '';
            boxes.forEach(function(b) { full += b.value || ''; });
            var codeInput = document.getElementById('reg_otp_code_hidden');
            if (codeInput) codeInput.value = full;
        }

        function focusFirstRegOtpBox() {
            var firstBox = document.querySelector('#regOtpBoxContainer .reg-otp-box-digit');
            if (firstBox) firstBox.focus();
        }

        function checkRegPasswordStrength(val) {
            var b1 = document.getElementById('regBarStrength1');
            var b2 = document.getElementById('regBarStrength2');
            var b3 = document.getElementById('regBarStrength3');
            var b4 = document.getElementById('regBarStrength4');
            if (!b1 || !b2 || !b3 || !b4) return;

            var score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^a-zA-Z0-9]/.test(val) || val.length >= 10) score++;

            var bars = [b1, b2, b3, b4];
            bars.forEach(function(bar, idx) {
                bar.className = 'h-1.5 rounded-full transition-all duration-300';
                if (idx < score) {
                    if (score <= 1) {
                        bar.classList.add('bg-rose-500');
                    } else if (score === 2) {
                        bar.classList.add('bg-amber-500');
                    } else if (score === 3) {
                        bar.classList.add('bg-emerald-500');
                    } else {
                        bar.classList.add('bg-[#1e6642]');
                    }
                } else {
                    bar.classList.add('bg-slate-200');
                }
            });
        }

        function handleRegisterSendOtp(e) {
            e.preventDefault();
            var form = document.getElementById('formRegisterStep1');
            var name = document.getElementById('modal_reg_name').value.trim();
            var email = document.getElementById('modal_reg_email').value.trim();
            var noHp = document.getElementById('modal_reg_no_hp').value.trim();
            var alamat = document.getElementById('modal_reg_alamat').value.trim();

            var btnText = document.getElementById('btnSubmitRegStep1Text');
            var btnIcon = document.getElementById('btnSubmitRegStep1Icon');
            var btnSpinner = document.getElementById('btnSubmitRegStep1Spinner');
            var errorAlert = document.getElementById('regStep1ErrorAlert');
            var errorMsg = document.getElementById('regStep1ErrorMessage');

            if (!name || !email || !noHp) return;

            if (btnText) btnText.textContent = 'Mengirim OTP...';
            if (btnIcon) btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("register.otp.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    no_hp: noHp,
                    alamat: alamat,
                    _modal: 'register'
                })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Lanjutkan & Kirim OTP';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    var displayEmail = document.getElementById('regOtpDisplayEmail');
                    if (displayEmail) displayEmail.textContent = email;
                    var hiddenEmailOtp = document.getElementById('reg_otp_email_hidden');
                    if (hiddenEmailOtp) hiddenEmailOtp.value = email;
                    var hiddenEmailFinal = document.getElementById('reg_final_email');
                    if (hiddenEmailFinal) hiddenEmailFinal.value = email;

                    switchRegisterStep(2);
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    var msg = result.data.message || 'Pendaftaran belum berhasil.';
                    if (result.data.errors) {
                        var firstKey = Object.keys(result.data.errors)[0];
                        msg = result.data.errors[firstKey][0];
                    }
                    if (errorMsg) errorMsg.textContent = msg;
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Lanjutkan & Kirim OTP';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');
                form.submit();
            });
        }

        function handleRegisterVerifyOtp(e) {
            e.preventDefault();
            updateFullRegOtpCode();
            var otp = document.getElementById('reg_otp_code_hidden').value.trim();
            var emailInput = document.getElementById('reg_otp_email_hidden');
            var email = (emailInput ? emailInput.value : '').trim() || (document.getElementById('modal_reg_email') ? document.getElementById('modal_reg_email').value.trim() : '');
            var btnText = document.getElementById('btnSubmitRegStep2Text');
            var btnSpinner = document.getElementById('btnSubmitRegStep2Spinner');
            var errorAlert = document.getElementById('regStep2ErrorAlert');
            var errorMsg = document.getElementById('regStep2ErrorMessage');

            if (otp.length !== 6) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Harap masukkan 6 digit kode OTP secara lengkap.';
                return;
            }

            if (btnText) btnText.textContent = 'Memverifikasi...';
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("register.otp.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email, otp: otp, _modal: 'register' })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Verifikasi';
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    var hiddenFinalOtp = document.getElementById('reg_final_otp');
                    if (hiddenFinalOtp) hiddenFinalOtp.value = otp;
                    var hiddenFinalEmail = document.getElementById('reg_final_email');
                    if (hiddenFinalEmail) hiddenFinalEmail.value = email;

                    switchRegisterStep(3);
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    var msg = result.data.message || 'Kode OTP salah.';
                    if (result.data.errors && result.data.errors.otp) {
                        msg = result.data.errors.otp[0];
                    }
                    if (errorMsg) errorMsg.textContent = msg;

                    // Otomatis kosongkan kotak OTP dan fokus ke kotak pertama
                    var container = document.getElementById('regOtpBoxContainer');
                    if (container) {
                        var boxes = container.querySelectorAll('.reg-otp-box-digit');
                        boxes.forEach(function(b) { b.value = ''; });
                        updateFullRegOtpCode();
                        if (boxes.length > 0) boxes[0].focus();
                    }
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Verifikasi';
                if (btnSpinner) btnSpinner.classList.add('hidden');
                var form = document.getElementById('formRegisterStep2');
                if (form) form.submit();
            });
        }

        function handleRegisterSubmit(e) {
            e.preventDefault();
            var form = document.getElementById('formRegisterStep3');
            var email = document.getElementById('reg_final_email').value.trim();
            var otp = document.getElementById('reg_final_otp').value.trim();
            var password = document.getElementById('modal_reg_final_password').value;
            var confirmPassword = document.getElementById('modal_reg_final_password_confirmation').value;
            var btnText = document.getElementById('btnSubmitRegStep3Text');
            var btnIcon = document.getElementById('btnSubmitRegStep3Icon');
            var btnSpinner = document.getElementById('btnSubmitRegStep3Spinner');
            var errorAlert = document.getElementById('regStep3ErrorAlert');
            var errorMsg = document.getElementById('regStep3ErrorMessage');

            if (password !== confirmPassword) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Konfirmasi kata sandi baru tidak cocok.';
                return;
            }

            if (password.length < 8) {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = 'Kata sandi minimal harus terdiri dari 8 karakter.';
                return;
            }

            if (btnText) btnText.textContent = 'Mendaftarkan...';
            if (btnIcon) btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('{{ route("register.post") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: email,
                    otp: otp,
                    password: password,
                    password_confirmation: confirmPassword,
                    _modal: 'register'
                })
            })
            .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
            .then(function(result) {
                if (btnText) btnText.textContent = 'Simpan Sandi Baru & Buat Akun';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');

                if (result.ok && result.data.success) {
                    window.location.href = result.data.redirect || '{{ route("dashboard") }}';
                } else {
                    if (errorAlert) errorAlert.classList.remove('hidden');
                    var msg = result.data.message || 'Gagal menyelesaikan pendaftaran.';
                    if (result.data.errors) {
                        var firstKey = Object.keys(result.data.errors)[0];
                        msg = result.data.errors[firstKey][0];
                    }
                    if (errorMsg) errorMsg.textContent = msg;
                }
            })
            .catch(function(err) {
                if (btnText) btnText.textContent = 'Simpan Sandi Baru & Buat Akun';
                if (btnIcon) btnIcon.classList.remove('hidden');
                if (btnSpinner) btnSpinner.classList.add('hidden');
                form.submit();
            });
        }

        function handleRegisterResendOtp() {
            var email = document.getElementById('reg_otp_email_hidden')?.value || document.getElementById('modal_reg_email')?.value;
            var name = document.getElementById('modal_reg_name')?.value || 'Peternak';
            var noHp = document.getElementById('modal_reg_no_hp')?.value || '-';
            var alamat = document.getElementById('modal_reg_alamat')?.value || '';
            var resendBtn = document.getElementById('btnRegResendOtpText');
            if (!email) return;

            if (resendBtn) resendBtn.textContent = 'Mengirim ulang...';

            fetch('{{ route("register.otp.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    no_hp: noHp,
                    alamat: alamat,
                    _modal: 'register'
                })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
                startRegOtpCountdownTimer(179);
                var container = document.getElementById('regOtpBoxContainer');
                if (container) {
                    container.querySelectorAll('.reg-otp-box-digit').forEach(function(b) { b.value = ''; });
                    focusFirstRegOtpBox();
                }
                alert('Kode OTP baru telah berhasil dikirimkan ke email Anda!');
            })
            .catch(function(err) {
                if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            initOtpBoxes();
            initRegOtpBoxes();
        });

        function togglePasswordVisibility(inputId, iconId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById(iconId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
                }
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            ['loginModal', 'registerModal', 'forgotPasswordModal', 'otpVerifyModal', 'newPasswordModal', 'resetPasswordModal'].forEach(function(mId) {
                var el = document.getElementById(mId);
                if (el && event.target === el) closeModal(mId);
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeAllAuthModals();
            }
        });

        function handleDemoSubmit(e, message) {
            e.preventDefault();
            alert(message);
            closeModal('loginModal');
            closeModal('registerModal');
        }

        // Live password length warning for modal
        var modalPwd = document.getElementById('modal_password');
        var modalWarn = document.getElementById('modalPasswordMinWarn');
        if (modalPwd && modalWarn) {
            modalPwd.addEventListener('input', function() {
                if (modalPwd.value.length > 0 && modalPwd.value.length < 8) {
                    modalWarn.classList.remove('hidden');
                    modalWarn.classList.add('flex');
                } else {
                    modalWarn.classList.add('hidden');
                    modalWarn.classList.remove('flex');
                }
            });
        }

        var modalLoginForm = document.getElementById('modalLoginForm');
        if (modalLoginForm) {
            modalLoginForm.addEventListener('submit', function(e) {
                var emailInput = document.getElementById('modal_email');
                var passwordInput = document.getElementById('modal_password');
                var clientBanner = document.getElementById('modalClientErrorBanner');
                var clientMsg = document.getElementById('modalClientErrorMessage');

                var emailVal = emailInput ? emailInput.value.trim() : '';
                var passwordVal = passwordInput ? passwordInput.value : '';

                if (!emailVal || !passwordVal) {
                    e.preventDefault();
                    if (clientBanner) {
                        clientBanner.classList.remove('hidden');
                        if (clientMsg) {
                            clientMsg.textContent = 'Email/username atau password salah. Periksa kembali atau atur ulang password.';
                        }
                    }
                    if (emailInput && !emailVal) {
                        emailInput.classList.add('border-red-400', 'bg-red-50/15', 'ring-1', 'ring-red-400/40');
                        emailInput.focus();
                    }
                    if (passwordInput && !passwordVal) {
                        passwordInput.classList.add('border-red-400', 'bg-red-50/15', 'ring-1', 'ring-red-400/40');
                        if (emailVal) passwordInput.focus();
                    }
                }
            });
        }

        var autoModalEl = document.getElementById('auto-open-modal-trigger');
        if (autoModalEl) {
            var targetModalId = autoModalEl.getAttribute('data-target');
            var targetStep = autoModalEl.getAttribute('data-step');
            if (targetModalId) {
                var openAuto = function() {
                    openModal(targetModalId);
                    if (targetModalId === 'registerModal' && targetStep) {
                        switchRegisterStep(parseInt(targetStep, 10));
                    }
                };
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', openAuto);
                } else {
                    openAuto();
                }
            }
        }

        @if(session('throttle_seconds'))
        (function() {
            var remaining = {{ (int) session('throttle_seconds') }};
            var msgEl = document.getElementById('modalAuthErrorMessage');
            var headingEl = document.getElementById('modalAuthErrorHeading');
            var alertEl = document.getElementById('modalAuthErrorAlert');
            var iconEl = document.getElementById('modalAuthErrorIcon');
            var btn = document.getElementById('modalLoginSubmitBtn');
            var btnText = document.getElementById('modalLoginSubmitBtnText');
            var btnIcon = document.getElementById('modalLoginSubmitBtnIcon');

            if (remaining > 0 && btn) {
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.classList.remove('hover:bg-[#165034]');
            }

            function formatTimeText(sec) {
                if (sec >= 60) {
                    var m = Math.floor(sec / 60);
                    var s = sec % 60;
                    return s > 0 ? (m + ' menit ' + s + ' detik') : (m + ' menit');
                }
                return sec + ' detik';
            }

            function updateModalCountdown() {
                if (msgEl) {
                    msgEl.innerHTML = 'Terlalu banyak percobaan login. Silakan coba lagi dalam <span class="font-extrabold text-red-700 bg-red-100/80 px-2 py-0.5 rounded-md inline-block tracking-wider">' + formatTimeText(remaining) + '</span> (' + remaining + ' dtk).';
                }
                if (btnText) {
                    btnText.textContent = 'Tunggu (' + remaining + 's)...';
                }
                if (btnIcon) {
                    btnIcon.className = 'fa-solid fa-hourglass-half text-xs animate-spin';
                }
            }

            updateModalCountdown();

            var timer = setInterval(function() {
                remaining--;
                if (remaining > 0) {
                    updateModalCountdown();
                } else {
                    clearInterval(timer);
                    if (msgEl) {
                        msgEl.innerHTML = '<span class="text-emerald-700 font-semibold"><i class="fa-solid fa-circle-check text-xs mr-1"></i>Waktu tunggu telah selesai. Silakan masukkan kata sandi kembali.</span>';
                    }
                    if (headingEl) {
                        headingEl.textContent = 'Silakan Masuk Kembali';
                        headingEl.className = 'text-xs font-bold text-emerald-800';
                    }
                    if (alertEl) {
                        alertEl.className = 'mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-2.5 text-left animate-in fade-in';
                    }
                    if (iconEl) {
                        iconEl.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i>';
                    }
                    if (btn) {
                        btn.disabled = false;
                        btn.classList.remove('opacity-60', 'cursor-not-allowed');
                        btn.classList.add('hover:bg-[#165034]');
                    }
                    if (btnText) {
                        btnText.textContent = 'Masuk';
                    }
                    if (btnIcon) {
                        btnIcon.className = 'fa-solid fa-arrow-right text-xs';
                    }
                }
            }, 1000);
        })();
        @endif

        function openOAuthPopup(url) {
            var w = 500;
            var h = 680;
            var left = (window.screen.width / 2) - (w / 2);
            var top = (window.screen.height / 2) - (h / 2);
            var sep = url.indexOf('?') >= 0 ? '&' : '?';
            var popupUrl = url + sep + 'popup=1';
            var win = window.open(popupUrl, 'oauth_popup', 'width=' + w + ',height=' + h + ',top=' + top + ',left=' + left + ',scrollbars=yes,status=1');
            if (win && !win.closed) {
                win.focus();
            } else {
                window.location.href = url;
            }
        }

        // ===== SMOOTH NAVIGATION & INSTANT PRELOADER =====
        (function() {
            var bar = document.getElementById('page-progress-bar');
            var prefetchedUrls = new Set();
            var hoverTimer = null;

            function startProgress() {
                if (!bar) return;
                bar.style.opacity = '1';
                bar.style.width = '30%';
                setTimeout(function() {
                    if (bar.style.opacity === '1') bar.style.width = '75%';
                }, 80);
            }

            function finishProgress() {
                if (!bar) return;
                bar.style.width = '100%';
                setTimeout(function() {
                    bar.style.opacity = '0';
                    setTimeout(function() { bar.style.width = '0%'; }, 220);
                }, 140);
            }

            finishProgress();

            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    finishProgress();
                }
            });

            function prefetch(url) {
                if (!url || prefetchedUrls.has(url)) return;
                prefetchedUrls.add(url);
                try {
                    var link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.href = url;
                    link.as = 'document';
                    document.head.appendChild(link);
                } catch (e) {}
            }

            function isEligibleLink(a) {
                if (!a || !a.href) return false;
                if (a.target && a.target !== '_self') return false;
                if (a.hasAttribute('download')) return false;
                var href = a.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) {
                    return false;
                }
                if (a.origin !== window.location.origin) return false;
                if (a.closest('form')) return false;
                return true;
            }

            // Hover & Touch Instant Prefetching
            document.addEventListener('mouseover', function(e) {
                var a = e.target.closest('a');
                if (isEligibleLink(a)) {
                    clearTimeout(hoverTimer);
                    hoverTimer = setTimeout(function() {
                        prefetch(a.href);
                    }, 60);
                }
            }, { passive: true });

            document.addEventListener('mouseout', function(e) {
                var a = e.target.closest('a');
                if (a) clearTimeout(hoverTimer);
            }, { passive: true });

            document.addEventListener('touchstart', function(e) {
                var a = e.target.closest('a');
                if (isEligibleLink(a)) {
                    prefetch(a.href);
                }
            }, { passive: true });

            // Instant click progress feedback
            document.addEventListener('click', function(e) {
                if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                    return;
                }
                var a = e.target.closest('a');
                if (isEligibleLink(a)) {
                    if (a.pathname === window.location.pathname && a.search === window.location.search && a.hash) {
                        return;
                    }
                    startProgress();
                }
            });
        })();
    </script>

    <script src="https://unpkg.com/lenis@1.1.20/dist/lenis.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
    <script src="{{ asset('js/scroll-effects.js') }}" defer></script>
    <script src="{{ asset('js/ui-motion.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 750,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 60,
                    disable: function() {
                        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    }
                });
                window.addEventListener('load', function() {
                    AOS.refresh();
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
