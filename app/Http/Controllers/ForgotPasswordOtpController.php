<?php

namespace App\Http\Controllers;

use App\Mail\SendOtpResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordOtpController extends Controller
{
    /**
     * Menampilkan form input email untuk permintaan OTP reset password.
     */
    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Mengenerate kode OTP 6 digit dan mengirimkannya ke email pengguna.
     */
    public function sendOtp(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = Str::lower(trim($request->string('email')->toString()));

        // Rate limiting: maksimal 3 kali permintaan OTP per 5 menit per email + IP
        $throttleKey = 'send-otp:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $msg = "Terlalu banyak permintaan kode OTP. Silakan coba lagi dalam {$seconds} detik.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'errors' => ['email' => [$msg]],
                ], 429);
            }

            return back()
                ->withInput($request->only(['email', '_modal']))
                ->withErrors(['email' => $msg]);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $msg = 'Kami tidak dapat menemukan akun dengan alamat email tersebut.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'errors' => ['email' => [$msg]],
                ], 422);
            }

            return back()
                ->withInput($request->only(['email', '_modal']))
                ->withErrors(['email' => $msg]);
        }

        // Catat hit rate limiter
        RateLimiter::hit($throttleKey, 300);

        // Generate 6 digit angka acak OTP
        $otp = (string) random_int(100000, 999999);

        // Simpan OTP ke tabel password_reset_tokens dengan hash aman
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($otp),
                'created_at' => Carbon::now(),
            ]
        );

        // Kirim email OTP
        Mail::to($user->email)->send(new SendOtpResetPasswordMail($otp, $user->name));

        // Simpan email ke session untuk memudahkan verifikasi
        session(['otp_reset_email' => $email]);

        $successMsg = 'Kode OTP 6 digit telah berhasil dikirimkan ke email Anda. Silakan periksa folder Inbox atau Spam email Anda.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'email' => $email,
            ]);
        }

        if ($request->input('_modal') === 'forgot_password') {
            return back()
                ->withInput($request->only(['email']))
                ->with('status', $successMsg)
                ->with('open_otp_verify_modal', true)
                ->with('open_reset_modal', true)
                ->with('reset_email', $email);
        }

        return redirect()->route('password.reset', ['email' => $email])
            ->with('status', $successMsg);
    }

    /**
     * Memverifikasi kode OTP 6 digit sebelum membuka form sandi baru.
     */
    public function verifyOtp(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $email = Str::lower(trim($request->string('email')->toString()));
        $otp = trim($request->string('otp')->toString());

        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $resetRecord) {
            $msg = 'Kode OTP tidak ditemukan atau belum pernah diminta. Silakan minta kode baru.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()->withInput()->withErrors(['otp' => $msg]);
        }

        // Cek masa berlaku kode OTP (15 menit)
        $createdAt = Carbon::parse($resetRecord->created_at);
        if ($createdAt->addMinutes(15)->isPast()) {
            $msg = 'Kode OTP telah kedaluwarsa (masa berlaku 15 menit). Silakan minta kode OTP baru.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()->withInput()->withErrors(['otp' => $msg]);
        }

        // Cek kebenaran kode OTP
        if (! Hash::check($otp, $resetRecord->token)) {
            $msg = 'Kode OTP yang Anda masukkan salah. Periksa kembali email Anda.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()->withInput()->withErrors(['otp' => $msg]);
        }

        // Simpan status verifikasi di session
        session([
            'otp_verified_email' => $email,
            'otp_verified_token' => $otp,
            'otp_verified_at' => Carbon::now()->timestamp,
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

        if ($request->input('_modal') === 'verify_otp') {
            return back()
                ->with('status', $successMsg)
                ->with('open_new_password_modal', true)
                ->with('reset_email', $email)
                ->with('verified_otp', $otp);
        }

        return redirect()->route('password.reset', ['email' => $email, 'step' => 'new_password'])
            ->with('status', $successMsg);
    }

    /**
     * Menampilkan form verifikasi kode OTP dan pengaturan kata sandi baru.
     */
    public function showResetForm(Request $request): View|RedirectResponse
    {
        $email = $request->string('email')->toString() ?: session('otp_reset_email') ?: old('email');
        $step = $request->string('step')->toString() ?: 'verify';

        return view('auth.reset-password', [
            'email' => $email,
            'step' => $step,
        ]);
    }

    /**
     * Memverifikasi kode OTP dan memperbarui kata sandi pengguna.
     */
    public function resetPassword(Request $request): RedirectResponse|JsonResponse
    {
        // Izinkan reset jika OTP sudah diverifikasi sebelumnya atau disediakan sekarang
        $hasVerifiedSession = session('otp_verified_email') === Str::lower(trim($request->string('email')->toString()))
            && (Carbon::now()->timestamp - (int) session('otp_verified_at', 0)) < 900;

        $otpRules = $hasVerifiedSession ? ['nullable', 'string'] : ['required', 'string', 'size:6'];

        $request->validate([
            'email' => ['required', 'email'],
            'otp' => $otpRules,
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = Str::lower(trim($request->string('email')->toString()));
        $otp = trim($request->string('otp')->toString()) ?: session('otp_verified_token');

        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $resetRecord && ! $hasVerifiedSession) {
            $msg = 'Kode OTP tidak ditemukan atau belum pernah diminta. Silakan minta kode baru.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
            }
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['otp' => $msg]);
        }

        if ($resetRecord) {
            // Cek masa berlaku kode OTP (15 menit)
            $createdAt = Carbon::parse($resetRecord->created_at);
            if ($createdAt->addMinutes(15)->isPast()) {
                $msg = 'Kode OTP telah kedaluwarsa (masa berlaku 15 menit). Silakan minta kode OTP baru.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
                }
                return back()
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->withErrors(['otp' => $msg]);
            }

            // Cek kebenaran kode OTP jika belum diverifikasi di session
            if (! $hasVerifiedSession && ! Hash::check($otp, $resetRecord->token)) {
                $msg = 'Kode OTP yang Anda masukkan salah. Periksa kembali email Anda.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg, 'errors' => ['otp' => [$msg]]], 422);
                }
                return back()
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->withErrors(['otp' => $msg]);
            }
        }

        // Ambil user dan update password
        $user = User::where('email', $email)->first();

        if (! $user) {
            $msg = 'Akun pengguna tidak ditemukan.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'errors' => ['email' => [$msg]]], 422);
            }
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => $msg]);
        }

        $user->forceFill([
            'password' => Hash::make($request->string('password')->toString()),
            'remember_token' => Str::random(60),
        ])->save();

        // Hapus token OTP dari database agar tidak bisa digunakan kembali
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Bersihkan session & rate limiter
        session()->forget(['otp_reset_email', 'otp_verified_email', 'otp_verified_token', 'otp_verified_at']);
        $throttleKey = 'send-otp:' . $email . '|' . $request->ip();
        RateLimiter::clear($throttleKey);

        $successMsg = 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
            ]);
        }

        if ($request->input('_modal') === 'new_password' || $request->input('_modal') === 'reset_password') {
            return back()
                ->with('success', $successMsg)
                ->with('open_login_modal', true);
        }

        return redirect()->route('login')
            ->with('success', $successMsg);
    }
}
