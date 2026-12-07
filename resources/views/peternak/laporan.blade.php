@extends('layouts.panel')
@section('title', 'Laporan Peternakan & Keuangan')
@section('page-title', 'Laporan Peternakan & Keuangan')
@section('page-subtitle', 'Rekapitulasi data populasi, pakan, kesehatan, dan keuangan tahunan')

@section('content')
{{-- Filter & Print Action --}}
<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <form method="GET" action="{{ route('laporan.index') }}" class="flex items-center gap-2">
        <label for="tahun" class="text-xs font-semibold text-gray-700">Tahun Laporan:</label>
        <select name="tahun" id="tahun" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white font-semibold text-gray-800">
            @for($y = date('Y'); $y >= date('Y') - 4; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </form>

    <div class="flex items-center gap-2">
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] hover:scale-105 hover:-translate-y-0.5 active:scale-95 text-white rounded-xl text-sm font-semibold shadow-sm transition-all duration-300">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>
</div>

{{-- Print Header (Only visible on paper) --}}
<div class="hidden print-only mb-6 border-b pb-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">KambingKu - Sistem Manajemen Peternakan</h2>
            <p class="text-sm text-gray-600">Laporan Tahunan Peternakan: <strong>{{ auth()->user()->nama_peternakan ?? auth()->user()->name }}</strong></p>
            <p class="text-xs text-gray-500">Tahun: {{ $tahun }} | Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</p>
        </div>
    </div>
</div>

