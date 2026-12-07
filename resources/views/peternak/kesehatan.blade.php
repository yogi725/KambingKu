@extends('layouts.panel')
@section('title', 'Monitoring Kesehatan')
@section('page-title', 'Monitoring Kesehatan')
@section('page-subtitle', 'Catat rekam medis, vaksinasi, dan kondisi kesehatan ternak')

@section('content')
{{-- Summary Metrics (Sesuai Referensi Gambar 2) --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-shield-virus"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Dalam Isolasi/Perawatan</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $ternakIsolasi }} <span class="text-xs font-normal text-gray-400">ekor</span></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Catatan Medis</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalCatatanMedis ?? $kesehatans->total() }} <span class="text-xs font-normal text-gray-400">catatan</span></p>
        </div>
    </div>

    <a href="#jadwal-vaksin" class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow group">
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shrink-0 group-hover:bg-rose-600 group-hover:text-white transition-colors">
            <i class="fa-solid fa-syringe"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Jadwal Vaksin Aktif</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $jadwalVaksinAktifCount ?? 0 }} <span class="text-xs font-normal text-gray-400">jadwal</span></p>
        </div>
    </a>
</div>

{{-- Filter Row & Add Button (Sesuai Referensi Gambar 2) --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <form method="GET" action="{{ route('kesehatan.index') }}" class="flex flex-wrap items-center gap-3">
        <select name="kategori" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
            <option value="">Semua Kategori</option>
            @foreach(['Pengobatan', 'Penyakit / Sakit', 'Vaksinasi & Imunisasi', 'Pemberian Vitamin', 'Pemberian Obat Cacing', 'Pemeriksaan Rutin', 'Lainnya'] as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
        <select name="status" class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
            <option value="">Semua Status</option>
            @foreach(['Sehat', 'Dalam Perawatan', 'Karantina'] as $kondisi)
                <option value="{{ $kondisi }}" {{ request('status') == $kondisi ? 'selected' : '' }}>{{ $kondisi }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold transition-all flex items-center gap-1.5 shadow-sm">
            <i class="fa-solid fa-filter text-xs"></i> Filter
        </button>
        @if(request()->hasAny(['kategori', 'status', 'search']))
            <a href="{{ route('kesehatan.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-gray-700">Reset</a>
        @endif
    </form>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button type="button" onclick="openModal('addJadwalVaksinModal')" class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-semibold shadow-sm transition-all cursor-pointer">
            <i class="fa-solid fa-syringe"></i> Tambah Jadwal Vaksin
        </button>
        <button type="button" onclick="openModal('addKesehatanModal')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold shadow-sm transition-all transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 cursor-pointer">
            <i class="fa-solid fa-plus"></i> Tambah Catatan Medis
        </button>
    </div>
</div>

{{-- Health Records Table Container (Sesuai Referensi Gambar 2) --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-gray-100 bg-white flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-gray-900">Catatan Kesehatan</h3>
            <p class="text-xs text-gray-400 mt-0.5">Rekam medis, vaksinasi, dan pemeriksaan ternak</p>
        </div>
        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center">
            <i class="fa-solid fa-heart-pulse text-sm"></i>
        </div>
    </div>
    
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">TANGGAL</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KAMBING</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KATEGORI</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[140px]">KONDISI</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[140px]">PENANGANAN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">STATUS</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kesehatans as $k)
                <tr class="hover:bg-emerald-50/20 transition-colors group">
                    <td class="px-3.5 py-3 text-gray-600 text-xs font-medium whitespace-nowrap align-top">
                        {{ \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-3.5 py-3 whitespace-nowrap align-top">
                        @if($k->ternak)
                            <span class="text-emerald-800 font-mono font-bold text-sm block">{{ $k->ternak->kode_ternak }}</span>
                            <span class="text-xs text-gray-400 block">{{ $k->ternak->jenis_ras }}</span>
                        @else
                            <span class="text-gray-400 italic text-xs">Data ternak dihapus</span>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 whitespace-nowrap align-top">
                        <span class="inline-flex px-2.5 py-1 rounded-lg border border-gray-200 bg-gray-50 text-xs font-medium text-gray-700">
                            {{ $k->kategori }}
                        </span>
                    </td>
                    <td class="px-3.5 py-3 align-top min-w-[140px]">
                        <p class="font-bold text-gray-900 text-sm">{{ $k->diagnosa }}</p>
                        @if($k->catatan)
                            <p class="text-xs text-gray-400 mt-0.5 leading-relaxed">{{ $k->catatan }}</p>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 text-xs text-gray-600 leading-relaxed align-top min-w-[140px]">
                        <p class="whitespace-pre-line">{{ $k->obat_tindakan ?: '-' }}</p>
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        @php
                            $badgeClass = [
                                'Sehat' => 'bg-emerald-100 text-emerald-700',
                                'Dalam Perawatan' => 'bg-amber-100 text-amber-700',
                                'Karantina' => 'bg-red-100 text-red-700',
                            ][$k->status_kondisi] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="inline-flex px-3 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ $k->status_kondisi }}
                        </span>
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        <div class="flex items-center justify-center gap-1.5">
                            <button type="button"
                                onclick="openEditKesehatan({{ $k->id }}, '{{ $k->ternak_id }}', '{{ $k->tanggal->format('Y-m-d') }}', '{{ addslashes($k->kategori) }}', '{{ addslashes($k->diagnosa) }}', '{{ addslashes($k->obat_tindakan ?? '') }}', '{{ $k->status_kondisi }}', '{{ addslashes($k->catatan ?? '') }}')"
                                class="w-8 h-8 rounded-lg text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all cursor-pointer" title="Edit Data">
                                <i class="fa-solid fa-pen-to-square text-sm pointer-events-none"></i>
                            </button>
                            <form action="{{ route('kesehatan.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan kesehatan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg text-red-500 hover:bg-red-50 flex items-center justify-center transition-all cursor-pointer" title="Hapus">
                                    <i class="fa-solid fa-trash-can text-sm pointer-events-none"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <div class="text-gray-400">
                            <i class="fa-solid fa-heart-pulse text-4xl mb-3"></i>
                            <p class="text-sm font-semibold">Belum ada catatan kesehatan</p>
                            <p class="text-xs mt-1">Gunakan tombol "Tambah Catatan Medis" untuk mencatat rekam kesehatan kambing</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Custom Pagination Bar (Sesuai Referensi Gambar 1 & Gambar 2) --}}
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan 
            <span class="font-medium text-gray-700">{{ $kesehatans->total() > 0 ? $kesehatans->firstItem() : 0 }}-{{ $kesehatans->total() > 0 ? $kesehatans->lastItem() : 0 }}</span> 
            dari 
            <span class="font-medium text-gray-700">{{ $kesehatans->total() }}</span> data
        </p>

        <div class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($kesehatans->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $kesehatans->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            @foreach ($kesehatans->getUrlRange(1, max(1, $kesehatans->lastPage())) as $page => $url)
                @if ($page == $kesehatans->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($kesehatans->hasMorePages())
                <a href="{{ $kesehatans->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Selanjutnya
                </a>
            @else
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Selanjutnya
                </span>
            @endif
        </div>
    </div>
</div>

{{-- ===== SECTION: JADWAL VAKSINASI TERNAK (PENGINGAT H-1 EMAIL & APLIKASI) ===== --}}
<div id="jadwal-vaksin" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-gray-100 bg-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-start sm:items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-syringe"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-900">Jadwal Vaksinasi Ternak</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Pengingat otomatis dikirim <span class="font-semibold text-emerald-700">1 hari sebelum jadwal (H-1)</span> melalui Email &amp; Notifikasi Aplikasi
                </p>
            </div>
        </div>
        <button type="button" onclick="openModal('addJadwalVaksinModal')" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-xs sm:text-sm font-semibold shadow-sm transition-all shrink-0 cursor-pointer">
            <i class="fa-solid fa-plus"></i> Buat Jadwal Vaksin
        </button>
    </div>

    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">TANGGAL JADWAL</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KAMBING</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[160px]">NAMA VAKSIN</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[150px]">DOSIS / CATATAN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">PENGINGAT H-1</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">STATUS</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jadwalVaksins as $jv)
                @php
                    $isBesok = $jv->tanggal_jadwal && $jv->tanggal_jadwal->isTomorrow() && $jv->status === 'Terjadwal';
                    $isHariIni = $jv->tanggal_jadwal && $jv->tanggal_jadwal->isToday() && $jv->status === 'Terjadwal';
                @endphp
                <tr class="hover:bg-emerald-50/20 transition-colors {{ $isBesok || $isHariIni ? 'bg-amber-50/25' : '' }}">
                    <td class="px-3.5 py-3 whitespace-nowrap align-top">
                        <span class="text-xs font-bold text-gray-800 block">
                            {{ $jv->tanggal_jadwal ? $jv->tanggal_jadwal->translatedFormat('d M Y') : '-' }}
                        </span>
                        <span class="text-[11px] text-gray-400">
                            {{ $jv->waktu_jadwal ? $jv->waktu_jadwal . ' WIB' : '08:00 WIB' }}
                        </span>
                        @if($isBesok)
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                Besok (H-1)
                            </span>
                        @elseif($isHariIni)
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                Hari Ini
                            </span>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 whitespace-nowrap align-top">
                        @if($jv->ternak)
                            <span class="text-emerald-800 font-mono font-bold text-sm block">{{ $jv->ternak->kode_ternak }}</span>
                            <span class="text-xs text-gray-400 block">{{ $jv->ternak->jenis_ras }}</span>
                        @else
                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                Semua Ternak
                            </span>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 align-top">
                        <span class="font-bold text-gray-900 text-sm block">{{ $jv->nama_vaksin }}</span>
                    </td>
                    <td class="px-3.5 py-3 text-xs text-gray-600 align-top">
                        <p class="whitespace-pre-line">{{ $jv->dosis_catatan ?: '-' }}</p>
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        @if($jv->notifikasi_h1_terkirim_at)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"
                                  title="Terkirim pada {{ $jv->notifikasi_h1_terkirim_at->translatedFormat('d M Y H:i') }}">
                                <i class="fa-solid fa-envelope-circle-check"></i> Email &amp; App Terkirim
                            </span>
                        @elseif($jv->status === 'Terjadwal')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <i class="fa-regular fa-bell"></i> Otomatis H-1
                            </span>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        @php
                            $jvBadge = [
                                'Terjadwal' => 'bg-amber-100 text-amber-800',
                                'Selesai' => 'bg-emerald-100 text-emerald-800',
                                'Dibatalkan' => 'bg-gray-100 text-gray-600',
                            ][$jv->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="inline-flex px-3 py-0.5 rounded-full text-xs font-bold {{ $jvBadge }}">
                            {{ $jv->status }}
                        </span>
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        <div class="flex items-center justify-center gap-1.5">
                            @if($jv->status === 'Terjadwal')
                                <form action="{{ route('kesehatan.jadwal.selesai', $jv) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-lg text-emerald-600 hover:bg-emerald-50 flex items-center justify-center transition-all cursor-pointer"
                                        title="Tandai Vaksinasi Selesai">
                                        <i class="fa-solid fa-check text-sm pointer-events-none"></i>
                                    </button>
                                </form>
                            @endif

                            <button type="button"
                                onclick="openEditJadwalVaksinModal(this)"
                                data-action="{{ route('kesehatan.jadwal.update', $jv) }}"
                                data-ternak-id="{{ $jv->ternak_id ?? '' }}"
                                data-nama-vaksin="{{ $jv->nama_vaksin }}"
                                data-tanggal="{{ $jv->tanggal_jadwal ? $jv->tanggal_jadwal->format('Y-m-d') : '' }}"
                                data-waktu="{{ $jv->waktu_jadwal ?? '08:00' }}"
                                data-dosis="{{ $jv->dosis_catatan ?? '' }}"
                                data-status="{{ $jv->status }}"
                                class="w-8 h-8 rounded-lg text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all cursor-pointer"
                                title="Edit Jadwal Vaksin">
                                <i class="fa-solid fa-pen-to-square text-sm pointer-events-none"></i>
                            </button>

                            <form action="{{ route('kesehatan.jadwal.destroy', $jv) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal vaksinasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg text-red-500 hover:bg-red-50 flex items-center justify-center transition-all cursor-pointer" title="Hapus Jadwal">
                                    <i class="fa-solid fa-trash-can text-sm pointer-events-none"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center">
                        <div class="text-gray-400">
                            <i class="fa-solid fa-syringe text-3xl mb-2.5"></i>
                            <p class="text-sm font-semibold">Belum ada jadwal vaksinasi</p>
                            <p class="text-xs mt-1">Buat jadwal vaksin agar sistem mengirim pengingat otomatis 1 hari sebelumnya via Email &amp; Aplikasi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal: Tambah Rekam Medis --}}
<div id="addKesehatanModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('addKesehatanModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-plus text-emerald-600 mr-2"></i>Catat Kesehatan & Medis</h3>
        
        <form action="{{ route('kesehatan.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kambing *</label>
                <select name="ternak_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Kambing --</option>
                    @foreach($daftarTernak as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->kode_ternak }} - {{ $t->jenis_ras }} (Status: {{ $t->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Pemeriksaan *</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="Pengobatan">Pengobatan</option>
                        <option value="Penyakit / Sakit">Penyakit / Sakit</option>
                        <option value="Vaksinasi & Imunisasi">Vaksinasi & Imunisasi</option>
                        <option value="Pemberian Vitamin">Pemberian Vitamin</option>
                        <option value="Pemberian Obat Cacing">Pemberian Obat Cacing</option>
                        <option value="Pemeriksaan Rutin">Pemeriksaan Rutin</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kondisi / Diagnosa *</label>
                <input type="text" name="diagnosa" placeholder="Contoh: Scabies / Gudik Daun Telinga" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Penanganan / Obat</label>
                <input type="text" name="obat_tindakan" placeholder="Contoh: Injeksi Ivermectin 1.2ml + Salep Belerang" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                <select name="status_kondisi" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="Sehat">Sehat</option>
                    <option value="Dalam Perawatan">Dalam Perawatan (Status kambing jadi Sakit)</option>
                    <option value="Karantina">Karantina (Status kambing jadi Karantina)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="catatan" rows="2" placeholder="Contoh: Dipisahkan ke pen karantina selama 7 hari." class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2">
                <i class="fa-solid fa-save mr-1"></i> Simpan Catatan Medis
            </button>
        </form>
    </div>
</div>

{{-- Modal: Edit Rekam Medis --}}
<div id="editKesehatanModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('editKesehatanModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-pen-to-square text-blue-600 mr-2"></i>Edit Catatan Kesehatan</h3>

        <form id="editKesehatanForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kambing *</label>
                <select name="ternak_id" id="edit_k_ternak_id" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Kambing --</option>
                    @foreach($daftarTernak as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->kode_ternak }} - {{ $t->jenis_ras }} (Status: {{ $t->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Pemeriksaan *</label>
                    <input type="date" name="tanggal" id="edit_k_tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" id="edit_k_kategori" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="Pengobatan">Pengobatan</option>
                        <option value="Penyakit / Sakit">Penyakit / Sakit</option>
                        <option value="Vaksinasi & Imunisasi">Vaksinasi & Imunisasi</option>
                        <option value="Pemberian Vitamin">Pemberian Vitamin</option>
                        <option value="Pemberian Obat Cacing">Pemberian Obat Cacing</option>
                        <option value="Pemeriksaan Rutin">Pemeriksaan Rutin</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kondisi / Diagnosa *</label>
                <input type="text" name="diagnosa" id="edit_k_diagnosa" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Penanganan / Obat</label>
                <input type="text" name="obat_tindakan" id="edit_k_obat_tindakan" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                <select name="status_kondisi" id="edit_k_status_kondisi" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="Sehat">Sehat</option>
                    <option value="Dalam Perawatan">Dalam Perawatan (Status kambing jadi Sakit)</option>
                    <option value="Karantina">Karantina (Status kambing jadi Karantina)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="catatan" id="edit_k_catatan" rows="2" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2">
                <i class="fa-solid fa-save mr-1"></i> Perbarui Catatan Medis
            </button>
        </form>
    </div>
</div>

{{-- Modal: Tambah Jadwal Vaksin --}}
<div id="addJadwalVaksinModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('addJadwalVaksinModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-syringe text-rose-600 mr-2"></i>Tambah Jadwal Vaksin</h3>

        <form action="{{ route('kesehatan.jadwal.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Target Kambing</label>
                <select name="ternak_id" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <option value="">-- Semua Ternak / Vaksinasi Massal --</option>
                    @foreach($daftarTernak as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->kode_ternak }} - {{ $t->jenis_ras }} (Status: {{ $t->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Vaksin *</label>
                <input type="text" name="nama_vaksin" placeholder="Contoh: Vaksin Antraks / Vaksin PMK / SE" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Jadwal Vaksin *</label>
                    <input type="date" name="tanggal_jadwal" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Pelaksanaan</label>
                    <input type="time" name="waktu_jadwal" value="08:00" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Dosis &amp; Catatan</label>
                <textarea name="dosis_catatan" rows="2" placeholder="Contoh: Dosis 1 ml injeksi subkutan pada leher" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-start gap-2">
                <i class="fa-solid fa-bell mt-0.5 text-emerald-600 shrink-0"></i>
                <span>Pengingat otomatis akan dikirim <strong>1 hari sebelum jadwal (H-1)</strong> ke email Anda (<strong>{{ auth()->user()->email }}</strong>) dan muncul di Notifikasi Aplikasi.</span>
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2 cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Simpan Jadwal Vaksin
            </button>
        </form>
    </div>
</div>

{{-- Modal: Edit Jadwal Vaksin --}}
<div id="editJadwalVaksinModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('editJadwalVaksinModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-pen-to-square text-blue-600 mr-2"></i>Edit Jadwal Vaksin</h3>

        <form id="editJadwalVaksinForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Target Kambing</label>
                <select name="ternak_id" id="edit_jv_ternak_id" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <option value="">-- Semua Ternak / Vaksinasi Massal --</option>
                    @foreach($daftarTernak as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->kode_ternak }} - {{ $t->jenis_ras }} (Status: {{ $t->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Vaksin *</label>
                <input type="text" name="nama_vaksin" id="edit_jv_nama_vaksin" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Jadwal *</label>
                    <input type="date" name="tanggal_jadwal" id="edit_jv_tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jam</label>
                    <input type="time" name="waktu_jadwal" id="edit_jv_waktu" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                    <select name="status" id="edit_jv_status" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Dosis &amp; Catatan</label>
                <textarea name="dosis_catatan" id="edit_jv_dosis" rows="2" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2 cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Perbarui Jadwal Vaksin
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditKesehatan(id, ternakId, tanggal, kategori, diagnosa, obatTindakan, statusKondisi, catatan) {
        var form = document.getElementById('editKesehatanForm');
        if (form) { form.action = '/kesehatan/' + id; }

        function sv(elId, val) {
            var el = document.getElementById(elId);
            if (el) { el.value = val || ''; }
        }

        sv('edit_k_ternak_id', ternakId);
        sv('edit_k_tanggal', tanggal);
        sv('edit_k_kategori', kategori);
        sv('edit_k_diagnosa', diagnosa);
        sv('edit_k_obat_tindakan', obatTindakan);
        sv('edit_k_status_kondisi', statusKondisi);
        sv('edit_k_catatan', catatan);

        openModal('editKesehatanModal');
    }

    function openEditJadwalVaksinModal(btn) {
        var d = btn.dataset;
        var form = document.getElementById('editJadwalVaksinForm');
        if (form) { form.action = d.action; }

        function sv(elId, val) {
            var el = document.getElementById(elId);
            if (el) { el.value = val || ''; }
        }

        sv('edit_jv_ternak_id', d.ternakId);
        sv('edit_jv_nama_vaksin', d.namaVaksin);
        sv('edit_jv_tanggal', d.tanggal);
        sv('edit_jv_waktu', d.waktu || '08:00');
        sv('edit_jv_status', d.status || 'Terjadwal');
        sv('edit_jv_dosis', d.dosis);

        openModal('editJadwalVaksinModal');
    }

    document.querySelectorAll('#addKesehatanModal, #editKesehatanModal, #addJadwalVaksinModal, #editJadwalVaksinModal').forEach(function(m) {
        m.addEventListener('click', function(e) {
            if (e.target === m) { closeModal(m.id); }
        });
    });
</script>
@endpush
