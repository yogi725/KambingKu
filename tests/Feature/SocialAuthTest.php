<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test redirect ke Google OAuth saat kredensial belum diisi di .env:
     * Mengembalikan ke halaman login dengan pesan notifikasi yang jelas.
     */
    public function test_redirect_to_google_without_credentials_redirects_to_login(): void
    {
        config(['services.google.client_id' => '']);
        config(['services.google.client_secret' => '']);

        $response = $this->get('/auth/google');
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['auth_failed']);
    }

    /**
     * Test redirect ke Google OAuth saat kredensial terisi:
     * Memiliki parameter prompt=select_account agar layar Pilih Akun Google selalu muncul.
     */
    public function test_redirect_to_google_oauth_includes_select_account_prompt(): void
    {
        config(['services.google.client_id' => 'test-google-client-id']);
        config(['services.google.client_secret' => 'test-google-client-secret']);

        $response = $this->get('/auth/google');
        $this->assertTrue($response->isRedirect());
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com', $location);
        $this->assertStringContainsString('select_account', $location);
    }

    /**
     * Test redirect ke Facebook OAuth saat kredensial belum diisi di .env:
     * Mengembalikan ke halaman login dengan pesan notifikasi yang jelas.
     */
    public function test_redirect_to_facebook_without_credentials_redirects_to_login(): void
    {
        config(['services.facebook.client_id' => '']);
        config(['services.facebook.client_secret' => '']);

        $response = $this->get('/auth/facebook');
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['auth_failed']);
    }

    /**
     * Test redirect ke Facebook OAuth saat kredensial terisi:
     * Memiliki parameter auth_type=reauthenticate agar dialog konfirmasi Facebook selalu muncul.
     */
    public function test_redirect_to_facebook_oauth_includes_reauthenticate(): void
    {
        config(['services.facebook.client_id' => 'test-facebook-app-id']);
        config(['services.facebook.client_secret' => 'test-facebook-app-secret']);

        $response = $this->get('/auth/facebook');
        $this->assertTrue($response->isRedirect());
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('facebook.com', $location);
        $this->assertStringContainsString('reauthenticate', $location);
    }

    /**
     * Test Social Registration: Pengguna baru mendaftar via Google otomatis dibuatkan akun dengan password nullable.
     */
    public function test_google_callback_creates_new_user_with_nullable_password(): void
    {
        $mockUser = Mockery::mock(SocialiteUserContract::class);
        $mockUser->shouldReceive('getId')->andReturn('google_unique_123456');
        $mockUser->shouldReceive('getName')->andReturn('Leo Yogi');
        $mockUser->shouldReceive('getNickname')->andReturn('leoyogi');
        $mockUser->shouldReceive('getEmail')->andReturn('leoyogi.ml@gmail.com');
        $mockUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/avatar.jpg');

        Socialite::shouldReceive('driver->user')->andReturn($mockUser);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'leoyogi.ml@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Leo Yogi', $user->name);
        $this->assertEquals('google_unique_123456', $user->google_id);
        $this->assertNull($user->password); // Password nullable
        $this->assertEquals('peternak', $user->role);
        $this->assertEquals('aktif', $user->status_akun);
    }

    /**
     * Test Social Account Linking: Pengguna yang sudah ada via email biasa otomatis ditautkan ke akun Google tanpa duplikasi.
     */
    public function test_google_callback_links_existing_user_without_duplication(): void
    {
        // Existing user with standard password
        $existingUser = User::where('email', 'peternak@kambingku.id')->first();
        $this->assertNotNull($existingUser);
        $initialUserCount = User::count();

        $mockUser = Mockery::mock(SocialiteUserContract::class);
        $mockUser->shouldReceive('getId')->andReturn('google_linked_987654');
        $mockUser->shouldReceive('getName')->andReturn('Peternak Kambing');
        $mockUser->shouldReceive('getNickname')->andReturn(null);
        $mockUser->shouldReceive('getEmail')->andReturn('peternak@kambingku.id');
        $mockUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/avatar2.jpg');

        Socialite::shouldReceive('driver->user')->andReturn($mockUser);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($existingUser);

        // Pastikan tidak ada record baru yang diduplikasi
        $this->assertEquals($initialUserCount, User::count());

        $existingUser->refresh();
        $this->assertEquals('google_linked_987654', $existingUser->google_id);
        $this->assertEquals('google', $existingUser->provider);
    }

    /**
     * Test Facebook Callback creates user with nullable password.
     */
    public function test_facebook_callback_creates_new_user(): void
    {
        $mockUser = Mockery::mock(SocialiteUserContract::class);
        $mockUser->shouldReceive('getId')->andReturn('fb_unique_112233');
        $mockUser->shouldReceive('getName')->andReturn('Leo Yogi');
        $mockUser->shouldReceive('getNickname')->andReturn(null);
        $mockUser->shouldReceive('getEmail')->andReturn('leoyogi.ml@gmail.com');
        $mockUser->shouldReceive('getAvatar')->andReturn('https://graph.facebook.com/avatar.jpg');

        Socialite::shouldReceive('driver->user')->andReturn($mockUser);

        $response = $this->get('/auth/facebook/callback');

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'leoyogi.ml@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Leo Yogi', $user->name);
        $this->assertEquals('fb_unique_112233', $user->facebook_id);
        $this->assertNull($user->password);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
