@extends('layouts.app')

@section('title', 'Lupa Kata Sandi - KambingKu')

@section('content')
<section class="min-h-[85vh] flex items-center justify-center py-12 px-4 bg-gradient-to-br from-[#f8fbf6] via-[#f1f7ef] to-[#e8f3e5]">
    <div class="max-w-md w-full bg-white rounded-3xl p-7 sm:p-9 shadow-xl border border-gray-100">
        
        {{-- Header & Logo --}}
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto mb-3 bg-emerald-50 rounded-2xl p-2.5 border border-emerald-100 flex items-center justify-center shadow-xs">
                <img src="{{ asset('images/logo-icon.png') }}" alt="KambingKu Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-2xl font-extrabold text-[#112d20]">Lupa Kata Sandi?</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1 leading-relaxed">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan kode verifikasi (OTP) 6 digit untuk mengatur ulang kata sandi Anda.
            </p>
        </div>

        {{-- Success Status Alert --}}
        @if (session('status'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-left animate-in fade-in">
            <div class="text-emerald-600 mt-0.5 text-base shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-bold text-emerald-900">Kode OTP Berhasil Dikirim</h4>
                <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">{{ session('status') }}</p>
            </div>
        </div>
        @endif

        {{-- Error Alert --}}
        @if($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-3 text-left animate-in fade-in">
            <div class="text-red-500 mt-0.5 text-base shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-bold text-red-800">Permintaan Gagal</h4>
                <p class="text-xs text-red-600 mt-0.5 leading-relaxed">{{ $errors->first() }}</p>
            </div>
        </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Terdaftar</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email" required autofocus value="{{ old('email') }}" placeholder="nama@email.com" 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-400 bg-red-50/15 focus:border-red-500 focus:ring-red-100 ring-1 ring-red-400/40' : 'border-slate-200 focus:border-[#1e6642] focus:ring-emerald-100' }} focus:ring-2 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                </div>
                @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
                    class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                <span>Kirim Kode OTP</span>
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>

        {{-- Connected Navigation Links (Nyambung ke Login & Register) --}}
        <div class="mt-6 pt-4 border-t border-gray-100 space-y-2">
            <div class="text-center text-xs text-gray-500">
                Ingat kata sandi Anda? 
                <a href="{{ route('login') }}" onclick="if(document.getElementById('loginModal')){openModal('loginModal');return false;}" class="text-emerald-700 font-bold hover:underline inline-flex items-center gap-1 ml-1">
                    <span>Masuk di sini</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
                <a href="{{ route('register') }}" onclick="if(document.getElementById('registerModal')){openModal('registerModal');return false;}" class="text-emerald-700 hover:underline">
                    Daftar akun baru
                </a>
                <a href="{{ route('password.reset') }}" onclick="if(document.getElementById('resetPasswordModal')){openModal('resetPasswordModal');return false;}" class="text-emerald-700 hover:underline">
                    Sudah punya kode OTP?
                </a>
            </div>
        </div>

    </div>
</section>
@endsection
