<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Peternak\Concerns\PaginatesFilteredCollection;
use App\Models\Pakan;
use App\Models\Ternak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PakanController extends Controller
{
    use PaginatesFilteredCollection;

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $query = Pakan::where('user_id', $userId)
            ->where('tipe_transaksi', 'Pemberian Pakan Harian');

        if ($request->filled('waktu')) {
            $query->where('waktu_pakan', $request->input('waktu'));
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status_pemberian', $request->input('status'));
        }

        if ($request->filled('search')) {
            $needle = mb_strtolower(trim($request->input('search')));
            $filtered = $query->orderByDesc('tanggal')->orderBy('jam_pemberian')->get()->filter(function (Pakan $pk) use ($needle): bool {
                return str_contains(mb_strtolower((string) $pk->jenis_pakan), $needle)
                    || str_contains(mb_strtolower((string) $pk->keterangan), $needle);
            })->values();

            $pakans = $this->paginateCollection($filtered, 10, $request);
        } else {
            $pakans = $query->orderByDesc('tanggal')->orderBy('jam_pemberian')->paginate(10)->withQueryString();
        }

        // Kalkulasi rekomendasi ransum harian kandang ini
        $totalTernak = Ternak::where('user_id', $userId)->where('status', '!=', 'Terjual')->count();
        $totalBobot = Ternak::where('user_id', $userId)->where('status', '!=', 'Terjual')->sum('bobot_kg');
        $rekomendasiHijauan = $totalBobot * 0.10; // 10% bobot badan
        $rekomendasiKonsentrat = $totalBobot * 0.015; // 1.5% bobot badan

        return view('peternak.pakan', compact(
            'pakans',
            'totalTernak',
            'totalBobot',
            'rekomendasiHijauan',
            'rekomendasiKonsentrat'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'waktu_pakan' => ['nullable', 'in:Pagi,Siang,Sore,Malam'],
            'jam_pemberian' => ['nullable', 'string', 'max:10'],
            'jenis_pakan' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:Hijauan Segar,Konsentrat,Fermentasi / Silase,Suplemen & Mineral'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.1'],
            'tipe_transaksi' => ['nullable', 'in:Pemberian Pakan Harian,Stok Masuk / Pembelian,Penyesuaian Stok'],
            'status_pemberian' => ['nullable', 'in:Terjadwal,Sudah Diberikan'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['waktu_pakan'] = $validated['waktu_pakan'] ?? 'Pagi';
        $validated['jam_pemberian'] = $validated['jam_pemberian'] ?: '07:00';
        $validated['tipe_transaksi'] = $validated['tipe_transaksi'] ?? 'Pemberian Pakan Harian';
        $validated['status_pemberian'] = $validated['status_pemberian'] ?? 'Terjadwal';
        $validated['biaya'] = $validated['biaya'] ?? 0;

        Pakan::create($validated);

        return redirect()->route('pakan.index')
            ->with('success', 'Jadwal pemberian pakan berhasil disimpan!');
    }

    public function update(Request $request, Pakan $pakan): RedirectResponse
    {
        if ($pakan->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'waktu_pakan' => ['nullable', 'in:Pagi,Siang,Sore,Malam'],
            'jam_pemberian' => ['nullable', 'string', 'max:10'],
            'jenis_pakan' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:Hijauan Segar,Konsentrat,Fermentasi / Silase,Suplemen & Mineral'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.1'],
            'tipe_transaksi' => ['nullable', 'in:Pemberian Pakan Harian,Stok Masuk / Pembelian,Penyesuaian Stok'],
            'status_pemberian' => ['nullable', 'in:Terjadwal,Sudah Diberikan'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['waktu_pakan'] = $validated['waktu_pakan'] ?? $pakan->waktu_pakan ?? 'Pagi';
        $validated['jam_pemberian'] = $validated['jam_pemberian'] ?: $pakan->jam_pemberian ?: '07:00';
        $validated['tipe_transaksi'] = $validated['tipe_transaksi'] ?? $pakan->tipe_transaksi ?? 'Pemberian Pakan Harian';
        $validated['status_pemberian'] = $validated['status_pemberian'] ?? $pakan->status_pemberian ?? 'Terjadwal';
        $validated['biaya'] = $validated['biaya'] ?? 0;

        $pakan->update($validated);

        return redirect()->route('pakan.index')
            ->with('success', 'Jadwal pemberian pakan berhasil diperbarui!');
    }

    public function toggleStatus(Pakan $pakan): RedirectResponse
    {
        if ($pakan->user_id !== Auth::id()) {
            abort(403);
        }

        $newStatus = $pakan->status_pemberian === 'Sudah Diberikan' ? 'Terjadwal' : 'Sudah Diberikan';
        $pakan->update(['status_pemberian' => $newStatus]);

        return redirect()->route('pakan.index')
            ->with('success', "Status pemberian pakan {$pakan->jenis_pakan} diubah menjadi {$newStatus}.");
    }

    public function destroy(Pakan $pakan): RedirectResponse
    {
        if ($pakan->user_id !== Auth::id()) {
            abort(403);
        }

        $pakan->delete();

        return redirect()->route('pakan.index')
            ->with('success', 'Jadwal pemberian pakan berhasil dihapus.');
    }
}
