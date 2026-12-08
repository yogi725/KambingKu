<?php

namespace App\Providers;

use App\Mail\Transport\BrevoTransport;
use App\Models\NotificationRead;
use App\Models\PesanKontak;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Mail::extend('brevo', function (array $config = []): BrevoTransport {
            return new BrevoTransport(
                apiKey: (string) ($config['key'] ?? config('mail.mailers.brevo.key', '')),
                endpoint: (string) ($config['endpoint'] ?? 'https://api.brevo.com/v3/smtp/email'),
            );
        });

        View::composer(['layouts.panel', 'peternak.*'], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $userId = $user->id;
                $request = request();
                $notificationsAttrKey = 'panel_notifications_' . $userId;
                $unreadAttrKey = 'unread_notification_count_' . $userId;

                if (! $request->attributes->has($notificationsAttrKey)) {
                    $notifications = NotificationService::getNotificationsForUser($user);
                    $sessionReadIds = session()->get('read_notifications', []);

                    try {
                        $dbReadIds = NotificationRead::where('user_id', $userId)
                            ->pluck('notification_key')
                            ->all();
                    } catch (\Throwable) {
                        $dbReadIds = [];
                    }

                    $readIds = array_values(array_unique(array_merge($sessionReadIds, $dbReadIds)));

                    $notifications = $notifications->map(function ($item) use ($readIds) {
                        $item['is_read'] = in_array($item['id'], $readIds, true);
                        return $item;
                    });

                    $request->attributes->set($notificationsAttrKey, $notifications);
                    $request->attributes->set($unreadAttrKey, $notifications->where('is_read', false)->count());
                }

                $panelNotifications = $request->attributes->get($notificationsAttrKey);
                $unreadInboxCount = $panelNotifications
                    ? $panelNotifications
                        ->filter(static fn (array $item): bool => str_starts_with((string) ($item['id'] ?? ''), 'balasan_kontak_') && ! ($item['is_read'] ?? false))
                        ->count()
                    : 0;

                $unreadPesanKontakCount = 0;
                if ($user->isAdmin()) {
                    try {
                        $unreadPesanKontakCount = PesanKontak::where('status', 'baru')->count();
                    } catch (\Throwable) {
                        $unreadPesanKontakCount = 0;
                    }
                }

                $view->with([
                    'panelNotifications' => $panelNotifications,
                    'unreadNotificationCount' => $request->attributes->get($unreadAttrKey),
                    'unreadPesanKontakCount' => $unreadPesanKontakCount,
                    'unreadInboxCount' => $unreadInboxCount,
                ]);
            }
        });
    }
}
