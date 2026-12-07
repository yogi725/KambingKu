@extends('layouts.app')

@section('title', 'Masuk ke Sistem - KambingKu')

@section('content')
<section class="min-h-[85vh] flex items-center justify-center py-12 px-4 bg-gradient-to-br from-[#f8fbf6] via-[#f1f7ef] to-[#e8f3e5]">
    <div class="max-w-md w-full bg-white rounded-3xl p-7 sm:p-9 shadow-xl border border-gray-100">
        
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto mb-3 bg-emerald-50 rounded-2xl p-2.5 border border-emerald-100 flex items-center justify-center shadow-xs">
                <img src="{{ asset('images/logo-icon.png') }}" alt="KambingKu Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-2xl font-extrabold text-[#112d20]">Masuk ke KambingKu</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola peternakan kambing Anda secara modern & efisien</p>
        </div>

        {{-- Success Banner Alert (e.g. setelah reset password berhasil) --}}
        @if (session('success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-left animate-in fade-in">
            <div class="text-emerald-600 mt-0.5 text-base shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-bold text-emerald-900">Berhasil</h4>
                <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        {{-- Error Banner Alert (Matches Design) --}}
        @if($errors->any())
        <div id="authErrorAlert" class="mb-5 p-3.5 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-3 text-left animate-in fade-in">
            <div id="authErrorIcon" class="text-red-500 mt-0.5 text-base shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1">
                <h4 id="authErrorHeading" class="text-xs font-bold text-red-800">
                    {{ session('throttle_seconds') ? 'Percobaan Login Terbatas' : 'Gagal masuk' }}
                </h4>
                <p id="authErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">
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

        {{-- Client-side error banner placeholder (if needed) --}}
        <div id="clientErrorBanner" class="hidden mb-5 p-3.5 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-3 text-left animate-in fade-in">
            <div class="text-red-500 mt-0.5 text-base shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-bold text-red-800">Gagal masuk</h4>
                <p id="clientErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">
                    Email/username atau password yang Anda masukkan salah.
                </p>
            </div>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4" id="loginPageForm">
            @csrf

            {{-- Input Email / Username --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" id="email" name="email" required value="{{ old('email') }}" placeholder="Masukkan email atau username" 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->any() ? 'border-red-400 bg-red-50/15 focus:border-red-500 focus:ring-red-100 ring-1 ring-red-400/40' : 'border-slate-200 focus:border-[#1e6642] focus:ring-emerald-100' }} focus:ring-2 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                </div>
            </div>

            {{-- Input Password --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password"
                           class="w-full pl-10 pr-10 py-2.5 rounded-xl border {{ $errors->any() ? 'border-red-400 bg-red-50/15 focus:border-red-500 focus:ring-red-100 ring-1 ring-red-400/40' : 'border-slate-200 focus:border-[#1e6642] focus:ring-emerald-100' }} focus:ring-2 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password', 'eyeIconLogin')" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                        <i id="eyeIconLogin" class="fa-solid fa-eye-slash text-sm"></i>
                    </button>
                </div>
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between text-xs pt-0.5">
                <label class="flex items-center text-slate-700 cursor-pointer select-none">
                    <input type="checkbox" name="remember" checked class="w-4 h-4 text-[#1e6642] focus:ring-emerald-500 rounded border-slate-300">
                    <span class="ml-2">Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-emerald-700 hover:text-emerald-800 font-semibold transition-colors">
                    Lupa password?
                </a>
            </div>

            {{-- Submit Button --}}
            <button type="submit" id="loginSubmitBtn"
                    class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                <span id="loginSubmitBtnText">Masuk</span>
                <i id="loginSubmitBtnIcon" class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>

        {{-- Divider --}}
        <div class="relative my-5 text-center">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200"></div>
            </div>
            <span class="relative bg-white px-3 text-xs text-slate-400 font-medium">atau masuk dengan</span>
        </div>

        {{-- Social Login Buttons (Google & Facebook) --}}
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('auth.google') }}" onclick="openOAuthPopup(this.href); return false;"
               class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-all shadow-2xs cursor-pointer">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.17 0 9.99 0 12s.45 3.83 1.25 5.42l4.03-3.15z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                </svg>
                <span>Google</span>
            </a>
            <a href="{{ route('auth.facebook') }}" onclick="openOAuthPopup(this.href); return false;"
               class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-all shadow-2xs cursor-pointer">
                <svg class="w-4 h-4 text-[#1877F2] fill-current shrink-0" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <span>Facebook</span>
            </a>
        </div>

        {{-- Footer Link --}}
        <div class="text-center text-xs text-slate-600 mt-6 pt-4 border-t border-slate-100">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-emerald-700 font-bold hover:underline">Daftar di sini</a>
        </div>

        <script>
            function togglePasswordVisibility(inputId, iconId) {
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

            document.getElementById('loginPageForm')?.addEventListener('submit', function(e) {
                var emailInput = document.getElementById('email');
                var passwordInput = document.getElementById('password');
                var clientBanner = document.getElementById('clientErrorBanner');
                var clientMsg = document.getElementById('clientErrorMessage');
                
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

            function openOAuthPopup(url) {
                var w = 520;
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

            @if(session('throttle_seconds'))
            (function() {
                var remaining = {{ (int) session('throttle_seconds') }};
                var msgEl = document.getElementById('authErrorMessage');
                var headingEl = document.getElementById('authErrorHeading');
                var alertEl = document.getElementById('authErrorAlert');
                var iconEl = document.getElementById('authErrorIcon');
                var btn = document.getElementById('loginSubmitBtn');
                var btnText = document.getElementById('loginSubmitBtnText');
                var btnIcon = document.getElementById('loginSubmitBtnIcon');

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

                function updateCountdown() {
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

                updateCountdown();

                var timer = setInterval(function() {
                    remaining--;
                    if (remaining > 0) {
                        updateCountdown();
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
                            alertEl.className = 'mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-left animate-in fade-in';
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
        </script>

    </div>
</section>
@endsection
