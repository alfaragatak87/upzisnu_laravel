# GO-LIVE Checklist (UPZISNU Laravel)

Dokumen ini adalah panduan singkat supaya website bisa online dengan aman, rapi, dan minim gangguan.

## 1) Kondisi Saat Ini (Sudah)

- Fitur publik aktif: beranda, program, berita, galeri, tentang, donasi, kontak, G-KOIN.
- Fitur admin aktif: dashboard, dusun, petugas, setoran, rekap + export XLSX, backup.
- Hak akses sudah dipisah:
  - admin utama
  - admin biasa
  - petugas dusun
- Pengaturan konten publik bisa diubah dari admin (`/admin/gkoin/publik`) oleh **admin utama**.
- Test otomatis lulus (`php artisan test`).

## 2) Persiapan Sebelum Online

Jalankan dari folder project:

```bash
cd /mnt/c/projects/upzisnu-laravel
```

Lalu jalankan:

```bash
php artisan migrate:status
php artisan test
npm run build
```

Jika semua sukses, lanjut.

## 3) Siapkan ENV Produksi

Di server, isi `.env` minimal:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=upzisnu_laravel
DB_USERNAME=upzisnu_admin
DB_PASSWORD=xxxxxx
```

Tambahan penting:

```env
ADMIN_EMAIL=s.s.6624844@gmail.com
```

## 4) Deploy & Initial Setup

Urutan aman:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 5) Reset Admin Utama (Kalau Login Bermasalah)

Perintah cepat:

```bash
php artisan app:admin-reset s.s.6624844@gmail.com --name="Muhammad Alfatih" --password="050105"
```

Hasil:
- akun admin utama dibuat / diperbarui
- status aktif
- role main admin aktif

## 6) Aktifkan Cron (Wajib untuk Backup Mingguan)

Tambahkan crontab:

```bash
* * * * * cd /path-ke-project && php artisan schedule:run >> /dev/null 2>&1
```

Karena scheduler sudah diatur:
- Minggu jam 01:30
- command `app:backup-weekly --keep=8 --source=scheduled`

## 7) Smoke Test Setelah Online

Tes URL ini:

- `/`
- `/program`
- `/berita`
- `/galeri`
- `/tentang`
- `/donasi`
- `/kontak`
- `/gkoin`
- `/login`
- `/admin/dashboard` (harus login dulu)
- `/petugas/setoran` (khusus petugas)

## 8) Backup Rutin Operasional

- Manual dari admin: menu `Backup`.
- Simpan file backup juga ke lokasi luar server (cloud / drive) minimal 1x seminggu.
- Uji restore minimal 1x per bulan.

## 9) Catatan Upgrade Berikutnya (Setelah Online Stabil)

- Monitoring uptime + notifikasi error.
- Backup offsite otomatis.
- Audit log aktivitas admin lebih detail.
- Hardening keamanan (rate limit login, IP allowlist admin bila perlu).
