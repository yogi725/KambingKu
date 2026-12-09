@extends('layouts.app')

@section('title', 'Tentang Kami - KambingKu Digital Farm')
@section('meta_description', 'Kenali visi, misi, dan teknologi KambingKu dalam membantu peternak kambing Indonesia mengelola kandang secara modern dan terintegrasi.')

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-[#f3f8f1] to-white py-14 lg:py-20 border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="motion-badge-pop text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-100/60 px-3.5 py-1 rounded-full">
            TENTANG KAMBINGKU
        </span>
        <h1 data-mask-text data-mask-onload class="text-3xl sm:text-5xl font-extrabold text-[#112d20] mt-4 tracking-tight">
            Mendigitalkan Peternakan Kambing Indonesia
        </h1>
        <p class="motion-fade-up text-gray-600 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed" style="--fade-delay: 140ms;">
            KambingKu hadir sebagai solusi teknologi cerdas untuk membantu peternak mengelola ternak secara efisien, terukur, dan menguntungkan.
        </p>
    </div>
</section>

<!-- Story Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-6 space-y-6 zoom-reveal">
                <div class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700">
                    <i class="fa-solid fa-wheat-awn"></i>
                    <span>Kisah Perjalanan Kami</span>
                </div>
                <h2 class="text-3xl font-extrabold text-[#112d20] leading-tight">
                    Berawal dari Keprihatinan Pencatatan Ternak Konvensional
                </h2>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                    Perjalanan kami berawal dari keprihatinan terhadap pengelolaan dan pencatatan ternak yang masih dilakukan secara konvensional. Banyak peternak masih mengandalkan buku catatan untuk menyimpan informasi jumlah ternak, riwayat kesehatan, pemberian pakan, hingga perkembangannya. Seiring bertambahnya jumlah ternak, berbagai kendala muncul, seperti data sulit ditemukan, catatan hilang atau rusak, serta proses pemantauan yang membutuhkan banyak waktu dan tenaga.
                </p>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                    Dari permasalahan tersebut, kami menyadari pentingnya sistem pengelolaan ternak yang lebih praktis, terstruktur, dan mudah diakses. Kami kemudian menghadirkan solusi digital yang membantu peternak mencatat, memperbarui, dan memantau informasi ternak dengan lebih mudah dan efisien. Bagi kami, teknologi merupakan langkah awal untuk mewujudkan peternakan yang lebih modern, terorganisir, dan berkelanjutan.
                </p>


            </div>

            <div class="lg:col-span-6 zoom-reveal zoom-delay-1">
                <div class="relative">
                    <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white aspect-[4/3] zoom-hover-img-wrap">
                        <img src="{{ asset('images/kambing-makan.jpg') }}?v={{ filemtime(public_path('images/kambing-makan.jpg')) }}"
                            alt="Kambing Sedang Makan di Kandang KambingKu"
                            class="w-full h-full object-cover zoom-hover-img">
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Visi & Misi Section -->
<section class="py-16 bg-[#f7faf5] border-t border-b border-emerald-100 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Visi -->
            <div data-aos="fade-right" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-5 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-[#112d20] mb-3 group-hover:text-[#1e6642] transition-colors">Visi Kami</h3>
                    <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                        Menjadi platform manajemen peternakan kambing nomor satu di Asia Tenggara yang mendorong kemandirian pangan hewani, kesejahteraan peternak rakyat, serta modernisasi peternakan berkelanjutan.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-emerald-700">
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Berdaya Bersama Peternak Lokal</span>
                </div>
            </div>

            <!-- Misi -->
            <div data-aos="fade-left" data-aos-delay="100" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-5 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-[#112d20] mb-3 group-hover:text-[#1e6642] transition-colors">Misi Kami</h3>
                    <ul class="space-y-3 text-sm sm:text-base text-gray-600">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-600 mt-1 shrink-0"></i>
                            <span>Membantu peternak mencatat dan menyimpan data ternak dengan mudah dan rapi.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-600 mt-1 shrink-0"></i>
                            <span>Membuat pengelolaan ternak lebih praktis dan efisien.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-600 mt-1 shrink-0"></i>
                            <span>Memanfaatkan teknologi untuk mewujudkan peternakan yang lebih modern dan terarah.</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-emerald-700">
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Terdokumentasi & Transparan</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Nilai-Nilai Utama -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-50 px-3 py-1 rounded-full">
                NILAI UTAMA
            </span>
            <h2 class="text-3xl font-extrabold text-[#112d20] mt-3">Prinsip yang Kami Junjung Tinggi</h2>
            <div class="w-12 h-1 bg-[#206f45] mx-auto rounded-full mt-3"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <div data-aos="fade-up" data-aos-delay="0" class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 text-center group flex flex-col justify-start">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-4 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <h4 class="font-bold text-[#112d20] text-base mb-2 group-hover:text-[#1e6642] transition-colors">Keberlanjutan</h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Menerapkan peternakan ramah lingkungan melalui pemanfaatan pakan alami dan pengelolaan limbah ternak secara teratur.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 text-center group flex flex-col justify-start">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-4 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-shield-heart"></i>
                </div>
                <h4 class="font-bold text-[#112d20] text-base mb-2 group-hover:text-[#1e6642] transition-colors">Kesejahteraan Hewan</h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Mengutamakan kenyamanan kandang, pemberian nutrisi seimbang, serta pemantauan kesehatan dan penanganan medis kambing.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="200" class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 text-center group flex flex-col justify-start">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-4 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h4 class="font-bold text-[#112d20] text-base mb-2 group-hover:text-[#1e6642] transition-colors">Transparansi</h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Menyediakan informasi data kambing, silsilah, riwayat kesehatan, dan vaksinasi secara jelas dan transparan.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100 hover:border-emerald-300 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 text-center group flex flex-col justify-start">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-[#1e6642] flex items-center justify-center text-xl mb-4 group-hover:bg-[#1e6642] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h4 class="font-bold text-[#112d20] text-base mb-2 group-hover:text-[#1e6642] transition-colors">Kemudahan Teknologi</h4>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Menghadirkan antarmuka sederhana dan mudah digunakan, sehingga pengelolaan peternakan dapat dilakukan langsung melalui smartphone.
                </p>
            </div>

        </div>
    </div>
</section>



@endsection