<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\Ternak;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        // Statistik Kambing (Status Ternak)
        $semuaTernak = Ternak::where('user_id', $userId)
            ->with(['kesehatans' => fn ($q) => $q->latest('tanggal')->latest('id')])
            ->get();

        $totalTernak = $semuaTernak->count();
        $ternakSehat = $semuaTernak->where('status', 'Sehat')->count();
        $ternakSakitCount = $semuaTernak->where('status', 'Sakit')->count();
        $ternakKarantina = $semuaTernak->where('status', 'Karantina')->count();
        $ternakBunting = $semuaTernak->where('status', 'Bunting')->count();
        $ternakTerjual = $semuaTernak->where('status', 'Terjual')->count();

        $ternakDalamPerawatan = $semuaTernak->filter(function (Ternak $ternak): bool {
            if (! in_array($ternak->status, ['Sakit', 'Karantina'], true)) {
                return false;
            }
            $latestKesehatan = $ternak->kesehatans->first();

            return $latestKesehatan !== null && $latestKesehatan->status_kondisi === 'Dalam Perawatan';
        })->count();

        $ternakSakit = $ternakSakitCount + $ternakKarantina;
        $ternakPerawatan = $ternakSakitCount;
        $persenSehat = $totalTernak > 0 ? (int) round(($ternakSehat / $totalTernak) * 100) : 100;

        // Statistik Pakan Bulan Ini
        $totalPakanBulanIni = Pakan::where('user_id', $userId)
            ->where('tipe_transaksi', 'Pemberian Pakan Harian')
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah_kg');

        $biayaPakanBulanIni = Pakan::where('user_id', $userId)
            ->whereMonth('tanggal', now()->month)
            ->get()
            ->sum('biaya');

        // Statistik Penjualan
        $penjualanBulanIni = Penjualan::where('user_id', $userId)
            ->whereMonth('tanggal_jual', now()->month)
            ->get();
        $totalPenjualanBulanIni = $penjualanBulanIni->sum('harga_jual');
        $labaBulanIni = $penjualanBulanIni->sum('laba_bersih');

        // Data Terbaru
        $ternakTerbaru = Ternak::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $kesehatanTerbaru = Kesehatan::where('user_id', $userId)
            ->with('ternak')
            ->latest('tanggal')
            ->take(4)
            ->get();

        $penjualanTerbaru = Penjualan::where('user_id', $userId)
            ->with('ternak')
            ->latest('tanggal_jual')
            ->take(4)
            ->get();

        // Distribusi Ras Kambing
        $rasCounts = Ternak::where('user_id', $userId)
            ->selectRaw('jenis_ras, count(*) as count')
            ->groupBy('jenis_ras')
            ->pluck('count', 'jenis_ras');

        // Gabungan Aktivitas Terbaru untuk Feed Timeline (Maksimal 4 item sesuai referensi)
        $aktivitas = collect();

        foreach ($penjualanTerbaru as $p) {
            $kode = $p->ternak ? $p->ternak->kode_ternak : 'Kambing';
            $aktivitas->push([
                'type' => 'penjualan',
                'title' => 'Penjualan ' . $kode . ' (' . $p->nama_pembeli . ')',
                'subtitle' => 'Rp ' . number_format($p->harga_jual, 0, ',', '.') . ' &bull; ' . $p->status_pembayaran,
                'icon' => 'fa-cart-shopping',
                'icon_bg' => 'bg-emerald-50 text-emerald-700',
                'time' => $p->created_at ?: $p->tanggal_jual,
                'url' => route('jual.index'),
            ]);
        }

        foreach ($kesehatanTerbaru as $k) {
            $kode = $k->ternak ? $k->ternak->kode_ternak : 'Kambing';
            $labelMedis = $k->obat_tindakan ?: ($k->diagnosa ?: $k->kategori);
            $aktivitas->push([
                'type' => 'kesehatan',
                'title' => $kode . ' ' . $labelMedis,
                'subtitle' => $k->kategori . ' &bull; Status: ' . $k->status_kondisi,
                'icon' => 'fa-syringe',
                'icon_bg' => 'bg-blue-50 text-blue-700',
                'time' => $k->created_at ?: $k->tanggal,
                'url' => route('kesehatan.index'),
            ]);
        }

        $pakanTerbaru = Pakan::where('user_id', $userId)
            ->latest('tanggal')
            ->take(4)
            ->get();

        foreach ($pakanTerbaru as $pk) {
            $aktivitas->push([
                'type' => 'pakan',
                'title' => $pk->tipe_transaksi . ' ' . number_format($pk->jumlah_kg, 1) . ' kg',
                'subtitle' => $pk->jenis_pakan . ' (' . $pk->kategori . ')',
                'icon' => 'fa-leaf',
                'icon_bg' => 'bg-amber-50 text-amber-700',
                'time' => $pk->created_at ?: $pk->tanggal,
                'url' => route('pakan.index'),
            ]);
        }

        foreach ($ternakTerbaru as $t) {
            $aktivitas->push([
                'type' => 'ternak',
                'title' => 'Kambing ' . $t->kode_ternak . ' ditambahkan',
                'subtitle' => $t->jenis_ras . ' &bull; ' . ($t->bobot_kg ? $t->bobot_kg . ' kg' : $t->status),
                'icon' => 'ternak-goat',
                'icon_bg' => 'bg-teal-50 text-teal-700',
                'time' => $t->created_at,
                'url' => route('ternak.index'),
            ]);
        }

        $aktivitasTerbaru = $aktivitas->sortByDesc(function ($item) {
            return $item['time'] ? \Carbon\Carbon::parse($item['time'])->timestamp : 0;
        })->values()->take(4);

        return view('peternak.dashboard', compact(
            'totalTernak',
            'ternakSehat',
            'ternakSakitCount',
            'ternakDalamPerawatan',
            'ternakPerawatan',
            'ternakKarantina',
            'ternakSakit',
            'ternakBunting',
            'ternakTerjual',
            'persenSehat',
            'totalPakanBulanIni',
            'biayaPakanBulanIni',
            'totalPenjualanBulanIni',
            'labaBulanIni',
            'ternakTerbaru',
            'kesehatanTerbaru',
            'penjualanTerbaru',
            'rasCounts',
            'aktivitasTerbaru'
        ));
    }
}
