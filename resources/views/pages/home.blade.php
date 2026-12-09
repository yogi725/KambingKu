@extends('layouts.app')

@section('title', 'KambingKu - Kelola Peternakan Kambing Anda dengan Mudah')
@section('og_title', 'KambingKu')
@section('meta_description', 'Sistem informasi manajemen peternakan kambing: data ternak, pakan, kesehatan, hingga penjualan dalam satu platform.')

@section('content')

<!-- ================= HERO SECTION ================= -->
<section class="relative bg-[#0d281a] overflow-hidden py-16 sm:py-20 lg:py-24 border-b border-emerald-950">

    <!-- Background Image with High Sharpness & Clear Natural Ratio -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <img src="{{ asset('images/hero-bg.jpg') }}"
            alt="Latar Belakang Peternakan Kambing"
            class="w-full h-full object-cover object-[center_35%] parallax-img" data-parallax="0.18">
        <!-- Overlay: Gradasi hijau gelap transparan agar foto kambing & padang rumput tajam dan alami -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0a2315]/50 via-[#0a2315]/30 to-[#0a2315]/65"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl mx-auto text-center space-y-6 zoom-reveal">

            <h1 data-mask-text data-mask-onload class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight drop-shadow-md">
                Kelola Peternakan Kambing<br>Anda <span class="text-emerald-400">dengan Mudah</span>
            </h1>

            <p class="motion-fade-up text-white/95 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto font-normal drop-shadow-sm" style="--fade-delay: 140ms;">
                KambingKu adalah sistem informasi yang membantu Anda mengelola data kambing, pakan, perawatan, hingga penjualan dalam satu platform terintegrasi.
            </p>

            <div class="motion-fade-up pt-2 flex flex-wrap items-center justify-center gap-4" style="--fade-delay: 220ms;">
                <button type="button" onclick="openModal('registerModal')"
                    class="inline-flex items-center justify-center bg-[#1e6642] hover:bg-[#165034] text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 text-base cursor-pointer">
                    <span>Mulai Sekarang</span>
                </button>

                <a href="{{ route('panduan') }}"
                    class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-gray-900 font-semibold text-base px-6 py-3.5 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 transform hover:scale-105 hover:-translate-y-0.5 active:scale-95">
                    <span>Pelajari Lebih Lanjut</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>

            <!-- Trust Indicators -->
            <div class="motion-fade-up pt-6 flex flex-wrap items-center justify-center gap-3 sm:gap-4 text-xs font-medium max-w-2xl mx-auto" style="--fade-delay: 300ms;">
                <div class="flex items-center gap-1.5 bg-white/95 backdrop-blur-sm px-3.5 py-1.5 rounded-full shadow-sm text-gray-800">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Gratis Uji Coba</span>
                </div>
                <div class="flex items-center gap-1.5 bg-white/95 backdrop-blur-sm px-3.5 py-1.5 rounded-full shadow-sm text-gray-800">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Tanpa Perlu Instalasi Rumit</span>
                </div>
                <div class="flex items-center gap-1.5 bg-white/95 backdrop-blur-sm px-3.5 py-1.5 rounded-full shadow-sm text-gray-800">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Data Tersimpan Aman</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= SECTION: LAYANAN KAMI (MATCHES SCREENSHOT) ================= -->
<section id="layanan" class="py-16 lg:py-24 bg-white relative overflow-hidden">

    <!-- Decorative side foliage -->
    <div class="absolute left-0 top-1/3 -translate-y-1/2 opacity-15 pointer-events-none hidden md:block motion-float-slow">
        <svg width="60" height="120" viewBox="0 0 60 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60C30 40 45 10 60 0C40 30 30 60 0 60Z" fill="#206f45" />
            <path d="M0 120C30 100 45 70 60 60C40 90 30 120 0 120Z" fill="#206f45" />
        </svg>
    </div>
    <div class="absolute right-0 top-2/3 -translate-y-1/2 opacity-15 pointer-events-none hidden md:block rotate-180 motion-float-slow" style="animation-delay: -3s;">
        <svg width="60" height="120" viewBox="0 0 60 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60C30 40 45 10 60 0C40 30 30 60 0 60Z" fill="#206f45" />
            <path d="M0 120C30 100 45 70 60 60C40 90 30 120 0 120Z" fill="#206f45" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Title (Exact text and styling from screenshot) -->
        <div data-aos="fade-up" class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-50 px-3 py-1 rounded-full">
                LAYANAN KAMI
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#112d20] mt-3 tracking-tight">
                Solusi yang Kami Tawarkan
            </h2>
            <p class="text-sm text-gray-500 mt-2">Solusi Lengkap untuk Peternakan Anda</p>
            <div class="w-16 h-1 bg-[#206f45] mx-auto rounded-full mt-3"></div>
        </div>

        <!-- 5 Feature Cards Grid (Matches Screenshot) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">

            <!-- Card 1: Pengelolaan Data Kambing -->
            <div data-aos="zoom-in" data-aos-delay="0" class="bg-white rounded-2xl border border-gray-150 p-6 flex flex-col items-center text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group transform hover:-translate-y-1">
                <div class="w-14 h-14 rounded-full bg-[#237049] text-white flex items-center justify-center mb-5 text-xl shadow-md group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h3 class="text-base font-bold text-[#112d20] mb-2.5">
                    Pengelolaan Data Kambing
                </h3>
                <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                    Kelola identitas, jenis, umur, kondisi, dan perkembangan kambing.
                </p>
                <a href="{{ route('layanan') }}#data-kambing" class="mt-4 text-xs font-semibold text-[#206f45] hover:underline flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span>Detail</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Card 2: Monitoring Kesehatan -->
            <div data-aos="zoom-in" data-aos-delay="100" class="bg-white rounded-2xl border border-gray-150 p-6 flex flex-col items-center text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group transform hover:-translate-y-1">
                <div class="w-14 h-14 rounded-full bg-[#237049] text-white flex items-center justify-center mb-5 text-xl shadow-md group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3 class="text-base font-bold text-[#112d20] mb-2.5">
                    Monitoring Kesehatan
                </h3>
                <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                    Pantau kondisi kesehatan dan perkembangan kambing secara berkala.
                </p>
                <a href="{{ route('layanan') }}#monitoring-kesehatan" class="mt-4 text-xs font-semibold text-[#206f45] hover:underline flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span>Detail</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Card 3: Manajemen Pakan -->
            <div data-aos="zoom-in" data-aos-delay="200" class="bg-white rounded-2xl border border-gray-150 p-6 flex flex-col items-center text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group transform hover:-translate-y-1">
                <div class="w-14 h-14 rounded-full bg-[#237049] text-white flex items-center justify-center mb-5 text-xl shadow-md group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>
                <h3 class="text-base font-bold text-[#112d20] mb-2.5">
                    Manajemen Pakan
                </h3>
                <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                    Catat pemberian pakan dan kelola kebutuhan pakan harian.
                </p>
                <a href="{{ route('layanan') }}#manajemen-pakan" class="mt-4 text-xs font-semibold text-[#206f45] hover:underline flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span>Detail</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Card 4: Riwayat Perawatan -->
            <div data-aos="zoom-in" data-aos-delay="300" class="bg-white rounded-2xl border border-gray-150 p-6 flex flex-col items-center text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group transform hover:-translate-y-1">
                <div class="w-14 h-14 rounded-full bg-[#237049] text-white flex items-center justify-center mb-5 text-xl shadow-md group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-kit-medical"></i>
                </div>
                <h3 class="text-base font-bold text-[#112d20] mb-2.5">
                    Riwayat Perawatan
                </h3>
                <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                    Simpan catatan perawatan dan pengobatan kambing.
                </p>
                <a href="{{ route('layanan') }}#riwayat-perawatan" class="mt-4 text-xs font-semibold text-[#206f45] hover:underline flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span>Detail</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <!-- Card 5: Penjualan Kambing -->
            <div data-aos="zoom-in" data-aos-delay="400" class="bg-white rounded-2xl border border-gray-150 p-6 flex flex-col items-center text-center shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group transform hover:-translate-y-1">
                <div class="w-14 h-14 rounded-full bg-[#237049] text-white flex items-center justify-center mb-5 text-xl shadow-md group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <h3 class="text-base font-bold text-[#112d20] mb-2.5">
                    Penjualan Kambing
                </h3>
                <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                    Kelola transaksi penjualan dan laporan penjualan kambing.
                </p>
                <a href="{{ route('layanan') }}#penjualan-kambing" class="mt-4 text-xs font-semibold text-[#206f45] hover:underline flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span>Detail</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

        </div>

    </div>
</section>

<!-- ================= SECTION: INTERACTIVE DEMO KALKULATOR PAKAN ================= -->
<section class="py-16 bg-white overflow-x-hidden">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="bg-gradient-to-r from-[#0d3527] to-[#1a533b] rounded-3xl p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div data-aos="fade-right" data-aos-delay="100" class="md:col-span-7 space-y-3">
                    <span class="bg-emerald-500/20 text-emerald-300 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-400/30">
                        Kalkulator Cepat
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-bold">Simulasi Kebutuhan Pakan Kambing</h3>
                    <p class="text-emerald-100/80 text-sm leading-relaxed">
                        Hitung kebutuhan pakan hijauan dan konsentrat harian untuk kelompok ternak Anda berdasarkan standar ilmu nutrisi ternak.
                    </p>

                    <div class="grid grid-cols-2 gap-4 pt-3">
                        <div>
                            <label class="block text-xs text-emerald-200 mb-1">Jumlah Kambing (Ekor)</label>
                            <input type="number" id="quickJumlah" value="10" min="1" oninput="hitungPakanQuick()"
                                class="w-full bg-white/10 border border-white/20 rounded-xl px-3 py-2 text-white font-bold text-sm focus:outline-none focus:bg-white/20">
                        </div>
                        <div>
                            <label class="block text-xs text-emerald-200 mb-1">Rata-rata Berat (Kg)</label>
                            <input type="number" id="quickBerat" value="35" min="10" oninput="hitungPakanQuick()"
                                class="w-full bg-white/10 border border-white/20 rounded-xl px-3 py-2 text-white font-bold text-sm focus:outline-none focus:bg-white/20">
                        </div>
                    </div>
                </div>

                <div data-aos="fade-left" data-aos-delay="200" class="md:col-span-5 bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/15 text-center space-y-4">
                    <p class="text-xs uppercase tracking-wider text-emerald-200 font-semibold">Estimasi Kebutuhan / Hari</p>
                    <div class="space-y-3">
                        <div class="bg-black/20 rounded-xl p-3">
                            <span class="text-xs text-emerald-200/80 block">Kebutuhan Hijauan Basah (10%)</span>
                            <span id="quickHijauan" class="text-2xl font-black text-emerald-300">35.0 Kg</span>
                        </div>
                        <div class="bg-black/20 rounded-xl p-3">
                            <span class="text-xs text-emerald-200/80 block">Kebutuhan Konsentrat (1.5%)</span>
                            <span id="quickKonsentrat" class="text-2xl font-black text-amber-300">5.25 Kg</span>
                        </div>
                    </div>
                    <a href="{{ route('layanan') }}#kalkulator" class="block w-full py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-bold transition-colors">
                        Buka Kalkulator Lengkap & Biaya &rarr;
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= SECTION: CALL TO ACTION ================= -->
<section class="py-16 bg-[#f7faf5] border-t border-emerald-100">
    <div data-aos="zoom-in" class="max-w-4xl mx-auto px-4 text-center space-y-6">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#113523] tracking-tight">
            Siap Mengembangkan Usaha Peternakan Kambing Anda?
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto text-base">
            Tinggalkan pencatatan manual di kertas yang mudah hilang. Beralih ke sistem informasi KambingKu dan tingkatkan keuntungan serta kesehatan ternak Anda.
        </p>
        <div class="flex flex-wrap justify-center gap-4 pt-2">
            <button onclick="openModal('registerModal')" class="bg-[#1e6642] hover:bg-[#165034] text-white font-semibold px-8 py-3.5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 text-base cursor-pointer">
                Daftar Akun Sekarang
            </button>
            <a href="{{ route('kontak') }}" class="bg-white hover:bg-emerald-50/50 text-[#1e6642] border border-[#1e6642] font-semibold px-8 py-3.5 rounded-xl shadow-xs hover:shadow-lg transition-all duration-300 transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 text-base">
                Hubungi Tim Konsultan Kami
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function hitungPakanQuick() {
        const jumlah = parseFloat(document.getElementById('quickJumlah').value) || 0;
        const berat = parseFloat(document.getElementById('quickBerat').value) || 0;

        // Standar nutrisi kambing:
        // Hijauan basah = 10% dari berat badan per ekor
        // Konsentrat = 1.5% dari berat badan per ekor
        const hijauan = (jumlah * berat * 0.10).toFixed(1);
        const konsentrat = (jumlah * berat * 0.015).toFixed(2);

        const hijauanEl = document.getElementById('quickHijauan');
        const konsentratEl = document.getElementById('quickKonsentrat');
        hijauanEl.innerText = hijauan + ' Kg';
        konsentratEl.innerText = konsentrat + ' Kg';
        [hijauanEl, konsentratEl].forEach(function (el) {
            el.classList.remove('motion-value-pop');
            void el.offsetWidth;
            el.classList.add('motion-value-pop');
        });
    }
</script>
@endpush