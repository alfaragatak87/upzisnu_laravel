<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GkoinPublicSetting extends Model
{
    use HasFactory;

    protected $fillable = [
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
        'badge_text',
        'hero_title',
        'hero_description',
        'info_title',
        'info_description',
        'program_cards',
        'news_cards',
        'gallery_items',
        'management_items',
        'about_mission_items',
        'about_values',
    ];

    protected $casts = [
        'program_cards' => 'array',
        'news_cards' => 'array',
        'gallery_items' => 'array',
        'management_items' => 'array',
        'about_mission_items' => 'array',
        'about_values' => 'array',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function defaultData(): array
    {
        return [
            'site_name_display' => 'UPZISNU Pandanwangi 01',
            'site_tagline' => 'NU CARE - LAZISNU',
            'whatsapp_number' => '6285134739466',
            'home_badge' => 'NU CARE - LAZISNU',
            'home_title' => 'Mudah Berdonasi, Jelas Penyaluran, Rapi Pelaporannya',
            'home_description' => 'Website resmi UPZISNU Pandanwangi 01 untuk donasi, publikasi program, dokumentasi kegiatan, dan transparansi laporan.',
            'home_focus' => 'Sosial • Kesehatan • Pendidikan • Pemberdayaan',
            'home_social_title' => 'Ikuti Aktivitas Harian Kami',
            'home_social_description' => 'Update kegiatan lebih cepat melalui kanal sosial media resmi.',
            'program_page_badge' => 'Program Prioritas',
            'program_page_title' => 'Program Bantuan & Kegiatan',
            'program_page_description' => 'Daftar program UPZISNU Pandanwangi 01 untuk mendorong kepedulian sosial, kemandirian umat, dan penyaluran amanah yang tepat sasaran.',
            'berita_page_badge' => 'Publikasi Resmi',
            'berita_page_title' => 'Berita & Kegiatan',
            'berita_page_description' => 'Dokumentasi kegiatan dan informasi terbaru dari LAZISNU Pandanwangi 01.',
            'galeri_page_badge' => 'Dokumentasi',
            'galeri_page_title' => 'Galeri Kegiatan',
            'galeri_page_description' => 'Kumpulan dokumentasi program, penyaluran, dan aktivitas sosial UPZISNU Pandanwangi 01.',
            'tentang_page_badge' => 'Tentang Lembaga',
            'tentang_page_title' => 'LAZISNU Pandanwangi 01',
            'tentang_page_description' => 'Lembaga amil zakat yang mengelola penghimpunan dan penyaluran zakat, infak, serta sedekah secara amanah, transparan, dan berdampak untuk masyarakat.',
            'donasi_page_badge' => 'Donasi',
            'donasi_page_title' => 'Transfer / QRIS + Konfirmasi',
            'donasi_page_description' => 'Silakan transfer atau scan QRIS, lalu konfirmasi ke admin agar tercatat rapi pada sistem.',
            'kontak_page_badge' => 'Kontak',
            'kontak_page_title' => 'Hubungi Kami',
            'kontak_page_description' => 'Untuk donasi, konfirmasi, atau informasi program, silakan hubungi kanal resmi berikut.',
            'donation_bank_name' => 'BSI',
            'donation_account_number' => '1234567890',
            'donation_account_holder' => 'UPZISNU Pandanwangi 01',
            'contact_email' => 'upzisnu.pandanwangi01@gmail.com',
            'contact_address' => 'Pandanwangi, Tempeh, Lumajang, Jawa Timur',
            'social_tiktok_url' => null,
            'social_facebook_url' => null,
            'social_instagram_url' => null,
            'badge_text' => 'Gerakan KOIN NU Peduli',
            'hero_title' => 'Program G-KOIN',
            'hero_description' => 'Program penguatan kemandirian umat melalui infak koin berbasis dusun.',
            'info_title' => 'Kaleng G-KOIN',
            'info_description' => 'Model kaleng yang beredar di masyarakat untuk mendukung program pendidikan, kesehatan, ekonomi, dan sosial keagamaan.',
            'program_cards' => [
                [
                    'title' => 'Santunan Yatim & Dhuafa',
                    'category' => 'Sosial',
                    'description' => 'Penyaluran bantuan rutin bagi anak yatim dan keluarga dhuafa di wilayah Pandanwangi.',
                    'image' => '/seed/gallery/santunan-yatim.jpg',
                ],
                [
                    'title' => 'Program Kesehatan Umat',
                    'category' => 'Kesehatan',
                    'description' => 'Dukungan layanan kesehatan dan pembiayaan kebutuhan darurat untuk masyarakat kurang mampu.',
                    'image' => '/gkoin/kaleng.png',
                ],
                [
                    'title' => 'Gerakan G-KOIN NU Peduli',
                    'category' => 'Pemberdayaan',
                    'description' => 'Program pengumpulan infak koin untuk penguatan kemandirian umat dan program sosial berkelanjutan.',
                    'image' => '/gkoin/poster.svg',
                ],
                [
                    'title' => 'Bantuan Sembako Berkala',
                    'category' => 'Kemanusiaan',
                    'description' => 'Distribusi paket pangan pokok pada momen khusus dan kondisi mendesak masyarakat.',
                    'image' => '/seed/gallery/sembako.jpg',
                ],
            ],
            'news_cards' => [
                [
                    'title' => 'Penyaluran Santunan Yatim Bulan Ini Berjalan Lancar',
                    'date' => '02 Maret 2026',
                    'image' => '/seed/news/berita-santunan-yatim.jpg',
                    'excerpt' => 'Kegiatan santunan yatim bulan ini terlaksana dengan dukungan donatur dan relawan setempat.',
                ],
                [
                    'title' => 'Program Sembako Menjangkau Keluarga Prioritas',
                    'date' => '24 Februari 2026',
                    'image' => '/seed/news/berita-sembako.jpg',
                    'excerpt' => 'Distribusi sembako difokuskan pada keluarga prioritas yang terdampak kondisi ekonomi.',
                ],
                [
                    'title' => 'LAZISNU Hadir di Kegiatan Sosial Duka Cita Warga',
                    'date' => '18 Februari 2026',
                    'image' => '/seed/news/berita-santunan-duka-cita.jpg',
                    'excerpt' => 'Tim hadir memberikan dukungan sosial dan santunan duka untuk keluarga yang membutuhkan.',
                ],
            ],
            'gallery_items' => [
                ['src' => '/seed/gallery/santunan-yatim.jpg', 'title' => 'Santunan Yatim', 'caption' => 'Program santunan anak yatim bersama warga.'],
                ['src' => '/seed/gallery/sembako.jpg', 'title' => 'Bakti Sosial Sembako', 'caption' => 'Penyaluran paket sembako untuk dhuafa.'],
                ['src' => '/seed/gallery/santunan-duka-cita.jpg', 'title' => 'Santunan Duka Cita', 'caption' => 'Pendampingan sosial kepada keluarga terdampak.'],
            ],
            'management_items' => [
                ['jabatan' => 'Ketua', 'nama' => 'Muhammad Alfatih'],
                ['jabatan' => 'Wakil Ketua', 'nama' => 'Ahmad Fauzi'],
                ['jabatan' => 'Sekretaris', 'nama' => 'Nurul Huda'],
                ['jabatan' => 'Bendahara', 'nama' => 'Siti Aminah'],
            ],
            'about_mission_items' => [
                'Menghimpun zakat, infak, dan sedekah masyarakat secara tertib.',
                'Menyalurkan dana pada program sosial yang tepat sasaran.',
                'Menguatkan pemberdayaan umat melalui program berkelanjutan.',
            ],
            'about_values' => [
                'Amanah',
                'Transparan',
                'Profesional',
                'Tepat Sasaran',
                'Kolaboratif',
                'Berkelanjutan',
            ],
        ];
    }
}
