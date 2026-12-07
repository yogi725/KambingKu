@extends('layouts.panel')

@section('title', 'Inbox - KambingKu')
@section('page-title', 'Inbox')
@section('page-subtitle', 'Riwayat pesan terkirim dan balasan masuk dari tim Admin KambingKu')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    {{-- Header Summary & Quick Action --}}
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-[#1e6642] flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-inbox"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-800">Kotak Masuk & Riwayat Pesan</h2>
                <p class="text-xs text-gray-400">
                    Klik salah satu pesan di bawah untuk membaca detail pesan dan balasan Admin.
                </p>
            </div>
        </div>
        <a href="{{ route('pesan.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#1e6642] hover:bg-[#154d32] text-white text-xs font-bold rounded-xl shadow-sm transition-all shrink-0">
            <i class="fa-solid fa-paper-plane"></i>
            <span>Kirim Pesan Baru</span>
        </a>
    </div>

    {{-- Gmail-style Clickable Message List --}}
    <div id="riwayat-pesan" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        @if($riwayatPesan->isNotEmpty())
            <div class="divide-y divide-gray-100">
                @foreach($riwayatPesan as $item)
                    @php
                        $hasReply = ! empty($item->balasan);
                        $previewText = $hasReply ? $item->balasan : $item->pesan;
                        $displayDate = $item->dibalas_at ?: $item->created_at;
                        $formattedDate = $displayDate
                            ? ($displayDate->isToday() ? $displayDate->format('H.i') : $displayDate->format('d M'))
                            : '-';
                    @endphp
                    <button type="button"
                            onclick="openInboxDetailModal(this)"
                            data-kategori="{{ $item->kategori }}"
                            data-status="{{ $item->status }}"
                            data-tanggal="{{ $item->created_at?->format('d M Y, H:i') }} WIB"
                            data-pesan="{{ $item->pesan }}"
                            data-balasan="{{ $item->balasan ?? '' }}"
                            data-dibalas-at="{{ $item->dibalas_at?->format('d M Y, H:i') ? $item->dibalas_at->format('d M Y, H:i') . ' WIB' : '' }}"
                            class="w-full text-left px-4 sm:px-5 py-3.5 hover:bg-emerald-50/40 transition-colors flex items-center gap-3 sm:gap-4 cursor-pointer group">
                        {{-- Icon --}}
                        <span class="w-8 h-8 rounded-xl {{ $hasReply ? 'bg-emerald-100 text-[#1e6642]' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center text-xs shrink-0">
                            <i class="fa-solid {{ $hasReply ? 'fa-envelope-open-text' : 'fa-envelope' }}"></i>
                        </span>

                        {{-- Pengirim / Label --}}
                        <span class="w-28 sm:w-36 shrink-0 text-xs sm:text-sm truncate {{ $hasReply ? 'font-bold text-gray-900' : 'font-semibold text-gray-700' }}">
                            {{ $hasReply ? 'Tim KambingKu' : 'Pesan Anda' }}
                        </span>

                        {{-- Kategori + Snippet (1 baris, truncate) --}}
                        <div class="flex-1 min-w-0 flex items-center gap-1.5 text-xs sm:text-sm">
                            <span class="font-semibold text-gray-800 shrink-0 max-w-[140px] sm:max-w-[200px] truncate">{{ $item->kategori }}</span>
                            <span class="text-gray-400 shrink-0">-</span>
                            <span class="text-gray-500 truncate">{{ $previewText }}</span>
                        </div>

                        {{-- Status & Waktu --}}
                        <div class="shrink-0 flex items-center gap-2.5">
                            @if($item->status === 'dibalas')
                                <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Dibalas</span>
                            @elseif($item->status === 'dibaca')
                                <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Sudah Dibaca</span>
                            @else
                                <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Menunggu</span>
                            @endif
                            <span class="text-xs font-medium {{ $hasReply ? 'text-gray-800 font-semibold' : 'text-gray-400' }} whitespace-nowrap">
                                {{ $formattedDate }}
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center text-gray-400 px-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-[#1e6642] flex items-center justify-center text-2xl mx-auto mb-3">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <p class="text-sm font-bold text-gray-700">Belum ada pesan di Inbox</p>
                <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto">Pesan yang Anda kirim ke tim KambingKu dan balasan dari Admin akan tampil di halaman ini.</p>
                <a href="{{ route('pesan.index') }}"
                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#1e6642] hover:bg-[#154d32] text-white text-xs font-bold rounded-xl transition-all">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Pesan Sekarang</span>
                </a>
            </div>
        @endif
    </div>
</div>

{{-- ===== MODAL: DETAIL PESAN INBOX ===== --}}
<div id="inboxDetailModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('inboxDetailModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="flex items-center gap-3 mb-4 pr-6">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#1e6642] flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <div class="min-w-0">
                <h3 id="inboxModalKategori" class="text-base font-bold text-gray-900 truncate">Detail Pesan</h3>
                <p id="inboxModalTanggal" class="text-xs text-gray-400"></p>
            </div>
        </div>

        <div class="mb-4">
            <span id="inboxModalStatusBadge" class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold"></span>
        </div>

        <div class="space-y-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Pesan Anda</p>
                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 text-xs sm:text-sm text-gray-700 leading-relaxed whitespace-pre-line" id="inboxModalPesan"></div>
            </div>

            <div id="inboxModalBalasanWrapper" class="hidden">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <span class="text-xs font-bold text-emerald-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-reply"></i> Balasan Tim KambingKu
                        </span>
                        <span id="inboxModalDibalasAt" class="text-[11px] text-emerald-700"></span>
                    </div>
                    <p id="inboxModalBalasan" class="text-xs sm:text-sm text-emerald-900 leading-relaxed whitespace-pre-line"></p>
                </div>
            </div>

            <div id="inboxModalMenungguWrapper" class="hidden p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-center gap-2">
                <i class="fa-solid fa-clock shrink-0"></i>
                <span>Pesan Anda belum dibalas. Tim Admin KambingKu akan segera menanggapi.</span>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button" onclick="closeModal('inboxDetailModal')" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openInboxDetailModal(btn) {
    var kategori = btn.getAttribute('data-kategori') || 'Pesan';
    var status = btn.getAttribute('data-status') || 'baru';
    var tanggal = btn.getAttribute('data-tanggal') || '';
    var pesan = btn.getAttribute('data-pesan') || '';
    var balasan = btn.getAttribute('data-balasan') || '';
    var dibalasAt = btn.getAttribute('data-dibalas-at') || '';

    document.getElementById('inboxModalKategori').textContent = kategori;
    document.getElementById('inboxModalTanggal').textContent = 'Dikirim pada ' + tanggal;
    document.getElementById('inboxModalPesan').textContent = pesan;

    var badge = document.getElementById('inboxModalStatusBadge');
    if (status === 'dibalas') {
        badge.className = 'inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700';
        badge.textContent = 'Dibalas';
    } else if (status === 'dibaca') {
        badge.className = 'inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700';
        badge.textContent = 'Sudah Dibaca';
    } else {
        badge.className = 'inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700';
        badge.textContent = 'Menunggu Balasan';
    }

    var balasanWrapper = document.getElementById('inboxModalBalasanWrapper');
    var menungguWrapper = document.getElementById('inboxModalMenungguWrapper');

    if (balasan.trim() !== '') {
        document.getElementById('inboxModalBalasan').textContent = balasan;
        document.getElementById('inboxModalDibalasAt').textContent = dibalasAt;
        balasanWrapper.classList.remove('hidden');
        menungguWrapper.classList.add('hidden');
    } else {
        balasanWrapper.classList.add('hidden');
        menungguWrapper.classList.remove('hidden');
    }

    openModal('inboxDetailModal');
}
</script>
@endpush
