@extends('layouts.panel')
@section('title', 'Kelola Peternak')
@section('page-title', 'Manajemen Pengguna / Peternak')
@section('page-subtitle', 'Kelola akun peternak, validasi keanggotaan, dan pantau status aktif seluruh mitra peternak')

@section('content')
{{-- ===== SUMMARY CARDS ROW ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    {{-- Total Peternak --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Akun Peternak</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalPeternak }} <span class="text-xs font-normal text-gray-400">akun</span></p>
        </div>
    </div>

    {{-- Peternak Aktif --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-user-check"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Peternak Aktif</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $peternakAktif }} <span class="text-xs font-normal text-gray-400">akun</span></p>
        </div>
    </div>

    {{-- Peternak Nonaktif --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-user-xmark"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Nonaktif / Diblokir</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $peternakNonaktif }} <span class="text-xs font-normal text-gray-400">akun</span></p>
        </div>
    </div>
</div>

{{-- ===== HEADER & FILTER BAR ===== --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <div>
        <p class="text-sm text-gray-500">
            Total <span class="font-bold text-emerald-800">{{ $peternaks->total() }}</span> akun peternak terdaftar
        </p>
    </div>
</div>

{{-- Filter Card Container --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.peternak') }}" class="flex flex-col md:flex-row flex-wrap items-stretch md:items-center gap-3">
        <div class="flex-1 min-w-[220px]">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, peternakan, atau alamat..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
            </div>
        </div>
        <div class="w-full sm:w-auto min-w-[180px]">
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Status Akun</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif / Diblokir</option>
            </select>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-filter text-xs"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.peternak') }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-semibold transition-all text-center">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- ===== PETERNAK TABLE ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[180px]">PETERNAK</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[160px]">NAMA PETERNAKAN</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[180px]">KONTAK & LOKASI</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">STATUS AKUN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($peternaks as $p)
                <tr class="hover:bg-emerald-50/20 transition-colors">
                    {{-- Peternak --}}
                    <td class="px-3.5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-[#1e6642] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                                {{ strtoupper(substr($p->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <span class="font-bold text-gray-900 block truncate">{{ $p->name }}</span>
                                <span class="text-xs text-gray-400 font-normal truncate block">{{ $p->email }}</span>
                            </div>
                        </div>
                    </td>

                    {{-- Nama Peternakan --}}
                    <td class="px-3.5 py-3 text-gray-700">
                        @if($p->nama_peternakan)
                            <span class="font-semibold text-gray-900 text-xs sm:text-sm flex items-center gap-1.5">
                                <i class="fa-solid fa-warehouse text-emerald-600 text-xs shrink-0"></i>
                                <span class="truncate">{{ $p->nama_peternakan }}</span>
                            </span>
                        @else
                            <span class="text-gray-400 italic text-xs">Belum diatur</span>
                        @endif
                    </td>

                    {{-- Kontak & Alamat --}}
                    <td class="px-3.5 py-3 text-xs">
                        @if($p->no_hp)
                            @php
                                $waNum = preg_replace('/[^0-9]/', '', $p->no_hp);
                                if (str_starts_with($waNum, '0')) {
                                    $waNum = '62' . substr($waNum, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noreferrer" class="font-semibold text-gray-800 hover:text-emerald-700 transition-colors inline-flex items-center gap-1">
                                <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                                <span>{{ $p->no_hp }}</span>
                            </a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                        <p class="truncate max-w-xs text-gray-400 mt-0.5" title="{{ $p->alamat }}">
                            <i class="fa-solid fa-location-dot text-[10px] mr-1"></i>{{ $p->alamat ?: 'Alamat belum diatur' }}
                        </p>
                    </td>

                    {{-- Status Akun --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ $p->status_akun === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $p->status_akun === 'aktif' ? 'bg-emerald-600' : 'bg-red-600' }} mr-1.5 self-center"></span>
                            {{ $p->status_akun === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap">
                        <form action="{{ route('admin.peternak.toggle', $p) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin {{ $p->status_akun === 'aktif' ? 'menonaktifkan' : 'mengaktifkan' }} akun peternak ini?')">
                            @csrf @method('PATCH')
                            @if($p->status_akun === 'aktif')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-xl text-xs font-semibold border border-red-200 transition-all cursor-pointer shadow-2xs">
                                    <i class="fa-solid fa-ban text-[11px]"></i> Nonaktifkan
                                </button>
                            @else
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 rounded-xl text-xs font-semibold border border-emerald-200 transition-all cursor-pointer shadow-2xs">
                                    <i class="fa-solid fa-check text-[11px]"></i> Aktifkan
                                </button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-users text-4xl mb-3 text-gray-300"></i>
                        <p class="text-sm font-semibold">Tidak ada data peternak yang sesuai</p>
                        <p class="text-xs mt-1">Coba sesuaikan kata kunci pencarian atau filter status akun</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ===== CUSTOM PAGINATION BAR ===== --}}
    @if($peternaks->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan 
            <span class="font-medium text-gray-700">{{ $peternaks->total() > 0 ? $peternaks->firstItem() : 0 }}-{{ $peternaks->total() > 0 ? $peternaks->lastItem() : 0 }}</span> 
            dari 
            <span class="font-medium text-gray-700">{{ $peternaks->total() }}</span> akun peternak
        </p>

        <div class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($peternaks->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $peternaks->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            @foreach ($peternaks->getUrlRange(1, max(1, $peternaks->lastPage())) as $page => $url)
                @if ($page == $peternaks->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($peternaks->hasMorePages())
                <a href="{{ $peternaks->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Selanjutnya
                </a>
            @else
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Selanjutnya
                </span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
