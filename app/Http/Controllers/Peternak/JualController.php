<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Peternak\Concerns\PaginatesFilteredCollection;
use App\Models\Penjualan;
use App\Models\Ternak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JualController extends Controller
{
    use PaginatesFilteredCollection;

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $query = Penjualan::where('user_id', $userId)->with('ternak');

        if ($request->filled('kategori')) {
            $query->where('kategori_jual', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->input('status'));
        }

        if ($request->filled('search')) {
            $needle = mb_strtolower(trim($request->input('search')));
            $filtered = $query->latest('tanggal_jual')->get()->filter(function (Penjualan $p) use ($needle): bool {
                return str_contains(mb_strtolower((string) $p->kode_transaksi), $needle)
                    || str_contains(mb_strtolower((string) $p->nama_pembeli), $needle)
                    || str_contains(mb_strtolower((string) ($p->ternak?->kode_ternak ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($p->ternak?->jenis_ras ?? '')), $needle);
            })->values();

            $penjualans = $this->paginateCollection($filtered, 10, $request);
        } else {
            $penjualans = $query->latest('tanggal_jual')->paginate(10)->withQueryString();
        }

        // Kambing yang belum terjual (siap dijual)
        $kambingTersedia = Ternak::where('user_id', $userId)
            ->where('status', '!=', 'Terjual')
            ->orderBy('kode_ternak')
            ->get();

        // Total metrik keuangan (dihitung dari atribut terdekripsi milik peternak ini)
        $allPenjualan = Penjualan::where('user_id', $userId)->get();
        $totalOmset = $allPenjualan->sum('harga_jual');
        $totalLabaBersih = $allPenjualan->sum('laba_bersih');
        $totalEkorTerjual = $allPenjualan->count();

        return view('peternak.jual', compact(
            'penjualans',
            'kambingTersedia',
            'totalOmset',
            'totalLabaBersih',
            'totalEkorTerjual'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ternak_id' => ['nullable', Rule::exists('ternaks', 'id')->where('user_id', Auth::id())],
            'tanggal_jual' => ['required', 'date'],
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'no_hp_pembeli' => ['nullable', 'string', 'max:20'],
            'kategori_jual' => ['required', 'in:Qurban,Aqiqah,Bibit Unggul,Pedaging Konsumsi'],
            'bobot_kg' => ['nullable', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'biaya_operasional' => ['nullable', 'numeric', 'min:0'],
            'status_pembayaran' => ['required', 'in:Lunas,DP (Uang Muka),Menunggu Pembayaran'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['kode_transaksi'] = 'TRX-' . now()->format('Ym') . '-' . strtoupper(substr(uniqid(), -4));
        $validated['biaya_operasional'] = $validated['biaya_operasional'] ?? 0;
        $validated['laba_bersih'] = max(0, $validated['harga_jual'] - $validated['biaya_operasional']);

        Penjualan::create($validated);

        // Jika memilih kambing dari kandang, ubah status ternak jadi 'Terjual'
        if (! empty($validated['ternak_id'])) {
            $ternak = Ternak::find($validated['ternak_id']);
            if ($ternak && $ternak->user_id === Auth::id()) {
                $ternak->update(['status' => 'Terjual']);
            }
        }

        return redirect()->route('jual.index')
            ->with('success', 'Transaksi penjualan ' . $validated['kode_transaksi'] . ' berhasil dicatat!');
    }

    public function updateStatus(Request $request, Penjualan $penjualan): RedirectResponse
    {
        if ($penjualan->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status_pembayaran' => ['required', 'in:Lunas,DP (Uang Muka),Menunggu Pembayaran'],
        ]);

        $penjualan->update($validated);

        return redirect()->route('jual.index')
            ->with('success', 'Status pembayaran ' . $penjualan->kode_transaksi . ' berhasil diperbarui!');
    }

    public function destroy(Penjualan $penjualan): RedirectResponse
    {
        if ($penjualan->user_id !== Auth::id()) {
            abort(403);
        }

        $penjualan->delete();

        return redirect()->route('jual.index')
            ->with('success', 'Data penjualan berhasil dihapus.');
    }
}
