<?php

namespace Tests\Feature;

use App\Models\GkoinDusun;
use App\Models\GkoinPublicSetting;
use App\Models\GkoinSetoran;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminPublicSmokeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_can_be_opened_by_guest(): void
    {
        $paths = [
            '/',
            '/program',
            '/berita',
            '/galeri',
            '/tentang',
            '/donasi',
            '/kontak',
            '/gkoin',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_guest_is_redirected_to_login_for_protected_pages(): void
    {
        $paths = [
            '/admin/dashboard',
            '/admin/gkoin/dusun',
            '/admin/gkoin/setoran',
            '/admin/gkoin/rekap',
            '/admin/gkoin/publik',
            '/admin/backup',
            '/petugas/setoran',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_admin_can_open_core_admin_pages_and_export_routes(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'is_main_admin' => true,
            'is_active' => true,
            'must_change_password' => false,
            'gkoin_dusun_id' => null,
        ]);

        $dusun = GkoinDusun::create([
            'nama' => 'Krajan 1',
            'is_active' => true,
        ]);

        GkoinSetoran::create([
            'dusun_id' => $dusun->id,
            'bulan' => 3,
            'tahun' => 2026,
            'nominal' => 150000,
            'penyetor' => 'Petugas Krajan 1',
            'tanggal_setor' => '2026-03-01',
            'catatan' => 'Setoran rutin',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/gkoin/dusun')->assertOk();
        $this->actingAs($admin)->get('/admin/gkoin/setoran?month=3&year=2026')->assertOk();
        $this->actingAs($admin)->get('/admin/gkoin/rekap?month=3&year=2026')->assertOk();
        $this->actingAs($admin)->get('/admin/gkoin/publik')->assertOk();
        $this->actingAs($admin)->get('/admin/backup')->assertOk();

        $monthly = $this->actingAs($admin)->get('/admin/gkoin/rekap/export/bulanan?month=3&year=2026');
        $monthly->assertOk();
        $monthly->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $yearly = $this->actingAs($admin)->get('/admin/gkoin/rekap/export/tahunan?year=2026');
        $yearly->assertOk();
        $yearly->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_petugas_can_open_setoran_but_cannot_access_admin_area(): void
    {
        $dusun = GkoinDusun::create([
            'nama' => 'Krajan 2',
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'is_admin' => false,
            'is_main_admin' => false,
            'is_active' => true,
            'must_change_password' => false,
            'gkoin_dusun_id' => $dusun->id,
        ]);

        $this->actingAs($petugas)->get('/petugas/setoran')->assertOk();
        $this->actingAs($petugas)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_only_main_admin_can_update_public_gkoin_settings(): void
    {
        $mainAdmin = User::factory()->create([
            'is_admin' => true,
            'is_main_admin' => true,
            'is_active' => true,
            'must_change_password' => false,
            'gkoin_dusun_id' => null,
        ]);

        $adminBiasa = User::factory()->create([
            'is_admin' => true,
            'is_main_admin' => false,
            'is_active' => true,
            'must_change_password' => false,
            'gkoin_dusun_id' => null,
        ]);

        $defaults = GkoinPublicSetting::defaultData();

        $payload = [
            'site_name_display' => 'UPZISNU Pandanwangi 01 (Updated)',
            'site_tagline' => (string) $defaults['site_tagline'],
            'whatsapp_number' => (string) $defaults['whatsapp_number'],
            'home_badge' => (string) $defaults['home_badge'],
            'home_title' => (string) $defaults['home_title'],
            'home_description' => (string) $defaults['home_description'],
            'home_focus' => (string) $defaults['home_focus'],
            'home_social_title' => (string) $defaults['home_social_title'],
            'home_social_description' => (string) $defaults['home_social_description'],
            'program_page_badge' => (string) $defaults['program_page_badge'],
            'program_page_title' => (string) $defaults['program_page_title'],
            'program_page_description' => (string) $defaults['program_page_description'],
            'berita_page_badge' => (string) $defaults['berita_page_badge'],
            'berita_page_title' => (string) $defaults['berita_page_title'],
            'berita_page_description' => (string) $defaults['berita_page_description'],
            'galeri_page_badge' => (string) $defaults['galeri_page_badge'],
            'galeri_page_title' => (string) $defaults['galeri_page_title'],
            'galeri_page_description' => (string) $defaults['galeri_page_description'],
            'tentang_page_badge' => (string) $defaults['tentang_page_badge'],
            'tentang_page_title' => (string) $defaults['tentang_page_title'],
            'tentang_page_description' => (string) $defaults['tentang_page_description'],
            'donasi_page_badge' => (string) $defaults['donasi_page_badge'],
            'donasi_page_title' => (string) $defaults['donasi_page_title'],
            'donasi_page_description' => (string) $defaults['donasi_page_description'],
            'kontak_page_badge' => (string) $defaults['kontak_page_badge'],
            'kontak_page_title' => (string) $defaults['kontak_page_title'],
            'kontak_page_description' => (string) $defaults['kontak_page_description'],
            'donation_bank_name' => (string) $defaults['donation_bank_name'],
            'donation_account_number' => (string) $defaults['donation_account_number'],
            'donation_account_holder' => (string) $defaults['donation_account_holder'],
            'contact_email' => (string) $defaults['contact_email'],
            'contact_address' => (string) $defaults['contact_address'],
            'social_tiktok_url' => null,
            'social_facebook_url' => null,
            'social_instagram_url' => null,
            'badge_text' => (string) $defaults['badge_text'],
            'hero_title' => (string) $defaults['hero_title'],
            'hero_description' => (string) $defaults['hero_description'],
            'info_title' => (string) $defaults['info_title'],
            'info_description' => (string) $defaults['info_description'],
            'about_mission_lines' => implode("\n", $defaults['about_mission_items']),
            'about_values_lines' => implode("\n", $defaults['about_values']),
            'program_cards' => $defaults['program_cards'],
            'news_cards' => $defaults['news_cards'],
            'gallery_items' => $defaults['gallery_items'],
            'management_items' => $defaults['management_items'],
        ];

        $this->actingAs($adminBiasa)
            ->put('/admin/gkoin/publik', $payload)
            ->assertStatus(403);

        $this->actingAs($mainAdmin)
            ->put('/admin/gkoin/publik', $payload)
            ->assertRedirect('/admin/gkoin/publik');

        $this->assertDatabaseHas('gkoin_public_settings', [
            'site_name_display' => 'UPZISNU Pandanwangi 01 (Updated)',
        ]);
    }
}
