<?php

namespace Tests\Feature;

use App\Models\GkoinDusun;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GkoinWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_dusun_until_maximum_six(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'is_main_admin' => true,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        foreach (range(1, 6) as $i) {
            $response = $this->actingAs($admin)->post('/admin/gkoin/dusun', [
                'nama' => "Krajan {$i}",
            ]);

            $response->assertRedirect('/admin/gkoin/dusun');
        }

        $this->assertDatabaseCount('gkoin_dusuns', 6);

        $seventh = $this->actingAs($admin)->post('/admin/gkoin/dusun', [
            'nama' => 'Krajan 7',
        ]);

        $seventh->assertSessionHasErrors('nama');
        $this->assertDatabaseCount('gkoin_dusuns', 6);
    }

    public function test_admin_can_generate_petugas_account_with_default_password(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'is_main_admin' => true,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $dusun = GkoinDusun::create([
            'nama' => 'Krajan Timur',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post("/admin/gkoin/dusun/{$dusun->id}/petugas")
            ->assertRedirect('/admin/gkoin/dusun');

        $petugas = User::query()->where('gkoin_dusun_id', $dusun->id)->first();

        $this->assertNotNull($petugas);
        $this->assertFalse((bool) $petugas->is_admin);
        $this->assertTrue((bool) $petugas->must_change_password);
        $this->assertTrue(Hash::check('12345678', $petugas->password));
    }

    public function test_petugas_can_submit_setoran_and_data_is_saved(): void
    {
        $dusun = GkoinDusun::create([
            'nama' => 'Krajan Barat',
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'name' => 'Petugas Krajan Barat',
            'email' => 'petugas-krajan-barat@upzisnu.local',
            'password' => '12345678',
            'is_admin' => false,
            'is_main_admin' => false,
            'is_active' => true,
            'must_change_password' => false,
            'gkoin_dusun_id' => $dusun->id,
        ]);

        $this->actingAs($petugas)
            ->post('/petugas/setoran', [
                'bulan' => 3,
                'tahun' => 2026,
                'nominal' => 250000,
                'penyetor' => 'Petugas Krajan Barat',
                'tanggal_setor' => '2026-03-03',
                'catatan' => 'Setoran mingguan',
            ])
            ->assertRedirect('/petugas/setoran?month=3&year=2026');

        $this->assertDatabaseHas('gkoin_setorans', [
            'dusun_id' => $dusun->id,
            'bulan' => 3,
            'tahun' => 2026,
            'nominal' => 250000,
            'penyetor' => 'Petugas Krajan Barat',
        ]);
    }
}
