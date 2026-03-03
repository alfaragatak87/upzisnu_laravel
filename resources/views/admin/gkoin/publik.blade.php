<x-app-layout>
    @php
        $programCards = old('program_cards', $setting->program_cards ?? []);
        $newsCards = old('news_cards', $setting->news_cards ?? []);
        $galleryItems = old('gallery_items', $setting->gallery_items ?? []);
        $managementItems = old('management_items', $setting->management_items ?? []);
        $missionLines = old('about_mission_lines', implode("\n", $setting->about_mission_items ?? []));
        $aboutValuesLines = old('about_values_lines', implode("\n", $setting->about_values ?? []));

        $programCount = max(4, is_array($programCards) ? count($programCards) : 0);
        $newsCount = max(3, is_array($newsCards) ? count($newsCards) : 0);
        $galleryCount = max(3, is_array($galleryItems) ? count($galleryItems) : 0);
        $managementCount = max(4, is_array($managementItems) ? count($managementItems) : 0);
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                G-KOIN: Setting Halaman Publik
            </h2>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $canEdit ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $canEdit ? 'Admin Utama: Bisa Edit' : 'Read-Only: Khusus Admin Utama' }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page">
            <div class="admin-surface p-4">
                <div class="admin-tabs">
                    <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="admin-tab">Dusun</a>
                    <a href="{{ route('admin.petugas.index') }}" class="admin-tab">Petugas</a>
                    <a href="{{ route('admin.gkoin.setoran.index') }}" class="admin-tab">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index') }}" class="admin-tab">Rekap</a>
                    <a href="{{ route('admin.gkoin.public.index') }}" class="admin-tab active">Setting Publik</a>
                    <a href="{{ route('admin.backup.index') }}" class="admin-tab">Backup</a>
                </div>
            </div>

            @if (session('status'))
                <div class="admin-alert-ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert-err">{{ $errors->first() }}</div>
            @endif

            @unless($canEdit)
                <div class="admin-alert-err">
                    Hanya admin utama yang boleh mengubah setting publik. Akun ini hanya bisa melihat konfigurasi.
                </div>
            @endunless

            <form method="POST" action="{{ route('admin.gkoin.public.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Identitas Website & Header</h3>
                    </div>
                    <div class="admin-section-body grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nama Website</label>
                            <input name="site_name_display" value="{{ old('site_name_display', $setting->site_name_display) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Tagline Kecil</label>
                            <input name="site_tagline" value="{{ old('site_tagline', $setting->site_tagline) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Nomor WhatsApp</label>
                            <input name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Konten Beranda</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Badge Beranda</label>
                                <input name="home_badge" value="{{ old('home_badge', $setting->home_badge) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Judul Beranda</label>
                                <input name="home_title" value="{{ old('home_title', $setting->home_title) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Deskripsi Beranda</label>
                            <textarea name="home_description" rows="3" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>{{ old('home_description', $setting->home_description) }}</textarea>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Fokus Layanan</label>
                                <input name="home_focus" value="{{ old('home_focus', $setting->home_focus) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Judul Sosmed</label>
                                <input name="home_social_title" value="{{ old('home_social_title', $setting->home_social_title) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Deskripsi Sosmed</label>
                                <input name="home_social_description" value="{{ old('home_social_description', $setting->home_social_description) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Link Sosial Media</h3>
                    </div>
                    <div class="admin-section-body grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">TikTok URL</label>
                            <input name="social_tiktok_url" value="{{ old('social_tiktok_url', $setting->social_tiktok_url) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) placeholder="https://...">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Facebook URL</label>
                            <input name="social_facebook_url" value="{{ old('social_facebook_url', $setting->social_facebook_url) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) placeholder="https://...">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Instagram URL</label>
                            <input name="social_instagram_url" value="{{ old('social_instagram_url', $setting->social_instagram_url) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) placeholder="https://...">
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman Program</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Badge Program</label>
                                <input name="program_page_badge" value="{{ old('program_page_badge', $setting->program_page_badge) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Judul Program</label>
                                <input name="program_page_title" value="{{ old('program_page_title', $setting->program_page_title) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Deskripsi Program</label>
                                <input name="program_page_description" value="{{ old('program_page_description', $setting->program_page_description) }}" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            </div>
                        </div>

                        <h4 class="text-sm font-semibold text-slate-900">Kartu Program Publik</h4>
                        <div class="space-y-4">
                            @for ($i = 0; $i < $programCount; $i++)
                                @php($row = $programCards[$i] ?? ['title' => '', 'category' => '', 'description' => '', 'image' => ''])
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Program #{{ $i + 1 }}</div>
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <input name="program_cards[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="Judul" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                        <input name="program_cards[{{ $i }}][category]" value="{{ $row['category'] ?? '' }}" placeholder="Kategori" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                    </div>
                                    <textarea name="program_cards[{{ $i }}][description]" rows="2" placeholder="Deskripsi" class="mt-3 w-full rounded-lg border-slate-300" @disabled(! $canEdit)>{{ $row['description'] ?? '' }}</textarea>
                                    <input name="program_cards[{{ $i }}][image]" value="{{ $row['image'] ?? '' }}" placeholder="Path gambar (contoh: /seed/gallery/santunan-yatim.jpg)" class="mt-3 w-full rounded-lg border-slate-300" @disabled(! $canEdit)>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman Berita</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="berita_page_badge" value="{{ old('berita_page_badge', $setting->berita_page_badge) }}" placeholder="Badge" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="berita_page_title" value="{{ old('berita_page_title', $setting->berita_page_title) }}" placeholder="Judul" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="berita_page_description" value="{{ old('berita_page_description', $setting->berita_page_description) }}" placeholder="Deskripsi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>

                        <h4 class="text-sm font-semibold text-slate-900">Kartu Berita Publik</h4>
                        <div class="space-y-4">
                            @for ($i = 0; $i < $newsCount; $i++)
                                @php($row = $newsCards[$i] ?? ['title' => '', 'date' => '', 'excerpt' => '', 'image' => ''])
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Berita #{{ $i + 1 }}</div>
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <input name="news_cards[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="Judul berita" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                        <input name="news_cards[{{ $i }}][date]" value="{{ $row['date'] ?? '' }}" placeholder="Tanggal (contoh: 02 Maret 2026)" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                    </div>
                                    <textarea name="news_cards[{{ $i }}][excerpt]" rows="2" placeholder="Ringkasan berita" class="mt-3 w-full rounded-lg border-slate-300" @disabled(! $canEdit)>{{ $row['excerpt'] ?? '' }}</textarea>
                                    <input name="news_cards[{{ $i }}][image]" value="{{ $row['image'] ?? '' }}" placeholder="Path gambar" class="mt-3 w-full rounded-lg border-slate-300" @disabled(! $canEdit)>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman Galeri</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="galeri_page_badge" value="{{ old('galeri_page_badge', $setting->galeri_page_badge) }}" placeholder="Badge" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="galeri_page_title" value="{{ old('galeri_page_title', $setting->galeri_page_title) }}" placeholder="Judul" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="galeri_page_description" value="{{ old('galeri_page_description', $setting->galeri_page_description) }}" placeholder="Deskripsi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>

                        <h4 class="text-sm font-semibold text-slate-900">Item Galeri Publik</h4>
                        <div class="space-y-4">
                            @for ($i = 0; $i < $galleryCount; $i++)
                                @php($row = $galleryItems[$i] ?? ['src' => '', 'title' => '', 'caption' => ''])
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Galeri #{{ $i + 1 }}</div>
                                    <input name="gallery_items[{{ $i }}][src]" value="{{ $row['src'] ?? '' }}" placeholder="Path gambar" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit)>
                                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                                        <input name="gallery_items[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="Judul foto" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                        <input name="gallery_items[{{ $i }}][caption]" value="{{ $row['caption'] ?? '' }}" placeholder="Caption" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman Tentang</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="tentang_page_badge" value="{{ old('tentang_page_badge', $setting->tentang_page_badge) }}" placeholder="Badge" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="tentang_page_title" value="{{ old('tentang_page_title', $setting->tentang_page_title) }}" placeholder="Judul" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="tentang_page_description" value="{{ old('tentang_page_description', $setting->tentang_page_description) }}" placeholder="Deskripsi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>

                        <div class="grid gap-4 lg:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Misi (1 baris = 1 poin)</label>
                                <textarea name="about_mission_lines" rows="6" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit)>{{ $missionLines }}</textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-slate-700">Nilai Kerja (1 baris = 1 nilai)</label>
                                <textarea name="about_values_lines" rows="6" class="w-full rounded-lg border-slate-300" @disabled(! $canEdit)>{{ $aboutValuesLines }}</textarea>
                            </div>
                        </div>

                        <h4 class="text-sm font-semibold text-slate-900">Daftar Pengurus Publik</h4>
                        <div class="space-y-4">
                            @for ($i = 0; $i < $managementCount; $i++)
                                @php($row = $managementItems[$i] ?? ['jabatan' => '', 'nama' => ''])
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Pengurus #{{ $i + 1 }}</div>
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <input name="management_items[{{ $i }}][jabatan]" value="{{ $row['jabatan'] ?? '' }}" placeholder="Jabatan" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                        <input name="management_items[{{ $i }}][nama]" value="{{ $row['nama'] ?? '' }}" placeholder="Nama" class="rounded-lg border-slate-300" @disabled(! $canEdit)>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman Donasi & Kontak</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="donasi_page_badge" value="{{ old('donasi_page_badge', $setting->donasi_page_badge) }}" placeholder="Badge Donasi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="donasi_page_title" value="{{ old('donasi_page_title', $setting->donasi_page_title) }}" placeholder="Judul Donasi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="donasi_page_description" value="{{ old('donasi_page_description', $setting->donasi_page_description) }}" placeholder="Deskripsi Donasi" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="kontak_page_badge" value="{{ old('kontak_page_badge', $setting->kontak_page_badge) }}" placeholder="Badge Kontak" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="kontak_page_title" value="{{ old('kontak_page_title', $setting->kontak_page_title) }}" placeholder="Judul Kontak" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="kontak_page_description" value="{{ old('kontak_page_description', $setting->kontak_page_description) }}" placeholder="Deskripsi Kontak" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <input name="donation_bank_name" value="{{ old('donation_bank_name', $setting->donation_bank_name) }}" placeholder="Nama Bank" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="donation_account_number" value="{{ old('donation_account_number', $setting->donation_account_number) }}" placeholder="Nomor Rekening" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="donation_account_holder" value="{{ old('donation_account_holder', $setting->donation_account_holder) }}" placeholder="Atas Nama" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <div class="grid gap-4 md:grid-cols-2">
                            <input name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" placeholder="Email Kontak" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="contact_address" value="{{ old('contact_address', $setting->contact_address) }}" placeholder="Alamat Kontak" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Halaman G-KOIN Publik</h3>
                    </div>
                    <div class="admin-section-body space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <input name="badge_text" value="{{ old('badge_text', $setting->badge_text) }}" placeholder="Badge G-KOIN" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" placeholder="Judul G-KOIN" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                        <textarea name="hero_description" rows="3" class="w-full rounded-lg border-slate-300" placeholder="Deskripsi utama G-KOIN" @disabled(! $canEdit) required>{{ old('hero_description', $setting->hero_description) }}</textarea>
                        <div class="grid gap-4 md:grid-cols-2">
                            <input name="info_title" value="{{ old('info_title', $setting->info_title) }}" placeholder="Judul box info" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                            <input name="info_description" value="{{ old('info_description', $setting->info_description) }}" placeholder="Deskripsi box info" class="rounded-lg border-slate-300" @disabled(! $canEdit) required>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="admin-btn-primary" @disabled(! $canEdit)>Simpan Semua Setting Publik</button>
                    <a href="{{ route('public.home') }}" target="_blank" class="admin-btn-soft">Preview Halaman Publik</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
