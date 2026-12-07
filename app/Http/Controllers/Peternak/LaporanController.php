<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\Ternak;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $tahun = $request->input('tahun', now()->year);

        // 1. Populasi Ternak
        $populasiStatus = Ternak::where('user_id', $userId)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $populasiKelamin = Ternak::where('user_id', $userId)
            ->where('status', '!=', 'Terjual')
            ->selectRaw('jenis_kelamin, count(*) as total')
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $populasiRas = Ternak::where('user_id', $userId)
            ->where('status', '!=', 'Terjual')
            ->selectRaw('jenis_ras, count(*) as total, avg(bobot_kg) as rata_bobot')
            ->groupBy('jenis_ras')
            ->get();

        // 2. Keuangan Penjualan per Bulan di Tahun Ini (agregasi PHP atas data terenkripsi)
        $penjualanTahun = Penjualan::where('user_id', $userId)
            ->whereYear('tanggal_jual', $tahun)
            ->get();

        $penjualanBulanan = $penjualanTahun
            ->groupBy(fn (Penjualan $p): int => Carbon::parse($p->tanggal_jual)->month)
            ->map(fn ($items, int|string $bulan): object => (object) [
                'bulan' => (int) $bulan,
                'omset' => $items->sum('harga_jual'),
                'modal' => $items->sum('biaya_operasional'),
                'laba' => $items->sum('laba_bersih'),
            ])
            ->sortBy('bulan')
            ->keyBy('bulan');

        // 3. Biaya Pakan per Kategori
        $pakanTahun = Pakan::where('user_id', $userId)
            ->whereYear('tanggal', $tahun)
            ->get();

        $pakanKategori = $pakanTahun
            ->groupBy('kategori')
            ->map(fn ($items, string $kat): object => (object) [
                'kategori' => $kat,
                'total_kg' => $items->sum('jumlah_kg'),
                'total_biaya' => $items->sum('biaya'),
            ])
            ->values();

        // 4. Biaya Medis / Kesehatan
        $kesehatanTahun = Kesehatan::where('user_id', $userId)
            ->whereYear('tanggal', $tahun)
            ->get();

        $kesehatanKategori = $kesehatanTahun
            ->groupBy('kategori')
            ->map(fn ($items, string $kat): object => (object) [
                'kategori' => $kat,
                'total_kasus' => $items->count(),
                'total_biaya' => $items->sum('biaya'),
            ])
            ->values();

        // Ringkasan Total
        $totalTernakAktif = Ternak::where('user_id', $userId)->where('status', '!=', 'Terjual')->count();
        $totalOmsetTahun = $penjualanTahun->sum('harga_jual');
        $totalLabaTahun = $penjualanTahun->sum('laba_bersih');
        $totalBiayaPakanTahun = $pakanTahun->sum('biaya');
        $totalBiayaMedisTahun = $kesehatanTahun->sum('biaya');

        $isPrint = $request->boolean('print');

        return view('peternak.laporan', compact(
            'tahun',
            'populasiStatus',
            'populasiKelamin',
            'populasiRas',
            'penjualanBulanan',
            'pakanKategori',
            'kesehatanKategori',
            'totalTernakAktif',
            'totalOmsetTahun',
            'totalLabaTahun',
            'totalBiayaPakanTahun',
            'totalBiayaMedisTahun',
            'isPrint'
        ));
    }
}
