<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - KambingKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/scroll-effects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui-motion.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac',
                            400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d',
                            800: '#1e6642', 850: '#1b5a3b', 900: '#113c27', 950: '#0a2719',
                        },
                        forest: {
                            50: '#f4f8f5', 100: '#e5efe8', 200: '#c7decb',
                            500: '#2e7d56', 800: '#144630', 900: '#0d3527', 950: '#08251b',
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #9abfa7; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #1e6642; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; }
        }

        /* ===== VIEW TRANSITIONS & SMOOTH NAVIGATION ===== */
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
<body class="bg-gray-50 min-h-screen font-sans antialiased">

    <!-- Top Loading Progress Bar -->
    <div id="page-progress-bar"></div>

    {{-- Flash Alert --}}
    @if(session('success'))
    <div id="flash-alert" class="fixed top-4 right-4 z-[60] bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 animate-pulse">
        <i class="fa-solid fa-circle-check text-lg"></i>
        <span class="text-sm font-semibold">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-2 text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <script>setTimeout(()=>{ const a=document.getElementById('flash-alert'); if(a) a.remove(); }, 4000);</script>
    @endif

    @if($errors->any())
    <div id="error-alert" class="fixed top-4 right-4 z-[60] bg-red-600 text-white px-5 py-3 rounded-xl shadow-xl max-w-sm">
        <div class="flex items-center gap-3 mb-1">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            <span class="text-sm font-semibold">Terjadi Kesalahan</span>
            <button onclick="this.closest('#error-alert').remove()" class="ml-auto text-white/80 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <ul class="text-xs space-y-0.5 pl-7 list-disc">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="flex min-h-screen">

        {{-- ===== SIDEBAR ===== --}}
        <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#0b3223] to-[#113c27] text-white transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 h-screen transition-transform duration-300 flex flex-col shadow-2xl shrink-0">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10 shrink-0">
                <div class="w-9 h-9 rounded-full overflow-hidden bg-white/10 p-0.5 shrink-0">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-full h-full object-cover">
                </div>
                <span class="text-xl font-bold tracking-tight">KambingKu</span>
                <button onclick="closeSidebar()" class="lg:hidden ml-auto text-white/60 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                @if(auth()->user()->isAdmin())
                    {{-- Admin Navigation --}}
                    <p class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-400/60">Administrator</p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        @include('partials.icons.dashboard-home', ['active' => request()->routeIs('admin.dashboard')])
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.peternak') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('admin.peternak') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-users w-5 text-center {{ request()->routeIs('admin.peternak') ? 'text-emerald-400' : '' }}"></i>
                        <span>Kelola Peternak</span>
                    </a>
                    <a href="{{ route('admin.pesan') }}"
                       class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('admin.pesan*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope-open-text w-5 text-center {{ request()->routeIs('admin.pesan*') ? 'text-emerald-400' : '' }}"></i>
                            <span>Pesan Masuk</span>
                        </span>
                        @if(isset($unreadPesanKontakCount) && $unreadPesanKontakCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-amber-950 shadow-2xs">
                                {{ $unreadPesanKontakCount > 99 ? '99+' : $unreadPesanKontakCount }}
                            </span>
                        @endif
                    </a>
                @else
                    {{-- Peternak Navigation --}}
                    <p class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-400/60">Menu Utama</p>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        @include('partials.icons.dashboard-home', ['active' => request()->routeIs('dashboard')])
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('ternak.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('ternak.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        @include('partials.icons.ternak-goat', ['class' => 'w-5 h-5 shrink-0 ' . (request()->routeIs('ternak.*') ? 'text-emerald-400' : '')])
                        <span>Ternak</span>
                    </a>
                    <a href="{{ route('kesehatan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('kesehatan.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-heart-pulse w-5 text-center {{ request()->routeIs('kesehatan.*') ? 'text-emerald-400' : '' }}"></i>
                        <span>Kesehatan</span>
                    </a>
                    <a href="{{ route('pakan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('pakan.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        @include('partials.icons.pakan-rice', ['class' => 'w-5 h-5 shrink-0 ' . (request()->routeIs('pakan.*') ? 'text-emerald-400' : '')])
                        <span>Pakan</span>
                    </a>
                    <a href="{{ route('jual.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('jual.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-cart-shopping w-5 text-center {{ request()->routeIs('jual.*') ? 'text-emerald-400' : '' }}"></i>
                        <span>Penjualan</span>
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('laporan.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        @include('partials.icons.laporan-clipboard', ['class' => 'w-5 h-5 shrink-0 ' . (request()->routeIs('laporan.*') ? 'text-emerald-400' : '')])
                        <span>Laporan</span>
                    </a>
                @endif

                <div class="pt-4 border-t border-white/10 mt-4 space-y-1">
                    @if(! auth()->user()->isAdmin())
                        <a href="{{ route('pesan.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('pesan.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-paper-plane w-5 text-center {{ request()->routeIs('pesan.*') ? 'text-emerald-400' : '' }}"></i>
                            <span>Kirim Pesan</span>
                        </a>
                        <a href="{{ route('inbox.index') }}"
                           class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('inbox.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-inbox w-5 text-center {{ request()->routeIs('inbox.*') ? 'text-emerald-400' : '' }}"></i>
                                <span>Inbox</span>
                            </span>
                            @if(isset($unreadInboxCount) && $unreadInboxCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-400 text-emerald-950 shadow-2xs">
                                    {{ $unreadInboxCount > 99 ? '99+' : $unreadInboxCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ route('akun.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all active:scale-[0.98] {{ request()->routeIs('akun.*') ? 'bg-white/15 text-white shadow-sm' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid fa-circle-user w-5 text-center {{ request()->routeIs('akun.*') ? 'text-emerald-400' : '' }}"></i>
                        <span>Akun</span>
                    </a>
                </div>
            </nav>

            {{-- Logout (Sticky di bagian bawah sidebar) --}}
            <div class="px-3 py-3 border-t border-white/10 shrink-0 bg-[#0b3223]/80">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-red-300 hover:bg-red-500/20 hover:text-red-200 transition-all cursor-pointer">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Sidebar overlay (mobile) --}}
        <div id="sidebar-overlay" onclick="closeSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        {{-- ===== MAIN CONTENT ===== --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">

            {{-- Top Bar --}}
            <header class="no-print bg-white border-b border-gray-200 sticky top-0 z-30">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                    <div class="flex items-center gap-4">
                        <button onclick="openSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-lg font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                            <p class="text-xs text-gray-400 hidden sm:block">@yield('page-subtitle', auth()->user()->nama_peternakan ?? 'KambingKu Panel')</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3">
                        {{-- Notification Bell Dropdown (Admin & Peternak) --}}
                        <div class="relative" id="notificationDropdownContainer">
                            <button type="button" 
                                    id="notificationBellBtn" 
                                    onclick="toggleNotificationDropdown()"
                                    class="relative w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-600 hover:text-emerald-700 transition-all cursor-pointer"
                                    title="Notifikasi">
                                <i class="fa-solid fa-bell text-lg"></i>
                                @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                    <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white rounded-full text-[10px] font-bold flex items-center justify-center animate-pulse shadow-xs">
                                        {{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}
                                    </span>
                                @endif
                            </button>

                            {{-- Dropdown Panel --}}
                            <div id="notificationDropdownMenu" 
                                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 hidden transition-all duration-200 overflow-hidden">
                                {{-- Header --}}
                                <div class="p-4 bg-gradient-to-r from-[#0b3223] to-[#1e6642] text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-bell text-emerald-300"></i>
                                        <h4 class="text-sm font-bold">{{ auth()->user()->isAdmin() ? 'Notifikasi Admin' : 'Notifikasi & Jadwal' }}</h4>
                                        @if(isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-500 text-white">
                                                {{ $unreadNotificationCount }} Baru
                                            </span>
                                        @endif
                                    </div>
                                    @if(isset($panelNotifications) && $panelNotifications->isNotEmpty() && isset($unreadNotificationCount) && $unreadNotificationCount > 0)
                                        <form action="{{ route('notifications.readAll') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-emerald-200 hover:text-white underline cursor-pointer">
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                {{-- Notification Items List --}}
                                <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                                    @if(isset($panelNotifications) && $panelNotifications->isNotEmpty())
                                        @foreach($panelNotifications as $notif)
                                            <div class="p-3.5 hover:bg-gray-50 transition-colors flex items-start gap-3 {{ $notif['is_read'] ? 'opacity-60' : 'bg-emerald-50/20' }}">
                                                <div class="w-8 h-8 rounded-xl {{ $notif['icon_bg'] }} flex items-center justify-center text-sm shrink-0 mt-0.5 shadow-2xs">
                                                    <i class="fa-solid {{ $notif['icon'] }}"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center justify-between gap-1 mb-0.5">
                                                        <a href="{{ $notif['url'] }}" class="text-xs font-bold text-gray-800 hover:text-emerald-700 transition-colors truncate">
                                                            {{ $notif['title'] }}
                                                        </a>
                                                        <span class="text-[10px] text-gray-400 whitespace-nowrap">{{ $notif['time'] }}</span>
                                                    </div>
                                                    <p class="text-[11px] text-gray-500 leading-relaxed mb-1.5 line-clamp-2">
                                                        {{ $notif['message'] }}
                                                    </p>
                                                    <div class="flex items-center justify-between">
                                                        <a href="{{ $notif['url'] }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 hover:underline">
                                                            {{ $notif['action_label'] ?? 'Tindak Lanjuti' }} &rarr;
                                                        </a>
                                                        @if(! $notif['is_read'])
                                                            <form action="{{ route('notifications.read', $notif['id']) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="submit" class="text-[10px] text-gray-400 hover:text-gray-600 underline cursor-pointer">
                                                                    Selesai
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="py-8 px-4 text-center text-gray-400">
                                            <div class="w-12 h-12 rounded-full bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mx-auto mb-2">
                                                <i class="fa-solid fa-check"></i>
                                            </div>
                                            <p class="text-xs font-bold text-gray-700">Semua Jadwal Terpenuhi</p>
                                            <p class="text-[11px] text-gray-400 mt-0.5">Tidak ada peringatan atau jadwal tertunda saat ini.</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Footer --}}
                                <div class="p-2.5 bg-gray-50 border-t border-gray-100 text-center">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.pesan') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                                            Lihat Semua Pesan Masuk &rarr;
                                        </a>
                                    @else
                                        <a href="{{ route('dashboard') }}#notifikasi-jadwal" class="text-xs font-semibold text-emerald-700 hover:underline">
                                            Lihat Detail Jadwal di Dashboard &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- User Profile Link --}}
                        <a href="{{ route('akun.index') }}"
                           class="flex items-center gap-2 px-2.5 py-1.5 rounded-full hover:bg-gray-100 transition-all cursor-pointer group"
                           title="Lihat Profil Akun">
                            <div class="w-7 h-7 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-xs shrink-0 overflow-hidden shadow-2xs">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <span class="text-xs font-semibold text-gray-700 hidden sm:inline-block group-hover:text-emerald-700 transition-colors">{{ auth()->user()->name }}</span>
                            <span class="hidden md:inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ auth()->user()->isAdmin() ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                <i class="fa-solid {{ auth()->user()->isAdmin() ? 'fa-shield-halved' : 'fa-wheat-awn' }} text-[9px]"></i>
                                {{ auth()->user()->isAdmin() ? 'Admin' : 'Peternak' }}
                            </span>
                        </a>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 page-transition">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="no-print bg-white border-t border-gray-100 px-6 py-3">
                <p class="text-center text-xs text-gray-400">&copy; {{ date('Y') }} KambingKu. Sistem Informasi Peternakan Kambing.</p>
            </footer>
        </div>
    </div>

    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.remove('hidden');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) {
                if (el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
                el.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        function toggleNotificationDropdown() {
            var menu = document.getElementById('notificationDropdownMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function(e) {
            var container = document.getElementById('notificationDropdownContainer');
            var menu = document.getElementById('notificationDropdownMenu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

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
    <script src="{{ asset('js/scroll-effects.js') }}" defer></script>
    <script src="{{ asset('js/ui-motion.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
