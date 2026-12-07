@extends('layouts.panel')
@section('title', 'Manajemen Pakan')
@section('page-title', 'Manajemen Pakan')
@section('page-subtitle', 'Kalkulasi kebutuhan ransum dan jadwal pemberian pakan harian ternak')

@section('content')
{{-- ===== KARTU REKOMENDASI RANSUM HARIAN ===== --}}
<div class="bg-gradient-to-br from-[#0c3322] to-[#185837] rounded-2xl p-5 text-white shadow-sm mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2.5 mb-1.5">
            <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-leaf"></i>
            </div>
            <h3 class="text-base font-bold tracking-tight">Rekomendasi Ransum Harian</h3>
        </div>
        <p class="text-xs text-emerald-200/85 leading-relaxed">
            Berdasarkan populasi ternak aktif (<span class="font-bold text-white">{{ $totalTernak }} ekor</span>, total estimasi bobot <span class="font-bold text-white">{{ number_format($totalBobot, 1) }} kg</span>):
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 shrink-0 lg:min-w-[420px]">
        <div class="bg-white/10 rounded-xl px-4 py-3 border border-white/10">
            <p class="text-[11px] text-emerald-200/90 leading-tight">Hijauan Segar (10% BB):</p>
            <p class="text-lg font-extrabold leading-tight mt-1">
                {{ number_format($rekomendasiHijauan, 1) }} <span class="text-xs font-normal opacity-80">kg / hari</span>
            </p>
        </div>
        <div class="bg-white/10 rounded-xl px-4 py-3 border border-white/10">
            <p class="text-[11px] text-emerald-200/90 leading-tight">Konsentrat &amp; Penguat (1.5% BB):</p>
            <p class="text-lg font-extrabold leading-tight mt-1">
                {{ number_format($rekomendasiKonsentrat, 1) }} <span class="text-xs font-normal opacity-80">kg / hari</span>
            </p>
        </div>
    </div>
</div>

