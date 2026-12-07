@props([
    'formAction',
    'defaultNama' => '',
    'defaultEmail' => '',
    'defaultTelepon' => '',
])

<div class="bg-white rounded-3xl p-8 sm:p-10 border border-gray-200 shadow-xl relative">
    <h3 class="text-2xl font-bold text-[#112d20] mb-2">Kirim Pesan ke Tim Kami</h3>
    <p class="text-xs text-gray-500 mb-6">Isi formulir di bawah ini dan kami akan membalas dalam waktu maksimal 1x24 jam kerja.</p>

    @if(session('success'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3 text-left">
        <div class="text-emerald-600 mt-0.5 text-base shrink-0">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="flex-1">
            <h4 class="text-xs font-bold text-emerald-900">Pesan Terkirim</h4>
            <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <form action="{{ $formAction }}" method="POST" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nama" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" required value="{{ old('nama', $defaultNama) }}" placeholder="Contoh: Budi Santoso"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Alamat Email *</label>
                <input type="email" id="email" name="email" required value="{{ old('email', $defaultEmail) }}" placeholder="budi@example.com"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="telepon" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp / HP</label>
                <input type="tel" id="telepon" name="telepon" value="{{ old('telepon', $defaultTelepon) }}" placeholder="081234567890"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm">
            </div>

            <div>
                <label for="kategori" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Kategori Pertanyaan *</label>
                <select id="kategori" name="kategori" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm bg-white">
                    @foreach([
                        'Demo & Akun Peternak' => 'Demo Sistem & Pendaftaran Akun',
                        'Konsultasi Nutrisi & Pakan' => 'Konsultasi Nutrisi & Pakan',
                        'Pemesanan Kambing Qurban/Aqiqah' => 'Pemesanan Kambing Qurban / Aqiqah',
                        'Kemitraan Peternakan Modern' => 'Kemitraan & Integrasi Peternakan',
                        'Lainnya' => 'Pertanyaan Lainnya',
                    ] as $val => $label)
                        <option value="{{ $val }}" {{ old('kategori') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="pesan" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Pesan atau Kebutuhan Anda *</label>
            <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan detail pertanyaan atau kebutuhan peternakan Anda..."
                      class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm">{{ old('pesan') }}</textarea>
            @error('pesan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="w-full py-3.5 bg-[#1e6642] hover:bg-[#154d32] text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
            <i class="fa-solid fa-paper-plane"></i>
            <span>Kirim Pesan Sekarang</span>
        </button>
    </form>
</div>
