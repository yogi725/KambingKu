@extends('layouts.panel')

@section('title', 'Akun - KambingKu')
@section('page-title', 'Akun')
@section('page-subtitle', 'Ringkasan informasi akun dan pengaturan profil Anda')

@section('content')
@php
    $showEditTab = $errors->any();
@endphp

<div class="w-full space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 shrink-0"></i>
            <div>
                <h4 class="text-xs font-bold text-emerald-900">Berhasil</h4>
                <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation text-red-600 mt-0.5 shrink-0"></i>
            <div>
                <h4 class="text-xs font-bold text-red-900">Periksa Kembali Input Anda</h4>
                <ul class="text-xs text-red-700 mt-1 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Header Profil Full-Width --}}
    <div class="bg-gradient-to-r from-[#0d3b2a] via-[#165034] to-[#1e6642] rounded-2xl px-6 pt-6 pb-5 text-white">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-emerald-500/30 border-2 border-white/30 flex items-center justify-center text-white font-extrabold text-2xl shrink-0 overflow-hidden shadow-md">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-lg sm:text-xl font-bold text-white truncate">{{ $user->name }}</h3>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-400/20 text-emerald-200 border border-emerald-400/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ ucfirst($user->status_akun ?? 'aktif') }}
                    </span>
                </div>
                <p class="text-xs text-emerald-100/80 mt-0.5 truncate flex items-center gap-1.5">
                    <i class="fa-solid fa-envelope text-[11px]"></i>
                    <span>{{ $user->email }}</span>
                </p>
                <div class="mt-2 flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold {{ $user->isAdmin() ? 'bg-amber-400 text-amber-950' : 'bg-white/20 text-white' }}">
                        <i class="fa-solid {{ $user->isAdmin() ? 'fa-shield-halved' : 'fa-wheat-awn' }} text-[10px]"></i>
                        <span>{{ $user->isAdmin() ? 'Administrator' : 'Peternak' }}</span>
                    </span>
                    @if($user->nama_peternakan)
                        <span class="text-xs text-white/90 truncate font-medium">
                            <i class="fa-solid fa-warehouse text-[10px] mr-1 opacity-75"></i>{{ $user->nama_peternakan }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tab Navigasi --}}
        <div class="flex gap-2 mt-5 border-t border-white/10 pt-3">
            <button type="button" id="tabBtnInfo" onclick="switchProfileTab('info')"
                    class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $showEditTab ? 'text-white/80 hover:text-white hover:bg-white/10' : 'bg-white text-emerald-900 shadow-sm' }}">
                <i class="fa-solid fa-id-card mr-1.5"></i> Ringkasan Profil
            </button>
            <button type="button" id="tabBtnEdit" onclick="switchProfileTab('edit')"
                    class="px-4 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $showEditTab ? 'bg-white text-emerald-900 shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-user-pen mr-1.5"></i> Edit Data Akun
            </button>
        </div>
    </div>

    {{-- TAB 1: RINGKASAN PROFIL (Tampilan Halaman Datar Full-Width Tanpa Card) --}}
    <div id="tabContentInfo" class="{{ $showEditTab ? 'hidden' : '' }}">
        <dl class="divide-y divide-gray-200 border-t border-b border-gray-200">
            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Lengkap</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-user text-emerald-600 text-xs w-4 text-center"></i>
                    <span>{{ $user->name }}</span>
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Alamat Email</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2 truncate">
                    <i class="fa-solid fa-envelope text-emerald-600 text-xs w-4 text-center"></i>
                    <span class="truncate">{{ $user->email }}</span>
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Peternakan</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-warehouse text-emerald-600 text-xs w-4 text-center"></i>
                    <span>{{ $user->nama_peternakan ?: 'Belum diisi' }}</span>
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">No. WhatsApp / HP</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-phone text-emerald-600 text-xs w-4 text-center"></i>
                    <span>{{ $user->no_hp ?: 'Belum diisi' }}</span>
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-start">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider sm:pt-0.5">Alamat Peternakan / Lokasi Kandang</dt>
                <dd class="sm:col-span-2 text-sm font-medium text-gray-800 flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-emerald-600 text-xs w-4 text-center mt-1"></i>
                    <span>{{ $user->alamat ?: 'Belum ada data alamat lokasi yang dicantumkan.' }}</span>
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode Autentikasi</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                    @if($user->google_id)
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.34 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.17 0 9.99 0 12s.45 3.83 1.25 5.42l4.03-3.15z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                        </svg>
                        <span>Akun Google OAuth</span>
                    @elseif($user->facebook_id)
                        <svg class="w-4 h-4 text-[#1877F2] fill-current shrink-0" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span>Akun Facebook OAuth</span>
                    @else
                        <i class="fa-solid fa-key text-emerald-600 text-xs w-4 text-center"></i>
                        <span>Email & Kata Sandi Manual</span>
                    @endif
                </dd>
            </div>

            <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-center">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Terdaftar Sejak</dt>
                <dd class="sm:col-span-2 text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-emerald-600 text-xs w-4 text-center"></i>
                    <span>{{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}</span>
                </dd>
            </div>
        </dl>

        <div class="pt-5 flex justify-end">
            <button type="button" onclick="switchProfileTab('edit')" class="px-5 py-2.5 rounded-xl bg-[#1e6642] hover:bg-[#165034] text-white text-xs font-bold transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-user-pen"></i>
                <span>Edit Profil Akun</span>
            </button>
        </div>
    </div>

    {{-- TAB 2: FORM EDIT PROFIL (Full-Width Tanpa Card) --}}
    <div id="tabContentEdit" class="{{ $showEditTab ? '' : 'hidden' }}">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4 max-w-3xl">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Peternakan</label>
                    <input type="text" name="nama_peternakan" value="{{ old('nama_peternakan', $user->nama_peternakan) }}" placeholder="Contoh: Berkah Mandiri Farm"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="081234567890"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat Peternakan / Lokasi Kandang</label>
                <textarea name="alamat" rows="2" placeholder="Alamat lengkap lokasi kandang..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('alamat', $user->alamat) }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1e6642] hover:bg-[#165034] text-white text-xs font-bold transition-all shadow-md cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan Perubahan</span>
                </button>
                <button type="button" onclick="switchProfileTab('info')" class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-semibold transition-all cursor-pointer">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function switchProfileTab(tab) {
    const infoContent = document.getElementById('tabContentInfo');
    const editContent = document.getElementById('tabContentEdit');
    const btnInfo = document.getElementById('tabBtnInfo');
    const btnEdit = document.getElementById('tabBtnEdit');

    if (tab === 'edit') {
        if (infoContent) infoContent.classList.add('hidden');
        if (editContent) editContent.classList.remove('hidden');
        if (btnInfo) {
            btnInfo.className = 'px-4 py-1.5 rounded-xl text-xs font-bold transition-all text-white/80 hover:text-white hover:bg-white/10 cursor-pointer';
        }
        if (btnEdit) {
            btnEdit.className = 'px-4 py-1.5 rounded-xl text-xs font-bold transition-all bg-white text-emerald-900 shadow-sm cursor-pointer';
        }
    } else {
        if (editContent) editContent.classList.add('hidden');
        if (infoContent) infoContent.classList.remove('hidden');
        if (btnInfo) {
            btnInfo.className = 'px-4 py-1.5 rounded-xl text-xs font-bold transition-all bg-white text-emerald-900 shadow-sm cursor-pointer';
        }
        if (btnEdit) {
            btnEdit.className = 'px-4 py-1.5 rounded-xl text-xs font-bold transition-all text-white/80 hover:text-white hover:bg-white/10 cursor-pointer';
        }
    }
}
</script>
@endpush