{{-- ===== HEADER & TOMBOL TAMBAH JADWAL ===== --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-gray-900 tracking-tight">Jadwal Pemberian Pakan Harian</h2>
        <p class="text-xs text-gray-400 mt-0.5">Atur waktu, jenis pakan, dan takaran pemberian harian seluruh kandang</p>
    </div>
    <button type="button" onclick="openModal('addPakanModal')" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold shadow-sm transition-all transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 shrink-0 cursor-pointer">
        <i class="fa-solid fa-plus"></i> Tambah Jadwal Pakan
    </button>
</div>

{{-- ===== TABEL JADWAL PEMBERIAN PAKAN HARIAN ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    {{-- Filter Header Bar --}}
    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('pakan.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <select name="waktu" class="px-4 py-2 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Waktu</option>
                @foreach(['Pagi', 'Siang', 'Sore', 'Malam'] as $waktu)
                    <option value="{{ $waktu }}" {{ request('waktu') === $waktu ? 'selected' : '' }}>{{ $waktu }}</option>
                @endforeach
            </select>
            <select name="kategori" class="px-4 py-2 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Kategori Pakan</option>
                @foreach(['Hijauan Segar', 'Konsentrat', 'Fermentasi / Silase', 'Suplemen & Mineral'] as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori') === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                @endforeach
            </select>
            <select name="status" class="px-4 py-2 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['Terjadwal', 'Sudah Diberikan'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-medium transition-all flex items-center gap-1.5 shadow-2xs cursor-pointer">
                <i class="fa-solid fa-filter text-gray-400"></i> Filter
            </button>
            @if(request()->hasAny(['waktu', 'kategori', 'status', 'search']))
                <a href="{{ route('pakan.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-gray-700">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">TANGGAL &amp; WAKTU</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[170px]">JENIS PAKAN</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KATEGORI</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">TAKARAN (KG)</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">STATUS</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[160px]">KETERANGAN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pakans as $p)
                <tr class="hover:bg-emerald-50/20 transition-colors group">
                    {{-- Tanggal & Waktu --}}
                    <td class="px-3.5 py-3 whitespace-nowrap">
                        <span class="text-xs font-bold text-gray-800 block">
                            {{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') }}
                        </span>
                        @php
                            $waktuBadge = [
                                'Pagi' => 'bg-amber-50 text-amber-700 border-amber-200/70',
                                'Siang' => 'bg-sky-50 text-sky-700 border-sky-200/70',
                                'Sore' => 'bg-orange-50 text-orange-700 border-orange-200/70',
                                'Malam' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
                            ][$p->waktu_pakan ?? 'Pagi'] ?? 'bg-gray-50 text-gray-700 border-gray-200';
                        @endphp
                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $waktuBadge }}">
                            <i class="fa-regular fa-clock text-[10px]"></i>
                            {{ $p->waktu_pakan ?? 'Pagi' }}{{ $p->jam_pemberian ? ' • ' . $p->jam_pemberian : '' }}
                        </span>
                    </td>

                    {{-- Jenis Pakan --}}
                    <td class="px-3.5 py-3 font-semibold text-gray-900 text-sm">
                        {{ $p->jenis_pakan }}
                    </td>

                    {{-- Kategori --}}
                    <td class="px-3.5 py-3 whitespace-nowrap">
                        @php
                            $kategoriStyle = [
                                'Hijauan Segar' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'Konsentrat' => 'bg-cyan-50 text-cyan-700 border-cyan-100',
                                'Fermentasi / Silase' => 'bg-purple-50 text-purple-700 border-purple-100',
                                'Suplemen & Mineral' => 'bg-blue-50 text-blue-700 border-blue-100',
                            ][$p->kategori] ?? 'bg-gray-50 text-gray-700 border-gray-100';
                        @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium border {{ $kategoriStyle }}">
                            {{ $p->kategori }}
                        </span>
                    </td>

                    {{-- Takaran --}}
                    <td class="px-3.5 py-3 whitespace-nowrap text-sm text-gray-800 font-bold">
                        {{ number_format($p->jumlah_kg, 1) }} kg
                    </td>

                    {{-- Status --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap">
                        @if(($p->status_pemberian ?? 'Terjadwal') === 'Sudah Diberikan')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                <i class="fa-solid fa-circle-check text-[11px]"></i> Sudah Diberikan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                <i class="fa-regular fa-clock text-[11px]"></i> Terjadwal
                            </span>
                        @endif
                    </td>

                    {{-- Keterangan --}}
                    <td class="px-3.5 py-3 text-xs text-gray-600 max-w-xs truncate" title="{{ $p->keterangan }}">
                        {{ $p->keterangan ?: '-' }}
                    </td>

                    {{-- Aksi --}}
                    <td class="px-3.5 py-3 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-1.5">
                            <form action="{{ route('pakan.toggleStatus', $p) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="w-8 h-8 rounded-lg {{ ($p->status_pemberian ?? 'Terjadwal') === 'Sudah Diberikan' ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }} flex items-center justify-center transition-all cursor-pointer"
                                    title="{{ ($p->status_pemberian ?? 'Terjadwal') === 'Sudah Diberikan' ? 'Tandai Terjadwal' : 'Tandai Sudah Diberikan' }}">
                                    <i class="fa-solid {{ ($p->status_pemberian ?? 'Terjadwal') === 'Sudah Diberikan' ? 'fa-rotate-left' : 'fa-check' }} text-sm pointer-events-none"></i>
                                </button>
                            </form>

                            <button type="button"
                                onclick="openEditPakanModal(this)"
                                data-action="{{ route('pakan.update', $p) }}"
                                data-tanggal="{{ $p->tanggal->format('Y-m-d') }}"
                                data-waktu="{{ $p->waktu_pakan ?? 'Pagi' }}"
                                data-jam="{{ $p->jam_pemberian ?? '07:00' }}"
                                data-jenis="{{ $p->jenis_pakan }}"
                                data-kategori="{{ $p->kategori }}"
                                data-jumlah="{{ $p->jumlah_kg }}"
                                data-status="{{ $p->status_pemberian ?? 'Terjadwal' }}"
                                data-keterangan="{{ $p->keterangan ?? '' }}"
                                class="w-8 h-8 rounded-lg text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all cursor-pointer" title="Edit Jadwal">
                                <i class="fa-solid fa-pen-to-square text-sm pointer-events-none"></i>
                            </button>

                            <form action="{{ route('pakan.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal pemberian pakan ini?')">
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
                            <i class="fa-solid fa-calendar-check text-4xl mb-3"></i>
                            <p class="text-sm font-semibold">Belum ada jadwal pemberian pakan harian</p>
                            <p class="text-xs mt-1">Klik tombol "Tambah Jadwal Pakan" untuk membuat jadwal pemberian pakan pagi, siang, atau sore</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Bar --}}
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan 
            <span class="font-medium text-gray-700">{{ $pakans->total() > 0 ? $pakans->firstItem() : 0 }}-{{ $pakans->total() > 0 ? $pakans->lastItem() : 0 }}</span> 
            dari 
            <span class="font-medium text-gray-700">{{ $pakans->total() }}</span> jadwal
        </p>

        <div class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($pakans->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $pakans->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            @foreach ($pakans->getUrlRange(1, max(1, $pakans->lastPage())) as $page => $url)
                @if ($page == $pakans->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($pakans->hasMorePages())
                <a href="{{ $pakans->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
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

{{-- Modal: Tambah Jadwal Pakan Harian --}}
<div id="addPakanModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('addPakanModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-plus text-emerald-600 mr-2"></i>Tambah Jadwal Pakan Harian</h3>
        
        <form action="{{ route('pakan.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="tipe_transaksi" value="Pemberian Pakan Harian">
            <input type="hidden" name="biaya" value="0">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Waktu Pakan *</label>
                    <select name="waktu_pakan" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Pagi">Pagi</option>
                        <option value="Siang">Siang</option>
                        <option value="Sore">Sore</option>
                        <option value="Malam">Malam</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jam</label>
                    <input type="time" name="jam_pemberian" value="07:00" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Pakan *</label>
                    <input type="text" name="jenis_pakan" placeholder="Contoh: Rumput Odot / Konsentrat" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Hijauan Segar">Hijauan Segar</option>
                        <option value="Konsentrat">Konsentrat</option>
                        <option value="Fermentasi / Silase">Fermentasi / Silase</option>
                        <option value="Suplemen & Mineral">Suplemen &amp; Mineral</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Takaran (kg) *</label>
                    <input type="number" name="jumlah_kg" step="0.1" min="0.1" placeholder="Contoh: 25.5" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Pemberian *</label>
                    <select name="status_pemberian" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Sudah Diberikan">Sudah Diberikan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Pen Kandang</label>
                <input type="text" name="keterangan" placeholder="Contoh: Seluruh pen kandang A & B" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2 cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Simpan Jadwal Pakan
            </button>
        </form>
    </div>
</div>

{{-- Modal: Edit Jadwal Pakan Harian --}}
<div id="editPakanModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('editPakanModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-pen-to-square text-blue-600 mr-2"></i>Edit Jadwal Pakan Harian</h3>

        <form id="editPakanForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <input type="hidden" name="tipe_transaksi" value="Pemberian Pakan Harian">
            <input type="hidden" name="biaya" value="0">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" id="edit_p_tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Waktu Pakan *</label>
                    <select name="waktu_pakan" id="edit_p_waktu" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Pagi">Pagi</option>
                        <option value="Siang">Siang</option>
                        <option value="Sore">Sore</option>
                        <option value="Malam">Malam</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jam</label>
                    <input type="time" name="jam_pemberian" id="edit_p_jam" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Pakan *</label>
                    <input type="text" name="jenis_pakan" id="edit_p_jenis_pakan" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="kategori" id="edit_p_kategori" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Hijauan Segar">Hijauan Segar</option>
                        <option value="Konsentrat">Konsentrat</option>
                        <option value="Fermentasi / Silase">Fermentasi / Silase</option>
                        <option value="Suplemen & Mineral">Suplemen &amp; Mineral</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Takaran (kg) *</label>
                    <input type="number" name="jumlah_kg" id="edit_p_jumlah_kg" step="0.1" min="0.1" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Pemberian *</label>
                    <select name="status_pemberian" id="edit_p_status" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Sudah Diberikan">Sudah Diberikan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Pen Kandang</label>
                <input type="text" name="keterangan" id="edit_p_keterangan" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2 cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Perbarui Jadwal Pakan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditPakanModal(btn) {
        var d = btn.dataset;
        var form = document.getElementById('editPakanForm');
        if (form) { form.action = d.action; }

        function sv(elId, val) {
            var el = document.getElementById(elId);
            if (el) { el.value = val || ''; }
        }

        sv('edit_p_tanggal', d.tanggal);
        sv('edit_p_waktu', d.waktu || 'Pagi');
        sv('edit_p_jam', d.jam || '07:00');
        sv('edit_p_jenis_pakan', d.jenis);
        sv('edit_p_kategori', d.kategori);
        sv('edit_p_jumlah_kg', d.jumlah);
        sv('edit_p_status', d.status || 'Terjadwal');
        sv('edit_p_keterangan', d.keterangan);

        openModal('editPakanModal');
    }

    document.querySelectorAll('#addPakanModal, #editPakanModal').forEach(function(m) {
        m.addEventListener('click', function(e) {
            if (e.target === m) { closeModal(m.id); }
        });
    });
</script>
@endpush
