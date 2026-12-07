<?php
namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubKriteriaController extends Controller
{
    public function index(Request $request)
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $filterKriteria = $request->integer('kriteria_id');
        $data = SubKriteria::with('kriteria')
            ->when($filterKriteria, fn($q) => $q->where('kriteria_id', $filterKriteria))
            ->orderBy('kriteria_id')->orderBy('urutan')
            ->get();
        return view('subkriteria.index', compact('kriterias', 'data', 'filterKriteria'));
    }

    public function create()
    {
        return view('subkriteria.form', [
            'item'             => new SubKriteria(),
            'kriterias'        => Kriteria::orderBy('id')->get(),
            'urutanTerpakai'   => $this->urutanTerpakai(),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->filled('kriteria_id') && ! $request->filled('urutan')) {
            $request->merge([
                'urutan' => $this->urutanBerikutnya((int) $request->input('kriteria_id')),
            ]);
        }

        $v = $request->validate([
            'kriteria_id' => 'required|exists:kriterias,id',
            'label'       => 'required|string|max:100',
            'urutan'      => [
                'required',
                'integer',
                'min:1',
                Rule::unique('sub_kriterias', 'urutan')
                    ->where(fn ($query) => $query->where('kriteria_id', $request->input('kriteria_id'))),
                Rule::unique('sub_kriterias', 'nilai')
                    ->where(fn ($query) => $query->where('kriteria_id', $request->input('kriteria_id'))),
            ],
            'is_active'   => 'boolean',
        ], [
            'urutan.unique' => 'Urutan atau nilai tersebut sudah digunakan pada kriteria ini. Pilih angka lain.',
        ]);

        $v['urutan'] = (int) $v['urutan'];
        $v['nilai'] = (float) $v['urutan'];
        $v['is_active'] = $request->boolean('is_active', true);
        SubKriteria::create($v);

        return redirect()->route('subkriteria.index')->with('ok', 'Sub-kriteria ditambahkan.');
    }

    public function edit(SubKriteria $subkriteria)
    {
        return view('subkriteria.form', [
            'item'           => $subkriteria,
            'kriterias'      => Kriteria::orderBy('id')->get(),
            'urutanTerpakai' => $this->urutanTerpakai($subkriteria->id),
        ]);
    }

    public function update(Request $request, SubKriteria $subkriteria)
    {
        $kriteriaId = (int) $request->input('kriteria_id', $subkriteria->kriteria_id);
        if (! $request->filled('urutan')) {
            $request->merge([
                'urutan' => $kriteriaId === $subkriteria->kriteria_id
                    ? $subkriteria->urutan
                    : $this->urutanBerikutnya($kriteriaId, $subkriteria->id),
            ]);
        }

        $v = $request->validate([
            'kriteria_id' => 'required|exists:kriterias,id',
            'label'       => 'required|string|max:100',
            'urutan'      => [
                'required',
                'integer',
                'min:1',
                Rule::unique('sub_kriterias', 'urutan')
                    ->where(fn ($query) => $query->where('kriteria_id', $request->input('kriteria_id')))
                    ->ignore($subkriteria->id),
                Rule::unique('sub_kriterias', 'nilai')
                    ->where(fn ($query) => $query->where('kriteria_id', $request->input('kriteria_id')))
                    ->ignore($subkriteria->id),
            ],
            'is_active'   => 'boolean',
        ], [
            'urutan.unique' => 'Urutan atau nilai tersebut sudah digunakan pada kriteria ini. Pilih angka lain.',
        ]);

        $v['urutan'] = (int) $v['urutan'];
        $v['nilai'] = (float) $v['urutan'];
        $v['is_active'] = $request->boolean('is_active', $subkriteria->is_active);
        $statusBerubah = $subkriteria->is_active !== $v['is_active'];
        $subkriteria->update($v);

        $pesan = 'Sub-kriteria diperbarui.';
        if ($statusBerubah) {
            $pesan .= ' Jalankan kembali SAW/TOPSIS agar hasil memakai status terbaru.';
        }

        return redirect()->route('subkriteria.index')->with('ok', $pesan);
    }

    public function destroy(SubKriteria $subkriteria)
    {
        $subkriteria->delete();
        return back()->with('ok', 'Sub-kriteria dihapus.');
    }

    private function urutanTerpakai(?int $excludeId = null): array
    {
        return SubKriteria::query()
            ->when($excludeId, fn ($query) => $query->where('id', '!=', $excludeId))
            ->get(['kriteria_id', 'urutan', 'nilai'])
            ->groupBy('kriteria_id')
            ->map(fn ($items) => $items
                ->flatMap(fn ($item) => [(int) $item->urutan, (float) $item->nilai])
                ->unique()
                ->values()
                ->all())
            ->all();
    }

    private function urutanBerikutnya(int $kriteriaId, ?int $excludeId = null): int
    {
        $terpakai = $this->urutanTerpakai($excludeId)[$kriteriaId] ?? [];

        return $terpakai ? (int) floor(max($terpakai)) + 1 : 1;
    }
}