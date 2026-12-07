<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KriteriaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_criteria_receive_a_generated_code_after_the_highest_existing_code(): void
    {
        Kriteria::create([
            'kode' => 'K1',
            'nama' => 'Existing one',
            'kategori' => 'benefit',
            'bobot' => null,
        ]);
        Kriteria::create([
            'kode' => 'K3',
            'nama' => 'Existing three',
            'kategori' => 'benefit',
            'bobot' => null,
        ]);

        $response = $this->actingAs(User::factory()->create())->post(route('kriteria.store'), [
            'kode' => 'K99',
            'nama' => 'New criterion',
            'kategori' => 'cost',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('kriteria.index'));
        $this->assertDatabaseHas('kriterias', [
            'kode' => 'K4',
            'nama' => 'New criterion',
        ]);
        $this->assertDatabaseMissing('kriterias', ['kode' => 'K99']);
    }

    public function test_editing_a_criterion_does_not_change_its_code(): void
    {
        $kriteria = Kriteria::create([
            'kode' => 'K1',
            'nama' => 'Original name',
            'kategori' => 'benefit',
            'bobot' => null,
        ]);

        $response = $this->actingAs(User::factory()->create())->put(
            route('kriteria.update', $kriteria),
            [
                'kode' => 'K9',
                'nama' => 'Updated name',
                'kategori' => 'benefit',
                'is_active' => 1,
            ]
        );

        $response->assertRedirect(route('kriteria.index'));
        $this->assertDatabaseHas('kriterias', [
            'id' => $kriteria->id,
            'kode' => 'K1',
            'nama' => 'Updated name',
        ]);
    }

    public function test_kriteria_table_no_longer_has_display_order_column(): void
    {
        $this->assertFalse(Schema::hasColumn('kriterias', 'urutan'));
    }
}
