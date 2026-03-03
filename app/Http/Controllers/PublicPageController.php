<?php

namespace App\Http\Controllers;

use App\Models\GkoinPublicSetting;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $setting = $this->resolveSetting();

        return view('public.home', [
            'setting' => $setting,
            'programs' => $this->programs($setting),
            'news' => $this->news($setting),
        ]);
    }

    public function program(): View
    {
        $setting = $this->resolveSetting();

        return view('public.program', [
            'setting' => $setting,
            'programs' => $this->programs($setting),
        ]);
    }

    public function berita(): View
    {
        $setting = $this->resolveSetting();
        $news = $this->news($setting);

        return view('public.berita', [
            'setting' => $setting,
            'featured' => $news[0] ?? null,
            'news' => array_slice($news, 1),
        ]);
    }

    public function galeri(): View
    {
        $setting = $this->resolveSetting();

        return view('public.galeri', [
            'setting' => $setting,
            'photos' => $this->galleryItems($setting),
        ]);
    }

    public function tentang(): View
    {
        $setting = $this->resolveSetting();

        return view('public.tentang', [
            'setting' => $setting,
            'pengurus' => $this->managementItems($setting),
            'missions' => $this->missionItems($setting),
            'values' => $this->aboutValues($setting),
        ]);
    }

    public function donasi(): View
    {
        $setting = $this->resolveSetting();

        return view('public.donasi', [
            'setting' => $setting,
            'bankName' => $setting->donation_bank_name,
            'accountNumber' => $setting->donation_account_number,
            'accountHolder' => $setting->donation_account_holder,
            'wa' => $setting->whatsapp_number,
        ]);
    }

    public function kontak(): View
    {
        $setting = $this->resolveSetting();

        return view('public.kontak', [
            'setting' => $setting,
            'wa' => $setting->whatsapp_number,
            'email' => $setting->contact_email,
            'alamat' => $setting->contact_address,
        ]);
    }

    public function gkoin(): View
    {
        $setting = $this->resolveSetting();

        return view('public.gkoin', [
            'setting' => $setting,
        ]);
    }

    private function resolveSetting(): GkoinPublicSetting
    {
        $defaults = GkoinPublicSetting::defaultData();
        $setting = GkoinPublicSetting::query()->first();

        if (! $setting) {
            return new GkoinPublicSetting($defaults);
        }

        foreach ($defaults as $key => $value) {
            $currentValue = $setting->{$key};

            if (is_array($value)) {
                if (! is_array($currentValue) || empty($currentValue)) {
                    $setting->{$key} = $value;
                }

                continue;
            }

            if ($currentValue === null || $currentValue === '') {
                $setting->{$key} = $value;
            }
        }

        return $setting;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function programs(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['program_cards'];
        $rows = is_array($setting->program_cards) ? $setting->program_cards : [];

        $result = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $category = trim((string) ($row['category'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $image = $this->normalizePath((string) ($row['image'] ?? ''));

            if ($title === '' || $category === '' || $description === '' || $image === '') {
                continue;
            }

            $result[] = [
                'title' => $title,
                'category' => $category,
                'description' => $description,
                'image' => $image,
            ];
        }

        return ! empty($result) ? $result : $defaults;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function news(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['news_cards'];
        $rows = is_array($setting->news_cards) ? $setting->news_cards : [];

        $result = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $date = trim((string) ($row['date'] ?? ''));
            $excerpt = trim((string) ($row['excerpt'] ?? ''));
            $image = $this->normalizePath((string) ($row['image'] ?? ''));

            if ($title === '' || $date === '' || $excerpt === '' || $image === '') {
                continue;
            }

            $result[] = [
                'title' => $title,
                'date' => $date,
                'excerpt' => $excerpt,
                'image' => $image,
            ];
        }

        return ! empty($result) ? $result : $defaults;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function galleryItems(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['gallery_items'];
        $rows = is_array($setting->gallery_items) ? $setting->gallery_items : [];

        $result = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $src = $this->normalizePath((string) ($row['src'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            $caption = trim((string) ($row['caption'] ?? ''));

            if ($src === '' || $title === '' || $caption === '') {
                continue;
            }

            $result[] = [
                'src' => $src,
                'title' => $title,
                'caption' => $caption,
            ];
        }

        return ! empty($result) ? $result : $defaults;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function managementItems(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['management_items'];
        $rows = is_array($setting->management_items) ? $setting->management_items : [];

        $result = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $jabatan = trim((string) ($row['jabatan'] ?? ''));
            $nama = trim((string) ($row['nama'] ?? ''));

            if ($jabatan === '' || $nama === '') {
                continue;
            }

            $result[] = [
                'jabatan' => $jabatan,
                'nama' => $nama,
            ];
        }

        return ! empty($result) ? $result : $defaults;
    }

    /**
     * @return array<int, string>
     */
    private function missionItems(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['about_mission_items'];
        $rows = is_array($setting->about_mission_items) ? $setting->about_mission_items : [];
        $cleaned = $this->cleanTextList($rows);

        return ! empty($cleaned) ? $cleaned : $defaults;
    }

    /**
     * @return array<int, string>
     */
    private function aboutValues(GkoinPublicSetting $setting): array
    {
        $defaults = GkoinPublicSetting::defaultData()['about_values'];
        $rows = is_array($setting->about_values) ? $setting->about_values : [];
        $cleaned = $this->cleanTextList($rows);

        return ! empty($cleaned) ? $cleaned : $defaults;
    }

    /**
     * @param array<int, mixed> $items
     * @return array<int, string>
     */
    private function cleanTextList(array $items): array
    {
        $cleaned = [];

        foreach ($items as $item) {
            $value = trim((string) $item);
            if ($value === '') {
                continue;
            }
            $cleaned[] = $value;
        }

        return $cleaned;
    }

    private function normalizePath(string $path): string
    {
        $value = trim($path);
        if ($value === '') {
            return '';
        }

        return str_starts_with($value, '/') ? $value : '/'.$value;
    }
}
