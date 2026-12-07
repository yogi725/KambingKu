<?php

namespace App\Http\Controllers;

use App\Models\NotificationRead;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mark an individual notification as read.
     */
    public function markAsRead(string $id, Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if ($user instanceof User) {
            NotificationRead::markKeysAsRead($user, [$id]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'id' => $id]);
        }

        return back()->with('success', 'Notifikasi telah ditandai dibaca.');
    }

    /**
     * Mark all active notifications for the current user as read.
     */
    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if ($user instanceof User) {
            $allIds = NotificationService::getNotificationsForUser($user)->pluck('id')->all();
            NotificationRead::markKeysAsRead($user, $allIds);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
