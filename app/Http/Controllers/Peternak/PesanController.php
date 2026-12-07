<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\NotificationRead;
use App\Models\PesanKontak;
use App\Models\User;
use App\Services\PesanKontakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PesanController extends Controller
{
    /**
     * Display the Kirim Pesan ke Tim Kami form.
     */
    public function index(): View
    {
        $user = Auth::user();

        return view('peternak.kirim-pesan', compact('user'));
    }

    /**
     * Store a new message from the peternak panel and notify admins.
     */
    public function store(Request $request): RedirectResponse
    {
        $pesanKontak = PesanKontakService::storeFromRequest($request);

        return redirect()
            ->route('pesan.index')
            ->with('success', 'Terima kasih, ' . e($pesanKontak->nama) . '! Pesan Anda telah tersimpan dan diteruskan ke tim KambingKu. Kami akan segera membalas via email atau menu Inbox.');
    }

    /**
     * Display the farmer's sent message history and incoming admin replies.
     */
    public function inbox(): View
    {
        $user = Auth::user();
        $riwayatPesan = collect();

        if ($user instanceof User && ! empty($user->email)) {
            $riwayatPesan = PesanKontak::whereRaw('LOWER(email) = ?', [Str::lower($user->email)])
                ->latest()
                ->get();

            $replyKeys = $riwayatPesan
                ->filter(static fn (PesanKontak $item): bool => $item->status === 'dibalas' && ! empty($item->balasan))
                ->map(static fn (PesanKontak $item): string => 'balasan_kontak_' . $item->id . '_' . ($item->dibalas_at?->timestamp ?? 0))
                ->all();

            NotificationRead::markKeysAsRead($user, $replyKeys);
        }

        return view('peternak.inbox', compact('user', 'riwayatPesan'));
    }
}
