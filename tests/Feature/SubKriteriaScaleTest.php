<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\SubKriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubKriteriaScaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_score_and_order_must_be_unique_within_the_same_criterion(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $this->buatSubKriteria($kriteria, 1);

        $response = $this->actingAs(User::factory()->create())->post(route('subkriteria.store'), [
            'kriteria_id' => $kriteria->id,
            'label' => 'Nilai duplikat',
            'urutan' => 1,
            'is_active' => 1,
        ]);

        $response->assertSessionHasErrors('urutan');
        $this->assertDatabaseCount('sub_kriterias', 1);
    }

    public function test_same_score_is_allowed_for_a_different_criterion(): void
    {
        $kriteriaPertama = $this->buatKriteria('K1');
        $kriteriaKedua = $this->buatKriteria('K2');
        $this->buatSubKriteria($kriteriaPertama, 1);

        $response = $this->actingAs(User::factory()->create())->post(route('subkriteria.store'), [
            'kriteria_id' => $kriteriaKedua->id,
            'label' => 'Nilai pertama kriteria kedua',
            'urutan' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('subkriteria.index'));
        $this->assertDatabaseHas('sub_kriterias', [
            'kriteria_id' => $kriteriaKedua->id,
            'nilai' => 1,
            'urutan' => 1,
        ]);
    }

    public function test_edit_cannot_reuse_an_order_and_score_from_the_same_criterion(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $this->buatSubKriteria($kriteria, 1);
        $kedua = $this->buatSubKriteria($kriteria, 2);

        $response = $this->actingAs(User::factory()->create())->put(
            route('subkriteria.update', $kedua),
            [
                'kriteria_id' => $kriteria->id,
                'label' => 'Nilai kedua',
                'urutan' => 1,
                'is_active' => 1,
            ]
        );

        $response->assertSessionHasErrors('urutan');
        $this->assertDatabaseHas('sub_kriterias', [
            'id' => $kedua->id,
            'nilai' => 2,
            'urutan' => 2,
        ]);
    }

    public function test_new_order_is_assigned_after_the_existing_scale_without_a_five_item_limit(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $this->buatSubKriteria($kriteria, 6);

        $response = $this->actingAs(User::factory()->create())->post(route('subkriteria.store'), [
            'kriteria_id' => $kriteria->id,
            'label' => 'Skala ketujuh',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('subkriteria.index'));
        $this->assertDatabaseHas('sub_kriterias', [
            'kriteria_id' => $kriteria->id,
            'label' => 'Skala ketujuh',
            'urutan' => 7,
            'nilai' => 7,
        ]);
    }

    public function test_editing_can_disable_a_subcriterion(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $subKriteria = $this->buatSubKriteria($kriteria, 1);

        $response = $this->actingAs(User::factory()->create())->put(
            route('subkriteria.update', $subKriteria),
            [
                'kriteria_id' => $kriteria->id,
                'label' => $subKriteria->label,
                'urutan' => $subKriteria->urutan,
                'is_active' => 0,
            ]
        );

        $response->assertRedirect(route('subkriteria.index'));
        $this->assertDatabaseHas('sub_kriterias', [
            'id' => $subKriteria->id,
            'is_active' => false,
        ]);
    }

    public function test_inactive_subcriteria_are_not_used_as_assessment_scores(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $subKriteria = $this->buatSubKriteria($kriteria, 3, false);
        $alternatif = Alternatif::create(['kode' => 'A1', 'nama' => 'Alternatif']);

        Penilaian::create([
            'alternatif_id' => $alternatif->id,
            'kriteria_id' => $kriteria->id,
            'sub_kriteria_id' => $subKriteria->id,
        ]);

        $this->assertSame(0.0, $alternatif->nilaiMap()[$kriteria->id]);
        $this->assertNull($alternatif->subKriteriaFor($kriteria->id));
        $this->assertFalse($alternatif->punyaPenilaianLengkap());
    }

    public function test_alternative_cannot_be_assigned_an_inactive_subcriterion(): void
    {
        $kriteria = $this->buatKriteria('K1');
        $subKriteria = $this->buatSubKriteria($kriteria, 1, false);

        $response = $this->actingAs(User::factory()->create())->post(route('alternatif.store'), [
            'nama' => 'Alternatif',
            'sub_kriteria' => [$kriteria->id => $subKriteria->id],
        ]);

        $response->assertSessionHasErrors("sub_kriteria.{$kriteria->id}");
        $this->assertDatabaseCount('alternatifs', 0);
    }

    private function buatKriteria(string $kode): Kriteria
    {
        return Kriteria::create([
            'kode' => $kode,
            'nama' => 'Kriteria '.$kode,
            'kategori' => 'benefit',
            'bobot' => null,
        ]);
    }

    private function buatSubKriteria(Kriteria $kriteria, int $urutan, bool $aktif = true): SubKriteria
    {
        return SubKriteria::create([
            'kriteria_id' => $kriteria->id,
            'label' => 'Skala '.$urutan,
            'nilai' => $urutan,
            'urutan' => $urutan,
            'is_active' => $aktif,
        ]);
    }
}
