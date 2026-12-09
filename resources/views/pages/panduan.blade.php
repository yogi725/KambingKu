@extends('layouts.app')

@section('title', 'Panduan & Cara Kerja - KambingKu')
@section('meta_description', 'Pelajari langkah mudah memulai pengelolaan peternakan kambing digital bersama KambingKu serta jawaban atas pertanyaan umum.')

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-[#f3f8f1] to-white py-14 lg:py-20 border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="motion-badge-pop text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-100/60 px-3.5 py-1 rounded-full">
            PANDUAN & CARA KERJA
        </span>
        <h1 data-mask-text data-mask-onload class="text-3xl sm:text-5xl font-extrabold text-[#112d20] mt-4 tracking-tight">
            Langkah Mudah Menggunakan KambingKu
        </h1>
        <p class="motion-fade-up text-gray-600 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed" style="--fade-delay: 140ms;">
            Mulai dari pendaftaran kandang hingga pencatatan digital harian. Pelajari panduan operasional peternakan kambing presisi di sini.
        </p>
    </div>
</section>

<!-- 5 Steps Section: Alur Kerja Sistem Peternakan Digital -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="text-center max-w-3xl mx-auto mb-14">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#112d20] tracking-tight">
                Alur Kerja Sistem Peternakan Digital
            </h2>
            <div class="w-12 h-1 bg-[#206f45] mx-auto rounded-full mt-3"></div>
            <p class="text-gray-600 text-sm sm:text-base mt-3 leading-relaxed">
                Lima tahapan terstruktur mengelola operasional ternak secara digital dan efisien di platform KambingKu.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            
            <!-- Step 1 -->
            <div data-aos="fade-up" data-aos-delay="0" class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between text-center group">
                <div>
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#1e6642] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm group-hover:scale-105 transition-transform">
                        1
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full inline-block mb-2 border border-emerald-100">
                        Langkah 1
                    </span>
                    <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-[#1e6642] transition-colors">
                        Buat Akun
                    </h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Daftarkan nama peternakan, lokasi kandang, dan kapasitas daya tampung ternak Anda secara gratis.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check text-[10px]"></i>
                    <span>Setup Profil Kandang</span>
                </div>
            </div>

            <!-- Step 2 -->
            <div data-aos="fade-up" data-aos-delay="80" class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between text-center group">
                <div>
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#1e6642] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm group-hover:scale-105 transition-transform">
                        2
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full inline-block mb-2 border border-emerald-100">
                        Langkah 2
                    </span>
                    <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-[#1e6642] transition-colors">
                        Input Data Ternak
                    </h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Tentukan jenis kambing (Etawa, Boer, Kacang), jenis kelamin, umur, dan indukannya.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check text-[10px]"></i>
                    <span>Identifikasi & Tagging</span>
                </div>
            </div>

            <!-- Step 3 -->
            <div data-aos="fade-up" data-aos-delay="160" class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between text-center group">
                <div>
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#1e6642] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm group-hover:scale-105 transition-transform">
                        3
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full inline-block mb-2 border border-emerald-100">
                        Langkah 3
                    </span>
                    <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-[#1e6642] transition-colors">
                        Atur Ransum Pakan
                    </h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Tentukan formula hijauan dan konsentrat harian dengan panduan kalkulator nutrisi otomatis.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check text-[10px]"></i>
                    <span>Kalkulasi Nutrisi Tepat</span>
                </div>
            </div>

            <!-- Step 4 -->
            <div data-aos="fade-up" data-aos-delay="240" class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between text-center group">
                <div>
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#1e6642] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm group-hover:scale-105 transition-transform">
                        4
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">
                        Langkah 4
                    </span>
                    <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-[#1e6642] transition-colors">
                        Monitor Berkala
                    </h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Catat penimbangan berat bulanan, riwayat vaksin, suntik vitamin, dan rekam medis pengobatan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check text-[10px]"></i>
                    <span>Kesehatan & Pertumbuhan</span>
                </div>
            </div>

            <!-- Step 5 -->
            <div data-aos="fade-up" data-aos-delay="320" class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between text-center group">
                <div>
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#1e6642] text-white flex items-center justify-center font-bold text-lg mb-4 shadow-sm group-hover:scale-105 transition-transform">
                        5
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full inline-block mb-2 border border-emerald-100">
                        Langkah 5
                    </span>
                    <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-[#1e6642] transition-colors">
                        Panen & Penjualan
                    </h3>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Publikasikan katalog kambing siap qurban atau aqiqah dengan invoice digital dan rekap profit otomatis.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-emerald-700 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-check text-[10px]"></i>
                    <span>Rekap Laba Otomatis</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Modul Edukasi Peternakan Modern -->
<section class="py-16 bg-[#f7faf5] border-t border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-50 px-3 py-1 rounded-full">
                MODUL PRAKTIS
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#112d20] mt-3 tracking-tight">
                Tips & Standar Beternak Kambing Modern
            </h2>
            <div class="w-12 h-1 bg-[#206f45] mx-auto rounded-full mt-3"></div>
            <p class="text-gray-600 text-sm sm:text-base mt-3 leading-relaxed">
                Penerapan Good Farming Practice (GFP) praktis untuk memastikan ternak tumbuh sehat, mortalitas rendah, dan bobot optimal.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            
            <!-- Card 1 -->
            <div data-aos="zoom-in" data-aos-delay="0" class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-5 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-house-chimney"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2.5 group-hover:text-[#1e6642] transition-colors">
                        Standar Kandang Panggung Higienis
                    </h3>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        Kandang dibuat model panggung dengan tinggi kolong minimal 1.5 meter agar kotoran dan urin langsung jatuh ke bawah, menjaga lantai tetap kering dan kambing bebas dari jamur kulit serta gas amonia berbahaya.
                    </p>
                </div>
                <div class="mt-5 pt-3.5 border-t border-gray-100 text-xs text-emerald-700 font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Sirkulasi Udara Optimal</span>
                </div>
            </div>

            <!-- Card 2 -->
            <div data-aos="zoom-in" data-aos-delay="120" class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-5 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2.5 group-hover:text-[#1e6642] transition-colors">
                        Teknologi Silase & Fermentasi Pakan
                    </h3>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        Cadangkan hijauan melimpah saat musim hujan dengan fermentasi anaerob dalam drum atau silo. Pakan silase tahan disimpan hingga 6–8 bulan dengan nilai nutrisi yang tetap terjaga dan aroma fermentasi yang disukai ternak.
                    </p>
                </div>
                <div class="mt-5 pt-3.5 border-t border-gray-100 text-xs text-emerald-700 font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Solusi Musim Kemarau</span>
                </div>
            </div>

            <!-- Card 3 -->
            <div data-aos="zoom-in" data-aos-delay="240" class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-5 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-kit-medical"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2.5 group-hover:text-[#1e6642] transition-colors">
                        Penanganan Darurat Kembung (Bloat)
                    </h3>
                    <p class="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        Jangan berikan hijauan yang masih basah terkena embun pagi langsung ke kambing. Jika kambing kembung, posisikan kaki depan lebih tinggi dan berikan minyak nabati hangat untuk membantu mengeluarkan kelebihan gas di dalam rumen.
                    </p>
                </div>
                <div class="mt-5 pt-3.5 border-t border-gray-100 text-xs text-emerald-700 font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Tersedia Panduan Medis Darurat</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FAQ Accordion -->
<section id="faq" class="py-16 bg-white scroll-mt-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="text-center mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-50 px-3 py-1 rounded-full">
                FAQ
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#112d20] mt-3 tracking-tight">
                Pertanyaan yang Sering Diajukan
            </h2>
            <div class="w-12 h-1 bg-[#206f45] mx-auto rounded-full mt-3"></div>
            <p class="text-gray-600 text-sm mt-3">
                Jawaban seputar penggunaan sistem informasi KambingKu dan manajemen peternakan digital.
            </p>
        </div>

        <div class="space-y-4">
            
            <div class="zoom-reveal border border-gray-200 rounded-2xl p-5 hover:border-emerald-300 transition-colors shadow-sm">
                <button onclick="toggleFaq('faq1')" class="w-full flex justify-between items-center text-left cursor-pointer">
                    <span class="font-bold text-gray-900 text-sm sm:text-base">Apakah KambingKu dapat diakses lewat handphone / smartphone?</span>
                    <i id="faqIcon-faq1" class="fa-solid fa-chevron-down text-emerald-700 text-sm transition-transform duration-300"></i>
                </button>
                <div id="faq1" class="hidden mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Ya, sistem KambingKu didesain responsif penuh dan ramah smartphone, sehingga peternak maupun staf kandang dapat menginput data timbangan atau pakan langsung dari ponsel di depan kandang tanpa perlu laptop.
                </div>
            </div>

            <div class="zoom-reveal zoom-delay-1 border border-gray-200 rounded-2xl p-5 hover:border-emerald-300 transition-colors shadow-sm">
                <button onclick="toggleFaq('faq2')" class="w-full flex justify-between items-center text-left cursor-pointer">
                    <span class="font-bold text-gray-900 text-sm sm:text-base">Berapa ekor kambing yang dapat didaftarkan di KambingKu?</span>
                    <i id="faqIcon-faq2" class="fa-solid fa-chevron-down text-emerald-700 text-sm transition-transform duration-300"></i>
                </button>
                <div id="faq2" class="hidden mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Paket uji coba gratis mendukung hingga 10 ekor kambing. Untuk peternakan skala menengah hingga ribuan ekor, tersedia paket kemitraan dengan integrasi pembaca QR Code.
                </div>
            </div>

            <div class="zoom-reveal zoom-delay-2 border border-gray-200 rounded-2xl p-5 hover:border-emerald-300 transition-colors shadow-sm">
                <button onclick="toggleFaq('faq4')" class="w-full flex justify-between items-center text-left cursor-pointer">
                    <span class="font-bold text-gray-900 text-sm sm:text-base">Apakah data ternak saya dijamin aman dan privat?</span>
                    <i id="faqIcon-faq4" class="fa-solid fa-chevron-down text-emerald-700 text-sm transition-transform duration-300"></i>
                </button>
                <div id="faq4" class="hidden mt-3 pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Sangat aman. Seluruh data identitas kandang, stok ternak, dan laporan keuangan dienkripsi dan hanya dapat diakses oleh akun pemilik peternakan. Kami tidak pernah membagikan data Anda kepada pihak luar tanpa izin.
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function toggleFaq(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('faqIcon-' + id);
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            el.classList.remove('motion-faq-open');
            void el.offsetWidth;
            el.classList.add('motion-faq-open');
            icon.classList.add('rotate-180');
        } else {
            el.classList.add('hidden');
            el.classList.remove('motion-faq-open');
            icon.classList.remove('rotate-180');
        }
    }
</script>
@endpush
