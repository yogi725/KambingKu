@extends('layouts.app')

@section('title', 'Verifikasi OTP & Reset Kata Sandi - KambingKu')

@section('content')
<section class="min-h-[85vh] flex items-center justify-center py-10 px-4 bg-gradient-to-br from-[#f8fbf6] via-[#f1f7ef] to-[#e8f3e5]">
    <div class="max-w-md w-full">

        {{-- ================= CARD STEP 2: MASUKKAN KODE OTP ================= --}}
        <div id="pageCardOtp" class="{{ request('step') === 'new_password' ? 'hidden' : 'block' }} bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-100 animate-in fade-in">
            {{-- Header Badge dengan Ikon Kunci Hijau & Sparkle --}}
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h1 class="text-2xl font-bold text-[#113523]">Masukkan Kode OTP</h1>
                <p class="text-xs text-gray-500 mt-1">Kami telah mengirimkan kode OTP ke email Anda</p>
                <p class="text-xs font-bold text-slate-800 mt-0.5 break-all" id="pageDisplayEmail">{{ $email ?: 'nama@email.com' }}</p>
            </div>

            {{-- Error Banner Alert --}}
            <div id="pageOtpErrorAlert" class="{{ $errors->has('otp') ? 'flex' : 'hidden' }} mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Verifikasi Gagal</h4>
                    <p id="pageOtpErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed">
                        {{ $errors->first('otp') ?: 'Kode OTP yang Anda masukkan salah.' }}
                    </p>
                </div>
            </div>

            <form id="pageOtpVerifyForm" action="{{ route('password.otp.verify') }}" method="POST" onsubmit="handlePageVerifyOtp(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="page_otp_email" name="email" value="{{ old('email', $email) }}">
                <input type="hidden" id="page_otp_full" name="otp" value="{{ old('otp') }}">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Kode OTP</label>
                    <div class="grid grid-cols-6 gap-2 sm:gap-2.5" id="pageOtpBoxContainer">
                        @for($i = 0; $i < 6; $i++)
                            <input type="text" maxlength="1" inputmode="numeric" 
                                   class="page-otp-digit w-full aspect-square text-center text-xl sm:text-2xl font-bold rounded-2xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-slate-800 transition-all shadow-xs" 
                                   data-idx="{{ $i }}" {{ $i === 0 ? 'autofocus' : '' }} autocomplete="off">
                        @endfor
                    </div>
                </div>

                {{-- Timer Countdown --}}
                <div class="flex items-center justify-center gap-1.5 text-xs text-[#1e6642] font-semibold my-2">
                    <i class="fa-regular fa-clock text-sm"></i>
                    <span>Kode OTP akan kadaluarsa dalam <span id="pageOtpCountdownTimer" class="font-bold">02:59</span></span>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="btnPageSubmitOtp" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-1">
                    <span id="btnPageSubmitOtpText">Verifikasi</span>
                    <i id="btnPageSubmitOtpSpinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            {{-- Resend Footer --}}
            <div class="text-center text-xs text-gray-500 pt-4 border-t border-gray-100 mt-4">
                Tidak menerima kode? 
                <button type="button" onclick="handlePageResendOtp()" id="btnPageResendOtp" class="text-emerald-700 font-bold hover:underline cursor-pointer ml-1">
                    Kirim ulang kode
                </button>
            </div>

            {{-- Nav Links --}}
            <div class="mt-3.5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <a href="{{ route('password.request') }}" class="text-emerald-700 font-semibold hover:underline inline-flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Ubah email</span>
                </a>
                <a href="{{ route('login') }}" class="text-emerald-700 font-semibold hover:underline">
                    Kembali ke Masuk
                </a>
            </div>
        </div>

        {{-- ================= CARD STEP 3: BUAT SANDI BARU ================= --}}
        <div id="pageCardNewPassword" class="{{ request('step') === 'new_password' ? 'block' : 'hidden' }} bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-100 animate-in fade-in">
            {{-- Header Badge dengan Ikon Kunci Hijau & Sparkle --}}
            <div class="text-center mb-5">
                <div class="relative w-14 h-14 mx-auto mb-3.5 flex items-center justify-center">
                    <div class="w-14 h-14 bg-emerald-100/70 rounded-full flex items-center justify-center shadow-xs">
                        <i class="fa-solid fa-shield-halved text-[#113523] text-2xl"></i>
                    </div>
                    <span class="absolute -top-1 -right-0.5 text-emerald-800 text-sm font-bold animate-pulse">✦</span>
                </div>
                <h2 class="text-2xl font-bold text-[#113523]">Buat Sandi Baru</h2>
                <p class="text-xs text-gray-500 mt-1">Masukkan sandi baru Anda untuk melanjutkan akun</p>
            </div>

            {{-- Error Banner Alert --}}
            @if($errors->any() && request('step') === 'new_password')
            <div class="mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Gagal Menyimpan Sandi</h4>
                    <p class="text-xs text-red-600 mt-0.5 leading-relaxed">{{ $errors->first() }}</p>
                </div>
            </div>
            @endif

            <div id="pageNewPasswordErrorAlert" class="hidden mb-4 p-3 rounded-xl bg-red-50/90 border border-red-200 flex items-start gap-2.5 text-left animate-in fade-in">
                <div class="text-red-500 mt-0.5 text-sm shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-xs font-bold text-red-800">Gagal Menyimpan Sandi</h4>
                    <p id="pageNewPasswordErrorMessage" class="text-xs text-red-600 mt-0.5 leading-relaxed"></p>
                </div>
            </div>

            <form id="pageNewPasswordForm" action="{{ route('password.update') }}" method="POST" onsubmit="handlePageNewPassword(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="page_new_pwd_email" name="email" value="{{ old('email', $email) }}">
                <input type="hidden" id="page_new_pwd_otp" name="otp" value="{{ old('otp', session('otp_verified_token')) }}">

                {{-- Sandi Baru --}}
                <div>
                    <label for="page_input_new_pwd" class="block text-xs font-semibold text-slate-700 mb-1.5">Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="page_input_new_pwd" name="password" required minlength="8" placeholder="Masukkan sandi baru"
                               oninput="checkPagePasswordStrength(this.value)"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility('page_input_new_pwd', 'pageEyeNewPwd')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="pageEyeNewPwd" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>

                    {{-- 4-Bar Password Strength Indicator --}}
                    <div class="grid grid-cols-4 gap-1.5 mt-2.5 mb-1.5">
                        <div id="pageBarStrength1" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="pageBarStrength2" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="pageBarStrength3" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="pageBarStrength4" class="h-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                    </div>
                    <p class="text-[11px] text-slate-500">Minimal 8 karakter, kombinasi huruf dan angka</p>
                </div>

                {{-- Konfirmasi Sandi Baru --}}
                <div>
                    <label for="page_input_confirm_pwd" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-700 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="page_input_confirm_pwd" name="password_confirmation" required minlength="8" placeholder="Konfirmasi sandi baru"
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 focus:border-[#1e6642] focus:ring-2 focus:ring-emerald-100 focus:outline-none text-sm text-slate-800 placeholder-slate-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility('page_input_confirm_pwd', 'pageEyeConfirmPwd')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer" title="Lihat/Sembunyikan password">
                            <i id="pageEyeConfirmPwd" class="fa-solid fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="btnPageSubmitNewPwd" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-2xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span id="btnPageSubmitNewPwdText">Simpan Sandi Baru</span>
                    <i id="btnPageSubmitNewPwdSpinner" class="fa-solid fa-spinner fa-spin hidden text-xs"></i>
                </button>
            </form>

            {{-- Nav Links --}}
            <div class="mt-3.5 pt-3 border-t border-gray-100 text-center text-xs text-gray-500">
                Batal mengatur ulang? 
                <a href="{{ route('login') }}" class="text-emerald-700 font-semibold hover:underline ml-1">
                    Kembali ke Masuk
                </a>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
    // ================= PAGE OTP 6-BOX INTERACTION =================
    var pageOtpTimerInterval = null;

    function startPageOtpTimer(duration) {
        if (pageOtpTimerInterval) clearInterval(pageOtpTimerInterval);
        var timerDisplay = document.getElementById('pageOtpCountdownTimer');
        if (!timerDisplay) return;

        var remaining = duration || 179;
        function updateDisplay() {
            var m = Math.floor(remaining / 60);
            var s = remaining % 60;
            var mStr = m < 10 ? '0' + m : m;
            var sStr = s < 10 ? '0' + s : s;
            timerDisplay.textContent = mStr + ':' + sStr;

            if (remaining <= 0) {
                clearInterval(pageOtpTimerInterval);
                timerDisplay.textContent = '00:00 (Kedaluwarsa)';
            }
            remaining--;
        }
        updateDisplay();
        pageOtpTimerInterval = setInterval(updateDisplay, 1000);
    }

    function initPageOtpBoxes() {
        var container = document.getElementById('pageOtpBoxContainer');
        if (!container) return;
        var boxes = container.querySelectorAll('.page-otp-digit');

        boxes.forEach(function(box, index) {
            box.addEventListener('input', function(e) {
                var val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val ? val.charAt(val.length - 1) : '';

                updatePageFullOtp();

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
                updatePageFullOtp();
                var focusIdx = Math.min(pasteData.length, boxes.length - 1);
                boxes[focusIdx].focus();
            });
        });

        startPageOtpTimer(179);
    }

    function updatePageFullOtp() {
        var container = document.getElementById('pageOtpBoxContainer');
        if (!container) return;
        var boxes = container.querySelectorAll('.page-otp-digit');
        var full = '';
        boxes.forEach(function(b) { full += b.value || ''; });
        var codeInput = document.getElementById('page_otp_full');
        if (codeInput) codeInput.value = full;
    }

    function handlePageVerifyOtp(e) {
        e.preventDefault();
        updatePageFullOtp();
        var otp = document.getElementById('page_otp_full').value.trim();
        var email = document.getElementById('page_otp_email').value.trim();
        var btnText = document.getElementById('btnPageSubmitOtpText');
        var btnSpinner = document.getElementById('btnPageSubmitOtpSpinner');
        var errorAlert = document.getElementById('pageOtpErrorAlert');
        var errorMsg = document.getElementById('pageOtpErrorMessage');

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
            body: JSON.stringify({ email: email, otp: otp })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
            if (btnText) btnText.textContent = 'Verifikasi';
            if (btnSpinner) btnSpinner.classList.add('hidden');

            if (result.ok && result.data.success) {
                // Switch ke Card Step 3
                document.getElementById('pageCardOtp').classList.add('hidden');
                document.getElementById('pageCardNewPassword').classList.remove('hidden');
                document.getElementById('page_new_pwd_email').value = email;
                document.getElementById('page_new_pwd_otp').value = otp;
                setTimeout(function() {
                    var pwdInput = document.getElementById('page_input_new_pwd');
                    if (pwdInput) pwdInput.focus();
                }, 100);
            } else {
                if (errorAlert) errorAlert.classList.remove('hidden');
                if (errorMsg) errorMsg.textContent = result.data.message || (result.data.errors && result.data.errors.otp ? result.data.errors.otp[0] : 'Kode OTP salah.');

                // Otomatis kosongkan kotak OTP dan fokus ke kotak pertama
                var container = document.getElementById('pageOtpBoxContainer');
                if (container) {
                    var boxes = container.querySelectorAll('.page-otp-digit');
                    boxes.forEach(function(b) { b.value = ''; });
                    updatePageFullOtp();
                    if (boxes.length > 0) boxes[0].focus();
                }
            }
        })
        .catch(function(err) {
            if (btnText) btnText.textContent = 'Verifikasi';
            if (btnSpinner) btnSpinner.classList.add('hidden');
            document.getElementById('pageOtpVerifyForm').submit();
        });
    }

    function handlePageResendOtp() {
        var email = document.getElementById('page_otp_email')?.value;
        var resendBtn = document.getElementById('btnPageResendOtp');
        if (!email) return;

        if (resendBtn) resendBtn.textContent = 'Mengirim ulang...';

        fetch('{{ route("password.email") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: email })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
            startPageOtpTimer(179);
            var container = document.getElementById('pageOtpBoxContainer');
            if (container) {
                container.querySelectorAll('.page-otp-digit').forEach(function(b) { b.value = ''; });
                container.querySelector('.page-otp-digit').focus();
            }
            alert('Kode OTP baru telah berhasil dikirimkan ke email Anda!');
        })
        .catch(function() {
            if (resendBtn) resendBtn.textContent = 'Kirim ulang kode';
        });
    }

    function checkPagePasswordStrength(val) {
        var b1 = document.getElementById('pageBarStrength1');
        var b2 = document.getElementById('pageBarStrength2');
        var b3 = document.getElementById('pageBarStrength3');
        var b4 = document.getElementById('pageBarStrength4');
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
                if (score <= 1) bar.classList.add('bg-rose-500');
                else if (score === 2) bar.classList.add('bg-amber-500');
                else if (score === 3) bar.classList.add('bg-emerald-500');
                else bar.classList.add('bg-[#1e6642]');
            } else {
                bar.classList.add('bg-slate-200');
            }
        });
    }

    function handlePageNewPassword(e) {
        e.preventDefault();
        var email = document.getElementById('page_new_pwd_email').value.trim();
        var otp = document.getElementById('page_new_pwd_otp').value.trim();
        var password = document.getElementById('page_input_new_pwd').value;
        var confirmPassword = document.getElementById('page_input_confirm_pwd').value;
        var btnText = document.getElementById('btnPageSubmitNewPwdText');
        var btnSpinner = document.getElementById('btnPageSubmitNewPwdSpinner');
        var errorAlert = document.getElementById('pageNewPasswordErrorAlert');
        var errorMsg = document.getElementById('pageNewPasswordErrorMessage');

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
                password_confirmation: confirmPassword
            })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
            if (btnText) btnText.textContent = 'Simpan Sandi Baru';
            if (btnSpinner) btnSpinner.classList.add('hidden');

            if (result.ok && result.data.success) {
                window.location.href = '{{ route("login") }}';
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
        .catch(function() {
            if (btnText) btnText.textContent = 'Simpan Sandi Baru';
            if (btnSpinner) btnSpinner.classList.add('hidden');
            document.getElementById('pageNewPasswordForm').submit();
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initPageOtpBoxes();
    });
</script>
@endpush
@endsection
