@extends('layouts.panel')
@section('title', 'Data Ternak')
@section('page-title', 'Manajemen Ternak')
@section('page-subtitle', 'Kelola data kambing dan kode identitas peternakan Anda')

@section('content')
{{-- Header + Add Button --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <p class="text-sm text-gray-500">Total <span class="font-bold text-emerald-700">{{ $ternaks->total() }}</span> data kambing terdaftar</p>
    </div>
    <button type="button" onclick="openModal('addTernakModal')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold shadow-sm transition-all transform hover:scale-105 hover:-translate-y-0.5 active:scale-95">
        <i class="fa-solid fa-plus"></i> Tambah Kambing
    </button>
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="{{ route('ternak.index') }}" class="flex flex-col md:flex-row flex-wrap items-stretch md:items-center gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau ras kambing..."
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>
        <div class="w-full sm:w-auto min-w-[160px]">
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['Sehat','Sakit','Bunting','Karantina','Terjual'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-auto min-w-[160px]">
            <select name="ras" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Ras</option>
                @foreach($rasOptions as $r)
                    <option value="{{ $r }}" {{ request('ras') === $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-search mr-1"></i> Filter
            </button>
            @if(request()->hasAny(['search','status','ras']))
            <a href="{{ route('ternak.index') }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-semibold transition-all text-center">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Data Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
        <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2">
            @include('partials.icons.ternak-goat', ['class' => 'w-4 h-4 shrink-0 text-emerald-600']) Daftar Kambing
        </h3>
        <span class="text-xs text-gray-400">{{ $ternaks->count() }} dari {{ $ternaks->total() }} data</span>
    </div>
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm min-w-[720px]">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Ras</th>
                    <th class="px-4 py-3 text-center">Kelamin</th>
                    <th class="px-4 py-3 text-center">Umur</th>
                    <th class="px-4 py-3 text-center">Berat</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center min-w-[130px] pr-5 whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($ternaks as $t)
                    <tr class="hover:bg-emerald-50/30 transition-colors group">
                        <td class="px-4 py-3">
                            <span class="font-mono text-base font-extrabold text-emerald-900">{{ $t->kode_ternak }}</span>
                        </td>
                    <td class="px-4 py-3 text-gray-700 font-medium text-xs">{{ $t->jenis_ras ?: '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $isMale = $t->jenis_kelamin === 'Jantan'; @endphp
                        <span class="inline-flex items-center gap-1 text-xs font-semibold {{ $isMale ? 'text-blue-600' : 'text-pink-600' }}">
                            <i class="fa-solid {{ $isMale ? 'fa-mars' : 'fa-venus' }}"></i>
                            {{ $t->jenis_kelamin }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center text-gray-600 text-xs">{{ $t->umur_bulan }} bln</td>
                    <td class="px-4 py-3 text-center font-bold text-gray-800">{{ $t->bobot_kg ? $t->bobot_kg . ' kg' : '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @php
                            $colors = ['Sehat'=>'green','Sakit'=>'red','Bunting'=>'pink','Karantina'=>'amber','Terjual'=>'gray'];
                            $c = $colors[$t->status] ?? 'gray';
                        @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-{{ $c }}-100 text-{{ $c }}-700">{{ $t->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap min-w-[130px] pr-5">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Barcode Button --}}
                            <button type="button"
                                    class="btn-show-barcode w-9 h-9 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center transition-all cursor-pointer shadow-sm"
                                    data-kode="{{ $t->kode_ternak }}"
                                    data-ras="{{ $t->jenis_ras }}"
                                    data-kelamin="{{ $t->jenis_kelamin }}"
                                    data-kandang="{{ $t->kandang_pen }}"
                                    title="Lihat & Cetak Barcode">
                                <i class="fa-solid fa-qrcode text-base pointer-events-none"></i>
                            </button>
                            {{-- Edit --}}
                            <button type="button"
                                    class="btn-edit-ternak w-9 h-9 rounded-xl text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all cursor-pointer"
                                    data-id="{{ $t->id }}"
                                    data-kode="{{ $t->kode_ternak }}"
                                    data-ras="{{ $t->jenis_ras }}"
                                    data-kelamin="{{ $t->jenis_kelamin }}"
                                    data-umur="{{ $t->umur_bulan }}"
                                    data-bobot="{{ $t->bobot_kg }}"
                                    data-kandang="{{ $t->kandang_pen }}"
                                    data-status="{{ $t->status }}"
                                    data-catatan="{{ $t->catatan }}"
                                    title="Edit Data">
                                <i class="fa-solid fa-pen-to-square text-base pointer-events-none"></i>
                            </button>
                            {{-- Delete --}}
                            <form action="{{ route('ternak.destroy', $t) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus kambing {{ addslashes($t->kode_ternak) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-9 h-9 rounded-xl text-red-500 hover:bg-red-50 flex items-center justify-center transition-all cursor-pointer" title="Hapus">
                                    <i class="fa-solid fa-trash-can text-base pointer-events-none"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <div class="text-gray-400">
                            @include('partials.icons.ternak-goat', ['class' => 'w-10 h-10 mx-auto mb-3'])
                            <p class="text-sm font-semibold">Belum ada data kambing</p>
                            <p class="text-xs mt-1">Klik "Tambah Kambing" untuk menambahkan data pertama Anda</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Custom Pagination Bar (Sesuai Referensi Gambar) --}}
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan 
            <span class="font-medium text-gray-700">{{ $ternaks->total() > 0 ? $ternaks->firstItem() : 0 }}-{{ $ternaks->total() > 0 ? $ternaks->lastItem() : 0 }}</span> 
            dari 
            <span class="font-medium text-gray-700">{{ $ternaks->total() }}</span> data
        </p>

        <div class="flex items-center gap-1.5 flex-wrap self-end sm:self-auto">
            {{-- Tombol Sebelumnya --}}
            @if ($ternaks->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $ternaks->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($ternaks->getUrlRange(1, max(1, $ternaks->lastPage())) as $page => $url)
                @if ($page == $ternaks->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Tombol Selanjutnya --}}
            @if ($ternaks->hasMorePages())
                <a href="{{ $ternaks->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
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

{{-- ===== MODAL: QR CODE TERNAK ===== --}}
<div id="barcodeModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-md w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-gray-900">
                <i class="fa-solid fa-qrcode text-emerald-600 mr-2"></i>QR Code Ternak
            </h3>
            <button type="button" onclick="closeModal('barcodeModal')" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 cursor-pointer transition-all">
                <i class="fa-solid fa-xmark text-lg pointer-events-none"></i>
            </button>
        </div>
        {{-- Printable card --}}
        <div id="barcode_print_card" class="border-2 border-dashed border-emerald-200 rounded-2xl p-5 mb-5 text-center bg-white">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-widest mb-1">KambingKu Farm</p>
            <h4 id="bc_kode" class="font-extrabold text-gray-900 text-xl tracking-tight mb-0.5"></h4>
            <p id="bc_subtitle" class="text-xs text-gray-500 mb-4"></p>
            <div id="qrcode_container" class="flex justify-center items-center min-h-[200px]"></div>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="downloadBarcode()" class="flex-1 py-3 px-4 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-xl text-sm transition-all cursor-pointer">
                <i class="fa-solid fa-download mr-1"></i> Unduh PNG
            </button>
            <button type="button" onclick="printBarcode()" class="flex-1 py-3 px-4 bg-[#1e6642] hover:bg-[#165034] text-white font-bold rounded-xl text-sm shadow-md transition-all cursor-pointer">
                <i class="fa-solid fa-print mr-1"></i> Cetak Label
            </button>
        </div>
    </div>
</div>

{{-- ===== MODAL: TAMBAH KAMBING ===== --}}
<div id="addTernakModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('addTernakModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-plus text-emerald-600 mr-2"></i>Tambah Data Kambing</h3>
        <form action="{{ route('ternak.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Ternak (Eartag / ID)</label>
                <div class="relative">
                    <input type="text" name="kode_ternak" id="add_kode_ternak" value="{{ $suggestedKode }}"
                           readonly
                           class="w-full px-3 py-2.5 pr-20 rounded-xl border border-gray-200 bg-gray-50 text-sm font-mono text-gray-600 focus:ring-2 focus:ring-emerald-500 focus:outline-none cursor-default">
                    <div class="absolute inset-y-0 right-0 flex items-center gap-1 pr-2">
                        <button type="button" onclick="refreshKodeTernak()" title="Generate kode baru"
                                class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                            <i class="fa-solid fa-arrows-rotate text-sm" id="refreshKodeIcon"></i>
                        </button>
                        <button type="button" onclick="toggleEditKode()" title="Edit manual"
                                class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 transition cursor-pointer">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                    </div>
                </div>
                <p class="text-[11px] text-gray-400 mt-1"><i class="fa-solid fa-circle-info mr-1"></i>Kode terisi otomatis. Klik <i class="fa-solid fa-pen text-[10px]"></i> untuk isi manual.</p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Ras <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                <select name="jenis_ras" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <option value="">Pilih ras (Opsional)...</option>
                    @foreach($rasOptions as $r) <option value="{{ $r }}">{{ $r }}</option> @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Jantan">Jantan</option>
                        <option value="Betina">Betina</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Umur (bulan) *</label>
                    <input type="number" name="umur_bulan" required min="0" placeholder="12"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Berat (kg) <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                    <input type="number" name="bobot_kg" min="0" step="0.1" placeholder="Contoh: 35"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                    <select name="status" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        @foreach(['Sehat','Sakit','Bunting','Karantina','Terjual'] as $s) <option value="{{ $s }}">{{ $s }}</option> @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="catatan" rows="2" placeholder="Ciri fisik, riwayat, dll..."
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Simpan Data Kambing
            </button>
        </form>
    </div>
</div>

{{-- ===== MODAL: EDIT KAMBING ===== --}}
<div id="editTernakModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeModal('editTernakModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-pen text-emerald-600 mr-2"></i>Edit Data Kambing</h3>
        <form id="editForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Ternak *</label>
                <input type="text" name="kode_ternak" id="edit_kode_ternak" required
                       class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm font-mono focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Ras <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                <select name="jenis_ras" id="edit_jenis_ras" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <option value="">Pilih ras (Opsional)...</option>
                    @foreach($rasOptions as $r) <option value="{{ $r }}">{{ $r }}</option> @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelamin *</label>
                    <select name="jenis_kelamin" id="edit_jenis_kelamin" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        <option value="Jantan">Jantan</option>
                        <option value="Betina">Betina</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Umur (bulan) *</label>
                    <input type="number" name="umur_bulan" id="edit_umur_bulan" required min="0"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Berat (kg) <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                    <input type="number" name="bobot_kg" id="edit_bobot_kg" min="0" step="0.1" placeholder="Contoh: 35"
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status *</label>
                    <select name="status" id="edit_status" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                        @foreach(['Sehat','Sakit','Bunting','Karantina','Terjual'] as $s) <option value="{{ $s }}">{{ $s }}</option> @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" id="edit_catatan" rows="2"
                          class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all cursor-pointer">
                <i class="fa-solid fa-save mr-1"></i> Perbarui Data Kambing
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/qrcode.min.js') }}"></script>
<script>
var currentBcKode = '';
var currentBcSubtitle = '';

document.addEventListener('click', function(e) {
    var bcBtn = e.target.closest('.btn-show-barcode');
    if (bcBtn) {
        e.preventDefault();
        openBarcodeModal(
            bcBtn.getAttribute('data-kode'),
            bcBtn.getAttribute('data-ras'),
            bcBtn.getAttribute('data-kelamin'),
            bcBtn.getAttribute('data-kandang')
        );
        return;
    }

    var editBtn = e.target.closest('.btn-edit-ternak');
    if (editBtn) {
        e.preventDefault();
        openEditModal(
            editBtn.getAttribute('data-id'),
            editBtn.getAttribute('data-kode'),
            editBtn.getAttribute('data-ras'),
            editBtn.getAttribute('data-kelamin'),
            editBtn.getAttribute('data-umur'),
            editBtn.getAttribute('data-bobot'),
            editBtn.getAttribute('data-kandang'),
            editBtn.getAttribute('data-status'),
            editBtn.getAttribute('data-catatan') || ''
        );
        return;
    }
});

function openBarcodeModal(kode, ras, kelamin, kandang) {
    currentBcKode = kode;
    currentBcSubtitle = (ras ? ras : '-') + ' \u00b7 ' + kelamin;

    document.getElementById('bc_kode').innerText = kode;
    document.getElementById('bc_subtitle').innerText = currentBcSubtitle;

    var container = document.getElementById('qrcode_container');
    container.innerHTML = '';

    openModal('barcodeModal');

    setTimeout(function() {
        if (typeof QRCode !== 'undefined') {
            try {
                new QRCode(container, {
                    text: kode,
                    width: 200,
                    height: 200,
                    colorDark: '#0f172a',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
                return;
            } catch (err) {
                console.warn('QRCode error:', err);
            }
        }
        var img = document.createElement('img');
        img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(kode);
        img.alt = 'QR Code';
        img.style.width = '200px';
        img.style.height = '200px';
        img.style.display = 'block';
        img.style.margin = '0 auto';
        container.appendChild(img);
    }, 50);
}

function downloadBarcode() {
    var container = document.getElementById('qrcode_container');
    var canvas = container.querySelector('canvas');
    var img = container.querySelector('img');

    if (canvas) {
        var a = document.createElement('a');
        a.href = canvas.toDataURL('image/png');
        a.download = (currentBcKode || 'qrcode') + '-label.png';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    } else if (img && img.src) {
        window.open(img.src, '_blank');
    }
}

function printBarcode() {
    var container = document.getElementById('qrcode_container');
    var canvas = container.querySelector('canvas');
    var imgEl = container.querySelector('img');
    var qrSrc = '';

    if (canvas) {
        qrSrc = canvas.toDataURL('image/png');
    } else if (imgEl) {
        qrSrc = imgEl.src;
    }

    var kode = currentBcKode;
    var subtitle = currentBcSubtitle;

    var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>QR Label ' + kode + '<\/title>';
    html += '<style>';
    html += 'body{font-family:Arial,sans-serif;padding:20px;text-align:center;background:#fff;margin:0;}';
    html += '.card{border:2px dashed #1e6642;border-radius:14px;padding:20px 24px;max-width:280px;margin:0 auto;display:inline-block;}';
    html += '.farm{font-size:10px;color:#9ca3af;font-weight:600;letter-spacing:2px;text-transform:uppercase;margin:0 0 4px;}';
    html += '.kode{font-size:20px;font-weight:900;color:#0f172a;margin:0 0 2px;}';
    html += '.sub{font-size:11px;color:#6b7280;margin:0 0 12px;}';
    html += 'img{display:block;margin:0 auto;width:200px;height:200px;}';
    html += '<\/style><\/head><body>';
    html += '<div class="card">';
    html += '<p class="farm">KambingKu Farm<\/p>';
    html += '<p class="kode">' + kode + '<\/p>';
    html += '<p class="sub">' + subtitle + '<\/p>';
    if (qrSrc) {
        html += '<img src="' + qrSrc + '">';
    }
    html += '<\/div><\/body><\/html>';

    var w = window.open('', '_blank', 'width=400,height=520');
    if (w) {
        w.document.write(html);
        w.document.close();
        w.focus();
        setTimeout(function() { w.print(); w.close(); }, 500);
    }
}

function openEditModal(id, kode, ras, kelamin, umur, bobot, kandang, status, catatan) {
    var form = document.getElementById('editForm');
    if (form) { form.action = '/ternak/' + id; }

    function sv(elId, val) {
        var el = document.getElementById(elId);
        if (el) { el.value = val || ''; }
    }

    sv('edit_kode_ternak', kode);
    sv('edit_jenis_ras', ras);
    sv('edit_jenis_kelamin', kelamin);
    sv('edit_umur_bulan', umur);
    sv('edit_bobot_kg', bobot);
    sv('edit_status', status);
    sv('edit_catatan', catatan);

    openModal('editTernakModal');
}

// === Kode Ternak Auto-Generate ===
function refreshKodeTernak() {
    var icon = document.getElementById('refreshKodeIcon');
    var input = document.getElementById('add_kode_ternak');
    if (icon) { icon.classList.add('fa-spin'); }

    fetch('{{ route('ternak.generateKode') }}')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (input) {
                input.value = data.kode_ternak;
                input.readOnly = true;
                input.classList.add('bg-gray-50', 'text-gray-600', 'cursor-default');
                input.classList.remove('bg-white', 'text-gray-900');
            }
        })
        .catch(function() {
            // Silently fail — keep existing code
        })
        .finally(function() {
            if (icon) { icon.classList.remove('fa-spin'); }
        });
}

function toggleEditKode() {
    var input = document.getElementById('add_kode_ternak');
    if (!input) return;

    if (input.readOnly) {
        input.readOnly = false;
        input.classList.remove('bg-gray-50', 'text-gray-600', 'cursor-default');
        input.classList.add('bg-white', 'text-gray-900');
        input.value = '';
        input.placeholder = 'Contoh: KB-001';
        input.focus();
    } else {
        // Kembali ke mode otomatis
        refreshKodeTernak();
    }
}

// Reset kode saat modal tambah dibuka
var origOpenModal = window.openModal;
window.openModal = function(id) {
    origOpenModal(id);
    if (id === 'addTernakModal') {
        refreshKodeTernak();
    }
};

document.querySelectorAll('#addTernakModal, #editTernakModal, #barcodeModal').forEach(function(m) {
    m.addEventListener('click', function(e) {
        if (e.target === m) { closeModal(m.id); }
    });
});
</script>
@endpush
