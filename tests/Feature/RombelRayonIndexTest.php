<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// Ngetes nomor urut di tabel dan redirect setelah nambah data.
class RombelRayonIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_rombel_index_menampilkan_nomor_urut_bukan_id(): void
    {
        Rombel::factory()->count(5)->create();

        DB::table('rombels')->insert([
            'id' => 29,
            'rombel' => 'Putra Voli',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get(route('rombels.index', ['page' => 2]));

        $response->assertOk()
            ->assertSee('Putra Voli')
            ->assertSee('<td>6</td>', false)
            ->assertDontSee('<td>29</td>', false);
    }

    public function test_rayon_index_menampilkan_nomor_urut_bukan_id(): void
    {
        Rayon::factory()->count(5)->create();

        DB::table('rayons')->insert([
            'id' => 29,
            'rayon' => 'Cisarua',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get(route('rayons.index', ['page' => 2]));

        $response->assertOk()
            ->assertSee('Cisarua')
            ->assertSee('<td>6</td>', false)
            ->assertDontSee('<td>29</td>', false);
    }

    public function test_create_rombel_mengarah_ke_halaman_terakhir(): void
    {
        Rombel::factory()->count(5)->create();

        $response = $this->post(route('rombels.store'), ['rombel' => 'Putra Voli']);

        $response->assertRedirect(route('rombels.index', ['page' => 2]));

        $this->get(route('rombels.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Putra Voli')
            ->assertSee('<td>6</td>', false);
    }

    public function test_create_rayon_mengarah_ke_halaman_terakhir(): void
    {
        Rayon::factory()->count(5)->create();

        $response = $this->post(route('rayons.store'), ['rayon' => 'Cisarua']);

        $response->assertRedirect(route('rayons.index', ['page' => 2]));

        $this->get(route('rayons.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Cisarua')
            ->assertSee('<td>6</td>', false);
    }
}
