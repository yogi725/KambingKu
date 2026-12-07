<?php

namespace Tests\Feature;

use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\Ternak;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Halaman Login & Register dapat diakses.
     */
    public function test_auth_pages_are_accessible(): void
    {
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSeeText('Masuk ke KambingKu');

        $registerRes = $this->get('/register');
        $registerRes->assertStatus(200);
        $registerRes->assertSeeText('Daftar Akun Peternak');
    }

    /**
     * Test Validasi Form Login: email atau sandi salah memunculkan peringatan.
     */
    public function test_login_validation_and_error_notifications(): void
    {
        // 1. Password kosong
        $res = $this->post('/login', [
            'email' => 'peternak@kambingku.id',
            'password' => '',
        ]);
        $res->assertSessionHasErrors(['password']);

        // 2. Email tidak terdaftar
        $res = $this->post('/login', [
            'email' => 'emailtidakterdaftar@kambingku.id',
            'password' => 'password123',
        ]);
        $res->assertSessionHasErrors(['auth_failed', 'email', 'password']);

        // 3. Email terdaftar tapi password salah
        $res = $this->post('/login', [
            'email' => 'peternak@kambingku.id',
            'password' => 'passwordsalah123',
        ]);
        $res->assertSessionHasErrors(['auth_failed', 'email', 'password']);

        // 4. Email kosong
        $res = $this->post('/login', [
            'email' => '',
            'password' => 'password123',
        ]);
        $res->assertSessionHasErrors(['email']);
    }

    /**
     * Test Demo Login Peternak & Akses Halaman Peternak.
     */
    public function test_peternak_demo_login_and_pages_accessible(): void
    {
        $demoRes = $this->get('/demo-login/peternak');
        $demoRes->assertRedirect('/dashboard');

        $peternak = User::where('role', 'peternak')->first();
        $this->assertNotNull($peternak);

        $this->actingAs($peternak);

        // Dashboard
        $dashRes = $this->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeText('Dashboard Peternakan');
        $dashRes->assertSeeText('Status Ternak');
        $dashRes->assertSeeText('Total');
        $dashRes->assertSeeText('Sehat');
        $dashRes->assertSeeText('Sakit');
        $dashRes->assertSeeText('Dalam Perawatan');
        $dashRes->assertSeeText('Karantina');
        $dashRes->assertSeeText('Bunting');
        $dashRes->assertSeeText('Terjual');
        $dashRes->assertSeeText('Notifikasi & Pengingat');
        $dashRes->assertSeeText('Jenis Kambing');
        $dashRes->assertSeeText('Aktivitas Terbaru');

        // Ternak
        $ternakRes = $this->get('/ternak');
        $ternakRes->assertStatus(200);
        $ternakRes->assertSeeText('Manajemen Ternak');
        $ternakRes->assertSeeText('QR Code Ternak');
        $ternakRes->assertSeeText('Menampilkan');
        $ternakRes->assertSeeText('Sebelumnya');
        $ternakRes->assertSeeText('Selanjutnya');
        $ternakRes->assertDontSee('<th class="px-4 py-3 text-left">Nama</th>', false);

        // Kesehatan
        $kesRes = $this->get('/kesehatan');
        $kesRes->assertStatus(200);
        $kesRes->assertSeeText('Monitoring Kesehatan');

        // Pakan (Jadwal Pemberian Pakan Harian)
        $pakanRes = $this->get('/pakan');
        $pakanRes->assertStatus(200);
        $pakanRes->assertSeeText('Manajemen Pakan');
        $pakanRes->assertSeeText('Jadwal Pemberian Pakan Harian');
        $pakanRes->assertSeeText('Rekomendasi Ransum Harian');
        $pakanRes->assertDontSeeText('Catatan Pemberian & Stok Pakan');
        $pakanRes->assertDontSeeText('Total Pakan Masuk / Beli');
        $pakanRes->assertDontSeeText('Pakan Diberikan (Harian)');
        $pakanRes->assertDontSeeText('Total Biaya Pakan');

        // Jual
        $jualRes = $this->get('/jual');
        $jualRes->assertStatus(200);
        $jualRes->assertSeeText('Penjualan Ternak');

        // Laporan
        $lapRes = $this->get('/laporan');
        $lapRes->assertStatus(200);
        $lapRes->assertSeeText('Laporan Peternakan & Keuangan');
    }

    /**
     * Test Akses Halaman Admin.
     */
    public function test_admin_demo_login_and_pages_accessible(): void
    {
        $demoRes = $this->get('/demo-login/admin');
        $demoRes->assertRedirect('/admin');

        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $this->actingAs($admin);

        // Admin Dashboard
        $dashRes = $this->get('/admin');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeText('Pusat Kontrol Administrator');
        $dashRes->assertDontSee('Data Ternak');
        $dashRes->assertDontSee('Data Penjualan');

        // Admin Kelola Peternak
        $peternakRes = $this->get('/admin/peternak');
        $peternakRes->assertStatus(200);
        $peternakRes->assertSeeText('Manajemen Pengguna / Peternak');

        // Menu Data Ternak & Data Penjualan di Admin sudah dihapus demi privasi peternak
        $this->get('/admin/ternak')->assertStatus(404);
        $this->get('/admin/penjualan')->assertStatus(404);
    }

    /**
     * Peternak biasa tidak boleh mengakses halaman admin.
     */
    public function test_peternak_cannot_access_admin_portal(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->actingAs($peternak);

        $res = $this->get('/admin');
        $res->assertStatus(403);
    }

    /**
     * Test alur CRUD dan mutasi data oleh Peternak.
     */
    public function test_peternak_can_create_ternak_and_health_record(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->actingAs($peternak);

        // Tambah Ternak (tanpa kolom nama, dengan kode barcode)
        $resTernak = $this->post('/ternak', [
            'kode_ternak' => 'KMB-TEST-99',
            'jenis_ras' => 'Peranakan Etawa (PE)',
            'jenis_kelamin' => 'Jantan',
            'umur_bulan' => 14,
            'bobot_kg' => 45.5,
            'kandang_pen' => 'Kandang A-1',
            'status' => 'Sehat',
            'catatan' => 'Kambing pejantan unggul',
        ]);
        $resTernak->assertRedirect('/ternak');
        $this->assertDatabaseHas('ternaks', [
            'kode_ternak' => 'KMB-TEST-99',
            'user_id' => $peternak->id,
        ]);

        $ternak = \App\Models\Ternak::where('kode_ternak', 'KMB-TEST-99')->first();

        // Tambah Rekam Medis
        $resMedis = $this->post('/kesehatan', [
            'ternak_id' => $ternak->id,
            'tanggal' => now()->format('Y-m-d'),
            'kategori' => 'Vaksinasi & Imunisasi',
            'diagnosa' => 'Vaksinasi berkala PMK',
            'obat_tindakan' => 'Aftopor 2ml',
            'status_kondisi' => 'Sehat',
            'biaya' => 50000,
        ]);
        $resMedis->assertRedirect('/kesehatan');

        $kesehatanRecord = Kesehatan::where('ternak_id', $ternak->id)->first();
        $this->assertNotNull($kesehatanRecord);
        $this->assertEquals(50000.0, $kesehatanRecord->biaya);
        $this->assertEquals('Sehat', $kesehatanRecord->status_kondisi);

        $resUpdateMedis = $this->put('/kesehatan/' . $kesehatanRecord->id, [
            'ternak_id' => $ternak->id,
            'tanggal' => now()->format('Y-m-d'),
            'kategori' => 'Vaksinasi & Imunisasi',
            'diagnosa' => 'Vaksinasi berkala PMK dosis 2',
            'obat_tindakan' => 'Aftopor 2ml + Vitamin',
            'status_kondisi' => 'Sehat',
            'biaya' => 60000,
        ]);
        $resUpdateMedis->assertRedirect('/kesehatan');
        $kesehatanRecord->refresh();
        $this->assertEquals('Vaksinasi berkala PMK dosis 2', $kesehatanRecord->diagnosa);
        $this->assertEquals(60000.0, $kesehatanRecord->biaya);

        // Tambah Jadwal Pakan Harian & toggle status
        $resPakan = $this->post('/pakan', [
            'tanggal' => now()->format('Y-m-d'),
            'waktu_pakan' => 'Sore',
            'jam_pemberian' => '16:30',
            'jenis_pakan' => 'Rumput Gajah / Odot',
            'kategori' => 'Hijauan Segar',
            'jumlah_kg' => 20,
            'status_pemberian' => 'Terjadwal',
            'keterangan' => 'Pen A & B',
        ]);
        $resPakan->assertRedirect('/pakan');

        $pakanRecord = Pakan::where('user_id', $peternak->id)->latest('id')->first();
        $this->assertNotNull($pakanRecord);
        $this->assertEquals('Sore', $pakanRecord->waktu_pakan);
        $this->assertEquals('Terjadwal', $pakanRecord->status_pemberian);

        $this->patch("/pakan/{$pakanRecord->id}/status")->assertRedirect('/pakan');
        $pakanRecord->refresh();
        $this->assertEquals('Sudah Diberikan', $pakanRecord->status_pemberian);

        // Catat Penjualan
        $resJual = $this->post('/jual', [
            'ternak_id' => $ternak->id,
            'tanggal_jual' => now()->format('Y-m-d'),
            'nama_pembeli' => 'H. Sulaiman',
            'no_hp_pembeli' => '081299998888',
            'kategori_jual' => 'Qurban',
            'harga_jual' => 4000000,
            'biaya_operasional' => 150000,
            'status_pembayaran' => 'Lunas',
        ]);
        $resJual->assertRedirect('/jual');

        $penjualanRecord = Penjualan::where('ternak_id', $ternak->id)->first();
        $this->assertNotNull($penjualanRecord);
        $this->assertEquals('H. Sulaiman', $penjualanRecord->nama_pembeli);
        $this->assertEquals(4000000.0, $penjualanRecord->harga_jual);

        // Pastikan data sensitif terenkripsi di tabel database (tidak tersimpan plaintext)
        $rawPenjualan = DB::table('penjualans')->where('id', $penjualanRecord->id)->first();
        $this->assertNotEquals('H. Sulaiman', $rawPenjualan->nama_pembeli);
        $this->assertNotEquals('081299998888', $rawPenjualan->no_hp_pembeli);
        $this->assertNotEquals('4000000', (string) $rawPenjualan->harga_jual);

        $rawKesehatan = DB::table('kesehatans')->where('id', $kesehatanRecord->id)->first();
        $this->assertNotEquals('Vaksinasi berkala PMK dosis 2', $rawKesehatan->diagnosa);
        $this->assertNotEquals('60000', (string) $rawKesehatan->biaya);

        // Pastikan status ternak otomatis jadi Terjual
        $this->assertDatabaseHas('ternaks', [
            'id' => $ternak->id,
            'status' => 'Terjual',
        ]);
    }

    /**
     * Test isolasi data antar peternak & enkripsi database saat istirahat.
     */
    public function test_peternak_data_is_isolated_between_farmers_and_encrypted_at_rest(): void
    {
        $peternak1 = User::where('email', 'peternak@kambingku.id')->first();
        $peternak2 = User::where('email', 'ahmad@barokahfarm.com')->first();
        $this->assertNotNull($peternak1);
        $this->assertNotNull($peternak2);

        $ternak1 = Ternak::create([
            'user_id' => $peternak1->id,
            'kode_ternak' => 'KB-PRIV-991',
            'nama' => 'Kambing Rahasia',
            'jenis_ras' => 'Peranakan Etawa (PE)',
            'jenis_kelamin' => 'Jantan',
            'umur_bulan' => 15,
            'bobot_kg' => 44.0,
            'kandang_pen' => 'Pen Rahasia',
            'status' => 'Sehat',
            'catatan' => 'Catatan sangat rahasia',
        ]);
        $rawTernak = DB::table('ternaks')->where('id', $ternak1->id)->first();
        $this->assertNotEquals('Kambing Rahasia', $rawTernak->nama);
        $this->assertNotEquals('Pen Rahasia', $rawTernak->kandang_pen);
        $this->assertNotEquals('Catatan sangat rahasia', $rawTernak->catatan);

        $kesehatan1 = Kesehatan::where('user_id', $peternak1->id)->first();
        $pakan1 = Pakan::where('user_id', $peternak1->id)->first();
        $penjualan1 = Penjualan::where('user_id', $peternak1->id)->first();

        $this->actingAs($peternak2);

        // Peternak 2 tidak bisa melihat data Peternak 1 di halamannya
        $this->get('/ternak')->assertDontSee($ternak1->kode_ternak);
        $this->get('/kesehatan')->assertDontSee($kesehatan1->diagnosa);
        $this->get('/pakan')->assertDontSee($pakan1->jenis_pakan);
        $this->get('/jual')->assertDontSee($penjualan1->nama_pembeli);

        // Peternak 2 ditolak (403) jika mencoba mengubah atau menghapus data Peternak 1
        $this->put("/ternak/{$ternak1->id}", [
            'kode_ternak' => $ternak1->kode_ternak,
            'jenis_kelamin' => 'Jantan',
            'umur_bulan' => 12,
            'status' => 'Sehat',
        ])->assertStatus(403);
        $this->delete("/ternak/{$ternak1->id}")->assertStatus(403);
        $this->delete("/kesehatan/{$kesehatan1->id}")->assertStatus(403);
        $this->patch("/pakan/{$pakan1->id}/status")->assertStatus(403);
        $this->delete("/pakan/{$pakan1->id}")->assertStatus(403);
        $this->patch("/jual/{$penjualan1->id}/status", ['status_pembayaran' => 'Lunas'])->assertStatus(403);
        $this->delete("/jual/{$penjualan1->id}")->assertStatus(403);

        // Peternak 2 tidak boleh menautkan kesehatan atau penjualan ke ternak milik Peternak 1
        $this->post('/kesehatan', [
            'ternak_id' => $ternak1->id,
            'tanggal' => now()->format('Y-m-d'),
            'kategori' => 'Pengobatan',
            'diagnosa' => 'Percobaan akses lintas akun',
            'status_kondisi' => 'Sehat',
        ])->assertSessionHasErrors(['ternak_id']);

        $this->post('/jual', [
            'ternak_id' => $ternak1->id,
            'tanggal_jual' => now()->format('Y-m-d'),
            'nama_pembeli' => 'Pembeli Gelap',
            'kategori_jual' => 'Qurban',
            'harga_jual' => 3000000,
            'status_pembayaran' => 'Lunas',
        ])->assertSessionHasErrors(['ternak_id']);
    }

    /**
     * Test Admin dapat toggle status aktif akun peternak.
     */
    public function test_admin_can_toggle_peternak_status(): void
    {
        $admin = User::where('role', 'admin')->first();
        $peternak = User::where('role', 'peternak')->first();

        $this->actingAs($admin);
        $this->assertEquals('aktif', $peternak->status_akun);

        $res = $this->patch("/admin/peternak/{$peternak->id}/toggle");
        $res->assertSessionHas('success');

        $peternak->refresh();
        $this->assertEquals('nonaktif', $peternak->status_akun);
    }

    /**
     * Test Peternak dapat membuat data kambing dengan ras & berat opsional serta tanpa kandang.
     */
    public function test_peternak_can_create_ternak_with_optional_fields(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->actingAs($peternak);

        $res = $this->post('/ternak', [
            'kode_ternak' => 'KMB-OPT-01',
            'jenis_ras' => '',
            'jenis_kelamin' => 'Betina',
            'umur_bulan' => 8,
            'bobot_kg' => '',
            'status' => 'Sehat',
        ]);

        $res->assertRedirect('/ternak');
        $this->assertDatabaseHas('ternaks', [
            'kode_ternak' => 'KMB-OPT-01',
            'user_id' => $peternak->id,
            'jenis_ras' => null,
            'bobot_kg' => null,
        ]);
    }

    /**
     * Test pengguna dapat mengupdate profil akunnya.
     */
    public function test_user_can_update_profile(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->actingAs($peternak);

        $res = $this->put('/profil', [
            'name' => 'Budi Santoso Updated',
            'email' => $peternak->email,
            'nama_peternakan' => 'Berkah Mandiri Farm Jaya',
            'no_hp' => '081298765432',
            'alamat' => 'Sleman, DIY',
        ]);

        $res->assertSessionHas('success');
        $peternak->refresh();
        $this->assertEquals('Budi Santoso Updated', $peternak->name);
        $this->assertEquals('Berkah Mandiri Farm Jaya', $peternak->nama_peternakan);
    }
}
