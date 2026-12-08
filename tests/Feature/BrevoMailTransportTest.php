<?php

namespace Tests\Feature;

use App\Mail\SendOtpRegisterMail;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class BrevoMailTransportTest extends TestCase
{
    public function test_brevo_mailer_sends_otp_email_via_brevo_http_api(): void
    {
        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-123@brevo.com>'], 201),
        ]);

        config()->set('mail.mailers.brevo.key', 'xkeysib-test-key-123');
        config()->set('mail.from.address', 'infokambingku@gmail.com');
        config()->set('mail.from.name', 'KambingKu');

        Mail::mailer('brevo')
            ->to('pendaftar@example.com')
            ->send(new SendOtpRegisterMail('654321', 'Budi Peternak'));

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->hasHeader('api-key', 'xkeysib-test-key-123')
                && ($data['sender']['email'] ?? null) === 'infokambingku@gmail.com'
                && ($data['to'][0]['email'] ?? null) === 'pendaftar@example.com'
                && ($data['subject'] ?? null) === 'Kode OTP Pendaftaran Akun - KambingKu'
                && str_contains((string) ($data['htmlContent'] ?? ''), '654321');
        });
    }

    public function test_brevo_mailer_throws_exception_when_api_key_is_missing(): void
    {
        config()->set('mail.mailers.brevo.key', '');

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('BREVO_API_KEY belum diatur');

        Mail::mailer('brevo')
            ->to('pendaftar@example.com')
            ->send(new SendOtpRegisterMail('123456', 'Budi'));
    }
}
