@extends('layouts.app')

@section('title', 'Layanan Lengkap - KambingKu')
@section('meta_description', 'Fitur lengkap KambingKu: manajemen data ternak, kalkulator pakan, pemantauan kesehatan & vaksinasi, hingga laporan penjualan kambing.')

@section('content')

<!-- ================= BANNER HEADER ================= -->
<section class="bg-gradient-to-b from-[#f3f8f1] via-white to-[#f9fafb] py-14 lg:py-20 border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="motion-badge-pop inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-100/70 px-4 py-1.5 rounded-full border border-emerald-200/60 shadow-2xs">
            FITUR & MODUL SISTEM
        </span>
        <h1 data-mask-text data-mask-onload class="text-3xl sm:text-5xl font-extrabold text-[#112d20] mt-4 tracking-tight leading-tight">
            5 Solusi Terpadu Peternakan Kambing Modern
        </h1>
        <p class="motion-fade-up text-gray-600 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed" style="--fade-delay: 140ms;">
            Setiap fitur dirancang khusus sesuai kebutuhan lapangan peternak Indonesia untuk meningkatkan produktivitas peternakan dan profitabilitas bisnis.
        </p>
    </div>
</section>

<!-- ================= 5 SOLUSI KARTU LAYANAN (GRID) ================= -->
<section class="py-12 sm:py-16 bg-[#f9fafb] overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

            <!-- Card 1: 1. Pengelolaan Data Kambing -->
            <div id="data-kambing" data-aos="fade-right" class="bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 scroll-mt-28 p-6 sm:p-8 flex flex-col justify-between group">
                <div>
                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-[#1e6642] text-white flex items-center justify-center text-lg shadow-sm mb-5 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-xl sm:text-2xl font-bold text-[#113523] mb-3">
                        1. Pengelolaan Data Kambing
                    </h2>

                    {{-- Description --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                        Memudahkan pemilik peternakan dalam menyimpan dan mengelola informasi setiap kambing. Setiap kambing memiliki data identitas yang tersimpan secara digital sehingga lebih mudah dicari, diperbarui, dan dipantau.
                    </p>
                </div>

                {{-- Checklist 2 Columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-2 border-t border-gray-100 text-xs sm:text-[13px] text-gray-700">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>QR barcode atau identitas kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan jenis kelamin, umur, dan berat badan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Informasi jenis atau ras kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Informasi status dan kondisi kambing.</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: 2. Monitoring Kesehatan Berkala -->
            <div id="monitoring-kesehatan" data-aos="fade-left" data-aos-delay="100" class="bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 scroll-mt-28 p-6 sm:p-8 flex flex-col justify-between group">
                <div>
                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-[#1e6642] text-white flex items-center justify-center text-lg shadow-sm mb-5 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-xl sm:text-2xl font-bold text-[#113523] mb-3">
                        2. Monitoring Kesehatan Berkala
                    </h2>

                    {{-- Description --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                        Membantu pemilik peternakan memantau kondisi dan perkembangan kambing secara berkala. Informasi kondisi ternak dapat digunakan untuk mengetahui perubahan kesehatan dan perkembangan setiap kambing.
                    </p>
                </div>

                {{-- Checklist 2 Columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-2 border-t border-gray-100 text-xs sm:text-[13px] text-gray-700">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Alarm Pengingat Vaksinasi.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pemantauan kondisi kesehatan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pemantauan perkembangan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Riwayat perubahan kondisi ternak.</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: 3. Manajemen Pakan & Nutrisi -->
            <div id="manajemen-pakan" data-aos="fade-right" class="bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 scroll-mt-28 p-6 sm:p-8 flex flex-col justify-between group">
                <div>
                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-[#1e6642] text-white flex items-center justify-center text-lg shadow-sm mb-5 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-bowl-food"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-xl sm:text-2xl font-bold text-[#113523] mb-3">
                        3. Manajemen Pakan & Nutrisi
                    </h2>

                    {{-- Description --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                        Membantu pemilik peternakan mencatat pemberian pakan harian dan mengelola kebutuhan pakan kambing. Dengan pencatatan yang teratur, pemilik dapat mengetahui jenis dan jumlah pakan yang diberikan kepada ternak.
                    </p>
                </div>

                {{-- Checklist 2 Columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-2 border-t border-gray-100 text-xs sm:text-[13px] text-gray-700">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan jenis pakan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan jumlah pakan harian.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Riwayat pemberian pakan.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pengelolaan persediaan pakan.</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: 4. Riwayat Perawatan & Rekam Medis -->
            <div id="riwayat-perawatan" data-aos="fade-left" data-aos-delay="100" class="bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 scroll-mt-28 p-6 sm:p-8 flex flex-col justify-between group">
                <div>
                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-[#1e6642] text-white flex items-center justify-center text-lg shadow-sm mb-5 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-kit-medical"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-xl sm:text-2xl font-bold text-[#113523] mb-3">
                        4. Riwayat Perawatan & Rekam Medis
                    </h2>

                    {{-- Description --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                        Menyediakan pencatatan riwayat perawatan kambing untuk membantu pemilik mengetahui tindakan perawatan yang telah dilakukan. Seluruh informasi tersimpan secara digital sehingga lebih mudah diperiksa kembali ketika dibutuhkan.
                    </p>
                </div>

                {{-- Checklist 2 Columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-2 border-t border-gray-100 text-xs sm:text-[13px] text-gray-700">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan pemberian vitamin dan obat.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Riwayat pengobatan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan jadwal perawatan.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Riwayat perawatan setiap kambing.</span>
                    </div>
                </div>
            </div>

            <!-- Card 5: 5. Penjualan Kambing & Laporan Transaksi (Full Width Span) -->
            <div id="penjualan-kambing" data-aos="fade-up" class="lg:col-span-2 bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 scroll-mt-28 p-6 sm:p-8 flex flex-col justify-between group">
                <div>
                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-[#1e6642] text-white flex items-center justify-center text-lg shadow-sm mb-5 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-xl sm:text-2xl font-bold text-[#113523] mb-3">
                        5. Penjualan Kambing & Laporan Transaksi
                    </h2>

                    {{-- Description --}}
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                        Membantu pemilik peternakan mencatat aktivitas penjualan kambing dan menyusun laporan peternakan. Data transaksi dapat disimpan dengan rapi sehingga pemilik lebih mudah mengetahui riwayat penjualan dan perkembangan usaha peternakan.
                    </p>
                </div>

                {{-- Checklist 2 Columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-2 border-t border-gray-100 text-xs sm:text-[13px] text-gray-700">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Pencatatan data penjualan kambing.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Riwayat transaksi penjualan.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Rekap jumlah kambing terjual.</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-check text-emerald-600 font-bold text-xs mt-0.5 shrink-0"></i>
                        <span>Laporan peternakan secara berkala.</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================= KALKULATOR PAKAN INTERAKTIF ================= -->
<section id="kalkulator" class="py-16 bg-[#f7faf5] border-t border-emerald-100 scroll-mt-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-100 px-3 py-1 rounded-full">
                SIMULASI DIGITAL
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#112d20] mt-3">Kalkulator Kebutuhan & Biaya Pakan Kambing</h2>
            <p class="text-gray-600 text-sm mt-2">Gunakan alat hitung interaktif di bawah ini untuk merencanakan anggaran peternakan Anda.</p>
        </div>

        <div data-aos="zoom-in" data-aos-delay="100" class="bg-white rounded-3xl shadow-lg border border-emerald-100 p-6 sm:p-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Jumlah Kambing (Ekor)</label>
                    <input type="number" id="calcEkor" value="20" min="1" oninput="hitungLayananPakan()"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-emerald-500 font-bold text-gray-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Rata-rata Berat (Kg)</label>
                    <input type="number" id="calcBerat" value="30" min="10" oninput="hitungLayananPakan()"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-emerald-500 font-bold text-gray-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Harga Konsentrat (Rp/Kg)</label>
                    <input type="number" id="calcHargaKonsentrat" value="3500" min="500" step="100" oninput="hitungLayananPakan()"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-emerald-500 font-bold text-gray-900">
                </div>
            </div>

            <!-- Result Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100 text-center">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
                    <p class="text-xs font-semibold text-emerald-800 uppercase">Kebutuhan Hijauan Harian</p>
                    <p id="resHijauan" class="text-2xl font-black text-[#1e6642] mt-1">60.0 Kg</p>
                    <p class="text-[11px] text-gray-500 mt-1">10% berat badan/ekor</p>
                </div>
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-100">
                    <p class="text-xs font-semibold text-amber-800 uppercase">Kebutuhan Konsentrat Harian</p>
                    <p id="resKonsentrat" class="text-2xl font-black text-amber-700 mt-1">9.0 Kg</p>
                    <p class="text-[11px] text-gray-500 mt-1">1.5% berat badan/ekor</p>
                </div>
                <div class="p-4 rounded-2xl bg-[#0f3b2c] text-white">
                    <p class="text-xs font-semibold text-emerald-200 uppercase">Estimasi Biaya Pakan / Bulan</p>
                    <p id="resBiayaBulan" class="text-2xl font-black text-emerald-300 mt-1">Rp 945.000</p>
                    <p class="text-[11px] text-emerald-100/70 mt-1">Konsentrat 30 hari</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function hitungLayananPakan() {
        const ekor = parseFloat(document.getElementById('calcEkor').value) || 0;
        const berat = parseFloat(document.getElementById('calcBerat').value) || 0;
        const harga = parseFloat(document.getElementById('calcHargaKonsentrat').value) || 0;

        const hijauan = (ekor * berat * 0.10).toFixed(1);
        const konsentrat = (ekor * berat * 0.015).toFixed(1);
        const biayaSebulan = Math.round(konsentrat * harga * 30);

        const resHijauan = document.getElementById('resHijauan');
        const resKonsentrat = document.getElementById('resKonsentrat');
        const resBiaya = document.getElementById('resBiayaBulan');
        resHijauan.innerText = hijauan + ' Kg';
        resKonsentrat.innerText = konsentrat + ' Kg';
        resBiaya.innerText = 'Rp ' + biayaSebulan.toLocaleString('id-ID');
        [resHijauan, resKonsentrat, resBiaya].forEach(function (el) {
            el.classList.remove('motion-value-pop');
            void el.offsetWidth;
            el.classList.add('motion-value-pop');
        });
    }
</script>
@endpush
