<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpRegisterMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $loginInput = trim((string) ($request->input('email') ?? $request->input('login')));
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);

        $rules = [
            'email' => ['required'],
            'password' => ['required', 'string'],
        ];

        if (str_contains($loginInput, '@') && ! $isEmail) {
            $rules['email'][] = 'email';
        }

        $credentials = $request->validate($rules, [
            'email.required' => 'Email atau username wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Rate Limiting Key: berdasarkan kombinasi username/email dan IP
        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());
        $tierKey = $throttleKey . ':tier';

        // Ambil tingkatan (tier) pembatasan:
        // Tier 1: Maksimal 5 kali kegagalan, durasi tunggu 60 detik (1 menit).
        // Tier 2+: Jika mencoba kembali dan gagal hingga 3 kali lagi, durasi tunggu meningkat menjadi 180 detik (3 menit).
        $tier = (int) Cache::get($tierKey, 1);
        $maxAttempts = $tier === 1 ? 5 : 3;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $throttleMessage = 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $seconds . ' detik.';

            return back()
                ->withInput($request->only(['email', '_modal']))
                ->with('throttle_seconds', $seconds)
                ->withErrors([
                    'auth_failed' => $throttleMessage,
                    'email' => $throttleMessage,
                    'password' => $throttleMessage,
                ]);
        }

        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->first();

        $genericError = 'Email/username atau password yang Anda masukkan salah.';

        // Pencegahan User Enumeration: jika user tidak ada atau password salah
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $decaySeconds = $tier === 1 ? 60 : 180;
            RateLimiter::hit($throttleKey, $decaySeconds);

            // Jika percobaan gagal sudah mencapai batas tier saat ini, naikkan tier untuk siklus berikutnya
            if (RateLimiter::attempts($throttleKey) >= $maxAttempts) {
                Cache::put($tierKey, 2, now()->addMinutes(30));
            }

            return back()->withErrors([
                'auth_failed' => $genericError,
                'email' => $genericError,
                'password' => $genericError,
            ])->onlyInput('email', '_modal');
        }

        // Jika akun dinonaktifkan
        if ($user->status_akun !== 'aktif') {
            $decaySeconds = $tier === 1 ? 60 : 180;
            RateLimiter::hit($throttleKey, $decaySeconds);

            if (RateLimiter::attempts($throttleKey) >= $maxAttempts) {
                Cache::put($tierKey, 2, now()->addMinutes(30));
            }

            return back()->withErrors([
                'auth_failed' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
                'email' => 'Akun dinonaktifkan.',
            ])->onlyInput('email', '_modal');
        }

        // Login berhasil: bersihkan rate limiter, tier cache, dan regenerasi session
        RateLimiter::clear($throttleKey);
        Cache::forget($tierKey);

        $remember = $request->boolean('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, Administrator ' . $user->name . '!');
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang di Dashboard Peternakan, ' . $user->name . '!');
    }

    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Tahap 1 Registrasi: Validasi data diri dan kirim kode OTP ke email.
     */
    public function sendRegisterOtp(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
        ]);

        $email = Str::lower(trim($validated['email']));

        // Rate limiting kirim OTP registrasi: maks 3 kali per 5 menit
        $throttleKey = 'send-reg-otp:' . $email . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $msg = "Terlalu banyak permintaan kode OTP pendaftaran. Silakan coba lagi dalam {$seconds} detik.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'errors' => ['email' => [$msg]],
                ], 429);
            }

            return back()->withInput()->withErrors(['email' => $msg]);
        }

        RateLimiter::hit($throttleKey, 300);

        // Generate kode OTP 6 digit
        $otp = (string) random_int(100000, 999999);

        // Simpan data draft registrasi & hash OTP ke Cache selama 15 menit
        Cache::put('reg_otp:' . $email, [
            'otp' => Hash::make($otp),
            'data' => $validated,
        ], now()->addMinutes(15));

        session(['reg_draft_email' => $email]);

        // Kirim email kode OTP registrasi
        Mail::to($email)->send(new SendOtpRegisterMail($otp, $validated['name']));

        $successMsg = 'Kode OTP verifikasi telah dikirimkan ke email Anda. Silakan periksa folder Inbox atau Spam email Anda.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'email' => $email,
            ]);
        }

        return back()
            ->withInput($request->all())
            ->with('status', $successMsg)
            ->with('open_reg_otp_modal', true)
            ->with('reg_email', $email);
    }

    /**
     * Tahap 2 Registrasi: Verifikasi kode OTP 6 digit.
     */
    public function verifyRegisterOtp(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $email = Str::lower(trim($request->string('email')->toString()));
        $otp = trim($request->string('otp')->toString());

        $cached = Cache::get('reg_otp:' . $email);

        if (! $cached) {
            $msg = 'Kode OTP tidak ditemukan atau telah kedaluwarsa. Silakan minta kode OTP baru.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()->withInput()->withErrors(['otp' => $msg]);
        }

        if (! Hash::check($otp, $cached['otp'])) {
            $msg = 'Kode OTP yang Anda masukkan salah. Periksa kembali email Anda.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()->withInput()->withErrors(['otp' => $msg]);
        }

        // Tandai email telah terverifikasi untuk registrasi
        session([
            'reg_verified_email' => $email,
            'reg_verified_token' => $otp,
            'reg_verified_at' => now()->timestamp,
        ]);

        $successMsg = 'Kode OTP berhasil diverifikasi!';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'email' => $email,
                'otp' => $otp,
            ]);
        }

        return back()
            ->with('status', $successMsg)
            ->with('open_reg_password_modal', true)
            ->with('reg_email', $email)
            ->with('verified_otp', $otp);
    }

    /**
     * Tahap 3 Registrasi: Menyimpan kata sandi baru dan menyelesaikan pembuatan akun.
     */
    public function register(Request $request): RedirectResponse|JsonResponse
    {
        $email = Str::lower(trim($request->string('email')->toString()));
        $cached = Cache::get('reg_otp:' . $email);
        $hasVerifiedSession = session('reg_verified_email') === $email 
            && (now()->timestamp - (int) session('reg_verified_at', 0)) < 900;

        // Jika alur multi-step OTP
        if ($hasVerifiedSession || $cached) {
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal harus terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

            $draftData = $cached['data'] ?? [];
            $name = $draftData['name'] ?? $request->input('name') ?? 'Peternak';
            $noHp = $draftData['no_hp'] ?? $request->input('no_hp') ?? '-';
            $alamat = $draftData['alamat'] ?? $request->input('alamat');

            $user = User::create([
                'name' => $name,
                'nama_peternakan' => $request->input('nama_peternakan') ?: null,
                'email' => $email,
                'no_hp' => $noHp,
                'password' => Hash::make($request->string('password')->toString()),
                'role' => 'peternak',
                'alamat' => $alamat,
                'status_akun' => 'aktif',
                'email_verified_at' => now(),
            ]);

            // Bersihkan data draft
            Cache::forget('reg_otp:' . $email);
            session()->forget(['reg_draft_email', 'reg_verified_email', 'reg_verified_token', 'reg_verified_at']);

            Auth::login($user);
            $request->session()->regenerate();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('dashboard'),
                    'message' => 'Pendaftaran berhasil! Selamat datang di KambingKu.',
                ]);
            }

            return redirect()->route('dashboard')
                ->with('success', 'Pendaftaran berhasil! Selamat datang di sistem KambingKu.');
        }

        // Fallback untuk registrasi langsung (backward compatibility)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'alamat' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nama_peternakan' => $request->input('nama_peternakan') ?: null,
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'peternak',
            'alamat' => $validated['alamat'] ?? null,
            'status_akun' => 'aktif',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => route('dashboard'),
                'message' => 'Pendaftaran berhasil! Selamat datang di sistem KambingKu.',
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di sistem KambingKu.');
    }

    public function demoLogin(Request $request, string $role): RedirectResponse
    {
        $email = $role === 'admin' ? 'admin@kambingku.id' : 'peternak@kambingku.id';
        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Akun demo belum tersedia. Silakan jalankan seeder.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Login Cepat sebagai Administrator berhasil.');
        }

        return redirect()->route('dashboard')->with('success', 'Login Cepat sebagai Peternak berhasil.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