{{-- Financial Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 text-xs font-bold text-[#1e6642] uppercase tracking-wider mb-2">
            <span class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700"><i class="fa-solid fa-sack-dollar"></i></span>
            Omset Penjualan
        </div>
        <p class="text-xl font-extrabold text-[#1e6642]">Rp {{ number_format($totalOmsetTahun, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Total pendapatan tahun {{ $tahun }}</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 text-xs font-bold text-[#1e6642] uppercase tracking-wider mb-2">
            <span class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700"><i class="fa-solid fa-coins"></i></span>
            Laba Bersih
        </div>
        <p class="text-xl font-extrabold text-[#1e6642]">Rp {{ number_format($totalLabaTahun, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Laba kotor dikurangi biaya trx</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 text-xs font-bold text-[#1e6642] uppercase tracking-wider mb-2">
            <span class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700">@include('partials.icons.pakan-rice', ['class' => 'w-4 h-4 shrink-0'])</span>
            Biaya Pakan
        </div>
        <p class="text-xl font-extrabold text-[#1e6642]">Rp {{ number_format($totalBiayaPakanTahun, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Pengeluaran pakan tahun {{ $tahun }}</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center gap-2 text-xs font-bold text-[#1e6642] uppercase tracking-wider mb-2">
            <span class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-700"><i class="fa-solid fa-kit-medical"></i></span>
            Biaya Medis
        </div>
        <p class="text-xl font-extrabold text-[#1e6642]">Rp {{ number_format($totalBiayaMedisTahun, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Biaya obat & perawatan ternak</p>
    </div>
</div>

{{-- Section 1: Demografi & Populasi Ternak --}}
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fa-solid fa-chart-pie text-emerald-600"></i> Populasi & Demografi Ternak (Aktif: {{ $totalTernakAktif }} Ekor)
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Status Populasi --}}
        <div class="border border-gray-100 rounded-xl p-4 bg-gray-50/50">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Distribusi Status</h4>
            <div class="space-y-2">
                @forelse($populasiStatus as $st => $cnt)
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">{{ $st }}</span>
                    <span class="font-bold text-gray-800 px-2 py-0.5 rounded bg-white border border-gray-200 text-xs">{{ $cnt }} ekor</span>
                </div>
                @empty
                <p class="text-xs text-gray-400">Belum ada data</p>
                @endforelse
            </div>
        </div>

        {{-- Jenis Kelamin --}}
        <div class="border border-gray-100 rounded-xl p-4 bg-gray-50/50">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Jenis Kelamin (Aktif)</h4>
            <div class="space-y-2">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-blue-700 flex items-center gap-1.5"><i class="fa-solid fa-mars"></i> Jantan</span>
                    <span class="font-bold text-gray-800 px-2 py-0.5 rounded bg-white border border-gray-200 text-xs">{{ $populasiKelamin['Jantan'] ?? 0 }} ekor</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-pink-700 flex items-center gap-1.5"><i class="fa-solid fa-venus"></i> Betina</span>
                    <span class="font-bold text-gray-800 px-2 py-0.5 rounded bg-white border border-gray-200 text-xs">{{ $populasiKelamin['Betina'] ?? 0 }} ekor</span>
                </div>
            </div>
        </div>

        {{-- Ras & Rata-rata Bobot --}}
        <div class="border border-gray-100 rounded-xl p-4 bg-gray-50/50">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Ras & Rata-rata Bobot</h4>
            <div class="space-y-2 max-h-48 overflow-y-auto">
                @forelse($populasiRas as $pr)
                <div class="flex justify-between items-center text-xs">
                    <span class="text-gray-700 truncate max-w-[140px]">{{ $pr->jenis_ras }}</span>
                    <span class="font-semibold text-gray-800 text-right">
                        {{ $pr->total }} ekor <span class="text-gray-400 font-normal">({{ number_format($pr->rata_bobot, 1) }} kg)</span>
                    </span>
                </div>
                @empty
                <p class="text-xs text-gray-400">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Section 2: Rekapitulasi Penjualan Bulanan (12 Bulan) --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <i class="fa-solid fa-chart-column text-emerald-600"></i> Rekap Penjualan Bulanan Tahun {{ $tahun }}
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Bulan</th>
                    <th class="px-4 py-3 text-right">Omset Penjualan</th>
                    <th class="px-4 py-3 text-right">Biaya Operasional</th>
                    <th class="px-4 py-3 text-right">Laba Bersih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php
                    $namaBulan = [
                        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni',
                        7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                    ];
                    $totOmset = 0; $totModal = 0; $totLaba = 0;
                @endphp
                @for($b = 1; $b <= 12; $b++)
                    @php
                        $row = $penjualanBulanan->get($b);
                        $omset = $row ? $row->omset : 0;
                        $modal = $row ? $row->modal : 0;
                        $laba = $row ? $row->laba : 0;
                        $totOmset += $omset;
                        $totModal += $modal;
                        $totLaba += $laba;
                    @endphp
                    <tr class="hover:bg-emerald-50/30 transition-colors {{ $omset > 0 ? 'bg-emerald-50/15' : '' }}">
                        <td class="px-4 py-2.5 font-medium text-gray-700">{{ $namaBulan[$b] }}</td>
                        <td class="px-4 py-2.5 text-right {{ $omset > 0 ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                            {{ $omset > 0 ? 'Rp ' . number_format($omset, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-2.5 text-right text-gray-600">
                            {{ $modal > 0 ? 'Rp ' . number_format($modal, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-2.5 text-right {{ $laba > 0 ? 'font-bold text-[#1e6642]' : 'text-gray-400' }}">
                            {{ $laba > 0 ? 'Rp ' . number_format($laba, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                @endfor
            </tbody>
            <tfoot class="bg-gray-50 font-bold text-xs uppercase text-gray-700 border-t border-gray-200">
                <tr>
                    <td class="px-4 py-3">Total Akumulasi</td>
                    <td class="px-4 py-3 text-right text-gray-900">Rp {{ number_format($totOmset, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($totModal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right text-[#1e6642]">Rp {{ number_format($totLaba, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- Section 3: Biaya Pakan & Kesehatan --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Biaya Pakan --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bowl-food text-[#1e6642]"></i> Alokasi Pakan per Kategori ({{ $tahun }})
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Kategori Pakan</th>
                        <th class="px-3 py-2 text-right">Total Kg</th>
                        <th class="px-3 py-2 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pakanKategori as $pk)
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        <td class="px-3 py-2.5 font-medium text-gray-700">{{ $pk->kategori }}</td>
                        <td class="px-3 py-2.5 text-right text-gray-800 font-semibold">{{ number_format($pk->total_kg, 1) }} kg</td>
                        <td class="px-3 py-2.5 text-right text-[#1e6642] font-semibold">Rp {{ number_format($pk->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-3 py-6 text-center text-xs text-gray-400">Tidak ada pengeluaran pakan tahun {{ $tahun }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Biaya Medis --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-stethoscope text-[#1e6642]"></i> Kasus Kesehatan & Biaya Medis ({{ $tahun }})
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Kategori Penanganan</th>
                        <th class="px-3 py-2 text-center">Jumlah Kasus</th>
                        <th class="px-3 py-2 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kesehatanKategori as $kk)
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        <td class="px-3 py-2.5 font-medium text-gray-700">{{ $kk->kategori }}</td>
                        <td class="px-3 py-2.5 text-center text-gray-800 font-semibold">{{ $kk->total_kasus }} tindakan</td>
                        <td class="px-3 py-2.5 text-right text-[#1e6642] font-semibold">Rp {{ number_format($kk->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-3 py-6 text-center text-xs text-gray-400">Tidak ada data medis tahun {{ $tahun }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
