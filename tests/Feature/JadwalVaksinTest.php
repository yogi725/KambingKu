<?php

namespace Tests\Feature;

use App\Mail\PengingatJadwalVaksinMail;
use App\Models\JadwalVaksin;
use App\Models\Kesehatan;
use App\Models\Ternak;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class JadwalVaksinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_jadwal_vaksin_besok_mengirim_email_h1_dan_notifikasi_aplikasi(): void
    {
        Mail::fake();

        $peternak = User::where('email', 'peternak@kambingku.id')->first();
        $ternak = Ternak::where('user_id', $peternak->id)->first();
        $this->assertNotNull($peternak);
        $this->assertNotNull($ternak);

        $besok = now()->addDay()->toDateString();

        $res = $this->actingAs($peternak)->post('/kesehatan/jadwal-vaksin', [
            'ternak_id' => $ternak->id,
            'nama_vaksin' => 'Vaksin Antraks Tahap 1',
            'tanggal_jadwal' => $besok,
            'waktu_jadwal' => '08:30',
            'dosis_catatan' => '1 ml subkutan leher',
        ]);

        $res->assertRedirect('/kesehatan#jadwal-vaksin');
        $res->assertSessionHas('success');

        $jadwal = JadwalVaksin::where('user_id', $peternak->id)->latest('id')->first();
        $this->assertNotNull($jadwal);
        $this->assertEquals('Vaksin Antraks Tahap 1', $jadwal->nama_vaksin);
        $this->assertNotNull($jadwal->notifikasi_h1_terkirim_at);

        // Pastikan data sensitif terenkripsi di database
        $raw = DB::table('jadwal_vaksins')->where('id', $jadwal->id)->first();
        $this->assertNotEquals('Vaksin Antraks Tahap 1', $raw->nama_vaksin);
        $this->assertNotEquals('1 ml subkutan leher', $raw->dosis_catatan);

        // Pastikan email pengingat H-1 terkirim tepat 1 kali ke email pengguna
        Mail::assertSent(PengingatJadwalVaksinMail::class, 1);
        Mail::assertSent(PengingatJadwalVaksinMail::class, function (PengingatJadwalVaksinMail $mail) use ($peternak): bool {
            return $mail->hasTo($peternak->email)
                && $mail->jadwalVaksin->nama_vaksin === 'Vaksin Antraks Tahap 1';
        });

        // Pastikan notifikasi dalam aplikasi muncul di Dashboard & Lonceng Notifikasi
        $dashRes = $this->actingAs($peternak)->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeText('Pengingat Besok: Vaksin Vaksin Antraks Tahap 1');
        $dashRes->assertSeeText('Besok (H-1)');

        // Membuka dashboard tidak mengirim email duplikat
        Mail::assertSent(PengingatJadwalVaksinMail::class, 1);
    }

    public function test_artisan_command_kirim_pengingat_h1_hanya_untuk_jadwal_besok(): void
    {
        Mail::fake();

        $peternak = User::where('email', 'peternak@kambingku.id')->first();

        // Jadwal 5 hari lagi (belum H-1) -> tidak boleh dikirim
        JadwalVaksin::create([
            'user_id' => $peternak->id,
            'nama_vaksin' => 'Vaksin PMK Bulan Depan',
            'tanggal_jadwal' => now()->addDays(5)->toDateString(),
            'waktu_jadwal' => '09:00',
            'status' => 'Terjadwal',
        ]);

        // Jadwal besok (H-1) belum dikirim email -> harus dikirim
        $jadwalH1 = JadwalVaksin::create([
            'user_id' => $peternak->id,
            'nama_vaksin' => 'Vaksin SE Besok Pagi',
            'tanggal_jadwal' => now()->addDay()->toDateString(),
            'waktu_jadwal' => '07:30',
            'status' => 'Terjadwal',
        ]);

        $this->artisan('vaksin:kirim-pengingat')->assertExitCode(0);

        Mail::assertSent(PengingatJadwalVaksinMail::class, 1);
        Mail::assertSent(PengingatJadwalVaksinMail::class, function (PengingatJadwalVaksinMail $mail) use ($peternak): bool {
            return $mail->hasTo($peternak->email)
                && $mail->jadwalVaksin->nama_vaksin === 'Vaksin SE Besok Pagi';
        });

        $jadwalH1->refresh();
        $this->assertNotNull($jadwalH1->notifikasi_h1_terkirim_at);

        // Jalankan ulang command -> tidak boleh kirim duplikat
        $this->artisan('vaksin:kirim-pengingat')->assertExitCode(0);
        Mail::assertSent(PengingatJadwalVaksinMail::class, 1);
    }

    public function test_peternak_dapat_menyelesaikan_jadwal_vaksin_dan_isolasi_akun_terjaga(): void
    {
        $peternak1 = User::where('email', 'peternak@kambingku.id')->first();
        $peternak2 = User::where('email', 'ahmad@barokahfarm.com')->first();
        $ternak1 = Ternak::where('user_id', $peternak1->id)->first();

        $jadwal = JadwalVaksin::create([
            'user_id' => $peternak1->id,
            'ternak_id' => $ternak1->id,
            'nama_vaksin' => 'Vaksinasi Brucellosis',
            'tanggal_jadwal' => now()->addDays(3)->toDateString(),
            'waktu_jadwal' => '08:00',
            'dosis_catatan' => '2 ml IM',
            'status' => 'Terjadwal',
        ]);

        // Peternak 2 ditolak mengakses/mengubah/menghapus jadwal Peternak 1
        $this->actingAs($peternak2);
        $this->get('/kesehatan')->assertDontSee('Vaksinasi Brucellosis');
        $this->patch("/kesehatan/jadwal-vaksin/{$jadwal->id}/selesai")->assertStatus(403);
        $this->delete("/kesehatan/jadwal-vaksin/{$jadwal->id}")->assertStatus(403);
        $this->post('/kesehatan/jadwal-vaksin', [
            'ternak_id' => $ternak1->id,
            'nama_vaksin' => 'Percobaan Lintas Akun',
            'tanggal_jadwal' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors(['ternak_id']);

        // Peternak 1 menandai jadwal vaksin Selesai -> tercatat di Catatan Kesehatan
        $this->actingAs($peternak1)
            ->patch("/kesehatan/jadwal-vaksin/{$jadwal->id}/selesai")
            ->assertRedirect('/kesehatan#jadwal-vaksin');

        $jadwal->refresh();
        $this->assertEquals('Selesai', $jadwal->status);

        $rekamMedis = Kesehatan::where('user_id', $peternak1->id)
            ->where('ternak_id', $ternak1->id)
            ->where('kategori', 'Vaksinasi & Imunisasi')
            ->latest('id')
            ->first();
        $this->assertNotNull($rekamMedis);
        $this->assertEquals('Vaksinasi Brucellosis', $rekamMedis->diagnosa);
    }
}
