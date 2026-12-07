<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Peternak\Concerns\PaginatesFilteredCollection;
use App\Models\JadwalVaksin;
use App\Models\Kesehatan;
use App\Models\Ternak;
use App\Services\VaccinationReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KesehatanController extends Controller
{
    use PaginatesFilteredCollection;

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $query = Kesehatan::where('user_id', $userId)->with('ternak');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status_kondisi', $request->input('status'));
        }

        if ($request->filled('search')) {
            $needle = mb_strtolower(trim($request->input('search')));
            $filtered = $query->latest('tanggal')->get()->filter(function (Kesehatan $k) use ($needle): bool {
                return str_contains(mb_strtolower((string) $k->diagnosa), $needle)
                    || str_contains(mb_strtolower((string) $k->obat_tindakan), $needle)
                    || str_contains(mb_strtolower((string) $k->catatan), $needle)
                    || str_contains(mb_strtolower((string) ($k->ternak?->kode_ternak ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($k->ternak?->jenis_ras ?? '')), $needle);
            })->values();

            $kesehatans = $this->paginateCollection($filtered, 10, $request);
        } else {
            $kesehatans = $query->latest('tanggal')->paginate(10)->withQueryString();
        }

        $daftarTernak = Ternak::where('user_id', $userId)->orderBy('kode_ternak')->get();

        $allKesehatan = Kesehatan::where('user_id', $userId)->get();
        $totalBiayaMedis = $allKesehatan->sum('biaya');
        $totalCatatanMedis = $allKesehatan->count();
        $ternakIsolasi = Ternak::where('user_id', $userId)->whereIn('status', ['Sakit', 'Karantina'])->count();

        $jadwalVaksins = JadwalVaksin::where('user_id', $userId)
            ->with('ternak')
            ->orderByRaw("CASE WHEN status = 'Terjadwal' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_jadwal')
            ->orderBy('waktu_jadwal')
            ->get();
        $jadwalVaksinAktifCount = $jadwalVaksins->where('status', 'Terjadwal')->count();

        return view('peternak.kesehatan', compact(
            'kesehatans',
            'daftarTernak',
            'totalBiayaMedis',
            'totalCatatanMedis',
            'ternakIsolasi',
            'jadwalVaksins',
            'jadwalVaksinAktifCount'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ternak_id' => ['required', Rule::exists('ternaks', 'id')->where('user_id', Auth::id())],
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string'],
            'diagnosa' => ['required', 'string', 'max:255'],
            'obat_tindakan' => ['nullable', 'string', 'max:255'],
            'status_kondisi' => ['required', 'in:Sehat,Dalam Perawatan,Karantina'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['biaya'] = $validated['biaya'] ?? 0;

        $record = Kesehatan::create($validated);

        // Update status kambing terkait secara otomatis
        $ternak = Ternak::find($validated['ternak_id']);
        if ($ternak && $ternak->user_id === Auth::id()) {
            if ($validated['status_kondisi'] === 'Karantina') {
                $ternak->update(['status' => 'Karantina']);
            } elseif ($validated['status_kondisi'] === 'Dalam Perawatan') {
                $ternak->update(['status' => 'Sakit']);
            } elseif ($validated['status_kondisi'] === 'Sehat' && in_array($ternak->status, ['Sakit', 'Karantina'])) {
                $ternak->update(['status' => 'Sehat']);
            }
        }

        return redirect()->route('kesehatan.index')
            ->with('success', 'Catatan medis ternak berhasil ditambahkan!');
    }

    public function update(Request $request, Kesehatan $kesehatan): RedirectResponse
    {
        if ($kesehatan->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'ternak_id' => ['required', Rule::exists('ternaks', 'id')->where('user_id', Auth::id())],
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string'],
            'diagnosa' => ['required', 'string', 'max:255'],
            'obat_tindakan' => ['nullable', 'string', 'max:255'],
            'status_kondisi' => ['required', 'in:Sehat,Dalam Perawatan,Karantina'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['biaya'] = $validated['biaya'] ?? 0;

        $kesehatan->update($validated);

        // Update status kambing terkait secara otomatis
        $ternak = Ternak::find($validated['ternak_id']);
        if ($ternak && $ternak->user_id === Auth::id()) {
            if ($validated['status_kondisi'] === 'Karantina') {
                $ternak->update(['status' => 'Karantina']);
            } elseif ($validated['status_kondisi'] === 'Dalam Perawatan') {
                $ternak->update(['status' => 'Sakit']);
            } elseif ($validated['status_kondisi'] === 'Sehat' && in_array($ternak->status, ['Sakit', 'Karantina'])) {
                $ternak->update(['status' => 'Sehat']);
            }
        }

        return redirect()->route('kesehatan.index')
            ->with('success', 'Catatan medis ternak berhasil diperbarui!');
    }

    public function destroy(Kesehatan $kesehatan): RedirectResponse
    {
        if ($kesehatan->user_id !== Auth::id()) {
            abort(403);
        }

        $kesehatan->delete();

        return redirect()->route('kesehatan.index')
            ->with('success', 'Catatan kesehatan berhasil dihapus.');
    }

    public function storeJadwalVaksin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ternak_id' => ['nullable', Rule::exists('ternaks', 'id')->where('user_id', Auth::id())],
            'nama_vaksin' => ['required', 'string', 'max:150'],
            'tanggal_jadwal' => ['required', 'date'],
            'waktu_jadwal' => ['nullable', 'string', 'max:10'],
            'dosis_catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_vaksin.required' => 'Nama vaksin wajib diisi.',
            'tanggal_jadwal.required' => 'Tanggal jadwal vaksin wajib diisi.',
        ]);

        $jadwal = JadwalVaksin::create([
            'user_id' => Auth::id(),
            'ternak_id' => $validated['ternak_id'] ?? null,
            'nama_vaksin' => $validated['nama_vaksin'],
            'tanggal_jadwal' => $validated['tanggal_jadwal'],
            'waktu_jadwal' => $validated['waktu_jadwal'] ?: '08:00',
            'dosis_catatan' => $validated['dosis_catatan'] ?? null,
            'status' => 'Terjadwal',
        ]);

        // Jika jadwal tepat besok (H-1), langsung kirim pengingat email + notifikasi aplikasi
        $sentNow = VaccinationReminderService::sendDueReminders(Auth::id());

        $msg = 'Jadwal vaksinasi "' . $jadwal->nama_vaksin . '" berhasil ditambahkan!';
        if ($sentNow > 0) {
            $msg .= ' Karena jadwal jatuh besok (H-1), pengingat telah dikirim ke email Anda dan muncul di notifikasi aplikasi.';
        }

        return redirect(route('kesehatan.index') . '#jadwal-vaksin')->with('success', $msg);
    }

    public function updateJadwalVaksin(Request $request, JadwalVaksin $jadwalVaksin): RedirectResponse
    {
        if ($jadwalVaksin->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'ternak_id' => ['nullable', Rule::exists('ternaks', 'id')->where('user_id', Auth::id())],
            'nama_vaksin' => ['required', 'string', 'max:150'],
            'tanggal_jadwal' => ['required', 'date'],
            'waktu_jadwal' => ['nullable', 'string', 'max:10'],
            'dosis_catatan' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'in:Terjadwal,Selesai,Dibatalkan'],
        ]);

        $tanggalBerubah = $jadwalVaksin->tanggal_jadwal?->toDateString() !== $validated['tanggal_jadwal'];

        $jadwalVaksin->update([
            'ternak_id' => $validated['ternak_id'] ?? null,
            'nama_vaksin' => $validated['nama_vaksin'],
            'tanggal_jadwal' => $validated['tanggal_jadwal'],
            'waktu_jadwal' => $validated['waktu_jadwal'] ?: '08:00',
            'dosis_catatan' => $validated['dosis_catatan'] ?? null,
            'status' => $validated['status'] ?? $jadwalVaksin->status,
            'notifikasi_h1_terkirim_at' => $tanggalBerubah ? null : $jadwalVaksin->notifikasi_h1_terkirim_at,
        ]);

        VaccinationReminderService::sendDueReminders(Auth::id());

        return redirect(route('kesehatan.index') . '#jadwal-vaksin')
            ->with('success', 'Jadwal vaksinasi berhasil diperbarui!');
    }

    public function selesaikanJadwalVaksin(JadwalVaksin $jadwalVaksin): RedirectResponse
    {
        if ($jadwalVaksin->user_id !== Auth::id()) {
            abort(403);
        }

        $jadwalVaksin->update(['status' => 'Selesai']);

        // Otomatis catat riwayat ke Catatan Kesehatan jika jadwal tertaut ke kambing tertentu
        if ($jadwalVaksin->ternak_id) {
            $ternak = Ternak::where('id', $jadwalVaksin->ternak_id)
                ->where('user_id', Auth::id())
                ->first();

            if ($ternak) {
                Kesehatan::create([
                    'user_id' => Auth::id(),
                    'ternak_id' => $ternak->id,
                    'tanggal' => now()->toDateString(),
                    'kategori' => 'Vaksinasi & Imunisasi',
                    'diagnosa' => $jadwalVaksin->nama_vaksin,
                    'obat_tindakan' => $jadwalVaksin->dosis_catatan ?: $jadwalVaksin->nama_vaksin,
                    'status_kondisi' => 'Sehat',
                    'biaya' => 0,
                    'catatan' => 'Dicatat otomatis dari penyelesaian jadwal vaksin.',
                ]);
            }
        }

        return redirect(route('kesehatan.index') . '#jadwal-vaksin')
            ->with('success', 'Jadwal vaksin "' . $jadwalVaksin->nama_vaksin . '" ditandai Selesai!');
    }

    public function destroyJadwalVaksin(JadwalVaksin $jadwalVaksin): RedirectResponse
    {
        if ($jadwalVaksin->user_id !== Auth::id()) {
            abort(403);
        }

        $jadwalVaksin->delete();

        return redirect(route('kesehatan.index') . '#jadwal-vaksin')
            ->with('success', 'Jadwal vaksinasi berhasil dihapus.');
    }
}
