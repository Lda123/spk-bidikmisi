<?php
namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('status', 'all'); // all | active | inactive

        $query = Kriteria::withCount('subKriterias')->orderBy('id');
        if ($filter === 'active')   $query->where('is_active', true);
        if ($filter === 'inactive') $query->where('is_active', false);
        $data = $query->get();

        // Statistik hanya dari kriteria AKTIF (yang ikut perhitungan)
        $aktif = Kriteria::where('is_active', true)->get();

        return view('kriteria.index', [
            'data'           => $data,
            'filter'         => $filter,
            'totalBobot'     => $aktif->sum(fn($k) => $k->bobot ?? 0),
            'bobotValid'     => Kriteria::bobotValid(),
            'adaNull'        => $aktif->contains(fn($k) => $k->bobot === null),
            'jumlahAktif'    => $aktif->count(),
            'jumlahNonaktif' => Kriteria::where('is_active', false)->count(),
        ]);
    }

    public function create()
    {
        return view('kriteria.form', [
            'item'           => new Kriteria(),
            'kodeBerikutnya' => $this->kodeBerikutnya(),
        ]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|in:benefit,cost',
            'satuan'    => 'nullable|string|max:30',
            'bobot'     => 'nullable|numeric|min:0|max:1',
            'is_active' => 'nullable|boolean',
        ]);

        $v['kode']      = $this->kodeBerikutnya();
        $v['is_active'] = $request->boolean('is_active', true);
        $v['bobot']     = $request->filled('bobot') ? (float) $v['bobot'] : null;

        Kriteria::create($v);

        return redirect()->route('kriteria.index')
            ->with('ok', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', ['item' => $kriteria]);
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $v = $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|in:benefit,cost',
            'satuan'    => 'nullable|string|max:30',
            'bobot'     => 'nullable|numeric|min:0|max:1',
            'is_active' => 'nullable|boolean',
        ]);

        $v['is_active'] = $request->boolean('is_active', $kriteria->is_active);
        $v['bobot']     = $request->filled('bobot') ? (float) $v['bobot'] : null;

        $kriteria->update($v);

        return redirect()->route('kriteria.index')
            ->with('ok', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return back()->with('ok', 'Kriteria dihapus.');
    }

    private function kodeBerikutnya(): string
    {
        $nomor = 1;

        foreach (Kriteria::pluck('kode') as $kodeLama) {
            if (preg_match('/^K([0-9]+)$/', $kodeLama, $cocok)) {
                $nomor = max($nomor, ((int) $cocok[1]) + 1);
            }
        }

        do {
            $kode = 'K'.$nomor++;
        } while (Kriteria::where('kode', $kode)->exists());

        return $kode;
    }
}