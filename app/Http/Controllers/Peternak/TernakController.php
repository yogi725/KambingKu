<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Peternak\Concerns\PaginatesFilteredCollection;
use App\Models\Ternak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TernakController extends Controller
{
    use PaginatesFilteredCollection;

    public function index(Request $request): View
    {
        $userId = Auth::id();
        $query = Ternak::where('user_id', $userId);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('ras')) {
            $query->where('jenis_ras', $request->input('ras'));
        }

        if ($request->filled('search')) {
            $needle = mb_strtolower(trim($request->input('search')));
            $filtered = $query->latest()->get()->filter(function (Ternak $t) use ($needle): bool {
                return str_contains(mb_strtolower((string) $t->kode_ternak), $needle)
                    || str_contains(mb_strtolower((string) $t->kandang_pen), $needle)
                    || str_contains(mb_strtolower((string) $t->nama), $needle);
            })->values();

            $ternaks = $this->paginateCollection($filtered, 10, $request);
        } else {
            $ternaks = $query->latest()->paginate(10)->withQueryString();
        }

        $rasOptions = [
            'Peranakan Etawa (PE)',
            'Kambing Boer',
            'Kambing Kacang',
            'Kambing Saanen',
            'Jawa Randu',
            'Kambing Gembrong',
            'Kambing Marica',
        ];

        $suggestedKode = Ternak::generateUniqueKode();

        return view('peternak.ternak', compact('ternaks', 'rasOptions', 'suggestedKode'));
    }

    public function generateKode(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'kode_ternak' => Ternak::generateUniqueKode(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Jika tidak diisi atau kosong, generate kode unik acak secara otomatis
        if (! $request->filled('kode_ternak')) {
            $request->merge(['kode_ternak' => Ternak::generateUniqueKode()]);
        }

        $validated = $request->validate([
            'kode_ternak' => ['required', 'string', 'max:50', Rule::unique('ternaks', 'kode_ternak')->where('user_id', Auth::id())],
            'nama' => ['nullable', 'string', 'max:100'],
            'jenis_ras' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Jantan,Betina'],
            'umur_bulan' => ['required', 'integer', 'min:0'],
            'bobot_kg' => ['nullable', 'numeric', 'min:0'],
            'kandang_pen' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Sehat,Sakit,Bunting,Karantina,Terjual'],
            'catatan' => ['nullable', 'string'],
        ], [
            'kode_ternak.required' => 'Kode ternak wajib diisi.',
            'kode_ternak.unique' => 'Kode ternak :input sudah terdaftar pada kambing lain. Silakan gunakan kode unik yang disediakan.',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['kandang_pen'] = $validated['kandang_pen'] ?? 'Pen A-1';

        Ternak::create($validated);

        return redirect()->route('ternak.index')
            ->with('success', 'Data kambing ' . $validated['kode_ternak'] . ' berhasil ditambahkan!');
    }

    public function update(Request $request, Ternak $ternak): RedirectResponse
    {
        if ($ternak->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'kode_ternak' => ['required', 'string', 'max:50', Rule::unique('ternaks', 'kode_ternak')->where('user_id', Auth::id())->ignore($ternak->id)],
            'nama' => ['nullable', 'string', 'max:100'],
            'jenis_ras' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Jantan,Betina'],
            'umur_bulan' => ['required', 'integer', 'min:0'],
            'bobot_kg' => ['nullable', 'numeric', 'min:0'],
            'kandang_pen' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Sehat,Sakit,Bunting,Karantina,Terjual'],
            'catatan' => ['nullable', 'string'],
        ], [
            'kode_ternak.required' => 'Kode ternak wajib diisi.',
            'kode_ternak.unique' => 'Kode ternak :input sudah terdaftar pada kambing lain.',
        ]);

        $ternak->update($validated);

        return redirect()->route('ternak.index')
            ->with('success', 'Data kambing ' . $ternak->kode_ternak . ' berhasil diperbarui!');
    }

    public function destroy(Ternak $ternak): RedirectResponse
    {
        if ($ternak->user_id !== Auth::id()) {
            abort(403);
        }

        $kode = $ternak->kode_ternak;
        $ternak->delete();

        return redirect()->route('ternak.index')
            ->with('success', 'Data kambing ' . $kode . ' berhasil dihapus.');
    }
}
