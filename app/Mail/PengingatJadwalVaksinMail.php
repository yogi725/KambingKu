<?php

namespace App\Mail;

use App\Models\JadwalVaksin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PengingatJadwalVaksinMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public JadwalVaksin $jadwalVaksin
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
            subject: 'Pengingat Besok (H-1): Jadwal Vaksin ' . $this->jadwalVaksin->nama_vaksin . ' - KambingKu',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.pengingat-jadwal-vaksin',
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
