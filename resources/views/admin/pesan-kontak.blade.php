@extends('layouts.panel')
@section('title', 'Pesan Masuk Kontak')
@section('page-title', 'Pesan Masuk & Konsultasi')
@section('page-subtitle', 'Baca dan balas pertanyaan pengunjung dari halaman Kontak website KambingKu')

@section('content')
{{-- ===== SUMMARY STATS CARDS ROW ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Total Pesan --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-inbox"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Pesan Masuk</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalPesan }} <span class="text-xs font-normal text-gray-400">pesan</span></p>
        </div>
    </div>

    {{-- Pesan Baru --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Belum Dibaca (Baru)</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5"><span id="statPesanBaruCount">{{ $pesanBaru }}</span> <span class="text-xs font-normal text-gray-400">pesan</span></p>
        </div>
    </div>

    {{-- Sudah Dibaca --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-envelope-open"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Sudah Dibaca</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5"><span id="statPesanDibacaCount">{{ $pesanDibaca }}</span> <span class="text-xs font-normal text-gray-400">pesan</span></p>
        </div>
    </div>

    {{-- Sudah Dibalas --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-reply-all"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Sudah Dibalas</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $pesanDibalas }} <span class="text-xs font-normal text-gray-400">pesan</span></p>
        </div>
    </div>
</div>

{{-- ===== HEADER & COUNT ===== --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <div>
        <p class="text-sm text-gray-500">
            Total <span class="font-bold text-emerald-800">{{ $pesans->total() }}</span> pesan kontak terdaftar
        </p>
    </div>
</div>

{{-- ===== FILTER CARD ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" action="{{ route('admin.pesan') }}" class="flex flex-col md:flex-row flex-wrap items-stretch md:items-center gap-3">
        <div class="flex-1 min-w-[220px]">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, kategori, atau isi pesan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
            </div>
        </div>
        <div class="w-full sm:w-auto min-w-[170px]">
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Status</option>
                <option value="baru" {{ request('status') === 'baru' ? 'selected' : '' }}>Baru (Belum Dibaca)</option>
                <option value="dibaca" {{ request('status') === 'dibaca' ? 'selected' : '' }}>Sudah Dibaca</option>
                <option value="dibalas" {{ request('status') === 'dibalas' ? 'selected' : '' }}>Sudah Dibalas</option>
            </select>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                <i class="fa-solid fa-filter text-xs"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.pesan') }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-semibold transition-all text-center">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- ===== PESAN MASUK TABLE ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[170px]">PENGIRIM</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[170px]">KONTAK & KATEGORI</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[230px]">ISI PESAN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">WAKTU</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">STATUS</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pesans as $p)
                <tr id="pesanRow-{{ $p->id }}" class="hover:bg-emerald-50/20 transition-colors {{ $p->status === 'baru' ? 'bg-amber-50/20' : '' }}">
                    {{-- Pengirim --}}
                    <td class="px-3.5 py-3 align-top">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-[#1e6642] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                {{ strtoupper(substr($p->nama, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <span class="font-bold text-gray-900 block truncate">{{ $p->nama }}</span>
                                <span class="text-xs text-gray-400 font-normal truncate block">{{ $p->email }}</span>
                            </div>
                        </div>
                    </td>

                    {{-- Kontak & Kategori --}}
                    <td class="px-3.5 py-3 align-top text-xs">
                        <span class="inline-flex px-2.5 py-0.5 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-800 font-semibold mb-1">
                            {{ $p->kategori }}
                        </span>
                        @if($p->telepon)
                            @php
                                $waNumber = preg_replace('/[^0-9]/', '', $p->telepon);
                                if (str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                            @endphp
                            <div class="mt-0.5">
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noreferrer"
                                   class="font-medium text-gray-700 hover:text-emerald-700 transition-colors inline-flex items-center gap-1">
                                    <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                                    <span>{{ $p->telepon }}</span>
                                </a>
                            </div>
                        @else
                            <p class="text-gray-400 mt-0.5">Tanpa No. HP</p>
                        @endif
                    </td>

                    {{-- Isi Pesan --}}
                    <td class="px-3.5 py-3 align-top text-xs text-gray-700">
                        <p class="line-clamp-2 leading-relaxed font-medium text-gray-800">{{ $p->pesan }}</p>
                        @if($p->status === 'dibalas' && $p->balasan)
                            <p class="text-[11px] text-emerald-700 mt-1 line-clamp-1">
                                <i class="fa-solid fa-reply mr-1"></i>Balasan: {{ $p->balasan }}
                            </p>
                        @endif
                    </td>

                    {{-- Waktu --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top text-xs text-gray-500">
                        <span class="block font-semibold text-gray-700">{{ $p->created_at?->translatedFormat('d M Y') }}</span>
                        <span class="text-[11px] text-gray-400">{{ $p->created_at?->format('H:i') }} WIB</span>
                    </td>

                    {{-- Status --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        @php
                            $badge = [
                                'baru' => 'bg-amber-100 text-amber-800',
                                'dibaca' => 'bg-blue-100 text-blue-800',
                                'dibalas' => 'bg-emerald-100 text-emerald-800',
                            ][$p->status] ?? 'bg-gray-100 text-gray-700';

                            $label = [
                                'baru' => 'Baru',
                                'dibaca' => 'Dibaca',
                                'dibalas' => 'Dibalas',
                            ][$p->status] ?? ucfirst($p->status);
                        @endphp
                        <span id="statusBadge-{{ $p->id }}" class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ $badge }}">
                            {{ $label }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        <div class="flex items-center justify-center gap-1.5">
                            <button type="button"
                                onclick="openDetailBalasModal(this)"
                                data-id="{{ $p->id }}"
                                data-read-url="{{ route('admin.pesan.dibaca', $p) }}"
                                data-action="{{ route('admin.pesan.balas', $p) }}"
                                data-nama="{{ $p->nama }}"
                                data-email="{{ $p->email }}"
                                data-telepon="{{ $p->telepon ?? '' }}"
                                data-kategori="{{ $p->kategori }}"
                                data-waktu="{{ $p->created_at?->translatedFormat('d M Y, H:i') }} WIB"
                                data-pesan="{{ $p->pesan }}"
                                data-status="{{ $p->status }}"
                                data-balasan="{{ $p->balasan ?? '' }}"
                                data-dibalas-at="{{ $p->dibalas_at ? $p->dibalas_at->translatedFormat('d M Y, H:i') . ' WIB' : '' }}"
                                data-admin-nama="{{ $p->adminPenjawab->name ?? '' }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-xs font-semibold transition-all cursor-pointer shadow-2xs"
                                title="Baca & Balas Pesan">
                                <i class="fa-solid fa-reply text-[11px]"></i>
                                <span>{{ $p->status === 'dibalas' ? 'Lihat' : 'Balas' }}</span>
                            </button>

                            @if($p->status === 'baru')
                                <form id="markReadForm-{{ $p->id }}" action="{{ route('admin.pesan.dibaca', $p) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-8 h-8 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition-all cursor-pointer border border-blue-200"
                                        title="Tandai Sudah Dibaca">
                                        <i class="fa-solid fa-check-double text-xs"></i>
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('admin.pesan.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesan kontak ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition-all cursor-pointer border border-red-200"
                                    title="Hapus Pesan">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-envelope-open-text text-4xl mb-3 text-gray-300"></i>
                        <p class="text-sm font-semibold">Belum ada pesan masuk</p>
                        <p class="text-xs mt-1">Pesan dari formulir halaman Kontak website akan otomatis tampil di sini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ===== CUSTOM PAGINATION BAR ===== --}}
    @if($pesans->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan
            <span class="font-medium text-gray-700">{{ $pesans->total() > 0 ? $pesans->firstItem() : 0 }}-{{ $pesans->total() > 0 ? $pesans->lastItem() : 0 }}</span>
            dari
            <span class="font-medium text-gray-700">{{ $pesans->total() }}</span> pesan
        </p>

        <div class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($pesans->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $pesans->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            @foreach ($pesans->getUrlRange(1, max(1, $pesans->lastPage())) as $page => $url)
                @if ($page == $pesans->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($pesans->hasMorePages())
                <a href="{{ $pesans->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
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

{{-- ===== MODAL: DETAIL & BALAS PESAN KONTAK ===== --}}
<div id="detailBalasModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full m-auto p-6 sm:p-7 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('detailBalasModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 cursor-pointer">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">Detail & Balas Pesan</h3>
                <p id="modalPesanWaktu" class="text-xs text-gray-400"></p>
            </div>
        </div>

        {{-- Info Pengirim --}}
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 space-y-2 text-xs mb-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-gray-400 block">Pengirim</span>
                    <span id="modalPesanNama" class="font-bold text-gray-900 text-sm"></span>
                    <span id="modalPesanEmail" class="text-gray-500 block"></span>
                </div>
                <span id="modalPesanKategori" class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-semibold"></span>
            </div>
            <div id="modalPesanTeleponWrap" class="hidden pt-2 border-t border-gray-200/70 flex items-center justify-between">
                <span class="text-gray-500">WhatsApp: <strong id="modalPesanTelepon" class="text-gray-800"></strong></span>
                <a id="modalPesanWaLink" href="#" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition-colors">
                    <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
                </a>
            </div>
        </div>

        {{-- Isi Pesan --}}
        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Pesan Pengunjung</label>
            <div id="modalPesanIsi" class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-gray-800 leading-relaxed whitespace-pre-line"></div>
        </div>

        {{-- Riwayat Balasan Sebelumnya (jika sudah dibalas) --}}
        <div id="modalBalasanSebelumnyaWrap" class="hidden mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-bold text-emerald-900"><i class="fa-solid fa-check-circle mr-1"></i>Balasan Terakhir Terkirim</span>
                <span id="modalBalasanMeta" class="text-[11px] text-emerald-700"></span>
            </div>
            <p id="modalBalasanSebelumnya" class="text-sm text-emerald-900 whitespace-pre-line leading-relaxed"></p>
        </div>

        {{-- Form Kirim Balasan via Email --}}
        <form id="formBalasPesan" method="POST" class="space-y-3">
            @csrf
            <div>
                <label for="balasanTextarea" class="block text-xs font-bold text-gray-700 mb-1.5">
                    Kirim Balasan ke Email Pengirim <span class="text-gray-400 font-normal">(tersimpan di sistem &amp; otomatis terkirim ke email)</span>
                </label>
                <textarea id="balasanTextarea" name="balasan" rows="4" required minlength="3"
                          placeholder="Tulis tanggapan resmi dari tim KambingKu..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Kirim Balasan via Email</span>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDetailBalasModal(btn) {
        const d = btn.dataset;
        document.getElementById('formBalasPesan').action = d.action;
        document.getElementById('modalPesanNama').textContent = d.nama || '-';
        document.getElementById('modalPesanEmail').textContent = d.email || '-';
        document.getElementById('modalPesanKategori').textContent = d.kategori || '-';
        document.getElementById('modalPesanWaktu').textContent = d.waktu ? 'Dikirim pada ' + d.waktu : '';
        document.getElementById('modalPesanIsi').textContent = d.pesan || '';

        const telWrap = document.getElementById('modalPesanTeleponWrap');
        if (d.telepon) {
            telWrap.classList.remove('hidden');
            document.getElementById('modalPesanTelepon').textContent = d.telepon;
            let digits = d.telepon.replace(/[^0-9]/g, '');
            if (digits.startsWith('0')) {
                digits = '62' + digits.substring(1);
            }
            document.getElementById('modalPesanWaLink').href = 'https://wa.me/' + digits;
        } else {
            telWrap.classList.add('hidden');
        }

        const prevWrap = document.getElementById('modalBalasanSebelumnyaWrap');
        const textarea = document.getElementById('balasanTextarea');
        if (d.balasan) {
            prevWrap.classList.remove('hidden');
            document.getElementById('modalBalasanSebelumnya').textContent = d.balasan;
            const metaParts = [];
            if (d.adminNama) metaParts.push('Oleh ' + d.adminNama);
            if (d.dibalasAt) metaParts.push(d.dibalasAt);
            document.getElementById('modalBalasanMeta').textContent = metaParts.join(' • ');
            textarea.value = '';
        } else {
            prevWrap.classList.add('hidden');
            textarea.value = '';
        }

        openModal('detailBalasModal');

        // Otomatis tandai sudah dibaca saat Admin membuka & membaca pesan berstatus Baru
        if (d.status === 'baru' && d.readUrl) {
            fetch(d.readUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(function(res) { return res.ok ? res.json() : null; })
            .then(function(data) {
                if (!data || !data.success) return;
                btn.dataset.status = data.status;

                const row = document.getElementById('pesanRow-' + d.id);
                if (row) { row.classList.remove('bg-amber-50/20'); }

                const badge = document.getElementById('statusBadge-' + d.id);
                if (badge) {
                    badge.className = 'inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800';
                    badge.textContent = 'Dibaca';
                }

                const markForm = document.getElementById('markReadForm-' + d.id);
                if (markForm) { markForm.remove(); }

                const baruEl = document.getElementById('statPesanBaruCount');
                if (baruEl && typeof data.pesanBaru !== 'undefined') { baruEl.textContent = data.pesanBaru; }

                const dibacaEl = document.getElementById('statPesanDibacaCount');
                if (dibacaEl && typeof data.pesanDibaca !== 'undefined') { dibacaEl.textContent = data.pesanDibaca; }
            })
            .catch(function() {});
        }
    }

    document.getElementById('detailBalasModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal('detailBalasModal');
        }
    });
</script>
@endpush
