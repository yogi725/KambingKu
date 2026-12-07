<?php

namespace App\Services;

use App\Mail\PengingatJadwalVaksinMail;
use App\Models\JadwalVaksin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VaccinationReminderService
{
    /**
     * Kirim email pengingat H-1 (sehari sebelum jadwal vaksin) untuk jadwal yang belum pernah dikirim.
     */
    public static function sendDueReminders(?int $userId = null): int
    {
        $tomorrow = now()->addDay()->toDateString();

        $query = JadwalVaksin::with(['user', 'ternak'])
            ->where('status', 'Terjadwal')
            ->whereNull('notifikasi_h1_terkirim_at')
            ->whereDate('tanggal_jadwal', $tomorrow);

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $dueSchedules = $query->get();
        $sentCount = 0;

        foreach ($dueSchedules as $jadwal) {
            if (! $jadwal->user || empty($jadwal->user->email)) {
                continue;
            }

            // Klaim atomik agar tidak terjadi pengiriman ganda jika request bersamaan
            $claimed = JadwalVaksin::whereKey($jadwal->id)
                ->whereNull('notifikasi_h1_terkirim_at')
                ->update(['notifikasi_h1_terkirim_at' => now()]);

            if ($claimed === 0) {
                continue;
            }

            try {
                Mail::to($jadwal->user->email)->send(new PengingatJadwalVaksinMail($jadwal));
                $sentCount++;
            } catch (\Throwable $e) {
                // Kembalikan null agar bisa dicoba kirim ulang jika SMTP gagal sementara
                JadwalVaksin::whereKey($jadwal->id)->update(['notifikasi_h1_terkirim_at' => null]);
                Log::warning('Gagal mengirim email pengingat jadwal vaksin: ' . $e->getMessage());
            }
        }

        return $sentCount;
    }
}
