# Deploy Laravel ke InfinityFree (Full Gratis)

Panduan ini khusus untuk kondisi kamu: ingin online gratis dulu.

## Penting Dulu (Biar Tidak Kaget)

Di InfinityFree Free Hosting:
- Tidak ada SSH / command line.
- Tidak bisa menjalankan `php artisan` di server.
- Cron job free sudah dinonaktifkan.

Artinya untuk project ini:
- Fitur backup mingguan otomatis **tidak bisa berjalan** di InfinityFree free.
- Command seperti `app:admin-reset`, `migrate`, `db:seed`, `config:cache` harus dijalankan di lokal, bukan di server.

## 1) Buat Akun InfinityFree

1. Daftar di dashboard InfinityFree.
2. Buat hosting account baru.
3. Pilih free subdomain (contoh: `lazisnupandanwangi1.great-site.net`).
4. Tunggu status aktif.

## 2) Siapkan Database di InfinityFree

1. Buka Control Panel hosting InfinityFree.
2. Masuk menu **MySQL Databases**.
3. Buat database dan user database.
4. Catat:
   - `DB_HOST` (contoh `sqlXXX.epizy.com`)
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`
5. Buka phpMyAdmin dari panel.

## 3) Siapkan Project di Lokal (WAJIB)

Di lokal:

```bash
cd /mnt/c/projects/upzisnu-laravel
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

Pastikan admin utama sudah ada di database lokal sebelum export.

Kalau belum:

```bash
php artisan app:admin-reset s.s.6624844@gmail.com --name="Muhammad Alfatih" --password="050105"
```

## 4) Export Database Lokal

Pilih salah satu:
- dari phpMyAdmin lokal (Export SQL), atau
- command:

```bash
mysqldump -u USER_LOKAL -p NAMA_DB_LOKAL > upzisnu_laravel.sql
```

Nanti file SQL ini di-import ke phpMyAdmin InfinityFree.

## 5) Upload File Laravel ke InfinityFree

Saran: pakai FTP (lebih stabil daripada File Manager).

Contoh koneksi FTP (dari panel InfinityFree):
- Host: `ftpupload.net`
- Username: akun FTP kamu (mis. `epiz_xxxxx`)
- Password: password hosting kamu
- Port: `21`

Upload **seluruh isi project Laravel** ke folder `/htdocs`, termasuk:
- `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`, dst.

Jangan upload:
- `.git`
- `node_modules`
- `tests` (opsional tidak perlu untuk production)

## 6) Buat File `.env` di `/htdocs`

Isi contoh:

```env
APP_NAME="UPZISNU Pandanwangi 01"
APP_ENV=production
APP_KEY=base64:ISI_KEY_DARI_LOKAL
APP_DEBUG=false
APP_URL=https://lazisnupandanwangi1.great-site.net

DB_CONNECTION=mysql
DB_HOST=sqlXXX.epizy.com
DB_PORT=3306
DB_DATABASE=epiz_xxxxx_db
DB_USERNAME=epiz_xxxxx_user
DB_PASSWORD=ISI_PASSWORD_DB

FILESYSTEM_DISK=public
SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

ADMIN_EMAIL=s.s.6624844@gmail.com
```

Catatan:
- `APP_KEY` bisa ambil dari `.env` lokal kamu.
- Di InfinityFree, file `.env` kadang tidak terlihat di File Manager (hidden file), jadi lebih aman upload via FTP.

## 7) Atur Root `.htaccess` di `/htdocs`

Buat file `/htdocs/.htaccess`:

```apache
RewriteEngine On
RewriteRule (.*) /public/$1 [L]
```

Jangan ubah:
- `public/index.php`
- `public/.htaccess`

## 8) Import SQL ke phpMyAdmin InfinityFree

1. Buka phpMyAdmin dari panel InfinityFree.
2. Pilih database yang tadi dibuat.
3. Menu **Import**.
4. Upload file `upzisnu_laravel.sql`.
5. Jalankan import sampai sukses.

## 9) Tes Website

Tes ini:
- `/`
- `/program`
- `/berita`
- `/galeri`
- `/tentang`
- `/donasi`
- `/kontak`
- `/gkoin`
- `/login`

Lalu login admin:
- email admin utama
- password admin utama

## 10) Jika Login Gagal

Karena tidak ada SSH, kamu tidak bisa jalankan `php artisan` di server.

Solusi cepat:
1. Generate hash password di lokal:

```bash
php -r "echo password_hash('050105', PASSWORD_BCRYPT), PHP_EOL;"
```

2. Buka phpMyAdmin InfinityFree.
3. Table `users` -> edit row admin.
4. Paste hash ke kolom `password`.
5. Pastikan:
   - `is_admin = 1`
   - `is_main_admin = 1`
   - `is_active = 1`
   - `must_change_password = 0`

## 11) Keterbatasan InfinityFree untuk Project Ini

1. Backup mingguan otomatis tidak jalan (karena cron free disabled).
2. Menu backup admin kemungkinan gagal (butuh command/process server).
3. Update aplikasi harus upload ulang manual via FTP.
4. Untuk produksi jangka panjang, sebaiknya naik ke hosting yang punya SSH + cron.

## 12) Cara Backup Mingguan Manual (versi gratis)

Setiap minggu:
1. Export database dari phpMyAdmin (SQL).
2. Download folder upload dari FTP (`public/uploads` kalau ada).
3. Simpan ke Google Drive dengan nama tanggal backup.
