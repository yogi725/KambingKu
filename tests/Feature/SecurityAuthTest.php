<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('test-brute@kambingku.id|127.0.0.1');
        Cache::forget('test-brute@kambingku.id|127.0.0.1:tier');
    }

    /**
     * 1. Test Rate Limiting melindungi dari serangan brute-force dengan timer detik berjalan.
     */
    public function test_login_rate_limiting_protects_against_brute_force(): void
    {
        $user = User::factory()->create([
            'email' => 'test-brute@kambingku.id',
            'password' => Hash::make('password123'),
        ]);

        // Coba 5 kali salah
        for ($i = 1; $i <= 5; $i++) {
            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password-' . $i,
            ]);
            $response->assertSessionHasErrors(['auth_failed', 'email', 'password']);
            $this->assertGuest();
        }

        // Percobaan ke-6 harus ditolak oleh Rate Limiter dan menyertakan throttle_seconds
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['auth_failed']);
        $response->assertSessionHas('throttle_seconds');
        $errorMessage = session('errors')->first('auth_failed');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errorMessage);
        $this->assertStringContainsString('detik', $errorMessage);
    }

    /**
     * 2. Test Rate Limiting bertingkat: setelah 5 kegagalan, percobaan berikutnya terkunci beberapa menit setelah 3 kali salah lagi.
     */
    public function test_progressive_rate_limiting_escalates_to_several_minutes_after_subsequent_failures(): void
    {
        $user = User::factory()->create([
            'email' => 'tiered-rate@kambingku.id',
            'password' => Hash::make('password123'),
        ]);

        $throttleKey = 'tiered-rate@kambingku.id|127.0.0.1';
        RateLimiter::clear($throttleKey);
        Cache::forget($throttleKey . ':tier');

        // Tier 1: 5 kali salah
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-' . $i,
            ]);
        }

        // Percobaan ke-6 harus terkunci tier 1 (maksimal 60 detik)
        $resTier1 = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ]);
        $resTier1->assertSessionHas('throttle_seconds');
        $this->assertLessThanOrEqual(60, session('throttle_seconds'));

        // Simulasikan masa tunggu Tier 1 selesai (reset counter rate limiter, namun status tier 2 tersimpan di cache)
        RateLimiter::clear($throttleKey);

        // Tier 2: mencoba lagi sampai 3 kali gagal
        for ($i = 1; $i <= 3; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-tier2-' . $i,
            ]);
        }

        // Percobaan ke-4 di Tier 2 harus terkunci beberapa menit (> 60 detik hingga 180 detik)
        $resTier2 = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ]);
        $resTier2->assertSessionHas('throttle_seconds');
        $this->assertGreaterThan(60, session('throttle_seconds'));
        $this->assertLessThanOrEqual(180, session('throttle_seconds'));
    }

    /**
     * 3. Test User Enumeration Prevention: pesan error generic untuk email tidak ada maupun password salah.
     */
    public function test_generic_error_message_prevents_user_enumeration(): void
    {
        $user = User::factory()->create([
            'email' => 'ada@kambingku.id',
            'password' => Hash::make('password123'),
        ]);

        // Skenario A: User tidak terdaftar
        $resA = $this->post('/login', [
            'email' => 'tidakada@kambingku.id',
            'password' => 'apapun123',
        ]);
        $resA->assertSessionHasErrors(['auth_failed' => 'Email/username atau password yang Anda masukkan salah.']);

        // Skenario B: User terdaftar tapi password salah
        $resB = $this->post('/login', [
            'email' => $user->email,
            'password' => 'passwordsalah',
        ]);
        $resB->assertSessionHasErrors(['auth_failed' => 'Email/username atau password yang Anda masukkan salah.']);
    }

    /**
     * 4. Test Session Regeneration saat login untuk mencegah Session Fixation.
     */
    public function test_session_is_regenerated_upon_login_and_invalidated_on_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'sessiontest@kambingku.id',
            'password' => Hash::make('password123'),
            'role' => 'peternak',
            'status_akun' => 'aktif',
        ]);

        $this->get('/login');
        $initialSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotEquals($initialSessionId, session()->getId());

        // Test logout invalidates session
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * 5. Test Security Headers Middleware menyertakan X-Frame-Options dan nosniff.
     */
    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * 6. Test Registrasi memvalidasi panjang password minimal 8 karakter.
     */
    public function test_registration_requires_minimum_8_character_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Testing Keamanan',
            'email' => 'keamanan@kambingku.id',
            'no_hp' => '081234567890',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseMissing('users', ['email' => 'keamanan@kambingku.id']);
    }
}
