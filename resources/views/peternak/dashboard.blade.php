@extends('layouts.panel')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Peternakan')
@section('page-subtitle', auth()->user()->nama_peternakan ?? 'Ringkasan Peternakan Anda')

@section('content')

{{-- ===== WELCOME BANNER ===== --}}
<div class="bg-gradient-to-r from-[#0b3223] to-[#1e6642] rounded-2xl p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-md">
    <div>
        <p class="text-emerald-300 text-xs font-semibold mb-1">
            <i class="fa-solid fa-sun mr-1"></i>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="text-white text-lg sm:text-xl font-bold">Selamat datang, {{ auth()->user()->name }}! 👋</h2>
        <p class="text-emerald-200 text-xs mt-1">{{ auth()->user()->nama_peternakan ?? 'Peternakan Anda' }} &mdash; Pantau semua aktivitas ternak hari ini.</p>
    </div>
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('ternak.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-semibold transition-all border border-white/20">
            <i class="fa-solid fa-plus"></i> Tambah Kambing
        </a>
        <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-white rounded-xl text-xs font-semibold transition-all shadow-sm">
            @include('partials.icons.laporan-clipboard', ['class' => 'w-4 h-4 shrink-0']) Laporan
        </a>
    </div>
</div>

{{-- ===== ROW 1: STATUS TERNAK & NOTIFIKASI ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Card Status Ternak --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                        @include('partials.icons.ternak-goat', ['class' => 'w-4 h-4 shrink-0'])
                    </span>
                    Status Ternak
                </h3>
                <a href="{{ route('ternak.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1 transition-colors">
                    Lihat Detail <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-6 sm:gap-8">
                {{-- Donut Chart Ring --}}
                <div class="relative w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center shrink-0 mx-auto sm:mx-0">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="38" stroke="#dcfce7" stroke-width="10" fill="transparent" />
                        @php
                            $circ = 2 * pi() * 38; // ~238.76
                            $dashoffset = $circ * (1 - ($persenSehat / 100));
                        @endphp
                        <circle cx="50" cy="50" r="38"
                            stroke="#10b981"
                            stroke-width="10"
                            stroke-dasharray="{{ $circ }}"
                            stroke-dashoffset="{{ $dashoffset }}"
                            stroke-linecap="round"
                            fill="transparent"
                            class="transition-all duration-700 ease-out" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl sm:text-3xl font-black text-gray-900 leading-none">{{ $persenSehat }}%</span>
                        <span class="text-xs font-bold text-emerald-600 mt-1">Sehat</span>
                    </div>
                </div>

                {{-- Status Ternak Details --}}
                <div class="flex-1 space-y-2.5">
                    <div class="flex items-center justify-between text-xs sm:text-sm pb-1.5 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-600 shrink-0"></span>
                            <span class="text-gray-700 font-semibold">Total</span>
                        </div>
                        <span class="font-extrabold text-gray-900">{{ $totalTernak }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Sehat</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakSehat }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Sakit</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakSakitCount }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Dalam Perawatan</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakDalamPerawatan }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-600 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Karantina</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakKarantina }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-pink-500 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Bunting</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakBunting }} ekor</span>
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0"></span>
                            <span class="text-gray-600 font-medium">Terjual</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $ternakTerjual }} ekor</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Banner (Sesuai Referensi Gambar 1) --}}
        <div class="mt-5 py-2.5 px-4 rounded-xl {{ $ternakSakit == 0 ? 'bg-[#eafaf1] text-[#13663b] border border-emerald-100' : 'bg-amber-50 text-amber-800 border border-amber-100' }} flex items-center gap-2.5 text-xs font-semibold">
            <i class="fa-solid {{ $ternakSakit == 0 ? 'fa-circle-check text-[#13663b]' : 'fa-circle-exclamation text-amber-600' }} text-sm shrink-0"></i>
            <span>
                @if($totalTernak == 0)
                    Belum ada data ternak terdaftar
                @elseif($ternakSakit == 0)
                    Kondisi ternak dalam keadaan baik
                @else
                    {{ $ternakSakit }} ekor ternak membutuhkan perhatian medis
                @endif
            </span>
        </div>
    </div>

    {{-- Card Notifikasi & Pengingat (Sesuai Referensi Gambar Pengguna) --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-bell"></i>
                    </span>
                    Notifikasi & Pengingat
                </h3>
                <a href="{{ route('kesehatan.index') }}" class="text-xs text-amber-600 hover:text-amber-700 font-semibold flex items-center gap-1 transition-colors">
                    Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="space-y-4">
                @if(isset($panelNotifications) && $panelNotifications->isNotEmpty())
                    @foreach($panelNotifications->take(4) as $notif)
                        <div class="flex items-center justify-between gap-3 group">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-full {{ $notif['icon_bg'] }} flex items-center justify-center shrink-0 text-sm group-hover:scale-105 transition-transform shadow-2xs">
                                    <i class="fa-solid {{ $notif['icon'] }}"></i>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ $notif['url'] }}" class="text-xs sm:text-sm font-semibold text-gray-800 hover:text-emerald-700 transition-colors block leading-tight">
                                        {{ $notif['title'] }}
                                    </a>
                                    @if(isset($notif['highlight']))
                                        <p class="text-[11px] text-gray-500 font-medium truncate mt-0.5">
                                            {{ $notif['highlight'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <span class="text-xs text-gray-400 whitespace-nowrap shrink-0 font-medium">
                                {{ $notif['time'] }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="py-8 text-center text-gray-400">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2 text-base">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <p class="text-xs font-bold text-gray-700">Semua Jadwal Terpenuhi</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Tidak ada peringatan atau jadwal vaksinasi tertunda.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-5 py-2.5 px-4 rounded-xl bg-gray-50 text-gray-600 border border-gray-100 flex items-center justify-between text-xs">
            <span class="text-gray-500 font-medium">Pengecekan Otomatis</span>
            <span class="font-bold text-emerald-700"><i class="fa-solid fa-clock-rotate-left mr-1"></i> Real-time Aktif</span>
        </div>
    </div>
</div>

{{-- ===== ROW 2: JENIS KAMBING & AKTIVITAS TERBARU (Sesuai Referensi Gambar 2) ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Card Jenis Kambing (Sesuai Referensi Gambar 2 Kiri) --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                    <i class="fa-solid fa-chart-simple"></i>
                </span>
                Jenis Kambing
            </h3>
            <a href="{{ route('ternak.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1 transition-colors">
                Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="flex items-center gap-6 sm:gap-8">
            {{-- Donut Multi-segment Chart --}}
            @php
                $palette = [
                    '#2563eb', // Blue
                    '#10b981', // Emerald
                    '#f59e0b', // Amber
                    '#8b5cf6', // Purple
                    '#ec4899', // Pink
                    '#06b6d4', // Cyan
                ];
                $radius = 38;
                $circ = 2 * pi() * $radius; // ~238.76
                $runningOffset = 0;
                $rasColorMap = [];
                $i = 0;
                foreach($rasCounts as $rasName => $cnt) {
                    $rasColorMap[$rasName] = $palette[$i % count($palette)];
                    $i++;
                }
            @endphp

            <div class="relative w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center shrink-0">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="38" stroke="#f3f4f6" stroke-width="10" fill="transparent" />
                    @php $runningOffset = 0; @endphp
                    @foreach($rasCounts as $rasName => $cnt)
                        @php
                            $ratio = $totalTernak > 0 ? ($cnt / $totalTernak) : 0;
                            $dashLength = $ratio * $circ;
                            $gapLength = $circ - $dashLength;
                            $color = $rasColorMap[$rasName];
                        @endphp
                        @if($dashLength > 0)
                        <circle cx="50" cy="50" r="38"
                            stroke="{{ $color }}"
                            stroke-width="10"
                            stroke-dasharray="{{ $dashLength }} {{ $gapLength }}"
                            stroke-dashoffset="{{ -$runningOffset }}"
                            fill="transparent"
                            class="transition-all duration-700" />
                        @php $runningOffset += $dashLength; @endphp
                        @endif
                    @endforeach
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl sm:text-3xl font-black text-gray-900 leading-none">{{ $totalTernak }}</span>
                    <span class="text-xs font-semibold text-gray-400 mt-1">Ekor</span>
                </div>
            </div>

            {{-- Ras List Legend --}}
            <div class="flex-1 space-y-3">
                @forelse($rasCounts as $rasName => $cnt)
                    @php
                        $pct = $totalTernak > 0 ? round(($cnt / $totalTernak) * 100) : 0;
                        $color = $rasColorMap[$rasName];
                    @endphp
                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $color }};"></span>
                            <span class="text-gray-700 font-medium truncate">{{ $rasName }}</span>
                        </div>
                        <span class="font-bold text-gray-900 ml-2 shrink-0">{{ $pct }}%</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 py-6 text-center">Belum ada data ternak</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Card Aktivitas Terbaru (Sesuai Referensi Gambar 2 Kanan) --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
                Aktivitas Terbaru
            </h3>
            <a href="{{ route('ternak.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1 transition-colors">
                Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        {{-- Timeline Feed --}}
        <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-emerald-200">
            @forelse($aktivitasTerbaru as $act)
            <div class="relative flex items-center justify-between gap-3 group">
                {{-- Timeline Dot --}}
                <span class="absolute -left-6 top-1/2 -translate-y-1/2 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-white"></span>
                
                {{-- Icon & Description --}}
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl {{ $act['icon_bg'] }} flex items-center justify-center shrink-0 text-sm group-hover:scale-105 transition-transform shadow-xs">
                        @if(($act['type'] ?? null) === 'ternak')
                            @include('partials.icons.ternak-goat', ['class' => 'w-4 h-4 shrink-0'])
                        @else
                            <i class="fa-solid {{ $act['icon'] }}"></i>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <a href="{{ $act['url'] }}" class="text-xs sm:text-sm font-semibold text-gray-800 hover:text-emerald-700 transition-colors truncate block">
                            {{ $act['title'] }}
                        </a>
                    </div>
                </div>

                {{-- Timestamp --}}
                <div class="shrink-0 text-right">
                    <span class="text-xs font-medium text-gray-400 block whitespace-nowrap">
                        @if($act['time'])
                            @php $cTime = \Carbon\Carbon::parse($act['time']); @endphp
                            @if($cTime->isToday())
                                Hari ini, {{ $cTime->format('H:i') }}
                            @elseif($cTime->isYesterday())
                                Kemarin, {{ $cTime->format('H:i') }}
                            @else
                                {{ $cTime->translatedFormat('d M, H:i') }}
                            @endif
                        @else
                            -
                        @endif
                    </span>
                </div>
            </div>
            @empty
            <div class="py-8 text-center text-gray-400 text-xs">
                <i class="fa-solid fa-clock-rotate-left text-gray-300 text-3xl block mb-2"></i>
                Belum ada riwayat aktivitas
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ===== TIPS PETERNAKAN HARI INI ===== --}}
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 shrink-0">
                <i class="fa-solid fa-lightbulb"></i>
            </span>
            Tips Peternakan Hari Ini
        </h3>
        <span class="text-xs text-gray-400 font-medium">Praktik Terbaik</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-gray-50/60 border border-gray-100 hover:border-emerald-200 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0 text-[#1e6642]">
                <i class="fa-solid fa-droplet text-sm"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 mb-0.5">Pastikan Air Bersih</p>
                <p class="text-[11px] text-gray-500 leading-relaxed">Kambing butuh air minum bersih 1–3 liter/hari. Ganti air setiap pagi secara teratur.</p>
            </div>
        </div>

        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-gray-50/60 border border-gray-100 hover:border-emerald-200 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-amber-700">
                @include('partials.icons.pakan-rice', ['class' => 'w-5 h-5 shrink-0'])
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 mb-0.5">Jadwal Pakan Teratur</p>
                <p class="text-[11px] text-gray-500 leading-relaxed">Beri hijauan segar 2× sehari — pagi dan sore — untuk menjamin pertumbuhan bobot optimal.</p>
            </div>
        </div>

        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-gray-50/60 border border-gray-100 hover:border-emerald-200 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center shrink-0 text-blue-700">
                <i class="fa-solid fa-syringe text-sm"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 mb-0.5">Vaksinasi Rutin</p>
                <p class="text-[11px] text-gray-500 leading-relaxed">Jadwalkan vaksinasi & pemberian obat cacing berkala untuk mencegah timbulnya wabah penyakit.</p>
            </div>
        </div>
    </div>
</div>

@endsection
