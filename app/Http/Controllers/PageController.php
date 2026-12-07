<?php

namespace App\Http\Controllers;

use App\Services\PesanKontakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Tampilan Beranda sesuai desain
     */
    public function home(): View
    {
        return view('pages.home');
    }

    /**
     * Tampilan Tentang Kami
     */
    public function tentang(): View
    {
        return view('pages.tentang');
    }

    /**
     * Tampilan Layanan
     */
    public function layanan(): View
    {
        return view('pages.layanan');
    }

    /**
     * Tampilan Panduan
     */
    public function panduan(): View
    {
        return view('pages.panduan');
    }

    /**
     * Tampilan Kontak
     */
    public function kontak(): View
    {
        return view('pages.kontak');
    }

    /**
     * Proses kirim pesan kontak: simpan ke database & kirim notifikasi email ke Admin.
     */
    public function kirimKontak(Request $request): RedirectResponse
    {
        $pesanKontak = PesanKontakService::storeFromRequest($request);

        return redirect()->back()->with('success', 'Terima kasih, ' . e($pesanKontak->nama) . '! Pesan Anda telah tersimpan dan diteruskan ke tim KambingKu. Kami akan segera membalas via email.');
    }
}
