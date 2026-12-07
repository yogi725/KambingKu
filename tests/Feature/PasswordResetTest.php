<?php

namespace Tests\Feature;

use App\Mail\SendOtpResetPasswordMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_forgot_password_page(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi?');
    }

    public function test_can_send_otp_to_existing_user(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'peternak@kambingku.id',
            'name' => 'Budi Santoso',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('password.reset', ['email' => $user->email]));
        $response->assertSessionHas('status');

        // Pastikan mailable OTP terkirim
        Mail::assertSent(SendOtpResetPasswordMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email) && strlen($mail->otp) === 6;
        });

        // Pastikan record token tersimpan di database
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    public function test_shows_error_for_non_existent_email(): void
    {
        $response = $this->post(route('password.email'), [
            'email' => 'tidakada@kambingku.id',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_can_view_reset_password_page(): void
    {
        $response = $this->get(route('password.reset', [
            'email' => 'admin@kambingku.id',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Verifikasi OTP');
    }

    public function test_can_reset_password_with_valid_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'user_reset@kambingku.id',
            'password' => Hash::make('passwordLama123'),
        ]);

        $otp = '582914';
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => Carbon::now(),
            ]
        );

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('passwordBaru123', $user->password));

        // Token harus dihapus setelah digunakan
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    public function test_rejects_invalid_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'user_wrong_otp@kambingku.id',
        ]);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make('123456'),
                'created_at' => Carbon::now(),
            ]
        );

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => '654321', // salah
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertSessionHasErrors('otp');
    }

    public function test_rejects_expired_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'user_expired_otp@kambingku.id',
        ]);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make('123456'),
                'created_at' => Carbon::now()->subMinutes(16), // Kedaluwarsa (> 15 menit)
            ]
        );

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => '123456',
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertSessionHasErrors('otp');
    }

    public function test_rate_limits_sending_otp(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'spammer@kambingku.id',
        ]);

        // Kirim 3 kali (batas maksimum)
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('password.email'), ['email' => $user->email]);
        }

        // Percobaan ke-4 harus ditolak oleh rate limiter
        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_can_send_otp_via_modal(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'modal_user@kambingku.id',
            'name' => 'Modal User',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
            '_modal' => 'forgot_password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $response->assertSessionHas('open_reset_modal', true);
        $response->assertSessionHas('reset_email', $user->email);
    }

    public function test_can_reset_password_via_modal(): void
    {
        $user = User::factory()->create([
            'email' => 'modal_reset_user@kambingku.id',
            'password' => Hash::make('passwordLama123'),
        ]);

        $otp = '789123';
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => Carbon::now(),
            ]
        );

        $response = $this->post(route('password.update'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
            '_modal' => 'reset_password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('open_login_modal', true);

        $user->refresh();
        $this->assertTrue(Hash::check('passwordBaru123', $user->password));
    }

    public function test_can_verify_otp_endpoint(): void
    {
        $user = User::factory()->create([
            'email' => 'otp_verify_user@kambingku.id',
        ]);

        $otp = '654321';
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => Carbon::now(),
            ]
        );

        $response = $this->post(route('password.otp.verify'), [
            'email' => $user->email,
            'otp' => $otp,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('otp_verified_email', $user->email);
    }
}
