<?php

namespace Tests\Feature;

use App\Mail\SendOtpRegisterMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_register_page(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Peternak');
        $response->assertSee('Lanjutkan & Kirim OTP', false);
    }

    public function test_send_register_otp_fails_if_email_already_registered(): void
    {
        User::factory()->create([
            'email' => 'peternak.lama@kambingku.id',
        ]);

        $response = $this->postJson(route('register.otp.send'), [
            'name' => 'Budi Santoso',
            'email' => 'peternak.lama@kambingku.id',
            'no_hp' => '081234567890',
            'alamat' => 'Sleman, Yogyakarta',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_can_send_otp_for_new_email_registration(): void
    {
        Mail::fake();

        $response = $this->postJson(route('register.otp.send'), [
            'name' => 'Ahmad Peternak',
            'email' => 'ahmad.baru@kambingku.id',
            'no_hp' => '081987654321',
            'alamat' => 'Bantul, Yogyakarta',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'email' => 'ahmad.baru@kambingku.id',
        ]);

        // Verifikasi Mail terkirim
        Mail::assertSent(SendOtpRegisterMail::class, function ($mail) {
            return $mail->hasTo('ahmad.baru@kambingku.id')
                && strlen($mail->otp) === 6
                && $mail->name === 'Ahmad Peternak';
        });

        // Verifikasi data draft tersimpan di Cache
        $cached = Cache::get('reg_otp:ahmad.baru@kambingku.id');
        $this->assertNotNull($cached);
        $this->assertEquals('Ahmad Peternak', $cached['data']['name']);
        $this->assertEquals('081987654321', $cached['data']['no_hp']);
    }

    public function test_verify_register_otp_fails_with_wrong_code(): void
    {
        $email = 'ahmad.baru@kambingku.id';
        Cache::put('reg_otp:' . $email, [
            'otp' => Hash::make('123456'),
            'data' => [
                'name' => 'Ahmad Peternak',
                'email' => $email,
                'no_hp' => '081987654321',
                'alamat' => 'Bantul, Yogyakarta',
            ],
        ], now()->addMinutes(15));

        $response = $this->postJson(route('register.otp.verify'), [
            'email' => $email,
            'otp' => '999999',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
    }

    public function test_verify_register_otp_succeeds_with_valid_code(): void
    {
        $email = 'ahmad.baru@kambingku.id';
        Cache::put('reg_otp:' . $email, [
            'otp' => Hash::make('654321'),
            'data' => [
                'name' => 'Ahmad Peternak',
                'email' => $email,
                'no_hp' => '081987654321',
                'alamat' => 'Bantul, Yogyakarta',
            ],
        ], now()->addMinutes(15));

        $response = $this->postJson(route('register.otp.verify'), [
            'email' => $email,
            'otp' => '654321',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'email' => $email,
            'otp' => '654321',
        ]);

        $response->assertSessionHas('reg_verified_email', $email);
    }

    public function test_completing_registration_creates_user_and_logs_in(): void
    {
        $email = 'ahmad.baru@kambingku.id';
        Cache::put('reg_otp:' . $email, [
            'otp' => Hash::make('654321'),
            'data' => [
                'name' => 'Ahmad Peternak',
                'email' => $email,
                'no_hp' => '081987654321',
                'alamat' => 'Bantul, Yogyakarta',
            ],
        ], now()->addMinutes(15));

        session([
            'reg_verified_email' => $email,
            'reg_verified_token' => '654321',
            'reg_verified_at' => now()->timestamp,
        ]);

        $response = $this->postJson(route('register.post'), [
            'email' => $email,
            'otp' => '654321',
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        // Pastikan user berhasil dibuat di database
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'Ahmad Peternak',
            'no_hp' => '081987654321',
            'role' => 'peternak',
            'status_akun' => 'aktif',
        ]);

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('passwordBaru123', $user->password));

        // Pastikan user terautentikasi (logged in)
        $this->assertAuthenticatedAs($user);

        // Pastikan Cache draft sudah dibersihkan
        $this->assertNull(Cache::get('reg_otp:' . $email));
    }
}
