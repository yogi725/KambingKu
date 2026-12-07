<?php

namespace App\Mail;

use App\Models\PesanKontak;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BalasanPesanKontakMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public PesanKontak $pesanKontak
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        if (empty($fromAddress) || ! filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
            $fromAddress = config('mail.mailers.smtp.username') ?: 'no-reply@kambingku.id';
        }

        return new Envelope(
            from: new Address(
                $fromAddress,
                config('mail.from.name', 'KambingKu')
            ),
            replyTo: [
                new Address($fromAddress, config('mail.from.name', 'KambingKu')),
            ],
            subject: 'Re: ' . $this->pesanKontak->kategori . ' - Balasan Tim KambingKu',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.balasan-pesan-kontak',
            text: 'emails.balasan-pesan-kontak-text',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
