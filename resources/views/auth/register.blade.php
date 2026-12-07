@extends('layouts.app')
@section('title', 'Daftar Akun - KambingKu')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-emerald-50 flex items-center justify-center py-12 px-4">
    <div id="pageRegisterCard" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-xl border border-gray-100 relative transition-all">

        <!-- TAHAP 1: FORM DATA DIRI (TANPA PASSWORD) -->
        <div id="pageCardRegStep1">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto mb-3 bg-emerald-50 rounded-2xl p-2.5 border border-emerald-100 flex items-center justify-center shadow-xs">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-bold text-[#113523]">Daftar Akun Peternak</h1>
                <p class="text-xs text-gray-500 mt-1">Gabung bersama 500+ peternak modern di Indonesia</p>
            </div>

            {{-- Alert Error Step 1 --}}
            <div id="pageRegStep1ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Pendaftaran Gagal</h4>
                    <p id="pageRegStep1ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="pageFormRegStep1" action="{{ route('register.otp.send') }}" method="POST" onsubmit="pageHandleRegisterSendOtp(event)" class="space-y-3.5">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label for="page_reg_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" id="page_reg_name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="page_reg_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" id="page_reg_email" name="email" value="{{ old('email') }}" required placeholder="nama@gmail.com"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="page_reg_no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="tel" id="page_reg_no_hp" name="no_hp" value="{{ old('no_hp') }}" required placeholder="081234567890"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="page_reg_alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Lokasi Kandang <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <input type="text" id="page_reg_alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Kecamatan, Kabupaten / Kota"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                    </div>
                </div>

                <button type="submit" id="pageBtnSubmitRegStep1" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span id="pageBtnSubmitRegStep1Text">Lanjutkan & Kirim OTP</span>
                    <i id="pageBtnSubmitRegStep1Icon" class="fa-solid fa-paper-plane text-xs"></i>
                    <i id="pageBtnSubmitRegStep1Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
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
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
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
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-emerald-700 font-bold hover:underline">Masuk di sini</a>
            </div>
        </div>

        <!-- TAHAP 2: MASUKKAN KODE OTP REGISTRASI (CARD 2) -->
        <div id="pageCardRegStep2" class="hidden">
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h2 class="text-2xl font-bold text-[#113523]">Masukkan Kode OTP</h2>
                <p class="text-xs text-gray-500 mt-1">Kami telah mengirimkan kode OTP ke email Anda</p>
                <p class="text-xs font-bold text-slate-800 mt-0.5 break-all" id="pageRegOtpDisplayEmail">nama@email.com</p>
            </div>

            {{-- Alert Error Step 2 --}}
            <div id="pageRegStep2ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Verifikasi Gagal</h4>
                    <p id="pageRegStep2ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="pageFormRegStep2" action="{{ route('register.otp.verify') }}" method="POST" onsubmit="pageHandleRegisterVerifyOtp(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="page_reg_otp_email_hidden" name="email" value="{{ old('email') }}">
                <input type="hidden" id="page_reg_otp_code_hidden" name="otp" value="">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Kode OTP</label>
                    <div class="grid grid-cols-6 gap-2 sm:gap-2.5" id="pageRegOtpBoxContainer">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="0" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="1" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="2" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="3" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="4" autocomplete="off">
                        <input type="text" maxlength="1" inputmode="numeric" class="page-reg-otp-box-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" data-idx="5" autocomplete="off">
                    </div>
                </div>

                {{-- Timer Countdown --}}
                <div class="flex items-center justify-center gap-1.5 text-xs text-[#1e6642] font-semibold my-2">
                    <i class="fa-regular fa-clock text-sm"></i>
                    <span>Kode OTP akan kadaluarsa dalam <span id="pageRegOtpTimerDisplay" class="font-bold">02:59</span></span>
                </div>

                <button type="submit" id="pageBtnSubmitRegStep2" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="pageBtnSubmitRegStep2Text">Verifikasi</span>
                    <i id="pageBtnSubmitRegStep2Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            {{-- Resend Footer & Back Link --}}
            <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4 space-y-2">
                <div>
                    Tidak menerima kode? 
                    <button type="button" onclick="pageHandleRegisterResendOtp()" id="pageBtnRegResendOtpText" class="text-emerald-700 font-bold hover:underline cursor-pointer ml-1">
                        Kirim ulang kode
                    </button>
                </div>
                <div>
                    <button type="button" onclick="pageSwitchRegisterStep(1)" class="text-slate-500 hover:text-slate-800 hover:underline cursor-pointer inline-flex items-center gap-1 text-[11px]">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i> Ubah data diri / email
                    </button>
                </div>
            </div>
        </div>

        <!-- TAHAP 3: BUAT SANDI BARU & SELESAIKAN PENDAFTARAN (CARD 3) -->
        <div id="pageCardRegStep3" class="hidden">
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h2 class="text-2xl font-bold text-[#113523]">Buat Sandi Baru</h2>
                <p class="text-xs text-gray-500 mt-1">Tentukan sandi baru Anda untuk melanjutkan akun</p>
            </div>

            {{-- Alert Error Step 3 --}}
            <div id="pageRegStep3ErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Pendaftaran Gagal</h4>
                    <p id="pageRegStep3ErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="pageFormRegStep3" action="{{ route('register.post') }}" method="POST" onsubmit="pageHandleRegisterSubmit(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="page_reg_final_email" name="email" value="{{ old('email') }}">
                <input type="hidden" id="page_reg_final_otp" name="otp" value="">

                {{-- Sandi Baru --}}
                <div>
                    <label for="page_reg_final_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="page_reg_final_password" name="password" required minlength="8" placeholder="Masukkan sandi baru"
                               oninput="pageCheckRegPasswordStrength(this.value)"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="pageTogglePasswordVisibility('page_reg_final_password', 'pageEyeIcon1')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="pageEyeIcon1" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>

                    {{-- 4-Bar Password Strength Indicator --}}
                    <div class="mt-2.5 space-y-1.5">
                        <div class="grid grid-cols-4 gap-1.5">
                            <div id="pageRegBarStrength1" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="pageRegBarStrength2" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="pageRegBarStrength3" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="pageRegBarStrength4" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                        </div>
                        <p class="text-[11px] text-gray-400">Minimal 8 karakter, kombinasi huruf dan angka</p>
                    </div>
                </div>

                {{-- Konfirmasi Sandi Baru --}}
                <div>
                    <label for="page_reg_final_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <input type="password" id="page_reg_final_password_confirmation" name="password_confirmation" required minlength="8" placeholder="Konfirmasi sandi baru"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="pageTogglePasswordVisibility('page_reg_final_password_confirmation', 'pageEyeIcon2')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="pageEyeIcon2" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="pageBtnSubmitRegStep3" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="pageBtnSubmitRegStep3Text">Simpan Sandi Baru & Buat Akun</span>
                    <i id="pageBtnSubmitRegStep3Icon" class="fa-solid fa-user-check text-xs"></i>
                    <i id="pageBtnSubmitRegStep3Spinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-emerald-700 font-bold hover:underline">Masuk di sini</a>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
    var pageRegOtpTimerInterval = null;

    function pageSwitchRegisterStep(step) {
        var s1 = document.getElementById('pageCardRegStep1');
        var s2 = document.getElementById('pageCardRegStep2');
        var s3 = document.getElementById('pageCardRegStep3');
        if (!s1 || !s2 || !s3) return;

        s1.classList.add('hidden');
        s2.classList.add('hidden');
        s3.classList.add('hidden');

        if (step === 1) {
            s1.classList.remove('hidden');
        } else if (step === 2) {
            s2.classList.remove('hidden');
            pageStartRegOtpCountdownTimer(179);
            setTimeout(pageFocusFirstRegOtpBox, 100);
        } else if (step === 3) {
            s3.classList.remove('hidden');
            setTimeout(function() {
                var p = document.getElementById('page_reg_final_password');
                if (p) p.focus();
            }, 100);
        }
    }

    function pageStartRegOtpCountdownTimer(durationSeconds) {
        if (pageRegOtpTimerInterval) clearInterval(pageRegOtpTimerInterval);
        var timerDisplay = document.getElementById('pageRegOtpTimerDisplay');
        if (!timerDisplay) return;

        var remaining = durationSeconds || 179;
        function updateDisplay() {
            var m = Math.floor(remaining / 60);
            var s = remaining % 60;
            var mStr = m < 10 ? '0' + m : m;
            var sStr = s < 10 ? '0' + s : s;
            timerDisplay.textContent = mStr + ':' + sStr;

            if (remaining <= 0) {
                clearInterval(pageRegOtpTimerInterval);
                timerDisplay.textContent = '00:00 (Kedaluwarsa)';
            }
            remaining--;
        }
        updateDisplay();
        pageRegOtpTimerInterval = setInterval(updateDisplay, 1000);
    }

    function pageInitRegOtpBoxes() {
        var container = document.getElementById('pageRegOtpBoxContainer');
        if (!container) return;
        var boxes = container.querySelectorAll('.page-reg-otp-box-digit');

        boxes.forEach(function(box, index) {
            box.addEventListener('input', function(e) {
                var val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val ? val.charAt(val.length - 1) : '';

                pageUpdateFullRegOtpCode();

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
                pageUpdateFullRegOtpCode();
                var focusIdx = Math.min(pasteData.length, boxes.length - 1);
                boxes[focusIdx].focus();
            });
        });
    }

    function pageUpdateFullRegOtpCode() {
        var container = document.getElementById('pageRegOtpBoxContainer');
        if (!container) return;
        var boxes = container.querySelectorAll('.page-reg-otp-box-digit');
        var full = '';
        boxes.forEach(function(b) { full += b.value || ''; });
        var codeInput = document.getElementById('page_reg_otp_code_hidden');
        if (codeInput) codeInput.value = full;
    }

    function pageFocusFirstRegOtpBox() {
        var firstBox = document.querySelector('#pageRegOtpBoxContainer .page-reg-otp-box-digit');
        if (firstBox) firstBox.focus();
    }

    function pageCheckRegPasswordStrength(val) {
        var b1 = document.getElementById('pageRegBarStrength1');
        var b2 = document.getElementById('pageRegBarStrength2');
        var b3 = document.getElementById('pageRegBarStrength3');
        var b4 = document.getElementById('pageRegBarStrength4');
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

    function pageHandleRegisterSendOtp(e) {
        e.preventDefault();
        var form = document.getElementById('pageFormRegStep1');
        var name = document.getElementById('page_reg_name').value.trim();
        var email = document.getElementById('page_reg_email').value.trim();
        var noHp = document.getElementById('page_reg_no_hp').value.trim();
        var alamat = document.getElementById('page_reg_alamat').value.trim();

        var btnText = document.getElementById('pageBtnSubmitRegStep1Text');
        var btnIcon = document.getElementById('pageBtnSubmitRegStep1Icon');
        var btnSpinner = document.getElementById('pageBtnSubmitRegStep1Spinner');
        var errorAlert = document.getElementById('pageRegStep1ErrorAlert');
        var errorMsg = document.getElementById('pageRegStep1ErrorMessage');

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
                alamat: alamat
            })
        })
        .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
        .then(function(result) {
            if (btnText) btnText.textContent = 'Lanjutkan & Kirim OTP';
            if (btnIcon) btnIcon.classList.remove('hidden');
            if (btnSpinner) btnSpinner.classList.add('hidden');

            if (result.ok && result.data.success) {
                var displayEmail = document.getElementById('pageRegOtpDisplayEmail');
                if (displayEmail) displayEmail.textContent = email;
                var hiddenEmailOtp = document.getElementById('page_reg_otp_email_hidden');
                if (hiddenEmailOtp) hiddenEmailOtp.value = email;
                var hiddenEmailFinal = document.getElementById('page_reg_final_email');
                if (hiddenEmailFinal) hiddenEmailFinal.value = email;

                pageSwitchRegisterStep(2);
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

    function pageHandleRegisterVerifyOtp(e) {
        e.preventDefault();
        pageUpdateFullRegOtpCode();
        var otp = document.getElementById('page_reg_otp_code_hidden').value.trim();
        var email = document.getElementById('page_reg_otp_email_hidden').value.trim();
        var btnText = document.getElementById('pageBtnSubmitRegStep2Text');
        var btnSpinner = document.getElementById('pageBtnSubmitRegStep2Spinner');
        var errorAlert = document.getElementById('pageRegStep2ErrorAlert');
        var errorMsg = document.getElementById('pageRegStep2ErrorMessage');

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
            body: JSON.stringify({ email: email, otp: otp })
        })
        .then(function(res) { return res.json().then(function(data) { return { status: res.status, ok: res.ok, data: data }; }); })
        .then(function(result) {
            if (btnText) btnText.textContent = 'Verifikasi';
            if (btnSpinner) btnSpinner.classList.add('hidden');

            if (result.ok && result.data.success) {
                var hiddenFinalOtp = document.getElementById('page_reg_final_otp');
                if (hiddenFinalOtp) hiddenFinalOtp.value = otp;
                var hiddenFinalEmail = document.getElementById('page_reg_final_email');
                if (hiddenFinalEmail) hiddenFinalEmail.value = email;

                pageSwitchRegisterStep(3);
            } else {
                if (errorAlert) errorAlert.classList.remove('hidden');
                var msg = result.data.message || 'Kode OTP salah.';
                if (result.data.errors && result.data.errors.otp) {
                    msg = result.data.errors.otp[0];
                }
                if (errorMsg) errorMsg.textContent = msg;

                // Otomatis kosongkan kotak OTP dan fokus ke kotak pertama
                var container = document.getElementById('pageRegOtpBoxContainer');
                if (container) {
                    var boxes = container.querySelectorAll('.page-reg-otp-box-digit');
                    boxes.forEach(function(b) { b.value = ''; });
                    pageUpdateFullRegOtpCode();
                    if (boxes.length > 0) boxes[0].focus();
                }
            }
        })
        .catch(function(err) {
            if (btnText) btnText.textContent = 'Verifikasi';
            if (btnSpinner) btnSpinner.classList.add('hidden');
            var form = document.getElementById('pageFormRegStep2');
            if (form) form.submit();
        });
    }

    function pageHandleRegisterSubmit(e) {
        e.preventDefault();
        var form = document.getElementById('pageFormRegStep3');
        var email = document.getElementById('page_reg_final_email').value.trim();
        var otp = document.getElementById('page_reg_final_otp').value.trim();
        var password = document.getElementById('page_reg_final_password').value;
        var confirmPassword = document.getElementById('page_reg_final_password_confirmation').value;
        var btnText = document.getElementById('pageBtnSubmitRegStep3Text');
        var btnIcon = document.getElementById('pageBtnSubmitRegStep3Icon');
        var btnSpinner = document.getElementById('pageBtnSubmitRegStep3Spinner');
        var errorAlert = document.getElementById('pageRegStep3ErrorAlert');
        var errorMsg = document.getElementById('pageRegStep3ErrorMessage');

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
                password_confirmation: confirmPassword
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

    function pageHandleRegisterResendOtp() {
        var email = document.getElementById('page_reg_otp_email_hidden')?.value || document.getElementById('page_reg_email')?.value;
        var name = document.getElementById('page_reg_name')?.value || 'Peternak';
        var noHp = document.getElementById('page_reg_no_hp')?.value || '-';
        var alamat = document.getElementById('page_reg_alamat')?.value || '';
        var resendBtn = document.getElementById('pageBtnRegResendOtpText');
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
                alamat: alamat
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
            pageStartRegOtpCountdownTimer(179);
            var container = document.getElementById('pageRegOtpBoxContainer');
            if (container) {
                container.querySelectorAll('.page-reg-otp-box-digit').forEach(function(b) { b.value = ''; });
                pageFocusFirstRegOtpBox();
            }
            alert('Kode OTP baru telah berhasil dikirimkan ke email Anda!');
        })
        .catch(function(err) {
            if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
        });
    }

    function pageTogglePasswordVisibility(inputId, iconId) {
        var input = document.getElementById(inputId);
        var icon = document.getElementById(iconId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        pageInitRegOtpBoxes();
    });
</script>
@endpush
@endsection
