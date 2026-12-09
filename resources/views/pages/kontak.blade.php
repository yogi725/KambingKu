@extends('layouts.app')

@section('title', 'Kontak Kami - KambingKu')
@section('meta_description', 'Hubungi tim KambingKu melalui formulir pesan atau WhatsApp untuk konsultasi, demo aplikasi, dan dukungan peternakan Anda.')

@section('content')

<!-- Banner Header -->
<section class="bg-gradient-to-b from-[#f3f8f1] to-white py-14 lg:py-20 border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="motion-badge-pop text-xs font-bold uppercase tracking-wider text-[#206f45] bg-emerald-100/60 px-3.5 py-1 rounded-full">
            HUBUNGI KAMI
        </span>
        <h1 data-mask-text data-mask-onload class="text-3xl sm:text-5xl font-extrabold text-[#112d20] mt-4 tracking-tight">
            Konsultasikan Kebutuhan Peternakan Anda
        </h1>
        <p class="motion-fade-up text-gray-600 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed" style="--fade-delay: 140ms;">
            Tim kami siap membantu Anda mulai dari integrasi sistem informasi, konsultasi nutrisi pakan, hingga pemesanan hewan ternak.
        </p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Interactive Contact Form -->
        <div data-aos="fade-up">
            @include('partials.kirim-pesan-card', [
                'formAction' => route('kontak.kirim'),
            ])
        </div>

        <!-- Direct WhatsApp Quick Banner -->
        <div class="zoom-reveal zoom-delay-1 card-motion mt-8 p-6 rounded-2xl bg-gradient-to-r from-[#0d3527] to-[#1e6642] text-white shadow-lg flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="space-y-1 text-center sm:text-left">
                <div class="flex items-center justify-center sm:justify-start gap-2 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Respon Cepat</span>
                </div>
                <h4 class="text-base font-bold">Butuh Respon Langsung via WhatsApp?</h4>
                <p class="text-xs text-emerald-100/80">Konsultasikan kebutuhan sistem atau peternakan Anda langsung dengan tim kami.</p>
            </div>
            <a href="https://wa.me/6289606925384?text=Halo%20Admin%20KambingKu,%20saya%20ingin%20berkonsultasi." 
               target="_blank" rel="noreferrer"
               class="shrink-0 inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold px-5 py-3 rounded-xl text-xs transition-colors shadow">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Hubungi via WhatsApp</span>
            </a>
        </div>

    </div>
</section>


@endsection
