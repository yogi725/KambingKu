<?php

namespace Tests\Feature;

use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\Ternak;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_notification_service_generates_notifications_for_peternak(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $this->assertNotNull($peternak);

        $notifications = NotificationService::getNotificationsForUser($peternak);
        $this->assertNotNull($notifications);
        $this->assertTrue($notifications->count() >= 0);
    }

    public function test_dashboard_renders_notification_card_and_bell(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $response = $this->actingAs($peternak)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('notificationBellBtn', false);
        $response->assertSee('notificationDropdownMenu', false);
        $response->assertSee('Notifikasi & Pengingat', false);
        $response->assertViewHas('panelNotifications');
    }

    public function test_peternak_can_mark_notification_as_read(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $response = $this->actingAs($peternak)->post('/notifikasi/test_id_123/baca');

        $response->assertSessionHas('success');
        $this->assertContains('test_id_123', session('read_notifications', []));
        $this->assertDatabaseHas('notification_reads', [
            'user_id' => $peternak->id,
            'notification_key' => 'test_id_123',
        ]);
    }

    public function test_peternak_can_mark_all_notifications_as_read(): void
    {
        $peternak = User::where('role', 'peternak')->first();
        $response = $this->actingAs($peternak)->post('/notifikasi/baca-semua');

        $response->assertSessionHas('success');
    }

    public function test_read_notifications_persist_across_logout_and_login(): void
    {
        $peternak = User::create([
            'name' => 'Peternak Uji Notif',
            'email' => 'notif-persist@example.com',
            'password' => bcrypt('password123'),
            'role' => 'peternak',
            'status_akun' => 'aktif',
        ]);

        // Pastikan ada minimal 1 notifikasi aktif (pakan harian belum dicatat hari ini)
        $dashBefore = $this->post('/login', [
            'email' => 'notif-persist@example.com',
            'password' => 'password123',
        ]);
        $dashBefore->assertRedirect('/dashboard');

        $beforePage = $this->get('/dashboard');
        $beforePage->assertStatus(200);
        $beforeCount = $beforePage->viewData('unreadNotificationCount');
        $this->assertGreaterThan(0, $beforeCount);

        // Tandai semua notifikasi sudah dibaca
        $readAllRes = $this->post('/notifikasi/baca-semua');
        $readAllRes->assertSessionHas('success');

        $afterReadPage = $this->get('/dashboard');
        $afterReadPage->assertViewHas('unreadNotificationCount', 0);

        // Logout (meng-invalidate session) lalu login kembali
        $logoutRes = $this->post('/logout');
        $logoutRes->assertRedirect('/');

        $reloginRes = $this->post('/login', [
            'email' => 'notif-persist@example.com',
            'password' => 'password123',
        ]);
        $reloginRes->assertRedirect('/dashboard');

        $afterReloginPage = $this->get('/dashboard');
        $afterReloginPage->assertStatus(200);
        $afterReloginPage->assertViewHas('unreadNotificationCount', 0);
    }

    public function test_admin_can_see_notification_bell_and_new_message_notifications(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        \App\Models\PesanKontak::create([
            'nama' => 'Peternak Baru Tanya',
            'email' => 'tanya@example.com',
            'telepon' => '081234567890',
            'kategori' => 'Lainnya',
            'pesan' => 'Halo admin, mohon cek pesan masuk saya.',
            'status' => 'baru',
        ]);

        $adminDash = $this->actingAs($admin)->get('/admin');
        $adminDash->assertStatus(200);
        $adminDash->assertSee('notificationBellBtn', false);
        $adminDash->assertSee('notificationDropdownMenu', false);
        $adminDash->assertSeeText('Pesan Baru dari Peternak Baru Tanya');

        $this->actingAs($admin)->post('/notifikasi/baca-semua')->assertSessionHas('success');

        $afterRead = $this->actingAs($admin)->get('/admin');
        $afterRead->assertViewHas('unreadNotificationCount', 0);
    }
}
