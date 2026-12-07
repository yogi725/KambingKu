<?php

namespace App\Services;

use App\Mail\PesanKontakMasukMail;
use App\Models\PesanKontak;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PesanKontakService
{
    /**
     * Validate request input, store a contact message, and notify admins via email.
     */
    public static function storeFromRequest(Request $request): PesanKontak
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'kategori' => ['required', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'min:5'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'kategori.required' => 'Kategori pertanyaan wajib dipilih.',
            'pesan.required' => 'Pesan atau kebutuhan Anda wajib diisi.',
            'pesan.min' => 'Pesan minimal terdiri dari 5 karakter.',
        ]);

        $pesanKontak = PesanKontak::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'] ?? null,
            'kategori' => $validated['kategori'],
            'pesan' => $validated['pesan'],
            'status' => 'baru',
        ]);

        $recipients = self::resolveAdminNotificationEmails();

        try {
            Mail::to($recipients)->send(new PesanKontakMasukMail($pesanKontak));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi pesan kontak ke admin: ' . $e->getMessage());
        }

        return $pesanKontak;
    }

    /**
     * Resolve email addresses for admin contact message notifications.
     *
     * @return list<string>
     */
    public static function resolveAdminNotificationEmails(): array
    {
        $adminEmails = User::where('role', 'admin')
            ->pluck('email')
            ->filter(fn (?string $email): bool => ! empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->values()
            ->all();

        $fromAddress = config('mail.from.address');
        if (
            is_string($fromAddress)
            && filter_var($fromAddress, FILTER_VALIDATE_EMAIL) !== false
            && $fromAddress !== 'hello@example.com'
            && ! in_array($fromAddress, $adminEmails, true)
        ) {
            $adminEmails[] = $fromAddress;
        }

        if (empty($adminEmails)) {
            $adminEmails[] = 'infokambingku@gmail.com';
        }

        return $adminEmails;
    }
}
