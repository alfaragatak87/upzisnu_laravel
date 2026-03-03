<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gkoin_public_settings', function (Blueprint $table) {
            $table->string('site_name_display', 150)->default('UPZISNU Pandanwangi 01')->after('id');
            $table->string('site_tagline', 120)->default('NU CARE - LAZISNU')->after('site_name_display');
            $table->string('whatsapp_number', 40)->default('6285134739466')->after('site_tagline');

            $table->string('home_badge', 120)->default('NU CARE - LAZISNU')->after('whatsapp_number');
            $table->string('home_title', 190)->default('Mudah Berdonasi, Jelas Penyaluran, Rapi Pelaporannya')->after('home_badge');
            $table->text('home_description')->nullable()->after('home_title');
            $table->string('home_focus', 190)->default('Sosial • Kesehatan • Pendidikan • Pemberdayaan')->after('home_description');
            $table->string('home_social_title', 190)->default('Ikuti Aktivitas Harian Kami')->after('home_focus');
            $table->text('home_social_description')->nullable()->after('home_social_title');

            $table->string('program_page_badge', 120)->default('Program Prioritas')->after('home_social_description');
            $table->string('program_page_title', 190)->default('Program Bantuan & Kegiatan')->after('program_page_badge');
            $table->text('program_page_description')->nullable()->after('program_page_title');

            $table->string('berita_page_badge', 120)->default('Publikasi Resmi')->after('program_page_description');
            $table->string('berita_page_title', 190)->default('Berita & Kegiatan')->after('berita_page_badge');
            $table->text('berita_page_description')->nullable()->after('berita_page_title');

            $table->string('galeri_page_badge', 120)->default('Dokumentasi')->after('berita_page_description');
            $table->string('galeri_page_title', 190)->default('Galeri Kegiatan')->after('galeri_page_badge');
            $table->text('galeri_page_description')->nullable()->after('galeri_page_title');

            $table->string('tentang_page_badge', 120)->default('Tentang Lembaga')->after('galeri_page_description');
            $table->string('tentang_page_title', 190)->default('LAZISNU Pandanwangi 01')->after('tentang_page_badge');
            $table->text('tentang_page_description')->nullable()->after('tentang_page_title');

            $table->string('donasi_page_badge', 120)->default('Donasi')->after('tentang_page_description');
            $table->string('donasi_page_title', 190)->default('Transfer / QRIS + Konfirmasi')->after('donasi_page_badge');
            $table->text('donasi_page_description')->nullable()->after('donasi_page_title');

            $table->string('kontak_page_badge', 120)->default('Kontak')->after('donasi_page_description');
            $table->string('kontak_page_title', 190)->default('Hubungi Kami')->after('kontak_page_badge');
            $table->text('kontak_page_description')->nullable()->after('kontak_page_title');

            $table->string('donation_bank_name', 100)->default('BSI')->after('kontak_page_description');
            $table->string('donation_account_number', 100)->default('1234567890')->after('donation_bank_name');
            $table->string('donation_account_holder', 150)->default('UPZISNU Pandanwangi 01')->after('donation_account_number');
            $table->string('contact_email', 150)->default('upzisnu.pandanwangi01@gmail.com')->after('donation_account_holder');
            $table->text('contact_address')->nullable()->after('contact_email');

            $table->string('social_tiktok_url', 255)->nullable()->after('contact_address');
            $table->string('social_facebook_url', 255)->nullable()->after('social_tiktok_url');
            $table->string('social_instagram_url', 255)->nullable()->after('social_facebook_url');

            $table->json('program_cards')->nullable()->after('social_instagram_url');
            $table->json('news_cards')->nullable()->after('program_cards');
            $table->json('gallery_items')->nullable()->after('news_cards');
            $table->json('management_items')->nullable()->after('gallery_items');
            $table->json('about_mission_items')->nullable()->after('management_items');
            $table->json('about_values')->nullable()->after('about_mission_items');
        });
    }

    public function down(): void
    {
        Schema::table('gkoin_public_settings', function (Blueprint $table) {
            $table->dropColumn([
                'site_name_display',
                'site_tagline',
                'whatsapp_number',
                'home_badge',
                'home_title',
                'home_description',
                'home_focus',
                'home_social_title',
                'home_social_description',
                'program_page_badge',
                'program_page_title',
                'program_page_description',
                'berita_page_badge',
                'berita_page_title',
                'berita_page_description',
                'galeri_page_badge',
                'galeri_page_title',
                'galeri_page_description',
                'tentang_page_badge',
                'tentang_page_title',
                'tentang_page_description',
                'donasi_page_badge',
                'donasi_page_title',
                'donasi_page_description',
                'kontak_page_badge',
                'kontak_page_title',
                'kontak_page_description',
                'donation_bank_name',
                'donation_account_number',
                'donation_account_holder',
                'contact_email',
                'contact_address',
                'social_tiktok_url',
                'social_facebook_url',
                'social_instagram_url',
                'program_cards',
                'news_cards',
                'gallery_items',
                'management_items',
                'about_mission_items',
                'about_values',
            ]);
        });
    }
};
