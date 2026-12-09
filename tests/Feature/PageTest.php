<?php

namespace Tests\Feature;

use App\Mail\PesanKontakMasukMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test Beranda sesuai desain dan screenshot.
     */
    public function test_beranda_page_is_accessible_and_matches_design(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('KambingKu');
        $response->assertSeeText('Kelola Peternakan');
        $response->assertSeeText('Kambing Anda');
        $response->assertSeeText('dengan Mudah');
        $response->assertSeeText('LAYANAN KAMI');
        $response->assertSeeText('Solusi Lengkap untuk Peternakan Anda');
        $response->assertSeeText('Pengelolaan Data Kambing');
        $response->assertSeeText('Monitoring Kesehatan');
        $response->assertSeeText('Manajemen Pakan');
        $response->assertSeeText('Riwayat Perawatan');
        $response->assertSeeText('Penjualan Kambing');
        $response->assertSeeText('Jl. Pramuka, Bengkalis, Indonesia');
    }

    /**
     * Test Halaman Tentang Kami.
     */
    public function test_tentang_kami_page_is_accessible(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertStatus(200);
        $response->assertSeeText('TENTANG KAMBINGKU');
        $response->assertSeeText('Visi Kami');
        $response->assertSeeText('Misi Kami');
        $response->assertSeeText('NILAI UTAMA');
    }

    /**
     * Test Halaman Layanan.
     */
    public function test_layanan_page_is_accessible(): void
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        $response->assertSeeText('5 Solusi Terpadu Peternakan Kambing Modern');
        $response->assertSeeText('Pengelolaan Data Kambing');
        $response->assertSeeText('Monitoring Kesehatan Berkala');
        $response->assertSeeText('Manajemen Pakan & Nutrisi');
        $response->assertSeeText('Riwayat Perawatan & Rekam Medis');
        $response->assertSeeText('Penjualan Kambing & Laporan Transaksi');
        $response->assertSeeText('Kalkulator Kebutuhan & Biaya Pakan Kambing');
    }

    /**
     * Test Halaman Panduan / Cara Kerja.
     */
    public function test_panduan_page_is_accessible(): void
    {
        $response = $this->get('/panduan');

        $response->assertStatus(200);
        $response->assertSeeText('PANDUAN & CARA KERJA');
        $response->assertSeeText('Alur Kerja Sistem Peternakan Digital');
        $response->assertSeeText('FAQ');
        $response->assertSeeText('Pertanyaan yang Sering Diajukan');
    }

    /**
     * Test Halaman Kontak.
     */
    public function test_kontak_page_is_accessible(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
        $response->assertSeeText('HUBUNGI KAMI');
        $response->assertSeeText('Jl. Pramuka, Bengkalis, Indonesia');
        $response->assertSeeText('+62 896 0692 5384');
        $response->assertSeeText('infokambingku@gmail.com');
    }

    /**
     * Test Form Kirim Kontak.
     */
    public function test_kirim_kontak_form_successful(): void
    {
        Mail::fake();

        $response = $this->post('/kontak', [
            'nama' => 'Pak Haji Ahmad',
            'email' => 'ahmad@ternakjaya.id',
            'telepon' => '081234567890',
            'kategori' => 'Demo & Akun Peternak',
            'pesan' => 'Saya ingin demo sistem manajemen kambing untuk 100 ekor di peternakan saya.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_kontaks', [
            'nama' => 'Pak Haji Ahmad',
            'email' => 'ahmad@ternakjaya.id',
            'kategori' => 'Demo & Akun Peternak',
            'status' => 'baru',
        ]);

        Mail::assertSent(PesanKontakMasukMail::class);
    }

    /**
     * Test aset Smooth Scroll & Scroll Zoom-Reveal dimuat pada halaman publik dan panel.
     */
    public function test_smooth_scroll_and_zoom_reveal_assets_are_loaded_on_layouts(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('css/scroll-effects.css', false);
        $home->assertSee('js/scroll-effects.js', false);
        $home->assertSee('zoom-reveal', false);

        $tentang = $this->get('/tentang-kami');
        $tentang->assertStatus(200);
        $tentang->assertSee('zoom-hover-img-wrap', false);
        $tentang->assertSee('zoom-hover-img', false);
    }

    /**
     * Test paket animasi UI Motion (button, card, skeleton, masking text, parallax, page transition).
     */
    public function test_ui_motion_pack_assets_are_loaded_on_layouts(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('css/ui-motion.css', false);
        $home->assertSee('js/ui-motion.js', false);
        $home->assertSee('data-motion="public"', false);
        $home->assertSee('parallax-img', false);
        $home->assertSee('data-parallax', false);

        $this->assertFileExists(public_path('css/ui-motion.css'));
        $this->assertFileExists(public_path('js/ui-motion.js'));

        $peternak = \App\Models\User::factory()->create(['role' => 'peternak', 'status_akun' => 'aktif']);
        $panel = $this->actingAs($peternak)->get('/dashboard');
        $panel->assertStatus(200);
        $panel->assertSee('css/ui-motion.css', false);
        $panel->assertSee('js/ui-motion.js', false);

        // Pastikan 5 halaman menu publik memiliki animasi terpasang
        foreach (['/tentang-kami', '/layanan', '/panduan', '/kontak'] as $path) {
            $res = $this->get($path);
            $res->assertStatus(200);
            $res->assertSee('motion-badge-pop', false);
            $res->assertSee('motion-fade-up', false);
            $res->assertSee('data-mask-text', false);
        }
    }

    /**
     * Test Open Graph & Twitter Card meta tags untuk preview link share.
     */
    public function test_open_graph_and_twitter_meta_tags_are_rendered(): void
    {
        config()->set('app.url', 'https://kambingku.securehub25.my.id');

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<meta property="og:title" content="KambingKu">', false);
        $home->assertSee('<meta property="og:description" content="Sistem informasi manajemen peternakan kambing: data ternak, pakan, kesehatan, hingga penjualan dalam satu platform.">', false);
        $home->assertSee('<meta property="og:image" content="https://kambingku.securehub25.my.id/images/og-kambingku.png">', false);
        $home->assertSee('<meta property="og:image:width" content="1200">', false);
        $home->assertSee('<meta property="og:image:height" content="630">', false);
        $home->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
        $this->assertFileExists(public_path('images/og-kambingku.png'));

        $layanan = $this->get('/layanan');
        $layanan->assertStatus(200);
        $layanan->assertSee('<meta property="og:title" content="Layanan Lengkap - KambingKu">', false);
        $layanan->assertSee('Fitur lengkap KambingKu: manajemen data ternak', false);
    }

    /**
     * Test library AOS (Animate On Scroll) terpasang dan aktif di 5 halaman publik.
     */
    public function test_aos_scroll_animation_is_installed_on_all_public_pages(): void
    {
        foreach (['/', '/tentang-kami', '/layanan', '/panduan', '/kontak'] as $path) {
            $res = $this->get($path);
            $res->assertStatus(200);
            $res->assertSee('aos@2.3.1/dist/aos.css', false);
            $res->assertSee('aos@2.3.1/dist/aos.js', false);
            $res->assertSee('AOS.init', false);
            $res->assertSee('data-aos=', false);
        }
    }
}
