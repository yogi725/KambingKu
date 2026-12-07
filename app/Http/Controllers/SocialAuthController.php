<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    /**
     * Redirect pengguna ke halaman autentikasi Google resmi.
     * Menggunakan parameter 'prompt' => 'select_account' agar selalu memunculkan halaman Pilih Akun Google.
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        // Validasi: jika CLIENT_ID di .env masih kosong, kembalikan ke halaman login dengan pesan notifikasi yang jelas
        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')->withErrors([
                'auth_failed' => 'Kredensial GOOGLE_CLIENT_ID atau GOOGLE_CLIENT_SECRET belum diisi di file .env. Silakan masukkan kredensial yang valid dari Google Cloud Console.',
            ]);
        }

        if ($request->boolean('popup')) {
            $request->session()->put('oauth_is_popup', true);
        }

        /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
        $driver = Socialite::driver('google');

        return $driver->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * Callback autentikasi Google.
     */
    public function handleGoogleCallback(): RedirectResponse|Response
    {
        return $this->callback('google');
    }

    /**
     * Redirect pengguna ke halaman autentikasi Facebook resmi.
     * Menggunakan parameter 'auth_type' => 'reauthenticate' agar dialog konfirmasi/pilih akun Facebook selalu muncul.
     */
    public function redirectToFacebook(Request $request): RedirectResponse
    {
        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');

        // Validasi: jika CLIENT_ID di .env masih kosong, kembalikan ke halaman login dengan pesan notifikasi yang jelas
        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')->withErrors([
                'auth_failed' => 'Kredensial FACEBOOK_CLIENT_ID atau FACEBOOK_CLIENT_SECRET belum diisi di file .env. Silakan masukkan kredensial yang valid dari Meta for Developers.',
            ]);
        }

        if ($request->boolean('popup')) {
            $request->session()->put('oauth_is_popup', true);
        }

        /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
        $driver = Socialite::driver('facebook');

        return $driver->with(['auth_type' => 'reauthenticate'])
            ->redirect();
    }

    /**
     * Callback autentikasi Facebook.
     */
    public function handleFacebookCallback(): RedirectResponse|Response
    {
        return $this->callback('facebook');
    }

    /**
     * Redirect pengguna ke provider OAuth terkait.
     */
    public function redirect(Request $request, string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        if ($provider === 'google') {
            return $this->redirectToGoogle($request);
        }

        return $this->redirectToFacebook($request);
    }

    /**
     * Menangani callback autentikasi dari provider OAuth (Google / Facebook).
     */
    public function callback(string $provider): RedirectResponse|Response
    {
        $this->validateProvider($provider);

        try {
            /** @var \Laravel\Socialite\Contracts\User $socialUser */
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            // State mismatch — coba ulang tanpa state verification (stateless)
            Log::warning("Socialite {$provider} InvalidStateException, retrying stateless.", [
                'message' => $e->getMessage(),
            ]);

            try {
                /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
                $driver = Socialite::driver($provider);
                $socialUser = $driver->stateless()->user();
            } catch (Throwable $retryException) {
                Log::error("Socialite {$provider} stateless retry also failed: " . $retryException->getMessage(), [
                    'exception' => $retryException,
                ]);

                return redirect()->route('login')->withErrors([
                    'auth_failed' => "Gagal melakukan autentikasi dengan " . ucfirst($provider) . ". Silakan coba kembali.",
                ]);
            }
        } catch (Throwable $e) {
            Log::error("Socialite {$provider} login failed: " . $e->getMessage(), [
                'exception' => $e,
            ]);

            return redirect()->route('login')->withErrors([
                'auth_failed' => "Gagal melakukan autentikasi dengan " . ucfirst($provider) . ". Silakan coba kembali.",
            ]);
        }

        // Ambil data asli pengguna
        $email = $socialUser->getEmail();
        $socialId = (string) $socialUser->getId();
        $name = $socialUser->getName() ?: $socialUser->getNickname() ?: 'Peternak ' . ucfirst($provider);
        $avatar = $socialUser->getAvatar();

        if (empty($email)) {
            return redirect()->route('login')->withErrors([
                'auth_failed' => "Akun " . ucfirst($provider) . " Anda tidak menyediakan alamat email publik. Silakan gunakan metode login lain.",
            ]);
        }

        return $this->loginOrCreateSocialUser($provider, $socialId, $name, $email, $avatar);
    }

    /**
     * Pipeline pendaftaran akun otomatis, penautan akun, dan login pengguna sosial.
     */
    protected function loginOrCreateSocialUser(string $provider, string $socialId, string $name, string $email, ?string $avatar): RedirectResponse|Response
    {
        $idColumn = "{$provider}_id"; // 'google_id' atau 'facebook_id'

        // 1. Cari user berdasarkan ID provider unik (google_id / facebook_id)
        $user = User::where($idColumn, $socialId)->first();

        if (! $user) {
            // 2. Jika belum ditemukan berdasarkan ID, periksa apakah email sudah terdaftar sebelumnya (Metode Email & Password biasa)
            $user = User::where('email', $email)->first();

            if ($user) {
                // Tautkan (link) akun yang sudah ada ke ID sosial medianya tanpa membuat duplikasi data user baru
                $user->update([
                    $idColumn => $socialId,
                    'provider' => $provider,
                    'provider_id' => $socialId,
                    'avatar' => $user->avatar ?: $avatar,
                ]);
            } else {
                // 3. Pengguna baru: otomatis buatkan akun baru (Social Registration)
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => null, // Password nullable untuk pendaftaran via Google/Facebook
                    'role' => 'peternak',
                    'status_akun' => 'aktif',
                    'provider' => $provider,
                    'provider_id' => $socialId,
                    $idColumn => $socialId,
                    'avatar' => $avatar,
                    'email_verified_at' => now(),
                ]);
            }
        } else {
            // Update avatar profil jika sebelumnya belum tersimpan
            if (empty($user->avatar) && $avatar) {
                $user->update([
                    'avatar' => $avatar,
                ]);
            }
        }

        // Cek status akun pengguna
        if ($user->status_akun !== 'aktif') {
            return redirect()->route('login')->withErrors([
                'auth_failed' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
            ]);
        }

        // Login pengguna dan regenerasi session
        Auth::login($user, true);
        request()->session()->regenerate();

        $targetUrl = $user->isAdmin() ? route('admin.dashboard') : route('dashboard');

        // Jika autentikasi terjadi di dalam jendela pop-up, tutup pop-up dan alihkan jendela utama
        $isPopup = request()->boolean('is_popup') || request()->session()->pull('oauth_is_popup', false);
        if ($isPopup) {
            return response('<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Autentikasi Berhasil</title></head>
<body style="font-family:sans-serif;text-align:center;padding:40px;">
    <h3>Berhasil masuk!</h3>
    <p>Mengalihkan ke dashboard...</p>
    <script>
        if (window.opener && !window.opener.closed) {
            window.opener.location.href = ' . json_encode($targetUrl) . ';
            window.close();
        } else {
            window.location.href = ' . json_encode($targetUrl) . ';
        }
    </script>
</body>
</html>');
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, Administrator ' . $user->name . '!');
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang di KambingKu, ' . $user->name . '!');
    }

    /**
     * Validasi nama provider yang didukung.
     */
    private function validateProvider(string $provider): void
    {
        if (! in_array($provider, ['google', 'facebook'], true)) {
            abort(404, 'Provider autentikasi tidak didukung.');
        }
    }
}
