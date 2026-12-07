@extends('layouts.panel')
@section('title', 'Admin Dashboard')
@section('page-title', 'Pusat Kontrol Administrator')
@section('page-subtitle', 'Manajemen akun peternak dan pesan konsultasi platform KambingKu')

@section('content')
{{-- ===== WELCOME BANNER ADMIN ===== --}}
<div class="bg-gradient-to-r from-[#0b3223] to-[#1e6642] rounded-2xl p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-md text-white">
    <div>
        <p class="text-emerald-300 text-xs font-semibold mb-1">
            <i class="fa-solid fa-sun mr-1"></i>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="text-white text-lg sm:text-xl font-bold flex items-center gap-2">
            Selamat datang, {{ auth()->user()->name }}!
        </h2>
        <p class="text-emerald-200 text-xs mt-1">Pusat Kontrol Administrator &mdash; Kelola keanggotaan peternak dan layani pesan masuk pengguna.</p>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
        <a href="{{ route('admin.peternak') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-semibold transition-all border border-white/20">
            <i class="fa-solid fa-users"></i> Kelola Peternak
        </a>
        <a href="{{ route('admin.pesan') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500 hover:bg-emerald-400 text-white rounded-xl text-xs font-semibold transition-all shadow-sm">
            <i class="fa-solid fa-envelope-open-text"></i> Pesan Masuk
            @if($pesanBaruCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-amber-950">{{ $pesanBaruCount }}</span>
            @endif
        </a>
    </div>
</div>


{{-- ===== GLOBAL STATS CARDS ROW ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Total Peternak --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-users"></i>
            </div>
            <span class="text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-100 px-2 py-0.5 rounded-full">Peternak</span>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">{{ $totalPeternak }}</p>
            <p class="text-xs text-gray-500 font-medium mt-1">Total Akun Terdaftar</p>
            <div class="pt-2 mt-2 border-t border-gray-50 flex items-center justify-between">
                <span class="text-[11px] text-gray-400">Mitra peternak</span>
                <a href="{{ route('admin.peternak') }}" class="text-[11px] text-blue-600 hover:underline font-semibold">Kelola →</a>
            </div>
        </div>
    </div>

    {{-- Peternak Aktif --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">Aktif</span>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">{{ $peternakAktif }} <span class="text-xs font-normal text-gray-400">akun</span></p>
            <p class="text-xs text-gray-500 font-medium mt-1">Akun Peternak Aktif</p>
            <div class="pt-2 mt-2 border-t border-gray-50 flex items-center justify-between">
                <span class="text-[11px] text-emerald-600 font-medium">Terverifikasi</span>
                <a href="{{ route('admin.peternak', ['status' => 'aktif']) }}" class="text-[11px] text-emerald-700 hover:underline font-semibold">Lihat →</a>
            </div>
        </div>
    </div>

    {{-- Akun Nonaktif --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-lg group-hover:bg-red-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <span class="text-[10px] font-bold text-red-700 bg-red-50 border border-red-100 px-2 py-0.5 rounded-full">Nonaktif</span>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">{{ $peternakNonaktif }} <span class="text-xs font-normal text-gray-400">akun</span></p>
            <p class="text-xs text-gray-500 font-medium mt-1">Akun Nonaktif / Diblokir</p>
            <div class="pt-2 mt-2 border-t border-gray-50 flex items-center justify-between">
                <span class="text-[11px] text-gray-400">Status dibatasi</span>
                <a href="{{ route('admin.peternak', ['status' => 'nonaktif']) }}" class="text-[11px] text-red-600 hover:underline font-semibold">Cek →</a>
            </div>
        </div>
    </div>

    {{-- Pesan Masuk Baru --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow group flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <span class="text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-full">Kontak</span>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">{{ $pesanBaruCount }} <span class="text-xs font-normal text-gray-400">baru</span></p>
            <p class="text-xs text-gray-500 font-medium mt-1">Pesan Belum Dibaca</p>
            <div class="pt-2 mt-2 border-t border-gray-50 flex items-center justify-between">
                <span class="text-[11px] text-gray-400">Total: {{ $totalPesanMasuk }} pesan</span>
                <a href="{{ route('admin.pesan') }}" class="text-[11px] text-amber-600 hover:underline font-semibold">Buka →</a>
            </div>
        </div>
    </div>
</div>

{{-- ===== TWO COLUMNS: PETERNAK TERBARU & PESAN MASUK TERBARU ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Peternak Bergabung Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between">
        <div>
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-user-plus"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Peternak Bergabung Terbaru</h3>
                        <p class="text-[11px] text-gray-400">Akun peternak yang baru terdaftar di platform</p>
                    </div>
                </div>
                <a href="{{ route('admin.peternak') }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1 transition-colors">
                    Kelola Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($peternakTerbaru as $pt)
                <div class="p-4 flex items-center justify-between hover:bg-gray-50/70 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-[#1e6642] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                            {{ strtoupper(substr($pt->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate leading-tight">{{ $pt->name }}</p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">
                                <span class="font-medium text-gray-700">{{ $pt->nama_peternakan ?: 'Peternakan Belum Dinamai' }}</span> &bull; {{ $pt->email }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 pl-3">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $pt->status_akun === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($pt->status_akun) }}
                        </span>
                        <p class="text-[11px] text-gray-400 mt-1 font-medium">{{ $pt->created_at?->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fa-solid fa-users text-3xl mb-2 text-gray-300"></i>
                    <p class="text-xs font-semibold">Belum ada peternak terdaftar</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pesan Masuk Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between">
        <div>
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Pesan Masuk Terbaru</h3>
                        <p class="text-[11px] text-gray-400">Pertanyaan terbaru dari formulir Kontak</p>
                    </div>
                </div>
                <a href="{{ route('admin.pesan') }}" class="text-xs text-amber-600 hover:text-amber-700 font-semibold flex items-center gap-1 transition-colors">
                    Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($pesanTerbaru as $pm)
                <a href="{{ route('admin.pesan') }}" class="p-4 flex items-center justify-between hover:bg-gray-50/70 transition-colors block">
                    <div class="min-w-0 pr-3">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-gray-900 truncate">{{ $pm->nama }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold shrink-0">{{ $pm->kategori }}</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $pm->pesan }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        @php
                            $badgePesan = [
                                'baru' => 'bg-amber-100 text-amber-800',
                                'dibaca' => 'bg-blue-100 text-blue-800',
                                'dibalas' => 'bg-emerald-100 text-emerald-800',
                            ][$pm->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $badgePesan }}">
                            {{ ucfirst($pm->status) }}
                        </span>
                        <p class="text-[11px] text-gray-400 mt-1">{{ $pm->created_at?->diffForHumans() }}</p>
                    </div>
                </a>
                @empty
                <div class="p-8 text-center text-gray-400">
                    <i class="fa-solid fa-inbox text-3xl mb-2 text-gray-300"></i>
                    <p class="text-xs font-semibold">Belum ada pesan masuk</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
