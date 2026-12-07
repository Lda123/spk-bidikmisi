<?php
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AlternatifController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Alternatif::with(['penilaians.subKriteria']);

        // Logika Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        // Urutkan kode secara natural (A1, A2, A10...) menggunakan LENGTH & Alfabet
        $data = $query->orderByRaw('LENGTH(kode) ASC, kode ASC')
                      ->paginate(15)
                      ->withQueryString(); // Penting: agar pagination tidak hilang saat search

        return view('alternatif.index', [
            'kriterias' => Kriteria::active()->orderBy('id')->get(),
            'data'      => $data,
            'search'    => $search,
        ]);
    }

    public function create()
    {
        // Generate kode otomatis (A1, A2, dst)
        $lastAlt = Alternatif::orderBy('id', 'desc')->first();
        $nextNum = 1;
        if ($lastAlt) {
            $nextNum = (int) preg_replace('/[^0-9]/', '', $lastAlt->kode) + 1;
        }
        $nextKode = 'A' . $nextNum;

        return view('alternatif.form', [
            'item'      => new Alternatif(),
            'nextKode'  => $nextKode,
            'kriterias' => Kriteria::active()
                ->with(['subKriterias' => fn($q) => $q->where('is_active', true)])
                ->orderBy('id')->get(),
            'subMap'    => [],
        ]);
    }

    public function store(Request $request)
    {
        $v = $this->validatedInput($request);

        DB::transaction(function () use ($v) {
            $lastAlt = Alternatif::orderBy('id', 'desc')->first();
            $nextNum = $lastAlt ? (int) preg_replace('/[^0-9]/', '', $lastAlt->kode) + 1 : 1;
            $kode = 'A' . $nextNum;

            $alt = Alternatif::create(['kode' => $kode, 'nama' => $v['nama']]);
            foreach ($v['sub_kriteria'] as $kriteriaId => $subId) {
                if (! $subId) continue;
                Penilaian::create([
                    'alternatif_id'   => $alt->id,
                    'kriteria_id'     => $kriteriaId,
                    'sub_kriteria_id' => $subId,
                ]);
            }
        });

        return redirect()->route('alternatif.index')->with('ok', 'Alternatif ditambahkan.');
    }

    public function edit(Alternatif $alternatif)
    {
        $alternatif->load('penilaians');
        $subMap = $alternatif->penilaians->pluck('sub_kriteria_id', 'kriteria_id')->toArray();
        return view('alternatif.form', [
            'item'      => $alternatif,
            'nextKode'  => $alternatif->kode,
            'kriterias' => Kriteria::active()
                ->with(['subKriterias' => fn($q) => $q->where('is_active', true)])
                ->orderBy('id')->get(),
            'subMap'    => $subMap,
        ]);
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $v = $this->validatedInput($request);

        DB::transaction(function () use ($v, $alternatif) {
            $alternatif->update(['nama' => $v['nama']]);
            foreach ($v['sub_kriteria'] as $kriteriaId => $subId) {
                if (! $subId) {
                    Penilaian::where('alternatif_id', $alternatif->id)
                        ->where('kriteria_id', $kriteriaId)->delete();
                    continue;
                }
                Penilaian::updateOrCreate(
                    ['alternatif_id' => $alternatif->id, 'kriteria_id' => $kriteriaId],
                    ['sub_kriteria_id' => $subId]
                );
            }
        });

        return redirect()->route('alternatif.index')->with('ok', 'Alternatif diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();
        return back()->with('ok', 'Alternatif dihapus.');
    }

    private function validatedInput(Request $request): array
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:150',
            'sub_kriteria'   => 'required|array',
            'sub_kriteria.*' => [
                'nullable',
                'integer',
                Rule::exists('sub_kriterias', 'id')->where('is_active', true),
            ],
        ]);

        foreach ($validated['sub_kriteria'] as $kriteriaId => $subKriteriaId) {
            if (! $subKriteriaId) {
                continue;
            }

            $isValid = SubKriteria::query()
                ->whereKey($subKriteriaId)
                ->where('kriteria_id', $kriteriaId)
                ->where('is_active', true)
                ->whereHas('kriteria', fn ($query) => $query->where('is_active', true))
                ->exists();

            if (! $isValid) {
                throw ValidationException::withMessages([
                    "sub_kriteria.{$kriteriaId}" => 'Pilihan harus berupa sub-kriteria aktif dari kriteria yang sesuai.',
                ]);
            }
        }

        return $validated;
    }
}