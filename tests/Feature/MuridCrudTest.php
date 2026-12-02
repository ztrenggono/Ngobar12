<?php

namespace Tests\Feature;

use App\Models\Murid;
use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Ngetes CRUD murid, validasi input, dan pengaman hapus rombel/rayon.
class MuridCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        $rombel = Rombel::factory()->create();
        $rayon = Rayon::factory()->create();

        return array_merge([
            'nis' => '12345678',
            'nama' => 'Budi',
            'rombel_id' => $rombel->id,
            'rayon_id' => $rayon->id,
            'alamat' => 'Garut',
            'no_telp' => '81234567890',
            'jenis_kelamin' => 'Laki-Laki',
        ], $overrides);
    }

    public function test_murid_bisa_disimpan_dan_no_telp_menjadi_format_62(): void
    {
        $response = $this->post(route('murids.store'), $this->validPayload(['no_telp' => '0812-3456-7890']));

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('murids', [
            'nis' => '12345678',
            'no_telp' => '+6281234567890',
        ]);
    }

    public function test_nis_tidak_boleh_berisi_huruf(): void
    {
        $response = $this->from(route('murids.create'))
            ->post(route('murids.store'), $this->validPayload(['nis' => '12A34']));

        $response->assertRedirect(route('murids.create'));
        $response->assertSessionHasErrors('nis');
        $this->assertDatabaseCount('murids', 0);
    }

    public function test_nis_harus_unik(): void
    {
        Murid::create($this->validPayload());

        $response = $this->from(route('murids.create'))
            ->post(route('murids.store'), $this->validPayload(['nama' => 'Ani']));

        $response->assertSessionHasErrors('nis');
        $this->assertDatabaseCount('murids', 1);
    }

    public function test_no_telp_hanya_boleh_angka_dan_maksimal_12_digit(): void
    {
        $response = $this->from(route('murids.create'))
            ->post(route('murids.store'), $this->validPayload(['no_telp' => '81234abc']));

        $response->assertSessionHasErrors('no_telp');

        $response = $this->from(route('murids.create'))
            ->post(route('murids.store'), $this->validPayload(['nis' => '999', 'no_telp' => '8123456789012']));

        $response->assertSessionHasErrors('no_telp');
        $this->assertDatabaseCount('murids', 0);
    }

    public function test_rombel_tidak_bisa_dihapus_kalau_masih_dipakai_murid(): void
    {
        $murid = Murid::factory()->create();

        $response = $this->delete(route('rombels.destroy', $murid->rombel_id));

        $response->assertRedirect(route('rombels.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('rombels', ['id' => $murid->rombel_id]);
    }

    public function test_rayon_tidak_bisa_dihapus_kalau_masih_dipakai_murid(): void
    {
        $murid = Murid::factory()->create();

        $response = $this->delete(route('rayons.destroy', $murid->rayon_id));

        $response->assertRedirect(route('rayons.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('rayons', ['id' => $murid->rayon_id]);
    }

    public function test_model_menormalisasi_no_telp_ke_format_62(): void
    {
        $murid = Murid::factory()->create(['no_telp' => '0812-3456-7890']);

        $this->assertSame('+6281234567890', $murid->fresh()->no_telp);
    }

    public function test_jenis_kelamin_harus_sesuai_enum(): void
    {
        $response = $this->from(route('murids.create'))
            ->post(route('murids.store'), $this->validPayload(['jenis_kelamin' => 'Lainnya']));

        $response->assertSessionHasErrors('jenis_kelamin');
        $this->assertDatabaseCount('murids', 0);
    }

    public function test_home_menampilkan_data_murid(): void
    {
        $murid = Murid::factory()->create();

        $response = $this->get('/');

        $response->assertOk()->assertSee($murid->nama);
    }

    public function test_validasi_tambah_murid_membuka_kembali_dialog_dan_mempertahankan_input(): void
    {
        $response = $this->from(route('home'))->post(route('murids.store'), $this->validPayload([
            'nis' => '12A34',
            'nama' => 'Nama Dalam Dialog',
            'create_murid' => '1',
        ]));

        $response->assertRedirect(route('home'))->assertSessionHasErrors('nis');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-bs-target="#createMuridModal"', false)
            ->assertSee('value="Nama Dalam Dialog"', false)
            ->assertSee('NIS hanya boleh berisi angka, maksimal 20 digit.')
            ->assertSee("new bootstrap.Modal(document.getElementById('createMuridModal')).show();", false);

        $this->assertDatabaseCount('murids', 0);
    }
}
