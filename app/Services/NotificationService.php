<?php

namespace App\Services;

use App\Models\JadwalVaksin;
use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\PesanKontak;
use App\Models\Ternak;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class NotificationService
{
    /**
     * Get automated dynamic notifications and schedule checks for the user.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function getNotificationsForUser(User $user): Collection
    {
        if ($user->isAdmin()) {
            return self::getNotificationsForAdmin();
        }

        $notifications = collect();
        $userId = $user->id;

        // 1. Pengecekan Ternak Sakit / Karantina
        $ternakSakit = Ternak::where('user_id', $userId)
            ->whereIn('status', ['Sakit', 'Karantina'])
            ->get();

        if ($ternakSakit->isNotEmpty()) {
            $kodeList = $ternakSakit->pluck('kode_ternak')->take(3)->implode(', ');
            $sisa = $ternakSakit->count() > 3 ? ' +' . ($ternakSakit->count() - 3) . ' lainnya' : '';
            $notifications->push([
                'id' => 'kesehatan_sakit_' . $ternakSakit->count(),
                'title' => 'Pemeriksaan kesehatan rutin hari ini',
                'highlight' => $ternakSakit->count() . ' ekor butuh penanganan (' . $kodeList . $sisa . ')',
                'message' => 'Ada ' . $ternakSakit->count() . ' ekor kambing (' . $kodeList . $sisa . ') dalam kondisi sakit atau karantina.',
                'action_label' => 'Periksa Medis',
                'type' => 'danger',
                'badge' => 'Kesehatan',
                'icon' => 'fa-plus',
                'icon_bg' => 'bg-blue-100 text-blue-600',
                'badge_bg' => 'bg-blue-50 text-blue-700 border-blue-200',
                'url' => route('kesehatan.index'),
                'time' => '1 hari lalu',
                'priority' => 1,
            ]);
        }

        // 2. Pengecekan Kambing Bunting (Jadwal Kelahiran & Asupan)
        $ternakBunting = Ternak::where('user_id', $userId)
            ->where('status', 'Bunting')
            ->get();

        if ($ternakBunting->isNotEmpty()) {
            $kodeList = $ternakBunting->pluck('kode_ternak')->take(3)->implode(', ');
            $notifications->push([
                'id' => 'ternak_bunting_' . $ternakBunting->count(),
                'title' => 'Perkiraan kelahiran ' . $ternakBunting->count() . ' ekor kambing',
                'highlight' => 'Induk ' . $kodeList . ' masa kebuntingan',
                'message' => $ternakBunting->count() . ' ekor kambing (' . $kodeList . ') dalam masa kebuntingan. Pastikan ransum bergizi dan persiapan kandang.',
                'action_label' => 'Pantau Induk',
                'type' => 'warning',
                'badge' => 'Kelahiran',
                'icon' => 'fa-calendar-day',
                'icon_bg' => 'bg-emerald-100 text-emerald-600',
                'badge_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'url' => route('ternak.index', ['status' => 'Bunting']),
                'time' => '1 hari lalu',
                'priority' => 2,
            ]);
        }

        // 3. Pengecekan Jadwal Pakan Harian Hari Ini
        $pakanHariIni = Pakan::where('user_id', $userId)
            ->where('tipe_transaksi', 'Pemberian Pakan Harian')
            ->whereDate('tanggal', now()->toDateString())
            ->exists();

        if (! $pakanHariIni) {
            $notifications->push([
                'id' => 'pakan_harian_' . now()->toDateString(),
                'title' => 'Pemberian pakan harian belum dicatat',
                'highlight' => 'Jadwal pakan pagi & sore hari ini',
                'message' => 'Anda belum mencatat pemberian pakan harian untuk hari ini (' . now()->locale('id')->translatedFormat('d F Y') . ').',
                'action_label' => 'Catat Pakan',
                'type' => 'warning',
                'badge' => 'Pakan',
                'icon' => 'fa-wheat-awn',
                'icon_bg' => 'bg-amber-100 text-amber-600',
                'badge_bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                'url' => route('pakan.index'),
                'time' => '3 jam lalu',
                'priority' => 2,
            ]);
        }

        // 4. Pengecekan Peringatan Stok Pakan Menipis
        $totalMasuk = (float) Pakan::where('user_id', $userId)
            ->where('tipe_transaksi', 'Stok Masuk / Pembelian')
            ->sum('jumlah_kg');
        $totalKeluar = (float) Pakan::where('user_id', $userId)
            ->where('tipe_transaksi', 'Pemberian Pakan Harian')
            ->sum('jumlah_kg');
        $sisaStok = $totalMasuk - $totalKeluar;

        if ($totalMasuk > 0 && $sisaStok <= 30) {
            $notifications->push([
                'id' => 'stok_pakan_menipis',
                'title' => 'Stok pakan menipis (< ' . number_format(max(0, $sisaStok), 1) . ' kg)',
                'highlight' => 'Sisa stok tinggal ' . number_format(max(0, $sisaStok), 1) . ' kg',
                'message' => 'Estimasi sisa stok pakan tercatat tersisa ' . number_format(max(0, $sisaStok), 1) . ' kg. Jadwalkan pengadaan konsentrat/hijauan.',
                'action_label' => 'Pesan Pakan',
                'type' => 'warning',
                'badge' => 'Stok Pakan',
                'icon' => 'fa-box-archive',
                'icon_bg' => 'bg-amber-100 text-amber-600',
                'badge_bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                'url' => route('pakan.index'),
                'time' => '3 jam lalu',
                'priority' => 3,
            ]);
        }

        // 5. Pengingat Jadwal Vaksinasi Khusus (H-1 / Sehari Sebelum Jadwal & Hari Ini)
        try {
            VaccinationReminderService::sendDueReminders($userId);
        } catch (\Throwable) {
            // Jangan gagalkan render halaman jika mail transport error
        }

        $todayStr = now()->toDateString();
        $tomorrowStr = now()->addDay()->toDateString();

        $jadwalVaksinMendekat = JadwalVaksin::with('ternak')
            ->where('user_id', $userId)
            ->where('status', 'Terjadwal')
            ->where(function ($query) use ($todayStr, $tomorrowStr): void {
                $query->whereDate('tanggal_jadwal', $todayStr)
                    ->orWhereDate('tanggal_jadwal', $tomorrowStr);
            })
            ->orderBy('tanggal_jadwal')
            ->orderBy('waktu_jadwal')
            ->get();

        foreach ($jadwalVaksinMendekat as $jv) {
            $isTomorrow = $jv->tanggal_jadwal && $jv->tanggal_jadwal->toDateString() === $tomorrowStr;
            $targetKambing = $jv->ternak
                ? $jv->ternak->kode_ternak . ($jv->ternak->jenis_ras ? ' (' . $jv->ternak->jenis_ras . ')' : '')
                : 'Semua Ternak';
            $jamText = $jv->waktu_jadwal ? ' • ' . $jv->waktu_jadwal . ' WIB' : '';

            $notifications->push([
                'id' => 'jadwal_vaksin_' . ($isTomorrow ? 'h1_' : 'h0_') . $jv->id,
                'title' => ($isTomorrow ? 'Pengingat Besok: Vaksin ' : 'Jadwal Hari Ini: Vaksin ') . $jv->nama_vaksin,
                'highlight' => $targetKambing . ($isTomorrow ? ' • Besok' : ' • Hari Ini') . $jamText,
                'message' => ($isTomorrow ? 'Besok (' : 'Hari ini (')
                    . $jv->tanggal_jadwal->locale('id')->translatedFormat('d F Y')
                    . ') adalah jadwal vaksinasi "' . $jv->nama_vaksin . '" untuk ' . $targetKambing . '.'
                    . ($jv->dosis_catatan ? ' Catatan: ' . $jv->dosis_catatan : ''),
                'action_label' => 'Lihat Jadwal Vaksin',
                'type' => $isTomorrow ? 'warning' : 'danger',
                'badge' => $isTomorrow ? 'Vaksin H-1' : 'Vaksin Hari Ini',
                'icon' => 'fa-syringe',
                'icon_bg' => 'bg-rose-100 text-rose-600',
                'badge_bg' => 'bg-rose-50 text-rose-700 border-rose-200',
                'url' => route('kesehatan.index') . '#jadwal-vaksin',
                'time' => $isTomorrow ? 'Besok (H-1)' : 'Hari Ini',
                'priority' => 0,
            ]);
        }

        // 5b. Pengecekan Jadwal Vaksinasi & Obat Cacing Berkala (60 Hari) jika belum ada jadwal vaksin aktif
        $totalTernak = Ternak::where('user_id', $userId)->count();
        $hasActiveJadwalVaksin = JadwalVaksin::where('user_id', $userId)
            ->where('status', 'Terjadwal')
            ->whereDate('tanggal_jadwal', '>=', $todayStr)
            ->exists();

        if ($totalTernak > 0 && ! $hasActiveJadwalVaksin) {
            $vaksinasiTerakhir = Kesehatan::where('user_id', $userId)
                ->whereIn('kategori', ['Vaksinasi & Imunisasi', 'Pemberian Obat Cacing'])
                ->latest('tanggal')
                ->first();

            $perluVaksin = false;
            $pesanVaksin = '';

            if (! $vaksinasiTerakhir) {
                $perluVaksin = true;
                $pesanVaksin = 'Belum ada catatan vaksinasi/obat cacing berkala pada kambing Anda.';
            } elseif ($vaksinasiTerakhir->tanggal && \Carbon\Carbon::parse($vaksinasiTerakhir->tanggal)->lt(now()->subDays(60))) {
                $perluVaksin = true;
                $diffDays = (int) \Carbon\Carbon::parse($vaksinasiTerakhir->tanggal)->diffInDays(now());
                $pesanVaksin = 'Vaksinasi/obat cacing terakhir dicatat ' . $diffDays . ' hari lalu. Jadwalkan pemeriksaan berkala.';
            }

            if ($perluVaksin) {
                $notifications->push([
                    'id' => 'jadwal_vaksinasi_berkala',
                    'title' => 'Vaksinasi kambing berkala dalam 7 hari lagi',
                    'highlight' => 'Populasi aktif (' . $totalTernak . ' ekor)',
                    'message' => $pesanVaksin,
                    'action_label' => 'Jadwalkan Vaksin',
                    'type' => 'info',
                    'badge' => 'Vaksinasi',
                    'icon' => 'fa-syringe',
                    'icon_bg' => 'bg-pink-100 text-pink-600',
                    'badge_bg' => 'bg-pink-50 text-pink-700 border-pink-200',
                    'url' => route('kesehatan.index') . '#jadwal-vaksin',
                    'time' => '2 jam lalu',
                    'priority' => 1,
                ]);
            }
        }

        // 6. Pengecekan Piutang Penjualan (Status Belum Lunas)
        $penjualanTertunda = Penjualan::where('user_id', $userId)
            ->whereIn('status_pembayaran', ['DP (Uang Muka)', 'Menunggu Pembayaran'])
            ->get();

        if ($penjualanTertunda->isNotEmpty()) {
            $totalPiutang = $penjualanTertunda->sum('harga_jual');
            $notifications->push([
                'id' => 'penjualan_piutang_' . $penjualanTertunda->count(),
                'title' => 'Pelunasan Transaksi Penjualan',
                'highlight' => $penjualanTertunda->count() . ' transaksi belum lunas (Rp ' . number_format($totalPiutang, 0, ',', '.') . ')',
                'message' => 'Terdapat ' . $penjualanTertunda->count() . ' transaksi penjualan (total Rp ' . number_format($totalPiutang, 0, ',', '.') . ') berstatus belum lunas.',
                'action_label' => 'Cek Penjualan',
                'type' => 'info',
                'badge' => 'Keuangan',
                'icon' => 'fa-money-bill-wave',
                'icon_bg' => 'bg-teal-100 text-teal-600',
                'badge_bg' => 'bg-teal-50 text-teal-700 border-teal-200',
                'url' => route('jual.index'),
                'time' => 'Menunggu Pelunasan',
                'priority' => 4,
            ]);
        }

        // 7. Notifikasi Balasan Admin atas Pesan Kontak milik Pengguna
        if (! empty($user->email)) {
            $balasanAdmin = PesanKontak::whereRaw('LOWER(email) = ?', [Str::lower($user->email)])
                ->where('status', 'dibalas')
                ->whereNotNull('balasan')
                ->latest('dibalas_at')
                ->take(3)
                ->get();

            foreach ($balasanAdmin as $balasan) {
                $notifications->push([
                    'id' => 'balasan_kontak_' . $balasan->id . '_' . ($balasan->dibalas_at?->timestamp ?? 0),
                    'title' => 'Balasan Admin: ' . $balasan->kategori,
                    'highlight' => Str::limit((string) $balasan->balasan, 55),
                    'message' => (string) $balasan->balasan,
                    'action_label' => 'Lihat Inbox',
                    'type' => 'info',
                    'badge' => 'Balasan Admin',
                    'icon' => 'fa-envelope-open-text',
                    'icon_bg' => 'bg-emerald-100 text-emerald-700',
                    'badge_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'url' => route('inbox.index'),
                    'time' => $balasan->dibalas_at ? $balasan->dibalas_at->diffForHumans() : 'Baru saja',
                    'priority' => 0,
                ]);
            }
        }

        return $notifications->sortBy('priority')->values();
    }

    /**
     * Get automated notifications for Administrator users.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private static function getNotificationsForAdmin(): Collection
    {
        $notifications = collect();

        // 1. Pesan Kontak Masuk yang Belum Dibaca
        $pesanBaru = PesanKontak::where('status', 'baru')
            ->latest()
            ->take(5)
            ->get();

        foreach ($pesanBaru as $pesan) {
            $notifications->push([
                'id' => 'admin_pesan_baru_' . $pesan->id,
                'title' => 'Pesan Baru dari ' . $pesan->nama,
                'highlight' => $pesan->kategori . ' • ' . Str::limit((string) $pesan->pesan, 45),
                'message' => $pesan->kategori . ': ' . Str::limit((string) $pesan->pesan, 80),
                'action_label' => 'Lihat Pesan Masuk',
                'type' => 'warning',
                'badge' => 'Pesan Masuk',
                'icon' => 'fa-envelope',
                'icon_bg' => 'bg-amber-100 text-amber-700',
                'badge_bg' => 'bg-amber-50 text-amber-700 border-amber-200',
                'url' => route('admin.pesan'),
                'time' => $pesan->created_at ? $pesan->created_at->diffForHumans() : 'Baru saja',
                'priority' => 0,
            ]);
        }

        // 2. Pendaftaran Akun Peternak Baru (7 Hari Terakhir)
        $peternakBaru = User::where('role', 'peternak')
            ->where('created_at', '>=', now()->subDays(7))
            ->latest()
            ->take(3)
            ->get();

        foreach ($peternakBaru as $peternak) {
            $notifications->push([
                'id' => 'admin_peternak_baru_' . $peternak->id,
                'title' => 'Peternak Baru: ' . $peternak->name,
                'highlight' => $peternak->nama_peternakan ?: $peternak->email,
                'message' => ($peternak->nama_peternakan ?: $peternak->email) . ' baru terdaftar di platform KambingKu.',
                'action_label' => 'Kelola Peternak',
                'type' => 'info',
                'badge' => 'Peternak Baru',
                'icon' => 'fa-user-plus',
                'icon_bg' => 'bg-emerald-100 text-emerald-700',
                'badge_bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'url' => route('admin.peternak'),
                'time' => $peternak->created_at ? $peternak->created_at->diffForHumans() : 'Baru saja',
                'priority' => 1,
            ]);
        }

        // 3. Akun Peternak Nonaktif
        $nonaktifCount = User::where('role', 'peternak')
            ->where('status_akun', '!=', 'aktif')
            ->count();

        if ($nonaktifCount > 0) {
            $notifications->push([
                'id' => 'admin_peternak_nonaktif_' . $nonaktifCount,
                'title' => $nonaktifCount . ' Akun Peternak Nonaktif',
                'highlight' => 'Perlu peninjauan status akun',
                'message' => 'Terdapat ' . $nonaktifCount . ' akun peternak berstatus nonaktif saat ini.',
                'action_label' => 'Cek Peternak',
                'type' => 'danger',
                'badge' => 'Akun Nonaktif',
                'icon' => 'fa-user-slash',
                'icon_bg' => 'bg-rose-100 text-rose-600',
                'badge_bg' => 'bg-rose-50 text-rose-700 border-rose-200',
                'url' => route('admin.peternak'),
                'time' => 'Perlu Tinjauan',
                'priority' => 2,
            ]);
        }

        return $notifications->sortBy('priority')->values();
    }
}
