<?php

namespace Tests\Feature;

use App\Mail\BalasanPesanKontakMail;
use App\Mail\PesanKontakMasukMail;
use App\Models\PesanKontak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminPesanKontakTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_contact_form_saves_to_database_and_sends_email_to_admin(): void
    {
        Mail::fake();

        $response = $this->post('/kontak', [
            'nama' => 'Siti Aminah',
            'email' => 'siti@peternakan.id',
            'telepon' => '081298765432',
            'kategori' => 'Konsultasi Nutrisi & Pakan',
            'pesan' => 'Bagaimana takaran pakan konsentrat untuk kambing bunting?',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_kontaks', [
            'nama' => 'Siti Aminah',
            'email' => 'siti@peternakan.id',
            'telepon' => '081298765432',
            'kategori' => 'Konsultasi Nutrisi & Pakan',
            'status' => 'baru',
        ]);

        Mail::assertSent(PesanKontakMasukMail::class, function (PesanKontakMasukMail $mail): bool {
            return $mail->hasTo('admin@kambingku.id')
                && $mail->pesanKontak->email === 'siti@peternakan.id';
        });
    }

    public function test_peternak_cannot_access_admin_pesan_masuk(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->assertNotNull($peternak);

        $response = $this->actingAs($peternak)->get('/admin/pesan');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_mark_read_reply_and_delete_contact_messages(): void
    {
        Mail::fake();

        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $pesan = PesanKontak::create([
            'nama' => 'Rahmat Hidayat',
            'email' => 'rahmat@farm.id',
            'telepon' => '085612345678',
            'kategori' => 'Pemesanan Kambing Qurban/Aqiqah',
            'pesan' => 'Apakah tersedia kambing PE jantan bobot 45 kg?',
            'status' => 'baru',
        ]);

        // Admin views Pesan Masuk page
        $indexRes = $this->actingAs($admin)->get('/admin/pesan');
        $indexRes->assertStatus(200);
        $indexRes->assertSeeText('Rahmat Hidayat');
        $indexRes->assertSeeText('Pesan Masuk & Konsultasi');

        // Admin marks message as read
        $readRes = $this->actingAs($admin)->patch("/admin/pesan/{$pesan->id}/dibaca");
        $readRes->assertRedirect();
        $readRes->assertSessionHas('success');
        $this->assertDatabaseHas('pesan_kontaks', [
            'id' => $pesan->id,
            'status' => 'dibaca',
        ]);

        // Admin replies to message -> saves reply & sends email to sender
        $replyRes = $this->actingAs($admin)->post("/admin/pesan/{$pesan->id}/balas", [
            'balasan' => 'Halo Pak Rahmat, stok kambing PE bobot 45 kg tersedia siap kirim.',
        ]);
        $replyRes->assertRedirect();
        $replyRes->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_kontaks', [
            'id' => $pesan->id,
            'status' => 'dibalas',
            'balasan' => 'Halo Pak Rahmat, stok kambing PE bobot 45 kg tersedia siap kirim.',
            'dibalas_oleh' => $admin->id,
        ]);

        // Pesan yang sudah dibalas tetap terhitung pada metrik "Sudah Dibaca"
        $afterReplyView = $this->actingAs($admin)->get('/admin/pesan');
        $afterReplyView->assertStatus(200);
        $afterReplyView->assertViewHas('pesanDibaca', 1);
        $afterReplyView->assertViewHas('pesanDibalas', 1);

        Mail::assertSent(BalasanPesanKontakMail::class, function (BalasanPesanKontakMail $mail): bool {
            return $mail->hasTo('rahmat@farm.id')
                && str_contains($mail->pesanKontak->balasan, 'stok kambing PE bobot 45 kg tersedia');
        });

        // Admin deletes message
        $delRes = $this->actingAs($admin)->delete("/admin/pesan/{$pesan->id}");
        $delRes->assertRedirect();
        $this->assertDatabaseMissing('pesan_kontaks', ['id' => $pesan->id]);
    }

    public function test_peternak_receives_in_app_notification_when_admin_replies(): void
    {
        Mail::fake();

        $admin = User::where('role', 'admin')->first();
        $peternak = User::where('role', 'peternak')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($peternak);

        $pesan = PesanKontak::create([
            'nama' => $peternak->name,
            'email' => $peternak->email,
            'telepon' => $peternak->no_hp,
            'kategori' => 'Lainnya',
            'pesan' => 'Cek apakah fitur notifikasi balasan muncul.',
            'status' => 'baru',
        ]);

        $this->actingAs($admin)->post("/admin/pesan/{$pesan->id}/balas", [
            'balasan' => 'Sudah aktif dan bisa digunakan!',
        ])->assertRedirect();

        $dashRes = $this->actingAs($peternak)->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeText('Balasan Admin: Lainnya');
        $dashRes->assertSeeText('Sudah aktif dan bisa digunakan!');
    }

    public function test_peternak_has_kirim_pesan_menu_and_can_send_message_from_panel(): void
    {
        Mail::fake();

        $peternak = User::where('role', 'peternak')->first();
        $this->assertNotNull($peternak);

        $dashRes = $this->actingAs($peternak)->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeText('Kirim Pesan');
        $dashRes->assertSeeText('Inbox');
        $dashRes->assertSeeText('Akun');
        $dashRes->assertSee('/kirim-pesan', false);
        $dashRes->assertSee('/inbox', false);
        $dashRes->assertSee('/akun', false);

        $akunRes = $this->actingAs($peternak)->get('/akun');
        $akunRes->assertStatus(200);
        $akunRes->assertSeeText('Ringkasan Profil');
        $akunRes->assertSeeText('Edit Data Akun');
        $akunRes->assertSeeText($peternak->email);

        $pageRes = $this->actingAs($peternak)->get('/kirim-pesan');
        $pageRes->assertStatus(200);
        $pageRes->assertSeeText('Kirim Pesan ke Tim Kami');
        $pageRes->assertSeeText('Kirim Pesan Sekarang');
        $pageRes->assertDontSeeText('Riwayat Pesan Anda');

        $postRes = $this->actingAs($peternak)->post('/kirim-pesan', [
            'nama' => $peternak->name,
            'email' => $peternak->email,
            'telepon' => '081234567890',
            'kategori' => 'Konsultasi Nutrisi & Pakan',
            'pesan' => 'Mohon saran takaran konsentrat untuk kambing perah.',
        ]);
        $postRes->assertRedirect('/kirim-pesan');
        $postRes->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_kontaks', [
            'email' => $peternak->email,
            'kategori' => 'Konsultasi Nutrisi & Pakan',
            'pesan' => 'Mohon saran takaran konsentrat untuk kambing perah.',
            'status' => 'baru',
        ]);

        // Admin membalas pesan, lalu peternak melihat balasan di Inbox
        $pesan = PesanKontak::where('email', $peternak->email)->latest()->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->post("/admin/pesan/{$pesan->id}/balas", [
            'balasan' => 'Gunakan konsentrat 1.5% dari bobot badan setiap sore.',
        ])->assertRedirect();

        $beforeInboxDash = $this->actingAs($peternak)->get('/dashboard');
        $beforeInboxDash->assertViewHas('unreadInboxCount', 1);

        $inboxRes = $this->actingAs($peternak)->get('/inbox');
        $inboxRes->assertStatus(200);
        $inboxRes->assertSeeText('Kotak Masuk & Riwayat Pesan');
        $inboxRes->assertSee('openInboxDetailModal(this)', false);
        $inboxRes->assertSee('inboxDetailModal', false);
        $inboxRes->assertSee('data-pesan="Mohon saran takaran konsentrat untuk kambing perah."', false);
        $inboxRes->assertSee('data-balasan="Gunakan konsentrat 1.5% dari bobot badan setiap sore."', false);
        $inboxRes->assertSeeText('Gunakan konsentrat 1.5% dari bobot badan setiap sore.');
        $inboxRes->assertViewHas('unreadInboxCount', 0);
    }
}
