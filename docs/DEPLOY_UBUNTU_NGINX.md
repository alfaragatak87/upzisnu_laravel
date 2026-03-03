# Deploy Ubuntu + Nginx (Laravel)

Panduan ini untuk server Ubuntu 22.04/24.04 dengan Nginx + PHP-FPM + MySQL.

## 1) Install dependency server

```bash
sudo apt update
sudo apt install -y nginx mysql-server unzip git curl software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.2-fpm php8.2-cli php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-bcmath php8.2-intl
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

## 2) Siapkan database

Masuk mysql:

```bash
sudo mysql
```

Lalu jalankan:

```sql
CREATE DATABASE upzisnu_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'upzisnu_admin'@'localhost' IDENTIFIED BY 'PASSWORD_STRONG';
GRANT ALL PRIVILEGES ON upzisnu_laravel.* TO 'upzisnu_admin'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 3) Deploy source code

```bash
sudo mkdir -p /var/www/upzisnu-laravel
sudo chown -R $USER:$USER /var/www/upzisnu-laravel
cd /var/www/upzisnu-laravel
git clone <URL_REPO_ANDA> .
cp .env.production.example .env
```

Edit `.env`:
- isi `APP_URL`
- isi kredensial database
- isi `ADMIN_EMAIL`

## 4) Install app & optimize

```bash
cd /var/www/upzisnu-laravel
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

Jika admin utama belum bisa login:

```bash
php artisan app:admin-reset s.s.6624844@gmail.com --name="Muhammad Alfatih" --password="050105"
```

## 5) Permission

```bash
sudo chown -R www-data:www-data /var/www/upzisnu-laravel/storage /var/www/upzisnu-laravel/bootstrap/cache
sudo chmod -R 775 /var/www/upzisnu-laravel/storage /var/www/upzisnu-laravel/bootstrap/cache
```

## 6) Nginx config

File:

`/etc/nginx/sites-available/upzisnu-laravel`

Isi:

```nginx
server {
    listen 80;
    server_name example.com www.example.com;

    root /var/www/upzisnu-laravel/public;
    index index.php index.html;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/upzisnu-laravel /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
sudo systemctl restart php8.2-fpm
```

## 7) SSL (Let's Encrypt)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d example.com -d www.example.com
```

## 8) Aktifkan scheduler backup

```bash
crontab -e
```

Tambahkan:

```cron
* * * * * cd /var/www/upzisnu-laravel && php artisan schedule:run >> /dev/null 2>&1
```

## 9) Smoke test setelah deploy

```bash
cd /var/www/upzisnu-laravel
bash scripts/smoke_check.sh https://example.com
```

Pastikan semua status `200` atau redirect yang wajar (`302` ke login untuk route protected).
