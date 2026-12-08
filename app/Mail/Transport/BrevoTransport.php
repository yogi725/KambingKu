<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class BrevoTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $endpoint = 'https://api.brevo.com/v3/smtp/email',
    ) {
        parent::__construct();
    }

    /**
     * Kirim email melalui Brevo Transactional Email HTTP API (port 443).
     */
    protected function doSend(SentMessage $message): void
    {
        if (trim($this->apiKey) === '') {
            throw new TransportException('BREVO_API_KEY belum diatur pada file .env.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $fromList = $email->getFrom();
        $fromAddress = $fromList[0] ?? new Address(
            (string) config('mail.from.address', 'no-reply@kambingku.id'),
            (string) config('mail.from.name', 'KambingKu'),
        );

        $payload = [
            'sender' => $this->formatAddress($fromAddress),
            'to' => array_map(fn (Address $address): array => $this->formatAddress($address), $email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];

        $cc = $email->getCc();
        if ($cc !== []) {
            $payload['cc'] = array_map(fn (Address $address): array => $this->formatAddress($address), $cc);
        }

        $bcc = $email->getBcc();
        if ($bcc !== []) {
            $payload['bcc'] = array_map(fn (Address $address): array => $this->formatAddress($address), $bcc);
        }

        $replyTo = $email->getReplyTo();
        if ($replyTo !== []) {
            $payload['replyTo'] = $this->formatAddress($replyTo[0]);
        }

        $htmlBody = $email->getHtmlBody();
        if (is_string($htmlBody) && $htmlBody !== '') {
            $payload['htmlContent'] = $htmlBody;
        }

        $textBody = $email->getTextBody();
        if (is_string($textBody) && $textBody !== '') {
            $payload['textContent'] = $textBody;
        }

        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
            'accept' => 'application/json',
            'content-type' => 'application/json',
        ])->timeout(20)->post($this->endpoint, $payload);

        if (! $response->successful()) {
            throw new TransportException(
                'Gagal mengirim email melalui Brevo API (HTTP ' . $response->status() . '): ' . $response->body()
            );
        }
    }

    /**
     * Format Symfony Address ke bentuk array Brevo API.
     *
     * @return array{email: string, name?: string}
     */
    private function formatAddress(Address $address): array
    {
        $formatted = ['email' => $address->getAddress()];

        if ($address->getName() !== '') {
            $formatted['name'] = $address->getName();
        }

        return $formatted;
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
