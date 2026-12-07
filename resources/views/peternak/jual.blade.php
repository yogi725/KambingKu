@extends('layouts.panel')
@section('title', 'Penjualan Kambing')
@section('page-title', 'Penjualan Ternak')
@section('page-subtitle', 'Kelola transaksi penjualan hewan qurban, aqiqah, bibit, dan pedaging')

@section('content')
{{-- Financial Overview --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Kambing Terjual</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $totalEkorTerjual }} <span class="text-xs font-normal text-gray-400">ekor</span></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-sack-dollar"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Omset Penjualan</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">Rp {{ number_format($totalOmset, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow sm:col-span-2 lg:col-span-1">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-hand-holding-dollar"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Total Estimasi Laba Bersih</p>
            <p class="text-2xl font-extrabold text-gray-900 mt-0.5">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

{{-- Header + Add Button --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <p class="text-sm text-gray-500">Total <span class="font-bold text-emerald-700">{{ $penjualans->total() }}</span> transaksi penjualan terdaftar</p>
    </div>
    <button type="button" onclick="openModal('addJualModal')" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1e6642] hover:bg-[#165034] text-white rounded-xl text-sm font-semibold shadow-sm transition-all transform hover:scale-105 hover:-translate-y-0.5 active:scale-95 shrink-0">
        <i class="fa-solid fa-plus"></i> Catat Penjualan Baru
    </button>
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <form method="GET" action="{{ route('jual.index') }}" class="flex flex-col md:flex-row flex-wrap items-stretch md:items-center gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode transaksi, pembeli, atau kambing..."
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>
        <div class="w-full sm:w-auto min-w-[160px]">
            <select name="kategori" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Kategori Jual</option>
                @foreach(['Qurban', 'Aqiqah', 'Bibit Unggul', 'Pedaging Konsumsi'] as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-auto min-w-[160px]">
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                <option value="">Semua Status Pembayaran</option>
                @foreach(['Lunas', 'DP (Uang Muka)', 'Menunggu Pembayaran'] as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-search mr-1"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'kategori', 'status']))
                <a href="{{ route('jual.index') }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-semibold transition-all text-center">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Sales Table Container --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
        <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2">
            <i class="fa-solid fa-cart-shopping text-emerald-600"></i> 
            <span>Riwayat Transaksi Penjualan</span>
        </h3>
        <span class="text-xs text-gray-400 font-medium">{{ $penjualans->count() }} dari {{ $penjualans->total() }} data</span>
    </div>
    
    <div class="overflow-x-auto w-full">
        <table class="w-full text-sm">
            <thead class="bg-gray-50/75 text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KODE TRANSAKSI</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">TANGGAL</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[130px]">PEMBELI</th>
                    <th class="px-3.5 py-3 text-left font-semibold min-w-[130px]">KAMBING / RAS</th>
                    <th class="px-3.5 py-3 text-left font-semibold whitespace-nowrap">KATEGORI JUAL</th>
                    <th class="px-3.5 py-3 text-right font-semibold whitespace-nowrap">HARGA JUAL</th>
                    <th class="px-3.5 py-3 text-right font-semibold whitespace-nowrap">LABA BERSIH</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap min-w-[130px]">STATUS PEMBAYARAN</th>
                    <th class="px-3.5 py-3 text-center font-semibold whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($penjualans as $p)
                <tr class="hover:bg-emerald-50/20 transition-colors group">
                    <td class="px-3.5 py-3 font-mono font-bold text-xs text-emerald-800 whitespace-nowrap align-top">
                        {{ $p->kode_transaksi }}
                    </td>
                    <td class="px-3.5 py-3 text-gray-600 text-xs whitespace-nowrap align-top">
                        {{ \Carbon\Carbon::parse($p->tanggal_jual)->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-3.5 py-3 text-gray-800 align-top">
                        <span class="font-semibold block">{{ $p->nama_pembeli }}</span>
                        @if($p->no_hp_pembeli)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $p->no_hp_pembeli) }}" target="_blank" class="text-xs text-emerald-600 hover:underline inline-flex items-center gap-1 mt-0.5">
                                <i class="fa-brands fa-whatsapp text-[10px]"></i> {{ $p->no_hp_pembeli }}
                            </a>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 text-gray-700 align-top">
                        @if($p->ternak)
                            <span class="font-semibold text-emerald-800 font-mono text-sm block">{{ $p->ternak->kode_ternak }}</span>
                            <span class="text-xs text-gray-400 block">{{ $p->ternak->jenis_ras }} ({{ $p->bobot_kg ?: $p->ternak->bobot_kg }} kg)</span>
                        @else
                            <span class="text-gray-500 text-xs">{{ $p->bobot_kg ? $p->bobot_kg . ' kg' : '-' }}</span>
                        @endif
                    </td>
                    <td class="px-3.5 py-3 whitespace-nowrap align-top">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                            {{ $p->kategori_jual }}
                        </span>
                    </td>
                    <td class="px-3.5 py-3 text-right font-bold text-gray-800 whitespace-nowrap align-top">
                        Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                    </td>
                    <td class="px-3.5 py-3 text-right font-semibold text-emerald-600 whitespace-nowrap align-top">
                        Rp {{ number_format($p->laba_bersih, 0, ',', '.') }}
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        <form action="{{ route('jual.status', $p) }}" method="POST" class="inline-block">
                            @csrf @method('PATCH')
                            <select name="status_pembayaran" onchange="this.form.submit()" class="text-xs font-semibold px-2.5 py-1 rounded-full border border-gray-200 focus:outline-none cursor-pointer {{ $p->status_pembayaran === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : ($p->status_pembayaran === 'DP (Uang Muka)' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                <option value="Lunas" {{ $p->status_pembayaran === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="DP (Uang Muka)" {{ $p->status_pembayaran === 'DP (Uang Muka)' ? 'selected' : '' }}>DP (Uang Muka)</option>
                                <option value="Menunggu Pembayaran" {{ $p->status_pembayaran === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-3.5 py-3 text-center whitespace-nowrap align-top">
                        <div class="flex items-center justify-center gap-2">
                            <form action="{{ route('jual.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data transaksi ini?')">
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
                    <td colspan="9" class="px-4 py-12 text-center">
                        <div class="text-gray-400">
                            <i class="fa-solid fa-cart-shopping text-4xl mb-3"></i>
                            <p class="text-sm font-semibold">Belum ada riwayat penjualan</p>
                            <p class="text-xs mt-1">Catat hasil penjualan ternak pertama Anda dengan tombol di atas</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Custom Pagination Bar (Sesuai Referensi Gambar 1) --}}
    <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white">
        <p class="text-xs sm:text-sm text-gray-500">
            Menampilkan 
            <span class="font-medium text-gray-700">{{ $penjualans->total() > 0 ? $penjualans->firstItem() : 0 }}-{{ $penjualans->total() > 0 ? $penjualans->lastItem() : 0 }}</span> 
            dari 
            <span class="font-medium text-gray-700">{{ $penjualans->total() }}</span> data
        </p>

        <div class="flex items-center gap-1.5 self-end sm:self-auto">
            @if ($penjualans->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-400 bg-white cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $penjualans->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                    Sebelumnya
                </a>
            @endif

            @foreach ($penjualans->getUrlRange(1, max(1, $penjualans->lastPage())) as $page => $url)
                @if ($page == $penjualans->currentPage())
                    <span class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-300 text-xs sm:text-sm font-bold bg-white text-gray-900 shadow-2xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 min-w-[32px] text-center rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-600 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($penjualans->hasMorePages())
                <a href="{{ $penjualans->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg border border-gray-200 text-xs sm:text-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors shadow-2xs">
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

{{-- Modal: Tambah Penjualan --}}
<div id="addJualModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full m-auto p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('addJualModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 cursor-pointer"><i class="fa-solid fa-xmark text-lg"></i></button>
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fa-solid fa-plus text-emerald-600 mr-2"></i>Catat Transaksi Penjualan</h3>
        
        <form action="{{ route('jual.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kambing yang Dijual (Opsional)</label>
                <select name="ternak_id" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Tanpa Relasi Kambing / Penjualan Bebas --</option>
                    @foreach($kambingTersedia as $kt)
                        <option value="{{ $kt->id }}">
                            {{ $kt->kode_ternak }} - {{ $kt->jenis_ras }} ({{ $kt->bobot_kg }} kg, {{ $kt->status }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-gray-400 mt-1">* Jika dipilih, status ternak otomatis diperbarui menjadi "Terjual".</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Transaksi *</label>
                    <input type="date" name="tanggal_jual" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Jual *</label>
                    <select name="kategori_jual" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="Qurban">Qurban</option>
                        <option value="Aqiqah">Aqiqah</option>
                        <option value="Bibit Unggul">Bibit Unggul</option>
                        <option value="Pedaging Konsumsi">Pedaging Konsumsi</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pembeli *</label>
                    <input type="text" name="nama_pembeli" placeholder="Bpk. Rahmat" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp_pembeli" placeholder="08123456789" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Bobot Timbang (kg)</label>
                    <input type="number" name="bobot_kg" step="0.1" min="0" placeholder="Contoh: 38.5" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Jual (Rp) *</label>
                    <input type="number" name="harga_jual" required min="0" placeholder="Contoh: 3500000" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Biaya Operasional (Rp)</label>
                    <input type="number" name="biaya_operasional" value="0" min="0" placeholder="Ongkir dll" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Status Pembayaran *</label>
                <select name="status_pembayaran" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="Lunas">Lunas</option>
                    <option value="DP (Uang Muka)">DP (Uang Muka)</option>
                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" rows="2" placeholder="Catatan pengiriman, tanggal antar qurban, dll..." class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-[#1e6642] hover:bg-[#165034] text-white font-semibold rounded-xl text-sm shadow-md transition-all mt-2">
                <i class="fa-solid fa-save mr-1"></i> Simpan Penjualan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jualModal = document.getElementById('addJualModal');
    if (jualModal) {
        jualModal.addEventListener('click', e => { if (e.target === jualModal) closeModal('addJualModal'); });
    }
</script>
@endpush
