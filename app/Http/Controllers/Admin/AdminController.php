<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BalasanPesanKontakMail;
use App\Models\PesanKontak;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalPeternak = User::where('role', 'peternak')->count();
        $peternakAktif = User::where('role', 'peternak')->where('status_akun', 'aktif')->count();
        $peternakNonaktif = User::where('role', 'peternak')->where('status_akun', 'nonaktif')->count();

        $totalPesanMasuk = PesanKontak::count();
        $pesanBaruCount = PesanKontak::where('status', 'baru')->count();

        $peternakTerbaru = User::where('role', 'peternak')
            ->latest()
            ->take(5)
            ->get();

        $pesanTerbaru = PesanKontak::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPeternak',
            'peternakAktif',
            'peternakNonaktif',
            'totalPesanMasuk',
            'pesanBaruCount',
            'peternakTerbaru',
            'pesanTerbaru'
        ));
    }

    public function peternak(Request $request): View
    {
        $totalPeternak = User::where('role', 'peternak')->count();
        $peternakAktif = User::where('role', 'peternak')->where('status_akun', 'aktif')->count();
        $peternakNonaktif = User::where('role', 'peternak')->where('status_akun', 'nonaktif')->count();

        $query = User::where('role', 'peternak');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nama_peternakan', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_akun', $request->input('status'));
        }

        $peternaks = $query->latest()->paginate(10)->withQueryString();

        return view('admin.peternak', compact(
            'peternaks',
            'totalPeternak',
            'peternakAktif',
            'peternakNonaktif'
        ));
    }

    public function toggleStatusPeternak(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->withErrors(['error' => 'Status akun administrator tidak dapat diubah.']);
        }

        $newStatus = $user->status_akun === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status_akun' => $newStatus]);

        return back()->with('success', "Status akun peternak {$user->name} berhasil diubah menjadi {$newStatus}.");
    }

    public function pesanKontak(Request $request): View
    {
        $totalPesan = PesanKontak::count();
        $pesanBaru = PesanKontak::where('status', 'baru')->count();
        $pesanDibaca = PesanKontak::whereIn('status', ['dibaca', 'dibalas'])->count();
        $pesanDibalas = PesanKontak::where('status', 'dibalas')->count();

        $query = PesanKontak::with('adminPenjawab');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('pesan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'dibaca') {
                $query->whereIn('status', ['dibaca', 'dibalas']);
            } else {
                $query->where('status', $status);
            }
        }

        $pesans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pesan-kontak', compact(
            'pesans',
            'totalPesan',
            'pesanBaru',
            'pesanDibaca',
            'pesanDibalas'
        ));
    }

    public function tandaiDibacaPesan(Request $request, PesanKontak $pesanKontak): RedirectResponse|JsonResponse
    {
        if ($pesanKontak->status === 'baru') {
            $pesanKontak->update(['status' => 'dibaca']);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $pesanKontak->status,
                'pesanBaru' => PesanKontak::where('status', 'baru')->count(),
                'pesanDibaca' => PesanKontak::whereIn('status', ['dibaca', 'dibalas'])->count(),
            ]);
        }

        return back()->with('success', "Pesan dari {$pesanKontak->nama} telah ditandai sudah dibaca.");
    }

    public function balasPesanKontak(Request $request, PesanKontak $pesanKontak): RedirectResponse
    {
        $validated = $request->validate([
            'balasan' => ['required', 'string', 'min:3'],
        ], [
            'balasan.required' => 'Isi balasan wajib diisi.',
            'balasan.min' => 'Balasan minimal terdiri dari 3 karakter.',
        ]);

        $pesanKontak->update([
            'balasan' => $validated['balasan'],
            'status' => 'dibalas',
            'dibalas_oleh' => Auth::id(),
            'dibalas_at' => now(),
        ]);

        $mailSent = true;
        $recipientEmail = trim((string) $pesanKontak->email);
        try {
            Mail::to($recipientEmail)->send(new BalasanPesanKontakMail($pesanKontak));
        } catch (\Throwable $e) {
            $mailSent = false;
            Log::warning('Gagal mengirim email balasan pesan kontak: ' . $e->getMessage());
        }

        if (! $mailSent) {
            return back()->with('success', "Balasan untuk {$pesanKontak->nama} telah disimpan di sistem, namun email gagal dikirim (periksa konfigurasi SMTP).");
        }

        return back()->with('success', "Balasan untuk {$pesanKontak->nama} berhasil disimpan dan dikirim ke email {$pesanKontak->email}.");
    }

    public function hapusPesanKontak(PesanKontak $pesanKontak): RedirectResponse
    {
        $nama = $pesanKontak->nama;
        $pesanKontak->delete();

        return back()->with('success', "Pesan kontak dari {$nama} berhasil dihapus.");
    }
}
